
@extends('reports.layout')

@section('title', 'Purchase Report')


{{-- =====================================================
     EXPORT BUTTONS
===================================================== --}}
@section('export_buttons')

<div class="purchase-report-page">

    <a href="{{ route('reports.purchase.pdf', request()->only(['from_date', 'to_date'])) }}"
       class="pr-export-btn pr-export-pdf">
        <i class="fas fa-file-pdf mr-2"></i>
        Download PDF
    </a>

    <a href="{{ route('reports.purchase.excel', request()->only(['from_date', 'to_date'])) }}"
       class="pr-export-btn pr-export-excel">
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
.purchase-report-page {
    --pr-dark: #082F52;
    --pr-primary: #075B83;
    --pr-blue: #1677F2;
    --pr-border: #DCE8F1;
}

/* EXPORT BUTTONS */
.purchase-report-page .pr-export-btn {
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

.purchase-report-page .pr-export-btn:hover {
    transform: translateY(-3px);
    background: #EEF6FC;
    box-shadow: 0 9px 18px rgba(8,47,82,.12);
}

.purchase-report-page .pr-export-pdf {
    color: #D45D59 !important;
}

.purchase-report-page .pr-export-excel {
    color: #26835E !important;
}

/* SUMMARY CARDS */
.purchase-report-page .summary-card {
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

.purchase-report-page .summary-card::before,
.purchase-report-page .summary-card::after {
    content: "";
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
    z-index: -1;
}

.purchase-report-page .summary-card::before {
    width: 125px;
    height: 125px;
    right: -42px;
    top: -60px;
    background: rgba(255,255,255,.35);
}

.purchase-report-page .summary-card::after {
    width: 85px;
    height: 85px;
    right: -25px;
    bottom: -48px;
    border: 12px solid rgba(255,255,255,.32);
}

.purchase-report-page .summary-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 28px rgba(8,47,82,.13),
                0 4px 8px rgba(15,23,42,.035);
}

/* CARD CONTENT */
.purchase-report-page .summary-content {
    position: relative;
    z-index: 2;
    display: grid;
    grid-template-columns: minmax(0, 1fr) 49px;
    align-items: center;
    gap: 14px;
    width: 100%;
    min-width: 0;
}

.purchase-report-page .summary-info {
    min-width: 0;
    overflow: hidden;
}

.purchase-report-page .summary-label {
    color: #607C91;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .75px;
    text-transform: uppercase;
    line-height: 1.5;
}

.purchase-report-page .summary-value {
    margin-top: 10px;
    color: var(--pr-dark);
    font-size: 25px;
    font-weight: 800;
    line-height: 1.3;
    overflow-wrap: anywhere;
}

.purchase-report-page .summary-description {
    margin-top: 6px;
    color: #8298A8;
    font-size: 10px;
    line-height: 1.5;
}

.purchase-report-page .summary-icon {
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
.purchase-report-page .pr-total {
    background: linear-gradient(135deg,#EAF3FF 0%,#DCEBFC 100%);
}

.purchase-report-page .pr-total .summary-value {
    color: #075B83;
}

.purchase-report-page .pr-total .summary-icon {
    color: #1677F2;
    background: linear-gradient(145deg,#fff,#DCEBFC);
}

/* GREEN */
.purchase-report-page .pr-invoices {
    background: linear-gradient(135deg,#EAF8F1 0%,#DDF3E8 100%);
}

.purchase-report-page .pr-invoices .summary-value {
    color: #26835E;
}

.purchase-report-page .pr-invoices .summary-icon {
    color: #35A477;
    background: linear-gradient(145deg,#fff,#DDF3E8);
}

/* ORANGE */
.purchase-report-page .pr-average {
    background: linear-gradient(135deg,#FFF4E7 0%,#FFE9CE 100%);
}

.purchase-report-page .pr-average .summary-value {
    color: #B96A16;
}

.purchase-report-page .pr-average .summary-icon {
    color: #D88A32;
    background: linear-gradient(145deg,#fff,#FFE9CE);
}

/* PURPLE */
.purchase-report-page .pr-period {
    background: linear-gradient(135deg,#F1EAFF 0%,#E2D8FC 100%);
}

.purchase-report-page .pr-period .summary-value {
    color: #7950BB;
}

.purchase-report-page .pr-period .summary-icon {
    color: #7950BB;
    background: linear-gradient(145deg,#fff,#E2D8FC);
}

/* TABLE PANEL */
.purchase-report-page .pr-table-panel {
    overflow: hidden;
    border: 1px solid #DCE8F1;
    border-radius: 19px;
    background: #fff;
    box-shadow: 0 9px 25px rgba(8,47,82,.065),
                0 2px 5px rgba(15,23,42,.02);
}

.purchase-report-page .pr-table-heading {
    padding: 22px 24px;
    border-bottom: 1px solid #E7EFF5;
    background: linear-gradient(120deg,#fff 0%,#F4F9FD 100%);
}

.purchase-report-page .pr-table-heading-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
}

.purchase-report-page .pr-table-title {
    margin: 0;
    color: #082F52;
    font-size: 17px;
    font-weight: 800;
}

.purchase-report-page .pr-table-title i {
    margin-right: 8px;
    color: #075B83;
}

.purchase-report-page .pr-table-subtitle {
    margin-top: 5px;
    color: #8499A9;
    font-size: 11px;
}

.purchase-report-page .pr-table-label {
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
.purchase-report-page .pr-table {
    width: 100%;
    min-width: 1150px;
    margin-bottom: 0;
    border-collapse: separate;
    border-spacing: 0;
}

.purchase-report-page .pr-table thead th {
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

.purchase-report-page .pr-table tbody td {
    padding: 14px;
    border-top: 1px solid #EDF2F6;
    color: #536C7E;
    font-size: 12px;
    vertical-align: middle;
    white-space: nowrap;
}

.purchase-report-page .pr-table tbody tr {
    transition: background .2s ease;
}

.purchase-report-page .pr-table tbody tr:hover {
    background: #F5FAFE;
}

.purchase-report-page .pr-invoice-number {
    color: #075B83;
    font-size: 12px;
    font-weight: 800;
}

.purchase-report-page .pr-amount {
    color: #082F52;
    font-weight: 800;
}

.purchase-report-page .pr-discount {
    color: #26835E;
    font-weight: 700;
}

/* STATUS */
.purchase-report-page .pr-status {
    display: inline-flex;
    align-items: center;
    padding: 7px 11px;
    border-radius: 30px;
    color: #16869A;
    background: #E2F6F7;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

/* EMPTY STATE */
.purchase-report-page .pr-empty {
    padding: 48px 20px;
    text-align: center;
    white-space: normal;
}

.purchase-report-page .pr-empty-icon {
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

.purchase-report-page .pr-empty h5 {
    color: #082F52;
}

/* PAGINATION */
.purchase-report-page .pr-pagination {
    padding: 17px 22px;
    border-top: 1px solid #E7EFF5;
    background: #fff;
}

.purchase-report-page .pr-pagination .pagination {
    margin-bottom: 0;
}

.purchase-report-page .pr-pagination .page-link {
    margin: 0 2px;
    border: 1px solid #DCE8F1;
    border-radius: 8px !important;
    color: #075B83;
    background: #fff;
    font-size: 11px;
}

.purchase-report-page .pr-pagination .page-item.active .page-link {
    border-color: #1677F2;
    color: #fff;
    background: #1677F2;
}

.purchase-report-page .pr-pagination .page-link:hover {
    color: #082F52;
    background: #EEF6FC;
    border-color: #9CC5E0;
}

.purchase-report-page .pr-pagination .page-link:focus {
    box-shadow: 0 0 0 3px rgba(22,119,242,.12);
}

/* RESPONSIVE */
@media(max-width:991.98px) {
    .purchase-report-page .summary-card {
        min-height: 135px;
    }
}

@media(max-width:767.98px) {
    .purchase-report-page .summary-card {
        min-height: 125px;
        padding: 17px;
    }

    .purchase-report-page .summary-content {
        grid-template-columns: minmax(0, 1fr) 43px;
        gap: 10px;
    }

    .purchase-report-page .summary-icon {
        width: 43px;
        height: 43px;
        font-size: 17px;
        border-radius: 13px;
    }

    .purchase-report-page .summary-value {
        font-size: 21px;
    }

    .purchase-report-page .summary-label {
        font-size: 9px;
    }

    .purchase-report-page .pr-table-heading {
        padding: 18px;
    }

    .purchase-report-page .pr-pagination {
        padding: 15px;
    }

    .purchase-report-page .pr-pagination .pagination {
        flex-wrap: wrap;
    }
}

@media(max-width:380px) {
    .purchase-report-page .summary-content {
        grid-template-columns: minmax(0, 1fr) 36px;
        gap: 7px;
    }

    .purchase-report-page .summary-icon {
        width: 36px;
        height: 36px;
        font-size: 15px;
    }

    .purchase-report-page .summary-value {
        font-size: 18px;
    }
}

@media(prefers-reduced-motion:reduce) {
    .purchase-report-page .summary-card,
    .purchase-report-page .pr-export-btn {
        transition: none;
    }
}
</style>


<div class="purchase-report-page">

    {{-- SUMMARY CARDS --}}
    <div class="row mb-2">

        {{-- TOTAL PURCHASES --}}
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="summary-card pr-total">
                <div class="summary-content">
                    <div class="summary-info">
                        <div class="summary-label">Total Purchases</div>
                        <div class="summary-value">
                            ₹{{ number_format($totalPurchases, 2) }}
                        </div>
                        <div class="summary-description">
                            Total purchase amount
                        </div>
                    </div>

                    <div class="summary-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- TOTAL INVOICES --}}
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="summary-card pr-invoices">
                <div class="summary-content">
                    <div class="summary-info">
                        <div class="summary-label">Total Invoices</div>
                        <div class="summary-value">
                            {{ number_format($totalInvoices) }}
                        </div>
                        <div class="summary-description">
                            Purchase invoices recorded
                        </div>
                    </div>

                    <div class="summary-icon">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- AVERAGE PURCHASE VALUE --}}
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="summary-card pr-average">
                <div class="summary-content">
                    <div class="summary-info">
                        <div class="summary-label">Average Purchase Value</div>
                        <div class="summary-value">
                            ₹{{ number_format($totalInvoices > 0 ? $totalPurchases / $totalInvoices : 0, 2) }}
                        </div>
                        <div class="summary-description">
                            Average amount per invoice
                        </div>
                    </div>

                    <div class="summary-icon">
                        <i class="fas fa-calculator"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- REPORT PERIOD --}}
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="summary-card pr-period">
                <div class="summary-content">
                    <div class="summary-info">
                        <div class="summary-label">Report Period</div>

                        <div class="summary-value" style="font-size:16px;">
                            {{ \Carbon\Carbon::parse($fromDate)->format('d M Y') }}
                            <br>
                            <small>
                                to {{ \Carbon\Carbon::parse($toDate)->format('d M Y') }}
                            </small>
                        </div>

                        <div class="summary-description">
                            Selected date range
                        </div>
                    </div>

                    <div class="summary-icon">
                        <i class="fas fa-calendar-alt"></i>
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
@section('table_title', 'Purchase Invoice Details')


{{-- =====================================================
     PURCHASE INVOICE TABLE
===================================================== --}}
@section('table_content')

<div class="purchase-report-page">

    <div class="pr-table-panel">

        {{-- TABLE HEADER --}}
        <div class="pr-table-heading">
            <div class="pr-table-heading-inner">

                <div>
                    <h5 class="pr-table-title">
                        <i class="fas fa-file-invoice"></i>
                        Purchase Invoice Details
                    </h5>

                    <div class="pr-table-subtitle">
                        Detailed list of purchase invoices
                    </div>
                </div>

                <span class="pr-table-label">
                    <i class="fas fa-database mr-1"></i>
                    {{ $invoices->total() }} Records
                </span>

            </div>
        </div>

        {{-- TABLE --}}
        <div class="table-responsive">
            <table class="table table-hover pr-table">

                <thead>
                    <tr>
                        <th>Sr. No.</th>
                        <th>Invoice Number</th>
                        <th>Invoice Date</th>
                        <th>Supplier</th>
                        <th>Subtotal</th>
                        <th>Discount</th>
                        <th>Tax Amount</th>
                        <th>Total Amount</th>
                        <th>Due Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($invoices as $invoice)
                        <tr>

                            <td class="font-weight-bold text-muted">
                                {{ $invoices->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <span class="pr-invoice-number">
                                    {{ $invoice->invoice_number ?? 'N/A' }}
                                </span>
                            </td>

                            <td>
                                {{ $invoice->invoice_date
                                    ? \Carbon\Carbon::parse($invoice->invoice_date)->format('d-m-Y')
                                    : 'N/A' }}
                            </td>

                            <td>
                                <strong>
                                    {{ $invoice->supplier->supplier_name ?? 'N/A' }}
                                </strong>
                            </td>

                            <td>
                                ₹{{ number_format($invoice->subtotal ?? 0, 2) }}
                            </td>

                            <td class="pr-discount">
                                ₹{{ number_format($invoice->discount ?? 0, 2) }}
                            </td>

                            <td>
                                ₹{{ number_format($invoice->tax_amount ?? 0, 2) }}
                            </td>

                            <td>
                                <span class="pr-amount">
                                    ₹{{ number_format($invoice->total_amount ?? 0, 2) }}
                                </span>
                            </td>

                            <td>
                                {{ $invoice->due_date
                                    ? \Carbon\Carbon::parse($invoice->due_date)->format('d-m-Y')
                                    : 'N/A' }}
                            </td>

                            <td>
                                <span class="pr-status">
                                    {{ ucfirst($invoice->status ?? 'Unknown') }}
                                </span>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="10">
                                <div class="pr-empty">

                                    <div class="pr-empty-icon">
                                        <i class="fas fa-file-invoice"></i>
                                    </div>

                                    <h5 class="font-weight-bold">
                                        No Purchase Records Found
                                    </h5>

                                    <p class="text-muted small mb-0 mt-2">
                                        No purchase invoices found for this date range.
                                    </p>

                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        @if($invoices->hasPages())
            <div class="pr-pagination">
                {{ $invoices->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
