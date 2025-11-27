<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Tax Invoice - {{ $data->inv_no }}</title>
    <link rel="stylesheet" href="{{ public_path('pdf.css') }}" />
</head>

<body>

    <!-- HEADER -->
    <div class="page-header">
        <div class="header">
            <div>
                <img src="{{ public_path('logo.png') }}" class="logo" alt="Logo">
            </div>

            <div class="invoice-info">
                <div><strong>Invoice No:</strong> {{ $data->inv_no }}</div>
                <div><strong>Invoice Date:</strong> {{ $data->created_at->format('d-m-Y') }}</div>
            </div>
        </div>

        <div class="bill-to">
            <strong>Bill To:</strong><br>
            {{ $data->customer->name }}<br>
            {{ $data->customer->phone }}<br>
            {{ $data->customer->email }}
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <table class="footer-table">
            <tr>
                <td class="left-col">
                    <strong>Powersoft Techno Solutions Pvt. Ltd.</strong><br>
                    Coimbatore, Tamil Nadu, India<br>
                    GSTIN: 33XXXXXX1234XYZ
                </td>

                <td class="right-col">
                    <strong>Bank Details</strong><br>
                    Union Bank of India<br>
                    A/C No: 12345678901234<br>
                    IFSC: UBIN0901234
                </td>
            </tr>
        </table>
    </div>

    <!-- PRODUCT TABLE PAGES -->
    @foreach($chunks as $index => $items)

    <div class="table-container">
        <table class="items-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                    <th>Discount</th>
                    <th>GST</th>
                    <th>Total</th>
                </tr>
            </thead>

            <tbody>
                @foreach($items as $item)
                <tr>
                    <td>{{ $item->products->name }}</td>
                    <td>{{ $item->qty }}</td>
                    <td>₹{{ number_format($item->products->price, 2) }}</td>
                    <td>₹{{ number_format($item->qty_price, 2) }}</td>
                    <td>₹{{ number_format($item->discount, 2) }}</td>
                    <td>₹{{ number_format($item->gst_price, 2) }}</td>
                    <td>₹{{ number_format($item->total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if ($loop->last)
    <div class="totals-wrapper">
        <table class="totals-table">
            <tr>
                <td>Subtotal:</td>
                <td>₹{{ number_format($subtotal, 2) }}</td>
            </tr>

            <tr>
                <td>Discount ({{ $discount_type }}):</td>
                <td>₹{{ number_format($discountValue, 2) }}</td>
            </tr>

            <tr class="border-top fw-bold fs-18">
                <td>Grand Total:</td>
                <td>₹{{ number_format($data->price, 2) }}</td>
            </tr>
        </table>
        <div style="clear: both;"></div>
    </div>
    @endif

    @if(!$loop->last)
    <div style="page-break-after: always;"></div>
    @endif

    @endforeach

</body>

</html>
