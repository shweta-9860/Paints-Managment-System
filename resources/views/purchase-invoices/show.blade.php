@extends('layouts.app')

@section('title', 'Purchase Invoice Details')
@section('page_title', 'Purchase Invoice Details')
@section('page_subtitle', 'View purchase invoice, products and payment allocation')

@section('content')

<div class="container-fluid py-4 purchase-details-page">

    <div class="purchase-details-wrapper">

        {{-- HEADER --}}
        <div class="purchase-details-header">
            <div class="header-content">
                <span class="header-label">
                    <i class="fas fa-file-invoice"></i> PURCHASE MANAGEMENT
                </span>

                <h2>Purchase Invoice Details</h2>

                <p>
                    Invoice No:
                    <strong>{{ $purchaseInvoice->invoice_number }}</strong>
                </p>
            </div>

            <a href="{{ route('purchase-invoices.index') }}"
               class="purchase-back-btn">
                <i class="fas fa-arrow-left"></i>
                Back
            </a>
        </div>

        {{-- INVOICE INFORMATION --}}
        <div class="purchase-info-grid">

            <div class="purchase-info-box supplier-box">
                <div class="info-icon purple">
                    <i class="fas fa-truck"></i>
                </div>
                <div>
                    <small>Supplier</small>
                    <h5>{{ $purchaseInvoice->supplier->supplier_name }}</h5>
                </div>
            </div>

            <div class="purchase-info-box">
                <div class="info-icon blue">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div>
                    <small>Invoice Date</small>
                    <h5>{{ $purchaseInvoice->invoice_date?->format('d-m-Y') ?? '-' }}</h5>
                </div>
            </div>

            <div class="purchase-info-box">
                <div class="info-icon orange">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div>
                    <small>Due Date</small>
                    <h5>{{ $purchaseInvoice->due_date?->format('d-m-Y') ?? '-' }}</h5>
                </div>
            </div>

            <div class="purchase-info-box">
                <div class="info-icon green">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <small>Invoice Status</small>
                    <span class="invoice-status {{ $purchaseInvoice->status }}">
                        {{ ucfirst($purchaseInvoice->status) }}
                    </span>
                </div>
            </div>

        </div>

        {{-- INVOICE ITEMS --}}
        <div class="purchase-section-card">

            <div class="purchase-section-header">
                <div class="section-heading">
                    <div class="section-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <div>
                        <h4>Invoice Items</h4>
                        <p>Products included in this invoice</p>
                    </div>
                </div>

                <span class="section-count">
                    <i class="fas fa-list"></i>
                    {{ $purchaseInvoice->items->count() }} Items
                </span>
            </div>

            <div class="table-responsive purchase-table-wrapper">
                <table class="table purchase-details-table">

                    <thead>
                        <tr>
                            <th>PRODUCT</th>
                            <th>QUANTITY</th>
                            <th>UNIT</th>
                            <th>PRICE</th>
                            <th>TAX %</th>
                            <th class="text-end">TOTAL</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($purchaseInvoice->items as $item)
                        <tr>
                            <td>
                                <div class="product-name-cell">
                                    <div class="product-mini-icon">
                                        <i class="fas fa-paint-roller"></i>
                                    </div>
                                    <strong>{{ $item->product_name }}</strong>
                                </div>
                            </td>

                            <td>
                                <span class="quantity-badge">
                                    {{ number_format($item->quantity, 3) }}
                                </span>
                            </td>

                            <td>{{ $item->unit }}</td>

                            <td>
                                ₹ {{ number_format($item->unit_price, 2) }}
                            </td>

                            <td>
                                <span class="tax-badge">
                                    {{ number_format($item->tax_percent, 2) }}%
                                </span>
                            </td>

                            <td class="text-end">
                                <strong class="product-total">
                                    ₹ {{ number_format($item->line_total, 2) }}
                                </strong>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                No invoice items available.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>

                </table>
            </div>

            {{-- INVOICE TOTALS --}}
            <div class="purchase-total-area">

                <div class="total-box">

                    <div class="total-row">
                        <span>Subtotal</span>
                        <strong>₹ {{ number_format($purchaseInvoice->subtotal, 2) }}</strong>
                    </div>

                    <div class="total-row">
                        <span>Discount</span>
                        <strong class="discount-value">
                            - ₹ {{ number_format($purchaseInvoice->discount, 2) }}
                        </strong>
                    </div>

                    <div class="total-row">
                        <span>Tax Amount</span>
                        <strong class="tax-value">
                            ₹ {{ number_format($purchaseInvoice->tax_amount, 2) }}
                        </strong>
                    </div>

                    <div class="grand-total-row">
                        <div>
                            <small>GRAND TOTAL</small>
                            <h3>₹ {{ number_format($purchaseInvoice->total_amount, 2) }}</h3>
                        </div>

                        <div class="grand-total-icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>

                </div>

            </div>

        </div>

        {{-- PAYMENT ALLOCATION SUMMARY --}}
        <div class="purchase-section-card">

            @php
                $allocated = $purchaseInvoice->allocations->sum('allocated_amount');
                $outstanding = max(0, $purchaseInvoice->total_amount - $allocated);
            @endphp

            <div class="purchase-section-header">
                <div class="section-heading">
                    <div class="section-icon green-icon">
                        <i class="fas fa-money-check-alt"></i>
                    </div>
                    <div>
                        <h4>Payment Allocation Summary</h4>
                        <p>Payment details and remaining invoice balance</p>
                    </div>
                </div>

                <span class="section-count">
                    <i class="fas fa-receipt"></i>
                    {{ $purchaseInvoice->allocations->count() }} Payments
                </span>
            </div>

            {{-- PAYMENT CARDS --}}
            <div class="payment-summary-grid">

                <div class="payment-summary-card invoice-amount-card blue-card">
                    <div class="payment-card-top">
                        <span>Invoice Amount</span>
                        <div class="payment-icon blue-payment">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                    </div>

                    <h3>₹ {{ number_format($purchaseInvoice->total_amount, 2) }}</h3>
                    <small>Total Invoice Value</small>
                </div>

                <div class="payment-summary-card paid-amount-card teal-card">
                    <div class="payment-card-top">
                        <span>Allocated Payment</span>
                        <div class="payment-icon green-payment">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>

                    <h3>₹ {{ number_format($allocated, 2) }}</h3>
                    <small>Amount Paid</small>
                </div>

                <div class="payment-summary-card outstanding-amount-card orange-card">
                    <div class="payment-card-top">
                        <span>Outstanding</span>
                        <div class="payment-icon orange-payment">
                            <i class="fas fa-hourglass-half"></i>
                        </div>
                    </div>

                    <h3>₹ {{ number_format($outstanding, 2) }}</h3>
                    <small>Remaining Amount</small>
                </div>

            </div>

            {{-- PAYMENT TABLE --}}
            @if($purchaseInvoice->allocations->count())

                <div class="payment-history-heading">
                    <i class="fas fa-history"></i>
                    Payment History
                </div>

                <div class="table-responsive purchase-table-wrapper">
                    <table class="table purchase-details-table payment-history-table">

                        <thead>
                            <tr>
                                <th>PAYMENT NUMBER</th>
                                <th>PAYMENT DATE</th>
                                <th>PAYMENT MODE</th>
                                <th class="text-end">ALLOCATED AMOUNT</th>
                            </tr>
                        </thead>

                        <tbody>
                        @foreach($purchaseInvoice->allocations as $allocation)
                            <tr>
                                <td>
                                    <span class="payment-number">
                                        <i class="fas fa-receipt"></i>
                                        {{ $allocation->payment->payment_number ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $allocation->payment->payment_date?->format('d-m-Y') ?? '-' }}
                                </td>

                                <td>
                                    <span class="payment-mode-badge">
                                        <i class="fas fa-money-bill-wave"></i>
                                        {{ ucfirst($allocation->payment->payment_mode ?? '-') }}
                                    </span>
                                </td>

                                <td class="text-end">
                                    <strong class="allocated-amount">
                                        ₹ {{ number_format($allocation->allocated_amount, 2) }}
                                    </strong>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>

                    </table>
                </div>

            @else

                <div class="no-payment-box">
                    <div class="no-payment-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div>
                        <strong>No Payments Allocated</strong>
                        <p>No payments have been allocated to this invoice yet.</p>
                    </div>
                </div>

            @endif

        </div>

        {{-- NOTES --}}
        <div class="purchase-section-card notes-card">

            <div class="purchase-section-header">
                <div class="section-heading">
                    <div class="section-icon orange-icon">
                        <i class="fas fa-sticky-note"></i>
                    </div>
                    <div>
                        <h4>Invoice Notes</h4>
                        <p>Additional information</p>
                    </div>
                </div>
            </div>

            <div class="notes-content">
                <i class="fas fa-quote-left"></i>
                <p>{{ $purchaseInvoice->notes ?: 'No notes available.' }}</p>
            </div>

        </div>

    </div>
</div>

<style>

/* =========================================
   ZAPPAINTPRO - PURCHASE INVOICE DETAILS
   3D TACTILE STUDIO THEME
========================================= */

.purchase-details-page {
    --pid-ink: #13112b;
    --pid-muted: #5c647d;
    --pid-cyan: #06b6d4;
    --pid-violet: #7c3aed;
    --pid-magenta: #ec4899;
    --pid-emerald: #10b981;
    --pid-cobalt: #2563eb;
    background: #f5f7ff;
    min-height: 100vh;
    padding: 25px !important;
    font-family: 'DM Sans', 'Manrope', sans-serif;
    color: var(--pid-ink);
}

.purchase-details-wrapper {
    max-width: 1600px;
    margin: auto;
}

/* 3D STUDIO HEADER */

.purchase-details-header {
    position: relative;
    overflow: hidden;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    padding: 26px 30px;
    margin-bottom: 26px;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    border-radius: 24px;
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
}

.purchase-details-header::before {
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

.purchase-details-header::after {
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

.purchase-details-header .header-content,
.purchase-details-header .purchase-back-btn {
    position: relative;
    z-index: 2;
}

.header-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(145deg, rgba(6, 182, 212, 0.22), rgba(124, 58, 237, 0.28));
    border: 1px solid rgba(255, 255, 255, 0.22);
    color: #e0f7fa;
    padding: 6px 13px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.85px;
    margin-bottom: 12px;
}

.purchase-details-header h2 {
    font-family: 'Manrope', sans-serif;
    color: #ffffff;
    font-weight: 800;
    font-size: 26px;
    letter-spacing: -0.4px;
    margin: 0;
}

.purchase-details-header p {
    color: #cbd5e1;
    margin: 8px 0 0;
    font-size: 13.5px;
}

.purchase-details-header p strong {
    color: #ffffff;
}

.purchase-back-btn {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    color: var(--pid-ink);
    padding: 11px 20px;
    border-radius: 13px;
    border: 1px solid rgba(255, 255, 255, 0.85);
    text-decoration: none !important;
    font-size: 12.5px;
    font-weight: 800;
    box-shadow: 0 8px 18px -6px rgba(0, 0, 0, 0.25);
    transition: all 0.22s ease;
    white-space: nowrap;
}

.purchase-back-btn:hover {
    background: #ffffff;
    color: var(--pid-violet);
    transform: translateY(-2px);
    box-shadow: 0 14px 24px -6px rgba(0, 0, 0, 0.32);
}

/* =========================================
   3D TACTILE CLAY INFO CARDS
========================================= */

.purchase-info-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 24px;
}

.purchase-info-box {
    position: relative;
    display: flex;
    align-items: center;
    gap: 15px;
    min-width: 0;
    min-height: 116px;
    padding: 20px;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 22px;
    background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
    box-shadow:
        0 16px 32px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
        inset 0 -3px 6px rgba(148, 163, 184, 0.14);
    transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
    isolation: isolate;
}

.purchase-info-box::after,
.payment-summary-card::after {
    content: "";
    position: absolute;
    z-index: -1;
    width: 105px;
    height: 105px;
    right: -30px;
    bottom: -34px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.36);
    pointer-events: none;
}

.purchase-info-box:hover,
.payment-summary-card:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow:
        0 24px 40px -12px rgba(30, 27, 75, 0.20),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
        inset 0 -3px 6px rgba(148, 163, 184, 0.16);
}

.supplier-box {
    background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
}

.purchase-info-box:nth-child(2) {
    background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
}

.purchase-info-box:nth-child(3) {
    background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
}

.purchase-info-box:nth-child(4) {
    background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
}

.info-icon {
    position: relative;
    z-index: 2;
    width: 48px;
    height: 48px;
    min-width: 48px;
    border: 1px solid rgba(255, 255, 255, 0.45);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    color: #ffffff;
}

.info-icon.purple {
    background: linear-gradient(145deg, #7c3aed, #ec4899);
    box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.info-icon.blue {
    background: linear-gradient(145deg, #06b6d4, #2563eb);
    box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.55), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.info-icon.orange {
    background: linear-gradient(145deg, #ec4899, #be185d);
    box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.info-icon.green {
    background: linear-gradient(145deg, #10b981, #059669);
    box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.purchase-info-box > div:last-child {
    position: relative;
    z-index: 2;
    min-width: 0;
}

.purchase-info-box small {
    display: block;
    color: var(--pid-muted);
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: 0.65px;
    margin-bottom: 6px;
    text-transform: uppercase;
}

.purchase-info-box h5 {
    font-family: 'Manrope', sans-serif;
    color: var(--pid-ink);
    font-size: 15px;
    font-weight: 800;
    margin: 0;
    overflow-wrap: anywhere;
}

/* STATUS */

.invoice-status {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.3px;
    background: #f1f5f9;
    color: var(--pid-muted);
}

.invoice-status.paid {
    background: #d1fae5;
    color: #047857;
}

.invoice-status.partial {
    background: #ede9fe;
    color: #6d28d9;
}

.invoice-status.pending {
    background: #fef3c7;
    color: #b45309;
}

.invoice-status.unpaid {
    background: #fce7f3;
    color: #be185d;
}

/* MAIN SECTION */

.purchase-section-card {
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    padding: 25px;
    margin-bottom: 24px;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
}

.purchase-section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 22px;
    padding-bottom: 16px;
    border-bottom: 1px solid #e0e7ff;
}

.section-heading {
    display: flex;
    align-items: center;
    gap: 13px;
}

.section-icon {
    width: 45px;
    height: 45px;
    min-width: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #ffffff;
    font-size: 17px;
    box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.section-icon.green-icon {
    background: linear-gradient(145deg, #10b981, #059669);
    box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.section-icon.orange-icon {
    background: linear-gradient(145deg, #7c3aed, #ec4899);
    box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.purchase-section-header h4 {
    font-family: 'Manrope', sans-serif;
    margin: 0;
    color: var(--pid-ink);
    font-size: 17.5px;
    font-weight: 800;
}

.purchase-section-header p {
    color: var(--pid-muted);
    font-size: 12px;
    margin: 4px 0 0;
}

.section-count {
    background: #f5f7ff;
    color: var(--pid-violet);
    border: 1px solid #ddd6fe;
    padding: 8px 14px;
    border-radius: 30px;
    font-size: 11.5px;
    font-weight: 800;
    white-space: nowrap;
}

/* TABLE */

.purchase-table-wrapper {
    border: 1px solid #dde4ff;
    border-radius: 18px;
    overflow: hidden;
    background: #ffffff;
    box-shadow: 0 8px 20px -10px rgba(30, 27, 75, 0.08);
}

.purchase-details-table {
    margin: 0;
    min-width: 700px;
}

.purchase-details-table thead {
    background: #f5f7ff;
}

.purchase-details-table th {
    padding: 15px 14px;
    color: var(--pid-muted);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.65px;
    text-transform: uppercase;
    border-bottom: 1px solid #dde4ff;
    white-space: nowrap;
}

.purchase-details-table td {
    padding: 15px 14px;
    color: var(--pid-muted);
    font-size: 12.5px;
    vertical-align: middle;
    border-color: #eef2ff;
    background: #ffffff;
}

.purchase-details-table tbody tr {
    transition: background 0.18s ease;
}

.purchase-details-table tbody tr:hover td {
    background: #f8faff;
}

.product-name-cell {
    display: flex;
    align-items: center;
    gap: 11px;
}

.product-name-cell strong {
    color: var(--pid-ink);
    font-weight: 800;
}

.product-mini-icon {
    width: 35px;
    height: 35px;
    min-width: 35px;
    background: #f5f7ff;
    border: 1px solid #ddd6fe;
    color: var(--pid-violet);
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.quantity-badge {
    display: inline-block;
    background: #f5f7ff;
    border: 1px solid #ddd6fe;
    padding: 6px 10px;
    border-radius: 9px;
    color: var(--pid-violet);
    font-size: 11.5px;
    font-weight: 800;
}

.tax-badge {
    background: #f5f7ff;
    border: 1px solid #ddd6fe;
    color: var(--pid-ink);
    padding: 6px 10px;
    border-radius: 9px;
    font-size: 11.5px;
    font-weight: 800;
}

.product-total {
    color: var(--pid-ink);
    font-size: 13.5px;
    font-weight: 800;
    white-space: nowrap;
}

/* INVOICE TOTALS */

.purchase-total-area {
    display: flex;
    justify-content: flex-end;
    margin-top: 22px;
}

.total-box {
    width: 100%;
    max-width: 420px;
    background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 20px;
    padding: 22px;
    box-shadow:
        0 14px 28px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
}

.total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 9px 0;
    color: var(--pid-muted);
    font-size: 13px;
    font-weight: 600;
}

.total-row strong {
    color: var(--pid-ink);
    font-weight: 800;
    white-space: nowrap;
}

.discount-value {
    color: #be185d !important;
}

.tax-value {
    color: #047857 !important;
}

.grand-total-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    border-top: 1px dashed #c7d2fe;
    margin-top: 12px;
    padding-top: 18px;
}

.grand-total-row small {
    color: var(--pid-muted);
    font-weight: 800;
    font-size: 10.5px;
    letter-spacing: 0.75px;
}

.grand-total-row h3 {
    font-family: 'Manrope', sans-serif;
    color: var(--pid-ink);
    font-size: 25px;
    font-weight: 800;
    letter-spacing: -0.4px;
    margin: 6px 0 0;
}

.grand-total-icon {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    border: 1px solid rgba(255, 255, 255, 0.35);
    color: white;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
    box-shadow:
        0 10px 20px -6px rgba(124, 58, 237, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

/* =========================================
   PAYMENT SUMMARY - 3D TACTILE CLAY CARDS
========================================= */

.payment-summary-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 24px;
}

.payment-summary-card {
    position: relative;
    min-height: 152px;
    padding: 21px 22px;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 22px;
    box-shadow:
        0 16px 32px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
        inset 0 -3px 6px rgba(148, 163, 184, 0.14);
    transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
    isolation: isolate;
}

.blue-card {
    background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
}

.teal-card {
    background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
}

.orange-card {
    background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
}

.payment-card-top {
    position: relative;
    z-index: 2;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.payment-card-top span {
    color: var(--pid-muted);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.65px;
    text-transform: uppercase;
}

.payment-icon {
    width: 44px;
    height: 44px;
    border: 1px solid rgba(255, 255, 255, 0.45);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    color: #ffffff;
}

.blue-payment {
    background: linear-gradient(145deg, #06b6d4, #2563eb);
    box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.55), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.green-payment {
    background: linear-gradient(145deg, #10b981, #059669);
    box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.orange-payment {
    background: linear-gradient(145deg, #ec4899, #be185d);
    box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.payment-summary-card h3 {
    position: relative;
    z-index: 2;
    color: var(--pid-ink);
    font-family: 'Manrope', sans-serif;
    font-size: 24px;
    font-weight: 800;
    letter-spacing: -0.4px;
    margin: 15px 0 5px;
    overflow-wrap: anywhere;
}

.payment-summary-card > small {
    position: relative;
    z-index: 2;
    color: var(--pid-muted);
    font-size: 11px;
    font-weight: 600;
}

/* PAYMENT HISTORY */

.payment-history-heading {
    font-family: 'Manrope', sans-serif;
    color: var(--pid-ink);
    font-weight: 800;
    font-size: 14.5px;
    margin: 8px 0 14px;
    display: flex;
    align-items: center;
    gap: 9px;
}

.payment-history-heading i {
    color: var(--pid-violet);
}

.payment-number {
    color: var(--pid-violet);
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.payment-mode-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: #f5f7ff;
    border: 1px solid #ddd6fe;
    color: var(--pid-violet);
    padding: 6px 11px;
    border-radius: 9px;
    font-size: 11.5px;
    font-weight: 800;
}

.allocated-amount {
    color: #047857;
    font-weight: 800;
    white-space: nowrap;
}

/* NO PAYMENT */

.no-payment-box {
    display: flex;
    align-items: center;
    gap: 15px;
    background: linear-gradient(145deg, #ffffff 0%, #f5f7ff 100%);
    border: 1px dashed #c7d2fe;
    border-radius: 18px;
    padding: 20px 22px;
}

.no-payment-icon {
    width: 46px;
    height: 46px;
    min-width: 46px;
    border-radius: 14px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    box-shadow: 0 8px 16px -6px rgba(124, 58, 237, 0.45);
}

.no-payment-box strong {
    color: var(--pid-ink);
    font-size: 14px;
    font-weight: 800;
}

.no-payment-box p {
    color: var(--pid-muted);
    font-size: 12.5px;
    margin: 4px 0 0;
}

/* NOTES */

.notes-content {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    background: #fef3c7;
    border: 1px solid #fde68a;
    border-left: 4px solid #d97706;
    border-radius: 16px;
    padding: 18px 20px;
}

.notes-content i {
    color: #b45309;
    font-size: 18px;
    margin-top: 3px;
}

.notes-content p {
    color: #92400e;
    font-weight: 600;
    line-height: 1.7;
    margin: 0;
    overflow-wrap: anywhere;
}

/* RESPONSIVE */

@media(max-width:1200px) {
    .purchase-info-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width:768px) {

    .purchase-details-page {
        padding: 15px !important;
    }

    .purchase-details-header {
        align-items: flex-start;
        flex-direction: column;
        padding: 21px;
        border-radius: 20px;
    }

    .purchase-details-header h2 {
        font-size: 22px;
    }

    .purchase-back-btn {
        align-self: flex-start;
    }

    .purchase-section-card {
        padding: 17px;
        border-radius: 20px;
    }

    .purchase-section-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .purchase-info-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .payment-summary-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .payment-summary-card {
        min-height: 138px;
    }

    .total-box {
        max-width: 100%;
    }

    .grand-total-row h3 {
        font-size: 22px;
    }
}

</style>

@endsection