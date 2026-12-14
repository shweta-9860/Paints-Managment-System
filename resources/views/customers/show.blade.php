@extends('layouts.app')

@section('title', 'Customer Profile')
@section('page_title', 'Customer Profile')
@section('page_subtitle', 'Customer information and account overview')

@section('content')

<style>
    .customer-profile-page {
        --cp-ink: #13112b;
        --cp-muted: #5c647d;
        --cp-cyan: #06b6d4;
        --cp-violet: #7c3aed;
        --cp-magenta: #ec4899;
        --cp-emerald: #10b981;
        --cp-cobalt: #2563eb;
        --cp-border: #dde4ff;
        color: var(--cp-ink);
        font-family: 'DM Sans', 'Manrope', sans-serif;
        padding: 8px 5px 30px;
    }

    .customer-profile-page * {
        box-sizing: border-box;
    }

    /* 3D TACTILE STUDIO HERO HEADER */
    .customer-profile-page .customer-profile-hero {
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

    .customer-profile-page .customer-profile-hero:before {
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

    .customer-profile-page .customer-profile-hero:after {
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

    .customer-profile-page .customer-profile-hero-content {
        position: relative;
        z-index: 2;
    }

    .customer-profile-page .customer-profile-avatar {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-right: 16px;
        border-radius: 18px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #fff;
        font-size: 24px;
        box-shadow:
            0 12px 24px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .customer-profile-page .customer-profile-hero h4 {
        font-family: 'Manrope', sans-serif;
        color: #fff;
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.35px;
        margin: 0 0 8px;
    }

    .customer-profile-page .customer-profile-hero p {
        color: #cbd5e1;
        font-size: 12px;
        margin: 8px 0 0;
    }

    .customer-profile-page .customer-profile-hero .badge {
        padding: 6px 11px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
        margin-right: 5px;
        letter-spacing: 0.3px;
    }

    .customer-profile-page .customer-profile-actions {
        display: flex;
        gap: 9px;
        flex-wrap: wrap;
        position: relative;
        z-index: 3;
    }

    .customer-profile-page .customer-profile-actions .btn {
        border-radius: 13px;
        padding: 10px 16px;
        font-size: 11.5px;
        font-weight: 800;
        text-decoration: none !important;
        transition: all 0.22s ease;
    }

    /* BUTTONS */
    .customer-profile-page .btn-studio {
        color: #fff !important;
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        border: 1px solid rgba(255, 255, 255, 0.28);
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    }

    .customer-profile-page .btn-studio:hover {
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .customer-profile-page .btn-studio-light {
        color: #fff !important;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.26);
        box-shadow: 0 8px 18px -6px rgba(0, 0, 0, 0.25);
    }

    .customer-profile-page .btn-studio-light:hover {
        color: #fff !important;
        background: rgba(255, 255, 255, 0.22);
        border-color: rgba(255, 255, 255, 0.45);
        transform: translateY(-2px);
    }

    .customer-profile-page .btn-ledger {
        color: #fff !important;
        background: linear-gradient(135deg, #10b981, #059669);
        border: 1px solid rgba(255, 255, 255, 0.28);
        box-shadow:
            0 10px 20px -6px rgba(16, 185, 129, 0.48),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    }

    .customer-profile-page .btn-ledger:hover {
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow:
            0 14px 24px -6px rgba(16, 185, 129, 0.60),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .customer-profile-page .btn-pricing {
        color: #fff !important;
        background: linear-gradient(135deg, #ec4899, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.28);
        box-shadow:
            0 10px 20px -6px rgba(236, 72, 153, 0.48),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    }

    .customer-profile-page .btn-pricing:hover {
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow:
            0 14px 24px -6px rgba(236, 72, 153, 0.60),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    /* GENERAL INFORMATION CARDS */
    .customer-profile-page .customer-profile-card {
        background: rgba(255, 255, 255, 0.94);
        border-radius: 24px;
        padding: 23px 24px;
        border: 1px solid rgba(255, 255, 255, 0.92);
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        margin-bottom: 20px;
        transition: box-shadow 0.24s ease;
    }

    .customer-profile-page .customer-profile-card:hover {
        box-shadow:
            0 20px 38px -12px rgba(30, 27, 75, 0.18),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
    }

    .customer-profile-page .customer-profile-card-header {
        display: flex;
        align-items: center;
        margin-bottom: 22px;
        padding-bottom: 15px;
        border-bottom: 1px solid #e0e7ff;
    }

    .customer-profile-page .customer-profile-card-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-right: 13px;
        border-radius: 13px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.45);
        font-size: 15px;
        box-shadow:
            0 8px 16px -6px rgba(124, 58, 237, 0.48),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .customer-profile-page .customer-profile-card-header h5 {
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        margin: 0 0 3px;
        color: var(--cp-ink);
        font-size: 15.5px;
    }

    .customer-profile-page .customer-profile-card-header small {
        color: var(--cp-muted);
        font-size: 11px;
    }

    .customer-profile-page .customer-profile-label {
        font-size: 10px;
        color: var(--cp-muted);
        font-weight: 800;
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: 0.65px;
    }

    .customer-profile-page .customer-profile-value {
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        font-size: 13.5px;
        color: var(--cp-ink);
        margin-bottom: 19px;
        word-break: break-word;
        line-height: 1.6;
    }

    /* 3D TACTILE CLAY KPI CARDS */
    .customer-profile-page .customer-profile-stat {
        position: relative;
        overflow: hidden;
        min-height: 138px;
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

    .customer-profile-page .customer-profile-stat:hover {
        transform: translateY(-6px) scale(1.01);
        box-shadow:
            0 24px 40px -12px rgba(30, 27, 75, 0.20),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
            inset 0 -3px 6px rgba(148, 163, 184, 0.16);
    }

    .customer-profile-page .customer-profile-stat:after {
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

    .customer-profile-page .stat-blue {
        background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
    }

    .customer-profile-page .stat-teal {
        background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
    }

    .customer-profile-page .stat-orange {
        background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
    }

    .customer-profile-page .customer-stat-top {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .customer-profile-page .customer-profile-stat small {
        color: var(--cp-muted);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.65px;
        text-transform: uppercase;
    }

    .customer-profile-page .customer-stat-icon {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 14px;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.45);
        font-size: 16px;
    }

    .customer-profile-page .stat-blue .customer-stat-icon {
        background: linear-gradient(145deg, #06b6d4, #2563eb);
        box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.55), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .customer-profile-page .stat-teal .customer-stat-icon {
        background: linear-gradient(145deg, #10b981, #059669);
        box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .customer-profile-page .stat-orange .customer-stat-icon {
        background: linear-gradient(145deg, #7c3aed, #ec4899);
        box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .customer-profile-page .customer-profile-stat h4 {
        font-family: 'Manrope', sans-serif;
        position: relative;
        z-index: 2;
        font-weight: 800;
        font-size: 25px;
        margin-top: 13px;
        margin-bottom: 0;
        color: var(--cp-ink);
        letter-spacing: -0.4px;
    }

    .customer-profile-page .customer-profile-stat .stat-note {
        position: relative;
        z-index: 2;
        display: block;
        margin-top: 5px;
        color: var(--cp-muted);
        font-size: 10.5px;
        font-weight: 500;
    }

    /* CREDIT SUMMARY */
    .customer-profile-page .credit-summary-card {
        position: relative;
        overflow: hidden;
        background: linear-gradient(145deg, #ffffff 0%, #f8faff 100%);
        border-radius: 22px;
        border: 1px solid rgba(255, 255, 255, 0.92);
        box-shadow:
            0 16px 32px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
        height: 100%;
        min-height: 145px;
        padding: 21px;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .customer-profile-page .credit-summary-card:hover {
        transform: translateY(-4px);
        box-shadow:
            0 20px 38px -12px rgba(30, 27, 75, 0.18),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.98);
    }

    .customer-profile-page .credit-summary-card small {
        position: relative;
        z-index: 2;
        color: var(--cp-muted);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.65px;
    }

    .customer-profile-page .credit-summary-card h4 {
        font-family: 'Manrope', sans-serif;
        position: relative;
        z-index: 2;
        font-weight: 800;
        font-size: 24px;
        margin-top: 14px;
        margin-bottom: 0;
        color: var(--cp-ink);
    }

    .customer-profile-page .credit-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        position: relative;
        z-index: 2;
        padding: 8px 14px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 800;
    }

    /* ALERTS */
    .customer-profile-page .customer-credit-alert {
        border-radius: 16px;
        padding: 17px 20px;
        margin-top: 17px;
        border-width: 1px;
        box-shadow: 0 10px 24px -12px rgba(30, 27, 75, 0.14);
        font-size: 12.5px;
    }

    .customer-profile-page .customer-credit-alert p {
        line-height: 1.8;
    }

    @media(max-width: 767px) {
        .customer-profile-page .customer-profile-hero {
            padding: 20px;
            border-radius: 20px;
        }

        .customer-profile-page .customer-profile-hero h4 {
            font-size: 19px;
        }

        .customer-profile-page .customer-profile-hero-content > .d-flex {
            align-items: flex-start !important;
        }

        .customer-profile-page .customer-profile-actions {
            margin-top: 20px;
        }

        .customer-profile-page .customer-profile-actions .btn {
            flex: 1 1 100%;
            text-align: center;
        }

        .customer-profile-page .customer-profile-card {
            padding: 19px 16px;
            border-radius: 20px;
        }

        .customer-profile-page .customer-profile-stat h4,
        .customer-profile-page .credit-summary-card h4 {
            font-size: 21px;
        }
    }
</style>

<div class="container-fluid customer-profile-page">

    {{-- CUSTOMER HEADER --}}
    <div class="customer-profile-hero">

        <div class="customer-profile-hero-content">

            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <div class="d-flex align-items-center">

                    <div class="customer-profile-avatar">
                        <i class="fas fa-user"></i>
                    </div>

                    <div>
                        <div style="font-size:10px;font-weight:800;letter-spacing:1.2px;color:#e0f7fa;margin-bottom:5px;">
                            CUSTOMER MANAGEMENT / PROFILE OVERVIEW
                        </div>
                        <h4>{{ $customer->name }}</h4>

                        <div>
                            <span class="badge badge-info">
                                {{ $customer->customer_type }}
                            </span>

                            @if($customer->status)
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-secondary">Inactive</span>
                            @endif
                        </div>

                        <p>
                            <i class="fas fa-id-card mr-1"></i>
                            Customer Code: {{ $customer->customer_code ?? '-' }}
                        </p>
                    </div>

                </div>

                <div class="customer-profile-actions mt-3">

                    <a href="{{ route('customers.index') }}"
                       class="btn btn-studio-light">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Back
                    </a>

                    <a href="{{ route('customers.edit', $customer->id) }}"
                       class="btn btn-studio">
                        <i class="fas fa-edit mr-1"></i>
                        Edit Customer
                    </a>

                    <a href="{{ route('customers.ledger', $customer->id) }}"
                       class="btn btn-ledger">
                        <i class="fas fa-book mr-1"></i>
                        Customer Ledger
                    </a>

                    <a href="{{ route('customers.pricing.index', $customer->id) }}"
                       class="btn btn-pricing">
                        <i class="fas fa-tags mr-1"></i>
                        Product Pricing
                    </a>

                </div>

            </div>

        </div>

    </div>

    {{-- ACCOUNT SUMMARY --}}
    <div class="row mb-3">

        {{-- CREDIT LIMIT --}}
        <div class="col-md-4 mb-3">
            <div class="customer-profile-stat stat-blue">

                <div class="customer-stat-top">
                    <small>
                        <i class="fas fa-wallet mr-1"></i>
                        Credit Limit
                    </small>

                    <div class="customer-stat-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>

                <h4>
                    ₹{{ number_format((float)$customer->credit_limit, 2) }}
                </h4>

                <span class="stat-note">Maximum permitted credit</span>

            </div>
        </div>

        {{-- OPENING BALANCE --}}
        <div class="col-md-4 mb-3">
            <div class="customer-profile-stat stat-teal">

                <div class="customer-stat-top">
                    <small>
                        <i class="fas fa-money-bill-wave mr-1"></i>
                        Opening Balance
                    </small>

                    <div class="customer-stat-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                </div>

                <h4>
                    ₹{{ number_format((float)$customer->opening_balance, 2) }}
                </h4>

                <span class="stat-note">Initial account balance</span>

            </div>
        </div>

        {{-- DEFAULT DISCOUNT --}}
        <div class="col-md-4 mb-3">
            <div class="customer-profile-stat stat-orange">

                <div class="customer-stat-top">
                    <small>
                        <i class="fas fa-percent mr-1"></i>
                        Default Discount
                    </small>

                    <div class="customer-stat-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                </div>

                <h4>
                    {{ number_format((float)($customer->discount_percentage ?? 0), 2) }}%
                </h4>

                <span class="stat-note">Customer discount</span>

            </div>
        </div>

    </div>

    {{-- CONTACT INFORMATION --}}
    <div class="customer-profile-card">

        <div class="customer-profile-card-header">
            <div class="customer-profile-card-icon">
                <i class="fas fa-address-card"></i>
            </div>

            <div>
                <h5>Contact Information</h5>
                <small>Customer phone and communication details</small>
            </div>
        </div>

        <div class="row">

            <div class="col-md-4">
                <div class="customer-profile-label">Phone Number</div>
                <div class="customer-profile-value">
                    {{ $customer->phone ?? '-' }}
                </div>
            </div>

            <div class="col-md-4">
                <div class="customer-profile-label">Alternate Phone</div>
                <div class="customer-profile-value">
                    {{ $customer->alternate_phone ?? '-' }}
                </div>
            </div>

            <div class="col-md-4">
                <div class="customer-profile-label">Email</div>
                <div class="customer-profile-value">
                    {{ $customer->email ?? '-' }}
                </div>
            </div>

        </div>

    </div>

    {{-- GST INFORMATION --}}
    <div class="customer-profile-card">

        <div class="customer-profile-card-header">
            <div class="customer-profile-card-icon">
                <i class="fas fa-file-invoice"></i>
            </div>

            <div>
                <h5>GST Information</h5>
                <small>GST registration and customer classification</small>
            </div>
        </div>

        <div class="row">

            <div class="col-md-6">
                <div class="customer-profile-label">GSTIN</div>
                <div class="customer-profile-value">
                    {{ $customer->gstin ?? '-' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="customer-profile-label">Customer Type</div>
                <div class="customer-profile-value">
                    {{ $customer->customer_type }}
                </div>
            </div>

        </div>

    </div>

    {{-- ADDRESS --}}
    <div class="customer-profile-card">

        <div class="customer-profile-card-header">
            <div class="customer-profile-card-icon">
                <i class="fas fa-map-marker-alt"></i>
            </div>

            <div>
                <h5>Address Details</h5>
                <small>Customer billing and communication address</small>
            </div>
        </div>

        <div class="row">

            <div class="col-md-12">
                <div class="customer-profile-label">Full Address</div>
                <div class="customer-profile-value">
                    {{ $customer->address ?? '-' }}
                </div>
            </div>

            <div class="col-md-4">
                <div class="customer-profile-label">City</div>
                <div class="customer-profile-value">
                    {{ $customer->city ?? '-' }}
                </div>
            </div>

            <div class="col-md-4">
                <div class="customer-profile-label">State</div>
                <div class="customer-profile-value">
                    {{ $customer->state ?? '-' }}
                </div>
            </div>

            <div class="col-md-4">
                <div class="customer-profile-label">Pincode</div>
                <div class="customer-profile-value">
                    {{ $customer->pincode ?? '-' }}
                </div>
            </div>

        </div>

    </div>

    {{-- NOTES --}}
    <div class="customer-profile-card">

        <div class="customer-profile-card-header">
            <div class="customer-profile-card-icon">
                <i class="fas fa-sticky-note"></i>
            </div>

            <div>
                <h5>Notes</h5>
                <small>Additional customer information</small>
            </div>
        </div>

        <p class="mb-0" style="color:var(--cp-muted);font-size:13px;line-height:1.8;">
            {{ $customer->notes ?? 'No additional notes available.' }}
        </p>

    </div>

    {{-- CUSTOMER CREDIT SUMMARY --}}
    <div class="row mt-3">

        {{-- OUTSTANDING --}}
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="credit-summary-card">

                <small>
                    <i class="fas fa-money-bill-wave mr-1"></i>
                    Outstanding
                </small>

                <h4 class="text-danger">
                    ₹{{ number_format((float)$customer->outstanding, 2) }}
                </h4>

            </div>
        </div>

        {{-- AVAILABLE CREDIT --}}
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="credit-summary-card">

                <small>
                    <i class="fas fa-wallet mr-1"></i>
                    Available Credit
                </small>

                <h4 class="text-success">
                    ₹{{ number_format((float)$customer->available_credit, 2) }}
                </h4>

            </div>
        </div>

        {{-- CREDIT STATUS --}}
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="credit-summary-card">

                <small>
                    <i class="fas fa-shield-alt mr-1"></i>
                    Credit Status
                </small>

                <div class="mt-3">

                    @if(!$customer->status)

                        <span class="credit-status-badge badge-secondary">
                            <i class="fas fa-ban mr-1"></i>
                            Inactive
                        </span>

                    @elseif($customer->credit_limit_exceeded)

                        <span class="credit-status-badge badge-danger">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            Limit Exceeded
                        </span>

                    @else

                        <span class="credit-status-badge badge-success">
                            <i class="fas fa-check-circle mr-1"></i>
                            Within Limit
                        </span>

                    @endif

                </div>

            </div>
        </div>

    </div>

    {{-- CREDIT WARNINGS --}}
    @if(!$customer->status)

        <div class="alert alert-warning customer-credit-alert">

            <i class="fas fa-ban mr-2"></i>

            <strong>Inactive Customer!</strong>

            <p class="mb-0 mt-2">
                This customer is inactive. New sales should not be allowed.
            </p>

        </div>

    @elseif($customer->credit_limit_exceeded)

        <div class="alert alert-danger customer-credit-alert">

            <i class="fas fa-exclamation-triangle mr-2"></i>

            <strong>Credit Limit Exceeded!</strong>

            <p class="mb-0 mt-2">

                Outstanding:
                ₹{{ number_format((float)$customer->outstanding, 2) }}

                <br>

                Credit Limit:
                ₹{{ number_format((float)$customer->credit_limit, 2) }}

                <br>

                Exceeded Amount:
                ₹{{ number_format(
                    (float)$customer->outstanding -
                    (float)$customer->credit_limit, 2
                ) }}

            </p>

        </div>

    @else

        <div class="alert alert-success customer-credit-alert">

            <i class="fas fa-check-circle mr-2"></i>

            <strong>Credit Status OK!</strong>

            Customer is within the permitted credit limit.

        </div>

    @endif

</div>

@endsection