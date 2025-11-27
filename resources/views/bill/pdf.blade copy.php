<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tax Invoice</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-white d-flex flex-column min-vh-100">

    <!-- MAIN CONTENT -->
    <div class="container py-4 flex-grow-1" style="max-width: 900px;">

        <div class="row mb-4">
            <div class="col-6">
                <img src="{{asset('public/logo.png')}}" alt="Logo" class="img-fluid" style="max-height:60px;">
            </div>
            <div class="col-6 text-end"></div>
        </div>

        <div class="row mb-3">
            <div class="col-7">
                <strong>Bill To:</strong><br>
                {{$data->customer->name ?? 'NA'}}<br>
                {{$data->customer->phone ?? 'NA'}}<br>
                {{$data->customer->email ?? 'NA'}}
            </div>
            <div class="col-5 text-end">
                <div><strong>Invoice No:</strong> {{$data->inv_no}}</div>
                <div><strong>Invoice Date:</strong> {{$data->created_at->format('d-m-Y')}}</div>
            </div>
        </div>

        <table class="table table-bordered border-dark">
            <thead class="table-light">
                <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Product Price</th>
                    <th>Subtotal</th>
                    <th>Product Discount</th>
                    <th>GST</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data->billing_items as $item)
                <tr>
                    <td>{{$item->products->name}}</td>
                    <td>{{$item->qty}}</td>
                    <td>{{$item->products->price}}</td>
                    <td>{{$item->qty_price}}</td>
                    <td>{{$item->discount}}</td>
                    <td>{{$item->gst_price}}</td>
                    <td>{{$item->total}}</td>
                </tr>
                @endforeach
                <tr>
                    <td colspan="7" class="border-0"></td>
                </tr>
            </tbody>
        </table>

        <div class="row justify-content-end">
            <div class="col-5 col-md-4">
                <table class="table table-borderless">
                    <tr>
                        <td class="border-0 fw-bold">Subtotal:</td>
                        <td class="border-0 text-end">₹{{$subtotal}}</td>
                    </tr>
                    <tr>
                        <td class="border-0">Discount({{$discount_type}}):</td>
                        <td class="border-0 text-end">₹{{$discountValue}}</td>
                    </tr>
                    <tr class="fw-bold fs-5">
                        <td>Grand Total:</td>
                        <td class="text-end">₹{{$data->price}}</td>
                    </tr>
                </table>
            </div>
        </div>

    </div>
    <!-- END MAIN CONTENT -->

    <!-- BOTTOM FIXED SECTION -->
    <div class="container mb-2 mt-3 pt-2 border-top border-dark" style="max-width: 900px;">
        <div class="row">
            <div class="col-6">
                <strong>Powersoft Techno</strong><br>
                Coimbatore<br>
                <!-- GST Reg No: [GST Reg Nr] -->
            </div>
            <div class="col-6 text-end">
                <div>Union Bank Of India</div>
                <div>Coimbatore</div>
                <!-- <div>SWIFT / BIC: [SWIFT / BIC]</div>
                <div>[Other payment methods]</div> -->
            </div>
        </div>
    </div>

</body>

</html>
