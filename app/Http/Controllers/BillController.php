<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\BillingItems;
use App\Models\Customer;
use App\Models\Product;
use App\Traits\GeneratesInvoiceNumber;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class BillController extends Controller
{
    use GeneratesInvoiceNumber;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $page_title = "Billing Management";
        $data = Bill::with('customer', 'billing_items')->orderBy('id', 'desc')->paginate(10);

        // dd($data->toArray());
        return view('bill.index', compact('page_title', 'data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $page_title = 'Billing Management';
        $method = 'post';
        $route = 'bill.store';
        $data = new Bill();
        $customer = Customer::orderBy('name')->pluck('name', 'id');
        $products = Product::orderBy('name')->pluck('name', 'id');
        $productPrices = $products->pluck('price', 'id');
        // dd($products);
        return view('bill.add', compact('page_title', 'method', 'data', 'route', 'customer', 'products', 'productPrices'));
    }

    // public function downloadPdf($id)
    // {
    //     $data = Bill::with('customer', 'billing_items')->findOrFail($id);
    //     $subtotal = $data->billing_items->sum('total');
    //     if ($data->discount_type == 1) {
    //         $discountValue = round($subtotal * $data->discount_value / 100, 2);
    //         $discount_type = $data->discount_value . '%';
    //     } else {
    //         $discountValue = $data->discount_value;
    //         $discount_type = $data->discount_value;
    //     }
    //     $pdf = Pdf::loadView('bill.pdf', compact('data', 'subtotal', 'discountValue', 'discount_type'));
    //     $pdf->setPaper('A4', 'portrait');
    //     $fileName = 'Bill_' . $data->invoice_number . '_' . $data->id . '.pdf';
    //     return $pdf->download($fileName);
    // }
    public function downloadPdf($id)
    {
        $data = Bill::with('customer', 'billing_items')->findOrFail($id);

        $subtotal = $data->billing_items->sum('total');

        if ($data->discount_type == 1) {
            $discountValue = round($subtotal * $data->discount_value / 100, 2);
            $discount_type = $data->discount_value . '%';
        } else {
            $discountValue = $data->discount_value;
            $discount_type = $data->discount_value;
        }

        $chunks = $data->billing_items->chunk(10);

        $pdf = Pdf::loadView('bill.pdf', [
            'data' => $data,
            'subtotal' => $subtotal,
            'discountValue' => $discountValue,
            'discount_type' => $discount_type,
            'chunks' => $chunks,
        ]);

        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('Bill_' . $data->id . '.pdf');
    }

    // public function downloadPdf($id)
    // {
    //     $data = Bill::with('customer', 'billing_items')->findOrFail($id);

    //     $subtotal = $data->billing_items->sum('total');

    //     if ($data->discount_type == 1) {
    //         $discountValue = round($subtotal * $data->discount_value / 100, 2);
    //         $discount_type = $data->discount_value . '%';
    //     } else {
    //         $discountValue = $data->discount_value;
    //         $discount_type = $data->discount_value;
    //     }

    //     $chunks = $data->billing_items->chunk(10);

    //     $pdf = Pdf::loadView('bill.pdf', [
    //         'data' => $data,
    //         'subtotal' => $subtotal,
    //         'discountValue' => $discountValue,
    //         'discount_type' => $discount_type,
    //         'chunks' => $chunks,
    //     ]);

    //     $pdf->setPaper('A4', 'portrait');

    //     // TEMPORARY: Preview in browser while testing style
    //     return $pdf->stream('Bill_' . $data->id . '.pdf');

    //     // WHEN YOU'RE HAPPY → just uncomment the line below and comment the stream():
    //     // return $pdf->download('Bill_' . $data->id . '.pdf');
    // }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        // dd($request);
        $validated = $request->validate([
            'gst_type' => 'required|in:inc,excl',
            'gst_value' => 'nullable|numeric|min:0',
            'discount_type' => 'nullable|in:1,0',
            'discount_value' => 'nullable|numeric|min:0',

            'customer_id' => 'required|integer|exists:customers,id',
            'tot_items' => 'required|integer|min:1',

            'items' => 'required|array|min:1',

            'items.*.product' => 'required|integer|exists:products,id',
            // 'items.*.product' => 'required|integer|exists:products,id|distinct',
            'items.*.qty' => 'required|numeric|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.qty_price' => 'required|numeric|min:0',
            'items.*.discount' => 'nullable',
            'items.*.gst_price' => 'required|numeric|min:0',
            'items.*.total' => 'required|numeric|min:0',
        ]);


        $totalPrice = collect($validated['items'])->sum(function ($item) use ($request) {
            $itemTotal = $item['total'];
            return $itemTotal;
        });
        if ($request->discount_type == 1) {
            $discountValue = $totalPrice * ($request->discount_value / 100);
        } else {
            $discountValue = $request->discount_value;
        }
        $totalPrice = $totalPrice - $discountValue;
        $totalPrice = round($totalPrice, 2);
        $inv_no = $this->generateInvoiceNumber();
        $bill = Bill::create([
            'gst_type' => $validated['gst_type'],
            // 'inv_no' => $inv_no,
            'gst_value' => $validated['gst_value'] ?? 0,
            'discount_type' => $validated['discount_type'],
            'discount_value' => $validated['discount_value'] ?? 0,
            'customer_id' => $validated['customer_id'],
            'total_items' => $validated['tot_items'],
            'price' => $totalPrice
        ]);
        $bill->inv_no = $this->generateInvoiceNumber();
        $bill->save();


        foreach ($validated['items'] as $item) {
            BillingItems::create([
                'bill_id' => $bill->id,
                'product_id' => $item['product'],
                'qty' => $item['qty'],
                'price' => $item['price'] ?? 0,
                'qty_price' => $item['qty_price'],
                'discount' => $item['discount'] ?? 0,
                'gst_price' => $item['gst_price'] ?? 0,
                'total' => $item['total'] ?? 0,
            ]);
        }


        return redirect()
            ->route('bill.index')
            ->with('success', 'Bill created successfully.');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $page_title = 'Billing Management';
        $method = 'put';
        $data = Bill::with('customer', 'billing_items')->findOrFail($id);
        $customers = Customer::pluck('name', 'id');
        $products = Product::orderBy('name')->pluck('name', 'id');
        // dd($data->toArray());
        // $route = ['customer.update', $data->id];
        return view('bill.edit', compact('page_title', 'method', 'data', 'customers', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $validated = $request->validate([
            'gst_type' => 'required|in:inc,excl',
            'customer_id' => 'required|integer|exists:customers,id',
            'tot_items' => 'required|integer|min:1',
            'gst_value' => 'nullable|numeric|min:0',
            'discount_type' => 'nullable|in:1,0',
            'discount_value' => 'nullable|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.product' => 'required|integer|exists:products,id',
            // 'items.*.product' => 'required|integer|exists:products,id|distinct',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.discount' => 'nullable',
            'items.*.qty_price' => 'required|numeric|min:0',
            'items.*.gst_price' => 'required|numeric|min:0',
            'items.*.total' => 'required|numeric|min:0',
        ]);

        $totalPrice = collect($validated['items'])->sum(function ($item) use ($request) {
            $itemTotal = $item['total'];
            return $itemTotal;
        });
        if ($request->discount_type == 1) {
            $discountValue = $totalPrice * ($request->discount_value / 100);
        } else {
            $discountValue = $request->discount_value;
        }
        $totalPrice = $totalPrice - $discountValue;
        $totalPrice = round($totalPrice, 2);
        $bill = Bill::findOrFail($id);
        $bill->gst_type = $validated['gst_type'];
        $bill->gst_value = $validated['gst_value'];
        $bill->discount_type = $validated['discount_type'];
        $bill->discount_value = $validated['discount_value'];
        $bill->customer_id = $validated['customer_id'];
        $bill->total_items = $validated['tot_items'];
        $bill->price = $totalPrice;
        $bill->save();
        BillingItems::where('bill_id', $bill->id)->delete();
        foreach ($validated['items'] as $item) {
            BillingItems::create([
                'bill_id' => $bill->id,
                'product_id' => $item['product'],
                'qty' => $item['qty'],
                'price' => $item['price'],
                'qty_price' => $item['qty_price'],
                'discount' => $item['discount'],
                'gst_price' => $item['gst_price'],
                'total' => $item['total'],
            ]);
        }

        return redirect()->route('bill.index')->with('success', 'Bill updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Bill::findOrFail($id);
        $data->delete();

        return redirect()->route('bill.index')->with('success', 'Bill deleted successfully!');
    }
}
