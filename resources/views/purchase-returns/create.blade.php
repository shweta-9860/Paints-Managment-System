@extends('layouts.app')

@section('title', 'Create Purchase Return')
@section('page_title', 'Create Purchase Return')
@section('page_subtitle', 'Return purchased products and adjust supplier accounts')

@section('content')

<style>
    /* =========================================
       ZAPPAINTPRO - CREATE PURCHASE RETURN
       3D TACTILE STUDIO THEME
    ========================================= */

    .return-page {
        --cpr-ink: #13112b;
        --cpr-muted: #5c647d;
        --cpr-cyan: #06b6d4;
        --cpr-violet: #7c3aed;
        --cpr-magenta: #ec4899;
        --cpr-emerald: #10b981;
        --cpr-cobalt: #2563eb;
        color: var(--cpr-ink);
        font-family: 'DM Sans', 'Manrope', sans-serif;
        padding-bottom: 24px;
    }

    /* 3D Studio Hero Banner */
    .return-hero {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 24px;
        padding: 28px 30px;
        color: #fff;
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    }

    .return-hero:before {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        right: 115px;
        top: -120px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
        pointer-events: none;
    }

    .return-hero:after {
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

    .return-hero > .d-flex {
        position: relative;
        z-index: 2;
    }

    .return-hero h3 {
        font-family: 'Manrope', sans-serif;
        font-size: 24px;
        font-weight: 800;
        letter-spacing: -0.35px;
        margin-bottom: 7px;
    }

    .hero-breadcrumb {
        display: inline-block;
        font-size: 10px;
        color: #e0f7fa;
        background: linear-gradient(145deg, rgba(6, 182, 212, 0.22), rgba(124, 58, 237, 0.28));
        border: 1px solid rgba(255, 255, 255, 0.22);
        padding: 4px 11px;
        border-radius: 30px;
        font-weight: 800;
        letter-spacing: 0.85px;
    }

    .btn-return-back {
        position: relative;
        z-index: 3;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid rgba(255, 255, 255, 0.85);
        color: var(--cpr-ink) !important;
        border-radius: 13px;
        padding: 11px 19px;
        font-weight: 800;
        font-size: 12.5px;
        text-decoration: none !important;
        box-shadow: 0 8px 18px -6px rgba(0, 0, 0, 0.25);
        transition: all 0.22s ease;
    }

    .btn-return-back:hover {
        background: #ffffff;
        color: var(--cpr-violet) !important;
        transform: translateY(-2px);
        box-shadow: 0 14px 24px -6px rgba(0, 0, 0, 0.32);
    }

    /* Main Cards */
    .return-card {
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        margin-bottom: 22px;
        overflow: hidden;
        transition: box-shadow 0.24s ease;
    }

    .return-card:hover {
        box-shadow:
            0 20px 38px -12px rgba(30, 27, 75, 0.18),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
    }

    .return-card-header {
        padding: 19px 24px;
        border-bottom: 1px solid #e0e7ff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
    }

    .return-card-header h5 {
        display: flex;
        align-items: center;
        font-family: 'Manrope', sans-serif;
        font-size: 15.5px;
        font-weight: 800;
        margin: 0;
        color: var(--cpr-ink);
    }

    .section-icon {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        color: #ffffff;
        margin-right: 12px;
        border: 1px solid rgba(255, 255, 255, 0.45);
        box-shadow:
            0 8px 16px -6px rgba(124, 58, 237, 0.48),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .step-badge {
        padding: 6px 13px;
        border-radius: 30px;
        background: #f5f7ff;
        color: var(--cpr-violet);
        border: 1px solid #ddd6fe;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.65px;
    }

    .return-card-body {
        padding: 24px;
    }

    /* Form Controls */
    .return-page label {
        font-size: 12px;
        font-weight: 800;
        color: var(--cpr-ink);
        margin-bottom: 8px;
    }

    .return-page .form-control {
        height: 44px;
        border-radius: 12px;
        border: 1px solid #dde4ff;
        background: #ffffff;
        color: var(--cpr-ink);
        font-size: 12.5px;
        font-weight: 600;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
        transition: all 0.2s ease;
    }

    .return-page textarea.form-control {
        height: auto;
        min-height: 118px;
        padding-top: 12px;
        resize: vertical;
    }

    .return-page .form-control:hover {
        border-color: #c7d2fe;
    }

    .return-page .form-control:focus {
        border-color: var(--cpr-violet);
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
        background: #fff;
        outline: none;
    }

    .return-page .form-control::placeholder {
        color: #94a3b8;
        font-size: 12px;
        font-weight: 500;
    }

    .invoice-select {
        height: 48px !important;
        border: 1px solid #c7d2fe !important;
        background: #f5f7ff !important;
        font-weight: 700 !important;
        color: var(--cpr-ink) !important;
    }

    .invoice-select:focus {
        background: #fff !important;
        border-color: var(--cpr-violet) !important;
    }

    /* 3D Tactile Clay Invoice Information Boxes */
    .info-box {
        position: relative;
        overflow: hidden;
        background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 18px;
        padding: 15px 17px;
        height: 100%;
        box-shadow:
            0 12px 24px -10px rgba(30, 27, 75, 0.12),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
    }

    .info-box .info-label {
        color: var(--cpr-muted);
        font-size: 10.5px;
        text-transform: uppercase;
        font-weight: 800;
        letter-spacing: 0.65px;
        margin-bottom: 9px;
    }

    .info-box .info-label i {
        color: var(--cpr-violet);
    }

    .info-box .form-control {
        background: #fff;
    }

    /* Return Products Table */
    .return-table {
        margin-bottom: 0;
    }

    .return-table thead th {
        background: #f5f7ff;
        color: var(--cpr-muted);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.65px;
        border-top: 0;
        border-bottom: 1px solid #dde4ff;
        padding: 15px 12px;
        white-space: nowrap;
    }

    .return-table tbody td {
        padding: 14px 12px;
        vertical-align: middle;
        border-color: #eef2ff;
        font-size: 12.5px;
        color: var(--cpr-muted);
        background: #ffffff;
    }

    .return-table tbody tr {
        transition: background 0.18s ease;
    }

    .return-table tbody tr:hover td {
        background: #f8faff;
    }

    .return-qty {
        max-width: 115px;
        text-align: center;
        font-weight: 800 !important;
        color: var(--cpr-violet) !important;
        border-color: #c7d2fe !important;
        background: #f5f7ff !important;
    }

    .return-qty:focus {
        background: #fff !important;
    }

    .unit-price {
        font-weight: 700;
        color: var(--cpr-ink);
        white-space: nowrap;
    }

    .amount-text {
        font-weight: 800;
        color: var(--cpr-ink);
        white-space: nowrap;
    }

    .empty-state {
        padding: 44px 15px !important;
        color: var(--cpr-muted);
        text-align: center;
        font-size: 13px;
    }

    .empty-state i {
        display: block;
        font-size: 32px;
        margin-bottom: 11px;
        color: var(--cpr-violet);
        opacity: 0.55;
    }

    /* 3D Tactile Clay Return Summary */
    .total-panel {
        position: relative;
        overflow: hidden;
        background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 20px;
        padding: 22px;
        box-shadow:
            0 16px 32px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
        isolation: isolate;
    }

    .total-panel:before {
        content: "";
        position: absolute;
        z-index: -1;
        width: 120px;
        height: 120px;
        right: -35px;
        top: -35px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.38);
        pointer-events: none;
    }

    .total-panel .total-label {
        color: var(--cpr-muted);
        font-size: 12px;
        font-weight: 700;
    }

    .total-panel .grand-total {
        position: relative;
        z-index: 2;
        color: var(--cpr-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 28px;
        font-weight: 800;
        letter-spacing: -0.4px;
    }

    .total-panel hr {
        border-top: 1px dashed #c7d2fe;
    }

    .total-icon {
        position: relative;
        z-index: 2;
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #ffffff;
        font-size: 20px;
        box-shadow:
            0 10px 20px -6px rgba(124, 58, 237, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    /* Action Buttons */
    .btn-process {
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        border: 1px solid rgba(255, 255, 255, 0.28);
        color: #fff !important;
        border-radius: 13px;
        padding: 12px 23px;
        font-size: 12.5px;
        font-weight: 800;
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
            inset 0 -2px 4px rgba(30, 27, 75, 0.25);
        transition: all 0.22s ease;
    }

    .btn-process:hover {
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .btn-process:active {
        transform: translateY(1px);
    }

    .btn-cancel {
        background: linear-gradient(145deg, #ffffff, #f8faff);
        color: var(--cpr-ink) !important;
        border: 1px solid #dde4ff;
        border-radius: 13px;
        padding: 12px 22px;
        font-size: 12.5px;
        font-weight: 800;
        text-decoration: none !important;
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
        transition: all 0.2s ease;
    }

    .btn-cancel:hover {
        background: #eef2ff;
        color: var(--cpr-violet) !important;
        border-color: #c7d2fe;
        transform: translateY(-1px);
    }

    /* Validation Alert */
    .return-page .alert-danger {
        background: #fce7f3;
        color: #be185d;
        border: 1px solid #fbcfe8 !important;
        border-left: 4px solid #be185d !important;
        border-radius: 14px;
    }

    /* Responsive */
    @media(max-width:767px) {
        .return-hero {
            padding: 21px;
            border-radius: 20px;
        }

        .return-hero h3 {
            font-size: 20px;
        }

        .return-card {
            border-radius: 20px;
        }

        .return-card-body {
            padding: 17px;
        }

        .return-card-header {
            padding: 16px;
        }

        .return-card-header h5 {
            font-size: 13.5px;
        }

        .section-icon {
            width: 36px;
            height: 36px;
        }

        .total-panel {
            padding: 18px;
        }

        .total-panel .grand-total {
            font-size: 25px;
        }

        .btn-process,
        .btn-cancel {
            width: 100%;
            text-align: center;
            margin-right: 0 !important;
        }

        .return-table {
            min-width: 850px;
        }
    }
</style>

<div class="container-fluid return-page">

    <!-- Page Header -->
    <div class="return-hero mb-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap">
            <div>
                <div class="hero-breadcrumb mb-2">
                    PURCHASE MANAGEMENT / RETURNS
                </div>

                <h3>
                    <i class="fas fa-file-invoice mr-2"></i>
                    Create Purchase Return
                </h3>

                <p class="mb-0" style="color:#cbd5e1;font-size:13px;">
                    Return purchased products and adjust supplier accounts.
                </p>
            </div>

            <div class="mt-3 mt-md-0">
                <a href="{{ route('purchase-returns.index') }}"
                   class="btn btn-return-back">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Back to Returns
                </a>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm">
            <strong>
                <i class="fas fa-exclamation-circle mr-1"></i>
                Please correct the following:
            </strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('purchase-returns.store') }}"
          id="purchaseReturnForm">

        @csrf

        <!-- Invoice Selection -->
        <div class="return-card">

            <div class="return-card-header">
                <h5>
                    <span class="section-icon">
                        <i class="fas fa-file-invoice"></i>
                    </span>
                    Original Invoice Information
                </h5>

                <span class="step-badge">STEP 01</span>
            </div>

            <div class="return-card-body">

                <div class="row">

                    <div class="col-md-7 mb-3">
                        <label>
                            Select Purchase Invoice
                            <span class="text-danger">*</span>
                        </label>

                        <select name="purchase_invoice_id"
                                id="purchase_invoice_id"
                                class="form-control invoice-select"
                                required>

                            <option value="">
                                -- Choose Original Purchase Invoice --
                            </option>

                            @foreach($invoices as $invoice)
                                <option value="{{ $invoice->id }}"
                                    data-supplier="{{ $invoice->supplier->name ?? $invoice->supplier->supplier_name ?? '-' }}"
                                    data-date="{{ $invoice->invoice_date?->format('d-m-Y') ?? '' }}"
                                    data-items="{{ json_encode($invoice->items) }}"
                                    @selected(old('purchase_invoice_id') == $invoice->id)>

                                    {{ $invoice->invoice_number }}
                                    — {{ $invoice->supplier->name ?? $invoice->supplier->supplier_name ?? 'Supplier' }}

                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-5 mb-3">
                        <label>
                            Return Date
                            <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                               name="return_date"
                               class="form-control"
                               value="{{ old('return_date', date('Y-m-d')) }}"
                               required>
                    </div>

                </div>

                <div class="row mt-2">

                    <div class="col-md-6 mb-3">
                        <div class="info-box">

                            <div class="info-label">
                                <i class="fas fa-truck mr-1"></i>
                                Supplier Name
                            </div>

                            <input type="text"
                                   id="supplier_display"
                                   class="form-control"
                                   placeholder="Enter supplier name"
                                   value="{{ old('supplier_display') }}">

                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="info-box" style="background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);">

                            <div class="info-label">
                                <i class="fas fa-calendar-alt mr-1"></i>
                                Original Invoice Date
                            </div>

                            <input type="text"
                                   id="invoice_date_display"
                                   class="form-control"
                                   placeholder="Enter original invoice date"
                                   value="{{ old('invoice_date_display') }}">

                        </div>
                    </div>

                </div>

                <div class="row mt-1">
                    <div class="col-md-12">

                        <label>
                            Reason for Return
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="reason"
                               class="form-control"
                               value="{{ old('reason') }}"
                               placeholder="Example: Damaged product, wrong shade, excess quantity..."
                               required>

                    </div>
                </div>

            </div>
        </div>

        <!-- Product Return -->
        <div class="return-card">

            <div class="return-card-header">
                <h5>
                    <span class="section-icon">
                        <i class="fas fa-box-open"></i>
                    </span>
                    Products to be Returned
                </h5>

                <span class="step-badge">STEP 02</span>
            </div>

            <div class="table-responsive">

                <table class="table return-table">

                    <thead>
                        <tr>
                            <th style="min-width:190px;">Product</th>
                            <th>Purchased Qty</th>
                            <th>Previously Returned</th>
                            <th>Return Qty</th>
                            <th>Unit</th>
                            <th>Unit Price</th>
                            <th class="text-right">Amount</th>
                        </tr>
                    </thead>

                    <tbody id="returnItems">
                        <tr>
                            <td colspan="7" class="empty-state">
                                <i class="fas fa-box-open"></i>
                                Please select an original purchase invoice first.
                            </td>
                        </tr>
                    </tbody>

                </table>

            </div>
        </div>

        <!-- Notes and Total -->
        <div class="return-card">

            <div class="return-card-header">
                <h5>
                    <span class="section-icon">
                        <i class="fas fa-calculator"></i>
                    </span>
                    Return Summary
                </h5>

                <span class="step-badge">STEP 03</span>
            </div>

            <div class="return-card-body">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>Additional Notes</label>

                        <textarea name="notes"
                                  class="form-control"
                                  rows="5"
                                  placeholder="Enter any additional information about this return...">{{ old('notes') }}</textarea>
                    </div>

                    <div class="col-md-6">

                        <div class="total-panel">

                            <div class="d-flex justify-content-between mb-3">
                                <span class="total-label">
                                    Return Subtotal
                                </span>

                                <strong id="subtotal" style="color:var(--cpr-ink);">
                                    ₹0.00
                                </strong>
                            </div>

                            <div class="d-flex justify-content-between mb-3">
                                <span class="total-label">
                                    Estimated Tax / Adjustment
                                </span>

                                <strong id="taxEstimate" style="color:var(--cpr-ink);">
                                    As per invoice
                                </strong>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between align-items-center">

                                <div>
                                    <div class="total-label">
                                        Estimated Return Total
                                    </div>

                                    <div class="grand-total" id="grandTotal">
                                        ₹0.00
                                    </div>
                                </div>

                                <div class="total-icon">
                                    <i class="fas fa-receipt"></i>
                                </div>

                            </div>

                            <small class="text-muted d-block mt-3"
                                   style="font-size:10.5px;position:relative;z-index:2;">
                                Final tax and discount adjustment is calculated by the server.
                            </small>

                        </div>

                    </div>

                </div>

            </div>
        </div>

        <!-- Actions -->
        <div class="d-flex justify-content-end flex-wrap mb-4">

            <a href="{{ route('purchase-returns.index') }}"
               class="btn btn-cancel mr-2 mb-2">
                <i class="fas fa-times mr-1"></i>
                Cancel
            </a>

            <button type="submit"
                    class="btn btn-process mb-2"
                    onclick="return confirm('Are you sure you want to process this purchase return?')">

                <i class="fas fa-check-circle mr-1"></i>
                Process Purchase Return

            </button>

        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const invoiceSelect = document.getElementById('purchase_invoice_id');
    const supplierInput = document.getElementById('supplier_display');
    const invoiceDateInput = document.getElementById('invoice_date_display');
    const returnItems = document.getElementById('returnItems');

    function money(value) {
        return '₹' + Number(value || 0).toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function showEmpty(message) {
        returnItems.innerHTML = `
            <tr>
                <td colspan="7" class="empty-state">
                    <i class="fas fa-box-open"></i>
                    ${message}
                </td>
            </tr>
        `;
    }

    function recalculate() {
        let subtotal = 0;

        document.querySelectorAll('#returnItems tr').forEach(function (row) {

            const qtyInput = row.querySelector('.return-qty');
            const priceCell = row.querySelector('.unit-price');

            if (!qtyInput || !priceCell) return;

            const qty = Number(qtyInput.value || 0);
            const price = Number(priceCell.dataset.price || 0);
            const amount = qty * price;

            const amountCell = row.querySelector('.line-amount');

            if (amountCell) {
                amountCell.textContent = money(amount);
            }

            subtotal += amount;
        });

        document.getElementById('subtotal').textContent = money(subtotal);
        document.getElementById('grandTotal').textContent = money(subtotal);
    }

    function loadInvoice() {

        const option = invoiceSelect.options[invoiceSelect.selectedIndex];

        supplierInput.value = '';
        invoiceDateInput.value = '';

        if (!option || !option.value) {
            showEmpty('Please select an original purchase invoice first.');
            recalculate();
            return;
        }

        // Fill automatically, but allow the user to edit these display fields.
        supplierInput.value = option.dataset.supplier || '';
        invoiceDateInput.value = option.dataset.date || '';

        let items = [];

        try {
            items = JSON.parse(option.dataset.items || '[]');
        } catch (error) {
            showEmpty('Unable to load invoice products. Please refresh the page.');
            recalculate();
            return;
        }

        returnItems.innerHTML = '';

        let productCount = 0;

        items.forEach(function (item) {

            if (!item.product_id) return;

            productCount++;

            const row = document.createElement('tr');

            const productCell = document.createElement('td');

            const productName = document.createElement('strong');
            productName.textContent = item.product_name || 'Product';

            productCell.appendChild(productName);

            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = `items[${item.id}][purchase_invoice_item_id]`;
            hidden.value = item.id;

            productCell.appendChild(hidden);

            const purchasedCell = document.createElement('td');
            purchasedCell.textContent = Number(item.quantity || 0).toFixed(3);

            const returnedCell = document.createElement('td');
            returnedCell.className = 'text-muted';
            returnedCell.textContent = 'Calculated on submit';

            const qtyCell = document.createElement('td');

            const qtyInput = document.createElement('input');
            qtyInput.type = 'number';
            qtyInput.name = `items[${item.id}][quantity]`;
            qtyInput.className = 'form-control form-control-sm return-qty';
            qtyInput.min = '0';
            qtyInput.max = Number(item.quantity || 0);
            qtyInput.step = '0.001';
            qtyInput.value = '0';

            qtyCell.appendChild(qtyInput);

            const unitCell = document.createElement('td');
            unitCell.textContent = item.unit || '-';

            const priceCell = document.createElement('td');
            priceCell.className = 'unit-price';
            priceCell.dataset.price = Number(item.unit_price || 0);
            priceCell.textContent = money(item.unit_price || 0);

            const amountCell = document.createElement('td');
            amountCell.className = 'text-right amount-text line-amount';
            amountCell.textContent = money(0);

            row.appendChild(productCell);
            row.appendChild(purchasedCell);
            row.appendChild(returnedCell);
            row.appendChild(qtyCell);
            row.appendChild(unitCell);
            row.appendChild(priceCell);
            row.appendChild(amountCell);

            returnItems.appendChild(row);
        });

        if (productCount === 0) {
            showEmpty('No linked products found in this invoice.');
        }

        recalculate();
    }

    invoiceSelect.addEventListener('change', loadInvoice);

    document.addEventListener('input', function (event) {

        if (event.target.classList.contains('return-qty')) {

            const max = Number(event.target.max || 0);
            const value = Number(event.target.value || 0);

            if (value > max) {
                event.target.value = max;
            }

            if (value < 0) {
                event.target.value = 0;
            }

            recalculate();
        }

    });

    // Load the selected invoice when the page opens.
    if (invoiceSelect.value) {
        loadInvoice();
    }

});
</script>

@endsection