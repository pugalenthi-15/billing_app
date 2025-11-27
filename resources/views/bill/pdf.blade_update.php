<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Tax Invoice - {{ $data->inv_no }}</title>
    <link rel="stylesheet" href="{{ public_path('pdf.css') }}" />
</head>

<body>

    <div class="container">

        <!-- Header: Logo + Invoice Info -->
        <div class="header">
            <div>
                <img src="{{ public_path('logo.png') }}" alt="Logo" class="logo">
            </div>
            <div class="invoice-info">
                <div><strong>Invoice No:</strong> {{ $data->inv_no }}</div>
                <div><strong>Invoice Date:</strong> {{ $data->created_at->format('d-m-Y') }}</div>
            </div>
        </div>

        <!-- Bill To -->
        <div class="bill-to">
            <strong>Bill To:</strong><br>
            {{ $data->customer->name ?? 'N/A' }}<br>
            {{ $data->customer->phone ?? 'N/A' }}<br>
            {{ $data->customer->email ?? 'N/A' }}
        </div>

        <!-- Items Table -->
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th class="text-center">Qty</th>
                    <th class="text-right">Price</th>
                    <th class="text-right">Subtotal</th>
                    <th class="text-right">Discount</th>
                    <th class="text-right">GST</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data->billing_items as $item)
                <tr>
                    <td>{{ $item->products->name }}</td>
                    <td class="text-center">{{ $item->qty }}</td>
                    <td class="text-right">₹{{ number_format($item->products->price, 2) }}</td>
                    <td class="text-right">₹{{ number_format($item->qty_price, 2) }}</td>
                    <td class="text-right">₹{{ number_format($item->discount, 2) }}</td>
                    <td class="text-right">₹{{ number_format($item->gst_price, 2) }}</td>
                    <td class="text-right">₹{{ number_format($item->total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals -->
        <div class="clearfix"></div>
        <table class="totals-table">
            <tr>
                <td><strong>Subtotal:</strong></td>
                <td class="text-right">₹{{ number_format($subtotal, 2) }}</td>
            </tr>
            <tr>
                <td>Discount ({{ $discount_type ?? 'Amount' }}):</td>
                <td class="text-right">₹{{ number_format($discountValue, 2) }}</td>
            </tr>
            <tr class="fw-bold fs-18 border-top">
                <td>Grand Total:</td>
                <td class="text-right">₹{{ number_format($data->price, 2) }}</td>
            </tr>
        </table>

        <div class="clearfix"></div>

        <!-- FIXED FOOTER -->
        <div class="footer">
            <table class="footer-table">
                <tr>
                    <td width="50%">
                        <strong>Powersoft Techno</strong><br>
                        Coimbatore<br>
                        Tamil Nadu, India<br>
                        GSTIN: xxxxxxxxxxxxx
                    </td>
                    <td width="50%" style="text-align:right;">
                        <strong>Bank Details</strong><br>
                        Union Bank of India<br>
                        Coimbatore<br>
                        A/C: xxxxxxxxxxxxxx
                    </td>
                </tr>
            </table>
        </div>

    </div>

</body>

</html>