
@extends('reports.layout')

@section('title', 'Sales Return Report')

@section('export_buttons')
    <div class="sales-return-report-page">
        <a href="{{ route('reports.returns.pdf', request()->only(['from_date', 'to_date'])) }}"
           class="sr-export-btn sr-export-pdf">
            <i class="fas fa-file-pdf mr-1"></i> Export PDF
        </a>

        <a href="{{ route('reports.returns.excel', request()->only(['from_date', 'to_date'])) }}"
           class="sr-export-btn sr-export-excel">
            <i class="fas fa-file-excel mr-1"></i> Export Excel
        </a>
    </div>
@endsection

@section('summary')
<style>
    .sales-return-report-page {
        --sr-blue: #1677F2;
        --sr-dark-blue: #075BBA;
        --sr-text: #233044;
        --sr-muted: #8492A6;
        --sr-border: #E5EDF6;
    }

    .sr-summary-row {
        margin-bottom: 8px;
    }

    .sr-stat-card {
        position: relative;
        overflow: hidden;
        min-height: 125px;
        border: 0;
        border-radius: 17px;
        transition: all .25s ease;
        box-shadow: 0 5px 12px rgba(30, 64, 110, .08),
                    0 2px 4px rgba(30, 64, 110, .04),
                    inset 0 1px 0 rgba(255,255,255,.8);
    }

    .sr-stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(30, 64, 110, .13);
    }

    .sr-stat-card:before,
    .sr-stat-card:after {
        content: "";
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }

    .sr-stat-card:before {
        width: 115px;
        height: 115px;
        right: -35px;
        top: -45px;
        background: rgba(255,255,255,.28);
    }

    .sr-stat-card:after {
        width: 75px;
        height: 75px;
        right: 28px;
        bottom: -43px;
        background: rgba(255,255,255,.2);
    }

    .sr-stat-blue {
        background: linear-gradient(135deg, #E8F2FF, #D5E8FF);
    }

    .sr-stat-orange {
        background: linear-gradient(135deg, #FFF1E5, #FFE2C9);
    }

    .sr-stat-purple {
        background: linear-gradient(135deg, #F0EAFE, #E2D8FF);
    }

    .sr-stat-teal {
        background: linear-gradient(135deg, #DDF8F3, #C8EFE7);
    }

    .sr-stat-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .sr-stat-label {
        color: #68788D;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .55px;
        margin-bottom: 10px;
    }

    .sr-stat-value {
        color: var(--sr-text);
        font-size: 23px;
        font-weight: 800;
        line-height: 1.2;
        margin: 0;
        word-break: break-word;
    }

    .sr-stat-icon {
        width: 49px;
        height: 49px;
        min-width: 49px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        box-shadow: 0 5px 12px rgba(40, 70, 110, .10),
                    inset 0 1px 0 rgba(255,255,255,.8);
    }

    .sr-icon-blue {
        background: #C5DFFF;
        color: #1768C2;
    }

    .sr-icon-orange {
        background: #FFD6B5;
        color: #D97725;
    }

    .sr-icon-purple {
        background: #D9CCFF;
        color: #7650CB;
    }

    .sr-icon-teal {
        background: #BDECE2;
        color: #168B78;
    }

    .sr-export-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 14px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
        color: #fff !important;
        text-decoration: none !important;
        border: 0;
        margin-left: 5px;
        box-shadow: 0 4px 9px rgba(30, 64, 110, .15);
        transition: all .2s ease;
    }

    .sr-export-btn:hover {
        transform: translateY(-2px);
        color: #fff !important;
        box-shadow: 0 7px 14px rgba(30, 64, 110, .2);
    }

    .sr-export-pdf {
        background: linear-gradient(135deg, #EF5350, #D93636);
    }

    .sr-export-excel {
        background: linear-gradient(135deg, #20A879, #12845D);
    }

    .sr-table-panel {
        background: #fff;
        border: 1px solid #E8EEF6;
        border-radius: 16px;
        box-shadow: 0 5px 18px rgba(35, 65, 105, .06);
        overflow: hidden;
    }

    .sr-table-panel .table-responsive {
        margin: 0;
    }

    .sr-table {
        margin-bottom: 0;
        color: #40516A;
        font-size: 12px;
        white-space: nowrap;
    }

    .sr-table thead th {
        background: #EAF3FF;
        color: #28527D;
        border-top: 0;
        border-bottom: 1px solid #D9E8FA;
        padding: 13px 11px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .35px;
        vertical-align: middle;
    }

    .sr-table tbody td {
        padding: 12px 11px;
        border-top: 1px solid #EDF1F7;
        vertical-align: middle;
    }

    .sr-table tbody tr {
        transition: background .2s ease;
    }

    .sr-table tbody tr:hover {
        background: #F5F9FF;
    }

    .sr-return-number {
        display: inline-block;
        color: #1267C5;
        background: #EAF3FF;
        padding: 5px 8px;
        border-radius: 6px;
        font-weight: 800;
    }

    .sr-invoice-number {
        color: #586C85;
        font-weight: 700;
    }

    .sr-customer-name {
        color: #26364B;
        font-weight: 700;
    }

    .sr-type-badge {
        display: inline-block;
        background: #F0EAFE;
        color: #7450BB;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .sr-status-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        background: #DDF7EA;
        color: #16834D;
        font-size: 10px;
        font-weight: 800;
    }

    .sr-amount-total {
        color: #1768C2;
        font-weight: 800;
    }

    .sr-amount-refund {
        color: #DC4545;
        font-weight: 700;
    }

    .sr-amount-adjusted {
        color: #7650CB;
        font-weight: 700;
    }

    .sr-reason {
        display: inline-block;
        max-width: 170px;
        overflow: hidden;
        text-overflow: ellipsis;
        vertical-align: middle;
        color: #718096;
    }

    .sr-empty-state {
        padding: 38px 15px !important;
        text-align: center;
        color: #91A0B3;
        white-space: normal;
    }

    .sr-empty-state i {
        display: block;
        color: #B8CCE4;
        margin-bottom: 12px;
    }

    .sr-pagination {
        padding: 14px 16px;
        border-top: 1px solid #EDF1F7;
        background: #FCFDFF;
    }

    .sr-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .sr-pagination .pagination {
        margin-bottom: 0;
    }

    .sr-pagination .page-link {
        color: #1768C2;
        border-color: #E1EAF5;
        border-radius: 6px;
        margin: 0 2px;
        font-size: 12px;
    }

    .sr-pagination .page-item.active .page-link {
        background: #1677F2;
        border-color: #1677F2;
        color: #fff;
    }

    @media (max-width: 767.98px) {
        .sr-stat-value {
            font-size: 20px;
        }

        .sr-stat-icon {
            width: 42px;
            height: 42px;
            min-width: 42px;
            font-size: 18px;
        }

        .sr-pagination nav {
            justify-content: center;
        }
    }
</style>

<div class="sales-return-report-page">
    <div class="row sr-summary-row">

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card sr-stat-card sr-stat-blue h-100">
                <div class="card-body">
                    <div class="sr-stat-content">
                        <div>
                            <div class="sr-stat-label">Total Returns</div>
                            <h4 class="sr-stat-value">
                                ₹{{ number_format($totalReturns, 2) }}
                            </h4>
                        </div>
                        <div class="sr-stat-icon sr-icon-blue">
                            <i class="fas fa-undo-alt"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card sr-stat-card sr-stat-orange h-100">
                <div class="card-body">
                    <div class="sr-stat-content">
                        <div>
                            <div class="sr-stat-label">Total Refunds</div>
                            <h4 class="sr-stat-value">
                                ₹{{ number_format($totalRefunds, 2) }}
                            </h4>
                        </div>
                        <div class="sr-stat-icon sr-icon-orange">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card sr-stat-card sr-stat-purple h-100">
                <div class="card-body">
                    <div class="sr-stat-content">
                        <div>
                            <div class="sr-stat-label">Adjusted Amount</div>
                            <h4 class="sr-stat-value">
                                ₹{{ number_format($totalAdjusted, 2) }}
                            </h4>
                        </div>
                        <div class="sr-stat-icon sr-icon-purple">
                            <i class="fas fa-exchange-alt"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card sr-stat-card sr-stat-teal h-100">
                <div class="card-body">
                    <div class="sr-stat-content">
                        <div>
                            <div class="sr-stat-label">Return Entries</div>
                            <h4 class="sr-stat-value">
                                {{ number_format($totalReturnCount) }}
                            </h4>
                        </div>
                        <div class="sr-stat-icon sr-icon-teal">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@section('table_title', 'Sales Return Records')

@section('table_content')
<div class="sales-return-report-page">
    <style>
        .sr-records-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 14px;
        }

        .sr-records-heading .sr-heading-label {
            color: #718096;
            font-size: 12px;
            font-weight: 600;
        }

        .sr-records-heading .sr-heading-icon {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #EAF3FF;
            color: #1768C2;
            margin-right: 8px;
        }
    </style>

    <div class="sr-records-heading">
        <div>
            <span class="sr-heading-icon">
                <i class="fas fa-clipboard-list"></i>
            </span>
            <span class="font-weight-bold" style="color:#26364B;">
                Sales Return Details
            </span>
        </div>

        <span class="sr-heading-label">
            <i class="fas fa-info-circle mr-1"></i>
            Return transaction records
        </span>
    </div>

    <div class="sr-table-panel">
        <div class="table-responsive">
            <table class="table table-hover sr-table">
                <thead>
                    <tr>
                        <th>Sr. No.</th>
                        <th>Return Number</th>
                        <th>Return Date</th>
                        <th>Original Invoice</th>
                        <th>Customer</th>
                        <th>Return Type</th>
                        <th>Reason</th>
                        <th class="text-right">Subtotal</th>
                        <th class="text-right">CGST</th>
                        <th class="text-right">SGST</th>
                        <th class="text-right">IGST</th>
                        <th class="text-right">Total Return</th>
                        <th class="text-right">Refund</th>
                        <th class="text-right">Adjusted</th>
                        <th>Status</th>
                        <th>Created By</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($returnRecords as $index => $return)
                        <tr>
                            <td class="text-muted">
                                {{ $returnRecords->firstItem() + $index }}
                            </td>

                            <td>
                                <span class="sr-return-number">
                                    {{ $return->return_number ?? 'N/A' }}
                                </span>
                            </td>

                            <td>
                                <span class="font-weight-bold" style="color:#52647B;">
                                    {{ $return->return_date
                                        ? \Carbon\Carbon::parse($return->return_date)->format('d-m-Y')
                                        : 'N/A' }}
                                </span>
                            </td>

                            <td>
                                <span class="sr-invoice-number">
                                    {{ $return->bill->invoice_number ?? 'N/A' }}
                                </span>
                            </td>

                            <td>
                                <span class="sr-customer-name">
                                    {{ $return->customer->name ?? 'Walk-in Customer' }}
                                </span>
                            </td>

                            <td>
                                <span class="sr-type-badge">
                                    {{ ucfirst(str_replace('_', ' ', $return->return_type ?? 'N/A')) }}
                                </span>
                            </td>

                            <td>
                                <span class="sr-reason"
                                      title="{{ $return->return_reason ?? 'N/A' }}">
                                    {{ $return->return_reason ?? 'N/A' }}
                                </span>
                            </td>

                            <td class="text-right">
                                ₹{{ number_format((float) $return->subtotal, 2) }}
                            </td>

                            <td class="text-right">
                                ₹{{ number_format((float) $return->cgst_amount, 2) }}
                            </td>

                            <td class="text-right">
                                ₹{{ number_format((float) $return->sgst_amount, 2) }}
                            </td>

                            <td class="text-right">
                                ₹{{ number_format((float) $return->igst_amount, 2) }}
                            </td>

                            <td class="text-right sr-amount-total">
                                ₹{{ number_format((float) $return->total_amount, 2) }}
                            </td>

                            <td class="text-right sr-amount-refund">
                                ₹{{ number_format((float) $return->refund_amount, 2) }}
                            </td>

                            <td class="text-right sr-amount-adjusted">
                                ₹{{ number_format((float) $return->adjusted_amount, 2) }}
                            </td>

                            <td>
                                <span class="sr-status-badge">
                                    {{ ucfirst($return->status ?? 'N/A') }}
                                </span>
                            </td>

                            <td>
                                <span class="font-weight-bold" style="color:#52647B;">
                                    {{ $return->creator->name ?? 'N/A' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="16" class="sr-empty-state">
                                <i class="fas fa-inbox fa-3x"></i>
                                <div class="font-weight-bold mb-1">
                                    No Sales Return Records Found
                                </div>
                                <small>
                                    No sales return records found for this period.
                                </small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="sr-pagination">
            {{ $returnRecords->links() }}
        </div>
    </div>
</div>
@endsection
