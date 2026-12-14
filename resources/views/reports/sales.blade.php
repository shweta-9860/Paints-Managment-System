
@extends('reports.layout')

@section('title', 'Sales Report')

{{-- =====================================================
     EXPORT BUTTONS
===================================================== --}}
@section('export_buttons')

<div class="sales-report-page">

    <a href="{{ route('reports.sales.pdf', request()->only(['from_date','to_date'])) }}"
       class="sr-export-btn sr-export-pdf">
        <i class="fas fa-file-pdf mr-2"></i>
        Export PDF
    </a>

    <a href="{{ route('reports.sales.excel', request()->only(['from_date','to_date'])) }}"
       class="sr-export-btn sr-export-excel">
        <i class="fas fa-file-excel mr-2"></i>
        Export Excel
    </a>

</div>

@endsection

{{-- =====================================================
     SUMMARY CSS + SUMMARY CARDS
===================================================== --}}
@section('summary')

<style>
.sales-report-page {
    --sr-dark: #082F52;
    --sr-primary: #075B83;
    --sr-light: #0B7894;
    --sr-blue: #1677F2;
    --sr-border: #DCE8F1;
    --sr-text: #173B56;
    --sr-muted: #71879A;
}

/* EXPORT BUTTONS */
.sales-report-page .sr-export-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 11px 17px;
    border: 1px solid #DCE8F1;
    border-radius: 11px;
    background: #fff;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none;
    box-shadow: 0 5px 13px rgba(8,47,82,.07),
                inset 0 1px 0 rgba(255,255,255,.9);
    transition: all .25s ease;
}

.sales-report-page .sr-export-btn:hover {
    transform: translateY(-3px);
    background: #EEF6FC;
    box-shadow: 0 9px 18px rgba(8,47,82,.12);
}

.sales-report-page .sr-export-pdf {
    color: #D45D59 !important;
}

.sales-report-page .sr-export-excel {
    color: #26835E !important;
}

/* SUMMARY CARDS */
.sales-report-page .summary-card {
    position: relative;
    isolation: isolate;
    display: flex;
    align-items: center;
    min-height: 145px;
    height: 100%;
    padding: 20px;
    overflow: hidden;
    border: 1px solid rgba(255,255,255,.9);
    border-radius: 18px;
    box-shadow: 0 8px 20px rgba(8,47,82,.07),
                0 2px 5px rgba(15,23,42,.025),
                inset 0 1px 0 rgba(255,255,255,.85);
    transition: transform .28s ease, box-shadow .28s ease;
}

.sales-report-page .summary-card::before,
.sales-report-page .summary-card::after {
    content: "";
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
    z-index: -1;
}

.sales-report-page .summary-card::before {
    width: 125px;
    height: 125px;
    right: -42px;
    top: -60px;
    background: rgba(255,255,255,.35);
}

.sales-report-page .summary-card::after {
    width: 85px;
    height: 85px;
    right: -25px;
    bottom: -48px;
    border: 12px solid rgba(255,255,255,.32);
}

.sales-report-page .summary-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 28px rgba(8,47,82,.13),
                0 4px 8px rgba(15,23,42,.035);
}

/* SUMMARY CONTENT */
.sales-report-page .summary-content {
    position: relative;
    z-index: 2;
    display: grid;
    grid-template-columns: minmax(0, 1fr) 49px;
    align-items: center;
    gap: 14px;
    width: 100%;
    min-width: 0;
}

.sales-report-page .summary-info {
    min-width: 0;
    overflow: hidden;
}

.sales-report-page .summary-label {
    color: #607C91;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .75px;
    text-transform: uppercase;
    line-height: 1.5;
}

.sales-report-page .summary-value {
    margin-top: 10px;
    color: var(--sr-dark);
    font-size: 25px;
    font-weight: 800;
    line-height: 1.3;
    overflow-wrap: anywhere;
}

.sales-report-page .summary-description {
    margin-top: 6px;
    color: #8298A8;
    font-size: 10px;
    line-height: 1.5;
}

.sales-report-page .summary-icon {
    position: relative;
    z-index: 2;
    width: 49px;
    height: 49px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border: 1px solid rgba(255,255,255,.8);
    border-radius: 15px;
    font-size: 19px;
    box-shadow: 0 5px 13px rgba(8,47,82,.08),
                inset 0 1px 0 rgba(255,255,255,.8);
}

/* BLUE */
.sales-report-page .sr-total {
    background: linear-gradient(135deg,#EAF3FF 0%,#DCEBFC 100%);
}

.sales-report-page .sr-total .summary-value {
    color: #075B83;
}

.sales-report-page .sr-total .summary-icon {
    color: #1677F2;
    background: linear-gradient(145deg,#fff,#DCEBFC);
}

/* GREEN */
.sales-report-page .sr-received {
    background: linear-gradient(135deg,#EAF8F1 0%,#DDF3E8 100%);
}

.sales-report-page .sr-received .summary-value {
    color: #26835E;
}

.sales-report-page .sr-received .summary-icon {
    color: #35A477;
    background: linear-gradient(145deg,#fff,#DDF3E8);
}

/* ORANGE */
.sales-report-page .sr-pending {
    background: linear-gradient(135deg,#FFF4E7 0%,#FFE9CE 100%);
}

.sales-report-page .sr-pending .summary-value {
    color: #B96A16;
}

.sales-report-page .sr-pending .summary-icon {
    color: #D88A32;
    background: linear-gradient(145deg,#fff,#FFE9CE);
}

/* TEAL */
.sales-report-page .sr-bills {
    background: linear-gradient(135deg,#E2F6F7 0%,#D0EEF0 100%);
}

.sales-report-page .sr-bills .summary-value {
    color: #16869A;
}

.sales-report-page .sr-bills .summary-icon {
    color: #16869A;
    background: linear-gradient(145deg,#fff,#D0EEF0);
}

/* PURPLE */
.sales-report-page .sr-gst {
    background: linear-gradient(135deg,#F1EAFF 0%,#E2D8FC 100%);
}

.sales-report-page .sr-gst .summary-value {
    color: #7950BB;
}

.sales-report-page .sr-gst .summary-icon {
    color: #7950BB;
    background: linear-gradient(145deg,#fff,#E2D8FC);
}

/* TABLE PANEL */
.sales-report-page .sr-table-panel {
    overflow: hidden;
    border: 1px solid #DCE8F1;
    border-radius: 19px;
    background: #fff;
    box-shadow: 0 9px 25px rgba(8,47,82,.065),
                0 2px 5px rgba(15,23,42,.02);
}

.sales-report-page .sr-table-heading {
    padding: 22px 24px;
    border-bottom: 1px solid #E7EFF5;
    background: linear-gradient(120deg,#fff 0%,#F4F9FD 100%);
}

.sales-report-page .sr-table-heading-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
}

.sales-report-page .sr-table-title {
    margin: 0;
    color: #082F52;
    font-size: 17px;
    font-weight: 800;
}

.sales-report-page .sr-table-title i {
    margin-right: 8px;
    color: #075B83;
}

.sales-report-page .sr-table-subtitle {
    margin-top: 5px;
    color: #8499A9;
    font-size: 11px;
}

.sales-report-page .sr-table-label {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 7px 12px;
    border: 1px solid #DCE8F1;
    border-radius: 30px;
    color: #075B83;
    background: #EEF6FC;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
}

/* TABLE */
.sales-report-page .sr-table {
    width: 100%;
    min-width: 1100px;
    margin-bottom: 0;
    border-collapse: separate;
    border-spacing: 0;
}

.sales-report-page .sr-table thead th {
    padding: 15px 14px;
    border-top: 0;
    border-bottom: 1px solid #D5E5F0;
    color: #075B83;
    background: #EAF3FA;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .65px;
    text-transform: uppercase;
    white-space: nowrap;
    vertical-align: middle;
}

.sales-report-page .sr-table tbody td {
    padding: 14px;
    border-top: 1px solid #EDF2F6;
    color: #536C7E;
    font-size: 12px;
    vertical-align: middle;
    white-space: nowrap;
}

.sales-report-page .sr-table tbody tr {
    transition: background .2s ease;
}

.sales-report-page .sr-table tbody tr:hover {
    background: #F5FAFE;
}

.sales-report-page .sr-invoice {
    color: #075B83;
    font-size: 12px;
    font-weight: 800;
}

.sales-report-page .sr-amount {
    color: #082F52;
    font-weight: 800;
}

.sales-report-page .sr-received-text {
    color: #26835E !important;
    font-weight: 800;
}

.sales-report-page .sr-pending-text {
    color: #C46762 !important;
    font-weight: 800;
}

/* STATUS */
.sales-report-page .sr-status {
    display: inline-flex;
    align-items: center;
    padding: 7px 11px;
    border-radius: 30px;
    color: #25815E;
    background: #E4F5EB;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.sales-report-page .sr-status i {
    margin-right: 5px;
}

/* EMPTY STATE */
.sales-report-page .sr-empty {
    padding: 48px 20px;
    text-align: center;
    white-space: normal;
}

.sales-report-page .sr-empty-icon {
    width: 75px;
    height: 75px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 17px;
    border-radius: 22px;
    color: #075B83;
    background: linear-gradient(135deg,#DCEBFC,#EEF6FC);
    font-size: 27px;
    box-shadow: 0 8px 18px rgba(8,47,82,.10);
}

.sales-report-page .sr-empty h5 {
    color: #082F52;
}

/* PAGINATION */
.sales-report-page .sr-pagination {
    padding: 17px 22px;
    border-top: 1px solid #E7EFF5;
    background: #fff;
}

.sales-report-page .sr-pagination .pagination {
    margin-bottom: 0;
}

.sales-report-page .sr-pagination .page-link {
    margin: 0 2px;
    border: 1px solid #DCE8F1;
    border-radius: 8px !important;
    color: #075B83;
    background: #fff;
    font-size: 11px;
}

.sales-report-page .sr-pagination .page-item.active .page-link {
    border-color: #1677F2;
    color: #fff;
    background: #1677F2;
}

.sales-report-page .sr-pagination .page-link:hover {
    color: #082F52;
    background: #EEF6FC;
    border-color: #9CC5E0;
}

.sales-report-page .sr-pagination .page-link:focus {
    box-shadow: 0 0 0 3px rgba(22,119,242,.12);
}

/* RESPONSIVE */
@media(max-width:991.98px) {
    .sales-report-page .summary-card {
        min-height: 135px;
    }
}

@media(max-width:767.98px) {
    .sales-report-page .summary-card {
        min-height: 125px;
        padding: 17px;
    }

    .sales-report-page .summary-content {
        grid-template-columns: minmax(0, 1fr) 43px;
        gap: 10px;
    }

    .sales-report-page .summary-icon {
        width: 43px;
        height: 43px;
        font-size: 17px;
        border-radius: 13px;
    }

    .sales-report-page .summary-value {
        font-size: 21px;
    }

    .sales-report-page .summary-label {
        font-size: 9px;
    }

    .sales-report-page .sr-table-heading {
        padding: 18px;
    }

    .sales-report-page .sr-pagination {
        padding: 15px;
    }

    .sales-report-page .sr-pagination .pagination {
        flex-wrap: wrap;
    }
}

@media(max-width:380px) {
    .sales-report-page .summary-content {
        grid-template-columns: minmax(0, 1fr) 36px;
        gap: 7px;
    }

    .sales-report-page .summary-icon {
        width: 36px;
        height: 36px;
        font-size: 15px;
    }

    .sales-report-page .summary-value {
        font-size: 18px;
    }
}

@media(prefers-reduced-motion:reduce) {
    .sales-report-page .summary-card,
    .sales-report-page .sr-export-btn {
        transition: none;
    }
}
</style>

<div class="sales-report-page">

    {{-- SUMMARY CARDS --}}
    <div class="row mb-2">

        {{-- TOTAL SALES --}}
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="summary-card sr-total">
                <div class="summary-content">
                    <div class="summary-info">
                        <div class="summary-label">Total Sales</div>
                        <div class="summary-value">
                            ₹{{ number_format($totalSales, 2) }}
                        </div>
                        <div class="summary-description">
                            Total sales amount
                        </div>
                    </div>

                    <div class="summary-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- AMOUNT RECEIVED --}}
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="summary-card sr-received">
                <div class="summary-content">
                    <div class="summary-info">
                        <div class="summary-label">Amount Received</div>
                        <div class="summary-value">
                            ₹{{ number_format($totalReceived, 2) }}
                        </div>
                        <div class="summary-description">
                            Payments collected
                        </div>
                    </div>

                    <div class="summary-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- PENDING AMOUNT --}}
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="summary-card sr-pending">
                <div class="summary-content">
                    <div class="summary-info">
                        <div class="summary-label">Pending Amount</div>
                        <div class="summary-value">
                            ₹{{ number_format($totalPending, 2) }}
                        </div>
                        <div class="summary-description">
                            Outstanding payments
                        </div>
                    </div>

                    <div class="summary-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- TOTAL BILLS --}}
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="summary-card sr-bills">
                <div class="summary-content">
                    <div class="summary-info">
                        <div class="summary-label">Total Bills</div>
                        <div class="summary-value">
                            {{ number_format($totalBills) }}
                        </div>
                        <div class="summary-description">
                            Completed sales invoices
                        </div>
                    </div>

                    <div class="summary-icon">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- GST SUMMARY --}}
    <div class="row mb-3">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="summary-card sr-gst">
                <div class="summary-content">
                    <div class="summary-info">
                        <div class="summary-label">Total GST Collected</div>
                        <div class="summary-value">
                            ₹{{ number_format($totalGST, 2) }}
                        </div>
                        <div class="summary-description">
                            Total GST amount
                        </div>
                    </div>

                    <div class="summary-icon">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection

{{-- =====================================================
     TABLE TITLE
===================================================== --}}
@section('table_title', 'Sales Invoice Details')

{{-- =====================================================
     SALES INVOICE TABLE
===================================================== --}}
@section('table_content')

<div class="sales-report-page">

    <div class="sr-table-panel">

        {{-- TABLE HEADER --}}
        <div class="sr-table-heading">
            <div class="sr-table-heading-inner">

                <div>
                    <h5 class="sr-table-title">
                        <i class="fas fa-file-invoice"></i>
                        Sales Invoice Details
                    </h5>

                    <div class="sr-table-subtitle">
                        Detailed list of completed sales invoices
                    </div>
                </div>

                <span class="sr-table-label">
                    <i class="fas fa-database mr-1"></i>
                    {{ $bills->total() }} Records
                </span>

            </div>
        </div>

        {{-- TABLE --}}
        <div class="table-responsive">
            <table class="table table-hover sr-table">

                <thead>
                    <tr>
                        <th>Sr. No.</th>
                        <th>Invoice Number</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Subtotal</th>
                        <th>GST</th>
                        <th>Grand Total</th>
                        <th>Received</th>
                        <th>Pending</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($bills as $bill)
                        <tr>
                            <td class="font-weight-bold text-muted">
                                {{ $bills->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <span class="sr-invoice">
                                    {{ $bill->invoice_number ?? 'N/A' }}
                                </span>
                            </td>

                            <td>
                                {{ $bill->bill_date
                                    ? \Carbon\Carbon::parse($bill->bill_date)->format('d-m-Y')
                                    : 'N/A' }}
                            </td>

                            <td>
                                <strong>
                                    {{ $bill->customer->name ?? 'Walk-in Customer' }}
                                </strong>
                            </td>

                            <td>
                                ₹{{ number_format($bill->subtotal ?? 0, 2) }}
                            </td>

                            <td>
                                ₹{{ number_format($bill->tax_total ?? 0, 2) }}
                            </td>

                            <td>
                                <span class="sr-amount">
                                    ₹{{ number_format($bill->grand_total ?? 0, 2) }}
                                </span>
                            </td>

                            <td class="sr-received-text">
                                ₹{{ number_format($bill->paid_amount ?? 0, 2) }}
                            </td>

                            <td class="sr-pending-text">
                                ₹{{ number_format($bill->balance_due ?? 0, 2) }}
                            </td>

                            <td>
                                <span class="sr-status">
                                    <i class="fas fa-check-circle"></i>
                                    Completed
                                </span>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="10">
                                <div class="sr-empty">
                                    <div class="sr-empty-icon">
                                        <i class="fas fa-file-invoice-dollar"></i>
                                    </div>

                                    <h5 class="font-weight-bold">
                                        No Sales Records Found
                                    </h5>

                                    <p class="text-muted small mb-0 mt-2">
                                        No completed sales invoices found for this date range.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        @if($bills->hasPages())
            <div class="sr-pagination">
                {{ $bills->links() }}
            </div>
        @endif

    </div>

</div>

@endsection