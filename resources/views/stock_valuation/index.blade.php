@extends('layouts.app')

@section('title', 'Stock Valuation')
@section('page_title', 'Stock Valuation')
@section('page_subtitle', 'Inventory valuation and stock cost analysis')

@section('content')
<div class="container-fluid py-4 sv-page">

<style>
:root {
    --sv-ink: #13112b;
    --sv-muted: #5c647d;
    --sv-cyan: #06b6d4;
    --sv-violet: #7c3aed;
    --sv-magenta: #ec4899;
    --sv-emerald: #10b981;
    --sv-cobalt: #2563eb;
}

.sv-page {
    color: var(--sv-ink);
    font-family: 'DM Sans', 'Manrope', sans-serif;
    padding-bottom: 30px;
}

/* =========================
   3D STUDIO PAGE HEADER
========================= */
.sv-page .sv-header {
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    border-radius: 24px;
    padding: 27px 30px;
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
}

.sv-page .sv-header:before {
    content: "";
    position: absolute;
    width: 240px;
    height: 240px;
    top: -120px;
    right: 115px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
    pointer-events: none;
}

.sv-page .sv-header:after {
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

.sv-page .sv-header-content {
    position: relative;
    z-index: 2;
}

.sv-page .sv-header-icon {
    width: 58px;
    height: 58px;
    flex: 0 0 58px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 18px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.35);
    color: #ffffff;
    font-size: 22px;
    box-shadow:
        0 12px 22px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.sv-page .sv-title {
    font-family: 'Manrope', sans-serif;
    font-size: 24px;
    font-weight: 800;
    letter-spacing: -0.4px;
    color: #ffffff;
    margin-bottom: 5px;
}

.sv-page .sv-subtitle {
    color: #cbd5e1;
    font-size: 13px;
    margin: 0;
}

.sv-page .sv-header-btn {
    background: linear-gradient(145deg, #ffffff, #f8faff);
    color: var(--sv-ink);
    border: 1px solid rgba(255, 255, 255, 0.85);
    border-radius: 13px;
    padding: 11px 19px;
    font-size: 12.5px;
    font-weight: 800;
    transition: all 0.22s ease;
    box-shadow: 0 8px 18px -6px rgba(0, 0, 0, 0.25);
}

.sv-page .sv-header-btn:hover {
    background: #eef2ff;
    color: var(--sv-violet);
    transform: translateY(-2px);
    text-decoration: none;
}

/* =========================
   3D TACTILE CLAY STAT CARDS
========================= */
.sv-page .sv-stat {
    position: relative;
    overflow: hidden;
    height: 100%;
    min-height: 155px;
    padding: 20px 22px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 22px;
    box-shadow:
        0 16px 32px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
        inset 0 -3px 6px rgba(148, 163, 184, 0.14);
    transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
    isolation: isolate;
}

.sv-page .sv-stat:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow:
        0 24px 40px -12px rgba(30, 27, 75, 0.20),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
        inset 0 -3px 6px rgba(148, 163, 184, 0.16);
}

.sv-page .sv-stat:after {
    content: "";
    position: absolute;
    z-index: -1;
    width: 110px;
    height: 110px;
    right: -30px;
    bottom: -36px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.36);
    pointer-events: none;
}

.sv-page .sv-stat-content {
    position: relative;
    z-index: 2;
}

.sv-page .sv-stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.sv-page .sv-stat-label {
    color: var(--sv-muted);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.65px;
    text-transform: uppercase;
}

.sv-page .sv-stat-icon {
    width: 46px;
    height: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 46px;
    border-radius: 14px;
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.45);
    font-size: 18px;
}

.sv-page .sv-stat h3 {
    position: relative;
    z-index: 2;
    margin: 14px 0 5px;
    font-family: 'Manrope', sans-serif;
    font-size: clamp(23px, 2vw, 29px);
    font-weight: 800;
    letter-spacing: -0.5px;
    color: var(--sv-ink);
    overflow-wrap: anywhere;
}

.sv-page .sv-stat-note {
    position: relative;
    z-index: 2;
    color: var(--sv-muted);
    font-size: 11px;
    font-weight: 600;
}

/* CLAY GRADIENTS */
.sv-page .sv-stat-blue {
    background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
}
.sv-page .sv-stat-blue .sv-stat-icon {
    background: linear-gradient(145deg, #06b6d4, #2563eb);
    box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.55), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.sv-page .sv-stat-purple {
    background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
}
.sv-page .sv-stat-purple .sv-stat-icon {
    background: linear-gradient(145deg, #7c3aed, #ec4899);
    box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.sv-page .sv-stat-orange {
    background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
}
.sv-page .sv-stat-orange .sv-stat-icon {
    background: linear-gradient(145deg, #10b981, #059669);
    box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

/* MAIN CARDS */
.sv-page .sv-card {
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    overflow: hidden;
}

.sv-page .sv-card-header {
    background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
    border-bottom: 1px solid #e0e7ff;
    padding: 21px 25px;
}

.sv-page .sv-card-body {
    padding: 23px 25px;
    background: linear-gradient(145deg, #ffffff 0%, #f8faff 100%);
}

.sv-page .sv-card-title {
    font-family: 'Manrope', sans-serif;
    color: var(--sv-ink);
    font-size: 16px;
    font-weight: 800;
    margin: 0;
}

.sv-page .sv-card-description {
    color: var(--sv-muted);
    font-size: 12px;
    margin-top: 4px;
}

.sv-page .sv-heading-icon {
    width: 44px;
    height: 44px;
    flex: 0 0 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    color: #ffffff;
    font-size: 17px;
    margin-right: 12px;
}

/* FILTERS */
.sv-page .sv-filter-label {
    display: block;
    color: var(--sv-ink);
    font-size: 12px;
    font-weight: 800;
    margin-bottom: 8px;
}

.sv-page .form-control,
.sv-page .custom-select,
.sv-page .input-group-text {
    min-height: 45px;
    border: 1px solid #dde4ff;
    background: #ffffff;
    color: var(--sv-ink);
    font-size: 12.5px;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
}

.sv-page .form-control,
.sv-page .custom-select {
    border-radius: 12px;
}

.sv-page .input-group-text {
    border-radius: 12px 0 0 12px;
    background: #f5f7ff;
    color: var(--sv-violet);
}

.sv-page .input-group .form-control {
    border-radius: 0 12px 12px 0;
}

.sv-page .form-control:hover,
.sv-page .custom-select:hover {
    border-color: #c7d2fe;
}

.sv-page .form-control:focus,
.sv-page .custom-select:focus {
    border-color: var(--sv-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    outline: none;
}

.sv-page .sv-btn {
    min-height: 44px;
    border-radius: 13px;
    padding: 10px 19px;
    font-size: 12.5px;
    font-weight: 800;
    transition: all 0.22s ease;
}

.sv-page .sv-btn:hover {
    transform: translateY(-2px);
}

.sv-page .sv-btn-primary {
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.28);
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
        inset 0 -2px 4px rgba(30, 27, 75, 0.25);
}

.sv-page .sv-btn-primary:hover {
    color: #ffffff;
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.sv-page .sv-btn-outline {
    background: linear-gradient(145deg, #ffffff, #f8faff);
    color: var(--sv-ink);
    border: 1px solid #dde4ff;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
}

.sv-page .sv-btn-outline:hover {
    background: #eef2ff;
    color: var(--sv-violet);
    border-color: #c7d2fe;
    text-decoration: none;
}

/* METHOD BADGE */
.sv-page .sv-method {
    display: inline-flex;
    align-items: center;
    padding: 9px 15px;
    border-radius: 30px;
    background: linear-gradient(135deg, #f5f7ff 0%, #ede9fe 100%);
    color: var(--sv-violet);
    border: 1px solid #ddd6fe;
    font-size: 11.5px;
    font-weight: 800;
}

.sv-page .sv-method i {
    margin-right: 7px;
}

/* TABLE */
.sv-page .sv-table {
    margin: 0;
    white-space: nowrap;
}

.sv-page .sv-table thead th {
    background: #f5f7ff;
    color: var(--sv-muted);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.65px;
    text-transform: uppercase;
    border-top: 0;
    border-bottom: 1px solid #dde4ff;
    padding: 16px 17px;
}

.sv-page .sv-table td {
    padding: 16px 17px;
    vertical-align: middle;
    border-top: 1px solid #eef2ff;
    background: #ffffff;
    color: var(--sv-muted);
    font-size: 12.5px;
}

.sv-page .sv-table tbody tr {
    transition: background 0.18s ease;
}

.sv-page .sv-table tbody tr:hover td {
    background: #f8faff;
}

.sv-page .sv-product {
    font-weight: 800;
    color: var(--sv-ink);
    margin-bottom: 4px;
}

.sv-page .sv-muted {
    color: var(--sv-muted);
    font-size: 11px;
}

.sv-page .sv-id {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 10px;
    background: #f5f7ff;
    border: 1px solid #ddd6fe;
    color: var(--sv-violet);
    font-size: 11.5px;
    font-weight: 800;
}

.sv-page .sv-value {
    color: #047857;
    font-weight: 800;
}

.sv-page .sv-cost {
    color: var(--sv-ink);
    font-weight: 700;
}

/* TABLE FOOTER */
.sv-page .sv-total-row th {
    background: #f5f7ff;
    color: var(--sv-ink);
    padding: 17px;
    border-top: 1px solid #dde4ff;
    font-size: 13px;
    font-weight: 800;
}

.sv-page .sv-total-value {
    color: #047857;
    font-size: 15px;
    font-weight: 800;
}

/* EMPTY STATE */
.sv-page .sv-empty {
    padding: 55px 20px;
    text-align: center;
    color: var(--sv-muted);
}

.sv-page .sv-empty-icon {
    width: 72px;
    height: 72px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    border-radius: 22px;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    box-shadow: 0 12px 24px -8px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    color: #ffffff;
    font-size: 28px;
}

.sv-page .sv-empty h6 {
    font-family: 'Manrope', sans-serif;
    color: var(--sv-ink);
    font-size: 15px;
    font-weight: 800;
}

.sv-page .sv-empty p {
    font-size: 12.5px;
}

/* PAGINATION */
.sv-page .sv-card-footer {
    background: #f8faff;
    border-top: 1px solid #e0e7ff;
    padding: 17px 22px;
}

.sv-page .pagination {
    margin: 0;
}

.sv-page .page-link {
    border-radius: 10px;
    margin: 0 3px;
    border-color: #dde4ff;
    color: var(--sv-ink);
    font-size: 11.5px;
    font-weight: 700;
}

.sv-page .page-link:hover {
    background: #eef2ff;
    border-color: #c7d2fe;
    color: var(--sv-violet);
}

.sv-page .page-item.active .page-link {
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border-color: transparent;
    color: #ffffff;
    box-shadow: 0 6px 14px -4px rgba(124, 58, 237, 0.45);
}

.sv-page .page-item.disabled .page-link {
    color: #94a3b8;
    background: #f8faff;
}

/* RESPONSIVE */
@media(max-width:767.98px) {
    .sv-page .sv-header {
        padding: 20px;
        border-radius: 20px;
    }

    .sv-page .sv-title {
        font-size: 20px;
    }

    .sv-page .sv-header-icon {
        width: 49px;
        height: 49px;
        flex-basis: 49px;
        font-size: 19px;
    }

    .sv-page .sv-stat {
        padding: 19px;
    }

    .sv-page .sv-card-header,
    .sv-page .sv-card-body {
        padding: 18px;
    }

    .sv-page .sv-table td,
    .sv-page .sv-table th {
        padding: 13px;
    }
}

@media(max-width:480px) {
    .sv-page .sv-header-content {
        align-items: flex-start !important;
    }

    .sv-page .sv-header-btn {
        margin-top: 15px;
    }
}

@media(prefers-reduced-motion:reduce) {
    .sv-page * {
        animation: none!important;
        transition: none!important;
    }
}
</style>

{{-- PAGE HEADER --}}
<div class="sv-header mb-4">
    <div class="sv-header-content d-flex justify-content-between align-items-center flex-wrap">

        <div class="d-flex align-items-center mb-2 mb-md-0">
            <div class="sv-header-icon mr-3">
                <i class="fas fa-calculator"></i>
            </div>

            <div>
                <h3 class="sv-title">Stock Valuation</h3>
                <p class="sv-subtitle">
                    Inventory valuation and stock cost analysis.
                </p>
            </div>
        </div>

        <a href="{{ route('inventory.index') }}"
           class="btn sv-header-btn">
            <i class="fas fa-boxes mr-2"></i>
            Inventory
        </a>

    </div>
</div>

{{-- STATISTICS --}}
<div class="row mb-4">

    {{-- BLUE CARD --}}
    <div class="col-lg-4 col-md-6 mb-3">
        <div class="sv-stat sv-stat-blue">
            <div class="sv-stat-content">

                <div class="sv-stat-top">
                    <small class="sv-stat-label">Inventory Items</small>

                    <div class="sv-stat-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                </div>

                <h3>{{ number_format($totalProducts) }}</h3>

                <small class="sv-stat-note">
                    Available stock records
                </small>

            </div>
        </div>
    </div>

    {{-- PURPLE CARD --}}
    <div class="col-lg-4 col-md-6 mb-3">
        <div class="sv-stat sv-stat-purple">
            <div class="sv-stat-content">

                <div class="sv-stat-top">
                    <small class="sv-stat-label">Total Stock Quantity</small>

                    <div class="sv-stat-icon">
                        <i class="fas fa-cubes"></i>
                    </div>
                </div>

                <h3>{{ number_format($totalQuantity,3) }}</h3>

                <small class="sv-stat-note">
                    Current inventory quantity
                </small>

            </div>
        </div>
    </div>

    {{-- ORANGE CARD --}}
    <div class="col-lg-4 col-md-6 mb-3">
        <div class="sv-stat sv-stat-orange">
            <div class="sv-stat-content">

                <div class="sv-stat-top">
                    <small class="sv-stat-label">Total Stock Value</small>

                    <div class="sv-stat-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>

                <h3>₹{{ number_format($totalValuation,2) }}</h3>

                <small class="sv-stat-note">
                    {{ $method === 'last' ? 'Last Purchase Price' : 'Weighted Average Cost' }}
                </small>

            </div>
        </div>
    </div>

</div>

{{-- FILTER --}}
<div class="sv-card mb-4">

    <div class="sv-card-header">
        <div class="d-flex align-items-center">
            <div class="sv-heading-icon">
                <i class="fas fa-sliders-h"></i>
            </div>

            <div>
                <h5 class="sv-card-title">Valuation Filters</h5>
                <small class="sv-card-description">
                    Search inventory and select valuation method.
                </small>
            </div>
        </div>
    </div>

    <div class="sv-card-body">

        <form method="GET" action="{{ route('stock-valuation.index') }}">

            <div class="row align-items-end">

                <div class="col-md-5 mb-3">
                    <label class="sv-filter-label">Search Product</label>

                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">
                                <i class="fas fa-search"></i>
                            </span>
                        </div>

                        <input type="text"
                               name="search"
                               class="form-control"
                               value="{{ request('search') }}"
                               placeholder="Search product name...">
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="sv-filter-label">Valuation Method</label>

                    <select name="method" class="custom-select">
                        <option value="average"
                            {{ $method === 'average' ? 'selected' : '' }}>
                            Weighted Average Cost
                        </option>

                        <option value="last"
                            {{ $method === 'last' ? 'selected' : '' }}>
                            Last Purchase Price
                        </option>
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="sv-filter-label d-none d-md-block">&nbsp;</label>

                    <div class="d-flex flex-wrap">
                        <button type="submit"
                                class="btn sv-btn sv-btn-primary mr-2 mb-2">
                            <i class="fas fa-search mr-1"></i>
                            Apply
                        </button>

                        <a href="{{ route('stock-valuation.index') }}"
                           class="btn sv-btn sv-btn-outline mb-2">
                            <i class="fas fa-redo-alt mr-1"></i>
                            Reset
                        </a>
                    </div>
                </div>

            </div>

        </form>

    </div>
</div>

{{-- VALUATION TABLE --}}
<div class="sv-card">

    <div class="sv-card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap">

            <div class="mb-2 mb-md-0">
                <h5 class="sv-card-title">
                    <i class="fas fa-chart-line mr-2"
                       style="color:var(--sv-violet);"></i>
                    Inventory Valuation Report
                </h5>

                <small class="sv-card-description">
                    Product-wise current stock valuation
                </small>
            </div>

            <span class="sv-method">
                <i class="fas fa-calculator"></i>
                {{ $method === 'last' ? 'Last Purchase Price' : 'Weighted Average Cost' }}
            </span>

        </div>
    </div>

    <div class="table-responsive">

        <table class="table sv-table">

            <thead>
                <tr>
                    <th>Product</th>
                    <th>Inventory ID</th>
                    <th class="text-right">Quantity</th>
                    <th class="text-right">Average Cost</th>
                    <th class="text-right">Last Purchase</th>
                    <th class="text-right">Selected Cost</th>
                    <th class="text-right">Stock Value</th>
                </tr>
            </thead>

            <tbody>

            @forelse($inventories as $inventory)

                <tr>

                    <td>
                        <div class="sv-product">
                            {{ $inventory->product?->product_name ?? 'N/A' }}
                        </div>

                        <small class="sv-muted">
                            Product ID: {{ $inventory->product_id }}
                        </small>
                    </td>

                    <td>
                        <span class="sv-id">
                            #{{ $inventory->id }}
                        </span>
                    </td>

                    <td class="text-right font-weight-bold" style="color:var(--sv-ink);">
                        {{ number_format($inventory->quantity,3) }}
                    </td>

                    <td class="text-right sv-cost">
                        ₹{{ number_format($inventory->average_cost,2) }}
                    </td>

                    <td class="text-right sv-cost">
                        ₹{{ number_format($inventory->last_purchase_price,2) }}
                    </td>

                    <td class="text-right font-weight-bold" style="color:var(--sv-ink);">
                        ₹{{ number_format($inventory->valuation_unit_cost,2) }}
                    </td>

                    <td class="text-right sv-value">
                        ₹{{ number_format($inventory->valuation_total,2) }}
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="7">

                        <div class="sv-empty">
                            <div class="sv-empty-icon">
                                <i class="fas fa-box-open"></i>
                            </div>

                            <h6>
                                No Inventory Records Found
                            </h6>

                            <p class="mb-3">
                                No available stock matches your search.
                            </p>

                            <a href="{{ route('inventory.index') }}"
                               class="btn sv-btn sv-btn-outline">
                                <i class="fas fa-boxes mr-1"></i>
                                View Inventory
                            </a>
                        </div>

                    </td>
                </tr>

            @endforelse

            </tbody>

            @if($inventories->count())

                <tfoot>
                    <tr class="sv-total-row">
                        <th colspan="6" class="text-right">
                            Current Page Total
                        </th>

                        <th class="text-right sv-total-value">
                            ₹{{ number_format($inventories->sum('valuation_total'),2) }}
                        </th>
                    </tr>
                </tfoot>

            @endif

        </table>

    </div>

    {{-- PAGINATION --}}
    @if($inventories->hasPages())
        <div class="sv-card-footer">
            {{ $inventories->links() }}
        </div>
    @endif

</div>

</div>
@endsection