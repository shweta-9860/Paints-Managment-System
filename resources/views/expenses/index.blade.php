@extends('layouts.app')

@section('title', 'Expense Management | ZapPaintPro')
@section('page_title', 'Expense Management')
@section('page_subtitle', 'Track, manage and monitor your shop expenses')

@section('content')

<style>
.expense-page {
    --exp-ink: #13112b;
    --exp-muted: #5c647d;
    --exp-cyan: #06b6d4;
    --exp-violet: #7c3aed;
    --exp-magenta: #ec4899;
    --exp-emerald: #10b981;
    --exp-amber: #f59e0b;
    --exp-cobalt: #2563eb;
    --exp-border: #dde4ff;

    padding: 14px 5px 30px;
    color: var(--exp-ink);
    font-family: 'DM Sans', 'Manrope', sans-serif;
}

.expense-page * {
    box-sizing: border-box;
}

/* =========================
   3D TACTILE STUDIO HERO
========================= */
.expense-page .expense-hero {
    position: relative;
    overflow: hidden;
    padding: 27px 30px;
    margin-bottom: 24px;
    border-radius: 24px;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
}

.expense-page .expense-hero:before {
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

.expense-page .expense-hero:after {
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

.expense-page .hero-content {
    position: relative;
    z-index: 2;
}

.expense-page .hero-eyebrow {
    color: #e0f7fa;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
    margin-bottom: 8px;
    text-transform: uppercase;
}

.expense-page .hero-icon {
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

.expense-page .expense-hero h4 {
    font-family: 'Manrope', sans-serif;
    color: #fff;
    font-weight: 800;
    font-size: 24px;
    margin: 0 0 6px;
    letter-spacing: -0.35px;
}

.expense-page .expense-hero p {
    color: #cbd5e1;
    font-size: 12.5px;
    margin: 0;
}

/* =========================
   BUTTONS
========================= */
.expense-page .btn-primary-custom {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    color: #fff !important;
    border: 1px solid rgba(255, 255, 255, 0.28);
    border-radius: 13px;
    padding: 10px 18px;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none !important;
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    transition: all 0.22s ease;
}

.expense-page .btn-primary-custom:hover {
    color: #fff !important;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.expense-page .btn-light-custom {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 38px;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    color: var(--exp-ink) !important;
    border: 1px solid var(--exp-border);
    border-radius: 12px;
    padding: 8px 15px;
    font-size: 11.5px;
    font-weight: 800;
    text-decoration: none !important;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    transition: all 0.2s ease;
}

.expense-page .btn-light-custom:hover {
    background: #eef2ff;
    color: var(--exp-violet) !important;
    border-color: #c7d2fe;
    transform: translateY(-1px);
}

/* =========================
   3D TACTILE CLAY STAT CARDS
========================= */
.expense-page .stat-card {
    position: relative;
    overflow: hidden;
    border-radius: 22px;
    padding: 21px 22px;
    height: 100%;
    border: 1px solid rgba(255, 255, 255, 0.92);
    box-shadow:
        0 16px 32px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
        inset 0 -3px 6px rgba(148, 163, 184, 0.14);
    transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
    isolation: isolate;
}

.expense-page .stat-card:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow:
        0 24px 40px -12px rgba(30, 27, 75, 0.20),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
        inset 0 -3px 6px rgba(148, 163, 184, 0.16);
}

.expense-page .stat-purple {
    background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
}

.expense-page .stat-orange {
    background: linear-gradient(145deg, #ffffff 0%, #fef3c7 100%);
}

.expense-page .stat-teal {
    background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
}

.expense-page .stat-top,
.expense-page .stat-label,
.expense-page .stat-value {
    position: relative;
    z-index: 2;
}

.expense-page .stat-icon {
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    font-size: 16px;
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.45);
}

.expense-page .stat-purple .stat-icon {
    background: linear-gradient(145deg, #7c3aed, #6d28d9);
    box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.expense-page .stat-orange .stat-icon {
    background: linear-gradient(145deg, #f59e0b, #d97706);
    box-shadow: 0 10px 20px -6px rgba(245, 158, 11, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.expense-page .stat-teal .stat-icon {
    background: linear-gradient(145deg, #10b981, #059669);
    box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.expense-page .stat-tag {
    color: var(--exp-ink);
    background: rgba(255, 255, 255, 0.78);
    border: 1px solid var(--exp-border);
    border-radius: 20px;
    padding: 4px 10px;
    font-size: 10px;
    font-weight: 800;
}

.expense-page .stat-label {
    color: var(--exp-muted);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.65px;
    margin-top: 16px;
    text-transform: uppercase;
}

.expense-page .stat-value {
    font-family: 'Manrope', sans-serif;
    color: var(--exp-ink);
    font-size: 25px;
    font-weight: 800;
    margin-top: 5px;
    letter-spacing: -0.5px;
}

/* =========================
   EXPENSE PANEL
========================= */
.expense-page .expense-panel {
    background: rgba(255, 255, 255, 0.94);
    border-radius: 24px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    overflow: hidden;
    transition: box-shadow 0.24s ease;
}

.expense-page .expense-panel:hover {
    box-shadow:
        0 20px 38px -12px rgba(30, 27, 75, 0.18),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
}

.expense-page .panel-heading {
    padding: 20px 24px;
    border-bottom: 1px solid var(--exp-border);
    background: linear-gradient(110deg, #ffffff, #f8faff);
}

.expense-page .panel-heading h5 {
    font-family: 'Manrope', sans-serif;
    font-size: 16px;
    font-weight: 800;
    margin: 0 0 3px;
    color: var(--exp-ink);
}

.expense-page .panel-heading small {
    font-size: 11.5px;
    font-weight: 500;
    color: var(--exp-muted) !important;
}

.expense-page .record-count {
    color: var(--exp-violet);
    background: #f5f7ff;
    border: 1px solid #ddd6fe;
    padding: 7px 12px;
    border-radius: 10px;
    font-size: 11px;
    font-weight: 800;
}

/* =========================
   FILTERS
========================= */
.expense-page .filter-area {
    padding: 18px 24px;
    background: #f8faff;
    border-bottom: 1px solid var(--exp-border);
}

.expense-page .filter-area label {
    color: var(--exp-ink);
    font-size: 11px;
    font-weight: 800;
    margin-bottom: 6px;
    display: block;
}

.expense-page .form-control {
    height: 42px;
    border: 1px solid var(--exp-border);
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
    color: var(--exp-ink);
    background: #fff;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: all 0.2s ease;
}

.expense-page .form-control:hover {
    border-color: #c7d2fe;
}

.expense-page .form-control:focus {
    border-color: var(--exp-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    outline: none;
}

.expense-page .form-control::placeholder {
    color: #94a3b8;
    font-weight: 500;
}

/* =========================
   TABLE & SCROLLER
========================= */
.expense-page .expense-table-body-wrap {
    padding: 20px 24px 8px;
}

.expense-page .expense-table-wrap {
    width: 100%;
    max-height: 460px;
    overflow: auto;
    border: 1px solid var(--exp-border);
    border-radius: 14px;
    background: #fff;
    scrollbar-width: thin;
    scrollbar-color: #c7d2fe #f5f7ff;
}

.expense-page .expense-table-wrap::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

.expense-page .expense-table-wrap::-webkit-scrollbar-track {
    background: #f5f7ff;
    border-radius: 10px;
}

.expense-page .expense-table-wrap::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, #06b6d4, #7c3aed);
    border-radius: 10px;
}

.expense-page .expense-table-wrap::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(180deg, #7c3aed, #ec4899);
}

.expense-page .table {
    width: 100%;
    min-width: 920px;
    margin-bottom: 0;
    background: #fff;
    border-collapse: separate;
    border-spacing: 0;
}

.expense-page .table thead th {
    position: sticky;
    top: 0;
    z-index: 3;
    background: #f5f7ff;
    color: var(--exp-muted);
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 0.65px;
    font-weight: 800;
    border-top: 0;
    border-bottom: 1px solid var(--exp-border);
    padding: 14px 16px;
    white-space: nowrap;
}

.expense-page .table tbody td {
    padding: 14px 16px;
    vertical-align: middle;
    border-top: 1px solid #eef2ff;
    font-size: 12.5px;
    font-weight: 600;
    color: var(--exp-muted);
}

.expense-page .table tbody tr:first-child td {
    border-top: none;
}

.expense-page .table tbody tr {
    transition: background 0.18s ease;
}

.expense-page .table tbody tr:hover td {
    background: #f8faff;
}

.expense-page .expense-title {
    font-family: 'Manrope', sans-serif;
    font-weight: 800;
    color: var(--exp-ink);
    font-size: 12.5px;
}

.expense-page .expense-subtitle {
    font-size: 10.5px;
    font-weight: 500;
    color: var(--exp-muted);
    margin-top: 3px;
}

.expense-page .category-badge {
    display: inline-block;
    background: #f5f7ff;
    color: var(--exp-violet);
    border: 1px solid #ddd6fe;
    padding: 5px 10px;
    border-radius: 9px;
    font-size: 10.5px;
    font-weight: 800;
    white-space: nowrap;
}

.expense-page .mode-badge {
    display: inline-block;
    background: #eef2ff;
    color: var(--exp-cobalt);
    border: 1px solid #c7d2fe;
    padding: 5px 10px;
    border-radius: 9px;
    font-size: 10.5px;
    font-weight: 800;
    white-space: nowrap;
}

.expense-page .amount {
    font-family: 'Manrope', sans-serif;
    font-size: 13px;
    font-weight: 800;
    color: var(--exp-ink);
    white-space: nowrap;
}

.expense-page .action-btn {
    width: 34px;
    height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #f5f7ff;
    color: var(--exp-violet) !important;
    border: 1px solid #ddd6fe;
    margin-right: 4px;
    font-size: 11.5px;
    text-decoration: none !important;
    box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.12);
    transition: all 0.2s ease;
    cursor: pointer;
}

.expense-page .action-btn:hover {
    background: var(--exp-violet);
    border-color: var(--exp-violet);
    color: #fff !important;
    transform: translateY(-2px);
}

.expense-page .delete-btn {
    background: #fce7f3;
    color: #be185d !important;
    border-color: #fbcfe8;
    margin-right: 0;
}

.expense-page .delete-btn:hover {
    background: #be185d;
    border-color: #be185d;
    color: #fff !important;
}

/* =========================
   EMPTY STATE
========================= */
.expense-page .empty-state {
    padding: 48px 20px;
    text-align: center;
}

.expense-page .empty-icon {
    width: 72px;
    height: 72px;
    margin: auto;
    border-radius: 22px;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    box-shadow:
        0 12px 24px -8px rgba(124, 58, 237, 0.45),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.expense-page .empty-state h6 {
    font-family: 'Manrope', sans-serif;
    color: var(--exp-ink);
    font-weight: 800;
    font-size: 16px;
}

/* =========================
   PAGINATION
========================= */
.expense-page .pagination {
    margin-bottom: 0;
}

.expense-page .page-link {
    border: 1px solid var(--exp-border);
    border-radius: 10px !important;
    margin: 0 2px;
    color: var(--exp-ink);
    font-size: 11.5px;
    font-weight: 700;
    transition: all 0.2s ease;
}

.expense-page .page-link:hover {
    background: #eef2ff;
    border-color: #c7d2fe;
    color: var(--exp-violet);
}

.expense-page .page-item.active .page-link {
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border-color: transparent;
    color: #fff;
}

/* =========================
   ALERTS
========================= */
.expense-page .alert {
    border-radius: 14px;
    font-size: 12.5px;
    font-weight: 600;
}

.expense-page .alert-danger {
    background: #fce7f3;
    color: #be185d;
    border: 1px solid #fbcfe8;
    border-left: 4px solid var(--exp-magenta);
    box-shadow: 0 8px 20px -12px rgba(190, 24, 93, 0.25);
}

/* =========================
   RESPONSIVE
========================= */
@media(max-width: 767px) {
    .expense-page {
        padding: 10px 0 25px;
    }

    .expense-page .expense-hero {
        padding: 21px 18px;
        border-radius: 20px;
    }

    .expense-page .expense-hero h4 {
        font-size: 20px;
    }

    .expense-page .stat-value {
        font-size: 22px;
    }

    .expense-page .expense-panel {
        border-radius: 20px;
    }

    .expense-page .panel-heading,
    .expense-page .filter-area {
        padding: 17px;
    }

    .expense-page .expense-table-body-wrap {
        padding: 16px 17px 8px;
    }

    .expense-page .table tbody td {
        padding: 13px 12px;
    }

    .expense-page .hero-actions {
        margin-top: 16px;
        width: 100%;
    }

    .expense-page .hero-actions .btn {
        width: 100%;
    }
}
</style>

<div class="expense-page">

    {{-- SUCCESS / ERROR MESSAGES --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    {{-- 3D TACTILE STUDIO HERO --}}
    <div class="expense-hero">
        <div class="hero-content d-flex justify-content-between align-items-center flex-wrap">

            <div class="d-flex align-items-center">
                <div class="hero-icon mr-3">
                    <i class="fas fa-wallet"></i>
                </div>

                <div>
                    <div class="hero-eyebrow">
                        <i class="fas fa-wallet mr-1"></i>
                        FINANCE &amp; EXPENSE STUDIO
                    </div>
                    <h4>Expense Management</h4>
                    <p>Track, manage and monitor your shop expenses</p>
                </div>
            </div>

            <div class="hero-actions">
                <a href="{{ route('expenses.create') }}" class="btn btn-primary-custom">
                    <i class="fas fa-plus mr-2"></i>
                    Add New Expense
                </a>
            </div>

        </div>
    </div>

    {{-- STATISTICS --}}
    <div class="row mb-4">

        <div class="col-xl-4 col-md-4 col-sm-6 mb-3">
            <div class="stat-card stat-purple">
                <div class="stat-top d-flex justify-content-between align-items-center">
                    <div class="stat-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <span class="stat-tag">Filtered Records</span>
                </div>

                <div class="stat-label">TOTAL FILTERED EXPENSES</div>
                <div class="stat-value">
                    ₹{{ number_format((float)$totalExpenses, 2) }}
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-4 col-sm-6 mb-3">
            <div class="stat-card stat-orange">
                <div class="stat-top d-flex justify-content-between align-items-center">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <span class="stat-tag">Today</span>
                </div>

                <div class="stat-label">TODAY'S EXPENSES</div>
                <div class="stat-value">
                    ₹{{ number_format((float)$todayExpenses, 2) }}
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-4 col-sm-6 mb-3">
            <div class="stat-card stat-teal">
                <div class="stat-top d-flex justify-content-between align-items-center">
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <span class="stat-tag">This Month</span>
                </div>

                <div class="stat-label">MONTHLY EXPENSES</div>
                <div class="stat-value">
                    ₹{{ number_format((float)$monthlyExpenses, 2) }}
                </div>
            </div>
        </div>

    </div>

    {{-- EXPENSE TABLE --}}
    <div class="expense-panel">

        <div class="panel-heading d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h5>
                    <i class="fas fa-receipt mr-2" style="color:var(--exp-violet);"></i>
                    Expense Records
                </h5>
                <small>Manage all recorded shop expenses</small>
            </div>

            <span class="record-count mt-2 mt-md-0">
                <i class="fas fa-list-ul mr-1"></i>
                {{ $totalRecords }} Records
            </span>
        </div>

        {{-- FILTERS --}}
        <div class="filter-area">
            <form method="GET" action="{{ route('expenses.index') }}">
                <div class="row align-items-end">

                    <div class="col-lg-3 col-md-6 mb-2">
                        <label>Search</label>
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search expense..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-lg-2 col-md-6 mb-2">
                        <label>Category</label>
                        <select name="category_id" class="form-control">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6 mb-2">
                        <label>Payment Mode</label>
                        <select name="payment_mode" class="form-control">
                            <option value="">All Modes</option>
                            @foreach($paymentModes as $key => $label)
                                <option value="{{ $key }}"
                                    {{ request('payment_mode') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6 mb-2">
                        <label>From Date</label>
                        <input type="date"
                               name="from_date"
                               class="form-control"
                               value="{{ request('from_date') }}">
                    </div>

                    <div class="col-lg-2 col-md-6 mb-2">
                        <label>To Date</label>
                        <input type="date"
                               name="to_date"
                               class="form-control"
                               value="{{ request('to_date') }}">
                    </div>

                    <div class="col-lg-1 col-md-6 mb-2">
                        <button type="submit" class="btn btn-primary-custom w-100">
                            <i class="fas fa-filter"></i>
                        </button>
                    </div>

                </div>

                <div class="mt-2">
                    <a href="{{ route('expenses.index') }}" class="btn btn-light-custom">
                        <i class="fas fa-rotate-left mr-1"></i>
                        Reset Filters
                    </a>
                </div>
            </form>
        </div>

        {{-- TABLE --}}
        <div class="expense-table-body-wrap">
            <div class="expense-table-wrap">

                <table class="table">
                    <thead>
                        <tr>
                            <th>Expense Details</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Payment Mode</th>
                            <th>Amount</th>
                            <th>Created By</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($expenses as $expense)

                            <tr>
                                <td>
                                    <div class="expense-title">
                                        {{ $expense->title }}
                                    </div>
                                    <div class="expense-subtitle">
                                        #EXP-{{ str_pad($expense->id, 5, '0', STR_PAD_LEFT) }}
                                        @if($expense->payment_reference)
                                            | Ref: {{ $expense->payment_reference }}
                                        @endif
                                    </div>
                                </td>

                                <td>
                                    <span class="category-badge">
                                        {{ $expense->category->name ?? 'Uncategorized' }}
                                    </span>
                                </td>

                                <td style="white-space:nowrap;">
                                    {{ $expense->expense_date->format('d M Y') }}
                                </td>

                                <td>
                                    <span class="mode-badge">
                                        {{ $paymentModes[$expense->payment_mode] ?? ucfirst($expense->payment_mode) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="amount">
                                        ₹{{ number_format((float)$expense->amount, 2) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $expense->createdBy->name ?? 'System' }}
                                </td>

                                <td class="text-center" style="white-space:nowrap;">

                                    <a href="{{ route('expenses.show', $expense) }}"
                                       class="action-btn"
                                       title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('expenses.edit', $expense) }}"
                                       class="action-btn"
                                       title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </a>

                                    <form action="{{ route('expenses.destroy', $expense) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this expense?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="action-btn delete-btn"
                                                title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>

                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <div class="empty-icon">
                                            <i class="fas fa-receipt"></i>
                                        </div>

                                        <h6 class="mt-3">No Expenses Found</h6>

                                        <p class="text-muted" style="font-size:12px;">
                                            No expense records match your search.
                                            Start by adding your first expense.
                                        </p>

                                        <a href="{{ route('expenses.create') }}"
                                           class="btn btn-primary-custom mt-2">
                                            <i class="fas fa-plus mr-1"></i>
                                            Add First Expense
                                        </a>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>
        </div>

        {{-- PAGINATION --}}
        @if($expenses->hasPages())
            <div class="p-3 d-flex justify-content-between align-items-center flex-wrap">
                <small class="text-muted mb-2">
                    Showing {{ $expenses->firstItem() }} to
                    {{ $expenses->lastItem() }} of {{ $expenses->total() }} records
                </small>

                <div>
                    {{ $expenses->links() }}
                </div>
            </div>
        @endif

    </div>

</div>

@endsection