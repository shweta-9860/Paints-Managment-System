@extends('layouts.app')

@section('title', 'Categories Management')
@section('page_title', 'Categories Management')
@section('page_subtitle', 'Manage paint categories and sub-categories')

@push('styles')
<style>
    :root {
        --cat-ink: #13112b;
        --cat-muted: #5c647d;
        --cat-cyan: #06b6d4;
        --cat-violet: #7c3aed;
        --cat-magenta: #ec4899;
        --cat-emerald: #10b981;
        --cat-cobalt: #2563eb;
    }

    .category-page {
        color: var(--cat-ink);
        padding-bottom: 30px;
        font-family: 'DM Sans', 'Inter', sans-serif;
    }

    /* =====================================
       3D STUDIO HERO BANNER
    ===================================== */

    .category-hero {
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

    .category-hero::before {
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

    .category-hero::after {
        content: "";
        position: absolute;
        width: 210px;
        height: 210px;
        right: -35px;
        bottom: -105px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(236, 72, 153, 0.25), transparent 70%);
        pointer-events: none;
    }

    .hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
    }

    .hero-icon {
        width: 56px;
        height: 56px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 16px;
        border-radius: 18px;
        color: #ffffff;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.35);
        font-size: 22px;
        box-shadow:
            0 12px 22px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .hero-title {
        color: #ffffff;
        font-family: 'Manrope', sans-serif;
        font-size: 24px;
        font-weight: 800;
        margin: 0 0 5px;
        letter-spacing: -0.4px;
    }

    .hero-subtitle {
        color: #cbd5e1;
        font-size: 12px;
        margin: 0;
    }

    .btn-add-category {
        position: relative;
        z-index: 2;
        padding: 11px 19px;
        color: #ffffff !important;
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 14px;
        font-size: 12px;
        font-weight: 800;
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
            inset 0 -2px 4px rgba(30, 27, 75, 0.25);
        transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .btn-add-category:hover {
        color: #ffffff !important;
        transform: translateY(-3px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    /* =====================================
       3D TACTILE CLAY STAT CARDS
    ===================================== */

    .category-stat-card {
        position: relative;
        overflow: hidden;
        min-height: 138px;
        padding: 22px 20px 18px;
        margin-bottom: 16px;
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 22px;
        box-shadow:
            0 16px 32px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
            inset 0 -3px 6px rgba(148, 163, 184, 0.14);
        transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
    }

    .category-stat-card:hover {
        transform: translateY(-6px) scale(1.01);
        box-shadow:
            0 24px 40px -12px rgba(30, 27, 75, 0.20),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
            inset 0 -3px 6px rgba(148, 163, 184, 0.16);
    }

    .stat-orange {
        background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
    }

    .stat-red {
        background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
    }

    .stat-teal {
        background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
    }

    .category-stat-card::before {
        content: "";
        position: absolute;
        width: 130px;
        height: 130px;
        top: -46px;
        right: -36px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.38);
        pointer-events: none;
    }

    .stat-inner {
        position: relative;
        z-index: 2;
        height: 100%;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
    }

    .stat-label {
        color: var(--cat-muted);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.7px;
        margin-bottom: 16px;
    }

    .stat-value {
        color: var(--cat-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 28px;
        font-weight: 800;
        line-height: 1.05;
        margin-bottom: 8px;
    }

    .stat-description {
        color: var(--cat-muted);
        font-size: 10.5px;
        font-weight: 500;
    }

    .stat-icon {
        position: relative;
        z-index: 3;
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255, 255, 255, 0.45);
        border-radius: 16px;
        color: #ffffff;
        font-size: 18px;
    }

    .stat-orange .stat-icon {
        background: linear-gradient(145deg, #06b6d4, #2563eb);
        box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.55), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .stat-red .stat-icon {
        background: linear-gradient(145deg, #10b981, #059669);
        box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .stat-teal .stat-icon {
        background: linear-gradient(145deg, #7c3aed, #ec4899);
        box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    /* =====================================
       3D CATEGORY MAIN PANEL
    ===================================== */

    .category-panel {
        overflow: hidden;
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    }

    .panel-header {
        padding: 21px 24px;
        border-bottom: 1px solid #e0e7ff;
        background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
    }

    .panel-title {
        color: var(--cat-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 17px;
        font-weight: 800;
        margin: 0;
    }

    .panel-subtitle {
        color: var(--cat-muted);
        font-size: 11.5px;
        margin-top: 4px;
    }

    /* =====================================
       SEARCH AND FILTER
    ===================================== */

    .category-filters {
        padding: 17px 24px;
        background: #f8faff;
        border-bottom: 1px solid #e0e7ff;
    }

    .category-filters .form-control {
        height: 42px;
        border: 1px solid #dde4ff;
        border-radius: 12px;
        font-size: 12px;
        color: var(--cat-ink);
        background: #ffffff;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    }

    .category-filters .form-control:focus {
        border-color: var(--cat-violet);
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    }

    .btn-filter {
        height: 42px;
        padding: 0 18px;
        color: #ffffff;
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 12px;
        font-size: 12px;
        font-weight: 800;
        box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.48), inset 0 1px 0 rgba(255, 255, 255, 0.4);
        transition: all 0.2s ease;
    }

    .btn-filter:hover {
        color: #ffffff;
        transform: translateY(-2px);
    }

    .btn-reset {
        height: 42px;
        padding: 0 15px;
        color: var(--cat-ink);
        background: linear-gradient(145deg, #ffffff, #eef2ff);
        border: 1px solid #dde4ff;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 700;
        box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.10);
    }

    .btn-reset:hover {
        color: var(--cat-violet);
        background: #e0e7ff;
    }

    /* =====================================
       CATEGORY TABLE
    ===================================== */

    .category-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .category-table {
        width: 100%;
        min-width: 850px;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .category-table thead th {
        padding: 15px 16px;
        color: var(--cat-muted);
        background: #f5f7ff;
        border-top: 0;
        border-bottom: 1px solid #dde4ff;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.65px;
        white-space: nowrap;
    }

    .category-table tbody td {
        padding: 14px 16px;
        color: var(--cat-muted);
        border-top: 0;
        border-bottom: 1px solid #eef2ff;
        vertical-align: middle;
        font-size: 12px;
    }

    .category-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .category-table tbody tr.main-category-row {
        background: #ffffff;
        transition: background 0.2s ease;
    }

    .category-table tbody tr.main-category-row:hover {
        background: #f8faff;
    }

    .category-name {
        color: var(--cat-ink);
        font-weight: 800;
        font-size: 12.5px;
    }

    .category-code {
        display: inline-block;
        padding: 5px 10px;
        color: var(--cat-violet);
        background: #eef2ff;
        border: 1px solid #c7d2fe;
        border-radius: 9px;
        font-size: 10.5px;
        font-weight: 800;
    }

    /* Expand Button */

    .category-expand {
        width: 29px;
        height: 29px;
        margin-right: 9px;
        color: var(--cat-violet);
        background: #eef2ff;
        border: 1px solid #c7d2fe;
        border-radius: 9px;
        font-size: 10px;
        box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.14);
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .category-expand:hover {
        color: #ffffff;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border-color: transparent;
    }

    .category-expand.expanded {
        color: #ffffff;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border-color: transparent;
        transform: rotate(90deg);
    }

    .child-count {
        display: inline-block;
        min-width: 24px;
        padding: 3px 8px;
        margin-left: 7px;
        color: #0e7490;
        background: linear-gradient(135deg, #cffafe, #ede9fe);
        border-radius: 999px;
        font-size: 10px;
        font-weight: 800;
        text-align: center;
    }

    /* =====================================
       SUB CATEGORY EXPAND AREA
    ===================================== */

    .subcategory-expand-row {
        display: none;
        background: #f8faff;
    }

    .subcategory-expand-row.show {
        display: table-row;
    }

    .subcategory-expand-row > td {
        padding: 0 !important;
        background: #f8faff;
    }

    .subcategory-inner {
        padding: 13px 20px 13px 64px;
        border-left: 3px solid var(--cat-cyan);
    }

    .subcategory-table {
        width: 100%;
        margin: 0;
    }

    .subcategory-table td {
        padding: 10px 12px !important;
        border-bottom: 1px solid #e0e7ff !important;
        font-size: 11.5px !important;
    }

    .subcategory-table tr:last-child td {
        border-bottom: 0 !important;
    }

    .subcategory-name {
        color: var(--cat-ink);
        font-weight: 700;
    }

    .subcategory-symbol {
        color: var(--cat-cyan);
        margin-right: 9px;
    }

    /* =====================================
       STATUS BADGES
    ===================================== */

    .status-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.25px;
    }

    .status-active {
        color: #047857;
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
    }

    .status-inactive {
        color: #be185d;
        background: linear-gradient(135deg, #fce7f3, #fbcfe8);
    }

    /* =====================================
       3D ACTION BUTTONS
    ===================================== */

    .action-group {
        display: flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .btn-action {
        width: 33px;
        height: 33px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid transparent;
        border-radius: 10px;
        font-size: 11.5px;
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.14);
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px -4px rgba(30, 27, 75, 0.22);
    }

    .btn-edit {
        color: #2563eb;
        border-color: #bfdbfe;
        background: #eff6ff;
    }

    .btn-edit:hover {
        color: #ffffff;
        background: linear-gradient(135deg, #06b6d4, #2563eb);
        border-color: transparent;
    }

    .btn-status {
        color: #7c3aed;
        border-color: #ddd6fe;
        background: #f5f3ff;
    }

    .btn-status:hover {
        color: #ffffff;
        background: linear-gradient(135deg, #7c3aed, #6d28d9);
        border-color: transparent;
    }

    .btn-delete {
        color: #db2777;
        border-color: #fbcfe8;
        background: #fdf2f8;
    }

    .btn-delete:hover {
        color: #ffffff;
        background: linear-gradient(135deg, #ec4899, #be185d);
        border-color: transparent;
    }

    .btn-add-sub {
        padding: 6px 11px;
        color: var(--cat-violet);
        background: #eef2ff;
        border: 1px solid #c7d2fe;
        border-radius: 9px;
        font-size: 10.5px;
        font-weight: 800;
        transition: all 0.2s ease;
    }

    .btn-add-sub:hover {
        color: #ffffff;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border-color: transparent;
    }

    /* =====================================
       ALERTS & EMPTY STATE
    ===================================== */

    .category-alert {
        border: 0;
        border-radius: 14px;
        font-size: 12px;
        box-shadow: 0 8px 20px -8px rgba(30, 27, 75, 0.14);
    }

    .category-empty {
        padding: 45px 20px;
        text-align: center;
    }

    .empty-icon {
        width: 72px;
        height: 72px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        color: #ffffff;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border-radius: 22px;
        font-size: 26px;
        box-shadow: 0 12px 24px -8px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .category-empty h5 {
        color: var(--cat-ink);
        font-weight: 800;
        font-size: 15px;
    }

    .category-empty p {
        color: var(--cat-muted);
        font-size: 11.5px;
        margin-bottom: 0;
    }

    /* =====================================
       PAGINATION
    ===================================== */

    .category-pagination {
        padding: 16px 24px;
        border-top: 1px solid #e0e7ff;
        background: #f8faff;
    }

    .category-pagination .pagination {
        margin-bottom: 0;
    }

    .category-pagination .page-link {
        margin: 0 3px;
        color: var(--cat-ink);
        border: 1px solid #dde4ff;
        border-radius: 10px !important;
        font-size: 11px;
        font-weight: 700;
    }

    .category-pagination .page-item.active .page-link {
        color: #ffffff;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border-color: transparent;
        box-shadow: 0 6px 14px -4px rgba(124, 58, 237, 0.45);
    }

    /* =====================================
       RESPONSIVE
    ===================================== */

    @media (max-width: 767px) {
        .category-hero {
            padding: 22px 18px;
        }

        .hero-title {
            font-size: 20px;
        }

        .hero-subtitle {
            font-size: 11px;
        }

        .category-hero .btn-add-category {
            margin-top: 16px;
        }

        .category-stat-card {
            min-height: 125px;
            padding: 20px 16px 16px;
        }

        .panel-header {
            padding: 17px;
        }

        .category-filters {
            padding: 15px;
        }

        .subcategory-inner {
            padding-left: 20px;
        }
    }
</style>
@endpush


@section('content')

<div class="category-page">

    {{-- =====================================
         HERO BANNER
    ====================================== --}}

    <div class="category-hero">
        <div class="row align-items-center">

            <div class="col-md-8">
                <div class="hero-content">

                    <div class="hero-icon">
                        <i class="fas fa-layer-group"></i>
                    </div>

                    <div>
                        <h2 class="hero-title">Categories Management</h2>

                        <p class="hero-subtitle">
                            Manage and organize your paint product categories and sub-categories
                        </p>
                    </div>

                </div>
            </div>

            <div class="col-md-4 text-md-right">

                <a href="{{ route('categories.create') }}"
                   class="btn btn-add-category">

                    <i class="fas fa-plus mr-2"></i>
                    Add Main Category

                </a>

            </div>

        </div>
    </div>


    {{-- =====================================
         SUCCESS / ERROR MESSAGES
    ====================================== --}}
    @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show category-alert">

            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}

            <button type="button"
                    class="close"
                    data-dismiss="alert"
                    aria-label="Close">

                <span aria-hidden="true">&times;</span>

            </button>

        </div>

    @endif


    {{-- =====================================
         DASHBOARD STYLE STATISTICS
    ====================================== --}}

    <div class="row">

        {{-- TOTAL CATEGORIES --}}

        <div class="col-xl-4 col-md-4 col-sm-6">

            <div class="category-stat-card stat-orange">

                <div class="stat-inner">

                    <div>

                        <div class="stat-label">
                            Total Categories
                        </div>

                        <div class="stat-value">
                            {{ $totalCategories }}
                        </div>

                        <div class="stat-description">
                            Registered main categories
                        </div>

                    </div>

                    <div class="stat-icon">
                        <i class="fas fa-folder"></i>
                    </div>

                </div>

            </div>

        </div>


        {{-- ACTIVE CATEGORIES --}}

        <div class="col-xl-4 col-md-4 col-sm-6">

            <div class="category-stat-card stat-red">

                <div class="stat-inner">

                    <div>

                        <div class="stat-label">
                            Active Categories
                        </div>

                        <div class="stat-value">
                            {{ $activeCategories }}
                        </div>

                        <div class="stat-description">
                            Currently active categories
                        </div>

                    </div>

                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>

                </div>

            </div>

        </div>


        {{-- SUB CATEGORIES --}}

        <div class="col-xl-4 col-md-4 col-sm-6">

            <div class="category-stat-card stat-teal">

                <div class="stat-inner">

                    <div>

                        <div class="stat-label">
                            Sub Categories
                        </div>

                        <div class="stat-value">
                            {{ $totalSubCategories }}
                        </div>

                        <div class="stat-description">
                            Total sub categories
                        </div>

                    </div>

                    <div class="stat-icon">
                        <i class="fas fa-sitemap"></i>
                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- =====================================
         CATEGORY DIRECTORY
    ====================================== --}}

    <div class="category-panel">

        {{-- PANEL HEADER --}}

        <div class="panel-header d-flex justify-content-between align-items-center flex-wrap">

            <div>

                <h4 class="panel-title">

                    <i class="fas fa-list-ul mr-2"
                       style="color: var(--cat-violet);"></i>

                    Category Directory

                </h4>

                <div class="panel-subtitle">
                    View and manage all main categories and their sub-categories
                </div>

            </div>

        </div>


        {{-- =====================================
             SEARCH AND FILTER
        ====================================== --}}

        <div class="category-filters">

            <form action="{{ route('categories.index') }}" method="GET">

                <div class="row align-items-center">

                    <div class="col-lg-6 col-md-5 mb-2 mb-md-0">

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search category name or code..."
                            value="{{ request('search') }}"
                        >

                    </div>


                    <div class="col-lg-3 col-md-3 mb-2 mb-md-0">

                        <select name="status" class="form-control">

                            <option value="">All Status</option>

                            <option value="1"
                                {{ request('status') === '1' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0"
                                {{ request('status') === '0' ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                    </div>


                    <div class="col-lg-3 col-md-4">

                        <button type="submit" class="btn btn-filter mr-1">

                            <i class="fas fa-search mr-1"></i>
                            Search

                        </button>

                        <a href="{{ route('categories.index') }}"
                           class="btn btn-reset">

                            <i class="fas fa-redo-alt mr-1"></i>
                            Reset

                        </a>

                    </div>

                </div>

            </form>

        </div>


        {{-- =====================================
             CATEGORY TABLE
        ====================================== --}}

        <div class="category-table-wrap">

            <table class="table category-table">

                <thead>

                    <tr>

                        <th style="width:45px;">#</th>

                        <th>Category Name</th>

                        <th>Category Code</th>

                        <th>Sub Categories</th>

                        <th>Status</th>

                        <th style="width:190px;">Actions</th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($categories as $index => $category)


                        {{-- MAIN CATEGORY ROW --}}

                        <tr class="main-category-row">

                            <td>
                                {{ $categories->firstItem() + $index }}
                            </td>


                            {{-- CATEGORY NAME --}}

                            <td>

                                <div class="d-flex align-items-center">

                                    @if($category->children && $category->children->count() > 0)

                                        <button
                                            type="button"
                                            class="category-expand"
                                            data-target="subcategories-{{ $category->id }}"
                                            aria-expanded="false"
                                            title="Show Sub Categories">

                                            <i class="fas fa-chevron-right"></i>

                                        </button>

                                    @else

                                        <span style="width:36px;"></span>

                                    @endif


                                    <div class="category-name">

                                        <i class="fas fa-folder mr-1"
                                           style="color: var(--cat-cyan);"></i>

                                        {{ $category->category_name }}


                                        @if($category->children && $category->children->count() > 0)

                                            <span class="child-count">
                                                {{ $category->children->count() }}
                                            </span>

                                        @endif

                                    </div>

                                </div>

                            </td>


                            {{-- CATEGORY CODE --}}

                            <td>

                                <span class="category-code">
                                    {{ $category->category_code ?: 'N/A' }}
                                </span>

                            </td>


                            {{-- CHILD COUNT --}}

                            <td>

                                <span class="text-muted font-weight-bold">

                                    {{ $category->children ? $category->children->count() : 0 }}

                                </span>

                            </td>


                            {{-- STATUS --}}

                            <td>

                                @if($category->is_active)

                                    <span class="status-badge status-active">

                                        <i class="fas fa-check-circle mr-1"></i>
                                        Active

                                    </span>

                                @else

                                    <span class="status-badge status-inactive">

                                        <i class="fas fa-times-circle mr-1"></i>
                                        Inactive

                                    </span>

                                @endif

                            </td>


                            {{-- ACTIONS --}}

                            <td>

                                <div class="action-group">

                                    {{-- EDIT --}}

                                    <a
                                        href="{{ route('categories.edit', $category->id) }}"
                                        class="btn-action btn-edit"
                                        title="Edit Category">

                                        <i class="fas fa-pen"></i>

                                    </a>


                                    {{-- ADD SUB CATEGORY --}}

                                    <a
                                        href="{{ route('categories.create', ['parent_id' => $category->id]) }}"
                                        class="btn-add-sub"
                                        title="Add Sub Category">

                                        <i class="fas fa-plus mr-1"></i>
                                        Sub

                                    </a>


                                    {{-- STATUS --}}

                                    <form
                                        action="{{ route('categories.status', $category->id) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to change this category status?')">

                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="btn-action btn-status"
                                            title="Change Status">

                                            <i class="fas fa-sync-alt"></i>

                                        </button>

                                    </form>


                                    {{-- DELETE --}}

                                    <form
                                        action="{{ route('categories.destroy', $category->id) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this category?')">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn-action btn-delete"
                                            title="Delete Category">

                                            <i class="fas fa-trash-alt"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>


                        {{-- =====================================
                             SUB CATEGORY EXPAND ROW
                        ====================================== --}}

                        @if($category->children && $category->children->count() > 0)

                            <tr
                                id="subcategories-{{ $category->id }}"
                                class="subcategory-expand-row">

                                <td colspan="6">

                                    <div class="subcategory-inner">

                                        <table class="subcategory-table">

                                            <tbody>

                                                @foreach($category->children as $subIndex => $subCategory)

                                                    <tr>

                                                        <td style="width:45px;">
                                                            {{ $subIndex + 1 }}
                                                        </td>


                                                        {{-- SUB CATEGORY NAME --}}

                                                        <td>

                                                            <span class="subcategory-name">

                                                                <i class="fas fa-level-up-alt fa-rotate-90 subcategory-symbol"></i>

                                                                <i class="fas fa-folder-open mr-1"
                                                                   style="color: var(--cat-violet);"></i>

                                                                {{ $subCategory->category_name }}

                                                            </span>

                                                        </td>


                                                        {{-- SUB CATEGORY CODE --}}

                                                        <td>

                                                            <span class="category-code">

                                                                {{ $subCategory->category_code ?: 'N/A' }}

                                                            </span>

                                                        </td>


                                                        <td style="width:150px;">
                                                            <span class="text-muted">
                                                                Sub Category
                                                            </span>
                                                        </td>


                                                        {{-- SUB CATEGORY STATUS --}}

                                                        <td style="width:140px;">

                                                            @if($subCategory->is_active)

                                                                <span class="status-badge status-active">
                                                                    Active
                                                                </span>

                                                            @else

                                                                <span class="status-badge status-inactive">
                                                                    Inactive
                                                                </span>

                                                            @endif

                                                        </td>


                                                        {{-- SUB CATEGORY ACTIONS --}}

                                                        <td style="width:190px;">

                                                            <div class="action-group">

                                                                {{-- EDIT --}}

                                                                <a
                                                                    href="{{ route('categories.edit', $subCategory->id) }}"
                                                                    class="btn-action btn-edit"
                                                                    title="Edit Sub Category">

                                                                    <i class="fas fa-pen"></i>

                                                                </a>


                                                                {{-- STATUS --}}

                                                                <form
                                                                    action="{{ route('categories.status', $subCategory->id) }}"
                                                                    method="POST"
                                                                    class="d-inline"
                                                                    onsubmit="return confirm('Are you sure you want to change this sub-category status?')">

                                                                    @csrf
                                                                    @method('PATCH')

                                                                    <button
                                                                        type="submit"
                                                                        class="btn-action btn-status"
                                                                        title="Change Status">

                                                                        <i class="fas fa-sync-alt"></i>

                                                                    </button>

                                                                </form>


                                                                {{-- DELETE --}}

                                                                <form
                                                                    action="{{ route('categories.destroy', $subCategory->id) }}"
                                                                    method="POST"
                                                                    class="d-inline"
                                                                    onsubmit="return confirm('Are you sure you want to delete this sub-category?')">

                                                                    @csrf
                                                                    @method('DELETE')

                                                                    <button
                                                                        type="submit"
                                                                        class="btn-action btn-delete"
                                                                        title="Delete Sub Category">

                                                                        <i class="fas fa-trash-alt"></i>

                                                                    </button>

                                                                </form>

                                                            </div>

                                                        </td>

                                                    </tr>

                                                @endforeach

                                            </tbody>

                                        </table>

                                    </div>

                                </td>

                            </tr>

                        @endif

                    @empty


                        {{-- EMPTY STATE --}}

                        <tr>

                            <td colspan="6">

                                <div class="category-empty">

                                    <div class="empty-icon">
                                        <i class="fas fa-folder-open"></i>
                                    </div>

                                    <h5>No Categories Found</h5>

                                    <p>
                                        There are no categories matching your search.
                                    </p>

                                    <a href="{{ route('categories.create') }}"
                                       class="btn btn-add-category mt-3">

                                        <i class="fas fa-plus mr-1"></i>
                                        Add Category

                                    </a>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- =====================================
             PAGINATION
        ====================================== --}}

        @if($categories->hasPages())

            <div class="category-pagination">

                {{ $categories->appends(request()->query())->links('pagination::bootstrap-4') }}

            </div>

        @endif

    </div>

</div>

@endsection


@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        /*
         * Main Category Expand / Collapse
         */

        document.querySelectorAll('.category-expand').forEach(function (button) {

            button.addEventListener('click', function () {

                const targetId = this.getAttribute('data-target');

                const targetRow = document.getElementById(targetId);

                if (!targetRow) {
                    return;
                }

                const isExpanded = targetRow.classList.contains('show');

                targetRow.classList.toggle('show', !isExpanded);

                this.classList.toggle('expanded', !isExpanded);

                this.setAttribute('aria-expanded', String(!isExpanded));

                this.setAttribute(
                    'title',
                    !isExpanded ? 'Hide Sub Categories' : 'Show Sub Categories'
                );

            });

        });

    });
</script>
@endpush