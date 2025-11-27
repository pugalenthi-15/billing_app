@extends('layouts.app')
@section('content')
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

    <nav class="navbar navbar-light bg-light mt-2 mb-4 p-3 rounded shadow-sm">
        <span class="navbar-brand mb-0 h1">{{ $page_title }}</span>
    </nav>

    <div class="container mt-5">
        <h1 class="mb-4">{{ $page_title }}</h1>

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

        <form class="row g-3" method="POST" action="{{ route('bill.update', $data->id) }}">
            @csrf
            @method('PUT')
            <div class="col-md-3">
                <label for="gst_type" class="form-label  d-block"><b> GST Type : </b> </label>
                <div class="d-flex gap-3">

                    <div class="form-check form-check-inline">
                        <input type="radio" id="inclusive_gst" name="gst_type" value="inc" class="form-check-input">
                        <label for="inclusive_gst" class="form-check-label">Inclusive GST</label>
                    </div>

                    <div class="form-check form-check-inline">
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
                <label class="form-label d-block"><b>Discount Type :</b></label>
                <div class="d-flex gap-3">
                    <div class="form-check">
                        <input type="radio" id="dis_percentage" name="discount_type" value="1" class="form-check-input" {{ old('discount_type', $data->discount_type ?? '') == '1' ? 'checked' : '' }}>
                        <label for="dis_percentage" class="form-check-label">Percentage</label>
                    </div>
                    <div class="form-check">
                        <input type="radio" id="dis_value" name="discount_type" value="0" class="form-check-input" {{ old('discount_type', $data->discount_type ?? '') == '0' ? 'checked' : '' }}>
                        <label for="dis_value" class="form-check-label">Value</label>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <label for="discount_value" class="form-label">Discount Value</label>
                <input type="text"
                    class="form-control"
                    id="discount_value"
                    name="discount_value"
                    value="{{ old('discount_value', $data->discount ?? '') }}"
                    placeholder="Enter Discount Value">
            </div>
            <div class="col-md-6">
                <label for="customer_id" class="form-label">Customer</label>
                <select class="form-control" id="customer_id" name="customer_id" required>
                    <option value="">-- Select Customer --</option>
                    @foreach ($customers as $id => $name)
                    <option value="{{ $id }}" {{ old('customer_id', $data->customer_id) == $id ? 'selected' : '' }}>
                        {{ $name }}
                    </option>
                    @endforeach
                </select>
                @error('customer_id')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="tot_items" class="form-label">Total Items</label>
                <input type="text" class="form-control" id="tot_items" name="tot_items" readonly>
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
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $items = old('items') ?? $data->billing_items->toArray();
                        $items = is_array($items) ? $items : [];
                        $rowIndex = count($items);
                        @endphp

                        @if(count($items) > 0)
                        @foreach($items as $index => $item)
                        <tr>
                            <td>
                                <select class="form-control product-select" name="items[{{ $loop->index }}][product]" required>
                                    <option value="">-- Select product --</option>
                                    @foreach ($products as $id => $name)
                                    <option value="{{ $id }}"
                                        {{ old("items.{$loop->index}.product", $item['product_id'] ?? $item['product'] ?? '') == $id ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                    @endforeach
                                </select>
                            </td>
                            <td><input type="number" name="items[{{ $loop->index }}][qty]" class="form-control qty-input" min="1" value="{{ old("items.{$loop->index}.qty", $item['qty'] ?? $item['quantity'] ?? 1) }}" required></td>
                            <td><input type="number" step="0.01" name="items[{{ $loop->index }}][price]" class="form-control price-input" readonly value="{{ old("items.{$loop->index}.price", $item['price'] ?? '') }}"></td>
                            <td><input type="number" step="0.01" name="items[{{ $loop->index }}][qty_price]" class="form-control" readonly></td>
                            <td><input type="number" step="0.01" name="items[{{ $loop->index }}][discount]" class="form-control" readonly></td>
                            <td><input type="number" step="0.01" name="items[{{ $loop->index }}][gst_price]" class="form-control" readonly></td>
                            <td><input type="number" step="0.01" name="items[{{ $loop->index }}][total]" class="form-control " readonly></td>
                            <td class="text-center align-middle">
                                @if($loop->last)
                                <button type="button" class="btn btn-success btn-sm addRow">+</button>
                                @else
                                <button type="button" class="btn btn-danger btn-sm removeRow">–</button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td><select class="form-control product-select" name="items[0][product]" required>
                                    <option value="">-- Select product --</option>@foreach($products as $id => $name)<option value="{{ $id }}">{{ $name }}</option>@endforeach
                                </select></td>
                            <td><input type="number" name="items[0][qty]" class="form-control qty-input" min="1" value="1" required></td>
                            <td><input type="number" step="0.01" name="items[0][price]" class="form-control price-input" readonly></td>
                            <td><input type="number" step="0.01" name="items[0][subtotal]" class="form-control" readonly></td>
                            <td><input type="number" step="0.01" name="items[0][gst_amount]" class="form-control" readonly></td>
                            <td><input type="number" step="0.01" name="items[0][total]" class="form-control" readonly></td>
                            <td class="text-center"><button type="button" class="btn btn-success btn-sm addRow">+</button></td>
                        </tr>
                        @php $rowIndex = 1; @endphp
                        @endif
                    </tbody>
                </table>

                <!-- Hidden field for next index -->
                <input type="hidden" id="nextIndex" value="{{ $rowIndex }}">

                <!-- Grand Total Display -->
                <div class="col-12 mt-3">
                    <div class="text-end">
                        <h4>Grand Total: <span id="grand_total_display" class="text-success fw-bold">₹0.00</span></h4>
                    </div>
                </div>
            </div>

            <div class="col-12 d-flex justify-content-between mt-4">
                <a href="{{ route('bill.index') }}" class="btn btn-secondary px-4">Back</a>
                <button type="submit" class="btn btn-primary px-4">Update Bill</button>
            </div>
        </form>
    </div>
</main>

<!-- <script>
    document.addEventListener("DOMContentLoaded", function() {
        let nextIndex = parseInt(document.getElementById("nextIndex").value) || 0;

        // Restore saved GST settings
        const savedGstType = "{{ $data->gst_type ?? 'excl' }}";
        const savedGstValue = "{{ $data->gst_value ?? '' }}";

        if (savedGstType === 'inc') {
            document.getElementById("inclusive_gst").checked = true;
        } else {
            document.getElementById("exclusive_gst").checked = true;
        }
        document.getElementById("gst_value").value = savedGstValue;

        function isInclusive() {
            return document.getElementById("inclusive_gst").checked;
        }

        function getGstRate() {
            return (parseFloat(document.getElementById("gst_value").value) || 0) / 100;
        }

        function calculateRow(row) {
            const qtyInput = row.querySelector("input[name*='[qty]']");
            const priceInput = row.querySelector("input[name*='[price]']");
            const qtyPriceEl = row.querySelector("input[name*='[qty_price]']"); // Base after discount (for GST)
            const discountEl = row.querySelector("input[name*='[discount]']"); // Discount Amount
            const gstPriceEl = row.querySelector("input[name*='[gst_price]']"); // GST Amount
            const totalEl = row.querySelector("input[name*='[total]']"); // Final Total

            const qty = parseFloat(qtyInput.value) || 0;
            const unitPrice = parseFloat(priceInput.value) || 0;
            const discountPercent = parseFloat(row.dataset.discountPercent) || 0;

            // 1. Base amount before discount
            const baseAmount = qty * unitPrice;

            // 2. Calculate discount amount
            const discountAmount = baseAmount * (discountPercent / 100);

            // 3. Amount after discount (this is taxable amount)
            const taxableAmount = baseAmount - discountAmount;

            // 4. GST Calculation
            const gstRate = getGstRate();
            const gstAmount = taxableAmount * gstRate;

            let subtotal = 0;
            let finalTotal = 0;

            if (isInclusive()) {
                // Inclusive GST: Total = taxable amount (after discount), GST is embedded
                finalTotal = taxableAmount;
                subtotal = taxableAmount / (1 + gstRate);
            } else {
                // Exclusive GST
                subtotal = taxableAmount;
                finalTotal = taxableAmount + gstAmount;
            }

            // Update fields
            qtyPriceEl.value = subtotal.toFixed(2); // Base amount (after discount, before GST)
            discountEl.value = discountAmount.toFixed(2); // Show discount amount
            gstPriceEl.value = gstAmount.toFixed(2); // GST amount
            totalEl.value = finalTotal.toFixed(2); // Final payable
        }

        function recalculateAll() {
            document.querySelectorAll("#dynamicTable tbody tr").forEach(calculateRow);
            updateGrandTotal();
            updateTotalItems();
        }

        function updateGrandTotal() {
            let grand = 0;
            document.querySelectorAll("input[name*='[total]']").forEach(input => {
                grand += parseFloat(input.value) || 0;
            });
            document.getElementById("grand_total_display").textContent = "₹" + grand.toFixed(2);
        }

        function updateTotalItems() {
            const count = document.querySelectorAll("#dynamicTable tbody tr").length;
            document.getElementById("tot_items").value = count;
        }

        function refreshButtons() {
            const rows = document.querySelectorAll("#dynamicTable tbody tr");
            rows.forEach((row, i) => {
                const actionCell = row.cells[row.cells.length - 1];
                if (i === rows.length - 1) {
                    actionCell.innerHTML = '<button type="button" class="btn btn-success btn-sm addRow">+</button>';
                } else {
                    actionCell.innerHTML = '<button type="button" class="btn btn-danger btn-sm removeRow">–</button>';
                }
            });
        }

        // Add New Row
        document.addEventListener("click", function(e) {
            if (e.target.classList.contains("addRow")) {
                const tbody = document.querySelector("#dynamicTable tbody");
                const tr = document.createElement("tr");
                tr.dataset.discountPercent = "0"; // default

                tr.innerHTML = `
                <td>
                    <select class="form-control product-select" name="items[${nextIndex}][product]" required>
                        <option value="">-- Select product --</option>
                        @foreach ($products as $id => $name)
                            <option value="{{ $id }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </td>
                <td><input type="number" name="items[${nextIndex}][qty]" class="form-control qty-input" min="1" value="1" required></td>
                <td><input type="number" step="0.01" name="items[${nextIndex}][price]" class="form-control price-input" readonly></td>
                <td><input type="number" step="0.01" name="items[${nextIndex}][qty_price]" class="form-control" readonly></td>
                <td><input type="number" step="0.01" name="items[${nextIndex}][discount]" class="form-control" readonly></td>
                <td><input type="number" step="0.01" name="items[${nextIndex}][gst_price]" class="form-control" readonly></td>
                <td><input type="number" step="0.01" name="items[${nextIndex}][total]" class="form-control fw-bold text-primary" readonly></td>
                <td class="text-center align-middle"></td>
                `;

                tbody.appendChild(tr);
                nextIndex++;
                document.getElementById("nextIndex").value = nextIndex;
                refreshButtons();
                updateTotalItems();
            }

            if (e.target.classList.contains("removeRow")) {
                if (document.querySelectorAll("#dynamicTable tbody tr").length > 1) {
                    e.target.closest("tr").remove();
                    refreshButtons();
                    recalculateAll();
                }
            }
        });

        // Product Selection → Fetch Price + Discount %
        document.addEventListener("change", function(e) {
            if (e.target.classList.contains("product-select") && e.target.value) {
                const row = e.target.closest("tr");
                const priceInput = row.querySelector("input[name*='[price]']");

                fetch("{{ route('get-product-price') }}?product_id=" + e.target.value)
                    .then(r => r.json())
                    .then(d => {
                        priceInput.value = d.price || 0;
                        row.dataset.discountPercent = d.discount_percent || 0; // Store discount %
                        calculateRow(row);
                        updateGrandTotal();
                    })
                    .catch(() => {
                        priceInput.value = 0;
                        row.dataset.discountPercent = 0;
                    });
            }
        });

        // Qty Change
        document.addEventListener("input", function(e) {
            if (e.target.name && e.target.name.includes("[qty]")) {
                calculateRow(e.target.closest("tr"));
                updateGrandTotal();
            }
        });

        // GST Type or Value Change
        document.getElementById("inclusive_gst").addEventListener("change", recalculateAll);
        document.getElementById("exclusive_gst").addEventListener("change", recalculateAll);
        document.getElementById("gst_value").addEventListener("input", recalculateAll);

        // Initialize
        refreshButtons();
        updateTotalItems();

        // Critical: Run after old data is loaded
        setTimeout(() => {
            // Also set discount_percent for already loaded rows (from old data)
            document.querySelectorAll("#dynamicTable tbody tr").forEach(row => {
                const select = row.querySelector(".product-select");
                if (select && select.value) {
                    // Re-fetch to get discount_percent if not already set
                    if (!row.dataset.discountPercent) {
                        fetch("{{ route('get-product-price') }}?product_id=" + select.value)
                            .then(r => r.json())
                            .then(d => {
                                row.dataset.discountPercent = d.discount_percent || 0;
                                calculateRow(row);
                            });
                    }
                }
            });
            recalculateAll();
        }, 200);
    });
</script>-->
<!-- <script>
    document.addEventListener("DOMContentLoaded", function() {
        let nextIndex = parseInt(document.getElementById("nextIndex").value) || 0;

        // Restore saved values
        const savedGstType = "{{ $data->gst_type ?? 'excl' }}";
        const savedGstValue = "{{ $data->gst_value ?? '' }}";
        const savedDiscountType = "{{ old('discount_type', $data->discount_type ?? '0') }}";
        const savedDiscountValue = "{{ old('discount_value', $data->discount_value ?? '') }}";

        if (savedGstType === 'inc') {
            document.getElementById("inclusive_gst").checked = true;
        } else {
            document.getElementById("exclusive_gst").checked = true;
        }
        document.getElementById("gst_value").value = savedGstValue;

        // Restore discount type
        if (savedDiscountType === '1') {
            document.getElementById("dis_percentage").checked = true;
        } else {
            document.getElementById("dis_value").checked = true;
        }
        document.getElementById("discount_value").value = savedDiscountValue;

        function isInclusive() {
            return document.getElementById("inclusive_gst").checked;
        }

        function getGstRate() {
            return (parseFloat(document.getElementById("gst_value").value) || 0) / 100;
        }

        function getGlobalDiscountType() {
            return document.querySelector('input[name="discount_type"]:checked')?.value || '0';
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

            // 2. Product-level discount
            const productDiscountAmount = baseAmount * (productDiscountPercent / 100);
            const amountAfterProductDiscount = baseAmount - productDiscountAmount;

            // 3. GST Calculation
            const gstRate = getGstRate();
            const gstAmount = amountAfterProductDiscount * gstRate;

            let taxableAmount = amountAfterProductDiscount;
            let finalItemTotal = 0;

            if (isInclusive()) {
                finalItemTotal = taxableAmount;
                taxableAmount = taxableAmount / (1 + gstRate); // Back-calculate base
            } else {
                finalItemTotal = taxableAmount + gstAmount;
            }

            // Update row fields
            qtyPriceInput.value = amountAfterProductDiscount.toFixed(2);
            discountInput.value = productDiscountAmount.toFixed(2);
            gstInput.value = gstAmount.toFixed(2);
            totalInput.value = finalItemTotal.toFixed(2);
        }

        function updateGrandTotal() {
            let subtotal = 0;
            document.querySelectorAll("input[name*='[total]']").forEach(el => {
                subtotal += parseFloat(el.value) || 0;
            });

            const discountType = getGlobalDiscountType();
            const discountValue = getGlobalDiscountValue();

            let discountAmount = 0;
            if (discountType === '1') {
                discountAmount = subtotal * (discountValue / 100);
            } else {
                discountAmount = discountValue;
            }
            discountAmount = Math.min(discountAmount, subtotal); // Don't go negative

            const finalGrandTotal = subtotal - discountAmount;

            const display = document.getElementById("grand_total_display");
            if (display) {
                display.textContent = `₹${finalGrandTotal.toFixed(2)}`;
            }

            // Optional: Show discount breakdown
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
            updateGrandTotal();
        }

        function updateTotalItems() {
            document.getElementById("tot_items").value = document.querySelectorAll("#dynamicTable tbody tr").length;
        }

        function refreshButtons() {
            const rows = document.querySelectorAll("#dynamicTable tbody tr");
            rows.forEach((row, i) => {
                const cell = row.cells[row.cells.length - 1];
                if (i === rows.length - 1) {
                    cell.innerHTML = '<button type="button" class="btn btn-success btn-sm addRow">+</button>';
                } else {
                    cell.innerHTML = '<button type="button" class="btn btn-danger btn-sm removeRow">–</button>';
                }
            });
        }

        // Add Row
        document.addEventListener("click", function(e) {
            if (e.target.classList.contains("addRow")) {
                const tbody = document.querySelector("#dynamicTable tbody");
                const tr = document.createElement("tr");
                tr.dataset.discountPercent = "0";

                tr.innerHTML = `
                    <td>
                        <select class="form-control product-select" name="items[${nextIndex}][product]" required>
                            <option value="">-- Select product --</option>
                            @foreach ($products as $id => $name)
                                <option value="{{ $id }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td><input type="number" name="items[${nextIndex}][qty]" class="form-control qty-input" min="1" value="1" required></td>
                    <td><input type="number" step="0.01" name="items[${nextIndex}][price]" class="form-control price-input" readonly></td>
                    <td><input type="number" step="0.01" name="items[${nextIndex}][qty_price]" class="form-control bg-light" readonly></td>
                    <td><input type="number" step="0.01" name="items[${nextIndex}][discount]" class="form-control bg-light" readonly></td>
                    <td><input type="number" step="0.01" name="items[${nextIndex}][gst_price]" class="form-control bg-light" readonly></td>
                    <td><input type="number" step="0.01" name="items[${nextIndex}][total]" class="form-control fw-bold text-primary" readonly></td>
                    <td class="text-center align-middle"></td>
                `;

                tbody.appendChild(tr);
                nextIndex++;
                document.getElementById("nextIndex").value = nextIndex;
                refreshButtons();
                updateTotalItems();
            }

            if (e.target.classList.contains("removeRow")) {
                if (document.querySelectorAll("#dynamicTable tbody tr").length > 1) {
                    e.target.closest("tr").remove();
                    refreshButtons();
                    recalculateAll();
                    updateTotalItems();
                }
            }
        });

        // Product select → fetch price + discount %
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
                        updateGrandTotal();
                    });
            }
        });

        // Qty change
        document.addEventListener("input", function(e) {
            if (e.target.name && e.target.name.includes("[qty]")) {
                calculateRow(e.target.closest("tr"));
                updateGrandTotal();
            }
        });

        // GST, Discount Type/Value change → recalculate all
        document.querySelectorAll('input[name="gst_type"], #gst_value, input[name="discount_type"], #discount_value').forEach(el => {
            el.addEventListener("change", recalculateAll);
            el.addEventListener("input", recalculateAll);
        });

        // Initialize
        refreshButtons();
        updateTotalItems();

        // Critical: Re-fetch discount % for existing rows + recalculate
        setTimeout(() => {
            document.querySelectorAll("#dynamicTable tbody tr").forEach(row => {
                const select = row.querySelector(".product-select");
                if (select && select.value && !row.dataset.discountPercent) {
                    fetch("{{ route('get-product-price') }}?product_id=" + select.value)
                        .then(r => r.json())
                        .then(d => {
                            row.dataset.discountPercent = d.discount_percent || 0;
                            calculateRow(row);
                        });
                } else {
                    calculateRow(row);
                }
            });
            recalculateAll();
        }, 200);
    });
</script> -->

<script>
    document.addEventListener("DOMContentLoaded", function() {
        let nextIndex = parseInt(document.getElementById("nextIndex").value) || 0;

        // Restore saved values
        const savedGstType = "{{ $data->gst_type ?? 'excl' }}";
        const savedGstValue = "{{ $data->gst_value ?? '' }}";
        const savedDiscountType = "{{ old('discount_type', $data->discount_type ?? '0') }}";
        const savedDiscountValue = "{{ old('discount_value', $data->discount_value ?? '') }}";

        // Set GST Type
        if (savedGstType === 'inc') {
            document.getElementById("inclusive_gst").checked = true;
        } else {
            document.getElementById("exclusive_gst").checked = true;
        }
        document.getElementById("gst_value").value = savedGstValue || '';

        // Set Discount Type & Value
        if (savedDiscountType === '1') {
            document.getElementById("dis_percentage").checked = true;
        } else {
            document.getElementById("dis_value").checked = true;
        }
        document.getElementById("discount_value").value = savedDiscountValue || '';

        function isInclusive() {
            return document.getElementById("inclusive_gst").checked;
        }

        function getGstRate() {
            return (parseFloat(document.getElementById("gst_value").value) || 0) / 100;
        }

        function getGlobalDiscountType() {
            return document.querySelector('input[name="discount_type"]:checked')?.value || '0';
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

            if (!qtyInput || !priceInput) return;

            const qty = parseFloat(qtyInput.value) || 0;
            const unitPrice = parseFloat(priceInput.value) || 0;
            const productDiscountPercent = parseFloat(row.dataset.discountPercent) || 0;

            // Base amount
            const baseAmount = qty * unitPrice;

            // Product-level discount
            const productDiscountAmount = baseAmount * (productDiscountPercent / 100);
            const amountAfterProductDiscount = baseAmount - productDiscountAmount;

            // GST Calculation
            const gstRate = getGstRate();
            let gstAmount = amountAfterProductDiscount * gstRate;
            let taxableAmount = amountAfterProductDiscount;
            let finalItemTotal = 0;

            if (isInclusive() && gstRate > 0) {
                // Inclusive: Price includes GST → derive taxable base
                taxableAmount = amountAfterProductDiscount / (1 + gstRate);
                gstAmount = amountAfterProductDiscount - taxableAmount;
                finalItemTotal = amountAfterProductDiscount;
            } else {
                // Exclusive: GST added on top
                finalItemTotal = amountAfterProductDiscount + gstAmount;
            }

            // Update fields
            qtyPriceInput.value = amountAfterProductDiscount.toFixed(2);
            discountInput.value = productDiscountAmount.toFixed(2);
            gstInput.value = gstAmount.toFixed(2);
            totalInput.value = finalItemTotal.toFixed(2);
        }

        function updateGrandTotal() {
            let subtotal = 0;
            document.querySelectorAll("input[name*='[total]']").forEach(el => {
                subtotal += parseFloat(el.value) || 0;
            });

            const discountType = getGlobalDiscountType();
            const discountValue = getGlobalDiscountValue();

            let discountAmount = 0;
            if (discountValue > 0) {
                if (discountType === '1') {
                    discountAmount = subtotal * (discountValue / 100);
                } else {
                    discountAmount = discountValue;
                }
            }
            discountAmount = Math.min(discountAmount, subtotal); // Prevent negative

            const finalGrandTotal = subtotal - discountAmount;

            // Update display
            const display = document.getElementById("grand_total_display");
            if (display) {
                display.textContent = `₹${finalGrandTotal.toFixed(2)}`;
            }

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
                breakdown.innerHTML = `Grand Total: ₹${finalGrandTotal.toFixed(2)}`;
            }
        }

        function recalculateAll() {
            document.querySelectorAll("#dynamicTable tbody tr").forEach(calculateRow);
            updateGrandTotal();
        }

        function updateTotalItems() {
            document.getElementById("tot_items").value = document.querySelectorAll("#dynamicTable tbody tr").length;
        }

        function refreshButtons() {
            const rows = document.querySelectorAll("#dynamicTable tbody tr");
            rows.forEach((row, i) => {
                const cell = row.cells[row.cells.length - 1];
                if (i === rows.length - 1) {
                    cell.innerHTML = '<button type="button" class="btn btn-success btn-sm addRow">+</button>';
                } else {
                    cell.innerHTML = '<button type="button" class="btn btn-danger btn-sm removeRow">–</button>';
                }
            });
        }

        // Add Row
        document.addEventListener("click", function(e) {
            if (e.target.classList.contains("addRow")) {
                const tbody = document.querySelector("#dynamicTable tbody");
                const tr = document.createElement("tr");
                tr.dataset.discountPercent = "0";

                tr.innerHTML = `
                    <td>
                        <select class="form-control product-select" name="items[${nextIndex}][product]" required>
                            <option value="">-- Select product --</option>
                            @foreach ($products as $id => $name)
                                <option value="{{ $id }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td><input type="number" name="items[${nextIndex}][qty]" class="form-control qty-input" min="1" value="1" required></td>
                    <td><input type="number" step="0.01" name="items[${nextIndex}][price]" class="form-control price-input" readonly></td>
                    <td><input type="number" step="0.01" name="items[${nextIndex}][qty_price]" class="form-control bg-light" readonly></td>
                    <td><input type="number" step="0.01" name="items[${nextIndex}][discount]" class="form-control bg-light" readonly></td>
                    <td><input type="number" step="0.01" name="items[${nextIndex}][gst_price]" class="form-control bg-light" readonly></td>
                    <td><input type="number" step="0.01" name="items[${nextIndex}][total]" class="form-control fw-bold text-primary" readonly></td>
                    <td class="text-center align-middle"></td>
                `;

                tbody.appendChild(tr);
                nextIndex++;
                document.getElementById("nextIndex").value = nextIndex;
                refreshButtons();
                updateTotalItems();
            }

            if (e.target.classList.contains("removeRow")) {
                if (document.querySelectorAll("#dynamicTable tbody tr").length > 1) {
                    e.target.closest("tr").remove();
                    refreshButtons();
                    recalculateAll();
                    updateTotalItems();
                }
            }
        });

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
                        updateGrandTotal();
                    })
                    .catch(err => {
                        console.error("Fetch error:", err);
                        priceField.value = 0;
                        row.dataset.discountPercent = 0;
                    });
            }
        });

        document.addEventListener("input", function(e) {
            if (e.target.name && e.target.name.includes("[qty]")) {
                calculateRow(e.target.closest("tr"));
                updateGrandTotal();
            }
        });

        document.querySelectorAll('input[name="gst_type"], #gst_value, input[name="discount_type"], #discount_value').forEach(el => {
            el.addEventListener("change", recalculateAll);
            el.addEventListener("input", recalculateAll);
        });

        refreshButtons();
        updateTotalItems();

        setTimeout(() => {
            let pendingFetches = 0;

            document.querySelectorAll("#dynamicTable tbody tr").forEach(row => {
                const select = row.querySelector(".product-select");
                const priceField = row.querySelector("input[name*='[price]']");

                if (select && select.value && (!row.dataset.discountPercent || !priceField.value)) {
                    pendingFetches++;
                    fetch("{{ route('get-product-price') }}?product_id=" + select.value)
                        .then(r => r.json())
                        .then(d => {
                            priceField.value = d.price || 0;
                            row.dataset.discountPercent = d.discount_percent || 0;
                            calculateRow(row);
                        })
                        .finally(() => {
                            if (--pendingFetches === 0) {
                                recalculateAll(); 
                            }
                        });
                } else {
                    calculateRow(row);
                }
            });

            if (pendingFetches === 0) {
                recalculateAll();
            }
        }, 300); 
    });
</script>
@endsection