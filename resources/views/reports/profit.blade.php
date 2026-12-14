
@extends('reports.layout')

@section('title', 'Profit & Loss Report')

@section('export_buttons')
    <div class="profit-report-page">
        <a href="{{ route('reports.profit.pdf', request()->only(['from_date', 'to_date'])) }}"
           class="pl-export-btn pl-pdf">
            <i class="fas fa-file-pdf"></i>
            Export PDF
        </a>

        <a href="{{ route('reports.profit.excel', request()->only(['from_date', 'to_date'])) }}"
           class="pl-export-btn pl-excel">
            <i class="fas fa-file-excel"></i>
            Export Excel
        </a>
    </div>
@endsection

@section('summary')

<style>
    .profit-report-page {
        --pl-blue: #1677F2;
        --pl-dark: #17324d;
        --pl-muted: #718096;
        padding-bottom: 15px;
    }

    /* Export Buttons */
    .profit-report-page .pl-export-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none !important;
        margin-left: 5px;
        box-shadow: 0 4px 9px rgba(20, 50, 80, .12);
        transition: all .25s ease;
    }

    .profit-report-page .pl-pdf {
        color: #fff !important;
        background: linear-gradient(135deg, #ef5350, #c62828);
    }

    .profit-report-page .pl-excel {
        color: #fff !important;
        background: linear-gradient(135deg, #27ae60, #16834a);
    }

    .profit-report-page .pl-export-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 14px rgba(20, 50, 80, .18);
    }

    /* KPI Cards */
    .profit-report-page .pl-stat-card {
        position: relative;
        overflow: hidden;
        min-height: 135px;
        padding: 19px;
        border-radius: 16px;
        border: 1px solid rgba(255,255,255,.8);
        transition: all .25s ease;
        box-shadow:
            0 7px 16px rgba(25, 55, 90, .08),
            inset 0 1px 2px rgba(255,255,255,.8);
    }

    .profit-report-page .pl-stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 13px 23px rgba(25, 55, 90, .14);
    }

    .profit-report-page .pl-stat-card:before,
    .profit-report-page .pl-stat-card:after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.28);
        pointer-events: none;
    }

    .profit-report-page .pl-stat-card:before {
        width: 115px;
        height: 115px;
        right: -35px;
        top: -45px;
    }

    .profit-report-page .pl-stat-card:after {
        width: 65px;
        height: 65px;
        right: 35px;
        bottom: -38px;
        background: rgba(255,255,255,.18);
    }

    .profit-report-page .pl-blue {
        background: linear-gradient(135deg, #e8f2ff, #d6e8ff);
    }

    .profit-report-page .pl-red {
        background: linear-gradient(135deg, #ffe9e9, #ffd5d5);
    }

    .profit-report-page .pl-green {
        background: linear-gradient(135deg, #e2f8ee, #c9f0dc);
    }

    .profit-report-page .pl-orange {
        background: linear-gradient(135deg, #fff1df, #ffe1bb);
    }

    .profit-report-page .pl-purple {
        background: linear-gradient(135deg, #f0eaff, #dfd4ff);
    }

    .profit-report-page .pl-teal {
        background: linear-gradient(135deg, #e0f7f7, #c8eeee);
    }

    .profit-report-page .pl-stat-content {
        position: relative;
        z-index: 2;
    }

    .profit-report-page .pl-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 14px;
    }

    .profit-report-page .pl-stat-label {
        color: #52677e;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .45px;
    }

    .profit-report-page .pl-stat-icon {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 17px;
        box-shadow: 0 4px 9px rgba(30, 60, 100, .10);
    }

    .profit-report-page .pl-blue .pl-stat-icon {
        background: #c4ddff;
        color: #1765bd;
    }

    .profit-report-page .pl-red .pl-stat-icon {
        background: #ffcaca;
        color: #c0392b;
    }

    .profit-report-page .pl-green .pl-stat-icon {
        background: #bcebd1;
        color: #16834d;
    }

    .profit-report-page .pl-orange .pl-stat-icon {
        background: #ffdbad;
        color: #c27616;
    }

    .profit-report-page .pl-purple .pl-stat-icon {
        background: #d8caff;
        color: #6945c5;
    }

    .profit-report-page .pl-teal .pl-stat-icon {
        background: #bce9e8;
        color: #168b88;
    }

    .profit-report-page .pl-stat-value {
        color: #17324d;
        font-size: 23px;
        line-height: 1.25;
        font-weight: 800;
        letter-spacing: -.5px;
        word-break: break-word;
    }

    .profit-report-page .pl-stat-note {
        color: #70839a;
        font-size: 11px;
        margin-top: 5px;
        font-weight: 600;
    }

    .profit-report-page .pl-stat-note.profit-note {
        color: #16834d;
    }

    .profit-report-page .pl-stat-note.loss-note {
        color: #c0392b;
    }

    /* Statement Panel */
    .profit-report-page .pl-panel {
        background: #fff;
        border: 1px solid #e7edf5;
        border-radius: 15px;
        box-shadow: 0 5px 16px rgba(30, 60, 90, .06);
        overflow: hidden;
    }

    .profit-report-page .pl-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 17px 20px;
        border-bottom: 1px solid #eaf0f7;
        background: linear-gradient(110deg, #fff, #f5f9ff);
    }

    .profit-report-page .pl-panel-title {
        display: flex;
        align-items: center;
        gap: 11px;
        margin: 0;
        color: #173b5b;
        font-size: 15px;
        font-weight: 800;
    }

    .profit-report-page .pl-panel-icon {
        width: 37px;
        height: 37px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #e3efff;
        color: #1768c2;
        font-size: 16px;
    }

    .profit-report-page .pl-panel-subtitle {
        color: #8493a6;
        font-size: 11px;
        margin-top: 3px;
        font-weight: 500;
    }

    .profit-report-page .pl-panel-body {
        padding: 20px;
    }

    /* Statement Table */
    .profit-report-page .pl-table {
        width: 100%;
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .profit-report-page .pl-table thead th {
        background: #eaf3ff;
        color: #285478;
        border-top: 0;
        border-bottom: 1px solid #dce9f8;
        padding: 14px 16px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .4px;
        vertical-align: middle;
    }

    .profit-report-page .pl-table thead th:first-child {
        border-radius: 8px 0 0 0;
    }

    .profit-report-page .pl-table thead th:last-child {
        border-radius: 0 8px 0 0;
    }

    .profit-report-page .pl-table tbody td {
        color: #465c72;
        padding: 15px 16px;
        font-size: 13px;
        vertical-align: middle;
        border-top: 1px solid #edf1f6;
    }

    .profit-report-page .pl-table tbody tr {
        transition: background .2s ease;
    }

    .profit-report-page .pl-table tbody tr:hover {
        background: #f5f9ff;
    }

    .profit-report-page .pl-serial {
        width: 75px;
        color: #71869b !important;
        font-weight: 700;
    }

    .profit-report-page .pl-particular {
        color: #294d6d !important;
        font-weight: 600;
    }

    .profit-report-page .pl-amount {
        text-align: right;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .profit-report-page .pl-total-row {
        background: #f2f7ff;
    }

    .profit-report-page .pl-total-row td {
        color: #173b5b !important;
        font-weight: 800 !important;
        border-top: 1px solid #dce9f8 !important;
    }

    .profit-report-page .pl-gross-row {
        background: #f0faf4;
    }

    .profit-report-page .pl-net-row {
        background: #eaf3ff;
    }

    .profit-report-page .pl-profit-text {
        color: #16834d !important;
    }

    .profit-report-page .pl-loss-text {
        color: #c0392b !important;
    }

    .profit-report-page .pl-negative {
        color: #c0392b !important;
    }

    .profit-report-page .pl-result-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .profit-report-page .pl-result-pill {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        margin-left: 7px;
    }

    .profit-report-page .pl-result-profit {
        background: #dcf7e8;
        color: #16834d;
    }

    .profit-report-page .pl-result-loss {
        background: #ffe5e5;
        color: #c0392b;
    }

    @media(max-width: 767px) {
        .profit-report-page .pl-stat-value {
            font-size: 21px;
        }

        .profit-report-page .pl-panel-header {
            padding: 14px;
        }

        .profit-report-page .pl-panel-body {
            padding: 12px;
        }

        .profit-report-page .pl-export-btn {
            margin: 3px;
            padding: 8px 11px;
            font-size: 11px;
        }

        .profit-report-page .pl-table tbody td {
            padding: 12px;
            font-size: 12px;
        }
    }
</style>

<div class="profit-report-page">

    {{-- Financial Summary Cards --}}
    <div class="row mb-2">

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="pl-stat-card pl-blue">
                <div class="pl-stat-content">
                    <div class="pl-stat-top">
                        <div class="pl-stat-label">Total Sales</div>
                        <div class="pl-stat-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                    </div>
                    <div class="pl-stat-value">
                        ₹{{ number_format($salesAmount, 2) }}
                    </div>
                    <div class="pl-stat-note">Total taxable sales</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="pl-stat-card pl-red">
                <div class="pl-stat-content">
                    <div class="pl-stat-top">
                        <div class="pl-stat-label">Sales Returns</div>
                        <div class="pl-stat-icon">
                            <i class="fas fa-undo-alt"></i>
                        </div>
                    </div>
                    <div class="pl-stat-value pl-loss-text">
                        ₹{{ number_format($returnAmount, 2) }}
                    </div>
                    <div class="pl-stat-note">Returned sales amount</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="pl-stat-card pl-green">
                <div class="pl-stat-content">
                    <div class="pl-stat-top">
                        <div class="pl-stat-label">Net Sales</div>
                        <div class="pl-stat-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                    <div class="pl-stat-value">
                        ₹{{ number_format($netSales, 2) }}
                    </div>
                    <div class="pl-stat-note">Sales after returns</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="pl-stat-card pl-orange">
                <div class="pl-stat-content">
                    <div class="pl-stat-top">
                        <div class="pl-stat-label">Cost of Goods Sold</div>
                        <div class="pl-stat-icon">
                            <i class="fas fa-boxes"></i>
                        </div>
                    </div>
                    <div class="pl-stat-value">
                        ₹{{ number_format($costOfGoodsSold, 2) }}
                    </div>
                    <div class="pl-stat-note">Cost of sold inventory</div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-3">
            <div class="pl-stat-card pl-green">
                <div class="pl-stat-content">
                    <div class="pl-stat-top">
                        <div class="pl-stat-label">Gross Profit</div>
                        <div class="pl-stat-icon">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                    </div>
                    <div class="pl-stat-value {{ $grossProfit >= 0 ? 'pl-profit-text' : 'pl-loss-text' }}">
                        ₹{{ number_format($grossProfit, 2) }}
                    </div>
                    <div class="pl-stat-note">
                        {{ $grossProfit >= 0 ? 'Positive gross profit' : 'Gross loss recorded' }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-3">
            <div class="pl-stat-card pl-purple">
                <div class="pl-stat-content">
                    <div class="pl-stat-top">
                        <div class="pl-stat-label">Total Expenses</div>
                        <div class="pl-stat-icon">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                    </div>
                    <div class="pl-stat-value pl-loss-text">
                        ₹{{ number_format($expenses, 2) }}
                    </div>
                    <div class="pl-stat-note">Operating expenses</div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-3">
            <div class="pl-stat-card pl-teal">
                <div class="pl-stat-content">
                    <div class="pl-stat-top">
                        <div class="pl-stat-label">Net Profit / Loss</div>
                        <div class="pl-stat-icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>
                    <div class="pl-stat-value {{ $netProfit >= 0 ? 'pl-profit-text' : 'pl-loss-text' }}">
                        ₹{{ number_format($netProfit, 2) }}
                    </div>
                    <div class="pl-stat-note {{ $netProfit >= 0 ? 'profit-note' : 'loss-note' }}">
                        <i class="fas {{ $netProfit >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' }}"></i>
                        {{ $netProfit >= 0 ? 'Profit' : 'Loss' }}
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection

@section('table_title', 'Profit & Loss Statement')

@section('table_content')

<div class="profit-report-page">

    <div class="pl-panel">

        <div class="pl-panel-header">
            <div>
                <h5 class="pl-panel-title">
                    <span class="pl-panel-icon">
                        <i class="fas fa-file-invoice"></i>
                    </span>
                    Profit & Loss Statement
                </h5>
                <div class="pl-panel-subtitle">
                    Financial summary of sales, returns, cost and expenses
                </div>
            </div>
        </div>

        <div class="pl-panel-body">
            <div class="table-responsive">
                <table class="table pl-table">

                    <thead>
                        <tr>
                            <th>Sr. No.</th>
                            <th>Particulars</th>
                            <th class="text-right">Amount</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td class="pl-serial">1</td>
                            <td class="pl-particular">
                                Total Sales (Taxable Amount)
                            </td>
                            <td class="pl-amount">
                                ₹{{ number_format($salesAmount, 2) }}
                            </td>
                        </tr>

                        <tr>
                            <td class="pl-serial">2</td>
                            <td class="pl-particular">
                                Less: Sales Returns (Taxable Amount)
                            </td>
                            <td class="pl-amount pl-negative">
                                ₹{{ number_format($returnAmount, 2) }}
                            </td>
                        </tr>

                        <tr class="pl-total-row">
                            <td class="pl-serial">3</td>
                            <td>
                                Net Sales
                            </td>
                            <td class="pl-amount">
                                ₹{{ number_format($netSales, 2) }}
                            </td>
                        </tr>

                        <tr>
                            <td class="pl-serial">4</td>
                            <td class="pl-particular">
                                Less: Cost of Goods Sold
                            </td>
                            <td class="pl-amount">
                                ₹{{ number_format($costOfGoodsSold, 2) }}
                            </td>
                        </tr>

                        <tr class="pl-total-row pl-gross-row">
                            <td class="pl-serial">5</td>
                            <td>
                                Gross Profit / Loss
                            </td>
                            <td class="pl-amount {{ $grossProfit >= 0 ? 'pl-profit-text' : 'pl-loss-text' }}">
                                ₹{{ number_format($grossProfit, 2) }}
                            </td>
                        </tr>

                        <tr>
                            <td class="pl-serial">6</td>
                            <td class="pl-particular">
                                Less: Operating Expenses
                            </td>
                            <td class="pl-amount pl-negative">
                                ₹{{ number_format($expenses, 2) }}
                            </td>
                        </tr>

                        <tr class="pl-total-row pl-net-row">
                            <td class="pl-serial">7</td>
                            <td>
                                <span class="pl-result-label">
                                    Net Profit / Loss

                                    @if($netProfit >= 0)
                                        <span class="pl-result-pill pl-result-profit">
                                            <i class="fas fa-arrow-up"></i> PROFIT
                                        </span>
                                    @else
                                        <span class="pl-result-pill pl-result-loss">
                                            <i class="fas fa-arrow-down"></i> LOSS
                                        </span>
                                    @endif
                                </span>
                            </td>
                            <td class="pl-amount {{ $netProfit >= 0 ? 'pl-profit-text' : 'pl-loss-text' }}">
                                ₹{{ number_format($netProfit, 2) }}
                            </td>
                        </tr>
                    </tbody>

                </table>
            </div>
        </div>

    </div>

</div>

@endsection
