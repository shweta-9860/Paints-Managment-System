@extends('layouts.app')

@section('page_title', 'My Subscription')
@section('page_subtitle', 'Manage your shop subscription and upgrade requests')

@section('content')

<style>
    .subscription-page {
        --sb-ink: #13112b;
        --sb-muted: #5c647d;
        --sb-cyan: #06b6d4;
        --sb-violet: #7c3aed;
        --sb-magenta: #ec4899;
        --sb-emerald: #10b981;
        --sb-amber: #f59e0b;
        --sb-cobalt: #2563eb;
        --sb-border: #dde4ff;
        color: var(--sb-ink);
        padding: 14px 5px 30px;
        font-family: 'DM Sans', 'Manrope', sans-serif;
    }

    .subscription-page * {
        box-sizing: border-box;
    }

    /* =====================================
       3D TACTILE STUDIO HERO BANNER
    ===================================== */
    .subscription-banner {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        color: #fff;
        border-radius: 24px;
        padding: 27px 30px;
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    }

    .subscription-banner:before {
        content: '';
        position: absolute;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
        right: 115px;
        top: -120px;
        pointer-events: none;
    }

    .subscription-banner:after {
        content: '';
        position: absolute;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(236, 72, 153, 0.25), transparent 70%);
        right: -35px;
        bottom: -100px;
        pointer-events: none;
    }

    .subscription-banner-inner {
        position: relative;
        z-index: 2;
    }

    .subscription-eyebrow {
        color: #e0f7fa;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
        margin-bottom: 8px;
        text-transform: uppercase;
    }

    .subscription-hero-icon {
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

    .subscription-banner h3 {
        font-family: 'Manrope', sans-serif;
        font-size: 24px;
        font-weight: 800;
        color: #fff;
        margin: 0 0 6px;
        letter-spacing: -0.35px;
    }

    .subscription-banner p {
        color: #cbd5e1;
        font-size: 12.5px;
        margin: 0;
    }

    .subscription-hero-cta {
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

    .subscription-hero-cta:hover {
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .subscription-hero-status {
        display: inline-flex;
        align-items: center;
        min-height: 40px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 12px;
        color: #fff;
        padding: 8px 14px;
        font-size: 11.5px;
        font-weight: 800;
    }

    /* =====================================
       MAIN PANELS
    ===================================== */
    .subscription-panel {
        background: rgba(255, 255, 255, 0.94);
        border-radius: 24px;
        padding: 24px;
        border: 1px solid rgba(255, 255, 255, 0.92);
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        margin-bottom: 24px;
        transition: box-shadow 0.24s ease;
    }

    .subscription-panel:hover {
        box-shadow:
            0 20px 38px -12px rgba(30, 27, 75, 0.18),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
    }

    .subscription-heading-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border-radius: 13px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        margin-right: 11px;
        box-shadow:
            0 8px 16px -6px rgba(124, 58, 237, 0.48),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .subscription-section-title {
        font-family: 'Manrope', sans-serif;
        color: var(--sb-ink);
        font-size: 16px;
        font-weight: 800;
        margin: 0;
    }

    .subscription-active-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 13px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 800;
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }

    .subscription-inactive-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 13px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 800;
        background: #f1f5f9;
        color: var(--sb-muted);
        border: 1px solid #e2e8f0;
    }

    .subscription-count-badge {
        display: inline-flex;
        align-items: center;
        background: #f5f7ff;
        color: var(--sb-violet);
        border: 1px solid #ddd6fe;
        border-radius: 10px;
        padding: 6px 12px;
        font-size: 11px;
        font-weight: 800;
    }

    /* =====================================
       CURRENT PLAN
    ===================================== */
    .current-plan-box {
        background: linear-gradient(145deg, #ffffff 0%, #f5f7ff 100%);
        border: 1px solid var(--sb-border);
        border-left: 4px solid var(--sb-violet);
        border-radius: 18px;
        padding: 22px;
        box-shadow: 0 10px 24px -12px rgba(30, 27, 75, 0.12);
    }

    .plan-name {
        font-family: 'Manrope', sans-serif;
        font-size: 24px;
        font-weight: 800;
        color: var(--sb-ink);
        letter-spacing: -0.4px;
        overflow-wrap: anywhere;
    }

    .plan-description {
        color: var(--sb-muted);
        font-size: 12.5px;
        font-weight: 500;
        line-height: 1.65;
    }

    .muted-label {
        color: var(--sb-muted);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.65px;
        margin-bottom: 6px;
    }

    .subscription-info-item {
        background: #ffffff;
        border: 1px solid var(--sb-border);
        border-radius: 14px;
        padding: 13px 14px;
        height: 100%;
        box-shadow: 0 4px 12px -6px rgba(30, 27, 75, 0.08);
    }

    .subscription-info-item strong {
        font-family: 'Manrope', sans-serif;
        color: var(--sb-ink);
        font-size: 13.5px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    /* =====================================
       3D TACTILE CLAY KPI CARDS
    ===================================== */
    .subscription-kpi {
        position: relative;
        overflow: hidden;
        border-radius: 22px;
        padding: 20px 21px;
        min-height: 138px;
        border: 1px solid rgba(255, 255, 255, 0.92);
        box-shadow:
            0 16px 32px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
            inset 0 -3px 6px rgba(148, 163, 184, 0.14);
        transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
        isolation: isolate;
    }

    .subscription-kpi:hover {
        transform: translateY(-6px) scale(1.01);
        box-shadow:
            0 24px 40px -12px rgba(30, 27, 75, 0.20),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
            inset 0 -3px 6px rgba(148, 163, 184, 0.16);
    }

    .kpi-blue {
        background: linear-gradient(145deg, #ffffff 0%, #dbeafe 100%);
    }

    .kpi-green {
        background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
    }

    .kpi-orange {
        background: linear-gradient(145deg, #ffffff 0%, #fef3c7 100%);
    }

    .kpi-icon {
        position: relative;
        z-index: 2;
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        color: #fff;
        font-size: 16px;
        border: 1px solid rgba(255, 255, 255, 0.45);
    }

    .kpi-blue .kpi-icon {
        background: linear-gradient(145deg, #2563eb, #1d4ed8);
        box-shadow: 0 10px 20px -6px rgba(37, 99, 235, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .kpi-orange .kpi-icon {
        background: linear-gradient(145deg, #f59e0b, #d97706);
        box-shadow: 0 10px 20px -6px rgba(245, 158, 11, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .kpi-green .kpi-icon {
        background: linear-gradient(145deg, #10b981, #059669);
        box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .subscription-kpi-top {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
    }

    .subscription-kpi h3 {
        font-family: 'Manrope', sans-serif;
        font-size: 24px;
        font-weight: 800;
        color: var(--sb-ink);
        letter-spacing: -0.5px;
    }

    /* =====================================
       STATUS PILLS
    ===================================== */
    .status-pill {
        display: inline-block;
        padding: 5px 11px;
        border-radius: 9px;
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        white-space: nowrap;
    }

    .status-pending {
        background: #fef3c7;
        color: #b45309;
        border: 1px solid #fde68a;
    }

    .status-payment_submitted {
        background: #dbeafe;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }

    .status-under_verification {
        background: #ede9fe;
        color: #6d28d9;
        border: 1px solid #ddd6fe;
    }

    .status-activated {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }

    .status-rejected {
        background: #fce7f3;
        color: #be185d;
        border: 1px solid #fbcfe8;
    }

    /* =====================================
       PENDING REQUEST PANEL
    ===================================== */
    .pending-request-panel {
        background: linear-gradient(145deg, #ffffff 0%, #fef3c7 100%);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-left: 5px solid var(--sb-amber);
        border-radius: 22px;
        padding: 22px 24px;
        box-shadow: 0 16px 32px -12px rgba(30, 27, 75, 0.14);
        margin-bottom: 24px;
    }

    .pending-request-panel h5 {
        font-family: 'Manrope', sans-serif;
        color: var(--sb-ink);
        font-size: 16px;
        font-weight: 800;
    }

    .pending-info {
        background: #ffffff;
        border: 1px solid var(--sb-border);
        border-radius: 13px;
        padding: 12px 14px;
        height: 100%;
        box-shadow: 0 4px 10px -6px rgba(30, 27, 75, 0.08);
    }

    .pending-info strong {
        color: var(--sb-ink);
        font-size: 12.5px;
        font-weight: 800;
    }

    /* =====================================
       HISTORY TABLE & SCROLLER
    ===================================== */
    .subscription-table-wrap {
        width: 100%;
        max-height: 440px;
        overflow: auto;
        border: 1px solid var(--sb-border);
        border-radius: 14px;
        background: #fff;
        scrollbar-width: thin;
        scrollbar-color: #c7d2fe #f5f7ff;
    }

    .subscription-table-wrap::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    .subscription-table-wrap::-webkit-scrollbar-track {
        background: #f5f7ff;
        border-radius: 10px;
    }

    .subscription-table-wrap::-webkit-scrollbar-thumb {
        background: linear-gradient(180deg, #06b6d4, #7c3aed);
        border-radius: 10px;
    }

    .subscription-table-wrap::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(180deg, #7c3aed, #ec4899);
    }

    .subscription-table {
        width: 100%;
        min-width: 920px;
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .subscription-table thead th {
        position: sticky;
        top: 0;
        z-index: 3;
        background: #f5f7ff;
        color: var(--sb-muted);
        border-top: 0;
        border-bottom: 1px solid var(--sb-border);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.65px;
        white-space: nowrap;
        padding: 14px 13px;
    }

    .subscription-table td {
        vertical-align: middle;
        font-size: 12px;
        font-weight: 600;
        color: var(--sb-muted);
        padding: 14px 13px;
        border-top: 1px solid #eef2ff;
    }

    .subscription-table tbody tr:first-child td {
        border-top: none;
    }

    .subscription-table tbody tr {
        transition: background 0.18s ease;
    }

    .subscription-table tbody tr:hover td {
        background: #f8faff;
    }

    .table-plan-name {
        font-family: 'Manrope', sans-serif;
        color: var(--sb-ink);
        font-weight: 800;
    }

    .table-subtext {
        color: var(--sb-muted);
        font-size: 11px;
        font-weight: 500;
        margin-top: 3px;
    }

    .table-amount {
        font-family: 'Manrope', sans-serif;
        color: #065f46;
        font-weight: 800;
        white-space: nowrap;
    }

    /* =====================================
       ALERTS & EMPTY STATE
    ===================================== */
    .subscription-page .alert {
        border-radius: 14px;
        font-size: 12.5px;
        font-weight: 600;
    }

    .subscription-page .alert-success {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
        border-left: 4px solid var(--sb-emerald);
    }

    .subscription-page .alert-warning {
        background: #fef3c7;
        color: #b45309;
        border: 1px solid #fde68a;
        border-left: 4px solid var(--sb-amber);
    }

    .subscription-page .alert-danger {
        background: #fce7f3;
        color: #be185d;
        border: 1px solid #fbcfe8;
        border-left: 4px solid var(--sb-magenta);
        box-shadow: 0 8px 20px -12px rgba(190, 24, 93, 0.25);
    }

    .subscription-empty {
        padding: 42px 18px;
        background: linear-gradient(145deg, #ffffff 0%, #f8faff 100%);
        border: 1px dashed #c7d2fe;
        border-radius: 16px;
        color: var(--sb-muted);
    }

    .subscription-empty-icon {
        width: 68px;
        height: 68px;
        margin: 0 auto 14px;
        border-radius: 20px;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        box-shadow: 0 12px 24px -8px rgba(124, 58, 237, 0.45);
    }

    .subscription-empty h5 {
        font-family: 'Manrope', sans-serif;
        color: var(--sb-ink);
        font-weight: 800;
    }

    @media(max-width:767px) {
        .subscription-page {
            padding: 10px 0 25px;
        }

        .subscription-banner {
            padding: 21px 18px;
            border-radius: 20px;
        }

        .subscription-banner h3 {
            font-size: 20px;
        }

        .subscription-hero-icon {
            width: 44px;
            height: 44px;
            border-radius: 13px;
            font-size: 17px;
        }

        .subscription-hero-actions {
            margin-top: 16px;
            width: 100%;
        }

        .subscription-hero-cta {
            width: 100%;
        }

        .subscription-panel {
            padding: 18px 16px;
            border-radius: 20px;
        }

        .plan-name {
            font-size: 21px;
        }

        .subscription-kpi {
            min-height: 125px;
            border-radius: 20px;
            padding: 18px;
        }

        .subscription-kpi h3 {
            font-size: 21px;
        }

        .subscription-table td {
            padding: 11px 10px;
        }
    }
</style>

<div class="subscription-page">

    {{-- Header --}}
    <div class="subscription-banner mb-4">
        <div class="subscription-banner-inner d-flex flex-wrap justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <div class="subscription-hero-icon mr-3">
                    <i class="fas fa-crown"></i>
                </div>
                <div>
                    <div class="subscription-eyebrow">
                        <i class="fas fa-crown mr-1"></i>
                        BILLING &amp; SUBSCRIPTION STUDIO
                    </div>
                    <h3>My Shop Subscription</h3>
                    <p>
                        Manage your current plan, explore upgrades and track payment verification.
                    </p>
                </div>
            </div>

            <div class="subscription-hero-actions">
                @if(!$pendingRequest)
                    <a href="{{ route('subscription-upgrades.create') }}"
                       class="subscription-hero-cta">
                        <i class="fas fa-arrow-up mr-2"></i>
                        Upgrade Plan
                    </a>
                @else
                    <span class="subscription-hero-status">
                        <i class="fas fa-clock mr-2"></i>
                        Request Under Process
                    </span>
                @endif
            </div>
        </div>
    </div>

    {{-- Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('warning') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Please check the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- Current Subscription --}}
    <div class="subscription-panel">

        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <div class="d-flex align-items-center">
                <span class="subscription-heading-icon">
                    <i class="fas fa-gem"></i>
                </span>
                <h5 class="subscription-section-title">
                    Current Subscription
                </h5>
            </div>

            @if($currentSubscription)
                <span class="subscription-active-badge mt-2 mt-sm-0">
                    {{ ucfirst($currentSubscription->status) }}
                </span>
            @else
                <span class="subscription-inactive-badge mt-2 mt-sm-0">
                    No Active Plan
                </span>
            @endif
        </div>

        @if($currentSubscription)

            <div class="current-plan-box">
                <div class="row align-items-center">

                    <div class="col-md-7 mb-3 mb-md-0">
                        <div class="muted-label mb-2">CURRENT PLAN</div>

                        <div class="plan-name">
                            {{ $currentSubscription->plan->name ?? 'Plan not available' }}
                        </div>

                        @if($currentSubscription->plan)
                            <p class="plan-description mt-2 mb-4">
                                {{ $currentSubscription->plan->description }}
                            </p>

                            <div class="row">
                                <div class="col-sm-6 mb-3">
                                    <div class="subscription-info-item">
                                        <div class="muted-label">Maximum Users</div>
                                        <strong>
                                            {{ $currentSubscription->plan->max_users ?? 'Unlimited' }}
                                        </strong>
                                    </div>
                                </div>

                                <div class="col-sm-6 mb-3">
                                    <div class="subscription-info-item">
                                        <div class="muted-label">Maximum Branches</div>
                                        <strong>
                                            {{ $currentSubscription->plan->max_branches ?? 'Unlimited' }}
                                        </strong>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="col-md-5">
                        <div class="row">

                            <div class="col-6 mb-3">
                                <div class="subscription-info-item">
                                    <div class="muted-label">Billing Cycle</div>
                                    <strong>
                                        {{ ucfirst(str_replace('_', ' ', $currentSubscription->billing_cycle ?? 'N/A')) }}
                                    </strong>
                                </div>
                            </div>

                            <div class="col-6 mb-3">
                                <div class="subscription-info-item">
                                    <div class="muted-label">Subscription Amount</div>
                                    <strong>
                                        ₹{{ number_format((float)$currentSubscription->amount, 2) }}
                                    </strong>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="subscription-info-item">
                                    <div class="muted-label">Start Date</div>
                                    <strong>
                                        {{ $currentSubscription->starts_at
                                            ? $currentSubscription->starts_at->format('d M Y')
                                            : 'N/A' }}
                                    </strong>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="subscription-info-item">
                                    <div class="muted-label">Expiry Date</div>
                                    <strong>
                                        {{ $currentSubscription->expires_at
                                            ? $currentSubscription->expires_at->format('d M Y')
                                            : 'No Expiry' }}
                                    </strong>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        @else

            <div class="subscription-empty text-center">
                <div class="subscription-empty-icon">
                    <i class="fas fa-box-open"></i>
                </div>
                <h5>No Active Subscription Found</h5>
                <p class="mb-0" style="font-size:12px;">
                    Please contact Super Admin to assign a subscription plan.
                </p>
            </div>

        @endif
    </div>

    {{-- KPI Cards --}}
    <div class="row mb-2">

        <div class="col-md-4 mb-3">
            <div class="subscription-kpi kpi-blue">
                <div class="subscription-kpi-top">
                    <div>
                        <div class="muted-label">TOTAL UPGRADE REQUESTS</div>
                        <h3 class="mb-0">{{ $upgradeRequests->count() }}</h3>
                    </div>
                    <div class="kpi-icon">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="subscription-kpi kpi-orange">
                <div class="subscription-kpi-top">
                    <div>
                        <div class="muted-label">PENDING REQUEST</div>
                        <h3 class="mb-0">
                            {{ $pendingRequest ? 'Yes' : 'No' }}
                        </h3>
                    </div>
                    <div class="kpi-icon">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="subscription-kpi kpi-green">
                <div class="subscription-kpi-top">
                    <div>
                        <div class="muted-label">APPROVED REQUESTS</div>
                        <h3 class="mb-0">
                            {{ $upgradeRequests->where('status', 'activated')->count() }}
                        </h3>
                    </div>
                    <div class="kpi-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Pending Request --}}
    @if($pendingRequest)

        <div class="pending-request-panel">

            <h5 class="mb-4">
                <i class="fas fa-clock mr-2" style="color:var(--sb-amber);"></i>
                Request Currently Under Process
            </h5>

            <div class="row">

                <div class="col-md-3 col-6 mb-3">
                    <div class="pending-info">
                        <div class="muted-label">Requested Plan</div>
                        <strong>
                            {{ $pendingRequest->requestedPlan->name ?? 'N/A' }}
                        </strong>
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-3">
                    <div class="pending-info">
                        <div class="muted-label">Amount</div>
                        <strong>
                            ₹{{ number_format((float)$pendingRequest->amount, 2) }}
                        </strong>
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-3">
                    <div class="pending-info">
                        <div class="muted-label">Payment Method</div>
                        <strong>
                            {{ strtoupper(str_replace('_', ' ', $pendingRequest->payment_method ?? 'N/A')) }}
                        </strong>
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-3">
                    <div class="pending-info">
                        <div class="muted-label">Status</div>
                        <span class="status-pill status-{{ $pendingRequest->status }}">
                            {{ ucfirst(str_replace('_', ' ', $pendingRequest->status)) }}
                        </span>
                    </div>
                </div>

            </div>

            <p class="small mb-0 mt-1" style="color:var(--sb-muted); font-weight:500;">
                <i class="fas fa-info-circle mr-1" style="color:var(--sb-violet);"></i>
                Your request is being processed. A new upgrade request cannot be submitted until this request is resolved.
            </p>

        </div>

    @endif

    {{-- Request History --}}
    <div class="subscription-panel">

        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

            <div class="d-flex align-items-center">
                <span class="subscription-heading-icon">
                    <i class="fas fa-history"></i>
                </span>
                <h5 class="subscription-section-title">
                    Upgrade Request History
                </h5>
            </div>

            <span class="subscription-count-badge mt-2 mt-md-0">
                {{ $upgradeRequests->count() }} Records
            </span>

        </div>

        <div class="subscription-table-wrap">
            <table class="table table-hover subscription-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Requested Plan</th>
                        <th>Billing Cycle</th>
                        <th>Amount</th>
                        <th>Payment Method</th>
                        <th>Submitted Date</th>
                        <th>Status</th>
                        <th>Admin Remarks</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($upgradeRequests as $request)

                        <tr>
                            <td>
                                <span class="subscription-count-badge">
                                    {{ $loop->iteration }}
                                </span>
                            </td>

                            <td>
                                <div class="table-plan-name">
                                    {{ $request->requestedPlan->name ?? 'N/A' }}
                                </div>
                                <div class="table-subtext">
                                    From: {{ $request->currentPlan->name ?? 'No Previous Plan' }}
                                </div>
                            </td>

                            <td>
                                {{ ucfirst(str_replace('_', ' ', $request->billing_cycle ?? 'N/A')) }}
                            </td>

                            <td class="table-amount">
                                ₹{{ number_format((float)$request->amount, 2) }}
                            </td>

                            <td>
                                {{ strtoupper(str_replace('_', ' ', $request->payment_method ?? 'N/A')) }}
                            </td>

                            <td>
                                {{ $request->submitted_at
                                    ? $request->submitted_at->format('d M Y')
                                    : $request->created_at->format('d M Y') }}
                            </td>

                            <td>
                                <span class="status-pill status-{{ $request->status }}">
                                    {{ ucfirst(str_replace('_', ' ', $request->status)) }}
                                </span>
                            </td>

                            <td style="min-width:160px;">
                                {{ $request->admin_note ?: '—' }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <div class="subscription-empty">
                                    <div class="subscription-empty-icon">
                                        <i class="fas fa-folder-open"></i>
                                    </div>
                                    <p class="mb-0" style="font-size:12px; font-weight:600;">
                                        No upgrade requests found.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

</div>

@endsection