@extends('layouts.app')

@section('title', 'Colour Shades')
@section('page_title', 'Colour Shade Management')
@section('page_subtitle', 'Manage paint shades, brands, finishes and base paints')

@section('content')

<style>
    .shade-page {
        --shade-ink: #13112b;
        --shade-muted: #5c647d;
        --shade-cyan: #06b6d4;
        --shade-violet: #7c3aed;
        --shade-magenta: #ec4899;
        --shade-emerald: #10b981;
        --shade-cobalt: #2563eb;
        --shade-border: #dde4ff;

        padding: 14px 5px 30px;
        color: var(--shade-ink);
        font-family: 'DM Sans', 'Manrope', sans-serif;
    }

    .shade-page * {
        box-sizing: border-box;
    }

    /* 3D TACTILE STUDIO HERO */
    .shade-page .shade-hero {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 24px;
        padding: 27px 30px;
        margin-bottom: 24px;
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    }

    .shade-page .shade-hero::before {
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

    .shade-page .shade-hero::after {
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

    .shade-page .shade-hero-content {
        position: relative;
        z-index: 2;
    }

    .shade-page .shade-eyebrow {
        color: #e0f7fa;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
        margin-bottom: 8px;
        text-transform: uppercase;
    }

    .shade-page .shade-hero h3 {
        font-family: 'Manrope', sans-serif;
        color: #fff;
        font-weight: 800;
        font-size: 24px;
        margin-bottom: 6px;
        letter-spacing: -0.35px;
    }

    .shade-page .shade-hero p {
        color: #cbd5e1;
        margin-bottom: 0;
        font-size: 12.5px;
    }

    .shade-page .shade-hero-icon {
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #fff;
        border-radius: 14px;
        font-size: 17px;
        margin-right: 14px;
        box-shadow:
            0 10px 20px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    /* BUTTONS */
    .shade-page .shade-add-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        color: #fff !important;
        padding: 10px 18px;
        min-height: 42px;
        border-radius: 13px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none !important;
        border: 1px solid rgba(255, 255, 255, 0.28);
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
        transition: all 0.22s ease;
    }

    .shade-page .shade-add-btn:hover {
        transform: translateY(-2px);
        color: #fff !important;
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .shade-page .shade-search-btn {
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        color: #fff !important;
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 12px;
        height: 43px;
        font-size: 12px;
        font-weight: 800;
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
        transition: all 0.22s ease;
        cursor: pointer;
    }

    .shade-page .shade-search-btn:hover {
        transform: translateY(-2px);
        color: #fff !important;
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    /* 3D TACTILE CLAY STAT CARDS */
    .shade-page .shade-stat {
        position: relative;
        overflow: hidden;
        border-radius: 22px;
        padding: 21px 22px;
        min-height: 132px;
        height: 100%;
        display: flex;
        align-items: center;
        border: 1px solid rgba(255, 255, 255, 0.92);
        transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
        box-shadow:
            0 16px 32px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
            inset 0 -3px 6px rgba(148, 163, 184, 0.14);
        isolation: isolate;
    }

    .shade-page .shade-stat:hover {
        transform: translateY(-6px) scale(1.01);
        box-shadow:
            0 24px 40px -12px rgba(30, 27, 75, 0.20),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
            inset 0 -3px 6px rgba(148, 163, 184, 0.16);
    }

    .shade-page .shade-stat-content {
        position: relative;
        z-index: 2;
        width: 100%;
    }

    .shade-page .shade-stat small {
        display: block;
        color: var(--shade-muted);
        font-weight: 800;
        font-size: 10px;
        letter-spacing: 0.65px;
        text-transform: uppercase;
        margin-bottom: 7px;
    }

    .shade-page .shade-stat h3 {
        font-family: 'Manrope', sans-serif;
        color: var(--shade-ink);
        font-weight: 800;
        font-size: 27px;
        margin: 0;
        letter-spacing: -0.4px;
    }

    .shade-page .shade-stat-icon {
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.45);
    }

    .shade-page .shade-stat-blue {
        background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
    }

    .shade-page .shade-stat-teal {
        background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
    }

    .shade-page .shade-stat-orange {
        background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
    }

    .shade-page .shade-stat-blue .shade-stat-icon {
        background: linear-gradient(145deg, #7c3aed, #6d28d9);
        box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .shade-page .shade-stat-teal .shade-stat-icon {
        background: linear-gradient(145deg, #10b981, #059669);
        box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .shade-page .shade-stat-orange .shade-stat-icon {
        background: linear-gradient(145deg, #ec4899, #be185d);
        box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    /* MAIN CARD */
    .shade-page .shade-card {
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        overflow: hidden;
        transition: box-shadow 0.24s ease;
    }

    .shade-page .shade-card:hover {
        box-shadow:
            0 20px 38px -12px rgba(30, 27, 75, 0.18),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
    }

    .shade-page .shade-card-header {
        padding: 21px 25px;
        border-bottom: 1px solid var(--shade-border);
        background: linear-gradient(110deg, #ffffff, #f8faff);
    }

    .shade-page .shade-card-header h5 {
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        color: var(--shade-ink);
        margin: 0;
        font-size: 16px;
    }

    .shade-page .shade-card-header h5 i {
        color: var(--shade-violet);
    }

    .shade-page .shade-card-subtitle {
        color: var(--shade-muted);
        font-size: 11.5px;
        font-weight: 500;
        margin-top: 4px;
    }

    /* FILTER */
    .shade-page .shade-filter {
        border: 1px solid var(--shade-border);
        border-radius: 12px;
        padding: 10px 14px;
        height: 43px;
        outline: none;
        width: 100%;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--shade-ink);
        background: #fff;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
        transition: all 0.2s ease;
    }

    .shade-page .shade-filter:hover {
        border-color: #c7d2fe;
    }

    .shade-page .shade-filter:focus {
        border-color: var(--shade-violet);
        background: #fff;
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    }

    /* TABLE & SCROLLER */
    .shade-page .shade-table-wrapper {
        margin: 20px 24px 0;
        border: 1px solid var(--shade-border);
        border-radius: 14px;
        background: #fff;
        max-height: 460px;
        overflow: auto;
        scrollbar-width: thin;
        scrollbar-color: #c7d2fe #f5f7ff;
    }

    .shade-page .shade-table-wrapper::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    .shade-page .shade-table-wrapper::-webkit-scrollbar-track {
        background: #f5f7ff;
        border-radius: 10px;
    }

    .shade-page .shade-table-wrapper::-webkit-scrollbar-thumb {
        background: linear-gradient(180deg, #06b6d4, #7c3aed);
        border-radius: 10px;
    }

    .shade-page .shade-table-wrapper::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(180deg, #7c3aed, #ec4899);
    }

    .shade-page .shade-table {
        margin-bottom: 0;
        min-width: 820px;
        background: #fff;
        border-collapse: separate;
        border-spacing: 0;
    }

    .shade-page .shade-table thead th {
        position: sticky;
        top: 0;
        z-index: 3;
        background: #f5f7ff;
        color: var(--shade-muted);
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 0.65px;
        padding: 14px 13px;
        border-top: none;
        border-bottom: 1px solid var(--shade-border);
        white-space: nowrap;
        font-weight: 800;
    }

    .shade-page .shade-table tbody td {
        padding: 14px 13px;
        vertical-align: middle;
        color: var(--shade-muted);
        font-size: 12.5px;
        font-weight: 600;
        border-top: 1px solid #eef2ff;
    }

    .shade-page .shade-table tbody tr {
        transition: background 0.18s ease;
    }

    .shade-page .shade-table tbody tr:hover td {
        background: #f8faff;
    }

    .shade-page .shade-row-number {
        color: var(--shade-muted);
        font-weight: 800;
    }

    .shade-page .shade-code {
        display: inline-block;
        background: #f5f7ff;
        border: 1px solid #ddd6fe;
        color: var(--shade-violet);
        padding: 5px 10px;
        border-radius: 9px;
        font-weight: 800;
        font-size: 10.5px;
        white-space: nowrap;
    }

    .shade-page .shade-name {
        font-family: 'Manrope', sans-serif;
        color: var(--shade-ink);
        font-weight: 800;
        font-size: 13px;
    }

    .shade-page .shade-name-cell {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 150px;
    }

    .shade-page .shade-color-box {
        width: 36px;
        height: 36px;
        min-width: 36px;
        border-radius: 11px;
        border: 2px solid #ffffff;
        box-shadow:
            0 6px 12px -4px rgba(30, 27, 75, 0.22),
            0 0 0 1px var(--shade-border);
    }

    .shade-page .shade-hex {
        color: var(--shade-muted);
        font-size: 10.5px;
        font-weight: 600;
        margin-top: 2px;
    }

    /* STATUS */
    .shade-page .shade-status {
        display: inline-flex;
        align-items: center;
        padding: 5px 11px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .shade-page .shade-status span {
        width: 6px;
        height: 6px;
        margin-right: 6px;
        border-radius: 50%;
    }

    .shade-page .shade-active {
        background: #d1fae5;
        color: #065f46;
    }

    .shade-page .shade-active span {
        background: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.22);
    }

    .shade-page .shade-inactive {
        background: #fce7f3;
        color: #be185d;
    }

    .shade-page .shade-inactive span {
        background: #be185d;
    }

    /* ACTIONS */
    .shade-page .shade-action {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        margin-right: 4px;
        text-decoration: none !important;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 11.5px;
        box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.12);
    }

    .shade-page .shade-action:last-child {
        margin-right: 0;
    }

    .shade-page .shade-action:hover {
        transform: translateY(-2px);
    }

    .shade-page .shade-edit {
        background: #eef2ff;
        color: var(--shade-cobalt) !important;
        border: 1px solid #c7d2fe;
    }

    .shade-page .shade-edit:hover {
        background: var(--shade-cobalt);
        color: #fff !important;
    }

    .shade-page .shade-toggle {
        background: #d1fae5;
        color: #059669 !important;
        border: 1px solid #a7f3d0;
    }

    .shade-page .shade-toggle:hover {
        background: #059669;
        color: #fff !important;
    }

    .shade-page .shade-delete {
        background: #fce7f3;
        color: #be185d !important;
        border: 1px solid #fbcfe8;
    }

    .shade-page .shade-delete:hover {
        background: #be185d;
        color: #fff !important;
    }

    /* EMPTY STATE */
    .shade-page .shade-empty {
        text-align: center;
        padding: 48px 15px !important;
        color: var(--shade-muted) !important;
    }

    .shade-page .shade-empty-icon {
        width: 72px;
        height: 72px;
        margin: 0 auto 16px;
        border-radius: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        color: #fff;
        font-size: 26px;
        box-shadow:
            0 12px 24px -8px rgba(124, 58, 237, 0.45),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .shade-page .shade-empty strong {
        font-family: 'Manrope', sans-serif;
        color: var(--shade-ink);
        font-size: 15px;
        font-weight: 800;
    }

    /* ALERTS */
    .shade-page .alert {
        border-radius: 14px;
        background: #fce7f3;
        color: #be185d;
        border: 1px solid #fbcfe8;
        border-left: 4px solid var(--shade-magenta);
        box-shadow: 0 8px 20px -12px rgba(190, 24, 93, 0.25);
        font-size: 12.5px;
        font-weight: 600;
    }

    /* PAGINATION */
    .shade-page .shade-pagination {
        padding: 18px 24px 22px;
        background: transparent;
    }

    .shade-page .shade-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .shade-page .shade-pagination .pagination {
        margin-bottom: 0;
        gap: 4px;
    }

    .shade-page .shade-pagination .page-link {
        color: var(--shade-ink);
        border-color: var(--shade-border);
        border-radius: 10px !important;
        margin: 0;
        font-size: 11.5px;
        font-weight: 700;
        transition: all 0.2s ease;
    }

    .shade-page .shade-pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border-color: transparent;
        color: #fff;
    }

    .shade-page .shade-pagination .page-link:hover {
        background: #eef2ff;
        border-color: #c7d2fe;
        color: var(--shade-violet);
    }

    @media(max-width: 767px) {
        .shade-page {
            padding: 10px 0 25px;
        }

        .shade-page .shade-hero {
            padding: 21px 18px;
            border-radius: 20px;
        }

        .shade-page .shade-hero h3 {
            font-size: 20px;
        }

        .shade-page .shade-hero-action {
            margin-top: 16px;
            text-align: left !important;
        }

        .shade-page .shade-hero-action .shade-add-btn {
            width: 100%;
        }

        .shade-page .shade-card {
            border-radius: 20px;
        }

        .shade-page .shade-card-header {
            padding: 17px;
        }

        .shade-page .shade-table-wrapper {
            margin: 15px 15px 0;
        }

        .shade-page .shade-stat {
            padding: 18px;
            min-height: 118px;
        }

        .shade-page .shade-stat h3 {
            font-size: 24px;
        }

        .shade-page .shade-pagination {
            padding: 16px 15px 20px;
        }

        .shade-page .shade-pagination nav {
            justify-content: center;
        }
    }
</style>

<div class="shade-page">

    {{-- HEADER --}}
    <div class="shade-hero">
        <div class="row align-items-center shade-hero-content">
            <div class="col-md-8">
                <div class="d-flex align-items-center">
                    <div class="shade-hero-icon">
                        <i class="fas fa-palette"></i>
                    </div>
                    <div>
                        <div class="shade-eyebrow">
                            <i class="fas fa-layer-group mr-1"></i>
                            BUSINESS MANAGEMENT
                        </div>
                        <h3>Colour Shade Management</h3>
                        <p>Maintain shade codes, brands, paint finishes and base paint details.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 text-md-right shade-hero-action">
                <a href="{{ route('colour-shades.create') }}" class="shade-add-btn">
                    <i class="fas fa-plus mr-2"></i> Add New Shade
                </a>
            </div>
        </div>
    </div>

    {{-- STATISTICS --}}
    <div class="row mb-3">

        <div class="col-md-4 mb-3">
            <div class="shade-stat shade-stat-blue">
                <div class="d-flex justify-content-between align-items-center shade-stat-content">
                    <div>
                        <small>Total Shades</small>
                        <h3>{{ \App\Models\ColourShade::count() }}</h3>
                    </div>
                    <div class="shade-stat-icon">
                        <i class="fas fa-swatchbook"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="shade-stat shade-stat-teal">
                <div class="d-flex justify-content-between align-items-center shade-stat-content">
                    <div>
                        <small>Active Shades</small>
                        <h3>{{ \App\Models\ColourShade::where('is_active', true)->count() }}</h3>
                    </div>
                    <div class="shade-stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="shade-stat shade-stat-orange">
                <div class="d-flex justify-content-between align-items-center shade-stat-content">
                    <div>
                        <small>Inactive Shades</small>
                        <h3>{{ \App\Models\ColourShade::where('is_active', false)->count() }}</h3>
                    </div>
                    <div class="shade-stat-icon">
                        <i class="fas fa-ban"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="alert alert-danger mb-4">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- MAIN TABLE --}}
    <div class="shade-card">

        <div class="shade-card-header">
            <div class="row align-items-center">

                <div class="col-md-5">
                    <h5>
                        <i class="fas fa-list mr-2"></i>
                        Shade Records
                    </h5>
                    <div class="shade-card-subtitle">
                        View and manage your paint colour shade records
                    </div>
                </div>

                <div class="col-md-7 mt-3 mt-md-0">
                    <form method="GET" action="{{ route('colour-shades.index') }}">
                        <div class="row">
                            <div class="col-md-8 mb-2 mb-md-0">
                                <input type="text"
                                       name="search"
                                       class="shade-filter"
                                       placeholder="Search shade code, name, brand..."
                                       value="{{ request('search') }}">
                            </div>

                            <div class="col-md-4">
                                <button type="submit" class="btn shade-search-btn btn-block">
                                    <i class="fas fa-search mr-1"></i> Search
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>

        <div class="shade-table-wrapper">
            <table class="table shade-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Shade Code</th>
                        <th>Shade Name</th>
                        <th>Brand</th>
                        <th>Paint Finish</th>
                        <th>Base Paint</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($shades as $shade)
                        <tr>
                            <td>
                                <span class="shade-row-number">
                                    {{ $shades->firstItem() + $loop->index }}
                                </span>
                            </td>

                            <td>
                                <span class="shade-code">
                                    {{ $shade->shade_code }}
                                </span>
                            </td>

                            <td>
                                <div class="shade-name-cell">
                                    <div class="shade-color-box"
                                         style="background-color: {{ $shade->hex_color ?: '#FFFFFF' }};">
                                    </div>

                                    <div>
                                        <div class="shade-name">
                                            {{ $shade->shade_name }}
                                        </div>
                                        <div class="shade-hex">
                                            {{ $shade->hex_color ?? 'No colour' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                {{ $shade->brand->brand_name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $shade->paintFinish->finish_name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $shade->base_paint ?? 'N/A' }}
                            </td>

                            <td>
                                @if($shade->is_active)
                                    <span class="shade-status shade-active">
                                        <span></span> Active
                                    </span>
                                @else
                                    <span class="shade-status shade-inactive">
                                        <span></span> Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="text-nowrap">

                                <a href="{{ route('colour-shades.edit', $shade->id) }}"
                                   class="shade-action shade-edit"
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('colour-shades.status', $shade->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="shade-action shade-toggle"
                                            title="Change Status">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                </form>

                                <form action="{{ route('colour-shades.destroy', $shade->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this shade?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="shade-action shade-delete"
                                            title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>

                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="shade-empty">
                                <div class="shade-empty-icon">
                                    <i class="fas fa-swatchbook"></i>
                                </div>
                                <strong>No Colour Shades Found</strong>
                                <p class="mb-0 mt-2">
                                    Click Add New Shade to create your first colour shade.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="shade-pagination">
            {{ $shades->links() }}
        </div>

    </div>

</div>

@endsection