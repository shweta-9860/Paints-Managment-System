
@extends('reports.layout')

@section('title', 'GST Report')

@section('export_buttons')
    <div class="gst-report-page">
        <a href="{{ route('reports.gst.pdf', request()->only(['from_date', 'to_date'])) }}"
           class="gst-export-btn gst-pdf">
            <i class="fas fa-file-pdf"></i>
            Export PDF
        </a>

        <a href="{{ route('reports.gst.excel', request()->only(['from_date', 'to_date'])) }}"
           class="gst-export-btn gst-excel">
            <i class="fas fa-file-excel"></i>
            Export Excel
        </a>
    </div>
@endsection

@section('summary')

<style>
    .gst-report-page {
        --gst-blue: #1677F2;
        --gst-dark: #17324d;
        --gst-muted: #718096;
        padding-bottom: 15px;
    }

    /* Export Buttons */
    .gst-report-page .gst-export-btn {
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

    .gst-report-page .gst-pdf {
        color: #fff !important;
        background: linear-gradient(135deg, #ef5350, #c62828);
    }

    .gst-report-page .gst-excel {
        color: #fff !important;
        background: linear-gradient(135deg, #27ae60, #16834a);
    }

    .gst-report-page .gst-export-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 14px rgba(20, 50, 80, .18);
    }

    /* KPI Cards */
    .gst-report-page .gst-stat-card {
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

    .gst-report-page .gst-stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 13px 23px rgba(25, 55, 90, .14);
    }

    .gst-report-page .gst-stat-card:before,
    .gst-report-page .gst-stat-card:after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.28);
        pointer-events: none;
    }

    .gst-report-page .gst-stat-card:before {
        width: 115px;
        height: 115px;
        right: -35px;
        top: -45px;
    }

    .gst-report-page .gst-stat-card:after {
        width: 65px;
        height: 65px;
        right: 35px;
        bottom: -38px;
        background: rgba(255,255,255,.18);
    }

    .gst-report-page .gst-blue {
        background: linear-gradient(135deg, #e8f2ff, #d6e8ff);
    }

    .gst-report-page .gst-green {
        background: linear-gradient(135deg, #e2f8ee, #c9f0dc);
    }

    .gst-report-page .gst-red {
        background: linear-gradient(135deg, #ffe9e9, #ffd5d5);
    }

    .gst-report-page .gst-purple {
        background: linear-gradient(135deg, #f0eaff, #dfd4ff);
    }

    .gst-report-page .gst-stat-content {
        position: relative;
        z-index: 2;
    }

    .gst-report-page .gst-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 14px;
    }

    .gst-report-page .gst-stat-label {
        color: #52677e;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .45px;
    }

    .gst-report-page .gst-stat-icon {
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

    .gst-report-page .gst-blue .gst-stat-icon {
        background: #c4ddff;
        color: #1765bd;
    }

    .gst-report-page .gst-green .gst-stat-icon {
        background: #bcebd1;
        color: #16834d;
    }

    .gst-report-page .gst-red .gst-stat-icon {
        background: #ffcaca;
        color: #c0392b;
    }

    .gst-report-page .gst-purple .gst-stat-icon {
        background: #d8caff;
        color: #6945c5;
    }

    .gst-report-page .gst-stat-value {
        color: #17324d;
        font-size: 24px;
        line-height: 1.25;
        font-weight: 800;
        letter-spacing: -.5px;
        word-break: break-word;
    }

    .gst-report-page .gst-stat-note {
        color: #70839a;
        font-size: 11px;
        margin-top: 5px;
        font-weight: 600;
    }

    /* Section Panels */
    .gst-report-page .gst-panel {
        background: #fff;
        border: 1px solid #e7edf5;
        border-radius: 15px;
        box-shadow: 0 5px 16px rgba(30, 60, 90, .06);
        overflow: hidden;
        margin-bottom: 22px;
    }

    .gst-report-page .gst-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 17px 20px;
        border-bottom: 1px solid #eaf0f7;
        background: linear-gradient(110deg, #fff, #f5f9ff);
    }

    .gst-report-page .gst-panel-title {
        display: flex;
        align-items: center;
        gap: 11px;
        margin: 0;
        color: #173b5b;
        font-size: 15px;
        font-weight: 800;
    }

    .gst-report-page .gst-panel-icon {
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

    .gst-report-page .gst-panel-subtitle {
        color: #8493a6;
        font-size: 11px;
        margin-top: 3px;
        font-weight: 500;
    }

    .gst-report-page .gst-panel-body {
        padding: 18px;
    }

    /* GST Tables */
    .gst-report-page .gst-table {
        width: 100%;
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .gst-report-page .gst-table thead th {
        background: #eaf3ff;
        color: #285478;
        border-top: 0;
        border-bottom: 1px solid #dce9f8;
        padding: 13px 15px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .4px;
        vertical-align: middle;
    }

    .gst-report-page .gst-table thead th:first-child {
        border-radius: 8px 0 0 0;
    }

    .gst-report-page .gst-table thead th:last-child {
        border-radius: 0 8px 0 0;
    }

    .gst-report-page .gst-table tbody td {
        color: #465c72;
        padding: 13px 15px;
        font-size: 12px;
        vertical-align: middle;
        border-top: 1px solid #edf1f6;
    }

    .gst-report-page .gst-table tbody tr {
        transition: background .2s ease;
    }

    .gst-report-page .gst-table tbody tr:hover {
        background: #f5f9ff;
    }

    .gst-report-page .gst-serial {
        width: 75px;
        color: #71869b !important;
        font-weight: 700;
    }

    .gst-report-page .gst-particular {
        color: #294d6d !important;
        font-weight: 600;
    }

    .gst-report-page .gst-amount {
        text-align: right;
        color: #1d4668 !important;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .gst-report-page .gst-negative {
        color: #c0392b !important;
    }

    .gst-report-page .gst-positive {
        color: #16834d !important;
    }

    .gst-report-page .gst-total-row {
        background: #f2f7ff;
    }

    .gst-report-page .gst-total-row td {
        color: #173b5b !important;
        font-weight: 800 !important;
        border-top: 1px solid #dce9f8 !important;
    }

    .gst-report-page .gst-sales-total {
        background: #f0faf4;
    }

    .gst-report-page .gst-return-total {
        background: #fff4f4;
    }

    /* Net GST Summary */
    .gst-report-page .gst-net-panel {
        border: 1px solid #dce9f8;
        border-radius: 15px;
        overflow: hidden;
        background: linear-gradient(135deg, #f4f9ff, #e8f2ff);
        box-shadow:
            0 7px 16px rgba(25, 55, 90, .07),
            inset 0 1px 2px rgba(255,255,255,.8);
    }

    .gst-report-page .gst-net-header {
        padding: 16px 20px;
        border-bottom: 1px solid #dce9f8;
        display: flex;
        align-items: center;
        gap: 11px;
        color: #173b5b;
        font-size: 15px;
        font-weight: 800;
    }

    .gst-report-page .gst-net-header i {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #d5e8ff;
        color: #1768c2;
    }

    .gst-report-page .gst-net-body {
        padding: 18px 20px;
    }

    .gst-report-page .gst-net-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 12px 0;
        border-bottom: 1px solid #dce8f5;
        color: #52677e;
        font-size: 13px;
        font-weight: 600;
    }

    .gst-report-page .gst-net-row:last-child {
        border-bottom: 0;
    }

    .gst-report-page .gst-net-value {
        color: #173b5b;
        font-weight: 800;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    .gst-report-page .gst-net-final {
        margin-top: 10px;
        padding: 16px;
        border-radius: 11px;
        background: #fff;
        box-shadow: 0 4px 10px rgba(30, 60, 90, .07);
    }

    .gst-report-page .gst-net-final .gst-net-row {
        padding: 0;
        border: 0;
        color: #173b5b;
        font-size: 15px;
        font-weight: 800;
    }

    .gst-report-page .gst-net-final .gst-net-value {
        font-size: 19px;
    }

    .gst-report-page .gst-net-final .gst-net-value.positive {
        color: #16834d;
    }

    .gst-report-page .gst-net-final .gst-net-value.negative {
        color: #c0392b;
    }

    @media(max-width: 767px) {
        .gst-report-page .gst-stat-value {
            font-size: 21px;
        }

        .gst-report-page .gst-panel-header {
            padding: 14px;
        }

        .gst-report-page .gst-panel-body {
            padding: 12px;
        }

        .gst-report-page .gst-export-btn {
            margin: 3px;
            padding: 8px 11px;
            font-size: 11px;
        }

        .gst-report-page .gst-table tbody td {
            padding: 11px;
        }

        .gst-report-page .gst-net-body {
            padding: 14px;
        }
    }
</style>

<div class="gst-report-page">

    {{-- GST Summary Cards --}}
    <div class="row mb-2">

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="gst-stat-card gst-blue">
                <div class="gst-stat-content">
                    <div class="gst-stat-top">
                        <div class="gst-stat-label">Taxable Sales</div>
                        <div class="gst-stat-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                    </div>
                    <div class="gst-stat-value">
                        ₹{{ number_format($totalSales, 2) }}
                    </div>
                    <div class="gst-stat-note">Total taxable sales amount</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="gst-stat-card gst-green">
                <div class="gst-stat-content">
                    <div class="gst-stat-top">
                        <div class="gst-stat-label">Total GST Collected</div>
                        <div class="gst-stat-icon">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                    </div>
                    <div class="gst-stat-value gst-positive">
                        ₹{{ number_format($totalGST, 2) }}
                    </div>
                    <div class="gst-stat-note">GST collected on sales</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="gst-stat-card gst-red">
                <div class="gst-stat-content">
                    <div class="gst-stat-top">
                        <div class="gst-stat-label">GST on Returns</div>
                        <div class="gst-stat-icon">
                            <i class="fas fa-undo-alt"></i>
                        </div>
                    </div>
                    <div class="gst-stat-value gst-negative">
                        ₹{{ number_format($returnGST, 2) }}
                    </div>
                    <div class="gst-stat-note">GST reversed on sales returns</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="gst-stat-card gst-purple">
                <div class="gst-stat-content">
                    <div class="gst-stat-top">
                        <div class="gst-stat-label">Net GST</div>
                        <div class="gst-stat-icon">
                            <i class="fas fa-calculator"></i>
                        </div>
                    </div>
                    <div class="gst-stat-value">
                        ₹{{ number_format($totalGST - $returnGST, 2) }}
                    </div>
                    <div class="gst-stat-note">GST after return adjustments</div>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection

@section('table_title', 'GST Summary Details')

@section('table_content')

<div class="gst-report-page">

    {{-- GST Collected on Sales --}}
    <div class="gst-panel">

        <div class="gst-panel-header">
            <div>
                <h5 class="gst-panel-title">
                    <span class="gst-panel-icon">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </span>
                    GST Collected on Sales
                </h5>
                <div class="gst-panel-subtitle">
                    Taxable sales and GST component breakdown
                </div>
            </div>
        </div>

        <div class="gst-panel-body">
            <div class="table-responsive">
                <table class="table gst-table">
                    <thead>
                        <tr>
                            <th>Sr. No.</th>
                            <th>GST Particulars</th>
                            <th class="text-right">Amount</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td class="gst-serial">1</td>
                            <td class="gst-particular">Taxable Sales</td>
                            <td class="gst-amount">
                                ₹{{ number_format($totalSales, 2) }}
                            </td>
                        </tr>

                        <tr>
                            <td class="gst-serial">2</td>
                            <td class="gst-particular">CGST Collected</td>
                            <td class="gst-amount">
                                ₹{{ number_format($cgst, 2) }}
                            </td>
                        </tr>

                        <tr>
                            <td class="gst-serial">3</td>
                            <td class="gst-particular">SGST Collected</td>
                            <td class="gst-amount">
                                ₹{{ number_format($sgst, 2) }}
                            </td>
                        </tr>

                        <tr>
                            <td class="gst-serial">4</td>
                            <td class="gst-particular">IGST Collected</td>
                            <td class="gst-amount">
                                ₹{{ number_format($igst, 2) }}
                            </td>
                        </tr>

                        <tr class="gst-total-row gst-sales-total">
                            <td class="gst-serial">5</td>
                            <td>Total GST Collected</td>
                            <td class="gst-amount gst-positive">
                                ₹{{ number_format($totalGST, 2) }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- GST on Sales Returns --}}
    <div class="gst-panel">

        <div class="gst-panel-header">
            <div>
                <h5 class="gst-panel-title">
                    <span class="gst-panel-icon">
                        <i class="fas fa-undo-alt"></i>
                    </span>
                    GST on Sales Returns
                </h5>
                <div class="gst-panel-subtitle">
                    GST component breakdown for returned sales
                </div>
            </div>
        </div>

        <div class="gst-panel-body">
            <div class="table-responsive">
                <table class="table gst-table">
                    <thead>
                        <tr>
                            <th>Sr. No.</th>
                            <th>Return GST Particulars</th>
                            <th class="text-right">Amount</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td class="gst-serial">1</td>
                            <td class="gst-particular">Return CGST</td>
                            <td class="gst-amount gst-negative">
                                ₹{{ number_format($returnCGST, 2) }}
                            </td>
                        </tr>

                        <tr>
                            <td class="gst-serial">2</td>
                            <td class="gst-particular">Return SGST</td>
                            <td class="gst-amount gst-negative">
                                ₹{{ number_format($returnSGST, 2) }}
                            </td>
                        </tr>

                        <tr>
                            <td class="gst-serial">3</td>
                            <td class="gst-particular">Return IGST</td>
                            <td class="gst-amount gst-negative">
                                ₹{{ number_format($returnIGST, 2) }}
                            </td>
                        </tr>

                        <tr class="gst-total-row gst-return-total">
                            <td class="gst-serial">4</td>
                            <td>Total GST on Returns</td>
                            <td class="gst-amount gst-negative">
                                ₹{{ number_format($returnGST, 2) }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- Net GST Summary --}}
    <div class="gst-net-panel">

        <div class="gst-net-header">
            <i class="fas fa-calculator"></i>
            Net GST Summary
        </div>

        <div class="gst-net-body">

            <div class="gst-net-row">
                <span>Total GST Collected</span>
                <span class="gst-net-value">
                    ₹{{ number_format($totalGST, 2) }}
                </span>
            </div>

            <div class="gst-net-row">
                <span>Less: GST on Sales Returns</span>
                <span class="gst-net-value gst-negative">
                    ₹{{ number_format($returnGST, 2) }}
                </span>
            </div>

            <div class="gst-net-final">
                <div class="gst-net-row">
                    <span>Net GST</span>
                    <span class="gst-net-value {{ ($totalGST - $returnGST) >= 0 ? 'positive' : 'negative' }}">
                        ₹{{ number_format($totalGST - $returnGST, 2) }}
                    </span>
                </div>
            </div>

        </div>
    </div>

</div>

@endsection
