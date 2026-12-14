@extends('layouts.app')

@section('title', 'Create Purchase Invoice')
@section('page_title', 'Create Purchase Invoice')
@section('page_subtitle', 'Create new supplier purchase invoice')

@section('content')

<div class="container-fluid py-4 purchase-create-page">

    <div class="purchase-create-wrapper">

        {{-- HEADER --}}
        <div class="create-header-card">
            <div class="create-header-content">
                <div class="create-header-icon">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>

                <div>
                    <span class="create-header-label">PURCHASE MANAGEMENT</span>
                    <h2>Create Purchase Invoice</h2>
                    <p>Create new supplier purchase invoice</p>
                </div>
            </div>

            <a href="{{ route('purchase-invoices.index') }}" class="create-back-btn">
                <i class="fas fa-arrow-left"></i>
                Back
            </a>
        </div>

        {{-- VALIDATION ERRORS --}}
        @if($errors->any())
            <div class="create-error-card">
                <div class="error-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>

                <div>
                    <strong>Please correct the following errors:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('purchase-invoices.store') }}" method="POST">
            @csrf

            {{-- INVOICE INFORMATION --}}
            <div class="create-section-card">

                <div class="create-section-heading">
                    <div class="create-section-icon purple-icon">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <div>
                        <h4>Invoice Information</h4>
                        <p>Enter supplier and invoice details</p>
                    </div>
                </div>

                <div class="row">

                    <div class="col-lg-4 col-md-6 mb-3">
                        <label class="create-label">
                            Supplier <span>*</span>
                        </label>

                        <div class="create-input-group">
                            <i class="fas fa-truck"></i>

                            <select name="supplier_id" class="form-control" required>
                                <option value="">Select Supplier</option>

                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}"
                                        {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                        {{ $supplier->supplier_name }}
                                        ({{ $supplier->supplier_code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 mb-3">
                        <label class="create-label">
                            Invoice Number <span>*</span>
                        </label>

                        <div class="create-input-group">
                            <i class="fas fa-hashtag"></i>

                            <input type="text"
                                   name="invoice_number"
                                   class="form-control"
                                   value="{{ old('invoice_number') }}"
                                   placeholder="SUP-INV-001"
                                   required>
                        </div>
                    </div>

                    <div class="col-lg-2 col-md-6 mb-3">
                        <label class="create-label">
                            Invoice Date <span>*</span>
                        </label>

                        <div class="create-input-group">
                            <i class="fas fa-calendar-alt"></i>

                            <input type="date"
                                   name="invoice_date"
                                   class="form-control"
                                   value="{{ old('invoice_date', date('Y-m-d')) }}"
                                   required>
                        </div>
                    </div>

                    <div class="col-lg-2 col-md-6 mb-3">
                        <label class="create-label">Due Date</label>

                        <div class="create-input-group">
                            <i class="fas fa-calendar-check"></i>

                            <input type="date"
                                   name="due_date"
                                   class="form-control"
                                   value="{{ old('due_date') }}">
                        </div>
                    </div>

                </div>

            </div>

            {{-- PRODUCTS --}}
            <div class="create-section-card">

                <div class="create-section-heading product-heading">
                    <div class="create-section-icon blue-icon">
                        <i class="fas fa-boxes"></i>
                    </div>

                    <div>
                        <h4>Invoice Products</h4>
                        <p>Add products purchased from supplier</p>
                    </div>

                    <div class="product-heading-badge">
                        <i class="fas fa-shopping-cart"></i>
                        Purchase Items
                    </div>
                </div>

                <div class="table-responsive create-table-wrapper">
                    <table class="table create-invoice-table" id="itemsTable">

                        <thead>
                            <tr>
                                <th style="width:25%">PRODUCT</th>
                                <th>QTY</th>
                                <th>UNIT</th>
                                <th>PRICE</th>
                                <th>TAX %</th>
                                <th>TOTAL</th>
                                <th>ACTION</th>
                            </tr>
                        </thead>

                        <tbody id="itemsBody"></tbody>

                    </table>
                </div>

                <button type="button" class="create-add-product-btn" onclick="addItem()">
                    <i class="fas fa-plus-circle"></i>
                    Add Product
                </button>

            </div>

            {{-- NOTES AND TOTALS --}}
            <div class="create-bottom-grid">

                {{-- NOTES --}}
                <div class="create-section-card notes-section">

                    <div class="create-section-heading">
                        <div class="create-section-icon orange-icon">
                            <i class="fas fa-sticky-note"></i>
                        </div>

                        <div>
                            <h4>Invoice Notes</h4>
                            <p>Additional invoice information</p>
                        </div>
                    </div>

                    <label class="create-label">Notes</label>

                    <textarea name="notes"
                              class="form-control create-notes-input"
                              rows="5"
                              placeholder="Enter invoice notes...">{{ old('notes') }}</textarea>

                    <div class="notes-footer">
                        <i class="fas fa-info-circle"></i>
                        Add any important purchase details here.
                    </div>

                </div>

                {{-- TOTALS --}}
                <div class="create-section-card totals-section">

                    <div class="create-section-heading">
                        <div class="create-section-icon green-icon">
                            <i class="fas fa-calculator"></i>
                        </div>

                        <div>
                            <h4>Invoice Summary</h4>
                            <p>Invoice amount calculation</p>
                        </div>
                    </div>

                    <div class="create-total-box">

                        <div class="create-total-row">
                            <span>
                                <i class="fas fa-list"></i>
                                Subtotal
                            </span>

                            <strong>₹ <span id="subtotal">0.00</span></strong>
                        </div>

                        <div class="create-total-row">
                            <label for="discount">
                                <i class="fas fa-tag"></i>
                                Discount
                            </label>

                            <div class="total-input-wrapper">
                                <span>₹</span>

                                <input type="number"
                                       name="discount"
                                       id="discount"
                                       value="{{ old('discount', 0) }}"
                                       min="0"
                                       step="0.01"
                                       class="small-input">
                            </div>
                        </div>

                        <div class="create-total-row">
                            <label for="taxAmount">
                                <i class="fas fa-percent"></i>
                                Tax Amount
                            </label>

                            <div class="total-input-wrapper">
                                <span>₹</span>

                                <input type="number"
                                       name="tax_amount"
                                       id="taxAmount"
                                       value="{{ old('tax_amount', 0) }}"
                                       min="0"
                                       step="0.01"
                                       class="small-input">
                            </div>
                        </div>

                        <div class="create-grand-total">
                            <div>
                                <small>GRAND TOTAL</small>
                                <h3>₹ <span id="grandTotal">0.00</span></h3>
                            </div>

                            <div class="grand-total-icon">
                                <i class="fas fa-wallet"></i>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            {{-- FOOTER --}}
            <div class="create-form-footer">

                <a href="{{ route('purchase-invoices.index') }}"
                   class="create-cancel-btn">
                    <i class="fas fa-times"></i>
                    Cancel
                </a>

                <button type="submit" class="create-save-btn">
                    <i class="fas fa-save"></i>
                    Save Purchase Invoice
                </button>

            </div>

        </form>

    </div>

</div>

<style>

/* =========================================
   ZAPPAINTPRO - CREATE PURCHASE INVOICE
   3D TACTILE STUDIO THEME
========================================= */

.purchase-create-page {
    --pci-ink: #13112b;
    --pci-muted: #5c647d;
    --pci-cyan: #06b6d4;
    --pci-violet: #7c3aed;
    --pci-magenta: #ec4899;
    --pci-emerald: #10b981;
    --pci-cobalt: #2563eb;
    background: #f5f7ff;
    min-height: 100vh;
    padding: 25px !important;
    font-family: 'DM Sans', 'Manrope', sans-serif;
    color: var(--pci-ink);
}

.purchase-create-wrapper {
    max-width: 1600px;
    margin: auto;
}

/* 3D STUDIO HEADER */

.create-header-card {
    position: relative;
    overflow: hidden;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    padding: 26px 30px;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    border-radius: 24px;
    margin-bottom: 25px;
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
}

.create-header-card::before {
    content: "";
    position: absolute;
    width: 240px;
    height: 240px;
    top: -120px;
    right: 115px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
    pointer-events: none;
}

.create-header-card::after {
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

.create-header-content,
.create-back-btn {
    position: relative;
    z-index: 2;
}

.create-header-content {
    display: flex;
    align-items: center;
    gap: 18px;
}

.create-header-icon {
    width: 60px;
    height: 60px;
    min-width: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 18px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.35);
    color: white;
    font-size: 24px;
    box-shadow:
        0 12px 24px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.create-header-label {
    display: inline-block;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.9px;
    color: #e0f7fa;
    background: linear-gradient(145deg, rgba(6, 182, 212, 0.22), rgba(124, 58, 237, 0.28));
    border: 1px solid rgba(255, 255, 255, 0.22);
    padding: 4px 10px;
    border-radius: 30px;
}

.create-header-card h2 {
    font-family: 'Manrope', sans-serif;
    color: #ffffff;
    font-weight: 800;
    font-size: 25px;
    letter-spacing: -0.35px;
    margin: 7px 0 4px;
}

.create-header-card p {
    color: #cbd5e1;
    font-size: 13px;
    margin: 0;
}

.create-back-btn {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 11px 20px;
    border-radius: 13px;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    border: 1px solid rgba(255, 255, 255, 0.85);
    color: var(--pci-ink);
    text-decoration: none !important;
    font-size: 12.5px;
    font-weight: 800;
    box-shadow: 0 8px 18px -6px rgba(0, 0, 0, 0.25);
    transition: all 0.22s ease;
    white-space: nowrap;
}

.create-back-btn:hover {
    background: #ffffff;
    color: var(--pci-violet);
    transform: translateY(-2px);
    box-shadow: 0 14px 24px -6px rgba(0, 0, 0, 0.32);
}

/* ERROR */

.create-error-card {
    display: flex;
    gap: 15px;
    align-items: flex-start;
    background: #fce7f3;
    border: 1px solid #fbcfe8;
    border-left: 4px solid #be185d;
    color: #be185d;
    padding: 18px;
    border-radius: 16px;
    margin-bottom: 22px;
}

.error-icon {
    width: 42px;
    height: 42px;
    min-width: 42px;
    background: #fbcfe8;
    color: #be185d;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
}

.create-error-card ul {
    padding-left: 20px;
    font-size: 13px;
}

/* SECTION CARD */

.create-section-card {
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    padding: 25px;
    margin-bottom: 24px;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
}

.create-section-heading {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 22px;
    padding-bottom: 16px;
    border-bottom: 1px solid #e0e7ff;
}

.create-section-icon {
    width: 46px;
    height: 46px;
    min-width: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #ffffff;
    font-size: 18px;
}

.purple-icon {
    background: linear-gradient(145deg, #7c3aed, #ec4899);
    box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.blue-icon {
    background: linear-gradient(145deg, #06b6d4, #2563eb);
    box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.50), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.green-icon {
    background: linear-gradient(145deg, #10b981, #059669);
    box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.orange-icon {
    background: linear-gradient(145deg, #ec4899, #be185d);
    box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.create-section-heading h4 {
    font-family: 'Manrope', sans-serif;
    color: var(--pci-ink);
    font-size: 17.5px;
    font-weight: 800;
    margin: 0;
}

.create-section-heading p {
    color: var(--pci-muted);
    font-size: 12px;
    margin: 4px 0 0;
}

.product-heading {
    flex-wrap: wrap;
}

.product-heading-badge {
    margin-left: auto;
    background: #f5f7ff;
    border: 1px solid #ddd6fe;
    color: var(--pci-violet);
    padding: 8px 14px;
    border-radius: 30px;
    font-size: 11.5px;
    font-weight: 800;
}

/* INPUTS */

.create-label {
    display: block;
    color: var(--pci-ink);
    font-size: 12px;
    font-weight: 800;
    margin-bottom: 8px;
}

.create-label span {
    color: #be185d;
}

.create-input-group {
    position: relative;
}

.create-input-group > i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--pci-violet);
    font-size: 13.5px;
    z-index: 2;
}

.create-input-group .form-control {
    height: 46px;
    padding: 10px 13px 10px 39px;
    border: 1px solid #dde4ff;
    border-radius: 12px;
    background: #ffffff;
    color: var(--pci-ink);
    font-size: 12.5px;
    font-weight: 600;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: all 0.2s ease;
}

.create-input-group .form-control:hover {
    border-color: #c7d2fe;
}

.create-input-group .form-control:focus {
    background: #ffffff;
    border-color: var(--pci-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    outline: none;
}

/* TABLE */

.create-table-wrapper {
    border: 1px solid #dde4ff;
    border-radius: 18px;
    overflow: hidden;
    background: #ffffff;
    box-shadow: 0 8px 20px -10px rgba(30, 27, 75, 0.08);
}

.create-invoice-table {
    margin: 0;
    min-width: 900px;
}

.create-invoice-table thead {
    background: #f5f7ff;
}

.create-invoice-table th {
    padding: 15px 12px;
    color: var(--pci-muted);
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.65px;
    border-bottom: 1px solid #dde4ff;
    white-space: nowrap;
}

.create-invoice-table td {
    padding: 12px;
    vertical-align: middle;
    border-color: #eef2ff;
    background: #ffffff;
}

.create-invoice-table tbody tr {
    transition: background 0.18s ease;
}

.create-invoice-table tbody tr:hover td {
    background: #f8faff;
}

.create-invoice-table input,
.create-invoice-table select {
    min-width: 80px;
    height: 42px;
    border: 1px solid #dde4ff;
    border-radius: 10px;
    background: #ffffff;
    color: var(--pci-ink);
    font-size: 12px;
    font-weight: 600;
    transition: all 0.2s ease;
}

.create-invoice-table input:hover,
.create-invoice-table select:hover {
    border-color: #c7d2fe;
}

.create-invoice-table input:focus,
.create-invoice-table select:focus {
    border-color: var(--pci-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    outline: none;
}

.create-invoice-table .product-select {
    min-width: 180px;
}

.create-invoice-table .product-name {
    min-width: 180px;
}

.create-invoice-table .line-total {
    color: var(--pci-ink);
    font-size: 13.5px;
    font-weight: 800;
    white-space: nowrap;
}

/* ADD PRODUCT */

.create-add-product-btn {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    margin-top: 18px;
    padding: 11px 19px;
    border-radius: 13px;
    border: 1px solid rgba(255, 255, 255, 0.28);
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    color: #ffffff;
    font-weight: 800;
    font-size: 12.5px;
    transition: all 0.22s ease;
    cursor: pointer;
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.48),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
}

.create-add-product-btn:hover {
    transform: translateY(-2px);
    color: #ffffff;
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.60),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

/* REMOVE */

.remove-btn {
    width: 36px;
    height: 36px;
    border: 1px solid #fbcfe8;
    border-radius: 10px;
    background: #fce7f3;
    color: #be185d;
    font-size: 14px;
    font-weight: 800;
    transition: all 0.2s ease;
    cursor: pointer;
}

.remove-btn:hover {
    background: linear-gradient(135deg, #ec4899, #be185d);
    border-color: transparent;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px -4px rgba(236, 72, 153, 0.45);
}

/* BOTTOM GRID */

.create-bottom-grid {
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    gap: 24px;
    align-items: stretch;
}

.create-bottom-grid .create-section-card {
    height: fit-content;
}

/* NOTES */

.create-notes-input {
    border: 1px solid #dde4ff;
    border-radius: 14px;
    padding: 14px 15px;
    background: #ffffff;
    color: var(--pci-ink);
    resize: vertical;
    font-size: 12.5px;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: all 0.2s ease;
}

.create-notes-input:hover {
    border-color: #c7d2fe;
}

.create-notes-input:focus {
    border-color: var(--pci-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    outline: none;
}

.notes-footer {
    display: flex;
    align-items: center;
    gap: 7px;
    color: var(--pci-muted);
    font-size: 12px;
    margin-top: 12px;
}

.notes-footer i {
    color: var(--pci-violet);
}

/* TOTALS */

.create-total-box {
    background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 20px;
    padding: 20px;
    box-shadow:
        0 14px 28px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
}

.create-total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px dashed #c7d2fe;
    color: var(--pci-muted);
    font-size: 13px;
}

.create-total-row > span,
.create-total-row > label {
    display: flex;
    align-items: center;
    gap: 9px;
    margin: 0;
    font-weight: 700;
}

.create-total-row i {
    color: var(--pci-violet);
}

.create-total-row strong {
    color: var(--pci-ink);
    font-size: 14px;
    font-weight: 800;
    white-space: nowrap;
}

.total-input-wrapper {
    display: flex;
    align-items: center;
    gap: 5px;
    color: var(--pci-ink);
    font-weight: 800;
}

.small-input {
    width: 115px;
    padding: 8px 10px;
    border: 1px solid #dde4ff;
    border-radius: 10px;
    background: #ffffff;
    color: var(--pci-ink);
    text-align: right;
    font-size: 13px;
    font-weight: 700;
    transition: all 0.2s ease;
}

.small-input:hover {
    border-color: #c7d2fe;
}

.small-input:focus {
    outline: none;
    border-color: var(--pci-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
}

.create-grand-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding-top: 20px;
    margin-top: 10px;
}

.create-grand-total small {
    color: var(--pci-muted);
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: 0.75px;
}

.create-grand-total h3 {
    font-family: 'Manrope', sans-serif;
    color: var(--pci-ink);
    font-size: 26px;
    font-weight: 800;
    letter-spacing: -0.4px;
    margin: 6px 0 0;
}

.grand-total-icon {
    width: 50px;
    height: 50px;
    min-width: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    border: 1px solid rgba(255, 255, 255, 0.35);
    color: white;
    border-radius: 16px;
    font-size: 20px;
    box-shadow:
        0 10px 20px -6px rgba(124, 58, 237, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

/* FOOTER */

.create-form-footer {
    display: flex;
    justify-content: flex-end;
    gap: 13px;
    margin-top: 25px;
    padding: 20px 24px;
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 22px;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
}

.create-cancel-btn,
.create-save-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 12px 22px;
    border-radius: 13px;
    font-weight: 800;
    font-size: 12.5px;
    transition: all 0.22s ease;
}

.create-cancel-btn {
    background: linear-gradient(145deg, #ffffff, #f8faff);
    border: 1px solid #dde4ff;
    color: var(--pci-ink);
    text-decoration: none !important;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
}

.create-cancel-btn:hover {
    background: #eef2ff;
    border-color: #c7d2fe;
    color: var(--pci-violet);
    transform: translateY(-1px);
}

.create-save-btn {
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.28);
    cursor: pointer;
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
        inset 0 -2px 4px rgba(30, 27, 75, 0.25);
}

.create-save-btn:hover {
    color: white;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

/* RESPONSIVE */

@media(max-width:1100px) {
    .create-bottom-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width:768px) {

    .purchase-create-page {
        padding: 14px !important;
    }

    .create-header-card {
        flex-direction: column;
        align-items: flex-start;
        padding: 21px;
        border-radius: 20px;
    }

    .create-header-card h2 {
        font-size: 22px;
    }

    .create-header-icon {
        width: 52px;
        height: 52px;
        min-width: 52px;
        font-size: 22px;
        border-radius: 15px;
    }

    .create-section-card {
        padding: 17px;
        border-radius: 20px;
    }

    .create-section-heading h4 {
        font-size: 16px;
    }

    .product-heading-badge {
        margin-left: 0;
    }

    .create-form-footer {
        flex-direction: column-reverse;
        border-radius: 20px;
    }

    .create-cancel-btn,
    .create-save-btn {
        width: 100%;
    }

    .create-grand-total h3 {
        font-size: 23px;
    }
}

</style>

<script>

let rowIndex = 0;

function addItem() {

    const tbody = document.getElementById('itemsBody');
    const tr = document.createElement('tr');

    tr.innerHTML = `
        <td>
            <select name="items[${rowIndex}][product_id]"
                    class="form-control product-select"
                    onchange="selectProduct(this)">
                <option value="">Manual Product</option>

                @foreach($products as $product)
                    <option value="{{ $product->id }}"
                            data-name="{{ $product->product_name }}"
                            data-unit="{{ $product->unit }}"
                            data-price="{{ $product->purchase_price }}"
                            data-tax="{{ $product->gst_rate }}">
                        {{ $product->product_name }} ({{ $product->sku }})
                    </option>
                @endforeach
            </select>

            <input type="text"
                   name="items[${rowIndex}][product_name]"
                   class="form-control mt-2 product-name"
                   placeholder="Product Name"
                   required>
        </td>

        <td>
            <input type="number"
                   name="items[${rowIndex}][quantity]"
                   class="form-control qty"
                   value="1"
                   min="0.001"
                   step="0.001"
                   oninput="calculate()"
                   required>
        </td>

        <td>
            <input type="text"
                   name="items[${rowIndex}][unit]"
                   class="form-control unit"
                   value="pcs"
                   required>
        </td>

        <td>
            <input type="number"
                   name="items[${rowIndex}][unit_price]"
                   class="form-control price"
                   value="0"
                   min="0"
                   step="0.01"
                   oninput="calculate()"
                   required>
        </td>

        <td>
            <input type="number"
                   name="items[${rowIndex}][tax_percent]"
                   class="form-control tax"
                   value="0"
                   min="0"
                   max="100"
                   step="0.01"
                   oninput="calculate()">
        </td>

        <td>
            <strong class="line-total">0.00</strong>
        </td>

        <td>
            <button type="button"
                    class="remove-btn"
                    onclick="this.closest('tr').remove();calculate()">
                <i class="fas fa-trash-alt"></i>
            </button>
        </td>
    `;

    tbody.appendChild(tr);

    rowIndex++;

    calculate();
}

function selectProduct(select) {

    const option = select.options[select.selectedIndex];
    const row = select.closest('tr');

    if (!select.value) return;

    row.querySelector('.product-name').value = option.dataset.name || '';
    row.querySelector('.unit').value = option.dataset.unit || 'pcs';
    row.querySelector('.price').value = option.dataset.price || 0;
    row.querySelector('.tax').value = option.dataset.tax || 0;

    calculate();
}

function calculate() {

    let subtotal = 0;

    document.querySelectorAll('#itemsBody tr').forEach(row => {

        const qty = parseFloat(row.querySelector('.qty').value) || 0;
        const price = parseFloat(row.querySelector('.price').value) || 0;
        const tax = parseFloat(row.querySelector('.tax').value) || 0;

        const base = qty * price;
        const lineTotal = base + (base * tax / 100);

        row.querySelector('.line-total').textContent = lineTotal.toFixed(2);

        subtotal += base;
    });

    const discount = parseFloat(document.getElementById('discount').value) || 0;
    const taxAmount = parseFloat(document.getElementById('taxAmount').value) || 0;

    document.getElementById('subtotal').textContent = subtotal.toFixed(2);

    document.getElementById('grandTotal').textContent =
        Math.max(0, subtotal - discount + taxAmount).toFixed(2);
}

document.getElementById('discount').addEventListener('input', calculate);
document.getElementById('taxAmount').addEventListener('input', calculate);

addItem();

</script>

@endsection