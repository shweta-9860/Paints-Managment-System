@extends('layouts.app')

@section('title', 'Supplier Payments')
@section('page_title', 'Supplier Payments')
@section('page_subtitle', 'Manage supplier payment transactions and payment history')

@section('content')

<style>
    .payment-history {
        --pm-ink: #13112b;
        --pm-muted: #5c647d;
        --pm-cyan: #06b6d4;
        --pm-violet: #7c3aed;
        --pm-magenta: #ec4899;
        --pm-emerald: #10b981;
        --pm-cobalt: #2563eb;
        --pm-border: #dde4ff;

        min-height: 100vh;
        padding: 20px 10px 30px;
        font-family: 'DM Sans', 'Manrope', sans-serif;
        color: var(--pm-ink);
    }

    .payment-history * {
        box-sizing: border-box;
    }

    /* 3D TACTILE STUDIO HERO */
    .payment-history .payment-header {
        position: relative;
        overflow: hidden;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 24px;
        padding: 27px 30px;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 24px;
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    }

    .payment-history .payment-header:before {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
        right: 115px;
        top: -120px;
        pointer-events: none;
    }

    .payment-history .payment-header:after {
        content: "";
        position: absolute;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(236, 72, 153, 0.25), transparent 70%);
        right: -35px;
        bottom: -100px;
        pointer-events: none;
    }

    .payment-history .payment-header-content {
        position: relative;
        z-index: 2;
    }

    .payment-history .payment-eyebrow {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
        color: #e0f7fa;
        margin-bottom: 8px;
    }

    .payment-history .payment-title {
        font-family: 'Manrope', sans-serif;
        color: #fff;
        font-size: 24px;
        font-weight: 800;
        letter-spacing: -0.35px;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
    }

    .payment-history .payment-subtitle {
        color: #cbd5e1;
        font-size: 12.5px;
        margin: 0;
        padding-left: 58px;
    }

    .payment-history .payment-title-icon {
        display: inline-flex;
        flex-shrink: 0;
        width: 44px;
        height: 44px;
        align-items: center;
        justify-content: center;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, 0.35);
        border-radius: 14px;
        box-shadow:
            0 10px 20px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        margin-right: 14px;
        font-size: 17px;
    }

    /* HEADER BUTTONS */
    .payment-history .payment-actions {
        position: relative;
        z-index: 2;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .payment-history .payment-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 17px;
        min-height: 42px;
        border-radius: 13px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none !important;
        transition: all 0.22s ease;
        white-space: nowrap;
    }

    .payment-history .btn-outstanding,
    .payment-history .btn-suppliers {
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid var(--pm-border);
        color: var(--pm-ink) !important;
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    }

    .payment-history .btn-outstanding:hover,
    .payment-history .btn-suppliers:hover {
        background: #eef2ff;
        border-color: #c7d2fe;
        color: var(--pm-violet) !important;
        transform: translateY(-1px);
    }

    .payment-history .btn-new-payment {
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        color: #fff !important;
        border: 1px solid rgba(255, 255, 255, 0.28);
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    }

    .payment-history .btn-new-payment:hover {
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    /* 3D TACTILE CLAY STAT CARD */
    .payment-history .payment-stat {
        position: relative;
        overflow: hidden;
        background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 22px;
        padding: 23px;
        min-height: 150px;
        box-shadow:
            0 16px 32px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
            inset 0 -3px 6px rgba(148, 163, 184, 0.14);
        transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
        isolation: isolate;
    }

    .payment-history .payment-stat:after {
        content: "";
        position: absolute;
        z-index: -1;
        width: 110px;
        height: 110px;
        border-radius: 50%;
        right: -30px;
        bottom: -34px;
        background: rgba(255, 255, 255, 0.36);
        pointer-events: none;
    }

    .payment-history .payment-stat:hover {
        transform: translateY(-6px) scale(1.01);
        box-shadow:
            0 24px 40px -12px rgba(30, 27, 75, 0.20),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
            inset 0 -3px 6px rgba(148, 163, 184, 0.16);
    }

    .payment-history .payment-stat-content {
        position: relative;
        z-index: 2;
    }

    .payment-history .stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .payment-history .stat-icon {
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: linear-gradient(145deg, #7c3aed, #ec4899);
        border: 1px solid rgba(255, 255, 255, 0.45);
        color: #ffffff;
        font-size: 16px;
        box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .payment-history .payment-stat small {
        color: var(--pm-muted);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.65px;
    }

    .payment-history .payment-stat h3 {
        font-family: 'Manrope', sans-serif;
        color: var(--pm-ink);
        font-size: 27px;
        font-weight: 800;
        margin: 14px 0 5px;
        letter-spacing: -0.4px;
    }

    .payment-history .payment-stat-note {
        color: var(--pm-muted);
        font-size: 11px;
        font-weight: 600;
    }

    /* TABLE CARD */
    .payment-history .payment-table-card {
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        padding: 24px;
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        margin-bottom: 22px;
        transition: box-shadow 0.24s ease;
    }

    .payment-history .payment-table-card:hover {
        box-shadow:
            0 20px 38px -12px rgba(30, 27, 75, 0.18),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
    }

    .payment-history .table-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }

    .payment-history .table-heading h5 {
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        color: var(--pm-ink);
        margin: 0;
        font-size: 16px;
    }

    .payment-history .table-heading h5 i {
        color: var(--pm-violet);
    }

    .payment-history .payment-count {
        background: #f5f7ff;
        color: var(--pm-violet);
        padding: 7px 13px;
        border-radius: 10px;
        font-size: 10.5px;
        font-weight: 800;
        border: 1px solid #ddd6fe;
    }

    .payment-history .payment-table-wrapper {
        border: 1px solid var(--pm-border);
        border-radius: 14px;
        overflow: hidden;
    }

    .payment-history .payment-table {
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .payment-history .payment-table thead th {
        background: #f5f7ff;
        color: var(--pm-muted);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.65px;
        border: none;
        border-bottom: 1px solid var(--pm-border);
        padding: 14px 13px;
        white-space: nowrap;
    }

    .payment-history .payment-table tbody tr {
        background: #fff;
        transition: background 0.18s ease;
    }

    .payment-history .payment-table tbody tr:hover {
        background: #f8faff;
    }

    .payment-history .payment-table tbody td {
        padding: 14px 13px;
        vertical-align: middle;
        border-bottom: 1px solid #eef2ff;
        color: var(--pm-muted);
        font-size: 12px;
    }

    .payment-history .payment-table tbody tr:last-child td {
        border-bottom: none;
    }

    .payment-history .payment-number {
        display: inline-block;
        padding: 5px 10px;
        background: #f5f7ff;
        color: var(--pm-violet);
        border: 1px solid #ddd6fe;
        border-radius: 9px;
        font-weight: 800;
        font-size: 10px;
        white-space: nowrap;
    }

    .payment-history .supplier-name {
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        color: var(--pm-ink);
        font-size: 13px;
    }

    .payment-history .supplier-code {
        font-size: 11px;
        color: var(--pm-muted);
        margin-top: 4px;
    }

    .payment-history .payment-mode {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f8faff;
        padding: 6px 11px;
        border-radius: 30px;
        font-weight: 800;
        font-size: 10px;
        color: var(--pm-ink);
        white-space: nowrap;
        border: 1px solid var(--pm-border);
    }

    .payment-history .payment-amount {
        font-family: 'Manrope', sans-serif;
        color: #059669;
        font-size: 13.5px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* ACTION BUTTONS */
    .payment-history .btn-invoices {
        background: #eef2ff;
        color: var(--pm-cobalt) !important;
        border: 1px solid #c7d2fe;
        padding: 7px 11px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.12);
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .payment-history .btn-invoices:hover {
        background: var(--pm-cobalt);
        color: #fff !important;
        transform: translateY(-2px);
    }

    .payment-history .btn-allocate {
        background: #d1fae5;
        color: #059669 !important;
        border-color: #a7f3d0;
    }

    .payment-history .btn-allocate:hover {
        background: #059669;
        color: #fff !important;
    }

    /* EMPTY STATE */
    .payment-history .payment-empty {
        padding: 50px 20px;
        text-align: center;
    }

    .payment-history .payment-empty-icon {
        width: 74px;
        height: 74px;
        margin: 0 auto 17px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 22px;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        box-shadow:
            0 12px 24px -8px rgba(124, 58, 237, 0.45),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
        font-size: 27px;
        color: #ffffff;
    }

    .payment-history .payment-empty h5 {
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        color: var(--pm-ink);
        font-size: 16px;
    }

    .payment-history .payment-empty p {
        color: var(--pm-muted);
        font-size: 12px;
        margin-bottom: 18px;
    }

    .payment-history .payment-empty .payment-action {
        display: inline-flex;
    }

    /* PAGINATION */
    .payment-history .payment-pagination {
        margin-top: 20px;
    }

    .payment-history .payment-pagination .pagination {
        margin-bottom: 0;
        gap: 4px;
    }

    .payment-history .page-link {
        color: var(--pm-ink);
        border-color: var(--pm-border);
        border-radius: 10px !important;
        margin: 0;
        font-size: 11.5px;
        font-weight: 700;
    }

    .payment-history .page-link:hover {
        background: #eef2ff;
        color: var(--pm-violet);
    }

    .payment-history .page-item.active .page-link {
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border-color: transparent;
        color: #fff;
    }

    /* ALERTS */
    .payment-history .alert {
        border-radius: 14px;
        box-shadow: 0 8px 20px -12px rgba(30, 27, 75, 0.14);
        font-size: 12.5px;
        font-weight: 600;
    }

    .payment-history .alert-success {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
        border-left: 4px solid #10b981;
    }

    .payment-history .alert-danger {
        background: #fce7f3;
        color: #be185d;
        border: 1px solid #fbcfe8;
        border-left: 4px solid #ec4899;
    }

    .payment-history .close {
        color: inherit;
    }

    .payment-history .text-purple {
        color: var(--pm-violet) !important;
    }

    @media(max-width: 768px) {
        .payment-history {
            padding: 14px 5px;
        }

        .payment-history .payment-header {
            padding: 20px;
            border-radius: 20px;
        }

        .payment-history .payment-title {
            font-size: 20px;
        }

        .payment-history .payment-subtitle {
            padding-left: 0;
            margin-top: 8px;
        }

        .payment-history .payment-actions {
            width: 100%;
        }

        .payment-history .payment-action {
            flex: 1 1 100%;
        }

        .payment-history .payment-stat {
            padding: 20px;
            min-height: 138px;
        }

        .payment-history .payment-stat h3 {
            font-size: 23px;
        }

        .payment-history .payment-table-card {
            padding: 16px 15px;
            border-radius: 20px;
        }

        .payment-history .table-heading {
            margin-bottom: 16px;
        }
    }
</style>

<div class="payment-history">

    {{-- HEADER --}}
    <div class="payment-header">

        <div class="payment-header-content">
            <div class="payment-eyebrow">
                PURCHASES & PROCUREMENT / SUPPLIER PAYMENTS
            </div>

            <h3 class="payment-title">
                <span class="payment-title-icon">
                    <i class="fas fa-money-check-alt"></i>
                </span>
                Supplier Payments
            </h3>

            <p class="payment-subtitle">
                Manage supplier payment transactions and payment history.
            </p>
        </div>

        <div class="payment-actions">

            <a href="{{ route('suppliers.outstanding') }}"
               class="payment-action btn-outstanding">
                <i class="fas fa-file-invoice-dollar"></i>
                Supplier Outstanding
            </a>

            <a href="{{ route('suppliers.index') }}"
               class="payment-action btn-suppliers">
                <i class="fas fa-truck"></i>
                Suppliers
            </a>

            <a href="{{ route('supplier-payments.create') }}"
               class="payment-action btn-new-payment">
                <i class="fas fa-plus"></i>
                New Payment
            </a>

        </div>

    </div>

    {{-- SUCCESS MESSAGE --}}
   
    {{-- ERROR MESSAGE --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- TOTAL PAYMENT --}}
    <div class="row mb-4">

        <div class="col-lg-4 col-md-6 mb-3">

            <div class="payment-stat">

                <div class="payment-stat-content">

                    <div class="stat-top">
                        <small>Total Payments Recorded</small>

                        <div class="stat-icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>

                    <h3>
                        ₹{{ number_format($totalPayments, 2) }}
                    </h3>

                    <div class="payment-stat-note">
                        Total supplier payments
                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- PAYMENT HISTORY --}}
    <div class="payment-table-card">

        <div class="table-heading">

            <h5>
                <i class="fas fa-history mr-2"></i>
                Payment History
            </h5>

            <span class="payment-count">
                <i class="fas fa-receipt mr-1"></i>
                {{ $payments->total() }} Transactions
            </span>

        </div>

        <div class="payment-table-wrapper">
            <div class="table-responsive">

                <table class="table payment-table">

                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Payment Number</th>
                            <th>Supplier</th>
                            <th>Payment Mode</th>
                            <th>Reference</th>
                            <th class="text-right">Amount</th>
                            <th class="text-center">Invoices</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($payments as $payment)

                            <tr>

                                <td>
                                    <div class="font-weight-bold" style="color:var(--pm-ink);">
                                        {{ $payment->payment_date->format('d M Y') }}
                                    </div>
                                </td>

                                <td>
                                    <span class="payment-number">
                                        {{ $payment->payment_number }}
                                    </span>
                                </td>

                                <td>
                                    <div class="supplier-name">
                                        {{ $payment->supplier->supplier_name }}
                                    </div>

                                    <div class="supplier-code">
                                        {{ $payment->supplier->supplier_code }}
                                    </div>
                                </td>

                                <td>
                                    <span class="payment-mode">

                                        @if($payment->payment_mode == 'cash')
                                            <i class="fas fa-money-bill-wave text-success"></i>
                                        @elseif($payment->payment_mode == 'bank')
                                            <i class="fas fa-university text-primary"></i>
                                        @elseif($payment->payment_mode == 'upi')
                                            <i class="fas fa-mobile-alt text-purple"></i>
                                        @else
                                            <i class="fas fa-money-check text-warning"></i>
                                        @endif

                                        {{ strtoupper($payment->payment_mode) }}

                                    </span>
                                </td>

                                <td>
                                    {{ $payment->reference_no ?? '—' }}
                                </td>

                                <td class="text-right">
                                    <span class="payment-amount">
                                        ₹{{ number_format($payment->amount, 2) }}
                                    </span>
                                </td>

                                {{-- INVOICES + ALLOCATION --}}
                                <td class="text-center">

                                    <div class="d-flex justify-content-center flex-wrap"
                                         style="gap:8px;">

                                        <a href="{{ route('purchase-invoices.index', ['supplier_id' => $payment->supplier_id]) }}"
                                           class="btn-invoices">
                                            <i class="fas fa-file-invoice"></i>
                                            Invoices
                                        </a>

                                        <a href="{{ route('supplier-payments.allocate', $payment->id) }}"
                                           class="btn-invoices btn-allocate">
                                            <i class="fas fa-link"></i>
                                            Allocate
                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7">

                                    <div class="payment-empty">

                                        <div class="payment-empty-icon">
                                            <i class="fas fa-receipt"></i>
                                        </div>

                                        <h5>No Supplier Payments Found</h5>

                                        <p>
                                            Create your first supplier payment to see transaction history here.
                                        </p>

                                        <a href="{{ route('supplier-payments.create') }}"
                                           class="payment-action btn-new-payment">
                                            <i class="fas fa-plus"></i>
                                            Create Payment
                                        </a>

                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

        {{-- PAGINATION --}}
        <div class="payment-pagination">
            {{ $payments->links() }}
        </div>

    </div>

</div>

@endsection