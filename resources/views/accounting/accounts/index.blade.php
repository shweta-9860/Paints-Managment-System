@extends('layouts.app')

@section('title', 'Financial Accounts')
@section('page_title', 'Financial Accounts')
@section('page_subtitle', 'Manage Cash, Bank and UPI accounts')

@section('content')

<style>
.accounts-page {
    --ac-ink: #13112b;
    --ac-muted: #5c647d;
    --ac-cyan: #06b6d4;
    --ac-violet: #7c3aed;
    --ac-magenta: #ec4899;
    --ac-emerald: #10b981;
    --ac-amber: #f59e0b;
    --ac-cobalt: #2563eb;
    --ac-border: #dde4ff;
    color: var(--ac-ink);
    padding: 14px 5px 30px;
    font-family: 'DM Sans', 'Manrope', sans-serif;
}

.accounts-page * {
    box-sizing: border-box;
}

/* ================================
   3D TACTILE STUDIO HERO
================================ */
.accounts-page .accounts-hero {
    position: relative;
    overflow: hidden;
    padding: 27px 30px;
    margin-bottom: 24px;
    border-radius: 24px;
    color: #fff;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
}

.accounts-page .accounts-hero:before {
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

.accounts-page .accounts-hero:after {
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

.accounts-page .hero-content {
    position: relative;
    z-index: 2;
}

.accounts-page .hero-eyebrow {
    color: #e0f7fa;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
    margin-bottom: 8px;
    text-transform: uppercase;
}

.accounts-page .hero-icon {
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

.accounts-page .page-heading {
    font-family: 'Manrope', sans-serif;
    font-size: 24px;
    font-weight: 800;
    color: #fff;
    margin: 0 0 6px;
    letter-spacing: -0.35px;
}

.accounts-page .page-description {
    color: #cbd5e1;
    font-size: 12.5px;
    margin: 0;
}

.accounts-page .add-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    border: 1px solid rgba(255, 255, 255, 0.28);
    color: #fff !important;
    padding: 10px 18px;
    border-radius: 13px;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none !important;
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    transition: all 0.22s ease;
}

.accounts-page .add-btn:hover {
    color: #fff !important;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.accounts-page .back-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    border: 1px solid var(--ac-border);
    color: var(--ac-ink) !important;
    padding: 10px 16px;
    border-radius: 13px;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none !important;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.12);
    transition: all 0.22s ease;
}

.accounts-page .back-btn:hover {
    background: #eef2ff;
    color: var(--ac-violet) !important;
    border-color: #c7d2fe;
    transform: translateY(-1px);
}

/* ================================
   3D TACTILE CLAY SUMMARY CARDS
================================ */
.accounts-page .account-card {
    position: relative;
    overflow: hidden;
    min-height: 142px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 22px;
    padding: 20px 21px;
    box-shadow:
        0 16px 32px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
        inset 0 -3px 6px rgba(148, 163, 184, 0.14);
    transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
    isolation: isolate;
}

.accounts-page .account-card:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow:
        0 24px 40px -12px rgba(30, 27, 75, 0.20),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
        inset 0 -3px 6px rgba(148, 163, 184, 0.16);
}

.accounts-page .cash-card {
    background: linear-gradient(145deg, #ffffff 0%, #dbeafe 100%);
}

.accounts-page .bank-card {
    background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
}

.accounts-page .upi-card {
    background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
}

.accounts-page .account-card-content {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
}

.accounts-page .account-icon {
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 16px;
    border: 1px solid rgba(255, 255, 255, 0.45);
}

.accounts-page .cash-card .account-icon {
    background: linear-gradient(145deg, #2563eb, #1d4ed8);
    box-shadow: 0 10px 20px -6px rgba(37, 99, 235, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.accounts-page .bank-card .account-icon {
    background: linear-gradient(145deg, #10b981, #059669);
    box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.accounts-page .upi-card .account-icon {
    background: linear-gradient(145deg, #7c3aed, #6d28d9);
    box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.accounts-page .account-title {
    color: var(--ac-muted);
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.65px;
    margin-bottom: 8px;
}

.accounts-page .account-balance {
    font-family: 'Manrope', sans-serif;
    color: var(--ac-ink);
    font-size: 23px;
    font-weight: 800;
    letter-spacing: -0.5px;
    word-break: break-word;
}

/* ================================
   MAIN PANEL
================================ */
.accounts-page .main-card {
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    overflow: hidden;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    transition: box-shadow 0.24s ease;
}

.accounts-page .main-card:hover {
    box-shadow:
        0 20px 38px -12px rgba(30, 27, 75, 0.18),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
}

.accounts-page .main-card-header {
    padding: 20px 24px;
    background: linear-gradient(110deg, #ffffff, #f8faff);
    border-bottom: 1px solid var(--ac-border);
}

.accounts-page .header-icon {
    width: 40px;
    height: 40px;
    flex-shrink: 0;
    border-radius: 13px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #fff;
    font-size: 15px;
    margin-right: 12px;
    box-shadow:
        0 8px 16px -6px rgba(124, 58, 237, 0.48),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.accounts-page .main-card-header h6 {
    font-family: 'Manrope', sans-serif;
    font-size: 16px;
    font-weight: 800;
    color: var(--ac-ink);
    margin: 0;
}

.accounts-page .main-card-header small {
    font-size: 11.5px;
    font-weight: 500;
    color: var(--ac-muted);
}

.accounts-page .total-badge {
    display: inline-flex;
    align-items: center;
    background: #f5f7ff;
    color: var(--ac-violet);
    border: 1px solid #ddd6fe;
    border-radius: 10px;
    padding: 7px 12px;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
}

/* ================================
   TABLE & SCROLLER
================================ */
.accounts-page .accounts-table-wrap {
    width: 100%;
    max-height: 460px;
    overflow: auto;
    background: #fff;
    scrollbar-width: thin;
    scrollbar-color: #c7d2fe #f5f7ff;
}

.accounts-page .accounts-table-wrap::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

.accounts-page .accounts-table-wrap::-webkit-scrollbar-track {
    background: #f5f7ff;
    border-radius: 10px;
}

.accounts-page .accounts-table-wrap::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, #06b6d4, #7c3aed);
    border-radius: 10px;
}

.accounts-page .accounts-table-wrap::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(180deg, #7c3aed, #ec4899);
}

.accounts-page .table {
    width: 100%;
    min-width: 920px;
    margin-bottom: 0;
    border-collapse: separate;
    border-spacing: 0;
}

.accounts-page .table thead th {
    position: sticky;
    top: 0;
    z-index: 3;
    background: #f5f7ff;
    color: var(--ac-muted);
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 0.65px;
    font-weight: 800;
    border-top: 0;
    border-bottom: 1px solid var(--ac-border);
    padding: 14px 14px;
    white-space: nowrap;
}

.accounts-page .table tbody td {
    vertical-align: middle;
    font-size: 12px;
    font-weight: 600;
    color: var(--ac-muted);
    padding: 14px 14px;
    border-top: 1px solid #eef2ff;
}

.accounts-page .table tbody tr:first-child td {
    border-top: none;
}

.accounts-page .table tbody tr {
    transition: background 0.18s ease;
}

.accounts-page .table tbody tr:hover td {
    background: #f8faff;
}

.accounts-page .account-name-icon {
    width: 38px;
    height: 38px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-right: 10px;
    background: #f5f7ff;
    border: 1px solid #ddd6fe;
    color: var(--ac-violet);
    font-size: 14px;
    flex-shrink: 0;
}

.accounts-page .account-name {
    font-family: 'Manrope', sans-serif;
    color: var(--ac-ink);
    font-size: 13px;
    font-weight: 800;
}

.accounts-page .account-number {
    color: var(--ac-muted);
    font-size: 10.5px;
    font-weight: 600;
    margin-left: 48px;
    margin-top: 3px;
}

.accounts-page .type-badge {
    display: inline-block;
    padding: 5px 11px;
    border-radius: 9px;
    font-size: 10.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}

.accounts-page .bank-details {
    color: var(--ac-muted);
    font-size: 12px;
    font-weight: 600;
    line-height: 1.75;
}

.accounts-page .bank-details i {
    color: var(--ac-violet);
    width: 16px;
}

.accounts-page .balance-value {
    font-family: 'Manrope', sans-serif;
    color: var(--ac-ink);
    font-size: 13px;
    font-weight: 800;
    white-space: nowrap;
}

.accounts-page .opening-value {
    color: var(--ac-muted);
    font-weight: 700;
    white-space: nowrap;
}

/* Status */
.accounts-page .status-badge {
    display: inline-flex;
    align-items: center;
    padding: 5px 10px;
    border-radius: 9px;
    font-size: 10.5px;
    font-weight: 800;
    white-space: nowrap;
}

.accounts-page .status-active {
    color: #065f46;
    background: #d1fae5;
    border: 1px solid #a7f3d0;
}

.accounts-page .status-inactive {
    color: var(--ac-muted);
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
}

.accounts-page .status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    display: inline-block;
    margin-right: 6px;
    background: currentColor;
}

/* Action Buttons */
.accounts-page .action-btn {
    width: 34px;
    height: 34px;
    padding: 0;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    border-radius: 10px;
    margin: 2px;
    font-size: 12px;
    transition: all 0.2s ease;
    cursor: pointer;
}

.accounts-page .action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px -4px rgba(30, 27, 75, 0.16);
}

.accounts-page .edit-btn {
    color: var(--ac-violet);
    border: 1px solid #ddd6fe;
    background: #f5f7ff;
}

.accounts-page .edit-btn:hover {
    color: #fff !important;
    background: var(--ac-violet);
    border-color: var(--ac-violet);
}

.accounts-page .deactivate-btn {
    color: #b45309;
    border: 1px solid #fde68a;
    background: #fef3c7;
}

.accounts-page .deactivate-btn:hover {
    color: #fff !important;
    background: var(--ac-amber);
    border-color: var(--ac-amber);
}

.accounts-page .delete-btn {
    color: #be185d;
    border: 1px solid #fbcfe8;
    background: #fce7f3;
}

.accounts-page .delete-btn:hover {
    color: #fff !important;
    background: var(--ac-magenta);
    border-color: var(--ac-magenta);
}

/* Empty State */
.accounts-page .empty-state {
    text-align: center;
    padding: 48px 15px;
    color: var(--ac-muted);
}

.accounts-page .empty-state-icon {
    width: 72px;
    height: 72px;
    border-radius: 22px;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    margin: 0 auto 15px;
    box-shadow:
        0 12px 24px -8px rgba(124, 58, 237, 0.45),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.accounts-page .empty-state h6 {
    font-family: 'Manrope', sans-serif;
    color: var(--ac-ink);
    font-size: 15px;
    font-weight: 800;
}

.accounts-page .empty-state p {
    font-size: 12px;
    font-weight: 500;
}

/* Alerts */
.accounts-page .alert {
    border-radius: 14px;
    font-size: 12.5px;
    font-weight: 600;
}

.accounts-page .alert-danger {
    background: #fce7f3;
    color: #be185d;
    border: 1px solid #fbcfe8;
    border-left: 4px solid var(--ac-magenta);
    box-shadow: 0 8px 20px -12px rgba(190, 24, 93, 0.25);
}

/* Pagination */
.accounts-page .pagination {
    margin-bottom: 0;
}

.accounts-page .page-link {
    color: var(--ac-ink);
    border-color: var(--ac-border);
    border-radius: 9px;
    margin: 0 2px;
    font-size: 12px;
    font-weight: 700;
}

.accounts-page .page-link:hover {
    background: #eef2ff;
    color: var(--ac-violet);
    border-color: #c7d2fe;
}

.accounts-page .page-item.active .page-link {
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border-color: var(--ac-violet);
    color: #fff;
}

/* Responsive */
@media(max-width:767px) {
    .accounts-page {
        padding: 10px 0 25px;
    }

    .accounts-page .accounts-hero {
        padding: 21px 18px;
        border-radius: 20px;
    }

    .accounts-page .page-heading {
        font-size: 20px;
    }

    .accounts-page .hero-icon {
        width: 44px;
        height: 44px;
        border-radius: 13px;
        font-size: 17px;
    }

    .accounts-page .hero-actions {
        margin-top: 16px;
        width: 100%;
    }

    .accounts-page .back-btn,
    .accounts-page .add-btn {
        flex: 1;
    }

    .accounts-page .account-balance {
        font-size: 21px;
    }

    .accounts-page .account-card {
        min-height: 132px;
        padding: 18px;
        border-radius: 20px;
    }

    .accounts-page .main-card {
        border-radius: 20px;
    }

    .accounts-page .main-card-header {
        padding: 18px 16px;
    }
}
</style>

<div class="accounts-page">

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- 3D TACTILE STUDIO HERO --}}
    <div class="accounts-hero">
        <div class="hero-content d-flex flex-wrap justify-content-between align-items-center">

            <div class="d-flex align-items-center">
                <div class="hero-icon mr-3">
                    <i class="fas fa-university"></i>
                </div>

                <div>
                    <div class="hero-eyebrow">
                        <i class="fas fa-wallet mr-1"></i>
                        FINANCE &amp; ACCOUNTING STUDIO
                    </div>
                    <h5 class="page-heading">Manage Financial Accounts</h5>
                    <div class="page-description">
                        Manage your cash, bank and UPI account balances
                    </div>
                </div>
            </div>

            <div class="hero-actions d-flex flex-wrap align-items-center">

                <a href="{{ route('accounting.dashboard') }}"
                   class="back-btn mr-2 mb-2 mb-md-0">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Back to Cashbook Dashboard
                </a>

                <a href="{{ route('accounting.accounts.create') }}"
                   class="add-btn mb-2 mb-md-0">
                    <i class="fas fa-plus mr-1"></i>
                    Add New Account
                </a>

            </div>
        </div>
    </div>

    {{-- Summary Calculations --}}
    @php
        $activeAccounts = $accounts->getCollection()->where('is_active', true);

        $cashTotal = $activeAccounts->where('account_type', 'cash')->sum('current_balance');
        $bankTotal = $activeAccounts->where('account_type', 'bank')->sum('current_balance');
        $upiTotal = $activeAccounts->where('account_type', 'upi')->sum('current_balance');
    @endphp

    {{-- Summary Cards --}}
    <div class="row mb-4">

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="account-card cash-card">
                <div class="account-card-content">
                    <div>
                        <div class="account-title">Total Cash Balance</div>

                        <div class="account-balance">
                            ₹{{ number_format((float)$cashTotal, 2) }}
                        </div>
                    </div>

                    <div class="account-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="account-card bank-card">
                <div class="account-card-content">
                    <div>
                        <div class="account-title">Total Bank Balance</div>

                        <div class="account-balance">
                            ₹{{ number_format((float)$bankTotal, 2) }}
                        </div>
                    </div>

                    <div class="account-icon">
                        <i class="fas fa-university"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="account-card upi-card">
                <div class="account-card-content">
                    <div>
                        <div class="account-title">Total UPI Balance</div>

                        <div class="account-balance">
                            ₹{{ number_format((float)$upiTotal, 2) }}
                        </div>
                    </div>

                    <div class="account-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Accounts Table --}}
    <div class="main-card">

        <div class="main-card-header d-flex flex-wrap justify-content-between align-items-center">

            <div class="d-flex align-items-center">
                <span class="header-icon">
                    <i class="fas fa-university"></i>
                </span>

                <div>
                    <h6>All Financial Accounts</h6>
                    <small>Account details and available balances</small>
                </div>
            </div>

            <span class="total-badge mt-2 mt-md-0">
                <i class="fas fa-list-ul mr-1"></i>
                {{ $accounts->total() }} Total Accounts
            </span>

        </div>

        <div class="accounts-table-wrap">

            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>Account</th>
                        <th>Type</th>
                        <th>Bank / UPI Details</th>
                        <th>Opening Balance</th>
                        <th>Current Balance</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($accounts as $account)

                        <tr>

                            {{-- Account Name --}}
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="account-name-icon">
                                        @if($account->account_type === 'cash')
                                            <i class="fas fa-wallet"></i>
                                        @elseif($account->account_type === 'bank')
                                            <i class="fas fa-university"></i>
                                        @else
                                            <i class="fas fa-mobile-alt"></i>
                                        @endif
                                    </span>

                                    <strong class="account-name">
                                        {{ $account->account_name }}
                                    </strong>
                                </div>

                                @if($account->account_number)
                                    <div class="account-number">
                                        A/C: {{ $account->account_number }}
                                    </div>
                                @endif
                            </td>

                            {{-- Account Type --}}
                            <td>
                                @php
                                    $typeColors = [
                                        'cash' => 'background:#dbeafe;color:#1d4ed8;border:1px solid #bfdbfe;',
                                        'bank' => 'background:#d1fae5;color:#065f46;border:1px solid #a7f3d0;',
                                        'upi' => 'background:#ede9fe;color:#6d28d9;border:1px solid #ddd6fe;',
                                    ];
                                @endphp

                                <span class="type-badge"
                                      style="{{ $typeColors[$account->account_type] ?? 'background:#f5f7ff;color:#5c647d;border:1px solid #dde4ff;' }}">
                                    {{ $account->account_type }}
                                </span>
                            </td>

                            {{-- Bank / UPI Details --}}
                            <td>
                                <div class="bank-details">

                                    @if($account->bank_name)
                                        <div>
                                            <i class="fas fa-university mr-1"></i>
                                            {{ $account->bank_name }}
                                        </div>
                                    @endif

                                    @if($account->upi_id)
                                        <div>
                                            <i class="fas fa-mobile-alt mr-1"></i>
                                            {{ $account->upi_id }}
                                        </div>
                                    @endif

                                    @if(!$account->bank_name && !$account->upi_id)
                                        <span class="text-muted">—</span>
                                    @endif

                                </div>
                            </td>

                            {{-- Opening Balance --}}
                            <td>
                                <span class="opening-value">
                                    ₹{{ number_format((float)$account->opening_balance, 2) }}
                                </span>
                            </td>

                            {{-- Current Balance --}}
                            <td>
                                <strong class="balance-value">
                                    ₹{{ number_format((float)$account->current_balance, 2) }}
                                </strong>
                            </td>

                            {{-- Status --}}
                            <td>
                                @if($account->is_active)
                                    <span class="status-badge status-active">
                                        <span class="status-dot"></span>
                                        Active
                                    </span>
                                @else
                                    <span class="status-badge status-inactive">
                                        <span class="status-dot"></span>
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="text-center">

                                {{-- Edit --}}
                                <a href="{{ route('accounting.accounts.edit', $account->id) }}"
                                   class="btn action-btn edit-btn"
                                   title="Edit Account">
                                    <i class="fas fa-edit"></i>
                                </a>

                                {{-- Deactivate --}}
                                @if($account->is_active)
                                    <form action="{{ route('accounting.accounts.destroy', $account->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to deactivate this account?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn action-btn deactivate-btn"
                                                title="Deactivate Account">
                                            <i class="fas fa-ban"></i>
                                        </button>
                                    </form>
                                @endif

                                {{-- Permanent Delete --}}
                                <form action="{{ route('accounting.accounts.delete', $account->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to permanently delete this account? This action cannot be undone.')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn action-btn delete-btn"
                                            title="Delete Account">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">

                                <div class="empty-state">

                                    <div class="empty-state-icon">
                                        <i class="fas fa-university"></i>
                                    </div>

                                    <h6>No Accounts Added Yet</h6>

                                    <p class="mb-3">
                                        Start by adding your first financial account.
                                    </p>

                                    <a href="{{ route('accounting.accounts.create') }}"
                                       class="add-btn btn-sm">
                                        <i class="fas fa-plus mr-1"></i>
                                        Add Account
                                    </a>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($accounts->hasPages())
            <div class="p-3 border-top" style="border-color:var(--ac-border) !important;">
                {{ $accounts->links() }}
            </div>
        @endif

    </div>

</div>

@endsection