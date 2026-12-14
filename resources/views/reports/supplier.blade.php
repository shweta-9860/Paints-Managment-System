
@extends('reports.layout')

@section('title', 'Supplier Report')

@section('export_buttons')
<div class="supplier-report-page">
    <div class="sp-export-group">
        <a href="{{ route('reports.supplier.pdf', request()->only(['from_date', 'to_date'])) }}"
           class="sp-export-btn sp-pdf">
            <i class="fas fa-file-pdf"></i>
            <span>Export PDF</span>
        </a>

        <a href="{{ route('reports.supplier.excel', request()->only(['from_date', 'to_date'])) }}"
           class="sp-export-btn sp-excel">
            <i class="fas fa-file-excel"></i>
            <span>Export Excel</span>
        </a>
    </div>
</div>
@endsection

@section('summary')

@php
    $pageDebit = $suppliers->getCollection()->sum(
        fn($supplier) => $supplier->ledgerEntries->sum('debit')
    );

    $pageCredit = $suppliers->getCollection()->sum(
        fn($supplier) => $supplier->ledgerEntries->sum('credit')
    );

    $pagePayments = $suppliers->getCollection()->sum(
        fn($supplier) => $supplier->payments->sum('amount')
    );
@endphp

<div class="supplier-report-page">

    <style>
        .supplier-report-page {
            --sp-blue: #1677f2;
            --sp-dark-blue: #075bba;
            --sp-muted: #718096;
            font-family: 'Inter', sans-serif;
        }

        /* Export Buttons */
        .sp-export-group {
            display: flex;
            gap: 9px;
            flex-wrap: wrap;
        }

        .sp-export-btn {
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

        .sp-export-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 15px rgba(15, 55, 95, .2);
            color: #fff;
        }

        .sp-pdf {
            color: #fff;
            background: linear-gradient(135deg, #ef5350, #c62828);
        }

        .sp-excel {
            color: #fff;
            background: linear-gradient(135deg, #20a779, #08794f);
        }

        /* KPI Cards */
        .sp-stat-card {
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

        .sp-stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 13px 25px rgba(30, 64, 110, .15);
        }

        .sp-stat-card::before,
        .sp-stat-card::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,.25);
            pointer-events: none;
        }

        .sp-stat-card::before {
            width: 115px;
            height: 115px;
            right: -35px;
            top: -42px;
        }

        .sp-stat-card::after {
            width: 65px;
            height: 65px;
            right: 35px;
            bottom: -38px;
            background: rgba(255,255,255,.16);
        }

        .sp-stat-content {
            position: relative;
            z-index: 2;
        }

        .sp-stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .sp-stat-label {
            font-size: 12px;
            font-weight: 700;
            color: #53657c;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .sp-stat-icon {
            width: 39px;
            height: 39px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            box-shadow: 0 4px 9px rgba(30, 64, 110, .08);
        }

        .sp-stat-value {
            font-size: 25px;
            font-weight: 800;
            color: #183653;
            line-height: 1.2;
            letter-spacing: -.5px;
        }

        .sp-stat-note {
            font-size: 11px;
            color: #718096;
            margin-top: 6px;
            font-weight: 500;
        }

        .sp-blue {
            background: linear-gradient(135deg, #e8f3ff, #d5e9ff);
        }

        .sp-blue .sp-stat-icon {
            background: #c8e2ff;
            color: #1677f2;
        }

        .sp-green {
            background: linear-gradient(135deg, #e5f9ef, #cff2df);
        }

        .sp-green .sp-stat-icon {
            background: #c4eed7;
            color: #15945b;
        }

        .sp-orange {
            background: linear-gradient(135deg, #fff2df, #ffe5c1);
        }

        .sp-orange .sp-stat-icon {
            background: #ffdfb1;
            color: #dc861b;
        }

        .sp-purple {
            background: linear-gradient(135deg, #f1eaff, #e4d8ff);
        }

        .sp-purple .sp-stat-icon {
            background: #dfd0ff;
            color: #8055d8;
        }

        /* Table Panel */
        .sp-table-panel {
            background: #fff;
            border-radius: 17px;
            border: 1px solid #e7edf5;
            box-shadow: 0 7px 22px rgba(30, 64, 110, .07);
            overflow: hidden;
        }

        .sp-table-heading {
            padding: 19px 22px;
            border-bottom: 1px solid #eaf0f7;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .sp-table-heading h5 {
            margin: 0;
            font-size: 15px;
            font-weight: 800;
            color: #173b5b;
        }

        .sp-table-heading p {
            margin: 4px 0 0;
            color: #8997a9;
            font-size: 11px;
        }

        .sp-record-count {
            padding: 7px 12px;
            border-radius: 20px;
            background: #eaf3ff;
            color: #1677f2;
            font-size: 11px;
            font-weight: 700;
        }

        .sp-table-wrap {
            padding: 0 18px 12px;
        }

        .sp-table {
            margin-bottom: 0;
            min-width: 1250px;
            border-collapse: separate;
            border-spacing: 0;
        }

        .sp-table thead th {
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

        .sp-table tbody td {
            padding: 13px 12px;
            font-size: 12px;
            color: #526477;
            vertical-align: middle;
            border-top: 1px solid #edf1f6;
            white-space: nowrap;
        }

        .sp-table tbody tr {
            transition: background .2s ease;
        }

        .sp-table tbody tr:hover {
            background: #f5f9ff;
        }

        .sp-supplier-name {
            color: #173f61;
            font-weight: 800;
        }

        .sp-supplier-code {
            color: #1677f2;
            font-weight: 700;
            background: #edf5ff;
            padding: 5px 8px;
            border-radius: 6px;
            display: inline-block;
            font-size: 11px;
        }

        .sp-gstin {
            font-family: monospace;
            font-size: 11px;
            color: #526b84;
        }

        .sp-opening-type {
            display: inline-block;
            margin-left: 4px;
            padding: 4px 7px;
            border-radius: 6px;
            background: #f0f5fb;
            color: #56718c;
            font-size: 10px;
            font-weight: 700;
        }

        .sp-money {
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }

        .sp-debit {
            color: #d9534f !important;
        }

        .sp-credit {
            color: #15945b !important;
        }

        .sp-net-positive {
            color: #d9534f !important;
            background: #fff0ef;
            padding: 5px 8px;
            border-radius: 6px;
        }

        .sp-net-negative {
            color: #15945b !important;
            background: #eaf9f0;
            padding: 5px 8px;
            border-radius: 6px;
        }

        .sp-net-zero {
            color: #718096 !important;
        }

        .sp-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
        }

        .sp-status-active {
            color: #14834f;
            background: #e2f7eb;
        }

        .sp-status-inactive {
            color: #d04444;
            background: #ffebeb;
        }

        .sp-empty {
            padding: 45px 15px !important;
            text-align: center;
            color: #8997a9 !important;
        }

        .sp-empty i {
            display: block;
            font-size: 34px;
            color: #b7cce2;
            margin-bottom: 12px;
        }

        /* Pagination */
        .supplier-report-page .pagination {
            margin: 15px 0 5px;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 4px;
        }

        .supplier-report-page .page-link {
            border: 1px solid #e1eaf5;
            color: #28618d;
            border-radius: 7px !important;
            margin: 0 2px;
            font-size: 12px;
            font-weight: 600;
            padding: 7px 11px;
        }

        .supplier-report-page .page-item.active .page-link {
            background: linear-gradient(135deg, #1677f2, #075bba);
            border-color: #1677f2;
            color: #fff;
            box-shadow: 0 3px 8px rgba(22, 119, 242, .22);
        }

        .supplier-report-page .page-link:hover {
            background: #edf5ff;
            color: #075bba;
        }

        @media(max-width: 767px) {
            .sp-stat-value {
                font-size: 22px;
            }

            .sp-table-heading {
                padding: 15px;
            }

            .sp-table-wrap {
                padding: 0 10px 10px;
            }

            .sp-export-group {
                width: 100%;
            }

            .sp-export-btn {
                flex: 1;
            }
        }
    </style>

    <div class="row mb-2">

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="sp-stat-card sp-blue">
                <div class="sp-stat-content">
                    <div class="sp-stat-top">
                        <div class="sp-stat-label">Total Suppliers</div>
                        <div class="sp-stat-icon">
                            <i class="fas fa-truck"></i>
                        </div>
                    </div>
                    <div class="sp-stat-value">
                        {{ number_format($totalSuppliers) }}
                    </div>
                    <div class="sp-stat-note">Registered suppliers</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="sp-stat-card sp-orange">
                <div class="sp-stat-content">
                    <div class="sp-stat-top">
                        <div class="sp-stat-label">Period Debit</div>
                        <div class="sp-stat-icon">
                            <i class="fas fa-arrow-up"></i>
                        </div>
                    </div>
                    <div class="sp-stat-value">
                        ₹{{ number_format($pageDebit, 2) }}
                    </div>
                    <div class="sp-stat-note">Debit entries on current page</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="sp-stat-card sp-green">
                <div class="sp-stat-content">
                    <div class="sp-stat-top">
                        <div class="sp-stat-label">Period Credit</div>
                        <div class="sp-stat-icon">
                            <i class="fas fa-arrow-down"></i>
                        </div>
                    </div>
                    <div class="sp-stat-value">
                        ₹{{ number_format($pageCredit, 2) }}
                    </div>
                    <div class="sp-stat-note">Credit entries on current page</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="sp-stat-card sp-purple">
                <div class="sp-stat-content">
                    <div class="sp-stat-top">
                        <div class="sp-stat-label">Supplier Payments</div>
                        <div class="sp-stat-icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>
                    <div class="sp-stat-value">
                        ₹{{ number_format($pagePayments, 2) }}
                    </div>
                    <div class="sp-stat-note">Payments on current page</div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@section('table_title', 'Supplier Details')

@section('table_content')

<div class="supplier-report-page">

    <div class="sp-table-panel">

        <div class="sp-table-heading">
            <div>
                <h5>
                    <i class="fas fa-truck-loading mr-2" style="color:#1677f2;"></i>
                    Supplier Directory
                </h5>
                <p>Supplier balances, ledger activity and payment details</p>
            </div>

            <div class="sp-record-count">
                <i class="fas fa-truck mr-1"></i>
                {{ number_format($totalSuppliers) }} Suppliers
            </div>
        </div>

        <div class="sp-table-wrap">
            <div class="table-responsive">
                <table class="table sp-table">
                    <thead>
                        <tr>
                            <th>Sr. No.</th>
                            <th>Supplier Code</th>
                            <th>Supplier Name</th>
                            <th>Contact Person</th>
                            <th>Phone</th>
                            <th>GSTIN</th>
                            <th>Opening Balance</th>
                            <th>Period Debit</th>
                            <th>Period Credit</th>
                            <th>Period Payments</th>
                            <th>Period Net</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($suppliers as $supplier)

                            @php
                                $debit = (float) $supplier->ledgerEntries->sum('debit');
                                $credit = (float) $supplier->ledgerEntries->sum('credit');
                                $payments = (float) $supplier->payments->sum('amount');
                                $periodNet = $credit - $debit;
                            @endphp

                            <tr>
                                <td>{{ $suppliers->firstItem() + $loop->index }}</td>

                                <td>
                                    <span class="sp-supplier-code">
                                        {{ $supplier->supplier_code ?? 'N/A' }}
                                    </span>
                                </td>

                                <td>
                                    <strong class="sp-supplier-name">
                                        {{ $supplier->supplier_name }}
                                    </strong>
                                </td>

                                <td>{{ $supplier->contact_person ?? 'N/A' }}</td>

                                <td>{{ $supplier->phone ?? 'N/A' }}</td>

                                <td>
                                    <span class="sp-gstin">
                                        {{ $supplier->gstin ?? 'N/A' }}
                                    </span>
                                </td>

                                <td class="sp-money">
                                    ₹{{ number_format((float) $supplier->opening_balance, 2) }}
                                    <span class="sp-opening-type">
                                        {{ ucfirst($supplier->opening_balance_type ?? 'N/A') }}
                                    </span>
                                </td>

                                <td class="sp-money sp-debit">
                                    ₹{{ number_format($debit, 2) }}
                                </td>

                                <td class="sp-money sp-credit">
                                    ₹{{ number_format($credit, 2) }}
                                </td>

                                <td class="sp-money">
                                    ₹{{ number_format($payments, 2) }}
                                </td>

                                <td class="sp-money
                                    {{ $periodNet > 0 ? 'sp-net-positive' : ($periodNet < 0 ? 'sp-net-negative' : 'sp-net-zero') }}">
                                    ₹{{ number_format($periodNet, 2) }}
                                </td>

                                <td>
                                    @if($supplier->is_active)
                                        <span class="sp-status sp-status-active">
                                            <i class="fas fa-check-circle"></i> Active
                                        </span>
                                    @else
                                        <span class="sp-status sp-status-inactive">
                                            <i class="fas fa-times-circle"></i> Inactive
                                        </span>
                                    @endif
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="12" class="sp-empty">
                                    <i class="fas fa-truck"></i>
                                    <strong>No supplier records found.</strong>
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
                {{ $suppliers->links() }}
            </div>
        </div>

    </div>

</div>

@endsection
