
@extends('reports.layout')

@section('title', 'Customer Report')

@section('export_buttons')
<div class="customer-report-page">
    <div class="cr-export-group">
        <a href="{{ route('reports.customer.pdf', request()->only(['from_date', 'to_date'])) }}"
           class="cr-export-btn cr-pdf">
            <i class="fas fa-file-pdf"></i>
            <span>Export PDF</span>
        </a>

        <a href="{{ route('reports.customer.excel', request()->only(['from_date', 'to_date'])) }}"
           class="cr-export-btn cr-excel">
            <i class="fas fa-file-excel"></i>
            <span>Export Excel</span>
        </a>
    </div>
</div>
@endsection

@section('summary')

@php
    $pageDebit = $customers->getCollection()->sum(
        fn($customer) => $customer->ledgerEntries->sum('debit')
    );

    $pageCredit = $customers->getCollection()->sum(
        fn($customer) => $customer->ledgerEntries->sum('credit')
    );

    $pagePayments = $customers->getCollection()->sum(
        fn($customer) => $customer->payments->sum('amount')
    );
@endphp

<div class="customer-report-page">

    <style>
        .customer-report-page {
            --cr-blue: #1677f2;
            --cr-dark-blue: #075bba;
            --cr-navy: #082f52;
            --cr-muted: #718096;
            --cr-border: #e5edf7;
            font-family: 'Inter', sans-serif;
        }

        /* Export Buttons */
        .cr-export-group {
            display: flex;
            gap: 9px;
            flex-wrap: wrap;
        }

        .cr-export-btn {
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

        .cr-export-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 15px rgba(15, 55, 95, .2);
            color: #fff;
        }

        .cr-pdf {
            color: #fff;
            background: linear-gradient(135deg, #ef5350, #c62828);
        }

        .cr-excel {
            color: #fff;
            background: linear-gradient(135deg, #20a779, #08794f);
        }

        /* KPI Cards */
        .cr-stat-card {
            position: relative;
            min-height: 132px;
            padding: 20px;
            border-radius: 17px;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,.8);
            box-shadow:
                0 7px 18px rgba(30, 64, 110, .09),
                inset 0 1px 0 rgba(255,255,255,.85);
            transition: all .25s ease;
        }

        .cr-stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 13px 25px rgba(30, 64, 110, .15);
        }

        .cr-stat-card::before,
        .cr-stat-card::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,.25);
            pointer-events: none;
        }

        .cr-stat-card::before {
            width: 115px;
            height: 115px;
            right: -35px;
            top: -42px;
        }

        .cr-stat-card::after {
            width: 65px;
            height: 65px;
            right: 35px;
            bottom: -38px;
            background: rgba(255,255,255,.16);
        }

        .cr-stat-content {
            position: relative;
            z-index: 2;
        }

        .cr-stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .cr-stat-label {
            font-size: 12px;
            font-weight: 700;
            color: #53657c;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .cr-stat-icon {
            width: 39px;
            height: 39px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            box-shadow: 0 4px 9px rgba(30, 64, 110, .08);
        }

        .cr-stat-value {
            font-size: 25px;
            font-weight: 800;
            color: #183653;
            line-height: 1.2;
            letter-spacing: -.5px;
        }

        .cr-stat-note {
            font-size: 11px;
            color: #718096;
            margin-top: 6px;
            font-weight: 500;
        }

        .cr-blue {
            background: linear-gradient(135deg, #e8f3ff, #d5e9ff);
        }

        .cr-blue .cr-stat-icon {
            background: #c8e2ff;
            color: #1677f2;
        }

        .cr-green {
            background: linear-gradient(135deg, #e5f9ef, #cff2df);
        }

        .cr-green .cr-stat-icon {
            background: #c4eed7;
            color: #15945b;
        }

        .cr-orange {
            background: linear-gradient(135deg, #fff2df, #ffe5c1);
        }

        .cr-orange .cr-stat-icon {
            background: #ffdfb1;
            color: #dc861b;
        }

        .cr-purple {
            background: linear-gradient(135deg, #f1eaff, #e4d8ff);
        }

        .cr-purple .cr-stat-icon {
            background: #dfd0ff;
            color: #8055d8;
        }

        /* Table Panel */
        .cr-table-panel {
            background: #fff;
            border-radius: 17px;
            border: 1px solid #e7edf5;
            box-shadow: 0 7px 22px rgba(30, 64, 110, .07);
            overflow: hidden;
        }

        .cr-table-heading {
            padding: 19px 22px;
            border-bottom: 1px solid #eaf0f7;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .cr-table-heading h5 {
            margin: 0;
            font-size: 15px;
            font-weight: 800;
            color: #173b5b;
        }

        .cr-table-heading p {
            margin: 4px 0 0;
            color: #8997a9;
            font-size: 11px;
        }

        .cr-record-count {
            padding: 7px 12px;
            border-radius: 20px;
            background: #eaf3ff;
            color: #1677f2;
            font-size: 11px;
            font-weight: 700;
        }

        .cr-table-wrap {
            padding: 0 18px 12px;
        }

        .cr-table {
            margin-bottom: 0;
            min-width: 1250px;
            border-collapse: separate;
            border-spacing: 0;
        }

        .cr-table thead th {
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

        .cr-table tbody td {
            padding: 13px 12px;
            font-size: 12px;
            color: #526477;
            vertical-align: middle;
            border-top: 1px solid #edf1f6;
            white-space: nowrap;
        }

        .cr-table tbody tr {
            transition: background .2s ease;
        }

        .cr-table tbody tr:hover {
            background: #f5f9ff;
        }

        .cr-customer-name {
            color: #173f61;
            font-weight: 800;
        }

        .cr-customer-code {
            color: #1677f2;
            font-weight: 700;
            background: #edf5ff;
            padding: 5px 8px;
            border-radius: 6px;
            display: inline-block;
            font-size: 11px;
        }

        .cr-money {
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }

        .cr-debit {
            color: #d9534f !important;
        }

        .cr-credit {
            color: #15945b !important;
        }

        .cr-net-positive {
            color: #d9534f !important;
            background: #fff0ef;
            padding: 5px 8px;
            border-radius: 6px;
        }

        .cr-net-negative {
            color: #15945b !important;
            background: #eaf9f0;
            padding: 5px 8px;
            border-radius: 6px;
        }

        .cr-net-zero {
            color: #718096 !important;
        }

        .cr-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
        }

        .cr-status-active {
            color: #14834f;
            background: #e2f7eb;
        }

        .cr-status-inactive {
            color: #d04444;
            background: #ffebeb;
        }

        .cr-empty {
            padding: 45px 15px !important;
            text-align: center;
            color: #8997a9 !important;
        }

        .cr-empty i {
            display: block;
            font-size: 34px;
            color: #b7cce2;
            margin-bottom: 12px;
        }

        /* Pagination */
        .customer-report-page .pagination {
            margin: 15px 0 5px;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 4px;
        }

        .customer-report-page .page-link {
            border: 1px solid #e1eaf5;
            color: #28618d;
            border-radius: 7px !important;
            margin: 0 2px;
            font-size: 12px;
            font-weight: 600;
            padding: 7px 11px;
        }

        .customer-report-page .page-item.active .page-link {
            background: linear-gradient(135deg, #1677f2, #075bba);
            border-color: #1677f2;
            color: #fff;
            box-shadow: 0 3px 8px rgba(22, 119, 242, .22);
        }

        .customer-report-page .page-link:hover {
            background: #edf5ff;
            color: #075bba;
        }

        @media(max-width: 767px) {
            .cr-stat-value {
                font-size: 22px;
            }

            .cr-table-heading {
                padding: 15px;
            }

            .cr-table-wrap {
                padding: 0 10px 10px;
            }

            .cr-export-group {
                width: 100%;
            }

            .cr-export-btn {
                flex: 1;
            }
        }
    </style>

    <div class="row mb-2">

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="cr-stat-card cr-blue">
                <div class="cr-stat-content">
                    <div class="cr-stat-top">
                        <div class="cr-stat-label">Total Customers</div>
                        <div class="cr-stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                    <div class="cr-stat-value">
                        {{ number_format($totalCustomers) }}
                    </div>
                    <div class="cr-stat-note">Registered customers</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="cr-stat-card cr-orange">
                <div class="cr-stat-content">
                    <div class="cr-stat-top">
                        <div class="cr-stat-label">Period Debit</div>
                        <div class="cr-stat-icon">
                            <i class="fas fa-arrow-up"></i>
                        </div>
                    </div>
                    <div class="cr-stat-value">
                        ₹{{ number_format($pageDebit, 2) }}
                    </div>
                    <div class="cr-stat-note">Debit entries on current page</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="cr-stat-card cr-green">
                <div class="cr-stat-content">
                    <div class="cr-stat-top">
                        <div class="cr-stat-label">Period Credit</div>
                        <div class="cr-stat-icon">
                            <i class="fas fa-arrow-down"></i>
                        </div>
                    </div>
                    <div class="cr-stat-value">
                        ₹{{ number_format($pageCredit, 2) }}
                    </div>
                    <div class="cr-stat-note">Credit entries on current page</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="cr-stat-card cr-purple">
                <div class="cr-stat-content">
                    <div class="cr-stat-top">
                        <div class="cr-stat-label">Customer Payments</div>
                        <div class="cr-stat-icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>
                    <div class="cr-stat-value">
                        ₹{{ number_format($pagePayments, 2) }}
                    </div>
                    <div class="cr-stat-note">Payments on current page</div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@section('table_title', 'Customer Details')

@section('table_content')

<div class="customer-report-page">

    <div class="cr-table-panel">

        <div class="cr-table-heading">
            <div>
                <h5>
                    <i class="fas fa-address-book mr-2" style="color:#1677f2;"></i>
                    Customer Directory
                </h5>
                <p>Customer balances, ledger activity and payment details</p>
            </div>

            <div class="cr-record-count">
                <i class="fas fa-users mr-1"></i>
                {{ number_format($totalCustomers) }} Customers
            </div>
        </div>

        <div class="cr-table-wrap">
            <div class="table-responsive">
                <table class="table cr-table">
                    <thead>
                        <tr>
                            <th>Sr. No.</th>
                            <th>Customer Code</th>
                            <th>Customer Name</th>
                            <th>Phone</th>
                            <th>Customer Type</th>
                            <th>Opening Balance</th>
                            <th>Period Debit</th>
                            <th>Period Credit</th>
                            <th>Period Payments</th>
                            <th>Period Net</th>
                            <th>Credit Limit</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($customers as $customer)

                            @php
                                $debit = (float) $customer->ledgerEntries->sum('debit');
                                $credit = (float) $customer->ledgerEntries->sum('credit');
                                $payments = (float) $customer->payments->sum('amount');
                                $periodNet = $debit - $credit;
                            @endphp

                            <tr>
                                <td>{{ $customers->firstItem() + $loop->index }}</td>

                                <td>
                                    <span class="cr-customer-code">
                                        {{ $customer->customer_code ?? 'N/A' }}
                                    </span>
                                </td>

                                <td>
                                    <strong class="cr-customer-name">
                                        {{ $customer->name }}
                                    </strong>
                                </td>

                                <td>{{ $customer->phone ?? 'N/A' }}</td>

                                <td>
                                    {{ ucfirst($customer->customer_type ?? 'Regular') }}
                                </td>

                                <td class="cr-money">
                                    ₹{{ number_format((float) $customer->opening_balance, 2) }}
                                </td>

                                <td class="cr-money cr-debit">
                                    ₹{{ number_format($debit, 2) }}
                                </td>

                                <td class="cr-money cr-credit">
                                    ₹{{ number_format($credit, 2) }}
                                </td>

                                <td class="cr-money">
                                    ₹{{ number_format($payments, 2) }}
                                </td>

                                <td class="cr-money
                                    {{ $periodNet > 0 ? 'cr-net-positive' : ($periodNet < 0 ? 'cr-net-negative' : 'cr-net-zero') }}">
                                    ₹{{ number_format($periodNet, 2) }}
                                </td>

                                <td class="cr-money">
                                    ₹{{ number_format((float) $customer->credit_limit, 2) }}
                                </td>

                                <td>
                                    @if($customer->status)
                                        <span class="cr-status cr-status-active">
                                            <i class="fas fa-check-circle"></i> Active
                                        </span>
                                    @else
                                        <span class="cr-status cr-status-inactive">
                                            <i class="fas fa-times-circle"></i> Inactive
                                        </span>
                                    @endif
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="12" class="cr-empty">
                                    <i class="fas fa-users"></i>
                                    <strong>No customer records found.</strong>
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
                {{ $customers->links() }}
            </div>
        </div>

    </div>

</div>

@endsection
