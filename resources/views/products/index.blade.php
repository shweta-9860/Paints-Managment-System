@extends('layouts.app')

@section('title', 'Products Management')
@section('page_title', 'Products Management')
@section('page_subtitle', 'Manage paint products, inventory and pricing')

@push('styles')
<style>
/* =========================================================
   ZAPPAINTPRO PRODUCTS MANAGEMENT
   3D Tactile Studio Theme (Cyan + Violet + Magenta)
========================================================= */

:root {
    --prod-ink: #13112b;
    --prod-muted: #5c647d;
    --prod-cyan: #06b6d4;
    --prod-violet: #7c3aed;
    --prod-magenta: #ec4899;
    --prod-emerald: #10b981;
    --prod-cobalt: #2563eb;
}

.products-page {
    padding-bottom: 28px;
    animation: productFadeIn .45s ease;
    color: var(--prod-ink);
    font-family: 'DM Sans', 'Inter', sans-serif;
}

@keyframes productFadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.products-page * {
    box-sizing: border-box;
}

/* ================= 3D STUDIO HERO ================= */

.product-hero {
    position: relative;
    overflow: hidden;
    padding: 28px 30px;
    margin-bottom: 24px;
    border-radius: 24px;
    color: #ffffff;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
}

.product-hero::before {
    content: "";
    position: absolute;
    width: 240px;
    height: 240px;
    top: -115px;
    right: 90px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
    pointer-events: none;
}

.product-hero::after {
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

.product-hero-content {
    position: relative;
    z-index: 2;
}

.product-hero-icon {
    width: 54px;
    height: 54px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-right: 16px;
    border-radius: 18px;
    color: #ffffff;
    font-size: 21px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.35);
    box-shadow:
        0 12px 22px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.product-hero h2 {
    margin: 0 0 6px;
    font-family: 'Manrope', sans-serif;
    font-size: 24px;
    font-weight: 800;
    letter-spacing: -0.4px;
}

.product-hero p {
    margin: 0;
    color: #cbd5e1;
    font-size: 12px;
}

.product-add-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 11px 20px;
    border-radius: 14px;
    color: var(--prod-ink);
    background: linear-gradient(145deg, #ffffff, #f5f7ff);
    border: 1px solid rgba(255, 255, 255, 0.92);
    font-size: 12px;
    font-weight: 800;
    text-decoration: none !important;
    box-shadow:
        0 10px 20px -6px rgba(0, 0, 0, 0.28),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.95);
    transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1);
}

.product-add-btn:hover {
    color: var(--prod-violet);
    transform: translateY(-3px);
    box-shadow:
        0 14px 26px -6px rgba(6, 182, 212, 0.45),
        inset 0 1.5px 1px rgba(255, 255, 255, 1);
}

/* ================= 3D TACTILE CLAY STAT CARDS ================= */

.product-stat-card {
    position: relative;
    height: 138px;
    min-height: 138px;
    overflow: hidden;
    padding: 21px;
    border-radius: 22px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    box-shadow:
        0 16px 32px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
        inset 0 -3px 6px rgba(148, 163, 184, 0.14);
    transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
    isolation: isolate;
}

.product-stat-card::before {
    content: "";
    position: absolute;
    width: 135px;
    height: 135px;
    top: -48px;
    right: -36px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.38);
    z-index: -1;
}

.product-stat-card:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow:
        0 24px 40px -12px rgba(30, 27, 75, 0.20),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
        inset 0 -3px 6px rgba(148, 163, 184, 0.16);
}

.product-stat-orange {
    background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
}

.product-stat-blue {
    background: linear-gradient(145deg, #ffffff 0%, #e0e7ff 100%);
}

.product-stat-red {
    background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
}

.product-stat-green {
    background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
}

/* Card Label */

.product-stat-label {
    position: relative;
    z-index: 2;
    color: var(--prod-muted);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.7px;
    text-transform: uppercase;
    padding-top: 4px;
}

/* Card Icon */

.product-stat-icon {
    position: absolute;
    top: 17px;
    right: 18px;
    z-index: 3;
    width: 46px;
    height: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 16px;
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.45);
    font-size: 17px;
}

.product-stat-orange .product-stat-icon {
    background: linear-gradient(145deg, #06b6d4, #2563eb);
    box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.55), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.product-stat-blue .product-stat-icon {
    background: linear-gradient(145deg, #7c3aed, #2563eb);
    box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.product-stat-red .product-stat-icon {
    background: linear-gradient(145deg, #ec4899, #be185d);
    box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.product-stat-green .product-stat-icon {
    background: linear-gradient(145deg, #10b981, #059669);
    box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

/* Card Number */

.product-stat-number {
    position: relative;
    z-index: 2;
    margin-top: 18px;
    color: var(--prod-ink);
    font-family: 'Manrope', sans-serif;
    font-size: 26px;
    line-height: 1.15;
    font-weight: 800;
    letter-spacing: -0.5px;
}

.product-stat-sub {
    position: relative;
    z-index: 2;
    margin-top: 6px;
    color: var(--prod-muted);
    font-size: 10.5px;
    font-weight: 500;
}

/* ================= 3D FILTER CARD ================= */

.product-filter-card {
    padding: 22px 24px;
    margin-bottom: 24px;
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
}

.product-filter-title {
    margin-bottom: 18px;
    color: var(--prod-ink);
    font-family: 'Manrope', sans-serif;
    font-size: 15.5px;
    font-weight: 800;
}

.product-filter-title i {
    color: var(--prod-violet);
}

.product-filter-card .form-control {
    width: 100%;
    height: 44px;
    border: 1px solid #dde4ff;
    border-radius: 12px;
    background: #ffffff;
    color: var(--prod-ink);
    font-size: 12px;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
}

.product-filter-card .form-control:focus {
    border-color: var(--prod-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
}

.product-search {
    position: relative;
}

.product-search i {
    position: absolute;
    left: 14px;
    top: 15px;
    z-index: 2;
    color: var(--prod-violet);
    font-size: 12px;
}

.product-search input {
    padding-left: 38px;
}

.product-filter-btn {
    height: 44px;
    border-radius: 12px;
    font-size: 11.5px;
    font-weight: 800;
    transition: all 0.2s ease;
}

.product-btn-primary {
    padding: 10px 18px;
    border: 1px solid rgba(255, 255, 255, 0.25);
    color: #ffffff;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    box-shadow:
        0 8px 18px -6px rgba(37, 99, 235, 0.48),
        inset 0 1px 0 rgba(255, 255, 255, 0.4);
}

.product-btn-primary:hover {
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow:
        0 12px 24px -6px rgba(124, 58, 237, 0.58),
        inset 0 1px 0 rgba(255, 255, 255, 0.55);
}

.product-btn-light {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 44px;
    padding: 10px 13px;
    color: var(--prod-ink);
    background: linear-gradient(145deg, #ffffff, #f8faff);
    border: 1px solid #dde4ff;
    box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.10);
    text-decoration: none !important;
}

.product-btn-light:hover {
    color: var(--prod-violet);
    background: #eef2ff;
    border-color: #c7d2fe;
}

/* ================= 3D TABLE CARD ================= */

.product-table-card {
    overflow: hidden;
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
}

.product-table-header {
    padding: 21px 24px;
    background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
    border-bottom: 1px solid #e0e7ff;
}

.product-table-title {
    color: var(--prod-ink);
    font-family: 'Manrope', sans-serif;
    font-size: 16px;
    font-weight: 800;
}

.product-table-title i {
    color: var(--prod-cyan);
}

.product-table-subtitle {
    margin-top: 4px;
    color: var(--prod-muted);
    font-size: 11px;
}

.product-count-badge {
    display: inline-block;
    padding: 7px 14px;
    border-radius: 999px;
    color: var(--prod-violet);
    background: linear-gradient(135deg, #e0f2fe, #ede9fe);
    font-size: 10.5px;
    font-weight: 800;
}

/* ================= TABLE ================= */

.product-table {
    margin: 0;
    white-space: nowrap;
}

.product-table thead th {
    padding: 15px 13px;
    border-top: 0;
    border-bottom: 1px solid #dde4ff;
    background: #f5f7ff;
    color: var(--prod-muted);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.65px;
    text-transform: uppercase;
    vertical-align: middle;
}

.product-table tbody td {
    padding: 15px 13px;
    border-top: 1px solid #eef2ff;
    color: var(--prod-muted);
    font-size: 12px;
    vertical-align: middle;
}

.product-table tbody tr {
    transition: background 0.2s ease;
}

.product-table tbody tr:hover {
    background: #f8faff;
}

/* Product Information */

.product-row-number {
    color: var(--prod-muted);
    font-weight: 700;
}

.product-name {
    color: var(--prod-ink);
    font-size: 12.5px;
    font-weight: 800;
}

.product-sku {
    margin-top: 4px;
    color: var(--prod-muted);
    font-size: 10px;
}

.product-barcode {
    color: var(--prod-ink);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.3px;
}

.product-barcode-status {
    display: inline-block;
    margin-top: 5px;
    padding: 4px 9px;
    border-radius: 999px;
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
    color: #047857;
    font-size: 9.5px;
    font-weight: 800;
}

.product-brand,
.product-category {
    display: inline-block;
    padding: 6px 11px;
    border-radius: 9px;
    font-size: 10.5px;
    font-weight: 800;
}

.product-brand {
    background: #ede9fe;
    color: var(--prod-violet);
}

.product-category {
    background: #cffafe;
    color: #0e7490;
}

.product-price,
.product-stock {
    color: var(--prod-ink);
    font-size: 12px;
    font-weight: 800;
}

.stock-badge {
    display: inline-block;
    margin-top: 6px;
    padding: 5px 10px;
    border-radius: 999px;
    font-size: 9.5px;
    font-weight: 800;
}

.stock-good {
    color: #047857;
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
}

.stock-low {
    color: #b45309;
    background: linear-gradient(135deg, #fef3c7, #fde68a);
}

.stock-out {
    color: #be185d;
    background: linear-gradient(135deg, #fce7f3, #fbcfe8);
}

/* 3D Action Buttons */

.product-action-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    margin: 0 2px;
    border: 1px solid transparent;
    border-radius: 10px;
    text-decoration: none !important;
    transition: all 0.2s ease;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.14);
    cursor: pointer;
}

.product-action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 16px -4px rgba(30, 27, 75, 0.22);
}

.product-btn-edit {
    color: #2563eb;
    border-color: #bfdbfe;
    background: #eff6ff;
}

.product-btn-edit:hover {
    color: #ffffff;
    background: linear-gradient(135deg, #06b6d4, #2563eb);
    border-color: transparent;
}

.product-btn-delete {
    color: #db2777;
    border-color: #fbcfe8;
    background: #fdf2f8;
}

.product-btn-delete:hover {
    color: #ffffff;
    background: linear-gradient(135deg, #ec4899, #be185d);
    border-color: transparent;
}

/* Empty State */

.product-empty {
    padding: 48px 20px;
    text-align: center;
}

.product-empty-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 74px;
    height: 74px;
    margin: 0 auto 16px;
    border-radius: 22px;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    color: #ffffff;
    font-size: 28px;
    box-shadow: 0 12px 24px -8px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.product-empty h5 {
    color: var(--prod-ink);
    font-weight: 800;
}

.product-empty p {
    color: var(--prod-muted);
    font-size: 11.5px;
}

/* Pagination */

.product-pagination {
    padding: 18px 24px;
    border-top: 1px solid #e0e7ff;
    background: #f8faff;
}

.product-pagination .pagination {
    margin: 0;
}

.product-pagination .page-link {
    margin: 0 3px;
    padding: 7px 12px;
    border: 1px solid #dde4ff;
    border-radius: 10px !important;
    color: var(--prod-ink);
    font-size: 11px;
    font-weight: 700;
}

.product-pagination .page-item.active .page-link {
    border-color: transparent;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    color: #ffffff;
    box-shadow: 0 6px 14px -4px rgba(124, 58, 237, 0.45);
}

/* Alerts */

.products-page .alert {
    border: none;
    border-radius: 14px;
    font-size: 12px;
    box-shadow: 0 8px 20px -8px rgba(30, 27, 75, 0.14);
}

.products-page .alert-success {
    background: #d1fae5;
    color: #047857;
}

.products-page .alert-danger {
    background: #fce7f3;
    color: #be185d;
}

/* Responsive */

@media(max-width:991px) {
    .product-stat-card {
        height: 138px;
    }
}

@media(max-width:767px) {
    .product-hero {
        padding: 22px;
    }

    .product-hero h2 {
        font-size: 21px;
    }

    .product-add-btn {
        margin-top: 17px;
    }

    .product-filter-card {
        padding: 17px;
    }

    .product-table-header {
        padding: 17px;
    }

    .product-pagination {
        overflow-x: auto;
    }
}
</style>
@endpush

@section('content')

<div class="products-page">

    {{-- ALERTS --}}
    
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fa-solid fa-circle-exclamation mr-2"></i>
            {{ session('error') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix these errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 3D STUDIO HERO --}}
    <div class="product-hero">
        <div class="product-hero-content d-flex flex-wrap justify-content-between align-items-center">

            <div class="d-flex align-items-center">
                <div class="product-hero-icon">
                    <i class="fa-solid fa-paint-roller"></i>
                </div>
                <div>
                    <h2>Products Management</h2>
                    <p>Manage paint products, pricing and stock inventory.</p>
                </div>
            </div>

            <a href="{{ route('products.create') }}" class="product-add-btn">
                <i class="fa-solid fa-plus mr-2"></i>
                Add New Product
            </a>

        </div>
    </div>

    {{-- 3D TACTILE CLAY STATISTICS --}}
    <div class="row mb-3">

        {{-- TOTAL PRODUCTS --}}
        <div class="col-xl-4 col-md-6 mb-3">
            <div class="product-stat-card product-stat-orange">

                <div class="product-stat-label">
                    Total Products
                </div>

                <div class="product-stat-icon">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>

                <div class="product-stat-number">
                    {{ number_format($totalProducts) }}
                </div>

                <div class="product-stat-sub">
                    Products in catalog
                </div>

            </div>
        </div>

        {{-- TOTAL STOCK --}}
        <div class="col-xl-4 col-md-6 mb-3">
            <div class="product-stat-card product-stat-blue">

                <div class="product-stat-label">
                    Total Stock
                </div>

                <div class="product-stat-icon">
                    <i class="fa-solid fa-warehouse"></i>
                </div>

                <div class="product-stat-number">
                    {{ number_format($totalStock, 2) }}
                </div>

                <div class="product-stat-sub">
                    Total inventory quantity
                </div>

            </div>
        </div>

        {{-- LOW STOCK --}}
        <div class="col-xl-4 col-md-6 mb-3">
            <div class="product-stat-card product-stat-red">

                <div class="product-stat-label">
                    Low Stock
                </div>

                <div class="product-stat-icon">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>

                <div class="product-stat-number">
                    {{ number_format($lowStockProducts) }}
                </div>

                <div class="product-stat-sub">
                    Products need restocking
                </div>

            </div>
        </div>

        {{-- BRANDS --}}
        <div class="col-xl-4 col-md-6 mb-3">
            <div class="product-stat-card product-stat-green">

                <div class="product-stat-label">
                    Brands
                </div>

                <div class="product-stat-icon">
                    <i class="fa-solid fa-tags"></i>
                </div>

                <div class="product-stat-number">
                    {{ number_format($totalBrands) }}
                </div>

                <div class="product-stat-sub">
                    Available product brands
                </div>

            </div>
        </div>

    </div>

    {{-- SEARCH & FILTERS --}}
    <div class="product-filter-card">

        <div class="product-filter-title">
            <i class="fa-solid fa-sliders mr-2"></i>
            Search & Filters
        </div>

        <form action="{{ route('products.index') }}" method="GET">

            <div class="row">

                <div class="col-lg-4 col-md-6 mb-3">
                    <div class="product-search">
                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search product, SKU, barcode, brand..."
                               value="{{ request('search') }}">
                    </div>
                </div>

                <div class="col-lg-2 col-md-6 mb-3">
                    <select name="brand" class="form-control">
                        <option value="">All Brands</option>

                        @foreach(\App\Models\Product::whereNotNull('brand')->where('brand','!=','')->distinct()->orderBy('brand')->pluck('brand') as $brand)
                            <option value="{{ $brand }}"
                                {{ request('brand') == $brand ? 'selected' : '' }}>
                                {{ $brand }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 col-md-6 mb-3">
                    <select name="category" class="form-control">
                        <option value="">All Categories</option>

                        @foreach(\App\Models\Product::whereNotNull('category')->where('category','!=','')->distinct()->orderBy('category')->pluck('category') as $category)
                            <option value="{{ $category }}"
                                {{ request('category') == $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 col-md-6 mb-3">
                    <select name="stock_status" class="form-control">
                        <option value="">All Stock</option>

                        <option value="available"
                            {{ request('stock_status') == 'available' ? 'selected' : '' }}>
                            Available Stock
                        </option>

                        <option value="low"
                            {{ request('stock_status') == 'low' ? 'selected' : '' }}>
                            Low Stock
                        </option>
                    </select>
                </div>

                <div class="col-lg-2 col-md-6 mb-3">
                    <div class="d-flex">

                        <button type="submit"
                                class="product-btn-primary product-filter-btn flex-grow-1 mr-2">
                            <i class="fa-solid fa-filter mr-1"></i>
                            Filter
                        </button>

                        <a href="{{ route('products.index') }}"
                           class="product-btn-light product-filter-btn"
                           title="Reset Filters">
                            <i class="fa-solid fa-rotate-right"></i>
                        </a>

                    </div>
                </div>

            </div>

        </form>
    </div>

    {{-- PRODUCT INVENTORY --}}
    <div class="product-table-card">

        <div class="product-table-header">

            <div class="d-flex flex-wrap justify-content-between align-items-center">

                <div>
                    <div class="product-table-title">
                        <i class="fa-solid fa-list mr-2"></i>
                        Product Inventory
                    </div>

                    <div class="product-table-subtitle">
                        All registered paint products
                    </div>
                </div>

                <span class="product-count-badge mt-2 mt-md-0">
                    {{ $products->total() }} Products
                </span>

            </div>

        </div>

        <div class="table-responsive">

            <table class="table product-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Barcode</th>
                        <th>Brand</th>
                        <th>Category</th>
                        <th>Unit</th>
                        <th>Purchase Price</th>
                        <th>Selling Price</th>
                        <th>Stock</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($products as $product)

                    @php
                        $stock = (float) $product->stock_quantity;
                        $minStock = (float) $product->min_stock;

                        if ($stock <= 0) {
                            $stockClass = 'stock-out';
                            $stockLabel = 'Out of Stock';
                        } elseif ($stock <= $minStock) {
                            $stockClass = 'stock-low';
                            $stockLabel = 'Low Stock';
                        } else {
                            $stockClass = 'stock-good';
                            $stockLabel = 'In Stock';
                        }
                    @endphp

                    <tr>

                        <td class="product-row-number">
                            {{ $products->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <div class="product-name">
                                {{ $product->product_name }}
                            </div>

                            <div class="product-sku">
                                <i class="fa-solid fa-barcode mr-1"></i>
                                {{ $product->sku }}
                            </div>
                        </td>

                        {{-- BARCODE --}}
                        <td>
                            @if($product->barcode)

                                <div class="product-barcode">
                                    <i class="fa-solid fa-barcode mr-1"></i>
                                    {{ $product->barcode }}
                                </div>

                                <span class="product-barcode-status">
                                    <i class="fa-solid fa-circle-check mr-1"></i>
                                    Generated
                                </span>

                            @else

                                <span class="text-muted small">
                                    Not Generated
                                </span>

                            @endif
                        </td>

                        {{-- BRAND --}}
                        <td>
                            <span class="product-brand">
                                {{ $product->brand ?: 'N/A' }}
                            </span>
                        </td>

                        {{-- CATEGORY --}}
                        <td>
                            <span class="product-category">
                                {{ $product->category ?: 'N/A' }}
                            </span>
                        </td>

                        <td>{{ $product->unit }}</td>

                        {{-- PURCHASE PRICE --}}
                        <td>
                            <span class="product-price">
                                ₹{{ number_format($product->purchase_price, 2) }}
                            </span>
                        </td>

                        {{-- SELLING PRICE --}}
                        <td>
                            <span class="product-price">
                                ₹{{ number_format($product->selling_price, 2) }}
                            </span>
                        </td>

                        {{-- STOCK --}}
                        <td>
                            <div class="product-stock">
                                {{ number_format($stock, 2) }} {{ $product->unit }}
                            </div>

                            <span class="stock-badge {{ $stockClass }}">
                                <i class="fa-solid fa-circle mr-1"
                                   style="font-size:6px;"></i>
                                {{ $stockLabel }}
                            </span>
                        </td>

                        {{-- ACTIONS --}}
                        <td class="text-center text-nowrap">

                            <a href="{{ route('products.edit', $product) }}"
                               class="product-action-btn product-btn-edit"
                               title="Edit Product">
                                <i class="fa-solid fa-pen"></i>
                            </a>

                            <form action="{{ route('products.destroy', $product) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Are you sure you want to delete this product?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="product-action-btn product-btn-delete"
                                        title="Delete Product">
                                    <i class="fa-solid fa-trash"></i>
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="10">

                            <div class="product-empty">

                                <div class="product-empty-icon">
                                    <i class="fa-solid fa-box-open"></i>
                                </div>

                                <h5>No Products Found</h5>

                                <p>
                                    Start by adding your first paint product.
                                </p>

                                <a href="{{ route('products.create') }}"
                                   class="product-btn-primary d-inline-block text-decoration-none">
                                    <i class="fa-solid fa-plus mr-1"></i>
                                    Add Product
                                </a>

                            </div>

                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($products->hasPages())
            <div class="product-pagination">
                {{ $products->links('pagination::bootstrap-4') }}
            </div>
        @endif

    </div>

</div>

@endsection