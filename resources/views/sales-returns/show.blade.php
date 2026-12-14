@extends('layouts.app')

@section('title', 'Sales Return Details')
@section('page_title', 'Sales Return Details')
@section('page_subtitle', 'Premium Sales Return Management')

@section('content')

@php
    $return = $salesReturn;

    $statusConfig = [
        'completed' => ['class' => 'success', 'icon' => 'fa-check-circle'],
        'pending' => ['class' => 'warning', 'icon' => 'fa-clock'],
        'cancelled' => ['class' => 'danger', 'icon' => 'fa-times-circle'],
    ];

    $status = $statusConfig[$return->status] ?? [
        'class' => 'secondary',
        'icon' => 'fa-info-circle'
    ];

    $taxTotal = (float)$return->cgst_amount
        + (float)$return->sgst_amount
        + (float)$return->igst_amount;
@endphp

<style>
    .return-details {
        --srd-ink: #13112b;
        --srd-muted: #5c647d;
        --srd-cyan: #06b6d4;
        --srd-violet: #7c3aed;
        --srd-magenta: #ec4899;
        --srd-emerald: #10b981;
        --srd-cobalt: #2563eb;
        --srd-border: #dde4ff;

        color: var(--srd-ink);
        font-family: 'DM Sans', 'Manrope', sans-serif;
        padding: 5px 2px 26px;
    }

    /* 3D TACTILE STUDIO HERO HEADER */
    .return-details .hero-card {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        color: #fff;
        padding: 27px 28px;
        border-radius: 24px;
        margin-bottom: 22px;
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    }

    .return-details .hero-card:before {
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

    .return-details .hero-card:after {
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

    .return-details .hero-content {
        position: relative;
        z-index: 2;
    }

    .return-details .hero-icon {
        width: 56px;
        height: 56px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 18px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, 0.35);
        font-size: 21px;
        box-shadow:
            0 12px 24px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .return-details .hero-title {
        font-family: 'Manrope', sans-serif;
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.35px;
        margin: 0;
        color: #fff;
    }

    .return-details .hero-subtitle {
        color: #cbd5e1;
        font-size: 12.5px;
        margin-top: 5px;
    }

    .return-details .hero-number {
        font-size: 11.5px;
        color: #e0f7fa;
        margin-top: 8px;
    }

    .return-details .hero-number strong {
        color: #fff;
        font-size: 15px;
        font-weight: 800;
        margin-left: 4px;
    }

    .return-details .hero-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .return-details .hero-actions .btn {
        border-radius: 13px;
        font-size: 12.5px;
        font-weight: 800;
        padding: 10px 17px;
        text-decoration: none !important;
        transition: all 0.22s ease;
    }

    .return-details .hero-actions .btn:hover {
        transform: translateY(-2px);
    }

    .return-details .btn-white {
        color: #fff !important;
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        border: 1px solid rgba(255, 255, 255, 0.28);
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    }

    .return-details .btn-white:hover {
        color: #fff !important;
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .return-details .btn-glass {
        color: #fff !important;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.26);
        box-shadow: 0 8px 18px -6px rgba(0, 0, 0, 0.25);
    }

    .return-details .btn-glass:hover {
        color: #fff !important;
        background: rgba(255, 255, 255, 0.22);
        border-color: rgba(255, 255, 255, 0.45);
    }

    /* MAIN DETAIL CARDS */
    .return-details .detail-card {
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

    .return-details .detail-card:hover {
        box-shadow:
            0 20px 38px -12px rgba(30, 27, 75, 0.18),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
    }

    .return-details .section-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        font-family: 'Manrope', sans-serif;
        font-size: 15.5px;
        font-weight: 800;
        margin-bottom: 20px;
        color: var(--srd-ink);
    }

    .return-details .section-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        color: #ffffff;
        border-radius: 13px;
        border: 1px solid rgba(255, 255, 255, 0.45);
        box-shadow:
            0 8px 16px -6px rgba(124, 58, 237, 0.48),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        font-size: 14px;
    }

    /* 3D TACTILE CLAY INFORMATION CARDS */
    .return-details .info-item {
        position: relative;
        overflow: hidden;
        height: 100%;
        background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 18px;
        padding: 16px;
        margin-bottom: 13px;
        box-shadow:
            0 12px 24px -10px rgba(30, 27, 75, 0.12),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
        transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease;
        isolation: isolate;
    }

    .return-details .row > div:nth-child(2) .info-item {
        background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
    }

    .return-details .row > div:nth-child(3) .info-item {
        background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
    }

    .return-details .row > div:nth-child(4) .info-item {
        background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
    }

    .return-details .info-item:after {
        content: "";
        position: absolute;
        z-index: -1;
        width: 85px;
        height: 85px;
        right: -28px;
        bottom: -32px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.38);
        pointer-events: none;
    }

    .return-details .info-item:hover {
        transform: translateY(-4px);
        box-shadow:
            0 18px 30px -10px rgba(30, 27, 75, 0.17),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.98);
    }

    .return-details .info-label {
        color: var(--srd-muted);
        font-size: 10px;
        font-weight: 800;
        margin-bottom: 7px;
        text-transform: uppercase;
        letter-spacing: 0.65px;
    }

    .return-details .info-value {
        position: relative;
        z-index: 1;
        font-family: 'Manrope', sans-serif;
        font-size: 14.5px;
        font-weight: 800;
        color: var(--srd-ink);
        overflow-wrap: anywhere;
    }

    /* STATUS PILLS */
    .return-details .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        border-radius: 30px;
        font-size: 10.5px;
        font-weight: 800;
        text-transform: capitalize;
        letter-spacing: 0.3px;
    }

    .return-details .status-success {
        color: #047857;
        background: #d1fae5;
        border: 1px solid #a7f3d0;
    }

    .return-details .status-warning {
        color: #b45309;
        background: #fef3c7;
        border: 1px solid #fde68a;
    }

    .return-details .status-danger {
        color: #be185d;
        background: #fce7f3;
        border: 1px solid #fbcfe8;
    }

    .return-details .status-secondary {
        color: var(--srd-muted);
        background: #f5f7ff;
        border: 1px solid #ddd6fe;
    }

    /* TABLE */
    .return-details .table-responsive {
        border-radius: 16px;
        border: 1px solid var(--srd-border);
        overflow-x: auto;
        background: #ffffff;
    }

    .return-details .table {
        min-width: 900px;
        font-size: 12px;
        vertical-align: middle;
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .return-details .table thead th {
        background: #f5f7ff;
        color: var(--srd-muted);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.65px;
        padding: 14px 12px;
        border-color: var(--srd-border);
        white-space: nowrap;
        border-top: 0;
    }

    .return-details .table tbody td {
        padding: 13px 12px;
        border-color: #eef2ff;
        color: var(--srd-muted);
        background: #fff;
    }

    .return-details .table tbody tr:hover td {
        background: #f8faff;
    }

    .return-details .product-name {
        color: var(--srd-ink);
        font-weight: 800;
    }

    .return-details .qty-badge {
        display: inline-block;
        background: #f5f7ff;
        color: var(--srd-violet);
        padding: 6px 10px;
        border-radius: 9px;
        border: 1px solid #ddd6fe;
        font-weight: 800;
    }

    .return-details .stock-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border-radius: 30px;
        padding: 6px 11px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .return-details .restock {
        background: #d1fae5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }

    .return-details .damaged {
        background: #fce7f3;
        color: #be185d;
        border: 1px solid #fbcfe8;
    }

    /* REASON */
    .return-details .reason-box {
        background: #f8faff;
        border: 1px solid var(--srd-border);
        border-left: 4px solid var(--srd-violet);
        padding: 17px 19px;
        border-radius: 14px;
        color: var(--srd-ink);
        font-size: 13px;
        font-weight: 500;
        line-height: 1.75;
        overflow-wrap: anywhere;
    }

    /* 3D TACTILE CLAY FINANCIAL TOTALS */
    .return-details .total-box {
        position: relative;
        overflow: hidden;
        background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 20px;
        padding: 22px;
        box-shadow:
            0 16px 32px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
    }

    .return-details .total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--srd-muted);
    }

    .return-details .total-row strong {
        color: var(--srd-ink);
        font-weight: 800;
    }

    .return-details .total-divider {
        border-top: 1px dashed #c7d2fe;
        margin: 16px 0;
    }

    .return-details .grand-total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .return-details .grand-total-label {
        font-family: 'Manrope', sans-serif;
        font-size: 13.5px;
        font-weight: 800;
        color: var(--srd-ink);
    }

    .return-details .grand-total {
        font-family: 'Manrope', sans-serif;
        font-size: 24px;
        font-weight: 800;
        color: var(--srd-violet);
        letter-spacing: -0.4px;
    }

    .return-details .refund-highlight {
        background: rgba(255, 255, 255, 0.82);
        padding: 14px;
        border: 1px solid var(--srd-border);
        border-radius: 14px;
        margin-top: 16px;
        box-shadow: inset 0 2px 3px rgba(255, 255, 255, 0.95);
    }

    /* PAYMENT */
    .return-details .payment-type {
        display: inline-block;
        background: #f5f7ff;
        color: var(--srd-violet);
        padding: 6px 11px;
        border-radius: 9px;
        border: 1px solid #ddd6fe;
        font-weight: 800;
        font-size: 11px;
    }

    /* EMPTY STATE */
    .return-details .empty-state {
        text-align: center;
        padding: 28px;
        color: var(--srd-muted);
    }

    .return-details .empty-state i {
        color: var(--srd-violet);
        opacity: 0.55;
    }

    .return-details .footer-note {
        text-align: center;
        color: var(--srd-muted);
        font-size: 11.5px;
        font-weight: 600;
        padding: 14px 18px;
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.92);
        border: 1px solid var(--srd-border);
        box-shadow: 0 8px 20px -12px rgba(30, 27, 75, 0.10);
    }

    /* RESPONSIVE */
    @media(max-width: 767px) {
        .return-details .hero-card {
            padding: 20px;
            border-radius: 20px;
        }

        .return-details .hero-title {
            font-size: 19px;
        }

        .return-details .detail-card {
            padding: 17px;
            border-radius: 20px;
        }

        .return-details .grand-total {
            font-size: 20px;
        }

        .return-details .hero-actions {
            margin-top: 16px;
        }

        .return-details .hero-actions .btn {
            padding: 9px 12px;
        }

        .return-details .info-item {
            padding: 13px;
        }
    }

    /* PRINT */
    @media print {
        body {
            background: #fff !important;
        }

        .no-print,
        .main-sidebar,
        .main-header,
        .main-footer,
        nav,
        .content-header,
        .control-sidebar {
            display: none !important;
        }

        .content-wrapper,
        .content,
        .return-details {
            margin: 0 !important;
            padding: 0 !important;
            background: #fff !important;
        }

        .return-details .hero-card {
            background: #fff !important;
            color: var(--srd-ink) !important;
            border: 1px solid #ddd !important;
            box-shadow: none !important;
            padding: 15px !important;
        }

        .return-details .hero-title,
        .return-details .hero-number strong {
            color: var(--srd-ink) !important;
        }

        .return-details .hero-subtitle,
        .return-details .hero-number {
            color: var(--srd-muted) !important;
        }

        .return-details .hero-icon {
            background: #f5f7ff !important;
            color: var(--srd-violet) !important;
        }

        .return-details .detail-card {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
            transform: none !important;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .return-details .info-item,
        .return-details .total-box,
        .return-details .refund-highlight,
        .return-details .table thead th,
        .return-details .qty-badge,
        .return-details .payment-type,
        .return-details .reason-box {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .return-details .table-responsive {
            overflow: visible !important;
        }

        .return-details .table {
            min-width: 0 !important;
            font-size: 9px !important;
        }

        .return-details .table thead th,
        .return-details .table tbody td {
            padding: 7px 6px !important;
        }

        .return-details .footer-note {
            padding: 8px;
        }

        @page {
            size: A4;
            margin: 10mm;
        }
    }
</style>

<div class="return-details">

    {{-- HEADER --}}
    <div class="hero-card">
        <div class="hero-content">
            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <div class="d-flex align-items-center">
                    <div class="hero-icon mr-3">
                        <i class="fas fa-undo-alt"></i>
                    </div>

                    <div>
                        <h3 class="hero-title">Sales Return Details</h3>
                        <div class="hero-subtitle">
                            Complete return transaction overview
                        </div>
                        <div class="hero-number">
                            Return Reference:
                            <strong>{{ $return->return_number }}</strong>
                        </div>
                    </div>
                </div>

                <div class="hero-actions no-print mt-3 mt-md-0">
                    <a href="{{ route('sales-returns.index') }}" class="btn btn-glass">
                        <i class="fas fa-arrow-left mr-1"></i> Back
                    </a>

                    <a href="{{ route('sales-returns.receipt', $return->id) }}" class="btn btn-white">
                        <i class="fas fa-receipt mr-1"></i> Receipt
                    </a>
                </div>

            </div>
        </div>
    </div>

    {{-- RETURN SUMMARY --}}
    <div class="detail-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
            <div class="section-heading mb-0">
                <span class="section-icon">
                    <i class="fas fa-chart-pie"></i>
                </span>
                Return Summary
            </div>

            <span class="status-pill status-{{ $status['class'] }}">
                <i class="fas {{ $status['icon'] }}"></i>
                {{ ucfirst($return->status) }}
            </span>
        </div>

        <div class="row">
            <div class="col-lg-3 col-md-6 col-6">
                <div class="info-item">
                    <div class="info-label">Return Number</div>
                    <div class="info-value">{{ $return->return_number }}</div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-6">
                <div class="info-item">
                    <div class="info-label">Return Date</div>
                    <div class="info-value">
                        {{ $return->return_date
                            ? \Carbon\Carbon::parse($return->return_date)->format('d M Y')
                            : '-' }}
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-6">
                <div class="info-item">
                    <div class="info-label">Return Type</div>
                    <div class="info-value">
                        {{ ucfirst($return->return_type) }} Return
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-6">
                <div class="info-item">
                    <div class="info-label">Created By</div>
                    <div class="info-value">
                        {{ $return->creator->name ?? 'System' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ORIGINAL INVOICE --}}
    <div class="detail-card">

        <div class="section-heading">
            <span class="section-icon">
                <i class="fas fa-file-invoice"></i>
            </span>
            Original Invoice Details
        </div>

        <div class="row">
            <div class="col-lg-3 col-md-6 col-6">
                <div class="info-item">
                    <div class="info-label">Invoice Number</div>
                    <div class="info-value">
                        {{ $return->bill->invoice_number ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-6">
                <div class="info-item">
                    <div class="info-label">Invoice Date</div>
                    <div class="info-value">
                        {{ $return->bill && $return->bill->bill_date
                            ? \Carbon\Carbon::parse($return->bill->bill_date)->format('d M Y')
                            : '-' }}
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-6">
                <div class="info-item">
                    <div class="info-label">Customer Name</div>
                    <div class="info-value">
                        {{ $return->customer->name ?? 'Walk-in Customer' }}
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-6">
                <div class="info-item">
                    <div class="info-label">Customer Phone</div>
                    <div class="info-value">
                        {{ $return->customer->phone ?? '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- RETURNED PRODUCTS --}}
    <div class="detail-card">

        <div class="section-heading">
            <span class="section-icon">
                <i class="fas fa-boxes"></i>
            </span>
            Returned Products
        </div>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Variant</th>
                        <th>Sold Qty</th>
                        <th>Return Qty</th>
                        <th>Unit Price</th>
                        <th>GST Amount</th>
                        <th>Return Amount</th>
                        <th>Stock Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($return->items as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <span class="product-name">{{ $item->product_name }}</span>
                            </td>
                            <td>{{ $item->variant_name ?: '-' }}</td>
                            <td>{{ number_format((float)$item->sold_quantity, 3) }}</td>
                            <td>
                                <span class="qty-badge">
                                    {{ number_format((float)$item->return_quantity, 3) }}
                                </span>
                            </td>
                            <td>₹{{ number_format((float)$item->unit_price, 2) }}</td>
                            <td>
                                ₹{{ number_format(
                                    (float)$item->cgst_amount +
                                    (float)$item->sgst_amount +
                                    (float)$item->igst_amount, 2
                                ) }}
                            </td>
                            <td>
                                <strong style="color:var(--srd-ink);">
                                    ₹{{ number_format((float)$item->total_amount, 2) }}
                                </strong>
                            </td>
                            <td>
                                @if($item->stock_status === 'restock')
                                    <span class="stock-badge restock">
                                        <i class="fas fa-check-circle"></i> Restock
                                    </span>
                                @else
                                    <span class="stock-badge damaged">
                                        <i class="fas fa-exclamation-circle"></i> Damaged
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="empty-state">
                                    <i class="fas fa-box-open fa-2x mb-2"></i>
                                    <div>No returned products found.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- RETURN REASON --}}
    <div class="detail-card">

        <div class="section-heading">
            <span class="section-icon">
                <i class="fas fa-comment-alt"></i>
            </span>
            Return Reason
        </div>

        <div class="reason-box">
            {{ $return->return_reason ?: 'No reason provided.' }}
        </div>
    </div>

    {{-- PAYMENT DETAILS --}}
    <div class="detail-card">

        <div class="section-heading">
            <span class="section-icon">
                <i class="fas fa-wallet"></i>
            </span>
            Refund / Adjustment Details
        </div>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Payment Type</th>
                        <th>Amount</th>
                        <th>Transaction Reference</th>
                        <th>Notes</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($return->payments as $index => $payment)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <span class="payment-type">
                                    {{ ucwords(str_replace('_', ' ', $payment->payment_type)) }}
                                </span>
                            </td>
                            <td>
                                <strong style="color:var(--srd-ink);">
                                    ₹{{ number_format((float)$payment->amount, 2) }}
                                </strong>
                            </td>
                            <td>{{ $payment->transaction_reference ?: '-' }}</td>
                            <td>{{ $payment->notes ?: '-' }}</td>
                            <td>
                                {{ $payment->paid_at
                                    ? \Carbon\Carbon::parse($payment->paid_at)->format('d M Y h:i A')
                                    : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="fas fa-wallet fa-2x mb-2"></i>
                                    <div>No payment details found.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- FINANCIAL SUMMARY --}}
    <div class="detail-card">

        <div class="section-heading">
            <span class="section-icon">
                <i class="fas fa-calculator"></i>
            </span>
            Financial Summary
        </div>

        <div class="row justify-content-end">
            <div class="col-lg-5 col-md-7">

                <div class="total-box">

                    <div class="total-row">
                        <span>Subtotal</span>
                        <strong>₹{{ number_format((float)$return->subtotal, 2) }}</strong>
                    </div>

                    <div class="total-row">
                        <span>CGST</span>
                        <strong>₹{{ number_format((float)$return->cgst_amount, 2) }}</strong>
                    </div>

                    <div class="total-row">
                        <span>SGST</span>
                        <strong>₹{{ number_format((float)$return->sgst_amount, 2) }}</strong>
                    </div>

                    <div class="total-row">
                        <span>IGST</span>
                        <strong>₹{{ number_format((float)$return->igst_amount, 2) }}</strong>
                    </div>

                    <div class="total-row">
                        <span>Total Tax</span>
                        <strong>₹{{ number_format($taxTotal, 2) }}</strong>
                    </div>

                    <div class="total-divider"></div>

                    <div class="grand-total-row">
                        <span class="grand-total-label">Total Return Amount</span>
                        <span class="grand-total">
                            ₹{{ number_format((float)$return->total_amount, 2) }}
                        </span>
                    </div>

                    <div class="refund-highlight">
                        <div class="total-row mb-2">
                            <span>Refund Amount</span>
                            <strong style="color:#047857;">
                                ₹{{ number_format((float)$return->refund_amount, 2) }}
                            </strong>
                        </div>

                        <div class="total-row mb-0">
                            <span>Adjusted Amount</span>
                            <strong style="color:var(--srd-violet);">
                                ₹{{ number_format((float)$return->adjusted_amount, 2) }}
                            </strong>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="footer-note">
        <i class="fas fa-shield-alt mr-1" style="color:var(--srd-violet);"></i>
        Sales Return Transaction Details | ZapPaintPro
    </div>

</div>

@endsection