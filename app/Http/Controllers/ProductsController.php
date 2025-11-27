<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $page_title = "Products";
        $data = Product::orderBy('id', 'desc')->paginate(10);
        return view('products.index', compact('page_title', 'data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $page_title = 'Products';
        $method = 'post';
        $route = 'products.store';
        $data = new Product();
        return view('products.add', compact('page_title', 'method', 'data', 'route'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'description' => 'nullable|string|max:50',
        ]);

        $customer = Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Products created successfully.');
    }
    // public function getPrice(Request $request)
    // {
    //     $product = Product::find($request->product_id);
    //     if ($product) {
    //         return response()->json(['price' => $product->price]);
    //     }
    //     return response()->json(['price' => '']);
    // }

    public function getPrice(Request $request)
    {
        $product = Product::select('price', 'discount')
            ->findOrFail($request->product_id);

        return response()->json([
            'price'           => $product->price,
            'discount_percent' => $product->discount ?? 0
        ]);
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
        $page_title = 'Products';
        $method = 'put';
        $data = Product::findOrFail($id);
        return view('products.add', compact('page_title', 'method', 'data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'description' => 'nullable|string|max:50',
        ]);

        $data = Product::findOrFail($id);
        $data->update($request->only('name', 'price', 'description', 'discount'));

        return redirect()->route('products.index')->with('success', 'Products updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Product::findOrFail($id);
        $data->delete();

        return redirect()->route('products.index')->with('success', 'Products deleted successfully!');
    }
}
