@extends('layouts.app')

@section('title', 'Brands Management')

@push('styles')
<style>
/* =========================================================
   ZAPPAINTPRO - BRANDS MANAGEMENT
   3D TACTILE STUDIO THEME (CYAN + VIOLET + MAGENTA)
========================================================= */

:root {
    --brand-ink: #13112b;
    --brand-muted: #5c647d;
    --brand-cyan: #06b6d4;
    --brand-violet: #7c3aed;
    --brand-magenta: #ec4899;
    --brand-emerald: #10b981;
    --brand-cobalt: #2563eb;
    --brand-border: #dde4ff;
    --brand-pale: #f5f7ff;
}

.brand-page {
    padding-bottom: 28px;
}

/* 3D STUDIO HERO BANNER */
.brand-banner {
    position: relative;
    overflow: hidden;
    padding: 26px 30px;
    margin-bottom: 22px;
    border-radius: 24px;
    color: #ffffff;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
}

.brand-banner::before {
    content: "";
    position: absolute;
    width: 240px;
    height: 240px;
    right: 90px;
    top: -120px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
    pointer-events: none;
}

.brand-banner::after {
    content: "";
    position: absolute;
    width: 210px;
    height: 210px;
    right: -35px;
    bottom: -105px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(236, 72, 153, 0.26), transparent 70%);
    pointer-events: none;
}

.brand-banner-content {
    position: relative;
    z-index: 2;
}

.brand-banner-icon {
    width: 56px;
    height: 56px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 18px;
    color: #ffffff;
    font-size: 22px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.35);
    box-shadow:
        0 12px 22px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.brand-banner h2 {
    margin: 0;
    color: #ffffff;
    font-family: 'Manrope', sans-serif;
    font-size: 25px;
    font-weight: 800;
    letter-spacing: -0.5px;
}

.brand-banner p {
    margin: 6px 0 0;
    color: #cbd5e1;
    font-size: 12.5px;
}

.brand-banner-decoration {
    position: absolute;
    right: 42px;
    top: 50%;
    transform: translateY(-50%);
    z-index: 1;
    color: rgba(255, 255, 255, 0.08);
    font-size: 82px;
}

/* 3D BUTTONS */
.brand-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 11px 19px;
    border: 1px solid rgba(255, 255, 255, 0.28);
    border-radius: 14px;
    color: #ffffff !important;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 0.2px;
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
        inset 0 -2px 4px rgba(30, 27, 75, 0.25);
    transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1);
    cursor: pointer;
}

.brand-btn-primary:hover {
    transform: translateY(-3px);
    color: #ffffff !important;
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.brand-btn-primary:active {
    transform: translateY(0);
}

.brand-btn-light {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 16px;
    border: 1px solid var(--brand-border);
    border-radius: 13px;
    color: var(--brand-ink);
    background: linear-gradient(145deg, #ffffff, #f8faff);
    font-size: 12px;
    font-weight: 700;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    transition: all 0.2s ease;
}

.brand-btn-light:hover {
    color: var(--brand-violet);
    background: #eef2ff;
    border-color: #c7d2fe;
    transform: translateY(-2px);
}

/* 3D TACTILE CLAY STAT CARDS */
.brand-stat-card {
    position: relative;
    min-height: 138px;
    height: 100%;
    padding: 21px 22px;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 22px;
    box-shadow:
        0 16px 32px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
        inset 0 -3px 6px rgba(148, 163, 184, 0.14);
    transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
}

.brand-stat-card:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow:
        0 24px 40px -12px rgba(30, 27, 75, 0.20),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
        inset 0 -3px 6px rgba(148, 163, 184, 0.16);
}

.brand-stat-card::before {
    content: "";
    position: absolute;
    width: 130px;
    height: 130px;
    right: -36px;
    top: -46px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.36);
    pointer-events: none;
}

.brand-stat-content {
    position: relative;
    z-index: 2;
}

.brand-stat-label {
    color: var(--brand-muted);
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: 0.7px;
    text-transform: uppercase;
}

.brand-stat-number {
    margin-top: 10px;
    font-family: 'Manrope', sans-serif;
    font-size: 30px;
    font-weight: 800;
    line-height: 1.1;
    color: var(--brand-ink);
}

.brand-stat-description {
    margin-top: 6px;
    color: var(--brand-muted);
    font-size: 11px;
}

.brand-stat-icon {
    width: 52px;
    height: 52px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(255, 255, 255, 0.45);
    border-radius: 17px;
    color: #ffffff;
    font-size: 20px;
    flex-shrink: 0;
}

/* TOTAL - CYAN TO COBALT */
.brand-stat-total {
    background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
}
.brand-stat-total .brand-stat-icon {
    background: linear-gradient(145deg, #06b6d4, #2563eb);
    box-shadow:
        0 10px 20px -6px rgba(6, 182, 212, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

/* ACTIVE - EMERALD TO TEAL */
.brand-stat-active {
    background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
}
.brand-stat-active .brand-stat-icon {
    background: linear-gradient(145deg, #10b981, #059669);
    box-shadow:
        0 10px 20px -6px rgba(16, 185, 129, 0.52),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

/* INACTIVE - MAGENTA TO VIOLET */
.brand-stat-inactive {
    background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
}
.brand-stat-inactive .brand-stat-icon {
    background: linear-gradient(145deg, #ec4899, #7c3aed);
    box-shadow:
        0 10px 20px -6px rgba(236, 72, 153, 0.52),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

/* 3D DIRECTORY CONTAINER */
.brand-directory {
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    background: rgba(255, 255, 255, 0.94);
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
}

.brand-directory-header {
    padding: 22px 24px;
    border-bottom: 1px solid #e0e7ff;
    background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
}

.brand-directory-title {
    color: var(--brand-ink);
    font-family: 'Manrope', sans-serif;
    font-size: 17px;
    font-weight: 800;
}

.brand-directory-subtitle {
    margin-top: 4px;
    color: var(--brand-muted);
    font-size: 11.5px;
}

.brand-count-badge {
    padding: 6px 13px;
    border-radius: 999px;
    background: linear-gradient(135deg, #ede9fe, #cffafe);
    color: var(--brand-ink);
    border: 1px solid #c7d2fe;
    font-size: 11px;
    font-weight: 800;
}

/* FORM CONTROLS */
.brand-page .form-control {
    height: 43px;
    border: 1px solid var(--brand-border);
    border-radius: 12px;
    color: var(--brand-ink);
    background-color: #ffffff;
    font-size: 12px;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: all 0.2s ease;
}

.brand-page textarea.form-control {
    height: auto;
}

.brand-page .form-control:focus {
    border-color: var(--brand-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
}

.brand-page .input-group-text {
    border: 1px solid var(--brand-border);
    border-radius: 12px 0 0 12px;
    color: var(--brand-violet);
    background: #f5f7ff;
}

.brand-page .input-group .form-control {
    border-radius: 0 12px 12px 0;
}

.brand-page .form-label {
    margin-bottom: 7px;
    color: var(--brand-ink);
    font-size: 12px;
    font-weight: 700;
}

/* TABLE */
.brand-table {
    min-width: 850px;
    margin-bottom: 0;
}

.brand-table thead th {
    padding: 15px 14px;
    border-top: 0;
    border-bottom: 1px solid #dde4ff;
    color: var(--brand-muted);
    background: #f5f7ff;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.7px;
    text-transform: uppercase;
    white-space: nowrap;
}

.brand-table tbody td {
    padding: 14px;
    border-top: 1px solid #eef2ff;
    color: var(--brand-muted);
    font-size: 12px;
    vertical-align: middle;
}

.brand-table tbody tr {
    transition: background 0.2s ease, transform 0.2s ease;
}

.brand-table tbody tr:hover {
    background: #f8faff;
}

.brand-name {
    color: var(--brand-ink);
    font-size: 13px;
    font-weight: 800;
}

.brand-code {
    display: inline-block;
    padding: 5px 10px;
    border: 1px solid #c7d2fe;
    border-radius: 9px;
    color: var(--brand-violet);
    background: #eef2ff;
    font-size: 10.5px;
    font-weight: 800;
}

/* 3D BRAND LOGO FRAME */
.brand-logo,
.brand-logo-placeholder {
    width: 48px;
    height: 48px;
    border-radius: 15px;
}

.brand-logo {
    padding: 4px;
    object-fit: contain;
    border: 1px solid #dde4ff;
    background: #ffffff;
    box-shadow: 0 6px 14px -4px rgba(30, 27, 75, 0.16);
}

.brand-logo-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    font-size: 18px;
    box-shadow:
        0 6px 14px -4px rgba(124, 58, 237, 0.42),
        inset 0 1px 1px rgba(255, 255, 255, 0.5);
}

/* STATUS PILLS */
.brand-status {
    display: inline-flex;
    align-items: center;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 10.5px;
    font-weight: 800;
}

.brand-status i {
    margin-right: 5px;
}

.brand-status-active {
    color: #047857;
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
}

.brand-status-inactive {
    color: #be185d;
    background: linear-gradient(135deg, #fce7f3, #fbcfe8);
}

/* 3D ACTION BUTTONS */
.brand-action {
    width: 35px;
    height: 35px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin: 2px;
    border: 1px solid transparent;
    border-radius: 11px;
    font-size: 12px;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.14);
    transition: all 0.2s ease;
    cursor: pointer;
}

.brand-action:hover {
    transform: translateY(-3px);
    box-shadow: 0 9px 16px -4px rgba(30, 27, 75, 0.22);
}

.brand-action-edit {
    color: #2563eb;
    border-color: #bfdbfe;
    background: #eff6ff;
}

.brand-action-edit:hover {
    color: #ffffff;
    background: linear-gradient(135deg, #06b6d4, #2563eb);
    border-color: transparent;
}

.brand-action-status {
    color: #7c3aed;
    border-color: #ddd6fe;
    background: #f5f3ff;
}

.brand-action-status:hover {
    color: #ffffff;
    background: linear-gradient(135deg, #7c3aed, #6d28d9);
    border-color: transparent;
}

.brand-action-delete {
    color: #db2777;
    border-color: #fbcfe8;
    background: #fdf2f8;
}

.brand-action-delete:hover {
    color: #ffffff;
    background: linear-gradient(135deg, #ec4899, #be185d);
    border-color: transparent;
}

/* 3D MODALS */
.brand-page .modal-content {
    overflow: hidden;
    border: 1px solid #e0e7ff;
    border-radius: 22px;
    box-shadow: 0 24px 60px -12px rgba(19, 17, 43, 0.28);
}

.brand-page .modal-header {
    padding: 19px 22px;
    border-bottom: 1px solid #e0e7ff;
    background: linear-gradient(125deg, #f5f7ff, #ffffff);
}

.brand-page .modal-title {
    color: var(--brand-ink);
    font-family: 'Manrope', sans-serif;
    font-size: 16px;
    font-weight: 800;
}

.brand-page .modal-body {
    padding: 23px;
}

.brand-page .modal-footer {
    padding: 15px 22px;
    border-top: 1px solid #eef2ff;
    background: #f8faff;
}

/* EMPTY STATE */
.brand-empty {
    padding: 48px 20px;
    text-align: center;
}

.brand-empty-icon {
    width: 76px;
    height: 76px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 17px;
    border-radius: 24px;
    color: #ffffff;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    font-size: 28px;
    box-shadow:
        0 14px 26px -8px rgba(124, 58, 237, 0.45),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

/* PAGINATION */
.brand-page .pagination {
    margin-bottom: 0;
}

.brand-page .page-link {
    margin: 0 3px;
    border: 1px solid var(--brand-border);
    border-radius: 10px !important;
    color: var(--brand-ink);
    background: #ffffff;
    font-size: 11px;
    font-weight: 700;
}

.brand-page .page-item.active .page-link {
    border-color: transparent;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    color: #ffffff;
    box-shadow: 0 6px 14px -4px rgba(124, 58, 237, 0.45);
}

.brand-page .page-link:hover {
    color: var(--brand-violet);
    background: #eef2ff;
    border-color: #c7d2fe;
}

/* RESPONSIVE */
@media (max-width: 767.98px) {
    .brand-banner {
        padding: 22px 19px;
    }

    .brand-banner h2 {
        font-size: 21px;
    }

    .brand-banner-decoration {
        right: 15px;
        font-size: 48px;
    }

    .brand-stat-card {
        min-height: 120px;
        padding: 18px;
    }

    .brand-stat-number {
        font-size: 25px;
    }

    .brand-directory-header {
        padding: 18px;
    }
}
</style>
@endpush

@section('content')

@php
    $totalBrands = \App\Models\Brand::count();
    $activeBrands = \App\Models\Brand::where('is_active', true)->count();
    $inactiveBrands = \App\Models\Brand::where('is_active', false)->count();
@endphp

<div class="brand-page">

    {{-- 3D STUDIO PAGE BANNER --}}
    <div class="brand-banner">
        <div class="brand-banner-content">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="d-flex align-items-center">
                        <div class="brand-banner-icon mr-3">
                            <i class="fas fa-tags"></i>
                        </div>

                        <div>
                            <h2>Brands Management</h2>
                            <p>
                                <i class="fas fa-paint-roller mr-1"></i>
                                Manage paint brands, logos and brand information
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 text-md-right mt-3 mt-md-0">
                    <button type="button"
                            class="brand-btn-primary"
                            data-toggle="modal"
                            data-target="#addBrandModal">
                        <i class="fas fa-plus mr-2"></i>
                        Add New Brand
                    </button>
                </div>
            </div>
        </div>

        <div class="brand-banner-decoration">
            <i class="fas fa-layer-group"></i>
        </div>
    </div>

    {{-- WARNING MESSAGE --}}
    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show shadow-sm" style="border-radius: 14px;">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            {{ session('warning') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- ERROR MESSAGES --}}
    @if($errors->any())
        <div class="alert alert-danger shadow-sm" style="border-radius: 14px;">
            <strong>
                <i class="fas fa-exclamation-circle mr-1"></i>
                Please fix the following errors:
            </strong>
            <ul class="mb-0 mt-2 pl-4">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 3D CLAY STAT CARDS --}}
    <div class="row mb-4">

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="brand-stat-card brand-stat-total">
                <div class="brand-stat-content">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="brand-stat-label">Total Brands</div>
                            <div class="brand-stat-number">{{ $totalBrands }}</div>
                            <div class="brand-stat-description">All registered paint brands</div>
                        </div>
                        <div class="brand-stat-icon">
                            <i class="fas fa-layer-group"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="brand-stat-card brand-stat-active">
                <div class="brand-stat-content">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="brand-stat-label">Active Brands</div>
                            <div class="brand-stat-number">{{ $activeBrands }}</div>
                            <div class="brand-stat-description">Currently available brands</div>
                        </div>
                        <div class="brand-stat-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="brand-stat-card brand-stat-inactive">
                <div class="brand-stat-content">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="brand-stat-label">Inactive Brands</div>
                            <div class="brand-stat-number">{{ $inactiveBrands }}</div>
                            <div class="brand-stat-description">Currently disabled brands</div>
                        </div>
                        <div class="brand-stat-icon">
                            <i class="fas fa-pause-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- BRAND DIRECTORY --}}
    <div class="brand-directory">

        <div class="brand-directory-header">

            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                <div>
                    <div class="brand-directory-title">
                        <i class="fas fa-list-ul mr-2" style="color: var(--brand-violet);"></i>
                        Brand Directory
                    </div>
                    <div class="brand-directory-subtitle">
                        View and manage all registered paint brands
                    </div>
                </div>

                <span class="brand-count-badge mt-2 mt-md-0">
                    <i class="fas fa-database mr-1"></i>
                    {{ $brands->total() }} Records
                </span>
            </div>

            {{-- SEARCH AND FILTER --}}
            <form action="{{ route('brands.index') }}" method="GET" id="brandSearchForm">
                <div class="row align-items-center">

                    <div class="col-lg-5 col-md-5 mb-2 mb-lg-0">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-search"></i>
                                </span>
                            </div>
                            <input type="text"
                                   name="search"
                                   class="form-control"
                                   placeholder="Search brand name or code..."
                                   value="{{ request('search') }}">
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-3 mb-2 mb-lg-0">
                        <select name="status" class="form-control">
                            <option value="">All Status</option>
                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="col-lg-4 col-md-4">
                        <button type="submit" class="brand-btn-primary mr-1 mb-1">
                            <i class="fas fa-search mr-1"></i>
                            Search
                        </button>

                        <a href="{{ route('brands.index') }}" class="brand-btn-light mb-1">
                            <i class="fas fa-sync-alt mr-1"></i>
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>

        {{-- BRANDS TABLE --}}
        <div class="table-responsive">
            <table class="table brand-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Brand Logo</th>
                        <th>Brand Name</th>
                        <th>Brand Code</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($brands as $brand)
                    @php
                        $brandLogoUrl = null;
                        if ($brand->logo) {
                            $brandLogoUrl = \Illuminate\Support\Str::startsWith($brand->logo, ['http://', 'https://'])
                                ? $brand->logo
                                : asset('storage/' . $brand->logo);
                        }
                    @endphp

                    <tr>
                        <td class="font-weight-bold text-muted">
                            {{ $brands->firstItem() + $loop->index }}
                        </td>

                        <td>
                            @if($brandLogoUrl)
                                <img src="{{ $brandLogoUrl }}"
                                     class="brand-logo"
                                     alt="{{ $brand->brand_name }}">
                            @else
                                <div class="brand-logo-placeholder">
                                    <i class="fas fa-paint-roller"></i>
                                </div>
                            @endif
                        </td>

                        <td>
                            <div class="brand-name">{{ $brand->brand_name }}</div>
                        </td>

                        <td>
                            <span class="brand-code">{{ $brand->brand_code ?: 'N/A' }}</span>
                        </td>

                        <td>
                            {{ \Illuminate\Support\Str::limit($brand->description, 45) ?: 'No description' }}
                        </td>

                        <td>
                            @if($brand->is_active)
                                <span class="brand-status brand-status-active">
                                    <i class="fas fa-check-circle"></i>
                                    Active
                                </span>
                            @else
                                <span class="brand-status brand-status-inactive">
                                    <i class="fas fa-pause-circle"></i>
                                    Inactive
                                </span>
                            @endif
                        </td>

                        <td class="text-center text-nowrap">
                            <a href="{{ route('brands.edit', $brand) }}"
                               class="brand-action brand-action-edit"
                               title="Edit Brand">
                                <i class="fas fa-pen"></i>
                            </a>

                            <form action="{{ route('brands.status', $brand) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Change brand status?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="brand-action brand-action-status"
                                        title="Change Status">
                                    <i class="fas fa-power-off"></i>
                                </button>
                            </form>

                            <form action="{{ route('brands.destroy', $brand) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Are you sure you want to delete this brand?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="brand-action brand-action-delete"
                                        title="Delete Brand">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="brand-empty">
                                <div class="brand-empty-icon">
                                    <i class="fas fa-tags"></i>
                                </div>
                                <h5 class="font-weight-bold" style="color: var(--brand-ink);">
                                    No Brands Found
                                </h5>
                                <p class="text-muted small mb-3">
                                    No brands match your search. Add your first paint brand to get started.
                                </p>
                                <button type="button"
                                        class="brand-btn-primary"
                                        data-toggle="modal"
                                        data-target="#addBrandModal">
                                    <i class="fas fa-plus mr-1"></i>
                                    Add Brand
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center p-3 p-md-4">
            <small class="text-muted mb-2 mb-md-0">
                <i class="fas fa-list-ol mr-1"></i>
                Showing {{ $brands->firstItem() ?? 0 }}
                to {{ $brands->lastItem() ?? 0 }}
                of {{ $brands->total() }} brands
            </small>

            {{ $brands->appends(request()->query())->links('pagination::bootstrap-4') }}
        </div>

    </div>

    {{-- EDIT BRAND MODALS --}}
    @foreach($brands as $brand)
        @php
            $currentBrandLogoUrl = null;
            if ($brand->logo) {
                $currentBrandLogoUrl = \Illuminate\Support\Str::startsWith($brand->logo, ['http://', 'https://'])
                    ? $brand->logo
                    : asset('storage/' . $brand->logo);
            }
        @endphp

        <div class="modal fade"
             id="editBrand{{ $brand->id }}"
             tabindex="-1"
             role="dialog"
             aria-labelledby="editBrandLabel{{ $brand->id }}"
             aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <form action="{{ route('brands.update', $brand) }}"
                          method="POST"
                          enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="modal-header">
                            <h5 class="modal-title" id="editBrandLabel{{ $brand->id }}">
                                <i class="fas fa-edit mr-2"></i>
                                Edit Brand
                            </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="modal-body">
                            <div class="form-group">
                                <label class="form-label">Brand Name <span class="text-danger">*</span></label>
                                <input type="text"
                                       name="brand_name"
                                       class="form-control"
                                       value="{{ $brand->brand_name }}"
                                       placeholder="Enter brand name"
                                       required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Brand Code</label>
                                <input type="text"
                                       name="brand_code"
                                       class="form-control"
                                       value="{{ $brand->brand_code }}"
                                       placeholder="e.g. AP001">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Description</label>
                                <textarea name="description"
                                          class="form-control"
                                          rows="3"
                                          placeholder="Enter brand description">{{ $brand->description }}</textarea>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Brand Logo</label>
                                <input type="file"
                                       name="logo"
                                       class="form-control"
                                       accept="image/jpeg,image/png,image/webp">
                                <small class="form-text text-muted">
                                    JPG, PNG or WEBP. Maximum size 2MB.
                                </small>

                                @if($currentBrandLogoUrl)
                                    <div class="mt-3">
                                        <small class="text-muted d-block mb-2">Current Logo</small>
                                        <img src="{{ $currentBrandLogoUrl }}"
                                             class="brand-logo"
                                             alt="Current logo">
                                    </div>
                                @endif
                            </div>

                            <div class="form-check mt-3">
                                <input class="form-check-input"
                                       type="checkbox"
                                       name="is_active"
                                       value="1"
                                       id="editActive{{ $brand->id }}"
                                       {{ $brand->is_active ? 'checked' : '' }}>
                                <label class="form-check-label font-weight-bold" for="editActive{{ $brand->id }}">
                                    Active Brand
                                </label>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="brand-btn-light" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="brand-btn-primary">
                                <i class="fas fa-save mr-1"></i>
                                Update Brand
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    {{-- ADD BRAND MODAL --}}
    <div class="modal fade"
         id="addBrandModal"
         tabindex="-1"
         role="dialog"
         aria-labelledby="addBrandModalLabel"
         aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form action="{{ route('brands.store') }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title" id="addBrandModalLabel">
                            <i class="fas fa-plus-circle mr-2"></i>
                            Add New Brand
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Brand Name <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="brand_name"
                                   class="form-control"
                                   placeholder="e.g. Asian Paints"
                                   value="{{ old('brand_name') }}"
                                   required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Brand Code</label>
                            <input type="text"
                                   name="brand_code"
                                   class="form-control"
                                   placeholder="e.g. AP001"
                                   value="{{ old('brand_code') }}">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Description</label>
                            <textarea name="description"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Enter brand description">{{ old('description') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Brand Logo</label>
                            <input type="file"
                                   name="logo"
                                   class="form-control"
                                   accept="image/jpeg,image/png,image/webp">
                            <small class="form-text text-muted">
                                <i class="fas fa-info-circle mr-1"></i>
                                JPG, PNG or WEBP - Maximum 2MB
                            </small>
                        </div>

                        <div class="form-check mt-3">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="is_active"
                                   value="1"
                                   id="addBrandActive"
                                   checked>
                            <label class="form-check-label font-weight-bold" for="addBrandActive">
                                Active Brand
                            </label>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="brand-btn-light" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="brand-btn-primary">
                            <i class="fas fa-save mr-1"></i>
                            Save Brand
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

@endsection