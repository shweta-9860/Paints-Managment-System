@extends('layouts.app')

@section('title', 'Product Variants')
@section('page_title', 'Product Variants')
@section('page_subtitle', 'Manage all product sizes, bases, finishes and shades')

@push('styles')
<style>
/* ==========================================
   ZAPPAINTPRO - PRODUCT VARIANTS
   3D Tactile Studio Theme (Cyan + Violet + Magenta)
========================================== */

:root {
    --variant-ink: #13112b;
    --variant-muted: #5c647d;
    --variant-cyan: #06b6d4;
    --variant-violet: #7c3aed;
    --variant-magenta: #ec4899;
    --variant-emerald: #10b981;
    --variant-cobalt: #2563eb;
}

.all-variants-page {
    padding-bottom: 30px;
    color: var(--variant-ink);
    font-family: 'DM Sans', 'Inter', sans-serif;
    animation: variantsFadeIn .45s ease;
}

@keyframes variantsFadeIn {
    from {
        opacity: 0;
        transform: translateY(12px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ==========================================
   3D STUDIO HERO HEADER
========================================== */

.variant-hero {
    position: relative;
    overflow: hidden;
    padding: 27px 30px;
    margin-bottom: 25px;
    border-radius: 24px;
    color: #ffffff;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
}

.variant-hero::before {
    content: "";
    position: absolute;
    width: 240px;
    height: 240px;
    right: 90px;
    top: -115px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
    pointer-events: none;
}

.variant-hero::after {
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

.variant-hero-content {
    position: relative;
    z-index: 2;
}

.variant-hero-icon {
    width: 52px;
    height: 52px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 17px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.35);
    color: #ffffff;
    font-size: 21px;
    margin-right: 14px;
    box-shadow:
        0 12px 22px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.variant-hero h2 {
    display: flex;
    align-items: center;
    font-family: 'Manrope', sans-serif;
    font-size: 24px;
    font-weight: 800;
    margin: 0 0 6px;
    letter-spacing: -0.4px;
}

.variant-hero p {
    color: #cbd5e1;
    font-size: 12px;
    margin: 0;
}

/* ADD VARIANT BUTTON */

.variant-add-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 20px;
    border-radius: 14px;
    background: linear-gradient(145deg, #ffffff, #f5f7ff);
    color: var(--variant-ink) !important;
    border: 1px solid rgba(255, 255, 255, 0.92);
    font-size: 12px;
    font-weight: 800;
    text-decoration: none !important;
    white-space: nowrap;
    box-shadow:
        0 10px 20px -6px rgba(0, 0, 0, 0.28),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.95);
    transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1);
}

.variant-add-btn:hover {
    background: #ffffff;
    color: var(--variant-violet) !important;
    transform: translateY(-3px);
    box-shadow:
        0 14px 26px -6px rgba(6, 182, 212, 0.45),
        inset 0 1.5px 1px rgba(255, 255, 255, 1);
}

/* ==========================================
   3D TACTILE CLAY STATISTIC CARDS
========================================== */

.variant-stat-card {
    position: relative;
    height: 100%;
    min-height: 136px;
    padding: 20px 21px;
    border-radius: 22px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    box-shadow:
        0 16px 32px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
        inset 0 -3px 6px rgba(148, 163, 184, 0.14);
    overflow: hidden;
    transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
    isolation: isolate;
}

.variant-stat-card::before {
    content: "";
    position: absolute;
    width: 130px;
    height: 130px;
    top: -45px;
    right: -35px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.38);
    pointer-events: none;
    z-index: -1;
}

.variant-stat-card:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow:
        0 24px 40px -12px rgba(30, 27, 75, 0.20),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
        inset 0 -3px 6px rgba(148, 163, 184, 0.16);
}

.variant-stat-orange {
    background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
}

.variant-stat-blue {
    background: linear-gradient(145deg, #ffffff 0%, #e0e7ff 100%);
}

.variant-stat-green {
    background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
}

.variant-stat-purple {
    background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
}

.variant-stat-top {
    position: relative;
    z-index: 1;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 13px;
}

.variant-stat-label {
    font-size: 10px;
    font-weight: 800;
    color: var(--variant-muted);
    text-transform: uppercase;
    letter-spacing: 0.65px;
}

.variant-stat-icon {
    width: 44px;
    height: 44px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.45);
    font-size: 16px;
}

.variant-stat-orange .variant-stat-icon {
    background: linear-gradient(145deg, #06b6d4, #2563eb);
    box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.55), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.variant-stat-blue .variant-stat-icon {
    background: linear-gradient(145deg, #2563eb, #7c3aed);
    box-shadow: 0 10px 20px -6px rgba(37, 99, 235, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.variant-stat-green .variant-stat-icon {
    background: linear-gradient(145deg, #10b981, #059669);
    box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.variant-stat-purple .variant-stat-icon {
    background: linear-gradient(145deg, #ec4899, #be185d);
    box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.variant-stat-number {
    position: relative;
    z-index: 1;
    color: var(--variant-ink);
    font-family: 'Manrope', sans-serif;
    font-size: 26px;
    line-height: 1.15;
    font-weight: 800;
    letter-spacing: -0.5px;
}

.variant-stat-description {
    position: relative;
    z-index: 1;
    color: var(--variant-muted);
    font-size: 10.5px;
    margin-top: 6px;
}

/* ==========================================
   3D MAIN TABLE CARD
========================================== */

.all-variants-card {
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    overflow: hidden;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
}

.all-variants-card-header {
    padding: 22px 24px;
    background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
    border-bottom: 1px solid #e0e7ff;
}

.all-variants-heading {
    display: flex;
    align-items: center;
    min-width: 0;
}

.all-variants-heading-icon {
    width: 48px;
    height: 48px;
    min-width: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 13px;
    border-radius: 15px;
    color: #ffffff;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    box-shadow:
        0 8px 18px -6px rgba(124, 58, 237, 0.48),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    font-size: 19px;
}

.all-variants-title {
    color: var(--variant-ink);
    font-family: 'Manrope', sans-serif;
    font-size: 16.5px;
    font-weight: 800;
    margin: 0;
}

.all-variants-subtitle {
    color: var(--variant-muted);
    font-size: 11px;
    margin-top: 4px;
}

/* ==========================================
   SEARCH TOOLBAR
========================================== */

.all-variants-toolbar {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    margin-top: 20px;
}

.all-variants-search {
    position: relative;
    flex: 1 1 260px;
    max-width: 420px;
    margin-right: 11px;
}

.all-variants-search i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--variant-violet);
    pointer-events: none;
}

.all-variants-search input {
    width: 100%;
    height: 45px;
    padding: 10px 14px 10px 42px;
    border: 1px solid #dde4ff;
    border-radius: 12px;
    background: #ffffff;
    color: var(--variant-ink);
    font-size: 12px;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: 0.22s ease;
}

.all-variants-search input:focus {
    outline: none;
    background: #ffffff;
    border-color: var(--variant-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
}

.variant-record-badge {
    display: inline-flex;
    align-items: center;
    padding: 9px 14px;
    border-radius: 999px;
    background: linear-gradient(135deg, #e0f2fe, #ede9fe);
    color: var(--variant-violet);
    font-size: 11px;
    font-weight: 800;
}

/* ==========================================
   ALERT
========================================== */

.all-variants-page .alert-success {
    margin: 0 22px 18px;
    border: none;
    border-radius: 14px;
    background: #d1fae5;
    color: #047857;
    font-size: 13px;
    box-shadow: 0 8px 20px -8px rgba(16, 185, 129, 0.22);
}

/* ==========================================
   TABLE
========================================== */

.all-variants-table-wrapper {
    width: 100%;
    overflow-x: auto;
    padding: 0 20px;
    scrollbar-width: thin;
}

.all-variants-table {
    width: 100%;
    min-width: 1100px;
    margin-bottom: 0;
    border-collapse: separate;
    border-spacing: 0;
}

.all-variants-table thead th {
    padding: 15px 14px;
    background: #f5f7ff;
    color: var(--variant-muted);
    border: none;
    border-bottom: 1px solid #dde4ff;
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.65px;
    white-space: nowrap;
}

.all-variants-table thead th:first-child {
    border-radius: 12px 0 0 0;
}

.all-variants-table thead th:last-child {
    border-radius: 0 12px 0 0;
}

.all-variants-table tbody td {
    padding: 15px 14px;
    vertical-align: middle;
    color: var(--variant-muted);
    font-size: 12px;
    border-top: 1px solid #eef2ff;
    white-space: nowrap;
}

.all-variants-table tbody tr:first-child td {
    border-top: none;
}

.all-variants-table tbody tr {
    transition: background 0.2s ease;
}

.all-variants-table tbody tr:hover {
    background: #f8faff;
}

.variant-product-name {
    color: var(--variant-ink);
    font-weight: 800;
    max-width: 210px;
    white-space: normal;
    line-height: 1.5;
}

.variant-name-text {
    color: var(--variant-ink);
    font-weight: 700;
}

/* SKU */

.variant-sku {
    display: inline-flex;
    align-items: center;
    padding: 6px 11px;
    border-radius: 9px;
    color: var(--variant-violet);
    background: #ede9fe;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.2px;
}

/* PRICE */

.variant-price {
    color: var(--variant-ink);
    font-weight: 800;
    font-size: 13px;
}

/* STOCK */

.variant-stock {
    display: inline-flex;
    align-items: center;
    font-weight: 800;
    font-size: 12px;
}

.variant-stock.low {
    color: #be185d;
}

.variant-stock.normal {
    color: #047857;
}

/* STATUS */

.variant-status {
    display: inline-flex;
    align-items: center;
    padding: 6px 11px;
    border-radius: 999px;
    font-size: 10px;
    font-weight: 800;
}

.variant-status.active {
    color: #047857;
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
}

.variant-status.inactive {
    color: var(--variant-muted);
    background: #eef2ff;
}

/* ACTION */

.variant-actions {
    display: flex;
    align-items: center;
}

.variant-action-btn {
    width: 36px;
    height: 36px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    border: 1px solid #bfdbfe;
    text-decoration: none !important;
    transition: 0.2s ease;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.14);
}

.variant-edit-btn {
    background: #eff6ff;
    color: #2563eb;
}

.variant-edit-btn:hover {
    background: linear-gradient(135deg, #06b6d4, #2563eb);
    color: #ffffff;
    border-color: transparent;
    transform: translateY(-2px);
    box-shadow: 0 8px 16px -4px rgba(37, 99, 235, 0.35);
}

/* ==========================================
   EMPTY STATE
========================================== */

.variant-empty-state {
    text-align: center;
    padding: 55px 20px !important;
    white-space: normal !important;
}

.variant-empty-icon {
    width: 74px;
    height: 74px;
    border-radius: 22px;
    margin: 0 auto 17px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    color: #ffffff;
    font-size: 28px;
    box-shadow: 0 12px 24px -8px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.variant-empty-state h5 {
    color: var(--variant-ink);
    font-weight: 800;
    font-size: 16px;
    margin-bottom: 8px;
}

.variant-empty-state p {
    color: var(--variant-muted);
    font-size: 12px;
    margin-bottom: 19px;
}

/* ==========================================
   FOOTER & PAGINATION
========================================== */

.all-variants-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    padding: 19px 24px;
    border-top: 1px solid #e0e7ff;
    background: #f8faff;
}

.variant-record-count {
    color: var(--variant-muted);
    font-size: 11px;
    font-weight: 700;
}

.all-variants-footer nav {
    margin-left: auto;
}

.all-variants-footer .pagination {
    margin-bottom: 0;
}

.all-variants-footer .page-link {
    border-radius: 10px !important;
    border: 1px solid #dde4ff;
    color: var(--variant-ink);
    font-size: 11px;
    font-weight: 700;
    margin: 0 2px;
}

.all-variants-footer .page-link:hover {
    background: #eef2ff;
    border-color: #c7d2fe;
    color: var(--variant-violet);
}

.all-variants-footer .page-item.active .page-link {
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border-color: transparent;
    color: #ffffff;
    box-shadow: 0 6px 14px -4px rgba(124, 58, 237, 0.45);
}

.all-variants-footer .page-item.disabled .page-link {
    color: #94a3b8;
}

/* ==========================================
   RESPONSIVE
========================================== */

@media(max-width:991px) {
    .variant-hero {
        padding: 23px;
    }

    .all-variants-card-header {
        padding: 19px;
    }
}

@media(max-width:767px) {
    .variant-hero h2 {
        font-size: 20px;
    }

    .variant-hero-icon {
        width: 45px;
        height: 45px;
        font-size: 19px;
    }

    .variant-add-btn {
        margin-top: 18px;
        width: 100%;
    }

    .variant-stat-card {
        min-height: 125px;
    }

    .all-variants-toolbar {
        display: block;
    }

    .all-variants-search {
        max-width: 100%;
        margin: 0 0 12px;
    }

    .all-variants-table-wrapper {
        padding: 0 12px;
    }

    .all-variants-footer {
        padding: 17px;
        align-items: flex-start;
        flex-direction: column;
    }

    .all-variants-footer nav {
        margin-left: 0;
        max-width: 100%;
        overflow-x: auto;
    }
}
</style>
@endpush

@section('content')

<div class="all-variants-page">

    {{-- 3D STUDIO HERO HEADER --}}
    <div class="variant-hero">
        <div class="variant-hero-content d-flex flex-wrap justify-content-between align-items-center">

            <div>
                <h2>
                    <span class="variant-hero-icon">
                        <i class="fas fa-layer-group"></i>
                    </span>
                    Product Variants
                </h2>

                <p>
                    Manage all product sizes, bases, finishes and shades from one place.
                </p>
            </div>

            <a href="{{ route('products.variants.global-create') }}"
               class="variant-add-btn">
                <i class="fas fa-plus mr-2"></i>
                Add New Variant
            </a>

        </div>
    </div>

    {{-- 3D TACTILE CLAY STATISTICS --}}
    <div class="row mb-4">

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="variant-stat-card variant-stat-orange">
                <div class="variant-stat-top">
                    <div class="variant-stat-label">Total Variants</div>
                    <div class="variant-stat-icon">
                        <i class="fas fa-layer-group"></i>
                    </div>
                </div>
                <div class="variant-stat-number">
                    {{ number_format($variants->total()) }}
                </div>
                <div class="variant-stat-description">
                    Registered product variants
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="variant-stat-card variant-stat-blue">
                <div class="variant-stat-top">
                    <div class="variant-stat-label">Active Variants</div>
                    <div class="variant-stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <div class="variant-stat-number">
                    {{ number_format($variants->getCollection()->where('status', true)->count()) }}
                </div>
                <div class="variant-stat-description">
                    Active variants on this page
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="variant-stat-card variant-stat-green">
                <div class="variant-stat-top">
                    <div class="variant-stat-label">Available Stock</div>
                    <div class="variant-stat-icon">
                        <i class="fas fa-warehouse"></i>
                    </div>
                </div>
                <div class="variant-stat-number">
                    {{ number_format((float)$variants->getCollection()->sum('stock_quantity'), 2) }}
                </div>
                <div class="variant-stat-description">
                    Quantity on current page
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="variant-stat-card variant-stat-purple">
                <div class="variant-stat-top">
                    <div class="variant-stat-label">Low Stock</div>
                    <div class="variant-stat-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
                <div class="variant-stat-number">
                    {{ $variants->getCollection()->filter(function($variant) {
                        return (float)$variant->stock_quantity <= (float)$variant->min_stock;
                    })->count() }}
                </div>
                <div class="variant-stat-description">
                    Variants needing restock on this page
                </div>
            </div>
        </div>

    </div>

    {{-- MAIN TABLE CARD --}}
    <div class="all-variants-card">

        {{-- CARD HEADER --}}
        <div class="all-variants-card-header">

            <div class="d-flex flex-wrap justify-content-between align-items-center">

                <div class="all-variants-heading">
                    <div class="all-variants-heading-icon">
                        <i class="fas fa-list"></i>
                    </div>

                    <div>
                        <h5 class="all-variants-title">
                            All Product Variants
                        </h5>

                        <div class="all-variants-subtitle">
                            View and manage every registered product variant
                        </div>
                    </div>
                </div>

                <span class="variant-record-badge mt-2 mt-md-0">
                    <i class="fas fa-layer-group mr-2"></i>
                    {{ $variants->total() }} Variants
                </span>

            </div>

            {{-- SEARCH --}}
            <div class="all-variants-toolbar">

                <div class="all-variants-search">
                    <i class="fas fa-search"></i>

                    <input type="text"
                           id="variantSearch"
                           class="form-control"
                           placeholder="Search product, SKU, size, base, shade...">
                </div>

            </div>

        </div>

        {{-- TABLE --}}
        <div class="all-variants-table-wrapper">

            <table class="table all-variants-table" id="variantsTable">

                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Variant</th>
                        <th>Size</th>
                        <th>Base</th>
                        <th>Finish</th>
                        <th>Shade</th>
                        <th>SKU</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($variants as $variant)

                        <tr>

                            <td>
                                <div class="variant-product-name">
                                    {{ $variant->product->product_name ?? 'N/A' }}
                                </div>
                            </td>

                            <td>
                                <span class="variant-name-text">
                                    {{ $variant->variant_name }}
                                </span>
                            </td>

                            <td>{{ $variant->size ?: '-' }}</td>

                            <td>{{ $variant->base ?: '-' }}</td>

                            <td>{{ $variant->finish ?: '-' }}</td>

                            <td>{{ $variant->shade ?: '-' }}</td>

                            <td>
                                <span class="variant-sku">
                                    {{ $variant->sku }}
                                </span>
                            </td>

                            <td>
                                <span class="variant-price">
                                    ₹{{ number_format((float)$variant->selling_price, 2) }}
                                </span>
                            </td>

                            <td>
                                <span class="variant-stock {{ (float)$variant->stock_quantity <= (float)$variant->min_stock ? 'low' : 'normal' }}">

                                    <i class="fas {{ (float)$variant->stock_quantity <= (float)$variant->min_stock ? 'fa-exclamation-circle' : 'fa-check-circle' }} mr-1"></i>

                                    {{ $variant->stock_quantity }}
                                </span>
                            </td>

                            <td>
                                @if($variant->status)
                                    <span class="variant-status active">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Active
                                    </span>
                                @else
                                    <span class="variant-status inactive">
                                        <i class="fas fa-minus-circle mr-1"></i>
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="variant-actions">

                                    <a href="{{ route('products.variants.edit', [$variant->product_id, $variant->id]) }}"
                                       class="variant-action-btn variant-edit-btn"
                                       title="Edit Variant">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="11">

                                <div class="variant-empty-state">

                                    <div class="variant-empty-icon">
                                        <i class="fas fa-box-open"></i>
                                    </div>

                                    <h5>No Product Variants Found</h5>

                                    <p>
                                        Start by adding your first product variant.
                                    </p>

                                    <a href="{{ route('products.variants.global-create') }}"
                                       class="variant-add-btn">
                                        <i class="fas fa-plus mr-2"></i>
                                        Add First Variant
                                    </a>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- FOOTER --}}
        <div class="all-variants-footer">

            <div class="variant-record-count">
                Showing {{ $variants->firstItem() ?? 0 }}
                to {{ $variants->lastItem() ?? 0 }}
                of {{ $variants->total() }} variants
            </div>

            {{ $variants->links('pagination::bootstrap-4') }}

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('variantSearch');
    const table = document.getElementById('variantsTable');

    if (!searchInput || !table) {
        return;
    }

    searchInput.addEventListener('input', function () {

        const search = this.value.toLowerCase().trim();
        const rows = table.querySelectorAll('tbody tr');

        rows.forEach(function (row) {

            const text = row.innerText.toLowerCase();

            row.style.display = text.includes(search) ? '' : 'none';

        });

    });

});
</script>
@endpush
