@extends('layouts.app')

@section('title', 'Accounting Dashboard')
@section('page_title', 'Accounting Dashboard')

@section('content')

<style>
.accounting-dashboard {
    --ad-ink: #13112b;
    --ad-muted: #5c647d;
    --ad-cyan: #06b6d4;
    --ad-violet: #7c3aed;
    --ad-magenta: #ec4899;
    --ad-emerald: #10b981;
    --ad-amber: #f59e0b;
    --ad-cobalt: #2563eb;
    --ad-border: #dde4ff;

    padding: 14px 5px 30px;
    font-family: 'DM Sans', 'Manrope', sans-serif;
    color: var(--ad-ink);
}

.accounting-dashboard * {
    box-sizing: border-box;
}

/* =====================================
   3D TACTILE STUDIO HERO
===================================== */
.accounting-dashboard .accounting-hero {
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    border-radius: 24px;
    padding: 27px 30px;
    color: #fff;
    margin-bottom: 24px;
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
}

.accounting-dashboard .accounting-hero:before {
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

.accounting-dashboard .accounting-hero:after {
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

.accounting-dashboard .hero-inner {
    position: relative;
    z-index: 2;
}

.accounting-dashboard .hero-eyebrow {
    color: #e0f7fa;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
    margin-bottom: 8px;
    text-transform: uppercase;
}

.accounting-dashboard .hero-badge-icon {
    width: 48px;
    height: 48px;
    flex-shrink: 0;
    border-radius: 15px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.35);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 19px;
    box-shadow:
        0 10px 20px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.accounting-dashboard .accounting-hero h3 {
    font-family: 'Manrope', sans-serif;
    font-size: 24px;
    font-weight: 800;
    color: #fff;
    margin: 0 0 6px;
    letter-spacing: -0.35px;
}

.accounting-dashboard .accounting-hero p {
    margin-bottom: 0;
    font-size: 12.5px;
    color: #cbd5e1;
}

.accounting-dashboard .hero-cta-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    color: #fff !important;
    border: 1px solid rgba(255, 255, 255, 0.28);
    border-radius: 13px;
    font-size: 12px;
    font-weight: 800;
    padding: 10px 18px;
    text-decoration: none !important;
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    transition: all 0.22s ease;
}

.accounting-dashboard .hero-cta-btn:hover {
    color: #fff !important;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

/* =====================================
   3D TACTILE CLAY STAT CARDS
===================================== */
.accounting-dashboard .accounting-card {
    position: relative;
    overflow: hidden;
    border-radius: 22px;
    padding: 20px 21px;
    margin-bottom: 20px;
    min-height: 128px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    background: linear-gradient(145deg, #ffffff 0%, #f8faff 100%);
    box-shadow:
        0 16px 32px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
        inset 0 -3px 6px rgba(148, 163, 184, 0.14);
    transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
    isolation: isolate;
}

.accounting-dashboard .accounting-card:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow:
        0 24px 40px -12px rgba(30, 27, 75, 0.20),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
        inset 0 -3px 6px rgba(148, 163, 184, 0.16);
}

.accounting-dashboard .card-tint-green {
    background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
}

.accounting-dashboard .card-tint-blue {
    background: linear-gradient(145deg, #ffffff 0%, #dbeafe 100%);
}

.accounting-dashboard .card-tint-purple {
    background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
}

.accounting-dashboard .card-tint-red {
    background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
}

.accounting-dashboard .card-tint-teal {
    background: linear-gradient(145deg, #ffffff 0%, #cffafe 100%);
}

.accounting-dashboard .card-tint-orange {
    background: linear-gradient(145deg, #ffffff 0%, #fef3c7 100%);
}

.accounting-dashboard .accounting-card .card-label {
    font-size: 10px;
    color: var(--ad-muted);
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.65px;
    margin-bottom: 9px;
}

.accounting-dashboard .accounting-card .card-value {
    font-family: 'Manrope', sans-serif;
    font-size: 23px;
    font-weight: 800;
    color: var(--ad-ink);
    margin-bottom: 0;
    letter-spacing: -0.5px;
    word-break: break-word;
}

.accounting-dashboard .accounting-icon {
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.45);
}

.accounting-dashboard .icon-blue {
    background: linear-gradient(145deg, #2563eb, #1d4ed8);
    box-shadow: 0 10px 20px -6px rgba(37, 99, 235, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.accounting-dashboard .icon-green {
    background: linear-gradient(145deg, #10b981, #059669);
    box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.accounting-dashboard .icon-orange {
    background: linear-gradient(145deg, #f59e0b, #d97706);
    box-shadow: 0 10px 20px -6px rgba(245, 158, 11, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.accounting-dashboard .icon-red {
    background: linear-gradient(145deg, #ec4899, #db2777);
    box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.accounting-dashboard .icon-teal {
    background: linear-gradient(145deg, #06b6d4, #0891b2);
    box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.accounting-dashboard .icon-purple {
    background: linear-gradient(145deg, #7c3aed, #6d28d9);
    box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

/* =====================================
   SECTIONS & TABLE
===================================== */
.accounting-dashboard .accounting-section {
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    margin-bottom: 22px;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    overflow: hidden;
    transition: box-shadow 0.24s ease;
}

.accounting-dashboard .accounting-section:hover {
    box-shadow:
        0 20px 38px -12px rgba(30, 27, 75, 0.18),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
}

.accounting-dashboard .accounting-section-header {
    padding: 20px 24px;
    border-bottom: 1px solid var(--ad-border);
    background: linear-gradient(110deg, #ffffff, #f8faff);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

.accounting-dashboard .accounting-section-header h5 {
    font-family: 'Manrope', sans-serif;
    margin: 0;
    font-size: 16px;
    font-weight: 800;
    color: var(--ad-ink);
}

.accounting-dashboard .accounting-section-header h5 i {
    color: var(--ad-violet);
}

.accounting-dashboard .section-header-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
}

.accounting-dashboard .btn-add-account {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 36px;
    padding: 7px 14px;
    border-radius: 11px;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    border: 1px solid rgba(255, 255, 255, 0.28);
    color: #fff !important;
    font-size: 11.5px;
    font-weight: 800;
    text-decoration: none !important;
    box-shadow:
        0 8px 16px -6px rgba(37, 99, 235, 0.45),
        inset 0 1px 1px rgba(255, 255, 255, 0.45);
    transition: all 0.2s ease;
}

.accounting-dashboard .btn-add-account:hover {
    color: #fff !important;
    transform: translateY(-1px);
    box-shadow:
        0 12px 22px -6px rgba(124, 58, 237, 0.58),
        inset 0 1px 1px rgba(255, 255, 255, 0.6);
}

.accounting-dashboard .accounting-section-body {
    padding: 22px 24px;
}

.accounting-dashboard .accounts-table-wrap {
    width: 100%;
    max-height: 420px;
    overflow: auto;
    border: 1px solid var(--ad-border);
    border-radius: 14px;
    background: #fff;
    scrollbar-width: thin;
    scrollbar-color: #c7d2fe #f5f7ff;
}

.accounting-dashboard .accounts-table-wrap::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

.accounting-dashboard .accounts-table-wrap::-webkit-scrollbar-track {
    background: #f5f7ff;
    border-radius: 10px;
}

.accounting-dashboard .accounts-table-wrap::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, #06b6d4, #7c3aed);
    border-radius: 10px;
}

.accounting-dashboard .accounts-table-wrap::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(180deg, #7c3aed, #ec4899);
}

.accounting-dashboard .accounting-table {
    width: 100%;
    min-width: 620px;
    margin-bottom: 0;
    border-collapse: separate;
    border-spacing: 0;
}

.accounting-dashboard .accounting-table thead th {
    position: sticky;
    top: 0;
    z-index: 3;
    background: #f5f7ff;
    color: var(--ad-muted);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.65px;
    text-transform: uppercase;
    border-top: 0;
    border-bottom: 1px solid var(--ad-border);
    padding: 14px 16px;
    white-space: nowrap;
}

.accounting-dashboard .accounting-table tbody td {
    padding: 14px 16px;
    vertical-align: middle;
    font-size: 12.5px;
    font-weight: 600;
    color: var(--ad-muted);
    border-top: 1px solid #eef2ff;
}

.accounting-dashboard .accounting-table tbody tr:first-child td {
    border-top: none;
}

.accounting-dashboard .accounting-table tbody tr:hover td {
    background: #f8faff;
}

.accounting-dashboard .account-type-badge {
    display: inline-block;
    padding: 5px 11px;
    border-radius: 9px;
    font-size: 10.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    background: #f5f7ff;
    color: var(--ad-violet);
    border: 1px solid #ddd6fe;
}

.accounting-dashboard .account-balance {
    font-family: 'Manrope', sans-serif;
    font-weight: 800;
    font-size: 13.5px;
    color: var(--ad-ink);
}

.accounting-dashboard .accounting-link {
    display: inline-flex;
    align-items: center;
    min-height: 36px;
    padding: 7px 13px;
    border-radius: 11px;
    background: #f5f7ff;
    border: 1px solid #ddd6fe;
    color: var(--ad-violet) !important;
    font-size: 11.5px;
    font-weight: 800;
    text-decoration: none !important;
    transition: all 0.2s ease;
}

.accounting-dashboard .accounting-link:hover {
    background: var(--ad-violet);
    border-color: var(--ad-violet);
    color: #fff !important;
    transform: translateY(-1px);
}

/* =====================================
   QUICK ACTION CARD
===================================== */
.accounting-dashboard .quick-action-card {
    background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
    border: 1px solid rgba(255, 255, 255, 0.92);
}

.accounting-dashboard .quick-action-title {
    font-family: 'Manrope', sans-serif;
    color: var(--ad-ink);
    font-size: 16px;
    font-weight: 800;
}

.accounting-dashboard .quick-action-title i {
    color: var(--ad-violet);
}

.accounting-dashboard .quick-action-desc {
    color: var(--ad-muted);
    font-size: 12px;
    font-weight: 500;
}

.accounting-dashboard .empty-accounts-icon {
    width: 64px;
    height: 64px;
    margin: 0 auto 14px;
    border-radius: 20px;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    box-shadow: 0 12px 24px -8px rgba(124, 58, 237, 0.45);
}

@media(max-width: 767px) {
    .accounting-dashboard {
        padding: 10px 0 25px;
    }

    .accounting-dashboard .accounting-hero {
        padding: 21px 18px;
        border-radius: 20px;
    }

    .accounting-dashboard .accounting-hero h3 {
        font-size: 20px;
    }

    .accounting-dashboard .hero-cta-btn {
        margin-top: 15px;
        width: 100%;
    }

    .accounting-dashboard .accounting-card {
        border-radius: 20px;
        padding: 18px;
    }

    .accounting-dashboard .accounting-card .card-value {
        font-size: 21px;
    }

    .accounting-dashboard .accounting-section {
        border-radius: 20px;
    }

    .accounting-dashboard .accounting-section-header,
    .accounting-dashboard .accounting-section-body {
        padding: 18px 16px;
    }
}
</style>

<div class="accounting-dashboard">

    {{-- HERO --}}
    <div class="accounting-hero">
        <div class="hero-inner row align-items-center">
            <div class="col-md-8 d-flex align-items-center">
                <div class="hero-badge-icon mr-3">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div>
                    <div class="hero-eyebrow">
                        <i class="fas fa-chart-pie mr-1"></i>
                        FINANCE &amp; ACCOUNTING STUDIO
                    </div>
                    <h3>Accounting Overview</h3>
                    <p>Monitor your shop's financial performance, collections, expenses and account balances.</p>
                </div>
            </div>

            <div class="col-md-4 text-md-right">
                <a href="{{ route('accounting.cashbook.index') }}" class="hero-cta-btn">
                    <i class="fas fa-book mr-2"></i> Open Daily Cashbook
                </a>
            </div>
        </div>
    </div>

    {{-- ACCOUNT BALANCES --}}
    <div class="row">

        <div class="col-xl-4 col-md-6">
            <div class="accounting-card card-tint-green">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="card-label">Total Cash Balance</div>
                        <h3 class="card-value">₹{{ number_format($totalCash ?? 0, 2) }}</h3>
                    </div>
                    <div class="accounting-icon icon-green">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="accounting-card card-tint-blue">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="card-label">Total Bank Balance</div>
                        <h3 class="card-value">₹{{ number_format($totalBank ?? 0, 2) }}</h3>
                    </div>
                    <div class="accounting-icon icon-blue">
                        <i class="fas fa-university"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="accounting-card card-tint-purple">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="card-label">Total UPI Balance</div>
                        <h3 class="card-value">₹{{ number_format($totalUPI ?? 0, 2) }}</h3>
                    </div>
                    <div class="accounting-icon icon-purple">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- TODAY'S SUMMARY --}}
    <div class="row">

        <div class="col-xl-3 col-md-6">
            <div class="accounting-card card-tint-blue">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="card-label">Today's Sales</div>
                        <h3 class="card-value">₹{{ number_format($todaySales ?? 0, 2) }}</h3>
                    </div>
                    <div class="accounting-icon icon-blue">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="accounting-card card-tint-green">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="card-label">Today's Collections</div>
                        <h3 class="card-value">₹{{ number_format($todayCollections ?? 0, 2) }}</h3>
                    </div>
                    <div class="accounting-icon icon-green">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="accounting-card card-tint-red">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="card-label">Today's Expenses</div>
                        <h3 class="card-value">₹{{ number_format($todayExpenses ?? 0, 2) }}</h3>
                    </div>
                    <div class="accounting-icon icon-red">
                        <i class="fas fa-receipt"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="accounting-card card-tint-teal">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="card-label">Today's Cash In</div>
                        <h3 class="card-value">₹{{ number_format($todayCashIn ?? 0, 2) }}</h3>
                    </div>
                    <div class="accounting-icon icon-teal">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- CASH OUT + MONTHLY SUMMARY --}}
    <div class="row">

        <div class="col-xl-3 col-md-6">
            <div class="accounting-card card-tint-orange">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="card-label">Today's Cash Out</div>
                        <h3 class="card-value">₹{{ number_format($todayCashOut ?? 0, 2) }}</h3>
                    </div>
                    <div class="accounting-icon icon-orange">
                        <i class="fas fa-arrow-up"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="accounting-card card-tint-blue">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="card-label">Monthly Sales</div>
                        <h3 class="card-value">₹{{ number_format($monthlySales ?? 0, 2) }}</h3>
                    </div>
                    <div class="accounting-icon icon-blue">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="accounting-card card-tint-red">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="card-label">Monthly Expenses</div>
                        <h3 class="card-value">₹{{ number_format($monthlyExpenses ?? 0, 2) }}</h3>
                    </div>
                    <div class="accounting-icon icon-red">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="accounting-card card-tint-purple">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="card-label">Monthly Net</div>
                        <h3 class="card-value">
                            ₹{{ number_format(($monthlySales ?? 0) - ($monthlyExpenses ?? 0), 2) }}
                        </h3>
                    </div>
                    <div class="accounting-icon icon-purple">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- FINANCIAL ACCOUNTS --}}
    <div class="accounting-section">

        <div class="accounting-section-header">
            <h5><i class="fas fa-landmark mr-2"></i> Financial Accounts</h5>

            <div class="section-header-actions">
                <a href="{{ route('accounting.accounts.create') }}" class="btn-add-account">
                    <i class="fas fa-plus mr-1"></i> Add Account
                </a>

                <a href="{{ route('accounting.cashbook.index') }}" class="accounting-link">
                    View Cashbook <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>

        <div class="accounting-section-body">

            @if(isset($accounts) && $accounts->count() > 0)

                <div class="accounts-table-wrap">
                    <table class="table accounting-table table-hover mb-0">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Account Name</th>
                                <th>Account Type</th>
                                <th class="text-right">Current Balance</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($accounts as $index => $account)
                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td>
                                        <strong style="color:var(--ad-ink);">{{ $account->account_name ?? 'N/A' }}</strong>
                                    </td>

                                    <td>
                                        <span class="account-type-badge">
                                            {{ ucfirst($account->account_type ?? 'Other') }}
                                        </span>
                                    </td>

                                    <td class="text-right account-balance">
                                        ₹{{ number_format($account->current_balance ?? 0, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            @else

                <div class="text-center py-4">
                    <div class="empty-accounts-icon">
                        <i class="fas fa-landmark"></i>
                    </div>
                    <h6 style="color:var(--ad-ink); font-weight:800;">No active financial accounts found.</h6>
                    <a href="{{ route('accounting.accounts.create') }}" class="btn-add-account mt-2">
                        <i class="fas fa-plus mr-1"></i> Add Account
                    </a>
                </div>

            @endif

        </div>
    </div>

    {{-- QUICK ACTION --}}
    <div class="accounting-section quick-action-card">
        <div class="accounting-section-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="mb-1 quick-action-title">
                        <i class="fas fa-book-open mr-2"></i> Daily Cashbook
                    </h5>
                    <p class="mb-md-0 quick-action-desc">
                        Manage daily cash transactions, credit entries, debit entries and closing balance.
                    </p>
                </div>

                <div class="col-md-4 text-md-right mt-3 mt-md-0">
                    <a href="{{ route('accounting.cashbook.index') }}"
                       class="hero-cta-btn">
                        Open Daily Cashbook
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection