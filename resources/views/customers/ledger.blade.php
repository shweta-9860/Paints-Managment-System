@extends('layouts.app')

@section('title', 'Customer Ledger')
@section('page_title', 'Customer Ledger')
@section('page_subtitle', 'Customer account transactions and balances')

@section('content')

<style>
    .customer-ledger-page {
        --cl-ink: #13112b;
        --cl-muted: #5c647d;
        --cl-cyan: #06b6d4;
        --cl-violet: #7c3aed;
        --cl-magenta: #ec4899;
        --cl-emerald: #10b981;
        --cl-cobalt: #2563eb;
        --cl-border: #dde4ff;
        color: var(--cl-ink);
        font-family: 'DM Sans', 'Manrope', sans-serif;
        padding: 8px 5px 30px;
    }

    .customer-ledger-page * {
        box-sizing: border-box;
    }

    /* 3D TACTILE STUDIO HERO HEADER */
    .customer-ledger-page .ledger-hero {
        position: relative;
        overflow: hidden;
        padding: 26px 28px;
        margin-bottom: 22px;
        border-radius: 24px;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
        color: #fff;
    }

    .customer-ledger-page .ledger-hero:before {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        right: 115px;
        top: -120px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
        pointer-events: none;
    }

    .customer-ledger-page .ledger-hero:after {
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

    .customer-ledger-page .ledger-hero-content {
        position: relative;
        z-index: 2;
    }

    .customer-ledger-page .ledger-hero-icon {
        width: 56px;
        height: 56px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-right: 15px;
        border-radius: 17px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #fff;
        font-size: 21px;
        box-shadow:
            0 12px 24px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .customer-ledger-page .ledger-hero h4 {
        font-family: 'Manrope', sans-serif;
        color: #fff;
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.35px;
        margin: 0 0 6px;
    }

    .customer-ledger-page .ledger-hero p {
        color: #cbd5e1;
        font-size: 12px;
        margin: 0 0 4px;
    }

    .customer-ledger-page .ledger-hero .ledger-customer-meta {
        color: #94a3b8;
        font-size: 11px;
        margin-top: 6px;
    }

    .customer-ledger-page .ledger-actions {
        display: flex;
        gap: 9px;
        flex-wrap: wrap;
        position: relative;
        z-index: 3;
    }

    .customer-ledger-page .ledger-actions .btn {
        border-radius: 13px;
        padding: 10px 16px;
        font-size: 11.5px;
        font-weight: 800;
        text-decoration: none !important;
        transition: all 0.22s ease;
    }

    /* BUTTONS */
    .customer-ledger-page .btn-studio {
        color: #fff !important;
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        border: 1px solid rgba(255, 255, 255, 0.28);
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    }

    .customer-ledger-page .btn-studio:hover {
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .customer-ledger-page .btn-studio-light {
        color: #fff !important;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.26);
        box-shadow: 0 8px 18px -6px rgba(0, 0, 0, 0.25);
    }

    .customer-ledger-page .btn-studio-light:hover {
        color: #fff !important;
        background: rgba(255, 255, 255, 0.22);
        border-color: rgba(255, 255, 255, 0.45);
        transform: translateY(-2px);
    }

    .customer-ledger-page .btn-ledger-green {
        color: #fff !important;
        background: linear-gradient(135deg, #10b981, #059669);
        border: 1px solid rgba(255, 255, 255, 0.28);
        box-shadow:
            0 10px 20px -6px rgba(16, 185, 129, 0.48),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    }

    .customer-ledger-page .btn-ledger-green:hover {
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow:
            0 14px 24px -6px rgba(16, 185, 129, 0.60),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    /* GENERAL CARDS */
    .customer-ledger-page .ledger-card {
        background: rgba(255, 255, 255, 0.94);
        border-radius: 24px;
        padding: 22px 24px;
        border: 1px solid rgba(255, 255, 255, 0.92);
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        margin-bottom: 20px;
        transition: box-shadow 0.24s ease;
    }

    .customer-ledger-page .ledger-card:hover {
        box-shadow:
            0 20px 38px -12px rgba(30, 27, 75, 0.18),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
    }

    .customer-ledger-page .ledger-card-title {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid #e0e7ff;
    }

    .customer-ledger-page .ledger-card-title-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-right: 12px;
        border-radius: 13px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.45);
        font-size: 15px;
        box-shadow:
            0 8px 16px -6px rgba(124, 58, 237, 0.48),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .customer-ledger-page .ledger-card-title h5 {
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        font-size: 15.5px;
        margin: 0 0 3px;
        color: var(--cl-ink);
    }

    .customer-ledger-page .ledger-card-title small {
        font-size: 11px;
        color: var(--cl-muted);
    }

    /* 3D TACTILE CLAY KPI CARDS */
    .customer-ledger-page .ledger-summary {
        position: relative;
        overflow: hidden;
        min-height: 140px;
        height: 100%;
        padding: 20px;
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 22px;
        box-shadow:
            0 16px 32px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
            inset 0 -3px 6px rgba(148, 163, 184, 0.14);
        transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
        isolation: isolate;
    }

    .customer-ledger-page .ledger-summary:hover {
        transform: translateY(-6px) scale(1.01);
        box-shadow:
            0 24px 40px -12px rgba(30, 27, 75, 0.20),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
            inset 0 -3px 6px rgba(148, 163, 184, 0.16);
    }

    .customer-ledger-page .ledger-summary:after {
        content: "";
        position: absolute;
        z-index: -1;
        width: 105px;
        height: 105px;
        right: -30px;
        bottom: -34px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.36);
        pointer-events: none;
    }

    .customer-ledger-page .ledger-summary.red-card {
        background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
    }

    .customer-ledger-page .ledger-summary.teal-card {
        background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
    }

    .customer-ledger-page .ledger-summary.blue-card {
        background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
    }

    .customer-ledger-page .ledger-summary-top {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .customer-ledger-page .ledger-summary small {
        color: var(--cl-muted);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.65px;
        text-transform: uppercase;
    }

    .customer-ledger-page .ledger-summary-icon {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border: 1px solid rgba(255, 255, 255, 0.45);
        border-radius: 14px;
        color: #ffffff;
        font-size: 16px;
    }

    .customer-ledger-page .red-card .ledger-summary-icon {
        background: linear-gradient(145deg, #ec4899, #be185d);
        box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .customer-ledger-page .teal-card .ledger-summary-icon {
        background: linear-gradient(145deg, #10b981, #059669);
        box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .customer-ledger-page .blue-card .ledger-summary-icon {
        background: linear-gradient(145deg, #06b6d4, #2563eb);
        box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.55), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .customer-ledger-page .ledger-summary h4 {
        font-family: 'Manrope', sans-serif;
        position: relative;
        z-index: 2;
        font-weight: 800;
        font-size: 25px;
        margin-top: 13px;
        margin-bottom: 0;
        color: var(--cl-ink);
        letter-spacing: -0.4px;
    }

    .customer-ledger-page .ledger-summary .summary-note {
        position: relative;
        z-index: 2;
        display: block;
        margin-top: 5px;
        font-size: 10.5px;
        font-weight: 500;
        color: var(--cl-muted);
    }

    /* FILTER FORM */
    .customer-ledger-page .ledger-filter-form label {
        display: block;
        font-size: 11.5px;
        font-weight: 800;
        color: var(--cl-ink);
        margin-bottom: 7px;
    }

    .customer-ledger-page .ledger-filter-form .form-control {
        min-height: 43px;
        border: 1px solid var(--cl-border);
        border-radius: 12px;
        background: #ffffff;
        color: var(--cl-ink);
        font-size: 12.5px;
        font-weight: 600;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
        transition: all 0.2s ease;
    }

    .customer-ledger-page .ledger-filter-form .form-control:hover {
        border-color: #c7d2fe;
    }

    .customer-ledger-page .ledger-filter-form .form-control:focus {
        border-color: var(--cl-violet);
        background: #fff;
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
        outline: none;
    }

    .customer-ledger-page .ledger-filter-actions {
        display: flex;
        align-items: center;
        gap: 9px;
        flex-wrap: wrap;
    }

    .customer-ledger-page .ledger-filter-actions .btn {
        border-radius: 13px;
        padding: 10px 18px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none !important;
        transition: all 0.2s ease;
    }

    .customer-ledger-page .btn-filter-reset {
        color: var(--cl-ink) !important;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid var(--cl-border);
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    }

    .customer-ledger-page .btn-filter-reset:hover {
        color: var(--cl-violet) !important;
        background: #eef2ff;
        border-color: #c7d2fe;
        transform: translateY(-1px);
    }

    /* TABLE */
    .customer-ledger-page .ledger-table {
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
        min-width: 950px;
    }

    .customer-ledger-page .ledger-table thead th {
        background: #f5f7ff;
        color: var(--cl-muted);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.65px;
        text-transform: uppercase;
        white-space: nowrap;
        border-top: 1px solid var(--cl-border);
        border-bottom: 1px solid var(--cl-border);
        padding: 14px 13px;
        vertical-align: middle;
    }

    .customer-ledger-page .ledger-table thead th:first-child {
        border-radius: 12px 0 0 0;
    }

    .customer-ledger-page .ledger-table thead th:last-child {
        border-radius: 0 12px 0 0;
    }

    .customer-ledger-page .ledger-table tbody td {
        vertical-align: middle;
        font-size: 12px;
        color: var(--cl-muted);
        padding: 13px 13px;
        border-top: 1px solid #eef2ff;
        background: #ffffff;
    }

    .customer-ledger-page .ledger-table tbody tr {
        transition: background 0.18s ease;
    }

    .customer-ledger-page .ledger-table tbody tr:hover td {
        background: #f8faff;
    }

    .customer-ledger-page .ledger-entry-number {
        color: var(--cl-violet);
        font-weight: 800;
        white-space: nowrap;
    }

    .customer-ledger-page .ledger-type-badge {
        display: inline-block;
        padding: 5px 11px;
        border-radius: 9px;
        background: #f5f7ff;
        border: 1px solid #ddd6fe;
        color: var(--cl-violet);
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .customer-ledger-page .ledger-table .receipt-btn {
        border-radius: 10px;
        white-space: nowrap;
        color: var(--cl-ink);
        border: 1px solid var(--cl-border);
        background: linear-gradient(145deg, #ffffff, #f8faff);
        font-size: 10.5px;
        font-weight: 800;
        padding: 7px 11px;
        text-decoration: none !important;
        box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.10);
        transition: all 0.2s ease;
    }

    .customer-ledger-page .ledger-table .receipt-btn:hover {
        color: #fff;
        border-color: transparent;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        transform: translateY(-1px);
        box-shadow: 0 8px 16px -5px rgba(124, 58, 237, 0.45);
    }

    .customer-ledger-page .ledger-empty {
        padding: 48px 15px !important;
        text-align: center;
    }

    .customer-ledger-page .ledger-empty-icon {
        width: 72px;
        height: 72px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        border-radius: 22px;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        color: #ffffff;
        font-size: 27px;
        box-shadow:
            0 12px 24px -8px rgba(124, 58, 237, 0.45),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .customer-ledger-page .ledger-empty h6 {
        font-family: 'Manrope', sans-serif;
        color: var(--cl-ink);
        font-weight: 800;
        font-size: 14.5px;
    }

    .customer-ledger-page .ledger-empty p {
        color: var(--cl-muted);
        font-size: 11.5px;
    }

    /* PAGINATION */
    .customer-ledger-page .ledger-pagination {
        margin-top: 20px;
    }

    .customer-ledger-page .ledger-pagination .pagination {
        margin-bottom: 0;
        flex-wrap: wrap;
        gap: 4px;
    }

    .customer-ledger-page .ledger-pagination .page-link {
        color: var(--cl-ink);
        background: #ffffff;
        border-color: var(--cl-border);
        border-radius: 10px;
        font-size: 11.5px;
        font-weight: 700;
    }

    .customer-ledger-page .ledger-pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border-color: transparent;
        color: #fff;
    }

    .customer-ledger-page .ledger-pagination .page-link:hover {
        background: #eef2ff;
        color: var(--cl-violet);
    }

    @media(max-width: 767px) {
        .customer-ledger-page .ledger-hero {
            padding: 20px;
            border-radius: 20px;
        }

        .customer-ledger-page .ledger-hero h4 {
            font-size: 19px;
        }

        .customer-ledger-page .ledger-hero-content > .d-flex {
            align-items: flex-start !important;
        }

        .customer-ledger-page .ledger-actions {
            margin-top: 18px;
        }

        .customer-ledger-page .ledger-actions .btn {
            flex: 1 1 100%;
            text-align: center;
        }

        .customer-ledger-page .ledger-card {
            padding: 18px 14px;
            border-radius: 20px;
        }

        .customer-ledger-page .ledger-summary h4 {
            font-size: 22px;
        }

        .customer-ledger-page .ledger-filter-actions .btn {
            flex: 1;
        }
    }
</style>

<div class="container-fluid customer-ledger-page">

    {{-- CUSTOMER HEADER --}}
    <div class="ledger-hero">

        <div class="ledger-hero-content">

            <div class="d-flex justify-content-between flex-wrap align-items-center">

                <div class="d-flex align-items-center">

                    <div class="ledger-hero-icon">
                        <i class="fas fa-book-open"></i>
                    </div>

                    <div>
                        <div style="font-size:10px;font-weight:800;letter-spacing:1.2px;color:#e0f7fa;margin-bottom:5px;">
                            CUSTOMER MANAGEMENT / ACCOUNT LEDGER
                        </div>
                        <h4>{{ $customer->name }}</h4>

                        <p>
                            <i class="fas fa-id-card mr-1"></i>
                            Customer Code: {{ $customer->customer_code ?? '-' }}
                        </p>

                        <p class="ledger-customer-meta">
                            <i class="fas fa-phone-alt mr-1"></i>
                            Phone: {{ $customer->phone ?? '-' }}
                        </p>
                    </div>

                </div>

                <div class="ledger-actions mt-3">

                    <a href="{{ route('customers.show', $customer->id) }}"
                       class="btn btn-studio-light">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Profile
                    </a>

                    <a href="{{ route('customers.payments.create', $customer->id) }}"
                       class="btn btn-ledger-green">
                        <i class="fas fa-money-bill-wave mr-1"></i>
                        Collect Payment
                    </a>

                    <a href="{{ route('customers.index') }}"
                       class="btn btn-studio">
                        <i class="fas fa-users mr-1"></i>
                        Customers
                    </a>

                </div>

            </div>

        </div>

    </div>

    {{-- SUMMARY --}}
    <div class="row mb-3">

        {{-- TOTAL DEBIT --}}
        <div class="col-md-4 mb-3">
            <div class="ledger-summary red-card">

                <div class="ledger-summary-top">
                    <small>
                        <i class="fas fa-arrow-up mr-1"></i>
                        Total Debit
                    </small>

                    <div class="ledger-summary-icon">
                        <i class="fas fa-arrow-up"></i>
                    </div>
                </div>

                <h4>
                    ₹{{ number_format($totalDebit, 2) }}
                </h4>

                <span class="summary-note">Total amount charged</span>

            </div>
        </div>

        {{-- TOTAL CREDIT --}}
        <div class="col-md-4 mb-3">
            <div class="ledger-summary teal-card">

                <div class="ledger-summary-top">
                    <small>
                        <i class="fas fa-arrow-down mr-1"></i>
                        Total Credit
                    </small>

                    <div class="ledger-summary-icon">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                </div>

                <h4>
                    ₹{{ number_format($totalCredit, 2) }}
                </h4>

                <span class="summary-note">Total payments received</span>

            </div>
        </div>

        {{-- CLOSING BALANCE --}}
        <div class="col-md-4 mb-3">
            <div class="ledger-summary blue-card">

                <div class="ledger-summary-top">
                    <small>
                        <i class="fas fa-wallet mr-1"></i>
                        Closing Balance
                    </small>

                    <div class="ledger-summary-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>

                <h4>
                    ₹{{ number_format($closingBalance, 2) }}
                </h4>

                <span class="summary-note">Current ledger balance</span>

            </div>
        </div>

    </div>

    {{-- DATE FILTER --}}
    <div class="ledger-card">

        <div class="ledger-card-title">
            <div class="ledger-card-title-icon">
                <i class="fas fa-filter"></i>
            </div>

            <div>
                <h5>Filter Transactions</h5>
                <small>Find customer ledger entries by date range</small>
            </div>
        </div>

        <form method="GET"
              action="{{ route('customers.ledger', $customer->id) }}"
              class="ledger-filter-form">

            <div class="row">

                <div class="col-md-4 mb-3">
                    <label>From Date</label>

                    <input type="date"
                           name="from_date"
                           class="form-control"
                           value="{{ request('from_date') }}">
                </div>

                <div class="col-md-4 mb-3">
                    <label>To Date</label>

                    <input type="date"
                           name="to_date"
                           class="form-control"
                           value="{{ request('to_date') }}">
                </div>

                <div class="col-md-4 mb-3 d-flex align-items-end">

                    <div class="ledger-filter-actions">

                        <button type="submit" class="btn btn-studio">
                            <i class="fas fa-search mr-1"></i>
                            Filter
                        </button>

                        <a href="{{ route('customers.ledger', $customer->id) }}"
                           class="btn btn-filter-reset">
                            <i class="fas fa-undo mr-1"></i>
                            Reset
                        </a>

                    </div>

                </div>

            </div>

        </form>

    </div>

    {{-- LEDGER TABLE --}}
    <div class="ledger-card">

        <div class="ledger-card-title">
            <div class="ledger-card-title-icon">
                <i class="fas fa-list-alt"></i>
            </div>

            <div>
                <h5>Ledger Transactions</h5>
                <small>Complete customer debit and credit transaction history</small>
            </div>
        </div>

        <div class="table-responsive">

            <table class="table table-hover ledger-table">

                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Entry No.</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th class="text-right">Debit</th>
                        <th class="text-right">Credit</th>
                        <th class="text-right">Balance</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($entries as $entry)

                    <tr>

                        {{-- DATE --}}
                        <td>
                            {{ $entry->entry_date->format('d-m-Y') }}
                        </td>

                        {{-- ENTRY NUMBER --}}
                        <td>
                            <span class="ledger-entry-number">
                                {{ $entry->entry_number }}
                            </span>
                        </td>

                        {{-- ENTRY TYPE --}}
                        <td>
                            <span class="ledger-type-badge">
                                {{ ucfirst(str_replace('_', ' ', $entry->entry_type)) }}
                            </span>
                        </td>

                        {{-- DESCRIPTION --}}
                        <td>
                            {{ $entry->description ?? '-' }}
                        </td>

                        {{-- DEBIT --}}
                        <td class="text-right text-danger font-weight-bold">
                            {{ $entry->debit > 0
                                ? '₹'.number_format($entry->debit, 2)
                                : '-' }}
                        </td>

                        {{-- CREDIT --}}
                        <td class="text-right text-success font-weight-bold">
                            {{ $entry->credit > 0
                                ? '₹'.number_format($entry->credit, 2)
                                : '-' }}
                        </td>

                        {{-- BALANCE --}}
                        <td class="text-right font-weight-bold" style="color:var(--cl-ink);">
                            ₹{{ number_format($entry->balance, 2) }}
                        </td>

                        {{-- ACTIONS / RECEIPT --}}
                        <td class="text-center">

                            @if($entry->entry_type === 'payment' && $entry->reference_id)

                                <a href="{{ route('customers.payments.receipt', $entry->reference_id) }}"
                                   target="_blank"
                                   class="btn btn-sm receipt-btn"
                                   title="Print Payment Receipt">

                                    <i class="fas fa-file-pdf mr-1"></i>
                                    Receipt

                                </a>

                            @else

                                <span class="text-muted">-</span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="ledger-empty">

                            <div class="ledger-empty-icon">
                                <i class="fas fa-book-open"></i>
                            </div>

                            <h6>No Ledger Entries Found</h6>

                            <p class="mb-0">
                                Customer transactions will appear here.
                            </p>

                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="ledger-pagination">
            {{ $entries->links() }}
        </div>

    </div>

</div>

@endsection