@extends('layouts.app')

@section('title', 'Purchase Debit Note Details')
@section('page_title', 'Purchase Debit Note Details')
@section('page_subtitle', 'Purchase Return & Supplier Debit Note Information')

@section('content')

<div class="container-fluid purchase-return-detail">

    <style>
        .purchase-return-detail {
            --pdn-ink: #13112b;
            --pdn-muted: #5c647d;
            --pdn-cyan: #06b6d4;
            --pdn-violet: #7c3aed;
            --pdn-magenta: #ec4899;
            --pdn-emerald: #10b981;
            --pdn-cobalt: #2563eb;
            color: var(--pdn-ink);
            font-family: 'DM Sans', 'Manrope', sans-serif;
            padding-bottom: 30px;
        }

        /* =========================
           3D TACTILE STUDIO HERO
        ========================== */
        .pr-topbar {
            background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 24px;
            padding: 28px 30px;
            color: #fff;
            box-shadow:
                0 20px 38px -12px rgba(19, 17, 43, 0.34),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
            position: relative;
            overflow: hidden;
        }

        .pr-topbar:before {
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

        .pr-topbar:after {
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

        .pr-topbar-content {
            position: relative;
            z-index: 2;
        }

        .pr-eyebrow {
            display: inline-block;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #e0f7fa;
            background: linear-gradient(145deg, rgba(6, 182, 212, 0.22), rgba(124, 58, 237, 0.28));
            border: 1px solid rgba(255, 255, 255, 0.22);
            padding: 4px 11px;
            border-radius: 30px;
        }

        .pr-topbar h3 {
            font-family: 'Manrope', sans-serif;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.4px;
            margin: 10px 0 12px;
        }

        .pr-document-number {
            display: inline-block;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 11px;
            padding: 7px 14px;
            font-size: 12.5px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #ffffff;
        }

        /* =========================
           BUTTONS
        ========================== */
        .pr-back-btn {
            background: linear-gradient(145deg, #ffffff, #f8faff);
            color: var(--pdn-ink) !important;
            border: 1px solid rgba(255, 255, 255, 0.85);
            border-radius: 13px;
            padding: 11px 19px;
            font-size: 12.5px;
            font-weight: 800;
            text-decoration: none !important;
            box-shadow: 0 8px 18px -6px rgba(0, 0, 0, 0.25);
            transition: all 0.22s ease;
        }

        .pr-back-btn:hover {
            background: #ffffff;
            color: var(--pdn-violet) !important;
            transform: translateY(-2px);
            box-shadow: 0 14px 24px -6px rgba(0, 0, 0, 0.32);
        }

        /* =========================
           MAIN SECTIONS
        ========================== */
        .pr-section {
            background: rgba(255, 255, 255, 0.94);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.92);
            box-shadow:
                0 16px 34px -12px rgba(30, 27, 75, 0.14),
                inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
            margin-top: 22px;
            overflow: hidden;
        }

        .pr-section-heading {
            padding: 19px 24px;
            border-bottom: 1px solid #e0e7ff;
            background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .pr-heading-title {
            font-family: 'Manrope', sans-serif;
            font-size: 15.5px;
            font-weight: 800;
            color: var(--pdn-ink);
            margin: 0;
            display: flex;
            align-items: center;
        }

        .pr-heading-icon {
            width: 40px;
            height: 40px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            border-radius: 13px;
            margin-right: 11px;
            background: linear-gradient(145deg, #06b6d4, #7c3aed);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.45);
            box-shadow:
                0 8px 16px -6px rgba(124, 58, 237, 0.48),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        }

        .pr-section-body {
            padding: 23px;
        }

        /* =========================
           3D TACTILE CLAY INFO CARDS
        ========================== */
        .pr-info-card {
            position: relative;
            height: 100%;
            border-radius: 22px;
            padding: 21px;
            border: 1px solid rgba(255, 255, 255, 0.92);
            overflow: hidden;
            box-shadow:
                0 16px 32px -12px rgba(30, 27, 75, 0.14),
                inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
                inset 0 -3px 6px rgba(148, 163, 184, 0.14);
            transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
            isolation: isolate;
        }

        .pr-info-card:after {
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

        .pr-info-card:hover {
            transform: translateY(-6px) scale(1.01);
            box-shadow:
                0 24px 40px -12px rgba(30, 27, 75, 0.20),
                inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
                inset 0 -3px 6px rgba(148, 163, 184, 0.16);
        }

        .pr-info-card.supplier {
            background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
        }

        .pr-info-card.invoice {
            background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
        }

        .pr-info-card.date {
            background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
        }

        .pr-info-label {
            position: relative;
            z-index: 2;
            color: var(--pdn-muted);
            text-transform: uppercase;
            letter-spacing: 0.7px;
            font-size: 10.5px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .pr-info-value {
            position: relative;
            z-index: 2;
            font-family: 'Manrope', sans-serif;
            color: var(--pdn-ink);
            font-size: 16.5px;
            font-weight: 800;
            margin-bottom: 6px;
            word-break: break-word;
        }

        .pr-info-sub {
            position: relative;
            z-index: 2;
            color: var(--pdn-muted);
            font-size: 12px;
        }

        .pr-info-icon {
            position: relative;
            z-index: 2;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.45);
            margin-bottom: 16px;
        }

        .supplier .pr-info-icon {
            background: linear-gradient(145deg, #10b981, #059669);
            box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        }

        .invoice .pr-info-icon {
            background: linear-gradient(145deg, #06b6d4, #2563eb);
            box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.55), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        }

        .date .pr-info-icon {
            background: linear-gradient(145deg, #ec4899, #be185d);
            box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        }

        /* =========================
           STATUS
        ========================== */
        .pr-status {
            display: inline-block;
            border-radius: 30px;
            padding: 7px 14px;
            background: #d1fae5;
            color: #047857;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.4px;
            border: 1px solid #a7f3d0;
        }

        .pr-status i {
            margin-right: 5px;
        }

        /* =========================
           REASON / CREATOR
        ========================== */
        .pr-meta-box {
            background: #f8faff;
            border: 1px solid #dde4ff;
            border-radius: 16px;
            padding: 16px 18px;
            height: 100%;
        }

        .pr-meta-value {
            color: var(--pdn-ink);
            font-size: 13.5px;
            font-weight: 800;
            word-break: break-word;
        }

        /* =========================
           PRODUCT TABLE
        ========================== */
        .pr-table-wrap {
            padding: 18px 22px 22px;
        }

        .pr-table {
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
        }

        .pr-table thead th {
            background: #f5f7ff;
            color: var(--pdn-muted);
            border: 0;
            border-bottom: 1px solid #dde4ff;
            padding: 15px 13px;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.65px;
            white-space: nowrap;
            font-weight: 800;
        }

        .pr-table thead th:first-child {
            border-radius: 12px 0 0 0;
        }

        .pr-table thead th:last-child {
            border-radius: 0 12px 0 0;
        }

        .pr-table tbody td {
            padding: 16px 13px;
            vertical-align: middle;
            border-top: 1px solid #eef2ff;
            color: var(--pdn-muted);
            font-size: 12.5px;
            background: #ffffff;
        }

        .pr-table tbody tr {
            transition: background 0.18s ease;
        }

        .pr-table tbody tr:hover td {
            background: #f8faff;
        }

        .pr-product {
            display: flex;
            align-items: center;
        }

        .pr-product-icon {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border-radius: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f5f7ff;
            color: var(--pdn-violet);
            border: 1px solid #ddd6fe;
            margin-right: 12px;
        }

        .pr-product-name {
            color: var(--pdn-ink);
            font-weight: 800;
            font-size: 13px;
        }

        .pr-product-sub {
            font-size: 11px;
            color: var(--pdn-muted);
            margin-top: 3px;
        }

        .pr-qty {
            background: #d1fae5;
            color: #047857;
            border: 1px solid #a7f3d0;
            border-radius: 9px;
            padding: 6px 11px;
            font-size: 11.5px;
            font-weight: 800;
            display: inline-block;
            white-space: nowrap;
        }

        .pr-amount {
            font-weight: 800;
            color: var(--pdn-ink);
            white-space: nowrap;
        }

        /* =========================
           NOTES
        ========================== */
        .pr-note-box {
            height: 100%;
            background: #fef3c7;
            border: 1px solid #fde68a;
            border-left: 4px solid #d97706;
            border-radius: 20px;
            padding: 22px;
            box-shadow: 0 12px 24px -12px rgba(30, 27, 75, 0.10);
        }

        .pr-note-title {
            font-family: 'Manrope', sans-serif;
            font-size: 14px;
            font-weight: 800;
            color: #92400e;
            margin-bottom: 12px;
        }

        .pr-note-text {
            color: #92400e;
            font-size: 13px;
            font-weight: 500;
            line-height: 1.7;
            margin-bottom: 0;
            white-space: pre-line;
        }

        /* =========================
           TOTAL CARD
        ========================== */
        .pr-total-card {
            background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
            border: 1px solid rgba(255, 255, 255, 0.92);
            border-radius: 22px;
            padding: 22px;
            box-shadow:
                0 16px 32px -12px rgba(30, 27, 75, 0.14),
                inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
        }

        .pr-total-heading {
            font-family: 'Manrope', sans-serif;
            color: var(--pdn-ink);
            font-weight: 800;
            font-size: 14.5px;
            margin-bottom: 18px;
        }

        .pr-total-heading i {
            color: var(--pdn-violet);
        }

        .pr-total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 13px;
            color: var(--pdn-muted);
            font-size: 13px;
            font-weight: 600;
            gap: 12px;
        }

        .pr-total-row strong {
            color: var(--pdn-ink);
            font-size: 13.5px;
            font-weight: 800;
            white-space: nowrap;
        }

        .pr-total-final {
            border-top: 1px dashed #c7d2fe;
            padding-top: 16px;
            margin-top: 16px;
            margin-bottom: 0;
        }

        .pr-total-final span {
            color: var(--pdn-ink);
            font-weight: 800;
            font-size: 15px;
        }

        .pr-total-final strong {
            font-family: 'Manrope', sans-serif;
            color: var(--pdn-violet);
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.4px;
        }

        /* =========================
           FOOTER
        ========================== */
        .pr-footer {
            margin-top: 22px;
            padding: 16px 20px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid #dde4ff;
            color: var(--pdn-muted);
            font-size: 11.5px;
            font-weight: 600;
            text-align: center;
            box-shadow: 0 8px 20px -12px rgba(30, 27, 75, 0.10);
        }

        /* =========================
           RESPONSIVE
        ========================== */
        @media(max-width: 767px) {
            .pr-topbar {
                padding: 22px 19px;
                border-radius: 20px;
            }

            .pr-topbar h3 {
                font-size: 22px;
            }

            .pr-section {
                border-radius: 20px;
            }

            .pr-section-body {
                padding: 16px;
            }

            .pr-section-heading {
                padding: 16px;
            }

            .pr-table-wrap {
                padding: 12px 12px 15px;
            }

            .pr-back-btn {
                margin-top: 15px;
            }

            .pr-total-final strong {
                font-size: 20px;
            }
        }
    </style>

    {{-- HEADER --}}
    <div class="pr-topbar mb-4">
        <div class="pr-topbar-content d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <div class="pr-eyebrow">
                    Purchase Management / Return Details
                </div>

                <h3>
                    <i class="fas fa-file-invoice-dollar mr-2"></i>
                    Purchase Debit Note
                </h3>

                <div class="pr-document-number">
                    <i class="fas fa-hashtag mr-1"></i>
                    {{ $purchaseReturn->debit_note_number }}
                </div>
            </div>

            <a href="{{ route('purchase-returns.index') }}" class="btn pr-back-btn">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Returns
            </a>
        </div>
    </div>

    {{-- DOCUMENT INFORMATION --}}
    <div class="pr-section">
        <div class="pr-section-heading">
            <h5 class="pr-heading-title">
                <span class="pr-heading-icon">
                    <i class="fas fa-file-alt"></i>
                </span>
                Debit Note Information
            </h5>

            <span class="pr-status">
                <i class="fas fa-check-circle"></i>
                {{ ucfirst($purchaseReturn->status ?? 'Completed') }}
            </span>
        </div>

        <div class="pr-section-body">
            <div class="row">

                <div class="col-lg-4 col-md-6 mb-3">
                    <div class="pr-info-card supplier">
                        <div class="pr-info-icon">
                            <i class="fas fa-truck"></i>
                        </div>

                        <div class="pr-info-label">Supplier Details</div>

                        <div class="pr-info-value">
                            {{ $purchaseReturn->supplier->supplier_name
                                ?? $purchaseReturn->supplier->name
                                ?? '-' }}
                        </div>

                        <div class="pr-info-sub">
                            Supplier from original purchase
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-3">
                    <div class="pr-info-card invoice">
                        <div class="pr-info-icon">
                            <i class="fas fa-file-invoice"></i>
                        </div>

                        <div class="pr-info-label">Original Purchase Invoice</div>

                        <div class="pr-info-value">
                            {{ $purchaseReturn->purchaseInvoice->invoice_number ?? '-' }}
                        </div>

                        <div class="pr-info-sub">
                            Original supplier invoice reference
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-12 mb-3">
                    <div class="pr-info-card date">
                        <div class="pr-info-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>

                        <div class="pr-info-label">Return Date</div>

                        <div class="pr-info-value">
                            {{ $purchaseReturn->return_date?->format('d M Y') ?? '-' }}
                        </div>

                        <div class="pr-info-sub">
                            Debit note created on this date
                        </div>
                    </div>
                </div>

            </div>

            <div class="row mt-2">
                <div class="col-md-6 mb-3">
                    <div class="pr-meta-box">
                        <div class="pr-info-label">
                            <i class="fas fa-comment-alt mr-1"></i>
                            Return Reason
                        </div>

                        <div class="pr-meta-value">
                            {{ $purchaseReturn->reason ?: 'Not specified' }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="pr-meta-box">
                        <div class="pr-info-label">
                            <i class="fas fa-user mr-1"></i>
                            Created By
                        </div>

                        <div class="pr-meta-value">
                            {{ $purchaseReturn->creator->name ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- RETURNED PRODUCTS --}}
    <div class="pr-section">
        <div class="pr-section-heading">
            <h5 class="pr-heading-title">
                <span class="pr-heading-icon">
                    <i class="fas fa-box-open"></i>
                </span>
                Returned Product Details
            </h5>

            <span class="badge badge-light p-2" style="color:var(--pdn-violet);background:#f5f7ff;border:1px solid #ddd6fe;border-radius:30px;font-weight:800;">
                {{ $purchaseReturn->items->count() }} Item(s)
            </span>
        </div>

        <div class="pr-table-wrap table-responsive">
            <table class="table pr-table">
                <thead>
                    <tr>
                        <th style="width: 6%;">#</th>
                        <th style="width: 34%;">Product Description</th>
                        <th>Quantity</th>
                        <th>Unit</th>
                        <th class="text-right">Unit Price</th>
                        <th class="text-right">Amount</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($purchaseReturn->items as $index => $item)
                        <tr>
                            <td class="font-weight-bold" style="color:var(--pdn-ink);">
                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </td>

                            <td>
                                <div class="pr-product">
                                    <div class="pr-product-icon">
                                        <i class="fas fa-paint-roller"></i>
                                    </div>

                                    <div>
                                        <div class="pr-product-name">
                                            {{ $item->product_name }}
                                        </div>
                                        <div class="pr-product-sub">
                                            Returned product
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="pr-qty">
                                    {{ number_format((float) $item->quantity, 3) }}
                                </span>
                            </td>

                            <td>{{ $item->unit ?: '-' }}</td>

                            <td class="text-right">
                                ₹{{ number_format((float) $item->unit_price, 2) }}
                            </td>

                            <td class="text-right pr-amount">
                                ₹{{ number_format((float) $item->line_total, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4" style="color:var(--pdn-muted);">
                                <i class="fas fa-box-open fa-2x mb-2 d-block"></i>
                                No returned products found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- BOTTOM SUMMARY --}}
    <div class="row pr-bottom-grid">

        <div class="col-lg-7 mb-3">
            @if($purchaseReturn->notes)
                <div class="pr-note-box">
                    <div class="pr-note-title">
                        <i class="fas fa-sticky-note mr-2"></i>
                        Additional Notes
                    </div>

                    <p class="pr-note-text">{{ $purchaseReturn->notes }}</p>
                </div>
            @else
                <div class="pr-note-box">
                    <div class="pr-note-title">
                        <i class="fas fa-info-circle mr-2"></i>
                        Return Summary
                    </div>

                    <p class="pr-note-text">
                        This debit note records the returned products against the original purchase invoice. The return quantity has been deducted from inventory and the supplier ledger has been adjusted.
                    </p>
                </div>
            @endif
        </div>

        <div class="col-lg-5 mb-3">
            <div class="pr-total-card">
                <div class="pr-total-heading">
                    <i class="fas fa-calculator mr-2"></i>
                    Debit Note Amount
                </div>

                <div class="pr-total-row">
                    <span>Subtotal</span>
                    <strong>
                        ₹{{ number_format((float) $purchaseReturn->subtotal, 2) }}
                    </strong>
                </div>

                <div class="pr-total-row">
                    <span>Tax Amount</span>
                    <strong>
                        ₹{{ number_format((float) $purchaseReturn->tax_amount, 2) }}
                    </strong>
                </div>

                <div class="pr-total-row pr-total-final">
                    <span>Total Return</span>
                    <strong>
                        ₹{{ number_format((float) $purchaseReturn->total_amount, 2) }}
                    </strong>
                </div>
            </div>
        </div>

    </div>

    {{-- FOOTER --}}
    <div class="pr-footer">
        <i class="fas fa-shield-alt mr-1" style="color:var(--pdn-violet);"></i>
        ZapPaintPro Purchase Management System
        <span class="mx-2">|</span>
        Debit Note: {{ $purchaseReturn->debit_note_number }}
    </div>

</div>

@endsection