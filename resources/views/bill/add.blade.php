@extends('layouts.app')
@section('content')
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

    <!-- Top Navbar -->
    <nav class="navbar navbar-light bg-light mt-2 mb-4 p-3 rounded shadow-sm">
        <span class="navbar-brand mb-0 h1">{{$page_title}}</span>
    </nav>

    <div class="container mt-5">

        <h1 class="mb-4">{{$page_title}}</h1>

        <form class="row g-3" method="{{ $method }}" action="{{ route($route) }}">
            @csrf
            @if($method === 'put' || $method === 'patch')
            @method($method)
            @endif
            @if ($errors->any())
            <div class="alert alert-danger">
                <strong>There are some errors:</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            <div class="col-md-3">
                <label class="form-label d-block"><b>GST Type :</b></label>

                <div class="d-flex gap-3">
                    <div class="form-check">
                        <input type="radio" id="inclusive_gst" name="gst_type" value="inc" class="form-check-input" checked>
                        <label for="inclusive_gst" class="form-check-label">Inclusive GST</label>
                    </div>

                    <div class="form-check">
                        <input type="radio" id="exclusive_gst" name="gst_type" value="excl" class="form-check-input">
                        <label for="exclusive_gst" class="form-check-label">Exclusive GST</label>
                    </div>
                </div>
            </div>



            <div class="col-md-3">
                <label for="gst_value" class="form-label">GST Value</label>
                <input type="text"
                    class="form-control"
                    id="gst_value"
                    name="gst_value"
                    placeholder="Enter GST Value in %">
            </div>

            <div class="col-md-3">
                <label class="form-label d-block"><b> Discount Type : </b> </label>
                <div class="d-flex gap-3">

                    <div class="form-check ">
                        <input type="radio" id="dis_percentage" name="discount_type" value="1" class="form-check-input" checked>
                        <label for="dis_percentage" class="form-check-label">Percentage</label>
                    </div>

                    <div class="form-check">
                        <input type="radio" id="dis_value" name="discount_type" value="0" class="form-check-input">
                        <label for="dis_value" class="form-check-label">Value</label>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <label for="gst_value" class="form-label">Discount Value</label>
                <input type="text"
                    class="form-control"
                    id="discount_value"
                    name="discount_value"
                    placeholder="Enter Discount Value ">
            </div>

            <div class="col-md-6">
                <label for="customer_id" class="form-label">Customer</label>
                <select class="form-control" id="customer_id" name="customer_id">
                    <option value="">-- Select Customer --</option>

                    @foreach ($customer as $id => $name)
                    <option value="{{ $id }}" {{ old('customer_id', $data->customer_id) == $id ? 'selected' : '' }}>
                        {{ $name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label for="tot_items" class="form-label">Total Items</label>
                <input type="text"
                    class="form-control"
                    id="tot_items"
                    name="tot_items"
                    readonly>
            </div>
            <div class="col-12 mt-4">
                <h5>Order Items</h5>

                <table class="table table-bordered" id="dynamicTable">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Product Price</th>
                            <th>Subtotal</th>
                            <th>Product Discount</th>
                            <th>GST</th>
                            <th>Total</th>
                            <th width="50px">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>
                                <select class="form-control product-select" id="items[0][product]" name="items[0][product]">
                                    <option value="">-- Select product --</option>

                                    @foreach ($products as $id => $name)
                                    <option value="{{ $id }}" {{ old('product_id', $data->product_id) == $id ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="text" name="items[0][qty]" class="form-control" placeholder="Qty">
                            </td>
                            <td>
                                <input type="text" name="items[0][price]" class="form-control" placeholder="Price">
                            </td>
                            <td>
                                <input type="text" name="items[0][qty_price]" class="form-control" placeholder="Qty Price">
                            </td>
                            <td>
                                <input type="text" name="items[0][discount]" class="form-control" placeholder="Discount">
                            </td>
                            <td>
                                <input type="text" name="items[0][gst_price]" class="form-control" placeholder="GST">
                            </td>
                            <td>
                                <input type="text" name="items[0][total]" class="form-control fw-bold text-primary" placeholder="Total">
                            </td>
                            <td>
                                <button type="button" class="btn btn-success btn-sm addRow">+</button>
                            </td>
                        </tr>

                    </tbody>
                </table>

                <div class="col-12 mt-3">
                    <div class="text-end">
                        <h4>Grand Total: <span id="grand_total_display" class="text-success fw-bold">₹0.00</span></h4>
                    </div>
                </div>
            </div>


            <div class="col-12 d-flex justify-content-between mt-3">
                <a href="{{ route('products.index') }}" class="btn btn-secondary px-4">Back</a>
                <button type="submit" class="btn btn-primary px-4">
                    {{ $method === 'post' ? 'Create' : 'Update' }}
                </button>
            </div>
        </form>
    </div>

</main>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const gstValueInput = document.getElementById("gst_value");

        function getGstRate() {
            return (parseFloat(gstValueInput.value) || 0) / 100;
        }

        function isInclusive() {
            return document.getElementById("inclusive_gst").checked;
        }

        function getGlobalDiscountType() {
            return document.querySelector('input[name="discount_type"]:checked')?.value || '0'; // '1' = %, '0' = fixed
        }

        function getGlobalDiscountValue() {
            return parseFloat(document.getElementById("discount_value").value) || 0;
        }

        function calculateRow(row) {
            const qtyInput = row.querySelector("input[name*='[qty]']");
            const priceInput = row.querySelector("input[name*='[price]']");
            const qtyPriceInput = row.querySelector("input[name*='[qty_price]']");
            const discountInput = row.querySelector("input[name*='[discount]']");
            const gstInput = row.querySelector("input[name*='[gst_price]']");
            const totalInput = row.querySelector("input[name*='[total]']");

            const qty = parseFloat(qtyInput.value) || 0;
            const unitPrice = parseFloat(priceInput.value) || 0;
            const productDiscountPercent = parseFloat(row.dataset.discountPercent) || 0;

            // 1. Base amount
            const baseAmount = qty * unitPrice;

            // 2. Product-level discount (percentage from product)
            const productDiscountAmount = baseAmount * (productDiscountPercent / 100);
            const amountAfterProductDiscount = baseAmount - productDiscountAmount;

            // 3. GST Calculation
            const gstRate = getGstRate();
            const gstAmount = amountAfterProductDiscount * gstRate;

            let taxableAmount = amountAfterProductDiscount;
            let finalItemTotal = 0;

            if (isInclusive()) {
                finalItemTotal = taxableAmount; // Customer pays this (includes GST)
                taxableAmount = taxableAmount - gstAmount; // Base before GST
            } else {
                finalItemTotal = taxableAmount + gstAmount; // Add GST on top
            }

            // Update row fields
            qtyPriceInput.value = amountAfterProductDiscount.toFixed(2); // After product discount
            discountInput.value = productDiscountAmount.toFixed(2); // Product discount amount
            gstInput.value = gstAmount.toFixed(2);
            totalInput.value = finalItemTotal.toFixed(2);

            updateGrandTotal();
        }

        function updateGrandTotal() {
            let subtotal = 0;
            document.querySelectorAll("input[name*='[total]']").forEach(el => {
                subtotal += parseFloat(el.value) || 0;
            });

            const discountType = getGlobalDiscountType();
            const discountValue = getGlobalDiscountValue();

            let discountAmount = 0;
            if (discountType === '1') { // Percentage
                discountAmount = subtotal * (discountValue / 100);
            } else { // Fixed Value
                discountAmount = discountValue;
            }

            // Ensure discount doesn't exceed subtotal
            discountAmount = Math.min(discountAmount, subtotal);

            const finalGrandTotal = subtotal - discountAmount;

            const display = document.getElementById("grand_total_display");
            if (display) {
                display.textContent = `₹${finalGrandTotal.toFixed(2)}`;
            }

            // Optional: Show discount breakdown (nice UX)
            let breakdown = document.getElementById("discount_breakdown");
            if (!breakdown) {
                breakdown = document.createElement("div");
                breakdown.id = "discount_breakdown";
                breakdown.className = "text-end text-muted small mt-2";
                document.querySelector(".col-12.mt-3").appendChild(breakdown);
            }
            if (discountAmount > 0) {
                const typeText = discountType === '1' ? `${discountValue}%` : `₹${discountValue}`;
                breakdown.innerHTML = `Subtotal: ₹${subtotal.toFixed(2)} | Discount (${typeText}): -₹${discountAmount.toFixed(2)}`;
            } else {
                breakdown.innerHTML = `Subtotal: ₹${subtotal.toFixed(2)}`;
            }
        }

        function recalculateAll() {
            document.querySelectorAll("#dynamicTable tbody tr").forEach(calculateRow);
        }

        // Add / Remove Row
        let rowIndex = 1;
        document.addEventListener("click", function(e) {
            if (e.target.classList.contains("addRow")) {
                const tr = document.createElement("tr");
                tr.dataset.discountPercent = "0";
                tr.innerHTML = `
                    <td>
                        <select class="form-control product-select" name="items[${rowIndex}][product]" required>
                            <option value="">-- Select product --</option>
                            @foreach ($products as $id => $name)
                                <option value="{{ $id }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td><input type="number" min="1" value="1" name="items[${rowIndex}][qty]" class="form-control qty-input"></td>
                    <td><input type="number" step="0.01" name="items[${rowIndex}][price]" class="form-control price-input" readonly></td>
                    <td><input type="number" step="0.01" name="items[${rowIndex}][qty_price]" class="form-control bg-light" readonly></td>
                    <td><input type="number" step="0.01" name="items[${rowIndex}][discount]" class="form-control bg-light" readonly></td>
                    <td><input type="number" step="0.01" name="items[${rowIndex}][gst_price]" class="form-control bg-light" readonly></td>
                    <td><input type="number" step="0.01" name="items[${rowIndex}][total]" class="form-control fw-bold text-primary" readonly></td>
                    <td><button type="button" class="btn btn-danger btn-sm removeRow">–</button></td>
                `;
                document.querySelector("#dynamicTable tbody").appendChild(tr);
                rowIndex++;
                updateItemCount();
            }

            if (e.target.classList.contains("removeRow")) {
                if (document.querySelectorAll("#dynamicTable tbody tr").length > 1) {
                    e.target.closest("tr").remove();
                    recalculateAll();
                    updateItemCount();
                }
            }
        });

        // Product selection → fetch price + discount %
        document.addEventListener("change", function(e) {
            if (e.target.classList.contains("product-select") && e.target.value) {
                const row = e.target.closest("tr");
                const priceField = row.querySelector("input[name*='[price]']");

                fetch("{{ route('get-product-price') }}?product_id=" + e.target.value)
                    .then(r => r.json())
                    .then(d => {
                        priceField.value = d.price || 0;
                        row.dataset.discountPercent = d.discount_percent || 0;
                        calculateRow(row);
                    })
                    .catch(err => console.error("Error fetching product:", err));
            }
        });

        // Qty change
        document.addEventListener("input", function(e) {
            if (e.target.name && e.target.name.includes("[qty]")) {
                calculateRow(e.target.closest("tr"));
            }
        });

        // GST & Discount changes → recalculate everything
        document.querySelectorAll('input[name="gst_type"], #gst_value, input[name="discount_type"], #discount_value').forEach(el => {
            el.addEventListener("change", () => {
                recalculateAll();
            });
            el.addEventListener("input", () => {
                recalculateAll();
            });
        });

        function updateItemCount() {
            document.getElementById("tot_items").value = document.querySelectorAll("#dynamicTable tbody tr").length;
        }

        // Initial load
        recalculateAll();
        updateItemCount();
    });
</script>

@endsection