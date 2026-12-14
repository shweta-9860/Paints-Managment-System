
@extends('reports.layout')

@section('title', 'Payment Report')

@section('export_buttons')
<div class="payment-report-page">
    <div class="pay-export-group">
        <a href="{{ route('reports.payment.pdf', request()->only(['from_date', 'to_date'])) }}"
           class="pay-export-btn pay-pdf">
            <i class="fas fa-file-pdf"></i>
            <span>Export PDF</span>
        </a>

        <a href="{{ route('reports.payment.excel', request()->only(['from_date', 'to_date'])) }}"
           class="pay-export-btn pay-excel">
            <i class="fas fa-file-excel"></i>
            <span>Export Excel</span>
        </a>
    </div>
</div>
@endsection

@section('summary')

@php
    $totalPayments =
        (float) $totalPOSPayments +
        (float) $totalCustomerPayments +
        (float) $totalSupplierPayments;
@endphp

<div class="payment-report-page">

    <style>
        .payment-report-page {
            --pay-blue: #1677f2;
            --pay-dark-blue: #075bba;
            font-family: 'Inter', sans-serif;
        }

        /* Export Buttons */
        .pay-export-group {
            display: flex;
            gap: 9px;
            flex-wrap: wrap;
        }

        .pay-export-btn {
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

        .pay-export-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 15px rgba(15, 55, 95, .2);
            color: #fff;
        }

        .pay-pdf {
            color: #fff;
            background: linear-gradient(135deg, #ef5350, #c62828);
        }

        .pay-excel {
            color: #fff;
            background: linear-gradient(135deg, #20a779, #08794f);
        }

        /* KPI Cards */
        .pay-stat-card {
            position: relative;
            min-height: 137px;
            padding: 20px;
            border-radius: 17px;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,.8);
            box-shadow:
                0 7px 18px rgba(30, 64, 110, .09),
                inset 0 1px 0 rgba(255,255,255,.85);
            transition: all .25s ease;
        }

        .pay-stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 13px 25px rgba(30, 64, 110, .15);
        }

        .pay-stat-card::before,
        .pay-stat-card::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,.25);
            pointer-events: none;
        }

        .pay-stat-card::before {
            width: 120px;
            height: 120px;
            right: -38px;
            top: -45px;
        }

        .pay-stat-card::after {
            width: 68px;
            height: 68px;
            right: 35px;
            bottom: -40px;
            background: rgba(255,255,255,.16);
        }

        .pay-stat-content {
            position: relative;
            z-index: 2;
        }

        .pay-stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .pay-stat-label {
            font-size: 11px;
            font-weight: 800;
            color: #53657c;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .pay-stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            box-shadow: 0 4px 9px rgba(30, 64, 110, .08);
        }

        .pay-stat-value {
            font-size: 25px;
            font-weight: 800;
            color: #183653;
            line-height: 1.2;
            letter-spacing: -.5px;
        }

        .pay-stat-note {
            font-size: 11px;
            color: #718096;
            margin-top: 6px;
            font-weight: 500;
        }

        .pay-blue {
            background: linear-gradient(135deg, #e8f3ff, #d5e9ff);
        }

        .pay-blue .pay-stat-icon {
            background: #c8e2ff;
            color: #1677f2;
        }

        .pay-green {
            background: linear-gradient(135deg, #e5f9ef, #cff2df);
        }

        .pay-green .pay-stat-icon {
            background: #c4eed7;
            color: #15945b;
        }

        .pay-orange {
            background: linear-gradient(135deg, #fff2df, #ffe5c1);
        }

        .pay-orange .pay-stat-icon {
            background: #ffdfb1;
            color: #dc861b;
        }

        .pay-purple {
            background: linear-gradient(135deg, #f1eaff, #e4d8ff);
        }

        .pay-purple .pay-stat-icon {
            background: #dfd0ff;
            color: #8055d8;
        }

        /* Payment Section Panels */
        .pay-section-panel {
            background: #fff;
            border-radius: 17px;
            border: 1px solid #e7edf5;
            box-shadow: 0 7px 22px rgba(30, 64, 110, .07);
            overflow: hidden;
            margin-bottom: 25px;
        }

        .pay-section-heading {
            padding: 18px 21px;
            border-bottom: 1px solid #eaf0f7;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .pay-heading-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .pay-heading-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .pay-heading-icon-blue {
            background: #e2efff;
            color: #1677f2;
        }

        .pay-heading-icon-green {
            background: #e2f7eb;
            color: #15945b;
        }

        .pay-heading-icon-orange {
            background: #fff0dc;
            color: #dc861b;
        }

        .pay-section-heading h5 {
            margin: 0;
            font-size: 14px;
            font-weight: 800;
            color: #173b5b;
        }

        .pay-section-heading p {
            margin: 4px 0 0;
            color: #8997a9;
            font-size: 11px;
        }

        .pay-count {
            padding: 7px 12px;
            border-radius: 20px;
            background: #eaf3ff;
            color: #1677f2;
            font-size: 11px;
            font-weight: 700;
        }

        .pay-table-wrap {
            padding: 0 18px 15px;
        }

        .pay-table {
            margin-bottom: 0;
            min-width: 950px;
            border-collapse: separate;
            border-spacing: 0;
        }

        .pay-table thead th {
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

        .pay-table tbody td {
            padding: 13px 12px;
            font-size: 12px;
            color: #526477;
            vertical-align: middle;
            border-top: 1px solid #edf1f6;
            white-space: nowrap;
        }

        .pay-table tbody tr {
            transition: background .2s ease;
        }

        .pay-table tbody tr:hover {
            background: #f5f9ff;
        }

        .pay-date {
            color: #536f8b;
            font-weight: 600;
        }

        .pay-document {
            color: #1677f2;
            font-weight: 800;
            background: #edf5ff;
            padding: 5px 8px;
            border-radius: 6px;
            display: inline-block;
            font-size: 11px;
        }

        .pay-party {
            color: #173f61;
            font-weight: 700;
        }

        .pay-mode {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 9px;
            border-radius: 7px;
            background: #f0f5fb;
            color: #526b84;
            font-size: 10px;
            font-weight: 700;
        }

        .pay-reference {
            color: #607d98;
            font-size: 11px;
        }

        .pay-amount {
            color: #15945b !important;
            font-weight: 800;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .pay-empty {
            padding: 35px 15px !important;
            text-align: center;
            color: #8997a9 !important;
        }

        .pay-empty i {
            display: block;
            font-size: 29px;
            color: #b7cce2;
            margin-bottom: 10px;
        }

        .pay-pagination {
            margin-top: 14px;
        }

        /* Pagination */
        .payment-report-page .pagination {
            margin: 10px 0 0;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 4px;
        }

        .payment-report-page .page-link {
            border: 1px solid #e1eaf5;
            color: #28618d;
            border-radius: 7px !important;
            margin: 0 2px;
            font-size: 12px;
            font-weight: 600;
            padding: 7px 11px;
        }

        .payment-report-page .page-item.active .page-link {
            background: linear-gradient(135deg, #1677f2, #075bba);
            border-color: #1677f2;
            color: #fff;
            box-shadow: 0 3px 8px rgba(22, 119, 242, .22);
        }

        .payment-report-page .page-link:hover {
            background: #edf5ff;
            color: #075bba;
        }

        @media(max-width: 767px) {
            .pay-stat-value {
                font-size: 22px;
            }

            .pay-section-heading {
                padding: 15px;
            }

            .pay-table-wrap {
                padding: 0 10px 12px;
            }

            .pay-export-group {
                width: 100%;
            }

            .pay-export-btn {
                flex: 1;
            }
        }
    </style>

    <div class="row mb-2">

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="pay-stat-card pay-blue">
                <div class="pay-stat-content">
                    <div class="pay-stat-top">
                        <div class="pay-stat-label">Total Payments</div>
                        <div class="pay-stat-icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>
                    <div class="pay-stat-value">
                        ₹{{ number_format($totalPayments, 2) }}
                    </div>
                    <div class="pay-stat-note">Combined payment collections</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="pay-stat-card pay-green">
                <div class="pay-stat-content">
                    <div class="pay-stat-top">
                        <div class="pay-stat-label">POS Payments</div>
                        <div class="pay-stat-icon">
                            <i class="fas fa-cash-register"></i>
                        </div>
                    </div>
                    <div class="pay-stat-value">
                        ₹{{ number_format($totalPOSPayments, 2) }}
                    </div>
                    <div class="pay-stat-note">Payments received through POS</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="pay-stat-card pay-orange">
                <div class="pay-stat-content">
                    <div class="pay-stat-top">
                        <div class="pay-stat-label">Customer Payments</div>
                        <div class="pay-stat-icon">
                            <i class="fas fa-user-check"></i>
                        </div>
                    </div>
                    <div class="pay-stat-value">
                        ₹{{ number_format($totalCustomerPayments, 2) }}
                    </div>
                    <div class="pay-stat-note">Customer ledger collections</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="pay-stat-card pay-purple">
                <div class="pay-stat-content">
                    <div class="pay-stat-top">
                        <div class="pay-stat-label">Supplier Payments</div>
                        <div class="pay-stat-icon">
                            <i class="fas fa-truck"></i>
                        </div>
                    </div>
                    <div class="pay-stat-value">
                        ₹{{ number_format($totalSupplierPayments, 2) }}
                    </div>
                    <div class="pay-stat-note">Payments made to suppliers</div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@section('table_title', 'Payment Details')

@section('table_content')

<div class="payment-report-page">

    {{-- POS PAYMENTS --}}
    <div class="pay-section-panel">

        <div class="pay-section-heading">
            <div class="pay-heading-left">
                <div class="pay-heading-icon pay-heading-icon-blue">
                    <i class="fas fa-cash-register"></i>
                </div>
                <div>
                    <h5>POS Payments</h5>
                    <p>Point of sale invoice payment transactions</p>
                </div>
            </div>

            <div class="pay-count">
                <i class="fas fa-receipt mr-1"></i>
                {{ number_format($posPayments->total()) }} Records
            </div>
        </div>

        <div class="pay-table-wrap">
            <div class="table-responsive">
                <table class="table pay-table">
                    <thead>
                        <tr>
                            <th>Sr. No.</th>
                            <th>Payment Date</th>
                            <th>Invoice Number</th>
                            <th>Customer</th>
                            <th>Payment Mode</th>
                            <th>Reference</th>
                            <th>Amount</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($posPayments as $payment)
                            <tr>
                                <td>{{ $posPayments->firstItem() + $loop->index }}</td>

                                <td class="pay-date">
                                    <i class="far fa-calendar-alt mr-1 text-muted"></i>
                                    {{ $payment->paid_at ? \Carbon\Carbon::parse($payment->paid_at)->format('d-m-Y h:i A') : 'N/A' }}
                                </td>

                                <td>
                                    <span class="pay-document">
                                        {{ $payment->bill->invoice_number ?? 'N/A' }}
                                    </span>
                                </td>

                                <td class="pay-party">
                                    {{ $payment->bill->customer->name ?? 'Walk-in Customer' }}
                                </td>

                                <td>
                                    <span class="pay-mode">
                                        <i class="fas fa-credit-card"></i>
                                        {{ ucfirst(str_replace('_', ' ', $payment->payment_method ?? 'N/A')) }}
                                    </span>
                                </td>

                                <td class="pay-reference">
                                    {{ $payment->transaction_reference ?? 'N/A' }}
                                </td>

                                <td class="pay-amount">
                                    ₹{{ number_format((float) $payment->amount, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="pay-empty">
                                    <i class="fas fa-cash-register"></i>
                                    <strong>No POS payments found.</strong>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pay-pagination">
                {{ $posPayments->links() }}
            </div>
        </div>
    </div>

    {{-- CUSTOMER PAYMENTS --}}
    <div class="pay-section-panel">

        <div class="pay-section-heading">
            <div class="pay-heading-left">
                <div class="pay-heading-icon pay-heading-icon-green">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <h5>Customer Payments</h5>
                    <p>Customer receipts and payment collections</p>
                </div>
            </div>

            <div class="pay-count">
                <i class="fas fa-receipt mr-1"></i>
                {{ number_format($customerPayments->total()) }} Records
            </div>
        </div>

        <div class="pay-table-wrap">
            <div class="table-responsive">
                <table class="table pay-table">
                    <thead>
                        <tr>
                            <th>Sr. No.</th>
                            <th>Payment Date</th>
                            <th>Receipt Number</th>
                            <th>Customer</th>
                            <th>Payment Method</th>
                            <th>Reference</th>
                            <th>Amount</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($customerPayments as $payment)
                            <tr>
                                <td>{{ $customerPayments->firstItem() + $loop->index }}</td>

                                <td class="pay-date">
                                    <i class="far fa-calendar-alt mr-1 text-muted"></i>
                                    {{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('d-m-Y') : 'N/A' }}
                                </td>

                                <td>
                                    <span class="pay-document">
                                        {{ $payment->receipt_number ?? 'N/A' }}
                                    </span>
                                </td>

                                <td class="pay-party">
                                    {{ $payment->customer->name ?? 'N/A' }}
                                </td>

                                <td>
                                    <span class="pay-mode">
                                        <i class="fas fa-credit-card"></i>
                                        {{ ucfirst(str_replace('_', ' ', $payment->payment_method ?? 'N/A')) }}
                                    </span>
                                </td>

                                <td class="pay-reference">
                                    {{ $payment->transaction_reference ?? 'N/A' }}
                                </td>

                                <td class="pay-amount">
                                    ₹{{ number_format((float) $payment->amount, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="pay-empty">
                                    <i class="fas fa-user"></i>
                                    <strong>No customer payments found.</strong>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pay-pagination">
                {{ $customerPayments->links() }}
            </div>
        </div>
    </div>

    {{-- SUPPLIER PAYMENTS --}}
    <div class="pay-section-panel">

        <div class="pay-section-heading">
            <div class="pay-heading-left">
                <div class="pay-heading-icon pay-heading-icon-orange">
                    <i class="fas fa-truck"></i>
                </div>
                <div>
                    <h5>Supplier Payments</h5>
                    <p>Supplier payment and settlement transactions</p>
                </div>
            </div>

            <div class="pay-count">
                <i class="fas fa-receipt mr-1"></i>
                {{ number_format($supplierPayments->total()) }} Records
            </div>
        </div>

        <div class="pay-table-wrap">
            <div class="table-responsive">
                <table class="table pay-table">
                    <thead>
                        <tr>
                            <th>Sr. No.</th>
                            <th>Payment Date</th>
                            <th>Payment Number</th>
                            <th>Supplier</th>
                            <th>Payment Mode</th>
                            <th>Reference</th>
                            <th>Amount</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($supplierPayments as $payment)
                            <tr>
                                <td>{{ $supplierPayments->firstItem() + $loop->index }}</td>

                                <td class="pay-date">
                                    <i class="far fa-calendar-alt mr-1 text-muted"></i>
                                    {{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('d-m-Y') : 'N/A' }}
                                </td>

                                <td>
                                    <span class="pay-document">
                                        {{ $payment->payment_number ?? 'N/A' }}
                                    </span>
                                </td>

                                <td class="pay-party">
                                    {{ $payment->supplier->supplier_name ?? 'N/A' }}
                                </td>

                                <td>
                                    <span class="pay-mode">
                                        <i class="fas fa-credit-card"></i>
                                        {{ ucfirst(str_replace('_', ' ', $payment->payment_mode ?? 'N/A')) }}
                                    </span>
                                </td>

                                <td class="pay-reference">
                                    {{ $payment->reference_no ?? 'N/A' }}
                                </td>

                                <td class="pay-amount">
                                    ₹{{ number_format((float) $payment->amount, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="pay-empty">
                                    <i class="fas fa-truck"></i>
                                    <strong>No supplier payments found.</strong>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pay-pagination">
                {{ $supplierPayments->links() }}
            </div>
        </div>
    </div>

</div>

@endsection
