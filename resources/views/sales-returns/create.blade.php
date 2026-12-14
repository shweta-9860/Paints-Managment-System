@extends('layouts.app')

@section('title', 'Create Sales Return')
@section('page_title', 'Create Sales Return')
@section('page_subtitle', 'Search invoice and process customer returns')

@section('content')

<style>
    .return-create {
        --csr-ink: #13112b;
        --csr-muted: #5c647d;
        --csr-cyan: #06b6d4;
        --csr-violet: #7c3aed;
        --csr-magenta: #ec4899;
        --csr-emerald: #10b981;
        --csr-cobalt: #2563eb;
        color: var(--csr-ink);
        font-family: 'DM Sans', 'Manrope', sans-serif;
        padding: 5px 2px 26px;
    }

    /* 3D Tactile Studio Hero Header */
    .return-create .return-hero {
        position: relative;
        overflow: hidden;
        padding: 25px 28px;
        margin-bottom: 22px;
        border-radius: 24px;
        color: #fff;
        border: 1px solid rgba(255, 255, 255, 0.14);
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    }

    .return-create .return-hero:before {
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

    .return-create .return-hero:after {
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

    .return-create .hero-content {
        position: relative;
        z-index: 2;
    }

    .return-create .hero-icon {
        width: 52px;
        height: 52px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        color: #fff;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.35);
        box-shadow:
            0 12px 24px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        font-size: 19px;
    }

    .return-create .hero-title {
        font-family: 'Manrope', sans-serif;
        font-size: 21px;
        font-weight: 800;
        letter-spacing: -0.35px;
        margin: 0 0 4px;
        color: #fff;
    }

    .return-create .hero-subtitle {
        color: #cbd5e1;
        font-size: 12.5px;
        margin: 0;
    }

    /* Main Cards */
    .return-create .main-card {
        position: relative;
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        padding: 23px 24px;
        margin-bottom: 22px;
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        transition: box-shadow 0.24s ease;
    }

    .return-create .main-card:hover {
        box-shadow:
            0 20px 38px -12px rgba(30, 27, 75, 0.18),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
    }

    .return-create .section-heading {
        font-family: 'Manrope', sans-serif;
        font-size: 15.5px;
        font-weight: 800;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 11px;
        color: var(--csr-ink);
        padding-bottom: 14px;
        border-bottom: 1px solid #e0e7ff;
    }

    .return-create .section-heading i {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        border-radius: 12px;
        box-shadow:
            0 8px 16px -6px rgba(124, 58, 237, 0.45),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        font-size: 14px;
    }

    /* Form Controls */
    .return-create label {
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 7px;
        color: var(--csr-ink);
    }

    .return-create .form-control,
    .return-create .form-select {
        min-height: 44px;
        border-radius: 12px;
        border: 1px solid #dde4ff;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--csr-ink);
        background-color: #ffffff;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
        transition: all 0.2s ease;
    }

    .return-create textarea.form-control {
        min-height: auto;
        padding-top: 10px;
    }

    .return-create .form-control:hover,
    .return-create .form-select:hover {
        border-color: #c7d2fe;
    }

    .return-create .form-control:focus,
    .return-create .form-select:focus {
        border-color: var(--csr-violet);
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
        outline: none;
    }

    .return-create .form-control::placeholder {
        color: #94a3b8;
        font-weight: 500;
    }

    .return-create .form-check-input {
        cursor: pointer;
        width: 16px;
        height: 16px;
        margin-top: 2px;
        accent-color: var(--csr-violet);
    }

    .return-create .form-check-input:checked {
        background-color: var(--csr-violet);
        border-color: var(--csr-violet);
    }

    /* Buttons */
    .return-create .btn-primary {
        color: #fff;
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 13px;
        font-size: 12.5px;
        font-weight: 800;
        padding: 11px 19px;
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
            inset 0 -2px 4px rgba(30, 27, 75, 0.25);
        transition: all 0.22s ease;
    }

    .return-create .btn-primary:hover,
    .return-create .btn-primary:focus {
        color: #fff;
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .return-create .btn-primary:disabled {
        opacity: 0.7;
        transform: none;
        cursor: not-allowed;
    }

    .return-create .btn-light {
        color: var(--csr-ink);
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid #dde4ff;
        border-radius: 13px;
        font-size: 12.5px;
        font-weight: 800;
        padding: 10px 18px;
        text-decoration: none !important;
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
        transition: all 0.2s ease;
    }

    .return-create .btn-light:hover {
        color: var(--csr-violet);
        background: #eef2ff;
        border-color: #c7d2fe;
        transform: translateY(-1px);
    }

    /* Invoice search */
    .return-create .search-icon {
        position: absolute;
        left: 14px;
        top: 15px;
        color: var(--csr-violet);
        z-index: 2;
        font-size: 13px;
    }

    .return-create .invoice-search {
        padding-left: 39px;
    }

    .return-create .search-panel {
        background: #f8faff;
        border: 1px solid #dde4ff;
        border-radius: 18px;
        padding: 18px;
    }

    /* 3D Tactile Clay Invoice Information Boxes */
    .return-create .info-box {
        position: relative;
        overflow: hidden;
        background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
        border: 1px solid rgba(255, 255, 255, 0.92);
        padding: 16px;
        border-radius: 18px;
        height: 100%;
        min-height: 86px;
        box-shadow:
            0 12px 24px -10px rgba(30, 27, 75, 0.12),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
    }

    .return-create .row > div:nth-child(even) .info-box {
        background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
    }

    .return-create .info-label {
        color: var(--csr-muted);
        font-size: 10px;
        font-weight: 800;
        margin-bottom: 7px;
        text-transform: uppercase;
        letter-spacing: 0.6px;
    }

    .return-create .info-value {
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        font-size: 14.5px;
        color: var(--csr-ink);
        overflow-wrap: anywhere;
    }

    /* Table */
    .return-create .table-responsive {
        border: 1px solid #dde4ff;
        border-radius: 16px;
        overflow-x: auto;
        background: #ffffff;
    }

    .return-create .table {
        font-size: 12px;
        vertical-align: middle;
        min-width: 1000px;
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .return-create .table thead th {
        background: #f5f7ff;
        color: var(--csr-muted);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        padding: 14px 11px;
        white-space: nowrap;
        border-bottom: 1px solid #dde4ff;
        border-top: 0;
    }

    .return-create .table td {
        padding: 12px 11px;
        color: var(--csr-muted);
        vertical-align: middle;
        border-color: #eef2ff;
        background: #ffffff;
    }

    .return-create .table tbody tr:hover td {
        background: #f8faff;
    }

    .return-create .table .form-control {
        min-height: 36px;
        font-size: 12px;
        border-radius: 9px;
    }

    .return-create .item-return-amount {
        color: var(--csr-violet);
        font-weight: 800;
    }

    /* Return amount & 3D Tactile Clay Summary */
    .return-create .return-amount {
        font-family: 'Manrope', sans-serif;
        font-size: 24px;
        font-weight: 800;
        color: var(--csr-violet);
        letter-spacing: -0.4px;
    }

    .return-create .payment-summary {
        position: relative;
        overflow: hidden;
        background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 20px;
        padding: 20px;
        height: 100%;
        box-shadow:
            0 16px 32px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
        isolation: isolate;
    }

    .return-create .payment-summary:after {
        content: "";
        position: absolute;
        z-index: -1;
        width: 110px;
        height: 110px;
        right: -35px;
        bottom: -35px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.42);
        pointer-events: none;
    }

    .return-create .payment-summary > * {
        position: relative;
        z-index: 1;
    }

    /* Empty state */
    .return-create .empty-state {
        padding: 35px 15px;
        text-align: center;
        color: var(--csr-muted);
    }

    .return-create .empty-state i {
        font-size: 35px;
        margin-bottom: 10px;
        display: block;
        color: var(--csr-violet);
        opacity: 0.55;
    }

    .return-create .hidden-section {
        display: none;
    }

    .return-create .alert {
        border-radius: 14px;
        font-size: 13px;
    }

    .return-create .alert-success {
        border-color: #a7f3d0;
        background: #d1fae5;
        color: #047857;
    }

    .return-create .alert-danger {
        border-color: #fbcfe8;
        background: #fce7f3;
        color: #be185d;
    }

    .return-create .text-muted {
        color: var(--csr-muted) !important;
    }

    .return-create .form-control.is-invalid {
        border-color: #be185d;
    }

    @media(max-width: 767px) {
        .return-create .main-card {
            padding: 17px;
            border-radius: 20px;
        }

        .return-create .return-hero {
            padding: 20px;
            border-radius: 20px;
        }

        .return-create .hero-title {
            font-size: 18px;
        }

        .return-create .return-amount {
            font-size: 20px;
        }

        .return-create .info-box {
            padding: 13px;
        }
    }
</style>

<div class="return-create">

    {{-- HEADER --}}
    <div class="return-hero">
        <div class="hero-content d-flex justify-content-between align-items-center flex-wrap">
            <div class="d-flex align-items-center">
                <div class="hero-icon mr-3">
                    <i class="fas fa-undo-alt"></i>
                </div>
                <div>
                    <h4 class="hero-title">New Sales Return</h4>
                    <p class="hero-subtitle">
                        Find the original invoice and select products to return
                    </p>
                </div>
            </div>

            <a href="{{ route('sales-returns.index') }}" class="btn btn-light btn-sm mt-3 mt-md-0">
                <i class="fas fa-arrow-left mr-1"></i> Back to History
            </a>
        </div>
    </div>

    {{-- ERROR MESSAGES --}}
    @if ($errors->any())
        <div class="alert alert-danger mb-3">
            <strong><i class="fas fa-exclamation-circle mr-1"></i> Please check the following errors:</strong>
            <ul class="mb-0 mt-2 pl-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INVOICE SEARCH --}}
    <div class="main-card">
        <div class="section-heading">
            <i class="fas fa-search"></i>
            Search Original Invoice
        </div>

        <div class="search-panel">
            <div class="row align-items-end">
                <div class="col-md-8 mb-3 mb-md-0">
                    <label>Invoice Number <span class="text-danger">*</span></label>

                    <div class="position-relative">
                        <i class="fas fa-file-invoice search-icon"></i>
                        <input type="text"
                               id="invoiceNumber"
                               class="form-control invoice-search"
                               placeholder="Enter original invoice number">
                    </div>
                </div>

                <div class="col-md-4">
                    <button type="button" id="searchInvoiceBtn" class="btn btn-primary btn-block">
                        <i class="fas fa-search mr-1"></i> Search Invoice
                    </button>
                </div>
            </div>
        </div>

        <div id="searchMessage" class="mt-3 small"></div>
    </div>

    {{-- INVOICE DETAILS --}}
    <div id="invoiceDetails" class="hidden-section">

        <div class="main-card">
            <div class="section-heading">
                <i class="fas fa-file-invoice-dollar"></i>
                Original Invoice Details
            </div>

            <div class="row">
                <div class="col-md-3 col-6 mb-3">
                    <div class="info-box">
                        <div class="info-label">Invoice Number</div>
                        <div class="info-value" id="detailInvoice">-</div>
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-3">
                    <div class="info-box">
                        <div class="info-label">Invoice Date</div>
                        <div class="info-value" id="detailDate">-</div>
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-3">
                    <div class="info-box">
                        <div class="info-label">Customer Name</div>
                        <div class="info-value" id="detailCustomer">-</div>
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-3">
                    <div class="info-box">
                        <div class="info-label">Customer Phone</div>
                        <div class="info-value" id="detailPhone">-</div>
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-3 mb-md-0">
                    <div class="info-box">
                        <div class="info-label">Invoice Total</div>
                        <div class="info-value" id="detailTotal">₹0.00</div>
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-3 mb-md-0">
                    <div class="info-box">
                        <div class="info-label">Paid Amount</div>
                        <div class="info-value" id="detailPaid">₹0.00</div>
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="info-box">
                        <div class="info-label">Balance Due</div>
                        <div class="info-value" id="detailBalance">₹0.00</div>
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="info-box">
                        <div class="info-label">Billing Type</div>
                        <div class="info-value" id="detailBillingType">-</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RETURN FORM --}}
        <form action="{{ route('sales-returns.store') }}" method="POST" id="salesReturnForm">
            @csrf

            <input type="hidden" name="pos_bill_id" id="posBillId">

            {{-- PRODUCT SELECTION --}}
            <div class="main-card">
                <div class="section-heading">
                    <i class="fas fa-boxes"></i>
                    Select Products to Return
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th width="45">Select</th>
                                <th>Product</th>
                                <th>Variant</th>
                                <th>Sold Qty</th>
                                <th>Already Returned</th>
                                <th>Available Qty</th>
                                <th>Return Qty</th>
                                <th>Unit Price</th>
                                <th>Return Amount</th>
                                <th>Stock Status</th>
                            </tr>
                        </thead>

                        <tbody id="returnItemsBody">
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    <i class="fas fa-search mr-1"></i>
                                    Search an invoice to load products.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="row mt-3">
                    <div class="col-md-7 mb-3 mb-md-0">
                        <label>Return Reason <span class="text-danger">*</span></label>
                        <textarea name="return_reason"
                                  id="returnReason"
                                  class="form-control"
                                  rows="3"
                                  required
                                  placeholder="Enter reason for product return..."></textarea>
                    </div>

                    <div class="col-md-5">
                        <div class="payment-summary">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted small font-weight-bold">
                                    <i class="fas fa-box-open mr-1" style="color:var(--csr-violet);"></i> Selected Items
                                </span>
                                <strong id="selectedCount" style="color:var(--csr-ink);">0</strong>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="font-weight-bold" style="color:var(--csr-ink);">Total Return Amount</span>
                                <span class="return-amount" id="returnTotal">₹0.00</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- REFUND PAYMENT --}}
            <div class="main-card">
                <div class="section-heading">
                    <i class="fas fa-wallet"></i>
                    Refund / Adjustment Details
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label>Payment / Adjustment Type <span class="text-danger">*</span></label>
                        <select name="payments[0][payment_type]"
                                id="paymentType"
                                class="form-control"
                                required>
                            <option value="cash">Cash Refund</option>
                            <option value="upi">UPI Refund</option>
                            <option value="bank">Bank Transfer</option>
                            <option value="credit_note">Credit Note</option>
                            <option value="outstanding_adjustment">Outstanding Adjustment</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Refund / Adjustment Amount <span class="text-danger">*</span></label>
                        <input type="number"
                               name="payments[0][amount]"
                               id="paymentAmount"
                               class="form-control"
                               min="0"
                               step="0.01"
                               value="0.00"
                               required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Transaction Reference</label>
                        <input type="text"
                               name="payments[0][transaction_reference]"
                               class="form-control"
                               placeholder="UTR / UPI Transaction ID">
                    </div>

                    <div class="col-md-12">
                        <label>Payment Notes</label>
                        <textarea name="payments[0][notes]"
                                  class="form-control"
                                  rows="2"
                                  placeholder="Optional payment notes..."></textarea>
                    </div>
                </div>

                <div class="small text-muted mt-3">
                    <i class="fas fa-info-circle mr-1" style="color:var(--csr-violet);"></i>
                    The refund/adjustment amount must match the total return amount.
                </div>
            </div>

            {{-- SUBMIT --}}
            <div class="d-flex justify-content-end flex-wrap mb-4">
                <a href="{{ route('sales-returns.index') }}" class="btn btn-light px-4 mr-2 mb-2">
                    <i class="fas fa-times mr-1"></i> Cancel
                </a>

                <button type="submit" id="submitReturnBtn" class="btn btn-primary px-4 mb-2">
                    <i class="fas fa-check-circle mr-1"></i>
                    Process Sales Return
                </button>
            </div>

        </form>
    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchUrl = @json(route('sales-returns.search-invoice'));

    const searchBtn = document.getElementById('searchInvoiceBtn');
    const invoiceInput = document.getElementById('invoiceNumber');
    const messageBox = document.getElementById('searchMessage');
    const invoiceDetails = document.getElementById('invoiceDetails');
    const itemsBody = document.getElementById('returnItemsBody');

    const paymentAmount = document.getElementById('paymentAmount');
    const paymentType = document.getElementById('paymentType');

    let currentItems = [];
    let currentBill = null;

    const money = value => {
        return '₹' + Number(value || 0).toFixed(2);
    };

    function showMessage(message, type = 'danger') {
        messageBox.innerHTML = `
            <div class="alert alert-${type} py-2 mb-0">
                ${message}
            </div>
        `;
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    async function searchInvoice() {

        const invoiceNumber = invoiceInput.value.trim();

        if (!invoiceNumber) {
            showMessage('Please enter an invoice number.');
            invoiceInput.focus();
            return;
        }

        searchBtn.disabled = true;
        searchBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Searching...';

        messageBox.innerHTML = '';
        invoiceDetails.classList.add('hidden-section');

        try {
            const url = new URL(searchUrl, window.location.origin);
            url.searchParams.set('invoice_number', invoiceNumber);

            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Invoice not found.');
            }

            currentBill = data.bill;
            currentItems = data.items || [];

            renderBillDetails(currentBill);
            renderItems(currentItems);

            invoiceDetails.classList.remove('hidden-section');

            showMessage('Invoice loaded successfully.', 'success');

        } catch (error) {
            showMessage(error.message || 'Unable to search invoice.');
            currentBill = null;
            currentItems = [];
        } finally {
            searchBtn.disabled = false;
            searchBtn.innerHTML = '<i class="fas fa-search mr-1"></i> Search Invoice';
        }
    }

    function renderBillDetails(bill) {

        document.getElementById('posBillId').value = bill.id;

        document.getElementById('detailInvoice').textContent =
            bill.invoice_number || '-';

        document.getElementById('detailDate').textContent =
            bill.bill_date || '-';

        document.getElementById('detailCustomer').textContent =
            bill.customer?.name || 'Walk-in Customer';

        document.getElementById('detailPhone').textContent =
            bill.customer?.phone || '-';

        document.getElementById('detailTotal').textContent =
            money(bill.grand_total);

        document.getElementById('detailPaid').textContent =
            money(bill.paid_amount);

        document.getElementById('detailBalance').textContent =
            money(bill.balance_due);

        document.getElementById('detailBillingType').textContent =
            String(bill.billing_type || '-').replace('_', ' ').toUpperCase();
    }

    function renderItems(items) {

        itemsBody.innerHTML = '';

        const availableItems = items.filter(item =>
            Number(item.available_quantity) > 0
        );

        if (!availableItems.length) {
            itemsBody.innerHTML = `
                <tr>
                    <td colspan="10" class="text-center text-danger py-4">
                        <i class="fas fa-info-circle mr-1"></i>
                        All products from this invoice have already been returned.
                    </td>
                </tr>
            `;
            calculateTotal();
            return;
        }

        availableItems.forEach((item, index) => {

            const available = Number(item.available_quantity || 0);

            const row = document.createElement('tr');

            row.dataset.index = index;
            row.dataset.itemId = item.id;
            row.dataset.soldQuantity = Number(item.sold_quantity || 0);
            row.dataset.totalAmount = Number(item.total_amount || 0);

            row.innerHTML = `
                <td class="text-center">
                    <input type="checkbox"
                           class="form-check-input item-select"
                           aria-label="Select ${escapeHtml(item.product_name)}">
                </td>

                <td>
                    <strong>${escapeHtml(item.product_name)}</strong>
                    <input type="hidden"
                           class="item-id"
                           name="items[${index}][pos_bill_item_id]"
                           value="${Number(item.id)}"
                           disabled>
                </td>

                <td>${escapeHtml(item.variant_name || '-')}</td>

                <td>${Number(item.sold_quantity).toFixed(3)}</td>

                <td>${Number(item.already_returned || 0).toFixed(3)}</td>

                <td>
                    <strong>${available.toFixed(3)}</strong>
                </td>

                <td style="min-width:110px">
                    <input type="number"
                           class="form-control form-control-sm return-qty"
                           name="items[${index}][return_quantity]"
                           min="0.001"
                           max="${available}"
                           step="0.001"
                           value="0"
                           disabled>
                </td>

                <td>${money(item.unit_price)}</td>

                <td>
                    <strong class="item-return-amount">₹0.00</strong>
                </td>

                <td style="min-width:130px">
                    <select class="form-control form-control-sm stock-status"
                            name="items[${index}][stock_status]"
                            disabled>
                        <option value="restock">Restock</option>
                        <option value="damaged">Damaged</option>
                    </select>

                    <input type="hidden"
                           name="items[${index}][reason]"
                           value=""
                           disabled>
                </td>
            `;

            itemsBody.appendChild(row);
        });

        calculateTotal();
    }

    function calculateTotal() {

        let total = 0;
        let selectedCount = 0;

        itemsBody.querySelectorAll('tr[data-index]').forEach(row => {

            const checkbox = row.querySelector('.item-select');
            const qtyInput = row.querySelector('.return-qty');
            const itemId = row.querySelector('.item-id');
            const stockStatus = row.querySelector('.stock-status');
            const reasonInput = row.querySelector('input[type="hidden"][name$="[reason]"]');

            const selected = checkbox.checked;
            const quantity = Number(qtyInput.value || 0);

            qtyInput.disabled = !selected;
            itemId.disabled = !selected;
            stockStatus.disabled = !selected;
            reasonInput.disabled = !selected;

            if (selected) {
                selectedCount++;

                const soldQuantity = Number(row.dataset.soldQuantity || 0);
                const originalTotal = Number(row.dataset.totalAmount || 0);
                const available = Number(qtyInput.max || 0);

                if (quantity > available) {
                    qtyInput.classList.add('is-invalid');
                } else {
                    qtyInput.classList.remove('is-invalid');
                }

                const amount = soldQuantity > 0
                    ? (originalTotal / soldQuantity) * quantity
                    : 0;

                const roundedAmount = Math.round((amount + Number.EPSILON) * 100) / 100;

                row.querySelector('.item-return-amount').textContent = money(roundedAmount);

                total += roundedAmount;

            } else {
                row.querySelector('.item-return-amount').textContent = money(0);
            }
        });

        total = Math.round((total + Number.EPSILON) * 100) / 100;

        document.getElementById('returnTotal').textContent = money(total);
        document.getElementById('selectedCount').textContent = selectedCount;

        paymentAmount.value = total.toFixed(2);
    }

    searchBtn.addEventListener('click', searchInvoice);

    invoiceInput.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            searchInvoice();
        }
    });

    itemsBody.addEventListener('change', function (event) {

        if (
            event.target.classList.contains('item-select') ||
            event.target.classList.contains('return-qty') ||
            event.target.classList.contains('stock-status')
        ) {
            calculateTotal();
        }
    });

    itemsBody.addEventListener('input', function (event) {
        if (event.target.classList.contains('return-qty')) {
            calculateTotal();
        }
    });

    document.getElementById('salesReturnForm').addEventListener('submit', function (event) {

        if (!currentBill) {
            event.preventDefault();
            alert('Please search and select an invoice first.');
            return;
        }

        const selectedRows = [...itemsBody.querySelectorAll('tr[data-index]')]
            .filter(row => row.querySelector('.item-select').checked);

        if (!selectedRows.length) {
            event.preventDefault();
            alert('Please select at least one product to return.');
            return;
        }

        let hasInvalidQuantity = false;

        selectedRows.forEach(row => {

            const qtyInput = row.querySelector('.return-qty');
            const quantity = Number(qtyInput.value || 0);
            const max = Number(qtyInput.max || 0);

            if (quantity <= 0 || quantity > max) {
                hasInvalidQuantity = true;
                qtyInput.classList.add('is-invalid');
            }
        });

        if (hasInvalidQuantity) {
            event.preventDefault();
            alert('Please enter a valid return quantity for every selected product.');
            return;
        }

        const total = Number(
            document.getElementById('returnTotal').textContent.replace(/[₹,]/g, '')
        );

        const payment = Number(paymentAmount.value || 0);

        if (total <= 0) {
            event.preventDefault();
            alert('Return amount must be greater than zero.');
            return;
        }

        if (Math.abs(total - payment) > 0.01) {
            event.preventDefault();
            alert('Refund amount must match the total return amount.');
            return;
        }

        if (
            ['credit_note', 'outstanding_adjustment'].includes(paymentType.value) &&
            !currentBill.customer_id
        ) {
            event.preventDefault();
            alert('Credit Note and Outstanding Adjustment require a registered customer.');
            return;
        }

        const confirmed = confirm(
            'Are you sure you want to process this sales return?'
        );

        if (!confirmed) {
            event.preventDefault();
        } else {
            document.getElementById('submitReturnBtn').disabled = true;
            document.getElementById('submitReturnBtn').innerHTML =
                '<i class="fas fa-spinner fa-spin mr-1"></i> Processing...';
        }
    });

});
</script>
@endpush