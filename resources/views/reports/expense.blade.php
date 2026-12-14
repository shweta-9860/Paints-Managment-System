
@extends('reports.layout')

@section('title', 'Expense Report')

@section('export_buttons')
<div class="expense-report-page">
    <div class="er-export-group">
        <a href="{{ route('reports.expense.pdf', request()->only(['from_date', 'to_date'])) }}"
           class="er-export-btn er-pdf">
            <i class="fas fa-file-pdf"></i>
            <span>Export PDF</span>
        </a>

        <a href="{{ route('reports.expense.excel', request()->only(['from_date', 'to_date'])) }}"
           class="er-export-btn er-excel">
            <i class="fas fa-file-excel"></i>
            <span>Export Excel</span>
        </a>
    </div>
</div>
@endsection

@section('summary')

<div class="expense-report-page">

    <style>
        .expense-report-page {
            --er-blue: #1677f2;
            --er-dark-blue: #075bba;
            font-family: 'Inter', sans-serif;
        }

        /* Export Buttons */
        .er-export-group {
            display: flex;
            gap: 9px;
            flex-wrap: wrap;
        }

        .er-export-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 16px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none !important;
            transition: all .25s ease;
            box-shadow: 0 4px 10px rgba(15, 55, 95, .14);
        }

        .er-export-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 15px rgba(15, 55, 95, .2);
            color: #fff;
        }

        .er-pdf {
            color: #fff;
            background: linear-gradient(135deg, #ef5350, #c62828);
        }

        .er-excel {
            color: #fff;
            background: linear-gradient(135deg, #20a779, #08794f);
        }

        /* KPI Cards */
        .er-stat-card {
            position: relative;
            min-height: 140px;
            padding: 21px;
            border-radius: 17px;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,.8);
            box-shadow:
                0 7px 18px rgba(30, 64, 110, .09),
                inset 0 1px 0 rgba(255,255,255,.85);
            transition: all .25s ease;
        }

        .er-stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 13px 25px rgba(30, 64, 110, .15);
        }

        .er-stat-card::before,
        .er-stat-card::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,.25);
            pointer-events: none;
        }

        .er-stat-card::before {
            width: 120px;
            height: 120px;
            right: -38px;
            top: -45px;
        }

        .er-stat-card::after {
            width: 68px;
            height: 68px;
            right: 35px;
            bottom: -40px;
            background: rgba(255,255,255,.16);
        }

        .er-stat-content {
            position: relative;
            z-index: 2;
        }

        .er-stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .er-stat-label {
            font-size: 12px;
            font-weight: 700;
            color: #53657c;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .er-stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            box-shadow: 0 4px 9px rgba(30, 64, 110, .08);
        }

        .er-stat-value {
            font-size: 27px;
            font-weight: 800;
            color: #183653;
            line-height: 1.2;
            letter-spacing: -.5px;
        }

        .er-stat-note {
            font-size: 11px;
            color: #718096;
            margin-top: 7px;
            font-weight: 500;
        }

        .er-blue {
            background: linear-gradient(135deg, #e8f3ff, #d5e9ff);
        }

        .er-blue .er-stat-icon {
            background: #c8e2ff;
            color: #1677f2;
        }

        .er-orange {
            background: linear-gradient(135deg, #fff2df, #ffe5c1);
        }

        .er-orange .er-stat-icon {
            background: #ffdfb1;
            color: #dc861b;
        }

        .er-purple {
            background: linear-gradient(135deg, #f1eaff, #e4d8ff);
        }

        .er-purple .er-stat-icon {
            background: #dfd0ff;
            color: #8055d8;
        }

        /* Table Panel */
        .er-table-panel {
            background: #fff;
            border-radius: 17px;
            border: 1px solid #e7edf5;
            box-shadow: 0 7px 22px rgba(30, 64, 110, .07);
            overflow: hidden;
        }

        .er-table-heading {
            padding: 19px 22px;
            border-bottom: 1px solid #eaf0f7;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .er-table-heading h5 {
            margin: 0;
            font-size: 15px;
            font-weight: 800;
            color: #173b5b;
        }

        .er-table-heading p {
            margin: 4px 0 0;
            color: #8997a9;
            font-size: 11px;
        }

        .er-record-count {
            padding: 7px 12px;
            border-radius: 20px;
            background: #eaf3ff;
            color: #1677f2;
            font-size: 11px;
            font-weight: 700;
        }

        .er-table-wrap {
            padding: 0 18px 12px;
        }

        .er-table {
            margin-bottom: 0;
            min-width: 1100px;
            border-collapse: separate;
            border-spacing: 0;
        }

        .er-table thead th {
            background: #edf5ff;
            color: #315675;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .45px;
            padding: 14px 12px;
            border-top: 0;
            border-bottom: 1px solid #dce9f7;
            white-space: nowrap;
            vertical-align: middle;
        }

        .er-table tbody td {
            padding: 13px 12px;
            font-size: 12px;
            color: #526477;
            vertical-align: middle;
            border-top: 1px solid #edf1f6;
        }

        .er-table tbody tr {
            transition: background .2s ease;
        }

        .er-table tbody tr:hover {
            background: #f5f9ff;
        }

        .er-date {
            color: #536f8b;
            font-weight: 600;
            white-space: nowrap;
        }

        .er-title {
            color: #173f61;
            font-weight: 800;
        }

        .er-category {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 7px;
            background: #edf5ff;
            color: #28618d;
            font-size: 11px;
            font-weight: 700;
        }

        .er-amount {
            color: #d9534f !important;
            font-weight: 800;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .er-payment {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 9px;
            border-radius: 7px;
            background: #f0f5fb;
            color: #526b84;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .er-reference {
            color: #607d98;
            font-size: 11px;
        }

        .er-created-by {
            color: #315675;
            font-weight: 600;
        }

        .er-notes {
            color: #718096;
            max-width: 190px;
            min-width: 120px;
            font-size: 11px;
            line-height: 1.5;
            white-space: normal;
            overflow-wrap: anywhere;
        }

        .er-empty {
            padding: 45px 15px !important;
            text-align: center;
            color: #8997a9 !important;
        }

        .er-empty i {
            display: block;
            font-size: 34px;
            color: #b7cce2;
            margin-bottom: 12px;
        }

        /* Pagination */
        .expense-report-page .pagination {
            margin: 15px 0 5px;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 4px;
        }

        .expense-report-page .page-link {
            border: 1px solid #e1eaf5;
            color: #28618d;
            border-radius: 7px !important;
            margin: 0 2px;
            font-size: 12px;
            font-weight: 600;
            padding: 7px 11px;
        }

        .expense-report-page .page-item.active .page-link {
            background: linear-gradient(135deg, #1677f2, #075bba);
            border-color: #1677f2;
            color: #fff;
            box-shadow: 0 3px 8px rgba(22, 119, 242, .22);
        }

        .expense-report-page .page-link:hover {
            background: #edf5ff;
            color: #075bba;
        }

        @media(max-width: 767px) {
            .er-stat-value {
                font-size: 23px;
            }

            .er-table-heading {
                padding: 15px;
            }

            .er-table-wrap {
                padding: 0 10px 10px;
            }

            .er-export-group {
                width: 100%;
            }

            .er-export-btn {
                flex: 1;
            }
        }
    </style>

    <div class="row mb-2">

        <div class="col-xl-4 col-md-6 mb-3">
            <div class="er-stat-card er-blue">
                <div class="er-stat-content">
                    <div class="er-stat-top">
                        <div class="er-stat-label">Total Expenses</div>
                        <div class="er-stat-icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>

                    <div class="er-stat-value">
                        ₹{{ number_format($totalExpenses, 2) }}
                    </div>

                    <div class="er-stat-note">Total expense amount for selected period</div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-3">
            <div class="er-stat-card er-orange">
                <div class="er-stat-content">
                    <div class="er-stat-top">
                        <div class="er-stat-label">Total Entries</div>
                        <div class="er-stat-icon">
                            <i class="fas fa-receipt"></i>
                        </div>
                    </div>

                    <div class="er-stat-value">
                        {{ number_format($totalEntries) }}
                    </div>

                    <div class="er-stat-note">Number of recorded expenses</div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-3">
            <div class="er-stat-card er-purple">
                <div class="er-stat-content">
                    <div class="er-stat-top">
                        <div class="er-stat-label">Average Expense</div>
                        <div class="er-stat-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>

                    <div class="er-stat-value">
                        ₹{{ number_format($totalEntries > 0 ? $totalExpenses / $totalEntries : 0, 2) }}
                    </div>

                    <div class="er-stat-note">Average amount per expense entry</div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@section('table_title', 'Expense Details')

@section('table_content')

<div class="expense-report-page">

    <div class="er-table-panel">

        <div class="er-table-heading">
            <div>
                <h5>
                    <i class="fas fa-file-invoice-dollar mr-2" style="color:#1677f2;"></i>
                    Expense Directory
                </h5>
                <p>Expense transactions, categories and payment information</p>
            </div>

            <div class="er-record-count">
                <i class="fas fa-receipt mr-1"></i>
                {{ number_format($totalEntries) }} Entries
            </div>
        </div>

        <div class="er-table-wrap">
            <div class="table-responsive">
                <table class="table er-table">

                    <thead>
                        <tr>
                            <th>Sr. No.</th>
                            <th>Expense Date</th>
                            <th>Expense Title</th>
                            <th>Category</th>
                            <th>Amount</th>
                            <th>Payment Mode</th>
                            <th>Payment Reference</th>
                            <th>Created By</th>
                            <th>Notes</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($expenses as $expense)

                            <tr>
                                <td>
                                    {{ $expenses->firstItem() + $loop->index }}
                                </td>

                                <td class="er-date">
                                    <i class="far fa-calendar-alt mr-1 text-muted"></i>
                                    {{ $expense->expense_date
                                        ? \Carbon\Carbon::parse($expense->expense_date)->format('d-m-Y')
                                        : 'N/A' }}
                                </td>

                                <td>
                                    <strong class="er-title">
                                        {{ $expense->title }}
                                    </strong>
                                </td>

                                <td>
                                    <span class="er-category">
                                        <i class="fas fa-tag mr-1"></i>
                                        {{ $expense->category->name ?? 'Uncategorized' }}
                                    </span>
                                </td>

                                <td class="er-amount">
                                    ₹{{ number_format((float) $expense->amount, 2) }}
                                </td>

                                <td>
                                    <span class="er-payment">
                                        <i class="fas fa-credit-card"></i>
                                        {{ ucfirst(str_replace('_', ' ', $expense->payment_mode ?? 'N/A')) }}
                                    </span>
                                </td>

                                <td class="er-reference">
                                    {{ $expense->payment_reference ?? 'N/A' }}
                                </td>

                                <td class="er-created-by">
                                    <i class="fas fa-user-circle mr-1 text-muted"></i>
                                    {{ $expense->createdBy->name ?? 'N/A' }}
                                </td>

                                <td class="er-notes">
                                    {{ $expense->notes ?? 'N/A' }}
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="9" class="er-empty">
                                    <i class="fas fa-receipt"></i>
                                    <strong>No expense records found for this period.</strong>
                                    <div class="small mt-1">
                                        Try changing the selected date range.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $expenses->links() }}
            </div>
        </div>

    </div>

</div>

@endsection
