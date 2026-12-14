@extends('layouts.app')

@section('title', 'Supplier Ledger')
@section('page_title', 'Supplier Ledger')
@section('page_subtitle', 'Supplier account transactions and outstanding balance')

@section('content')

<style>
    .ledger-wrap {
        --sl-ink: #13112b;
        --sl-muted: #5c647d;
        --sl-cyan: #06b6d4;
        --sl-violet: #7c3aed;
        --sl-magenta: #ec4899;
        --sl-emerald: #10b981;
        --sl-cobalt: #2563eb;
        --sl-border: #dde4ff;

        padding: 20px 10px 30px;
        color: var(--sl-ink);
        font-family: 'DM Sans', 'Manrope', sans-serif;
    }

    .ledger-wrap * {
        box-sizing: border-box;
    }

    /* 3D TACTILE STUDIO HERO */
    .ledger-wrap .ledger-header {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 24px;
        padding: 27px 30px;
        margin-bottom: 24px;
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    }

    .ledger-wrap .ledger-header:before {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
        right: 115px;
        top: -120px;
        pointer-events: none;
    }

    .ledger-wrap .ledger-header:after {
        content: "";
        position: absolute;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(236, 72, 153, 0.25), transparent 70%);
        right: -35px;
        bottom: -100px;
        pointer-events: none;
    }

    .ledger-wrap .ledger-header-content {
        position: relative;
        z-index: 2;
    }

    .ledger-wrap .ledger-eyebrow {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
        color: #e0f7fa;
        margin-bottom: 6px;
    }

    .ledger-wrap .ledger-title {
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        color: #fff;
        letter-spacing: -0.35px;
        font-size: 24px;
        margin-bottom: 8px;
    }

    .ledger-wrap .ledger-title i {
        color: #22d3ee;
    }

    .ledger-wrap .ledger-subtitle {
        color: #cbd5e1;
        font-size: 12.5px;
        font-weight: 500;
    }

    .ledger-wrap .ledger-subtitle i {
        color: #a78bfa;
    }

    /* BUTTONS */
    .ledger-wrap .btn {
        border-radius: 13px;
        padding: 10px 18px;
        font-weight: 800;
        font-size: 12px;
        text-decoration: none !important;
        transition: all 0.22s ease;
    }

    .ledger-wrap .btn-primary {
        color: #fff !important;
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        border: 1px solid rgba(255, 255, 255, 0.28);
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    }

    .ledger-wrap .btn-primary:hover {
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .ledger-wrap .btn-light {
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid var(--sl-border);
        color: var(--sl-ink) !important;
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    }

    .ledger-wrap .btn-light:hover {
        background: #eef2ff;
        border-color: #c7d2fe;
        color: var(--sl-violet) !important;
        transform: translateY(-1px);
    }

    /* WHITE CARDS */
    .ledger-wrap .ledger-card {
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        padding: 24px;
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        margin-bottom: 22px;
        transition: box-shadow 0.24s ease;
    }

    .ledger-wrap .ledger-card:hover {
        box-shadow:
            0 20px 38px -12px rgba(30, 27, 75, 0.18),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
    }

    /* 3D TACTILE CLAY SUMMARY CARDS */
    .ledger-wrap .ledger-stat {
        position: relative;
        overflow: hidden;
        border-radius: 22px;
        padding: 21px;
        height: 100%;
        min-height: 145px;
        border: 1px solid rgba(255, 255, 255, 0.92);
        box-shadow:
            0 16px 32px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
            inset 0 -3px 6px rgba(148, 163, 184, 0.14);
        transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
        isolation: isolate;
    }

    .ledger-wrap .ledger-stat:after {
        content: "";
        position: absolute;
        z-index: -1;
        width: 105px;
        height: 105px;
        border-radius: 50%;
        right: -30px;
        bottom: -34px;
        background: rgba(255, 255, 255, 0.36);
        pointer-events: none;
    }

    .ledger-wrap .ledger-stat:hover {
        transform: translateY(-6px) scale(1.01);
        box-shadow:
            0 24px 40px -12px rgba(30, 27, 75, 0.20),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
            inset 0 -3px 6px rgba(148, 163, 184, 0.16);
    }

    .ledger-wrap .ledger-stat.debit {
        background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
    }

    .ledger-wrap .ledger-stat.credit {
        background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
    }

    .ledger-wrap .ledger-stat.balance {
        background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
    }

    .ledger-wrap .ledger-stat-top {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .ledger-wrap .ledger-stat small {
        color: var(--sl-muted);
        font-weight: 800;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 0.65px;
    }

    .ledger-wrap .ledger-stat h3 {
        font-family: 'Manrope', sans-serif;
        position: relative;
        z-index: 2;
        font-weight: 800;
        margin: 13px 0 5px;
        font-size: 26px;
        letter-spacing: -0.4px;
    }

    .ledger-wrap .ledger-stat .stat-note {
        position: relative;
        z-index: 2;
        font-size: 11px;
        color: var(--sl-muted);
        font-weight: 600;
    }

    .ledger-wrap .ledger-stat.debit h3 {
        color: #be185d;
    }

    .ledger-wrap .ledger-stat.credit h3 {
        color: #065f46;
    }

    .ledger-wrap .ledger-stat.balance h3 {
        color: var(--sl-ink);
    }

    .ledger-wrap .ledger-stat-icon {
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.45);
    }

    .ledger-wrap .debit .ledger-stat-icon {
        background: linear-gradient(145deg, #ec4899, #be185d);
        box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .ledger-wrap .credit .ledger-stat-icon {
        background: linear-gradient(145deg, #10b981, #059669);
        box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .ledger-wrap .balance .ledger-stat-icon {
        background: linear-gradient(145deg, #06b6d4, #2563eb);
        box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.55), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    /* SECTION TITLES */
    .ledger-wrap .ledger-section-title {
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        color: var(--sl-ink);
        font-size: 15.5px;
        margin-bottom: 18px;
    }

    .ledger-wrap .ledger-section-title i {
        color: var(--sl-violet);
    }

    /* FORM CONTROLS */
    .ledger-wrap .form-control {
        border-radius: 12px;
        border: 1px solid var(--sl-border);
        padding: 10px 13px;
        height: 43px;
        background: #fff;
        color: var(--sl-ink);
        font-size: 12.5px;
        font-weight: 600;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
        transition: all 0.2s ease;
    }

    .ledger-wrap .form-control:hover {
        border-color: #c7d2fe;
    }

    .ledger-wrap .form-control:focus {
        border-color: var(--sl-violet);
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
        outline: none;
    }

    .ledger-wrap label {
        font-size: 11.5px;
        font-weight: 800;
        color: var(--sl-ink);
        margin-bottom: 7px;
    }

    /* TABLE */
    .ledger-wrap .ledger-table-wrapper {
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid var(--sl-border);
    }

    .ledger-wrap .ledger-table {
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .ledger-wrap .ledger-table thead th {
        background: #f5f7ff;
        color: var(--sl-muted);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.65px;
        white-space: nowrap;
        padding: 14px 13px;
        border-bottom: 1px solid var(--sl-border);
        border-top: none;
    }

    .ledger-wrap .ledger-table tbody td {
        vertical-align: middle;
        font-size: 12px;
        padding: 14px 13px;
        color: var(--sl-muted);
        border-color: #eef2ff;
        background: #ffffff;
    }

    .ledger-wrap .ledger-table tbody tr {
        transition: background 0.18s ease;
    }

    .ledger-wrap .ledger-table tbody tr:hover td {
        background: #f8faff;
    }

    .ledger-wrap .ledger-table tbody tr:last-child td {
        border-bottom: none;
    }

    .ledger-wrap .ledger-badge {
        display: inline-block;
        padding: 5px 11px;
        border-radius: 9px;
        font-size: 10px;
        font-weight: 800;
        background: #f5f7ff;
        color: var(--sl-violet);
        border: 1px solid #ddd6fe;
        white-space: nowrap;
    }

    .ledger-wrap .ledger-reference {
        color: var(--sl-violet);
        font-weight: 800;
    }

    .ledger-wrap .balance-positive {
        color: #be185d;
        font-weight: 800;
    }

    .ledger-wrap .balance-negative {
        color: #059669;
        font-weight: 800;
    }

    .ledger-wrap .ledger-empty {
        padding: 48px 20px !important;
        color: var(--sl-muted) !important;
        font-size: 12.5px !important;
    }

    .ledger-wrap .ledger-empty i {
        width: 66px;
        height: 66px;
        line-height: 66px;
        border-radius: 20px;
        font-size: 25px;
        display: block;
        margin: 0 auto 14px;
        color: #ffffff;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        box-shadow: 0 12px 22px -8px rgba(124, 58, 237, 0.45);
    }

    .ledger-wrap .ledger-entry-count {
        background: #f5f7ff;
        color: var(--sl-violet);
        border: 1px solid #ddd6fe;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 800;
    }

    .ledger-wrap .text-success {
        color: #059669 !important;
    }

    .ledger-wrap .text-danger {
        color: #be185d !important;
    }

    @media(max-width: 768px) {
        .ledger-wrap {
            padding: 14px 5px;
        }

        .ledger-wrap .ledger-header {
            padding: 21px;
            border-radius: 20px;
        }

        .ledger-wrap .ledger-title {
            font-size: 20px;
        }

        .ledger-wrap .ledger-card {
            padding: 18px 15px;
            border-radius: 20px;
        }

        .ledger-wrap .ledger-stat {
            padding: 19px;
            min-height: 138px;
        }

        .ledger-wrap .ledger-stat h3 {
            font-size: 23px;
        }
    }

    @media(max-width: 480px) {
        .ledger-wrap .ledger-header .btn {
            width: 100%;
        }

        .ledger-wrap .ledger-stat h3 {
            font-size: 21px;
        }
    }
</style>

<div class="ledger-wrap">

    {{-- HEADER --}}
    <div class="ledger-header">
        <div class="ledger-header-content">
            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <div>
                    <div class="ledger-eyebrow">
                        PURCHASES & PROCUREMENT / SUPPLIER LEDGER
                    </div>

                    <h3 class="ledger-title">
                        <i class="fas fa-book-open mr-2"></i>
                        Supplier Ledger
                    </h3>

                    <div class="ledger-subtitle">
                        <i class="fas fa-building mr-1"></i>
                        {{ $supplier->supplier_name }}

                        <span class="mx-2">|</span>

                        <i class="fas fa-hashtag mr-1"></i>
                        {{ $supplier->supplier_code }}
                    </div>
                </div>

                <a href="{{ route('suppliers.index') }}"
                   class="btn btn-light mt-3 mt-md-0">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Back to Suppliers
                </a>

            </div>
        </div>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="row mb-3">

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="ledger-stat debit">

                <div class="ledger-stat-top">
                    <small>
                        Total Debit
                    </small>

                    <div class="ledger-stat-icon">
                        <i class="fas fa-arrow-up"></i>
                    </div>
                </div>

                <h3>
                    ₹{{ number_format($totalDebit, 2) }}
                </h3>

                <div class="stat-note">
                    Purchase / Debit Entries
                </div>

            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="ledger-stat credit">

                <div class="ledger-stat-top">
                    <small>
                        Total Credit
                    </small>

                    <div class="ledger-stat-icon">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                </div>

                <h3>
                    ₹{{ number_format($totalCredit, 2) }}
                </h3>

                <div class="stat-note">
                    Payments / Credit Entries
                </div>

            </div>
        </div>

        <div class="col-lg-4 col-md-12 mb-3">
            <div class="ledger-stat balance">

                <div class="ledger-stat-top">
                    <small>
                        Current Balance
                    </small>

                    <div class="ledger-stat-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>

                <h3 class="{{ $currentBalance >= 0 ? 'text-danger' : 'text-success' }}">
                    ₹{{ number_format(abs($currentBalance), 2) }}
                </h3>

                <div class="stat-note">
                    {{ $currentBalance > 0 ? 'Payable' : ($currentBalance < 0 ? 'Advance' : 'Settled') }}
                </div>

            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="ledger-card">

        <div class="ledger-section-title">
            <i class="fas fa-filter mr-2"></i>
            Filter Ledger
        </div>

        <form method="GET" class="row align-items-end">

            <div class="col-md-4 mb-3">
                <label>From Date</label>

                <input type="date"
                       name="from"
                       value="{{ request('from') }}"
                       class="form-control">
            </div>

            <div class="col-md-4 mb-3">
                <label>To Date</label>

                <input type="date"
                       name="to"
                       value="{{ request('to') }}"
                       class="form-control">
            </div>

            <div class="col-md-4 mb-3 d-flex flex-wrap" style="gap:10px">

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter mr-1"></i>
                    Apply Filter
                </button>

                <a href="{{ route('suppliers.ledger', $supplier->id) }}"
                   class="btn btn-light">
                    <i class="fas fa-redo mr-1"></i>
                    Reset
                </a>

            </div>

        </form>
    </div>

    {{-- LEDGER TABLE --}}
    <div class="ledger-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">

            <div class="ledger-section-title mb-0">
                <i class="fas fa-list-alt mr-2"></i>
                Ledger Transactions
            </div>

            <span class="badge ledger-entry-count px-3 py-2 mt-2">
                <i class="fas fa-receipt mr-1"></i>
                {{ count($entries) }} Entries
            </span>

        </div>

        <div class="ledger-table-wrapper">
            <div class="table-responsive">

                <table class="table ledger-table table-hover">

                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Reference</th>
                            <th>Description</th>
                            <th class="text-right">Debit (₹)</th>
                            <th class="text-right">Credit (₹)</th>
                            <th class="text-right">Balance (₹)</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($entries as $entry)

                            <tr>

                                <td class="font-weight-bold" style="color:var(--sl-ink);">
                                    {{ $entry->transaction_date
                                        ? \Carbon\Carbon::parse($entry->transaction_date)->format('d-m-Y')
                                        : '-' }}
                                </td>

                                <td>
                                    <span class="ledger-badge">
                                        {{ ucfirst($entry->transaction_type) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="ledger-reference">
                                        {{ $entry->reference_no ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $entry->description ?? '-' }}
                                </td>

                                <td class="text-right font-weight-bold" style="color:var(--sl-ink);">
                                    {{ number_format((float)$entry->debit, 2) }}
                                </td>

                                <td class="text-right font-weight-bold text-success">
                                    {{ number_format((float)$entry->credit, 2) }}
                                </td>

                                <td class="text-right">
                                    <span class="{{ $entry->balance >= 0 ? 'balance-positive' : 'balance-negative' }}">
                                        {{ number_format(abs((float)$entry->balance), 2) }}
                                    </span>

                                    <small class="ml-1 font-weight-bold">
                                        {{ $entry->balance > 0 ? 'Dr' : ($entry->balance < 0 ? 'Cr' : '') }}
                                    </small>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center ledger-empty">
                                    <i class="fas fa-book-open"></i>
                                    No ledger entries found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

    </div>

</div>

@endsection