@extends('superadmin.layouts.app')

@section('content')

@php
    $totalShops = $totalShops ?? 0;
    $activeShops = $activeShops ?? 0;
    $inactiveShops = $inactiveShops ?? 0;
    $totalBranches = $totalBranches ?? 0;
    $totalShopAdmins = $totalShopAdmins ?? 0;

    $activePercentage = $totalShops > 0
        ? round(($activeShops / $totalShops) * 100, 1)
        : 0;

    $inactivePercentage = $totalShops > 0
        ? round(($inactiveShops / $totalShops) * 100, 1)
        : 0;

    $statusActiveCount = $statusActiveCount ?? 0;
    $statusInactiveCount = $statusInactiveCount ?? 0;

    $statusTotal = $statusActiveCount + $statusInactiveCount;

    $statusActivePercentage = $statusTotal > 0
        ? round(($statusActiveCount / $statusTotal) * 100, 1)
        : 0;

    $statusInactivePercentage = $statusTotal > 0
        ? round(($statusInactiveCount / $statusTotal) * 100, 1)
        : 0;

    $statusDonutBackground = $statusTotal > 0
        ? "conic-gradient(#10b981 0% {$statusActivePercentage}%, #f43f5e {$statusActivePercentage}% 100%)"
        : "#e2e8f0";
@endphp

<style>
    .sa-aurora-dash {
        --ink: #0f172a;
        --muted: #64748b;
        --glass: rgba(255, 255, 255, 0.88);
        --glass-border: rgba(226, 232, 240, 0.95);
        --primary: #4f46e5;
        --primary-2: #7c3aed;
        --cyan: #06b6d4;
        --emerald: #10b981;
        --rose: #f43f5e;
        --amber: #f59e0b;
        font-family: 'Manrope', 'Inter', sans-serif;
        color: var(--ink);
        padding-bottom: 24px;
    }

    .sa-aurora-dash * {
        box-sizing: border-box;
    }

    /* =========================================
       1. AURORA GLASS HERO BANNER
    ========================================= */
    .sa-aurora-hero {
        position: relative;
        overflow: hidden;
        border-radius: 24px;
        padding: 28px 32px;
        min-height: 192px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
        color: #ffffff;
        background-image:
            radial-gradient(circle at 12% 20%, rgba(6, 182, 212, 0.35), transparent 42%),
            radial-gradient(circle at 85% 25%, rgba(124, 58, 237, 0.35), transparent 45%),
            linear-gradient(125deg, rgba(15, 23, 42, 0.90) 0%, rgba(30, 27, 75, 0.82) 55%, rgba(15, 23, 42, 0.65) 100%),
            url("{{ asset('storage/images/img1.jpg') }}");
        background-size: cover;
        background-position: center;
        box-shadow: 0 20px 42px -16px rgba(15, 23, 42, 0.40);
        border: 1px solid rgba(255, 255, 255, 0.14);
    }

    .sa-aurora-hero-left {
        position: relative;
        z-index: 2;
        max-width: 620px;
    }

    .sa-aurora-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 13px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.7px;
        text-transform: uppercase;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.24);
        color: #a5f3fc;
        margin-bottom: 10px;
        backdrop-filter: blur(8px);
    }

    .sa-aurora-hero-left h3 {
        margin: 0 0 6px;
        font-size: 26px;
        font-weight: 800;
        letter-spacing: -0.5px;
        color: #ffffff;
    }

    .sa-aurora-hero-left p {
        margin: 0;
        font-size: 13px;
        color: #e2e8f0;
        line-height: 1.5;
    }

    .sa-aurora-hero-right {
        position: relative;
        z-index: 2;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 10px;
    }

    .sa-glass-date {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        color: #ffffff;
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.26);
        backdrop-filter: blur(10px);
    }

    .sa-hero-counters {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .sa-hero-counter {
        padding: 8px 14px;
        border-radius: 14px;
        background: rgba(15, 23, 42, 0.62);
        border: 1px solid rgba(255, 255, 255, 0.16);
        backdrop-filter: blur(8px);
        font-size: 11px;
        color: #cbd5e1;
    }

    .sa-hero-counter strong {
        color: #67e8f9;
        font-weight: 800;
        margin-left: 4px;
    }

    /* =========================================
       2. MODERN KPI GRID
    ========================================= */
    .sa-kpi-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }

    .sa-kpi-card {
        position: relative;
        background: var(--glass);
        backdrop-filter: blur(12px);
        border: 1px solid var(--glass-border);
        border-radius: 22px;
        padding: 18px 18px 16px;
        min-height: 152px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 12px 28px -14px rgba(15, 23, 42, 0.12);
        transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.24s ease;
        overflow: hidden;
    }

    .sa-kpi-card::after {
        content: "";
        position: absolute;
        width: 96px;
        height: 96px;
        border-radius: 50%;
        right: -28px;
        bottom: -34px;
        background: var(--glow);
        opacity: 0.16;
        pointer-events: none;
    }

    .sa-kpi-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 34px -14px rgba(15, 23, 42, 0.18);
    }

    .sa-kpi-card.k-blue { --grad: linear-gradient(135deg, #3b82f6, #2563eb); --glow: #2563eb; --sub-fg: #2563eb; }
    .sa-kpi-card.k-teal { --grad: linear-gradient(135deg, #10b981, #059669); --glow: #10b981; --sub-fg: #059669; }
    .sa-kpi-card.k-rose { --grad: linear-gradient(135deg, #fb7185, #e11d48); --glow: #e11d48; --sub-fg: #e11d48; }
    .sa-kpi-card.k-amber { --grad: linear-gradient(135deg, #fbbf24, #d97706); --glow: #d97706; --sub-fg: #b45309; }
    .sa-kpi-card.k-violet { --grad: linear-gradient(135deg, #8b5cf6, #6d28d9); --glow: #7c3aed; --sub-fg: #6d28d9; }

    .sa-kpi-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .sa-kpi-title {
        margin: 0;
        font-size: 12px;
        font-weight: 700;
        color: var(--muted);
    }

    .sa-kpi-icon {
        width: 40px;
        height: 40px;
        border-radius: 13px;
        background: var(--grad);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        box-shadow: 0 8px 16px -6px var(--glow);
        flex-shrink: 0;
    }

    .sa-kpi-num {
        font-size: 29px;
        font-weight: 800;
        letter-spacing: -0.6px;
        line-height: 1.1;
        color: var(--ink);
        margin: 8px 0 6px;
    }

    .sa-kpi-meta {
        font-size: 11px;
        font-weight: 700;
        color: var(--sub-fg);
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    /* =========================================
       3. PANELS & WORKSPACE
    ========================================= */
    .sa-panel {
        background: var(--glass);
        backdrop-filter: blur(12px);
        border: 1px solid var(--glass-border);
        border-radius: 22px;
        padding: 22px;
        margin-bottom: 20px;
        box-shadow: 0 12px 28px -14px rgba(15, 23, 42, 0.10);
    }

    .sa-panel-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .sa-panel-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .sa-panel-badge {
        width: 42px;
        height: 42px;
        border-radius: 13px;
        background: linear-gradient(135deg, #eef2ff, #e0e7ff);
        color: var(--primary);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .sa-panel-title {
        margin: 0;
        font-size: 16px;
        font-weight: 800;
        color: var(--ink);
    }

    .sa-panel-sub {
        margin: 2px 0 0;
        font-size: 12px;
        color: var(--muted);
    }

    /* SWITCHER FORM */
    .sa-label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: var(--ink);
        margin-bottom: 6px;
    }

    .sa-select {
        height: 44px !important;
        border-radius: 12px !important;
        border: 1px solid #cbd5e1 !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        color: var(--ink) !important;
        background-color: #ffffff !important;
    }

    .sa-select:focus {
        border-color: var(--primary) !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12) !important;
    }

    .sa-select:disabled {
        background-color: #f1f5f9 !important;
        cursor: not-allowed;
    }

    .sa-scope-banner {
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.06) 0%, rgba(6, 182, 212, 0.08) 100%);
        border: 1px solid rgba(99, 102, 241, 0.22);
        border-radius: 16px;
        padding: 14px 16px;
    }

    .sa-scope-eyebrow {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.7px;
        text-transform: uppercase;
        color: var(--primary);
    }

    .sa-scope-name {
        font-size: 16px;
        font-weight: 800;
        color: var(--ink);
        margin: 3px 0;
        word-break: break-word;
    }

    .sa-scope-caption {
        font-size: 11.5px;
        color: var(--muted);
    }

    .sa-btn-grad {
        background: linear-gradient(135deg, var(--primary), var(--primary-2));
        color: #ffffff;
        border: 0;
        border-radius: 12px;
        padding: 9px 18px;
        font-size: 12.5px;
        font-weight: 700;
        box-shadow: 0 8px 18px -6px rgba(79, 70, 229, 0.45);
    }

    .sa-btn-grad:hover {
        color: #ffffff;
        filter: brightness(1.05);
    }

    .sa-btn-outline {
        background: #ffffff;
        color: var(--ink);
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 9px 16px;
        font-size: 12.5px;
        font-weight: 700;
    }

    .sa-btn-outline:hover {
        background: #f8fafc;
        color: var(--ink);
    }

    /* DONUT & BARS */
    .sa-donut-stage {
        display: flex;
        justify-content: center;
        padding: 8px 0 16px;
    }

    .sa-donut-circle {
        width: 152px;
        height: 152px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 12px 24px -10px rgba(15, 23, 42, 0.16);
    }

    .sa-donut-center {
        width: 108px;
        height: 108px;
        border-radius: 50%;
        background: #ffffff;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .sa-donut-center strong {
        font-size: 22px;
        font-weight: 800;
        color: var(--ink);
    }

    .sa-donut-center span {
        font-size: 11px;
        font-weight: 700;
        color: var(--muted);
    }

    .sa-stat-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 9px 0;
        border-top: 1px solid #f1f5f9;
        font-size: 12.5px;
        font-weight: 600;
    }

    .sa-bullet {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 8px;
    }

    .sa-bar-track {
        height: 6px;
        width: 100%;
        border-radius: 999px;
        background: #f1f5f9;
        overflow: hidden;
        margin-top: 6px;
    }

    .sa-bar-fill {
        height: 100%;
        border-radius: 999px;
    }

    /* TABLE */
    .sa-table-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        background: #ffffff;
    }

    .sa-modern-table {
        margin: 0;
        font-size: 12px;
    }

    .sa-modern-table thead th {
        background: #f8fafc;
        color: var(--muted);
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        border-top: 0;
        border-bottom: 1px solid #e2e8f0;
        padding: 11px 12px;
        white-space: nowrap;
    }

    .sa-modern-table tbody td {
        padding: 11px 12px;
        vertical-align: middle;
        border-top: 1px solid #f1f5f9;
        color: var(--ink);
    }

    .sa-modern-table tbody tr:hover {
        background: #f8fafc;
    }

    .sa-initial {
        width: 30px;
        height: 30px;
        border-radius: 10px;
        background: linear-gradient(135deg, #eef2ff, #e0e7ff);
        color: var(--primary);
        font-size: 11.5px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 9px;
        flex-shrink: 0;
    }

    .sa-pill-ok {
        background: #dcfce7;
        color: #15803d;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 700;
    }

    .sa-pill-no {
        background: #ffe4e6;
        color: #be123c;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 700;
    }

    .sa-pill-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        border-radius: 999px;
        background: #eef2ff;
        color: var(--primary);
        font-size: 11.5px;
        font-weight: 700;
        text-decoration: none !important;
    }

    .sa-pill-btn:hover {
        background: var(--primary);
        color: #ffffff;
    }

    /* EXECUTIVE BRAND CARD */
    .sa-exec-card {
        min-height: 274px;
        height: calc(100% - 20px);
        border-radius: 22px;
        padding: 26px 22px;
        background:
            radial-gradient(circle at 85% 15%, rgba(6, 182, 212, 0.28), transparent 45%),
            linear-gradient(155deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        color: #ffffff;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        box-shadow: 0 16px 32px -14px rgba(15, 23, 42, 0.35);
    }

    .sa-exec-icon {
        width: 58px;
        height: 58px;
        border-radius: 18px;
        background: rgba(251, 191, 36, 0.16);
        border: 1px solid rgba(251, 191, 36, 0.36);
        color: #fbbf24;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 14px;
    }

    .sa-exec-card h4 {
        margin: 0 0 4px;
        font-size: 22px;
        font-weight: 800;
        color: #ffffff;
    }

    .sa-exec-role {
        font-size: 13px;
        font-weight: 700;
        color: #67e8f9;
        margin-bottom: 10px;
    }

    .sa-exec-card p {
        margin: 0;
        font-size: 12px;
        color: #cbd5e1;
    }

    /* =========================================
       RESPONSIVE
    ========================================= */
    @media (max-width: 1199px) {
        .sa-kpi-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 767px) {
        .sa-aurora-hero {
            padding: 22px 20px;
            border-radius: 20px;
        }

        .sa-aurora-hero-left h3 {
            font-size: 21px;
        }

        .sa-aurora-hero-right {
            align-items: flex-start;
        }

        .sa-kpi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .sa-kpi-num {
            font-size: 24px;
        }

        .sa-panel {
            padding: 16px;
        }

        .sa-exec-card {
            height: auto;
            min-height: 210px;
            margin-bottom: 20px;
        }
    }

    @media (max-width: 460px) {
        .sa-kpi-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="sa-aurora-dash">

    {{-- HERO --}}
    <div class="sa-aurora-hero">
        <div class="sa-aurora-hero-left">
            <div class="sa-aurora-pill">
                <i class="fas fa-sparkles"></i> ZapPaintPro Studio Control
            </div>
            <h3>Welcome Back, Super Admin! 👋</h3>
            <p>Here's what's happening with ZapPaintPro today across shops, branches, and admin accounts.</p>
        </div>

        <div class="sa-aurora-hero-right">
            <div class="sa-glass-date">
                <i class="far fa-calendar-alt"></i>
                {{ now()->format('d M Y') }}
            </div>
            <div class="sa-hero-counters">
                <div class="sa-hero-counter">Active: <strong>{{ $activePercentage }}%</strong></div>
                <div class="sa-hero-counter">Branches: <strong>{{ number_format($totalBranches) }}</strong></div>
                <div class="sa-hero-counter">Admins: <strong>{{ number_format($totalShopAdmins) }}</strong></div>
            </div>
        </div>
    </div>

    {{-- KPI CARDS --}}
    <div class="sa-kpi-grid">
        <div class="sa-kpi-card k-blue">
            <div class="sa-kpi-top">
                <h6 class="sa-kpi-title">Total Shops</h6>
                <span class="sa-kpi-icon"><i class="fas fa-store"></i></span>
            </div>
            <div class="sa-kpi-num">{{ number_format($totalShops) }}</div>
            <div class="sa-kpi-meta"><i class="fas fa-chart-line"></i> Registered Shops</div>
        </div>

        <div class="sa-kpi-card k-teal">
            <div class="sa-kpi-top">
                <h6 class="sa-kpi-title">Active Shops</h6>
                <span class="sa-kpi-icon"><i class="fas fa-check-circle"></i></span>
            </div>
            <div class="sa-kpi-num">{{ number_format($activeShops) }}</div>
            <div class="sa-kpi-meta">{{ $activePercentage }}% Active</div>
        </div>

        <div class="sa-kpi-card k-rose">
            <div class="sa-kpi-top">
                <h6 class="sa-kpi-title">Inactive Shops</h6>
                <span class="sa-kpi-icon"><i class="fas fa-ban"></i></span>
            </div>
            <div class="sa-kpi-num">{{ number_format($inactiveShops) }}</div>
            <div class="sa-kpi-meta">{{ $inactivePercentage }}% Inactive</div>
        </div>

        <div class="sa-kpi-card k-amber">
            <div class="sa-kpi-top">
                <h6 class="sa-kpi-title">Total Branches</h6>
                <span class="sa-kpi-icon"><i class="fas fa-sitemap"></i></span>
            </div>
            <div class="sa-kpi-num">{{ number_format($totalBranches) }}</div>
            <div class="sa-kpi-meta">{{ $selectedBranch ? 'Selected Branch' : 'Across Selected Shops' }}</div>
        </div>

        <div class="sa-kpi-card k-violet">
            <div class="sa-kpi-top">
                <h6 class="sa-kpi-title">Shop Admins</h6>
                <span class="sa-kpi-icon"><i class="fas fa-users"></i></span>
            </div>
            <div class="sa-kpi-num">{{ number_format($totalShopAdmins) }}</div>
            <div class="sa-kpi-meta">Matching Selection</div>
        </div>
    </div>

    {{-- SWITCHER + STATUS --}}
    <div class="row">
        <div class="col-lg-8">
            <div class="sa-panel">
                <div class="sa-panel-top">
                    <div class="sa-panel-heading">
                        <div class="sa-panel-badge"><i class="fas fa-exchange-alt"></i></div>
                        <div>
                            <h5 class="sa-panel-title">Shop / Branch Switcher</h5>
                            <p class="sa-panel-sub">Select shop and branch to view separate dashboard data</p>
                        </div>
                    </div>
                </div>

                <form method="GET" action="{{ route('superadmin.dashboard') }}" id="dashboardFilterForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="sa-label" for="dashboardShopSelect">
                                <i class="fas fa-store text-primary mr-1"></i> Select Shop
                            </label>
                            <select name="shop_id" id="dashboardShopSelect" class="form-control sa-select">
                                <option value="">All Shops (Overall Dashboard)</option>
                                @foreach($shopsForFilter as $shopOption)
                                    <option value="{{ $shopOption->id }}" {{ (string)$selectedShopId === (string)$shopOption->id ? 'selected' : '' }}>
                                        {{ $shopOption->shop_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="sa-label" for="dashboardBranchSelect">
                                <i class="fas fa-code-branch text-success mr-1"></i> Select Branch
                            </label>
                            <select name="branch_id" id="dashboardBranchSelect" class="form-control sa-select" {{ !$selectedShopId ? 'disabled' : '' }}>
                                <option value="">All Branches</option>
                                @foreach($branchesForFilter as $branchOption)
                                    <option value="{{ $branchOption->id }}" {{ (string)$selectedBranchId === (string)$branchOption->id ? 'selected' : '' }}>
                                        {{ $branchOption->branch_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="sa-scope-banner">
                        <div class="sa-scope-eyebrow"><i class="fas fa-filter mr-1"></i> Current Dashboard View</div>
                        <div class="sa-scope-name">{{ $filterTitle }}</div>
                        <div class="sa-scope-caption">Dashboard statistics are filtered according to this selection.</div>
                    </div>

                    <div class="d-flex flex-wrap mt-3" style="gap:10px;">
                        <button type="submit" class="btn sa-btn-grad">
                            <i class="fas fa-sync-alt mr-1"></i> Apply Filter
                        </button>
                        <a href="{{ route('superadmin.dashboard') }}" class="btn sa-btn-outline">
                            <i class="fas fa-undo mr-1"></i> Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sa-panel">
                <div class="sa-panel-top">
                    <div>
                        <h5 class="sa-panel-title">{{ $statusTitle }}</h5>
                        <p class="sa-panel-sub">Current status of selected accounts</p>
                    </div>
                </div>

                <div class="sa-donut-stage">
                    <div class="sa-donut-circle" style="background:{{ $statusDonutBackground }};">
                        <div class="sa-donut-center">
                            <strong>{{ $statusActivePercentage }}%</strong>
                            <span>Active</span>
                        </div>
                    </div>
                </div>

                <div class="sa-stat-row">
                    <span><i class="sa-bullet" style="background:#10b981;"></i>{{ $statusActiveLabel }}</span>
                    <strong>{{ number_format($statusActiveCount) }}</strong>
                </div>
                <div class="sa-bar-track">
                    <div class="sa-bar-fill" style="width:{{ $statusActivePercentage }}%; background:#10b981;"></div>
                </div>

                <div class="sa-stat-row mt-2">
                    <span><i class="sa-bullet" style="background:#f43f5e;"></i>{{ $statusInactiveLabel }}</span>
                    <strong>{{ number_format($statusInactiveCount) }}</strong>
                </div>
                <div class="sa-bar-track">
                    <div class="sa-bar-fill" style="width:{{ $statusInactivePercentage }}%; background:#f43f5e;"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- RECENT SHOPS + EXECUTIVE CARD --}}
    <div class="row">
        <div class="col-lg-8">
            <div class="sa-panel">
                <div class="sa-panel-top">
                    <div>
                        <h5 class="sa-panel-title">Recently Registered Shops</h5>
                        <p class="sa-panel-sub">Latest shop registrations</p>
                    </div>
                    <a href="{{ route('superadmin.dashboard') }}" class="sa-pill-btn">
                        Dashboard <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="table-responsive sa-table-card">
                    <table class="table sa-modern-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Shop Name</th>
                                <th>Contact</th>
                                <th>City</th>
                                <th>Branches</th>
                                <th>Status</th>
                                <th>Registered On</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentShops as $index => $shop)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="sa-initial">{{ strtoupper(substr($shop->shop_name, 0, 1)) }}</span>
                                            <strong>{{ $shop->shop_name }}</strong>
                                        </div>
                                    </td>
                                    <td>{{ $shop->phone ?: '—' }}</td>
                                    <td>{{ $shop->city ?: '—' }}</td>
                                    <td>{{ $shop->branches_count ?? 0 }}</td>
                                    <td>
                                        @if($shop->is_active)
                                            <span class="sa-pill-ok">Active</span>
                                        @else
                                            <span class="sa-pill-no">Inactive</span>
                                        @endif
                                    </td>
                                    <td>{{ $shop->created_at ? $shop->created_at->format('d M Y') : '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        No shops registered yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sa-exec-card">
                <div class="sa-exec-icon">
                    <i class="fas fa-crown"></i>
                </div>
                <h4>ZapPaintPro</h4>
                <div class="sa-exec-role">Super Admin Dashboard</div>
                <p>Powerful Control. Greater Insights.</p>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const shopSelect = document.getElementById('dashboardShopSelect');
    const branchSelect = document.getElementById('dashboardBranchSelect');
    const filterForm = document.getElementById('dashboardFilterForm');

    if (shopSelect && branchSelect && filterForm) {
        shopSelect.addEventListener('change', function () {
            branchSelect.value = '';
            filterForm.submit();
        });

        branchSelect.addEventListener('change', function () {
            filterForm.submit();
        });
    }
});
</script>

@endsection