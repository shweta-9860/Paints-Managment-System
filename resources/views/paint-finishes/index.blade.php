@extends('layouts.app')

@section('title', 'Paint Finishes')

@section('page_title', 'Paint Finish Management')

@section('page_subtitle', 'Manage paint finish types and their status')

@section('content')

<style>
    .finish-page {
        --fn-ink: #13112b;
        --fn-muted: #5c647d;
        --fn-cyan: #06b6d4;
        --fn-violet: #7c3aed;
        --fn-magenta: #ec4899;
        --fn-emerald: #10b981;
        --fn-cobalt: #2563eb;
        --fn-border: #dde4ff;

        padding: 14px 5px 30px;
        color: var(--fn-ink);
        font-family: 'DM Sans', 'Manrope', sans-serif;
    }

    .finish-page * {
        box-sizing: border-box;
    }

    /* 3D TACTILE STUDIO HERO */
    .finish-page .finish-hero {
        position: relative;
        overflow: hidden;
        padding: 27px 30px;
        border-radius: 24px;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
        margin-bottom: 24px;
    }

    .finish-page .finish-hero:after {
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

    .finish-page .finish-hero:before {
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

    .finish-page .finish-hero-content {
        position: relative;
        z-index: 2;
    }

    .finish-page .finish-eyebrow {
        color: #e0f7fa;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
        margin-bottom: 8px;
        text-transform: uppercase;
    }

    .finish-page .finish-hero h3 {
        font-family: 'Manrope', sans-serif;
        font-size: 24px;
        font-weight: 800;
        color: #fff;
        margin-bottom: 6px;
        letter-spacing: -0.35px;
    }

    .finish-page .finish-hero p {
        margin: 0;
        color: #cbd5e1;
        font-size: 12.5px;
    }

    .finish-page .finish-hero-icon {
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #fff;
        font-size: 17px;
        margin-right: 14px;
        box-shadow:
            0 10px 20px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    /* BUTTONS */
    .finish-page .finish-add-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        color: #fff !important;
        border: 1px solid rgba(255, 255, 255, 0.28);
        padding: 10px 18px;
        min-height: 42px;
        border-radius: 13px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none !important;
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
        transition: all 0.22s ease;
    }

    .finish-page .finish-add-btn:hover {
        transform: translateY(-2px);
        color: #fff !important;
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    /* 3D TACTILE CLAY KPI CARDS */
    .finish-page .finish-stat-card {
        position: relative;
        padding: 21px 22px;
        border-radius: 22px;
        border: 1px solid rgba(255, 255, 255, 0.92);
        min-height: 132px;
        height: 100%;
        display: flex;
        align-items: center;
        box-shadow:
            0 16px 32px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
            inset 0 -3px 6px rgba(148, 163, 184, 0.14);
        transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
        overflow: hidden;
        z-index: 1;
        isolation: isolate;
    }

    .finish-page .finish-stat-card:hover {
        transform: translateY(-6px) scale(1.01);
        box-shadow:
            0 24px 40px -12px rgba(30, 27, 75, 0.20),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
            inset 0 -3px 6px rgba(148, 163, 184, 0.16);
    }

    .finish-page .finish-stat-card.total {
        background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
    }

    .finish-page .finish-stat-card.active-card {
        background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
    }

    .finish-page .finish-stat-card.inactive-card {
        background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
    }

    .finish-page .finish-stat-icon {
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        font-size: 16px;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.45);
    }

    .finish-page .finish-stat-card.total .finish-stat-icon {
        background: linear-gradient(145deg, #7c3aed, #6d28d9);
        box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .finish-page .finish-stat-card.active-card .finish-stat-icon {
        background: linear-gradient(145deg, #10b981, #059669);
        box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .finish-page .finish-stat-card.inactive-card .finish-stat-icon {
        background: linear-gradient(145deg, #ec4899, #be185d);
        box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .finish-page .finish-stat-card small {
        display: block;
        color: var(--fn-muted);
        font-weight: 800;
        font-size: 10px;
        letter-spacing: 0.65px;
        text-transform: uppercase;
        margin-bottom: 6px;
    }

    .finish-page .finish-stat-card h3 {
        font-family: 'Manrope', sans-serif;
        font-size: 27px;
        font-weight: 800;
        color: var(--fn-ink);
        margin: 0;
        letter-spacing: -0.4px;
    }

    /* MAIN CARD */
    .finish-page .finish-main-card {
        background: rgba(255, 255, 255, 0.94);
        border-radius: 24px;
        padding: 24px;
        border: 1px solid rgba(255, 255, 255, 0.92);
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        margin-top: 10px;
        transition: box-shadow 0.24s ease;
    }

    .finish-page .finish-main-card:hover {
        box-shadow:
            0 20px 38px -12px rgba(30, 27, 75, 0.18),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
    }

    .finish-page .finish-section-title {
        font-family: 'Manrope', sans-serif;
        font-size: 16px;
        font-weight: 800;
        color: var(--fn-ink);
        margin-bottom: 4px;
    }

    .finish-page .finish-section-title i {
        color: var(--fn-violet);
    }

    .finish-page .finish-section-subtitle {
        font-size: 11.5px;
        font-weight: 500;
        color: var(--fn-muted);
        margin-bottom: 20px;
    }

    /* FILTER */
    .finish-page .finish-filter-box {
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid var(--fn-border);
        padding: 18px;
        border-radius: 18px;
        margin-bottom: 20px;
        box-shadow: 0 8px 20px -10px rgba(30, 27, 75, 0.08);
    }

    .finish-page .finish-filter-box label {
        display: block;
        font-size: 11px;
        font-weight: 800;
        color: var(--fn-ink);
        margin-bottom: 6px;
    }

    .finish-page .finish-filter-box .form-control {
        height: 43px;
        border: 1px solid var(--fn-border);
        border-radius: 12px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--fn-ink);
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
        background: #fff;
        transition: all 0.2s ease;
    }

    .finish-page .finish-filter-box .form-control:hover {
        border-color: #c7d2fe;
    }

    .finish-page .finish-filter-box .form-control:focus {
        border-color: var(--fn-violet);
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
        outline: none;
    }

    .finish-page .finish-filter-box .input-group-text {
        border-color: var(--fn-border);
        border-radius: 12px 0 0 12px;
        color: var(--fn-violet);
        background: #fff;
    }

    .finish-page .finish-filter-box .input-group .form-control {
        border-radius: 0 12px 12px 0;
    }

    .finish-page .finish-filter-btn {
        height: 43px;
        border-radius: 12px;
        font-weight: 800;
        font-size: 12px;
        padding: 0 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        text-decoration: none !important;
    }

    .finish-page .finish-filter-primary {
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        color: #fff !important;
        border: 1px solid rgba(255, 255, 255, 0.28);
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    }

    .finish-page .finish-filter-primary:hover {
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .finish-page .finish-filter-reset {
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid var(--fn-border) !important;
        color: var(--fn-ink) !important;
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    }

    .finish-page .finish-filter-reset:hover {
        background: #eef2ff;
        color: var(--fn-violet) !important;
        border-color: #c7d2fe !important;
        transform: translateY(-1px);
    }

    /* TABLE & SCROLLER */
    .finish-page .finish-table-wrapper {
        border: 1px solid var(--fn-border);
        border-radius: 14px;
        background: #fff;
        max-height: 460px;
        overflow: auto;
        scrollbar-width: thin;
        scrollbar-color: #c7d2fe #f5f7ff;
    }

    .finish-page .finish-table-wrapper::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    .finish-page .finish-table-wrapper::-webkit-scrollbar-track {
        background: #f5f7ff;
        border-radius: 10px;
    }

    .finish-page .finish-table-wrapper::-webkit-scrollbar-thumb {
        background: linear-gradient(180deg, #06b6d4, #7c3aed);
        border-radius: 10px;
    }

    .finish-page .finish-table-wrapper::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(180deg, #7c3aed, #ec4899);
    }

    .finish-page .finish-table {
        margin-bottom: 0;
        min-width: 780px;
        background: #fff;
        border-collapse: separate;
        border-spacing: 0;
    }

    .finish-page .finish-table thead th {
        position: sticky;
        top: 0;
        z-index: 3;
        background: #f5f7ff;
        color: var(--fn-muted);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.65px;
        text-transform: uppercase;
        padding: 14px 13px;
        border-top: none;
        border-bottom: 1px solid var(--fn-border);
        white-space: nowrap;
    }

    .finish-page .finish-table tbody td {
        padding: 14px 13px;
        vertical-align: middle;
        color: var(--fn-muted);
        font-size: 12.5px;
        font-weight: 600;
        border-top: 1px solid #eef2ff;
    }

    .finish-page .finish-table tbody tr {
        transition: background 0.18s ease;
    }

    .finish-page .finish-table tbody tr:hover td {
        background: #f8faff;
    }

    .finish-page .finish-number {
        width: 30px;
        height: 30px;
        border-radius: 10px;
        background: #f5f7ff;
        border: 1px solid var(--fn-border);
        color: var(--fn-ink);
        display: inline-flex;
        justify-content: center;
        align-items: center;
        font-weight: 800;
        font-size: 11.5px;
    }

    .finish-page .finish-name {
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        color: var(--fn-ink);
        font-size: 13px;
    }

    .finish-page .finish-code {
        display: inline-block;
        background: #f5f7ff;
        color: var(--fn-violet);
        padding: 5px 10px;
        border-radius: 9px;
        font-size: 10.5px;
        font-weight: 800;
        border: 1px solid #ddd6fe;
        white-space: nowrap;
    }

    .finish-page .finish-description {
        max-width: 240px;
        color: var(--fn-muted);
        font-weight: 500;
        line-height: 1.5;
    }

    /* STATUS */
    .finish-page .finish-status {
        display: inline-flex;
        align-items: center;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .finish-page .finish-status span {
        width: 6px;
        height: 6px;
        margin-right: 6px;
        border-radius: 50%;
    }

    .finish-page .finish-status.active {
        color: #065f46;
        background: #d1fae5;
    }

    .finish-page .finish-status.active span {
        background: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.22);
    }

    .finish-page .finish-status.inactive {
        color: #be185d;
        background: #fce7f3;
    }

    .finish-page .finish-status.inactive span {
        background: #be185d;
    }

    /* ACTIONS */
    .finish-page .finish-action {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        margin-right: 4px;
        transition: all 0.2s ease;
        text-decoration: none !important;
        box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.12);
        cursor: pointer;
        font-size: 11.5px;
    }

    .finish-page .finish-action:last-child {
        margin-right: 0;
    }

    .finish-page .finish-action:hover {
        transform: translateY(-2px);
    }

    .finish-page .finish-edit {
        background: #eef2ff;
        color: var(--fn-cobalt) !important;
        border: 1px solid #c7d2fe;
    }

    .finish-page .finish-edit:hover {
        background: var(--fn-cobalt);
        color: #fff !important;
    }

    .finish-page .finish-toggle {
        background: #d1fae5;
        color: #059669 !important;
        border: 1px solid #a7f3d0;
    }

    .finish-page .finish-toggle:hover {
        background: #059669;
        color: #fff !important;
    }

    .finish-page .finish-delete {
        background: #fce7f3;
        color: #be185d !important;
        border: 1px solid #fbcfe8;
    }

    .finish-page .finish-delete:hover {
        background: #be185d;
        color: #fff !important;
    }

    /* EMPTY STATE */
    .finish-page .finish-empty {
        padding: 48px 15px;
        text-align: center;
    }

    .finish-page .finish-empty-icon {
        width: 72px;
        height: 72px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        border-radius: 22px;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        color: #fff;
        font-size: 26px;
        box-shadow:
            0 12px 24px -8px rgba(124, 58, 237, 0.45),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .finish-page .finish-empty h5 {
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        color: var(--fn-ink);
        font-size: 16px;
    }

    .finish-page .finish-empty p {
        color: var(--fn-muted);
        font-size: 12.5px;
        font-weight: 500;
    }

    .finish-page .finish-empty-btn {
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        color: #fff !important;
        border: 1px solid rgba(255, 255, 255, 0.28);
        font-weight: 800;
        font-size: 12px;
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    }

    .finish-page .finish-empty-btn:hover {
        transform: translateY(-2px);
    }

    /* PAGINATION */
    .finish-page .finish-pagination {
        margin-top: 20px;
    }

    .finish-page .finish-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .finish-page .finish-pagination .pagination {
        margin-bottom: 0;
        gap: 4px;
    }

    .finish-page .finish-pagination .page-link {
        color: var(--fn-ink);
        border-color: var(--fn-border);
        border-radius: 10px !important;
        margin: 0;
        font-size: 11.5px;
        font-weight: 700;
        transition: all 0.2s ease;
    }

    .finish-page .finish-pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border-color: transparent;
        color: #fff;
    }

    .finish-page .finish-pagination .page-link:hover {
        background: #eef2ff;
        border-color: #c7d2fe;
        color: var(--fn-violet);
    }

    /* ALERT */
    .finish-page .alert {
        border-radius: 14px;
        background: #fce7f3;
        color: #be185d;
        border: 1px solid #fbcfe8;
        border-left: 4px solid var(--fn-magenta);
        box-shadow: 0 8px 20px -12px rgba(190, 24, 93, 0.25);
        font-size: 12.5px;
        font-weight: 600;
    }

    @media(max-width: 767px) {
        .finish-page {
            padding: 10px 0 25px;
        }

        .finish-page .finish-hero {
            padding: 21px 18px;
            border-radius: 20px;
        }

        .finish-page .finish-hero h3 {
            font-size: 20px;
        }

        .finish-page .finish-add-btn {
            margin-top: 16px;
            width: 100%;
        }

        .finish-page .finish-main-card {
            padding: 17px;
            border-radius: 20px;
        }

        .finish-page .finish-stat-card {
            padding: 18px;
            min-height: 118px;
        }

        .finish-page .finish-stat-card h3 {
            font-size: 24px;
        }

        .finish-page .finish-filter-btn {
            width: 100%;
            margin-bottom: 6px;
        }

        .finish-page .finish-pagination nav {
            justify-content: center;
        }
    }
</style>

@php
    $totalFinishes = \App\Models\PaintFinish::count();
    $activeFinishes = \App\Models\PaintFinish::where('is_active', true)->count();
    $inactiveFinishes = \App\Models\PaintFinish::where('is_active', false)->count();
@endphp

<div class="finish-page">

    <!-- HERO -->
    <div class="finish-hero">
        <div class="row align-items-center finish-hero-content">
            <div class="col-md-8">
                <div class="d-flex align-items-center">
                    <div class="finish-hero-icon">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <div>
                        <div class="finish-eyebrow">
                            <i class="fas fa-layer-group mr-1"></i>
                            BUSINESS MANAGEMENT
                        </div>
                        <h3>Paint Finish Management</h3>
                        <p>Organize and manage all paint finish types in your inventory.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 text-md-right">
                <a href="{{ route('paint-finishes.create') }}" class="btn finish-add-btn">
                    <i class="fas fa-plus mr-2"></i>
                    Add Paint Finish
                </a>
            </div>
        </div>
    </div>

    <!-- ALERTS -->
    @if($errors->any())
        <div class="alert alert-danger mb-4">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- STATISTICS -->
    <div class="row">
        <div class="col-lg-4 col-md-4 col-sm-6 mb-3">
            <div class="finish-stat-card total">
                <div class="d-flex justify-content-between align-items-center w-100">
                    <div>
                        <small>Total Paint Finishes</small>
                        <h3>{{ $totalFinishes }}</h3>
                    </div>
                    <div class="finish-stat-icon">
                        <i class="fas fa-layer-group"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-6 mb-3">
            <div class="finish-stat-card active-card">
                <div class="d-flex justify-content-between align-items-center w-100">
                    <div>
                        <small>Active Finishes</small>
                        <h3>{{ $activeFinishes }}</h3>
                    </div>
                    <div class="finish-stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-6 mb-3">
            <div class="finish-stat-card inactive-card">
                <div class="d-flex justify-content-between align-items-center w-100">
                    <div>
                        <small>Inactive Finishes</small>
                        <h3>{{ $inactiveFinishes }}</h3>
                    </div>
                    <div class="finish-stat-icon">
                        <i class="fas fa-ban"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- DIRECTORY -->
    <div class="finish-main-card">

        <div class="finish-section-title">
            <i class="fas fa-list-ul mr-2"></i>
            Paint Finish Directory
        </div>

        <div class="finish-section-subtitle">
            View, search, edit and manage your paint finishes.
        </div>

        <!-- FILTER FORM -->
        <form method="GET" action="{{ route('paint-finishes.index') }}" class="finish-filter-box">
            <div class="row align-items-end">

                <div class="col-md-6 mb-3 mb-md-0">
                    <label>Search Paint Finish</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white border-right-0">
                                <i class="fas fa-search"></i>
                            </span>
                        </div>
                        <input type="text"
                               name="search"
                               class="form-control border-left-0"
                               placeholder="Search by finish name or code..."
                               value="{{ request('search') }}">
                    </div>
                </div>

                <div class="col-md-3 mb-3 mb-md-0">
                    <label>Filter Status</label>
                    <select name="status" class="form-control">
                        <option value="">All Status</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn finish-filter-btn finish-filter-primary mr-1">
                        <i class="fas fa-filter mr-1"></i>Filter
                    </button>

                    <a href="{{ route('paint-finishes.index') }}"
                       class="btn finish-filter-btn finish-filter-reset">
                        <i class="fas fa-redo-alt mr-1"></i>Reset
                    </a>
                </div>

            </div>
        </form>

        <!-- TABLE -->
        <div class="finish-table-wrapper">
            <table class="table finish-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Finish Name</th>
                        <th>Finish Code</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($finishes as $index => $finish)
                        <tr>
                            <td>
                                <span class="finish-number">
                                    {{ $finishes->firstItem() + $index }}
                                </span>
                            </td>

                            <td>
                                <div class="finish-name">{{ $finish->finish_name }}</div>
                            </td>

                            <td>
                                @if($finish->finish_code)
                                    <span class="finish-code">{{ $finish->finish_code }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            <td>
                                <div class="finish-description">
                                    {{ $finish->description ?: 'No description added' }}
                                </div>
                            </td>

                            <td>
                                @if($finish->is_active)
                                    <span class="finish-status active">
                                        <span></span>Active
                                    </span>
                                @else
                                    <span class="finish-status inactive">
                                        <span></span>Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="text-nowrap">
                                <a href="{{ route('paint-finishes.edit', $finish->id) }}"
                                   class="finish-action finish-edit"
                                   title="Edit Paint Finish">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('paint-finishes.status', $finish->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="finish-action finish-toggle"
                                            title="Change Status">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                </form>

                                <form action="{{ route('paint-finishes.destroy', $finish->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this paint finish?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="finish-action finish-delete"
                                            title="Delete Paint Finish">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="finish-empty">
                                    <div class="finish-empty-icon">
                                        <i class="fas fa-layer-group"></i>
                                    </div>

                                    <h5>No Paint Finishes Found</h5>
                                    <p>No records found. Add your first paint finish to get started.</p>

                                    <a href="{{ route('paint-finishes.create') }}"
                                       class="btn finish-empty-btn btn-sm rounded-pill px-4">
                                        <i class="fas fa-plus mr-1"></i>
                                        Add Paint Finish
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        <div class="finish-pagination">
            {{ $finishes->links() }}
        </div>

    </div>
</div>

@endsection
