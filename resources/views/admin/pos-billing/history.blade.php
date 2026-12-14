@extends('layouts.app')

@section('title', 'Billing History')
@section('page_title', 'Billing History')
@section('page_subtitle', 'Smart POS Invoice & Billing Management')

@section('content')

@php
    $totalInvoices = $bills->total();
    $totalAmount = (clone $bills)->sum('grand_total');
    $totalPaid = (clone $bills)->sum('paid_amount');
    $totalDue = (clone $bills)->sum('balance_due');
@endphp

@push('styles')
<style>
    :root {
        --bh-ink: #13112b;
        --bh-muted: #5c647d;
        --bh-cyan: #06b6d4;
        --bh-violet: #7c3aed;
        --bh-magenta: #ec4899;
        --bh-emerald: #10b981;
        --bh-cobalt: #2563eb;
    }

    .billing-history {
        padding: 10px 5px 35px;
        font-family: 'DM Sans', 'Manrope', sans-serif;
        color: var(--bh-ink);
    }

    /* =====================================
       3D STUDIO HERO BANNER
    ===================================== */
    .billing-hero {
        position: relative;
        overflow: hidden;
        padding: 30px 32px;
        margin-bottom: 25px;
        border-radius: 24px;
        border: 1px solid rgba(255, 255, 255, 0.14);
        color: #fff;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    }

    .billing-hero::before {
        content: '';
        position: absolute;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        right: 115px;
        top: -120px;
        background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
        pointer-events: none;
    }

    .billing-hero::after {
        content: '';
        position: absolute;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        right: -35px;
        bottom: -100px;
        background: radial-gradient(circle, rgba(236, 72, 153, 0.25), transparent 70%);
        pointer-events: none;
    }

    .billing-hero-content {
        position: relative;
        z-index: 2;
        max-width: 78%;
    }

    .billing-hero h2 {
        font-family: 'Manrope', sans-serif;
        font-size: 25px;
        font-weight: 800;
        letter-spacing: -0.4px;
        margin-bottom: 8px;
        color: #fff;
    }

    .billing-hero p {
        margin: 0;
        color: #cbd5e1;
        font-size: 13px;
    }

    .billing-hero-icon {
        position: absolute;
        right: 34px;
        top: 50%;
        transform: translateY(-50%);
        width: 72px;
        height: 72px;
        border-radius: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #fff;
        font-size: 30px;
        box-shadow:
            0 12px 24px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        z-index: 2;
    }

    /* =====================================
       3D TACTILE CLAY STAT CARDS
    ===================================== */
    .billing-stat-card {
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 22px;
        padding: 21px 22px;
        min-height: 138px;
        margin-bottom: 20px;
        box-shadow:
            0 16px 32px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
            inset 0 -3px 6px rgba(148, 163, 184, 0.14);
        transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
        isolation: isolate;
    }

    .billing-stat-card:hover {
        transform: translateY(-6px) scale(1.01);
        box-shadow:
            0 24px 40px -12px rgba(30, 27, 75, 0.20),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
            inset 0 -3px 6px rgba(148, 163, 184, 0.16);
    }

    .billing-stat-card::after {
        content: '';
        position: absolute;
        z-index: -1;
        width: 110px;
        height: 110px;
        border-radius: 50%;
        right: -30px;
        bottom: -36px;
        background: rgba(255, 255, 255, 0.36);
        pointer-events: none;
    }

    .billing-stat-card.purple {
        background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
    }

    .billing-stat-card.blue {
        background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
    }

    .billing-stat-card.green {
        background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
    }

    .billing-stat-card.orange {
        background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
    }

    .billing-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        position: relative;
        z-index: 1;
    }

    .billing-stat-label {
        color: var(--bh-muted);
        font-size: 11px;
        font-weight: 800;
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 0.65px;
    }

    .billing-stat-value {
        font-family: 'Manrope', sans-serif;
        color: var(--bh-ink);
        font-size: 24px;
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -0.4px;
        margin-bottom: 0;
        word-break: break-word;
    }

    .billing-stat-icon {
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.45);
    }

    .purple .billing-stat-icon {
        background: linear-gradient(145deg, #7c3aed, #ec4899);
        box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .blue .billing-stat-icon {
        background: linear-gradient(145deg, #06b6d4, #2563eb);
        box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.55), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .green .billing-stat-icon {
        background: linear-gradient(145deg, #10b981, #059669);
        box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .orange .billing-stat-icon {
        background: linear-gradient(145deg, #ec4899, #be185d);
        box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    /* =====================================
       MAIN PANEL
    ===================================== */
    .billing-history .main-card {
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        overflow: hidden;
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    }

    .billing-history .top-section {
        padding: 21px 25px;
        border-bottom: 1px solid #e0e7ff;
        background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .billing-history .heading-icon {
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        color: #ffffff;
        font-size: 18px;
        margin-right: 13px;
        box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .billing-history .heading-title {
        font-family: 'Manrope', sans-serif;
        font-size: 17.5px;
        font-weight: 800;
        margin: 0;
        color: var(--bh-ink);
    }

    .billing-history .heading-subtitle {
        font-size: 12px;
        color: var(--bh-muted);
        margin-top: 4px;
    }

    .billing-history .content-area {
        padding: 24px;
        background: linear-gradient(145deg, #ffffff 0%, #f8faff 100%);
    }

    /* =====================================
       BUTTONS
    ===================================== */
    .billing-history .btn-new-bill {
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 13px;
        padding: 11px 19px;
        font-size: 12px;
        font-weight: 800;
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
            inset 0 -2px 4px rgba(30, 27, 75, 0.25);
        transition: all 0.22s ease;
    }

    .billing-history .btn-new-bill:hover {
        color: #fff;
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
        text-decoration: none;
    }

    /* =====================================
       FILTER CARD
    ===================================== */
    .billing-history .filter-card {
        background: linear-gradient(145deg, #ffffff 0%, #f5f7ff 100%);
        border: 1px solid #dde4ff;
        border-radius: 18px;
        padding: 20px;
        margin-bottom: 24px;
        box-shadow: 0 8px 20px -10px rgba(30, 27, 75, 0.10);
    }

    .billing-history .filter-label {
        font-size: 11px;
        font-weight: 800;
        color: var(--bh-ink);
        margin-bottom: 8px;
        display: block;
    }

    .billing-history .form-control {
        height: 43px;
        border-radius: 12px;
        border: 1px solid #dde4ff;
        background: #fff;
        color: var(--bh-ink);
        font-size: 12px;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
        transition: all 0.2s ease;
    }

    .billing-history .form-control:hover {
        border-color: #c7d2fe;
    }

    .billing-history .form-control:focus {
        border-color: var(--bh-violet);
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
        outline: none;
    }

    .billing-history .filter-btn {
        height: 43px;
        min-width: 43px;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.28);
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        color: #fff;
        box-shadow: 0 8px 18px -6px rgba(124, 58, 237, 0.45);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .billing-history .filter-btn:hover {
        transform: translateY(-2px);
    }

    .billing-history .reset-btn {
        height: 43px;
        min-width: 43px;
        border-radius: 12px;
        border: 1px solid #dde4ff;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        color: var(--bh-ink);
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
        transition: all 0.2s ease;
    }

    .billing-history .reset-btn:hover {
        background: #eef2ff;
        color: var(--bh-violet);
        border-color: #c7d2fe;
        transform: translateY(-1px);
        text-decoration: none;
    }

    /* =====================================
       TABLE
    ===================================== */
    .billing-history .table-container {
        border: 1px solid #dde4ff;
        border-radius: 18px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 8px 20px -10px rgba(30, 27, 75, 0.08);
    }

    .billing-history table {
        margin: 0;
        min-width: 1050px;
    }

    .billing-history .table thead th {
        background: #f5f7ff;
        color: var(--bh-muted);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.65px;
        border-top: 0;
        border-bottom: 1px solid #dde4ff;
        padding: 15px 14px;
        white-space: nowrap;
    }

    .billing-history .table tbody td {
        padding: 15px 14px;
        vertical-align: middle;
        border-color: #eef2ff;
        font-size: 12px;
        color: var(--bh-muted);
        background: #ffffff;
    }

    .billing-history .table tbody tr {
        transition: background 0.18s ease;
    }

    .billing-history .table tbody tr:hover td {
        background: #f8faff;
    }

    .billing-history .invoice-number {
        font-weight: 800;
        color: var(--bh-violet);
        letter-spacing: 0.2px;
    }

    .billing-history .customer-name {
        font-weight: 800;
        color: var(--bh-ink);
    }

    .billing-history .contractor-name {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 9px;
        background: #f5f7ff;
        border: 1px solid #ddd6fe;
        color: var(--bh-violet);
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .billing-history .amount {
        font-weight: 800;
        color: var(--bh-ink);
        white-space: nowrap;
    }

    .billing-history .due-amount {
        color: #be185d;
        font-weight: 800;
        white-space: nowrap;
    }

    /* =====================================
       STATUS BADGES
    ===================================== */
    .billing-history .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.3px;
    }

    .billing-history .status-paid {
        color: #047857;
        background: #d1fae5;
    }

    .billing-history .status-partial {
        color: #b45309;
        background: #fef3c7;
    }

    .billing-history .status-credit {
        color: #be185d;
        background: #fce7f3;
    }

    /* =====================================
       ACTION BUTTONS
    ===================================== */
    .billing-history .action-buttons {
        display: flex;
        align-items: center;
        gap: 7px;
        flex-wrap: wrap;
    }

    .billing-history .action-buttons form {
        margin: 0;
    }

    .billing-history .view-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 12px;
        border-radius: 10px;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid #dde4ff;
        color: var(--bh-ink);
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
        box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.10);
        transition: all 0.2s ease;
    }

    .billing-history .view-btn:hover {
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border-color: transparent;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 16px -5px rgba(124, 58, 237, 0.45);
        text-decoration: none;
    }

    .billing-history .delete-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 12px;
        border-radius: 10px;
        background: #fce7f3;
        border: 1px solid #fbcfe8;
        color: #be185d;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .billing-history .delete-btn:hover {
        background: linear-gradient(135deg, #ec4899, #be185d);
        border-color: transparent;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 6px 14px -4px rgba(236, 72, 153, 0.45);
    }

    /* =====================================
       EMPTY STATE
    ===================================== */
    .billing-history .empty-state {
        padding: 55px 15px !important;
        text-align: center;
        color: var(--bh-muted) !important;
    }

    .billing-history .empty-icon {
        width: 68px;
        height: 68px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 14px;
        border-radius: 22px;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        color: #ffffff;
        font-size: 26px;
        box-shadow: 0 12px 24px -8px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    /* =====================================
       PAGINATION
    ===================================== */
    .billing-history .pagination {
        margin-bottom: 0;
    }

    .billing-history .page-link {
        border-radius: 10px !important;
        border: 1px solid #dde4ff;
        color: var(--bh-ink);
        font-size: 11.5px;
        font-weight: 700;
        margin: 0 3px;
        transition: all 0.2s ease;
    }

    .billing-history .page-link:hover {
        background: #eef2ff;
        border-color: #c7d2fe;
        color: var(--bh-violet);
    }

    .billing-history .page-item.active .page-link {
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border-color: transparent;
        color: #fff;
        box-shadow: 0 6px 14px -4px rgba(124, 58, 237, 0.45);
    }

    .billing-history .page-item.disabled .page-link {
        color: #94a3b8;
        background: #f8faff;
    }

    /* =====================================
       RESPONSIVE
    ===================================== */
    @media(max-width: 767px) {
        .billing-hero {
            padding: 24px 22px;
            border-radius: 20px;
        }

        .billing-hero-content {
            max-width: 74%;
        }

        .billing-hero h2 {
            font-size: 21px;
        }

        .billing-hero-icon {
            width: 56px;
            height: 56px;
            right: 18px;
            border-radius: 16px;
            font-size: 23px;
        }

        .billing-stat-value {
            font-size: 21px;
        }

        .billing-history .top-section,
        .billing-history .content-area {
            padding: 18px;
        }

        .billing-history .top-section {
            align-items: flex-start;
        }

        .billing-history .btn-new-bill {
            width: 100%;
            text-align: center;
        }

        .billing-history .filter-card {
            padding: 15px;
        }
    }
</style>
@endpush

<div class="container-fluid billing-history">

    {{-- PAGE HERO --}}
    <div class="billing-hero">
        <div class="billing-hero-content">
            <h2>
                <i class="fas fa-file-invoice-dollar mr-2"></i>
                Billing History Overview
            </h2>
            <p>
                Monitor completed invoices, track collections, review outstanding balances and manage billing records.
            </p>
        </div>

        <div class="billing-hero-icon">
            <i class="fas fa-receipt"></i>
        </div>
    </div>

    {{-- ERROR MESSAGE --}}
    @if(session('error'))
        <div class="alert alert-warning alert-dismissible fade show" style="border-radius:15px;">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- SUMMARY CARDS --}}
    <div class="row">

        <div class="col-xl-3 col-md-6">
            <div class="billing-stat-card purple">
                <div class="billing-stat-top">
                    <div>
                        <div class="billing-stat-label">Total Invoices</div>
                        <h3 class="billing-stat-value">
                            {{ number_format($bills->total()) }}
                        </h3>
                    </div>
                    <div class="billing-stat-icon">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="billing-stat-card blue">
                <div class="billing-stat-top">
                    <div>
                        <div class="billing-stat-label">Total Billing Amount</div>
                        <h3 class="billing-stat-value">
                            ₹{{ number_format((float) $bills->sum('grand_total'), 2) }}
                        </h3>
                    </div>
                    <div class="billing-stat-icon">
                        <i class="fas fa-indian-rupee-sign"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="billing-stat-card green">
                <div class="billing-stat-top">
                    <div>
                        <div class="billing-stat-label">Total Collected</div>
                        <h3 class="billing-stat-value">
                            ₹{{ number_format((float) $bills->sum('paid_amount'), 2) }}
                        </h3>
                    </div>
                    <div class="billing-stat-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="billing-stat-card orange">
                <div class="billing-stat-top">
                    <div>
                        <div class="billing-stat-label">Outstanding Due</div>
                        <h3 class="billing-stat-value">
                            ₹{{ number_format((float) $bills->sum('balance_due'), 2) }}
                        </h3>
                    </div>
                    <div class="billing-stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- MAIN BILLING PANEL --}}
    <div class="main-card">

        {{-- HEADER --}}
        <div class="top-section">

            <div class="d-flex align-items-center">
                <div class="heading-icon">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>

                <div>
                    <h5 class="heading-title">Completed Invoices</h5>
                    <div class="heading-subtitle">
                        Search, view and print your billing records
                    </div>
                </div>
            </div>

            <a href="{{ route('pos-billing.index') }}"
               class="btn btn-new-bill">
                <i class="fas fa-plus mr-2"></i>
                Create New Bill
            </a>

        </div>

        <div class="content-area">

            {{-- SEARCH FILTERS --}}
            <form method="GET"
                  action="{{ route('pos-billing.history') }}"
                  class="filter-card">

                <div class="row align-items-end">

                    <div class="col-lg-4 col-md-6 mb-3 mb-lg-0">
                        <label class="filter-label">
                            <i class="fas fa-search mr-1" style="color:var(--bh-violet);"></i>
                            Search Invoice / Customer
                        </label>

                        <input type="text"
                               name="search"
                               class="form-control"
                               value="{{ request('search') }}"
                               placeholder="Invoice number, customer or mobile">
                    </div>

                    <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                        <label class="filter-label">
                            <i class="far fa-calendar-alt mr-1" style="color:var(--bh-violet);"></i>
                            From Date
                        </label>

                        <input type="date"
                               name="from_date"
                               class="form-control"
                               value="{{ request('from_date') }}">
                    </div>

                    <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                        <label class="filter-label">
                            <i class="far fa-calendar-check mr-1" style="color:var(--bh-violet);"></i>
                            To Date
                        </label>

                        <input type="date"
                               name="to_date"
                               class="form-control"
                               value="{{ request('to_date') }}">
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label class="filter-label">Actions</label>

                        <div class="d-flex">
                            <button type="submit"
                                    class="filter-btn mr-2 flex-fill"
                                    title="Search">
                                <i class="fas fa-search"></i>
                            </button>

                            <a href="{{ route('pos-billing.history') }}"
                               class="reset-btn flex-fill d-flex align-items-center justify-content-center"
                               title="Reset Filters">
                                <i class="fas fa-sync-alt"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </form>

            {{-- INVOICE TABLE --}}
            <div class="table-container">

                <div class="table-responsive">
                    <table class="table table-hover">

                        <thead>
                            <tr>
                                <th>Invoice No.</th>
                                <th>Date & Time</th>
                                <th>Customer</th>
                                <th>Contractor</th>
                                <th>Total</th>
                                <th>Paid</th>
                                <th>Due</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($bills as $bill)

                                @php
                                    $invoiceDateTime = $bill->completed_at ?? $bill->bill_date;
                                @endphp

                                <tr>

                                    <td>
                                        <span class="invoice-number">
                                            {{ $bill->invoice_number }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="font-weight-bold" style="color:var(--bh-ink);">
                                            {{ $invoiceDateTime ? $invoiceDateTime->format('d M Y') : '-' }}
                                        </div>

                                        <small class="text-muted">
                                            {{ $invoiceDateTime ? $invoiceDateTime->format('h:i A') : '-' }}
                                        </small>
                                    </td>

                                    <td>
                                        <span class="customer-name">
                                            {{ $bill->customer->name ?? 'Walk-in Customer' }}
                                        </span>
                                    </td>

                                    <td>
                                        @if($bill->contractor)
                                            <span class="contractor-name">
                                                <i class="fas fa-user-tie"></i>
                                                {{ $bill->contractor->name }}
                                            </span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>

                                    <td class="amount">
                                        ₹{{ number_format($bill->grand_total, 2) }}
                                    </td>

                                    <td class="amount">
                                        ₹{{ number_format($bill->paid_amount, 2) }}
                                    </td>

                                    <td class="due-amount">
                                        ₹{{ number_format($bill->balance_due, 2) }}
                                    </td>

                                    <td>
                                        @if($bill->balance_due <= 0.01)

                                            <span class="status-badge status-paid">
                                                <i class="fas fa-check-circle mr-1"></i>
                                                Paid
                                            </span>

                                        @elseif($bill->paid_amount > 0)

                                            <span class="status-badge status-partial">
                                                <i class="fas fa-clock mr-1"></i>
                                                Partial
                                            </span>

                                        @else

                                            <span class="status-badge status-credit">
                                                <i class="fas fa-exclamation-circle mr-1"></i>
                                                Credit
                                            </span>

                                        @endif
                                    </td>

                                    <td>
                                        <div class="action-buttons">

                                            <a href="{{ route('pos-billing.invoice', $bill->id) }}"
                                               class="view-btn"
                                               target="_blank">
                                                <i class="fas fa-eye"></i>
                                                View / Print
                                            </a>

                                            <form action="{{ route('pos-billing.delete', $bill->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete invoice {{ $bill->invoice_number }}? Stock will be restored.');">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="delete-btn">
                                                    <i class="fas fa-trash"></i>
                                                    Delete
                                                </button>

                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="9" class="empty-state">

                                        <div class="empty-icon">
                                            <i class="fas fa-file-invoice"></i>
                                        </div>

                                        <h6 class="font-weight-bold" style="color:var(--bh-ink);">
                                            No Invoices Found
                                        </h6>

                                        <p class="mb-0">
                                            No completed billing records match your search.
                                        </p>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>
                </div>

            </div>

            {{-- PAGINATION --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap mt-4">

                <small class="text-muted mb-2">
                    Showing billing records
                </small>

                <div>
                    {{ $bills->appends(request()->query())->links() }}
                </div>

            </div>

        </div>
    </div>

</div>

@endsection