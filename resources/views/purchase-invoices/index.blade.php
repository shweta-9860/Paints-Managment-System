@extends('layouts.app')

@section('title', 'Purchase Invoices')
@section('page_title', 'Purchase Invoices')
@section('page_subtitle', 'Manage supplier purchase invoices and outstanding balances')

@section('content')

<style>
    /* =========================================
       ZAPPAINTPRO - PURCHASE INVOICES
       3D TACTILE STUDIO THEME
    ========================================= */

    .purchase-invoice-page {
        --pi-ink: #13112b;
        --pi-muted: #5c647d;
        --pi-cyan: #06b6d4;
        --pi-violet: #7c3aed;
        --pi-magenta: #ec4899;
        --pi-emerald: #10b981;
        --pi-cobalt: #2563eb;
        padding: 8px 5px 30px;
        font-family: 'DM Sans', 'Manrope', sans-serif;
        color: var(--pi-ink);
        animation: invoicePageEnter 0.4s ease;
    }

    @keyframes invoicePageEnter {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* 3D STUDIO HERO HEADER */

    .invoice-hero {
        position: relative;
        overflow: hidden;
        padding: 26px 30px;
        margin-bottom: 23px;
        border-radius: 24px;
        border: 1px solid rgba(255, 255, 255, 0.14);
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        color: #fff;
    }

    .invoice-hero::before {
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

    .invoice-hero::after {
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

    .invoice-hero-content,
    .invoice-hero-action {
        position: relative;
        z-index: 2;
    }

    .invoice-hero-content h2 {
        font-family: 'Manrope', sans-serif;
        margin: 0;
        color: #fff;
        font-size: 24px;
        font-weight: 800;
        letter-spacing: -0.35px;
    }

    .invoice-hero-content p {
        margin: 8px 0 0;
        color: #cbd5e1;
        font-size: 12.5px;
        font-weight: 500;
    }

    .invoice-hero-icon {
        display: inline-flex;
        width: 44px;
        height: 44px;
        margin-right: 11px;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.35);
        box-shadow:
            0 10px 20px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        font-size: 18px;
        vertical-align: middle;
        color: #fff;
    }

    .btn-create-invoice {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 19px;
        border-radius: 13px;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        color: var(--pi-ink);
        border: 1px solid rgba(255, 255, 255, 0.85);
        font-size: 12px;
        font-weight: 800;
        text-decoration: none !important;
        box-shadow: 0 8px 18px -6px rgba(0, 0, 0, 0.25);
        transition: all 0.22s ease;
        white-space: nowrap;
    }

    .btn-create-invoice:hover {
        background: #ffffff;
        color: var(--pi-violet);
        transform: translateY(-2px);
        box-shadow: 0 14px 24px -6px rgba(0, 0, 0, 0.32);
    }

    /* ALERT */

    .invoice-alert {
        border: 1px solid #a7f3d0;
        border-left: 4px solid var(--pi-emerald);
        border-radius: 14px;
        padding: 13px 17px;
        background: #d1fae5;
        color: #047857;
        font-size: 12px;
        font-weight: 700;
        box-shadow: 0 8px 18px -10px rgba(16, 185, 129, 0.25);
        margin-bottom: 20px;
    }

    /* 3D TACTILE CLAY SUMMARY CARD */

    .invoice-summary-card {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        gap: 17px;
        width: 295px;
        min-height: 118px;
        padding: 20px 22px;
        margin-bottom: 22px;
        background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 22px;
        box-shadow:
            0 16px 32px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
            inset 0 -3px 6px rgba(148, 163, 184, 0.14);
        transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
        isolation: isolate;
    }

    .invoice-summary-card:hover {
        transform: translateY(-5px) scale(1.01);
        box-shadow:
            0 24px 40px -12px rgba(30, 27, 75, 0.20),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
            inset 0 -3px 6px rgba(148, 163, 184, 0.16);
    }

    .invoice-summary-card::after {
        content: "";
        position: absolute;
        z-index: -1;
        width: 105px;
        height: 105px;
        right: -30px;
        top: -30px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.38);
        pointer-events: none;
    }

    .invoice-summary-icon {
        position: relative;
        z-index: 1;
        width: 54px;
        height: 54px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        color: #ffffff;
        background: linear-gradient(145deg, #7c3aed, #ec4899);
        border: 1px solid rgba(255, 255, 255, 0.45);
        box-shadow:
            0 10px 20px -6px rgba(124, 58, 237, 0.52),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        font-size: 21px;
    }

    .invoice-summary-info {
        position: relative;
        z-index: 1;
    }

    .invoice-summary-info small {
        display: block;
        color: var(--pi-muted);
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.65px;
    }

    .invoice-summary-info h3 {
        font-family: 'Manrope', sans-serif;
        margin: 5px 0 0;
        color: var(--pi-ink);
        font-size: 27px;
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -0.4px;
    }

    /* MAIN TABLE CARD */

    .invoice-card {
        overflow: hidden;
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    }

    .invoice-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 19px 24px;
        border-bottom: 1px solid #e0e7ff;
        background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
    }

    .invoice-card-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .invoice-card-heading-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        box-shadow:
            0 8px 16px -6px rgba(124, 58, 237, 0.45),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        color: #ffffff;
        font-size: 16px;
    }

    .invoice-card-heading h5 {
        font-family: 'Manrope', sans-serif;
        margin: 0;
        color: var(--pi-ink);
        font-size: 15px;
        font-weight: 800;
    }

    .invoice-card-heading small {
        display: block;
        margin-top: 3px;
        color: var(--pi-muted);
        font-size: 11px;
    }

    .invoice-count-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 30px;
        color: var(--pi-violet);
        background: #f5f7ff;
        border: 1px solid #ddd6fe;
        font-size: 10.5px;
        font-weight: 800;
    }

    .invoice-table-wrap {
        padding: 16px 20px 10px;
        background: linear-gradient(145deg, #ffffff 0%, #f8faff 100%);
    }

    .invoice-list {
        width: 100%;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .invoice-list thead th {
        padding: 14px 13px;
        background: #f5f7ff;
        color: var(--pi-muted);
        border: 0;
        border-bottom: 1px solid #dde4ff;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.65px;
        white-space: nowrap;
    }

    .invoice-list thead th:first-child {
        border-radius: 12px 0 0 0;
    }

    .invoice-list thead th:last-child {
        border-radius: 0 12px 0 0;
    }

    .invoice-list tbody td {
        padding: 14px 13px;
        vertical-align: middle;
        color: var(--pi-muted);
        border-top: 1px solid #eef2ff;
        font-size: 11.5px;
        font-weight: 500;
        background: #ffffff;
    }

    .invoice-list tbody tr {
        transition: background 0.18s ease;
    }

    .invoice-list tbody tr:hover td {
        background: #f8faff;
    }

    .invoice-number {
        color: var(--pi-violet);
        font-size: 11.5px;
        font-weight: 800;
    }

    .invoice-supplier {
        color: var(--pi-ink);
        font-weight: 700;
    }

    .invoice-date {
        color: var(--pi-muted);
        white-space: nowrap;
    }

    .invoice-amount {
        color: var(--pi-ink) !important;
        font-size: 12.5px !important;
        font-weight: 800 !important;
        white-space: nowrap;
    }

    /* STATUS */

    .invoice-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 12px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.3px;
        white-space: nowrap;
        border: 1px solid transparent;
    }

    .invoice-status.paid {
        background: #d1fae5;
        color: #047857;
        border-color: #a7f3d0;
    }

    .invoice-status.partial {
        background: #ede9fe;
        color: #6d28d9;
        border-color: #ddd6fe;
    }

    .invoice-status.unpaid {
        background: #fce7f3;
        color: #be185d;
        border-color: #fbcfe8;
    }

    .invoice-status.pending {
        background: #fef3c7;
        color: #b45309;
        border-color: #fde68a;
    }

    /* VIEW BUTTON */

    .btn-view-invoice {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 13px;
        border-radius: 10px;
        color: var(--pi-ink);
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid #dde4ff;
        font-size: 10.5px;
        font-weight: 800;
        text-decoration: none !important;
        box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.10);
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .btn-view-invoice:hover {
        color: #fff;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border-color: transparent;
        box-shadow: 0 8px 16px -5px rgba(124, 58, 237, 0.45);
        transform: translateY(-2px);
    }

    /* EMPTY STATE */

    .invoice-empty-state {
        padding: 48px 20px !important;
        text-align: center;
        color: var(--pi-muted) !important;
    }

    .invoice-empty-icon {
        width: 68px;
        height: 68px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 14px;
        border-radius: 22px;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        box-shadow:
            0 12px 24px -8px rgba(124, 58, 237, 0.45),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
        color: #ffffff;
        font-size: 25px;
    }

    .invoice-empty-state strong {
        display: block;
        color: var(--pi-ink);
        font-size: 13.5px;
        font-weight: 800;
    }

    .invoice-empty-state a {
        display: inline-block;
        margin-top: 9px;
        color: var(--pi-violet);
        font-size: 11.5px;
        font-weight: 800;
        text-decoration: none;
    }

    .invoice-empty-state a:hover {
        color: var(--pi-ink);
        text-decoration: underline;
    }

    /* PAGINATION */

    .invoice-pagination {
        padding: 16px 22px;
        border-top: 1px solid #e0e7ff;
        background: #f8faff;
    }

    .invoice-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .invoice-pagination .pagination {
        margin: 0;
        gap: 4px;
    }

    .invoice-pagination .page-link {
        border: 1px solid #dde4ff;
        border-radius: 10px !important;
        color: var(--pi-ink);
        background: #fff;
        font-size: 11px;
        font-weight: 700;
        padding: 7px 11px;
        box-shadow: 0 3px 8px -4px rgba(30, 27, 75, 0.08);
        transition: all 0.2s ease;
    }

    .invoice-pagination .page-link:hover {
        color: var(--pi-violet);
        background: #eef2ff;
        border-color: #c7d2fe;
    }

    .invoice-pagination .page-item.active .page-link {
        color: #fff;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border-color: transparent;
        box-shadow: 0 6px 14px -4px rgba(124, 58, 237, 0.45);
    }

    .invoice-pagination .page-item.disabled .page-link {
        color: #94a3b8;
        background: #f8faff;
        border-color: #eef2ff;
    }

    /* RESPONSIVE */

    @media(max-width: 767px) {

        .purchase-invoice-page {
            padding: 5px 0 20px;
        }

        .invoice-hero {
            padding: 21px 18px;
            align-items: flex-start;
            flex-direction: column;
            border-radius: 20px;
        }

        .invoice-hero-content h2 {
            font-size: 20px;
        }

        .invoice-hero-content p {
            line-height: 1.5;
        }

        .btn-create-invoice {
            width: 100%;
        }

        .invoice-summary-card {
            width: 100%;
            min-height: 98px;
            padding: 16px;
            border-radius: 18px;
        }

        .invoice-card {
            border-radius: 20px;
        }

        .invoice-card-header {
            padding: 15px 16px;
        }

        .invoice-table-wrap {
            padding: 12px 12px 6px;
        }

        .invoice-list th,
        .invoice-list td {
            padding: 11px 9px;
        }

        .invoice-pagination {
            padding: 13px 12px;
        }

        .invoice-pagination nav {
            justify-content: center;
        }
    }
</style>

<div class="purchase-invoice-page">

    <!-- HERO HEADER -->
    <div class="invoice-hero">

        <div class="invoice-hero-content">

            <h2>
                <span class="invoice-hero-icon">
                    <i class="fas fa-file-invoice"></i>
                </span>
                Purchase Invoices
            </h2>

            <p>
                Manage supplier purchase invoices and outstanding balances.
            </p>

        </div>

        <div class="invoice-hero-action">
            <a href="{{ route('purchase-invoices.create') }}" class="btn-create-invoice">
                <i class="fas fa-plus-circle"></i>
                New Purchase Invoice
            </a>
        </div>

    </div>

    <!-- SUMMARY CARD -->
    <div class="invoice-summary-card">

        <div class="invoice-summary-icon">
            <i class="fas fa-file-invoice"></i>
        </div>

        <div class="invoice-summary-info">
            <small>Total Purchase Invoices</small>
            <h3>{{ $invoices->total() }}</h3>
        </div>

    </div>

    <!-- INVOICE TABLE CARD -->
    <div class="invoice-card">

        <div class="invoice-card-header">

            <div class="invoice-card-heading">

                <div class="invoice-card-heading-icon">
                    <i class="fas fa-list-alt"></i>
                </div>

                <div>
                    <h5>Purchase Invoice Records</h5>
                    <small>Supplier invoice details and payment status</small>
                </div>

            </div>

            <span class="invoice-count-badge">
                {{ $invoices->total() }} Records
            </span>

        </div>

        <div class="invoice-table-wrap">

            <div class="table-responsive">

                <table class="table invoice-list">

                    <thead>
                        <tr>
                            <th>Invoice No.</th>
                            <th>Supplier</th>
                            <th>Invoice Date</th>
                            <th>Due Date</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($invoices as $invoice)

                        <tr>

                            <td>
                                <strong class="invoice-number">
                                    {{ $invoice->invoice_number }}
                                </strong>
                            </td>

                            <td>
                                <span class="invoice-supplier">
                                    {{ $invoice->supplier->supplier_name ?? 'N/A' }}
                                </span>
                            </td>

                            <td>
                                <span class="invoice-date">
                                    {{ $invoice->invoice_date?->format('d-m-Y') }}
                                </span>
                            </td>

                            <td>
                                <span class="invoice-date">
                                    {{ $invoice->due_date?->format('d-m-Y') ?? '-' }}
                                </span>
                            </td>

                            <td class="invoice-amount">
                                ₹ {{ number_format($invoice->total_amount, 2) }}
                            </td>

                            <td>
                                <span class="invoice-status {{ strtolower($invoice->status) }}">
                                    {{ ucfirst($invoice->status) }}
                                </span>
                            </td>

                            <td class="text-center">
                                <a href="{{ route('purchase-invoices.show', $invoice->id) }}"
                                   class="btn-view-invoice">
                                    <i class="fas fa-eye"></i>
                                    View
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="invoice-empty-state">

                                <div class="invoice-empty-icon">
                                    <i class="fas fa-file-invoice"></i>
                                </div>

                                <strong>No Purchase Invoices Found</strong>

                                <a href="{{ route('purchase-invoices.create') }}">
                                    <i class="fas fa-plus mr-1"></i>
                                    Create your first invoice
                                </a>

                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        <!-- PAGINATION -->
        @if($invoices->hasPages())
            <div class="invoice-pagination">
                {{ $invoices->links() }}
            </div>
        @endif

    </div>

</div>

@endsection