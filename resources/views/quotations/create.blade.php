@extends('layouts.app')

@section('content')
<style>
    :root {
        --qc-ink: #13112b;
        --qc-muted: #5c647d;
        --qc-cyan: #06b6d4;
        --qc-violet: #7c3aed;
        --qc-magenta: #ec4899;
        --qc-emerald: #10b981;
        --qc-cobalt: #2563eb;
    }

    .quotation-page {
        color: var(--qc-ink);
        font-family: 'DM Sans', 'Inter', sans-serif;
        padding-bottom: 30px;
    }

    /* 3D STUDIO BANNER */
    .quotation-banner {
        position: relative;
        overflow: hidden;
        padding: 26px 30px;
        border-radius: 24px;
        color: #ffffff;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    }

    .quotation-banner:before {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        right: 95px;
        top: -120px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
        pointer-events: none;
    }

    .quotation-banner:after {
        content: "";
        position: absolute;
        width: 200px;
        height: 200px;
        right: -35px;
        bottom: -100px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(236, 72, 153, 0.25), transparent 70%);
        pointer-events: none;
    }

    .banner-icon {
        width: 56px;
        height: 56px;
        min-width: 56px;
        border-radius: 17px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #ffffff;
        font-size: 22px;
        box-shadow:
            0 12px 22px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .quotation-banner h3 {
        font-family: 'Manrope', sans-serif;
        font-size: 23px;
        font-weight: 800;
        letter-spacing: -0.4px;
        color: #ffffff;
    }

    .btn-back-3d {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.24);
        color: #ffffff !important;
        border-radius: 12px;
        padding: 9px 16px;
        font-size: 12px;
        font-weight: 800;
        box-shadow: 0 8px 18px -6px rgba(0, 0, 0, 0.25);
        transition: all 0.22s ease;
    }

    .btn-back-3d:hover {
        background: #ffffff;
        color: var(--qc-ink) !important;
        border-color: #ffffff;
        transform: translateY(-2px);
    }

    /* 3D PANELS */
    .quotation-panel {
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 22px;
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        margin-bottom: 22px;
        overflow: hidden;
    }

    .panel-heading {
        padding: 18px 22px;
        border-bottom: 1px solid #e0e7ff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
    }

    .panel-heading h5 {
        margin: 0;
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        color: var(--qc-ink);
        font-size: 16px;
    }

    .panel-heading h5 i {
        color: var(--qc-violet);
    }

    .panel-body {
        padding: 22px;
    }

    .form-group label {
        font-weight: 800;
        color: var(--qc-ink);
        font-size: 12px;
        margin-bottom: 7px;
    }

    .form-control {
        height: 44px;
        border: 1px solid #dde4ff;
        border-radius: 12px;
        background: #ffffff;
        color: var(--qc-ink);
        font-size: 13px;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
        transition: all 0.2s ease;
    }

    textarea.form-control {
        height: auto;
    }

    .form-control:hover {
        border-color: #c7d2fe;
    }

    .form-control:focus {
        border-color: var(--qc-violet);
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
        background: #ffffff;
    }

    .btn-blue {
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 12px;
        padding: 10px 18px;
        font-size: 12.5px;
        font-weight: 800;
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
            inset 0 -2px 4px rgba(30, 27, 75, 0.25);
        transition: all 0.22s ease;
    }

    .btn-blue:hover {
        color: #ffffff !important;
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .btn-cancel-3d {
        background: linear-gradient(145deg, #ffffff, #f8faff);
        color: var(--qc-ink) !important;
        border: 1px solid #dde4ff;
        border-radius: 12px;
        padding: 10px 18px;
        font-size: 12.5px;
        font-weight: 800;
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
        transition: all 0.2s ease;
    }

    .btn-cancel-3d:hover {
        background: #eef2ff;
        color: var(--qc-violet) !important;
        border-color: #c7d2fe;
        transform: translateY(-2px);
    }

    .btn-remove {
        width: 34px;
        height: 34px;
        border: 1px solid #fbcfe8;
        border-radius: 10px;
        background: #fdf2f8;
        color: #be185d;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-remove:hover {
        background: linear-gradient(135deg, #ec4899, #be185d);
        border-color: transparent;
        color: #ffffff;
        transform: translateY(-1px);
    }

    .items-table {
        min-width: 950px;
        margin-bottom: 0;
    }

    .items-table thead th {
        background: #f5f7ff;
        color: var(--qc-muted);
        border: 0;
        border-bottom: 1px solid #dde4ff;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.65px;
        padding: 13px 9px;
        white-space: nowrap;
    }

    .items-table tbody td {
        padding: 10px 7px;
        vertical-align: middle;
        border-color: #eef2ff;
    }

    .items-table .form-control {
        min-width: 75px;
        height: 39px;
        padding: 6px 9px;
        font-size: 12.5px;
    }

    .items-table .product-select {
        min-width: 180px;
    }

    .items-table .product-name {
        min-width: 155px;
    }

    .total-card {
        background: linear-gradient(145deg, #ffffff 0%, #e0e7ff 100%);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 20px;
        padding: 20px;
        box-shadow:
            0 12px 26px -10px rgba(30, 27, 75, 0.14),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.9);
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 7px 0;
        font-size: 13px;
        color: var(--qc-muted);
    }

    .total-row strong {
        color: var(--qc-ink);
    }

    .total-row.grand {
        border-top: 1px dashed #c7d2fe;
        margin-top: 8px;
        padding-top: 13px;
        color: var(--qc-violet);
        font-family: 'Manrope', sans-serif;
        font-size: 19px;
        font-weight: 800;
    }

    .text-muted-small {
        color: var(--qc-muted);
        font-size: 11px;
    }

    @media(max-width:767px) {
        .quotation-banner { padding: 20px; }
        .panel-body { padding: 15px; }
        .quotation-banner h3 { font-size: 21px; }
    }
</style>

<div class="container-fluid quotation-page">

    <div class="quotation-banner mb-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap" style="position:relative;z-index:2;">
            <div class="d-flex align-items-center">
                <div class="banner-icon mr-3">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <div>
                    <h3 class="font-weight-bold mb-1">Create Quotation</h3>
                    <div style="color:#cbd5e1;font-size:12.5px;">
                        Prepare a professional quotation for your customer
                    </div>
                </div>
            </div>
            <a href="{{ route('quotations.index') }}" class="btn btn-back-3d mt-3 mt-md-0">
                <i class="fas fa-arrow-left mr-1"></i> Back to Quotations
            </a>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger" style="border-radius:14px;background:#fce7f3;color:#be185d;border:none;">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('quotations.store') }}" method="POST" id="quotationForm">
        @csrf

        <div class="quotation-panel">
            <div class="panel-heading">
                <h5><i class="fas fa-info-circle mr-2"></i>Quotation Details</h5>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-6 col-lg-4">
                        <div class="form-group">
                            <label>Customer</label>
                            <select name="customer_id" class="form-control">
                                <option value="">Walk-in / Select Customer</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}"
                                        {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }}
                                        @if(!empty($customer->phone))
                                            - {{ $customer->phone }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_id') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <div class="form-group">
                            <label>Quotation Date <span class="text-danger">*</span></label>
                            <input type="date" name="quotation_date" class="form-control"
                                   value="{{ old('quotation_date', now()->toDateString()) }}" required>
                            @error('quotation_date') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <div class="form-group">
                            <label>Valid Until <span class="text-danger">*</span></label>
                            <input type="date" name="valid_until" class="form-control"
                                   value="{{ old('valid_until', now()->addDays(7)->toDateString()) }}" required>
                            @error('valid_until') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="quotation-panel">
            <div class="panel-heading">
                <div>
                    <h5><i class="fas fa-shopping-basket mr-2"></i>Quotation Items</h5>
                    <small class="text-muted">Select a product or enter a custom item name.</small>
                </div>
                <button type="button" class="btn btn-blue btn-sm" id="addItemBtn">
                    <i class="fas fa-plus mr-1"></i> Add Item
                </button>
            </div>

            <div class="table-responsive">
                <table class="table items-table">
                    <thead>
                        <tr>
                            <th style="width:190px;">Product</th>
                            <th style="width:170px;">Item Name</th>
                            <th style="width:90px;">Quantity</th>
                            <th style="width:110px;">Rate (₹)</th>
                            <th style="width:105px;">Discount (₹)</th>
                            <th style="width:85px;">GST %</th>
                            <th style="width:120px;">Total (₹)</th>
                            <th style="width:55px;">Remove</th>
                        </tr>
                    </thead>
                    <tbody id="quotationItems">
                        <!-- Item rows are added through JavaScript -->
                    </tbody>
                </table>
            </div>

            <div class="panel-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Terms &amp; Conditions</label>
                            <textarea name="terms_conditions" rows="3" class="form-control"
                                      placeholder="Enter quotation terms and conditions...">{{ old('terms_conditions') }}</textarea>
                        </div>
                        <div class="form-group mb-0">
                            <label>Internal Notes</label>
                            <textarea name="notes" rows="2" class="form-control"
                                      placeholder="Optional notes...">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-5 offset-lg-1 mt-3 mt-md-0">
                        <div class="total-card">
                            <h6 class="font-weight-bold mb-3" style="color:var(--qc-ink);font-family:'Manrope',sans-serif;">
                                <i class="fas fa-calculator mr-2" style="color:var(--qc-violet);"></i>Quotation Summary
                            </h6>

                            <div class="total-row">
                                <span>Subtotal</span>
                                <strong id="subtotalDisplay">₹0.00</strong>
                            </div>

                            <div class="form-group mt-2 mb-2">
                                <label>Bill Discount Amount (₹)</label>
                                <input type="number" min="0" step="0.01"
                                       name="discount_type_value" id="billDiscount"
                                       class="form-control" value="{{ old('discount_type_value', 0) }}">
                            </div>

                            <div class="total-row">
                                <span>Taxable Amount</span>
                                <strong id="taxableDisplay">₹0.00</strong>
                            </div>
                            <div class="total-row">
                                <span>CGST</span>
                                <strong id="cgstDisplay">₹0.00</strong>
                            </div>
                            <div class="total-row">
                                <span>SGST</span>
                                <strong id="sgstDisplay">₹0.00</strong>
                            </div>
                            <div class="total-row grand">
                                <span>Grand Total</span>
                                <span id="grandTotalDisplay">₹0.00</span>
                            </div>
                            <small class="text-muted-small">
                                GST preview is split equally between CGST and SGST.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end flex-wrap mb-4">
            <a href="{{ route('quotations.index') }}" class="btn btn-cancel-3d mr-2 mb-2">
                Cancel
            </a>
            <button type="submit" class="btn btn-blue mb-2" id="saveQuotationBtn">
                <i class="fas fa-save mr-1"></i> Save Quotation
            </button>
        </div>
    </form>
</div>

{{-- Product options template --}}
<template id="itemRowTemplate">
    <tr class="quotation-item-row">
        <td>
            <select class="form-control product-select" name="items[__INDEX__][product_id]">
                <option value="">Custom Item</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}"
                        data-name="{{ $product->product_name }}"
                        data-rate="{{ $product->selling_price ?? 0 }}"
                        data-gst="{{ $product->gst_rate ?? 0 }}"
                        data-sku="{{ $product->sku ?? '' }}"
                        data-unit="{{ $product->unit ?? '' }}">
                        {{ $product->product_name }}{{ $product->sku ? ' - '.$product->sku : '' }}
                    </option>
                @endforeach
            </select>
        </td>
        <td>
            <input type="text" class="form-control product-name"
                   name="items[__INDEX__][product_name]" placeholder="Item name">
        </td>
        <td>
            <input type="number" min="0.001" step="0.001"
                   class="form-control item-quantity"
                   name="items[__INDEX__][quantity]" value="1" required>
        </td>
        <td>
            <input type="number" min="0" step="0.01"
                   class="form-control item-rate"
                   name="items[__INDEX__][rate]" value="0" required>
        </td>
        <td>
            <input type="number" min="0" step="0.01"
                   class="form-control item-discount"
                   name="items[__INDEX__][discount_amount]" value="0">
        </td>
        <td>
            <input type="number" min="0" max="100" step="0.01"
                   class="form-control item-gst"
                   name="items[__INDEX__][gst_rate]" value="0">
        </td>
        <td class="font-weight-bold text-nowrap item-total">₹0.00</td>
        <td class="text-center">
            <button type="button" class="btn-remove remove-item" title="Remove item">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    </tr>
</template>


<script>
document.addEventListener('DOMContentLoaded', function () {
    let itemIndex = 0;

    const itemsBody = document.getElementById('quotationItems');
    const template = document.getElementById('itemRowTemplate');
    const addButton = document.getElementById('addItemBtn');
    const billDiscount = document.getElementById('billDiscount');
    const form = document.getElementById('quotationForm');

    function money(value) {
        return '₹' + (Number(value) || 0).toFixed(2);
    }

    function addItemRow() {
        const html = template.innerHTML.replace(/__INDEX__/g, itemIndex++);
        itemsBody.insertAdjacentHTML('beforeend', html);
        calculateQuotation();
    }

    function calculateQuotation() {
        const rows = itemsBody.querySelectorAll('.quotation-item-row');
        let subtotal = 0;
        let taxableBeforeDiscount = 0;

        rows.forEach(row => {
            const qty = Math.max(0, parseFloat(row.querySelector('.item-quantity').value) || 0);
            const rate = Math.max(0, parseFloat(row.querySelector('.item-rate').value) || 0);
            const discount = Math.max(0, parseFloat(row.querySelector('.item-discount').value) || 0);
            const gst = Math.max(0, parseFloat(row.querySelector('.item-gst').value) || 0);

            const gross = qty * rate;
            const taxable = Math.max(0, gross - Math.min(discount, gross));

            subtotal += gross;
            taxableBeforeDiscount += taxable;

            row.querySelector('.item-total').textContent =
                money(taxable + (taxable * gst / 100));
        });

        const billDiscountValue = Math.max(0, parseFloat(billDiscount.value) || 0);
        const appliedDiscount = Math.min(billDiscountValue, taxableBeforeDiscount);
        const ratio = taxableBeforeDiscount > 0
            ? appliedDiscount / taxableBeforeDiscount : 0;

        let finalTaxable = 0;
        let totalGst = 0;

        rows.forEach(row => {
            const qty = Math.max(0, parseFloat(row.querySelector('.item-quantity').value) || 0);
            const rate = Math.max(0, parseFloat(row.querySelector('.item-rate').value) || 0);
            const discount = Math.max(0, parseFloat(row.querySelector('.item-discount').value) || 0);
            const gst = Math.max(0, parseFloat(row.querySelector('.item-gst').value) || 0);

            const taxable = Math.max(0, qty * rate - discount);
            const adjustedTaxable = Math.max(0, taxable - (taxable * ratio));

            finalTaxable += adjustedTaxable;
            totalGst += adjustedTaxable * gst / 100;
        });

        document.getElementById('subtotalDisplay').textContent = money(subtotal);
        document.getElementById('taxableDisplay').textContent = money(finalTaxable);
        document.getElementById('cgstDisplay').textContent = money(totalGst / 2);
        document.getElementById('sgstDisplay').textContent = money(totalGst / 2);
        document.getElementById('grandTotalDisplay').textContent = money(finalTaxable + totalGst);
    }

    addButton.addEventListener('click', addItemRow);
    billDiscount.addEventListener('input', calculateQuotation);

    itemsBody.addEventListener('change', function (event) {
        if (event.target.classList.contains('product-select')) {
            const select = event.target;
            const option = select.options[select.selectedIndex];
            const row = select.closest('tr');

            if (select.value) {
                row.querySelector('.product-name').value = option.dataset.name || '';
                row.querySelector('.item-rate').value = option.dataset.rate || 0;
                row.querySelector('.item-gst').value = option.dataset.gst || 0;
            }

            calculateQuotation();
        }
    });

    itemsBody.addEventListener('input', function (event) {
        if (event.target.matches('.item-quantity, .item-rate, .item-discount, .item-gst')) {
            calculateQuotation();
        }
    });

    itemsBody.addEventListener('click', function (event) {
        const button = event.target.closest('.remove-item');

        if (button) {
            button.closest('tr').remove();

            if (!itemsBody.querySelector('.quotation-item-row')) {
                addItemRow();
            } else {
                calculateQuotation();
            }
        }
    });

    form.addEventListener('submit', function (event) {
        let valid = true;

        itemsBody.querySelectorAll('.quotation-item-row').forEach(row => {
            const name = row.querySelector('.product-name').value.trim();
            const qty = parseFloat(row.querySelector('.item-quantity').value) || 0;
            const rate = parseFloat(row.querySelector('.item-rate').value);

            if (!name || qty <= 0 || isNaN(rate) || rate < 0) {
                valid = false;
            }
        });

        if (!valid) {
            event.preventDefault();
            alert('Please enter valid item name, quantity and rate.');
        }
    });

    // Automatically create the first item row.
    addItemRow();
});
</script>
@endsection
