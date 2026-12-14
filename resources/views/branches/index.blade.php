@extends('layouts.app')

@section('title', 'Branch Management')
@section('page_title', 'Branch Management')
@section('page_subtitle', 'Manage and monitor all your shop branches')

@section('content')

<style>
/* =========================================
   ZAPPAINTPRO - BRANCH MANAGEMENT
   3D Tactile Studio Theme (Cyan + Violet + Magenta)
========================================= */

:root {
    --bm2-ink: #13112b;
    --bm2-muted: #5c647d;
    --bm2-cyan: #06b6d4;
    --bm2-violet: #7c3aed;
    --bm2-magenta: #ec4899;
    --bm2-emerald: #10b981;
    --bm2-cobalt: #2563eb;
}

.branch-page {
    padding: 10px 0 35px;
    color: var(--bm2-ink);
    font-family: 'DM Sans', 'Inter', sans-serif;
}

/* =====================================
   3D STUDIO HERO BANNER
===================================== */

.branch-hero {
    position: relative;
    overflow: hidden;
    padding: 30px;
    border-radius: 24px;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    color: #ffffff;
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    margin-bottom: 24px;
}

.branch-hero:before {
    content: "";
    position: absolute;
    width: 240px;
    height: 240px;
    right: 95px;
    top: -120px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
    pointer-events: none;
}

.branch-hero:after {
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

.branch-hero-content {
    position: relative;
    z-index: 2;
}

.branch-hero-icon {
    width: 56px;
    height: 56px;
    min-width: 56px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 17px;
    font-size: 22px;
    color: #ffffff;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.35);
    box-shadow:
        0 12px 22px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.branch-hero h3 {
    color: #ffffff;
    font-family: 'Manrope', sans-serif;
    font-size: 24px;
    font-weight: 800;
    letter-spacing: -0.4px;
    margin: 0 0 7px;
}

.branch-hero p {
    color: #cbd5e1;
    font-size: 13px;
    margin: 0;
}

.branch-hero-info {
    color: #cbd5e1;
    font-size: 11px;
    margin-top: 17px;
}

.branch-hero-info i {
    color: #67e8f9;
}

.branch-hero-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
}

.branch-hero-btn {
    min-height: 44px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 18px;
    border-radius: 13px;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none !important;
    transition: all 0.22s ease;
    margin: 5px;
}

.branch-users-btn {
    color: #ffffff !important;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.24);
    box-shadow: 0 8px 18px -6px rgba(0, 0, 0, 0.25);
}

.branch-new-btn {
    color: #ffffff !important;
    border: 1px solid rgba(255, 255, 255, 0.28);
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
        inset 0 -2px 4px rgba(30, 27, 75, 0.25);
}

.branch-hero-btn:hover {
    transform: translateY(-2px);
}

.branch-users-btn:hover {
    color: var(--bm2-ink) !important;
    background: #ffffff;
    border-color: #ffffff;
}

.branch-new-btn:hover {
    color: #ffffff !important;
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

/* =====================================
   3D TACTILE CLAY STAT CARDS
===================================== */

.branch-stat {
    position: relative;
    overflow: hidden;
    min-height: 137px;
    padding: 20px 21px;
    border-radius: 22px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    box-shadow:
        0 16px 32px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
        inset 0 -3px 6px rgba(148, 163, 184, 0.14);
    transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
    isolation: isolate;
}

.branch-stat:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow:
        0 24px 40px -12px rgba(30, 27, 75, 0.20),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
        inset 0 -3px 6px rgba(148, 163, 184, 0.16);
}

.branch-stat:after {
    content: "";
    position: absolute;
    width: 110px;
    height: 110px;
    right: -30px;
    bottom: -36px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.36);
    z-index: -1;
}

.branch-stat-content {
    position: relative;
    z-index: 2;
}

.branch-stat-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
}

.branch-stat-label {
    color: var(--bm2-muted);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.65px;
    text-transform: uppercase;
    margin-top: 4px;
}

.branch-stat-number {
    color: var(--bm2-ink);
    font-family: 'Manrope', sans-serif;
    font-size: 26px;
    font-weight: 800;
    line-height: 1.15;
    letter-spacing: -0.5px;
    margin-top: 12px;
}

.branch-stat-description {
    color: var(--bm2-muted);
    font-size: 10.5px;
    font-weight: 600;
    margin-top: 5px;
}

.branch-stat-icon {
    width: 43px;
    height: 43px;
    min-width: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.45);
    font-size: 17px;
}

.stat-orange {
    background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
}

.stat-orange .branch-stat-icon {
    background: linear-gradient(145deg, #06b6d4, #2563eb);
    box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.55), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.stat-blue {
    background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
}

.stat-blue .branch-stat-icon {
    background: linear-gradient(145deg, #10b981, #059669);
    box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.stat-red {
    background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
}

.stat-red .branch-stat-icon {
    background: linear-gradient(145deg, #ec4899, #be185d);
    box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

/* =====================================
   TABLE CARD
===================================== */

.branch-main-card {
    background: rgba(255, 255, 255, 0.94);
    border-radius: 24px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    overflow: hidden;
}

.branch-card-header {
    padding: 21px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    border-bottom: 1px solid #e0e7ff;
    background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
}

.branch-card-title {
    color: var(--bm2-ink);
    font-family: 'Manrope', sans-serif;
    font-size: 16.5px;
    font-weight: 800;
    margin-bottom: 4px;
}

.branch-card-title i {
    color: var(--bm2-violet);
}

.branch-card-subtitle {
    color: var(--bm2-muted);
    font-size: 11.5px;
}

.branch-count-label {
    display: inline-flex;
    align-items: center;
    background: #ede9fe;
    color: var(--bm2-violet);
    border: 1px solid #ddd6fe;
    padding: 6px 12px;
    border-radius: 30px;
    font-size: 10.5px;
    font-weight: 800;
    margin-left: 8px;
}

/* =====================================
   TABLE DESIGN
===================================== */

.branch-table {
    margin: 0;
    min-width: 850px;
}

.branch-table thead th {
    background: #f5f7ff;
    color: var(--bm2-muted);
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 0.65px;
    font-weight: 800;
    padding: 15px 17px;
    border: none;
    border-bottom: 1px solid #dde4ff;
    white-space: nowrap;
}

.branch-table tbody td {
    padding: 15px 17px;
    vertical-align: middle;
    color: var(--bm2-muted);
    font-size: 12px;
    border-top: 1px solid #eef2ff;
}

.branch-table tbody tr {
    transition: background 0.2s ease;
}

.branch-table tbody tr:hover {
    background: #f8faff;
}

.branch-number {
    width: 30px;
    height: 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #f3e8ff;
    color: var(--bm2-violet);
    border: 1px solid #ddd6fe;
    border-radius: 10px;
    font-size: 10.5px;
    font-weight: 800;
}

.branch-detail {
    display: flex;
    align-items: center;
    min-width: 190px;
}

.branch-avatar {
    width: 41px;
    height: 41px;
    min-width: 41px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 11px;
    border-radius: 13px;
    color: #ffffff;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    box-shadow: 0 8px 16px -6px rgba(124, 58, 237, 0.42);
    font-size: 15px;
}

.branch-name {
    color: var(--bm2-ink);
    font-weight: 800;
    font-size: 12.5px;
    margin-bottom: 3px;
}

.branch-address {
    color: var(--bm2-muted);
    font-size: 10.5px;
    max-width: 220px;
    display: block;
}

.branch-code {
    display: inline-block;
    background: #eef2ff;
    color: var(--bm2-ink);
    border: 1px solid #dde4ff;
    padding: 6px 10px;
    border-radius: 8px;
    font-size: 10.5px;
    font-weight: 800;
}

.branch-contact,
.branch-location {
    color: var(--bm2-muted);
    font-size: 11.5px;
    white-space: nowrap;
}

.branch-contact i,
.branch-location i {
    color: var(--bm2-violet);
    width: 16px;
    margin-right: 3px;
}

/* =====================================
   STATUS
===================================== */

.branch-status {
    display: inline-flex;
    align-items: center;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 800;
}

.branch-status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    margin-right: 7px;
}

.branch-active {
    background: #d1fae5;
    color: #047857;
}

.branch-active .branch-status-dot {
    background: #10b981;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.18);
}

.branch-inactive {
    background: #fce7f3;
    color: #be185d;
}

.branch-inactive .branch-status-dot {
    background: #ec4899;
}

.branch-main-badge {
    display: inline-block;
    background: linear-gradient(135deg, #13112b, #7c3aed);
    color: #ffffff;
    padding: 3px 8px;
    border-radius: 6px;
    font-size: 8.5px;
    font-weight: 800;
    margin-left: 6px;
    vertical-align: middle;
}

/* =====================================
   ACTION BUTTONS
===================================== */

.branch-action {
    width: 35px;
    height: 35px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid transparent;
    border-radius: 10px;
    text-decoration: none !important;
    margin-right: 5px;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.14);
    transition: all 0.2s ease;
    cursor: pointer;
}

.branch-action:hover {
    transform: translateY(-2px);
}

.branch-edit {
    color: #2563eb !important;
    background: #eff6ff;
    border-color: #bfdbfe;
}

.branch-edit:hover {
    color: #ffffff !important;
    background: linear-gradient(135deg, #06b6d4, #2563eb);
    border-color: transparent;
}

.branch-toggle {
    color: #7c3aed !important;
    background: #f3e8ff;
    border-color: #ddd6fe;
}

.branch-toggle:hover {
    color: #ffffff !important;
    background: linear-gradient(135deg, #7c3aed, #ec4899);
    border-color: transparent;
}

/* =====================================
   EMPTY STATE
===================================== */

.branch-empty {
    padding: 50px 15px;
    text-align: center;
}

.branch-empty-icon {
    width: 72px;
    height: 72px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 14px;
    border-radius: 22px;
    color: #ffffff;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    font-size: 26px;
    box-shadow: 0 12px 24px -8px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.branch-empty h5 {
    color: var(--bm2-ink);
    font-family: 'Manrope', sans-serif;
    font-weight: 800;
}

.branch-empty p {
    color: var(--bm2-muted);
    font-size: 12px;
}

/* =====================================
   PAGINATION & ALERTS
===================================== */

.branch-pagination {
    padding: 16px 22px;
    border-top: 1px solid #e0e7ff;
    background: #f8faff;
}

.branch-pagination .pagination {
    margin-bottom: 0;
}

.branch-pagination .page-link {
    border-radius: 10px;
    margin: 0 2px;
    color: var(--bm2-ink);
    border-color: #dde4ff;
    font-size: 11.5px;
    font-weight: 700;
    transition: all 0.2s ease;
}

.branch-pagination .page-item.active .page-link {
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border-color: transparent;
    color: #ffffff;
    box-shadow: 0 6px 14px -4px rgba(124, 58, 237, 0.45);
}

.branch-pagination .page-link:hover {
    color: var(--bm2-violet);
    background: #eef2ff;
    border-color: #c7d2fe;
}

.branch-alert {
    border-radius: 14px;
    border: none;
    background: #fce7f3;
    color: #be185d;
    font-size: 13px;
}

/* =====================================
   RESPONSIVE
===================================== */

@media(max-width: 991px) {
    .branch-hero-actions {
        justify-content: flex-start;
        margin-top: 20px;
    }
}

@media(max-width: 767px) {
    .branch-hero {
        padding: 22px 18px;
    }

    .branch-hero h3 {
        font-size: 20px;
    }

    .branch-hero-actions {
        flex-direction: column;
        align-items: stretch;
    }

    .branch-hero-btn {
        width: 100%;
        margin: 5px 0;
    }

    .branch-stat {
        min-height: 125px;
    }

    .branch-card-header {
        padding: 18px;
    }

    .branch-count-label {
        margin: 7px 0 0;
    }
}
</style>

<div class="branch-page">

    {{-- ALERTS --}}

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show branch-alert">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    {{-- HERO --}}
    <div class="branch-hero">
        <div class="branch-hero-content">
            <div class="row align-items-center">

                <div class="col-lg-7 col-md-12">
                    <div class="d-flex align-items-center">
                        <div class="branch-hero-icon mr-3">
                            <i class="fas fa-code-branch"></i>
                        </div>

                        <div>
                            <h3>Branch Management</h3>
                            <p>Manage all your shop locations from one central dashboard.</p>
                        </div>
                    </div>

                    <div class="branch-hero-info">
                        <i class="fas fa-shield-alt mr-1"></i>
                        Centralized branch administration

                        <span class="mx-2">&bull;</span>

                        <i class="fas fa-chart-line mr-1"></i>
                        Branch status overview
                    </div>
                </div>

                <div class="col-lg-5 col-md-12">
                    <div class="branch-hero-actions">

                        <a href="{{ route('branch-users.index') }}"
                           class="branch-hero-btn branch-users-btn">
                            <i class="fas fa-users mr-2"></i>
                            Manage Branch Users
                        </a>

                        <a href="{{ route('branches.create') }}"
                           class="branch-hero-btn branch-new-btn">
                            <i class="fas fa-plus mr-2"></i>
                            Add New Branch
                        </a>

                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- STATISTICS CARDS --}}
    <div class="row mb-4">

        {{-- TOTAL BRANCHES --}}
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="branch-stat stat-orange">
                <div class="branch-stat-content">
                    <div class="branch-stat-top">
                        <div>
                            <div class="branch-stat-label">Total Branches</div>
                            <div class="branch-stat-number">{{ $totalBranches }}</div>
                            <div class="branch-stat-description">Registered shop locations</div>
                        </div>

                        <div class="branch-stat-icon">
                            <i class="fas fa-code-branch"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ACTIVE BRANCHES --}}
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="branch-stat stat-blue">
                <div class="branch-stat-content">
                    <div class="branch-stat-top">
                        <div>
                            <div class="branch-stat-label">Active Branches</div>
                            <div class="branch-stat-number">{{ $activeBranches }}</div>
                            <div class="branch-stat-description">Currently active locations</div>
                        </div>

                        <div class="branch-stat-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- INACTIVE BRANCHES --}}
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="branch-stat stat-red">
                <div class="branch-stat-content">
                    <div class="branch-stat-top">
                        <div>
                            <div class="branch-stat-label">Inactive Branches</div>
                            <div class="branch-stat-number">{{ $inactiveBranches }}</div>
                            <div class="branch-stat-description">Branches currently disabled</div>
                        </div>

                        <div class="branch-stat-icon">
                            <i class="fas fa-ban"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- BRANCH TABLE --}}
    <div class="branch-main-card">

        <div class="branch-card-header">
            <div>
                <div class="branch-card-title">
                    <i class="fas fa-building mr-2"></i>
                    All Shop Branches

                    <span class="branch-count-label">
                        <i class="fas fa-layer-group mr-1"></i>
                        {{ $totalBranches }} Branches
                    </span>
                </div>

                <div class="branch-card-subtitle">
                    View, update and control your registered branch locations.
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table branch-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Branch Details</th>
                        <th>Branch Code</th>
                        <th>Contact</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($branches as $branch)

                        <tr>
                            <td>
                                <span class="branch-number">
                                    {{ $branches->firstItem() + $loop->index }}
                                </span>
                            </td>

                            <td>
                                <div class="branch-detail">
                                    <div class="branch-avatar">
                                        <i class="fas fa-store"></i>
                                    </div>

                                    <div>
                                        <div class="branch-name">
                                            {{ $branch->branch_name }}

                                            @if($branch->is_main)
                                                <span class="branch-main-badge">MAIN</span>
                                            @endif
                                        </div>

                                        <small class="branch-address">
                                            <i class="fas fa-map-marker-alt mr-1"></i>
                                            {{ $branch->address ?: 'Address not added' }}
                                        </small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="branch-code">
                                    {{ $branch->branch_code }}
                                </span>
                            </td>

                            <td>
                                <span class="branch-contact">
                                    <i class="fas fa-phone-alt"></i>
                                    {{ $branch->phone ?: 'Not added' }}
                                </span>
                            </td>

                            <td>
                                <span class="branch-location">
                                    <i class="fas fa-map-marker-alt"></i>
                                    {{ collect([$branch->city, $branch->state])->filter()->implode(', ') ?: 'Not added' }}
                                </span>
                            </td>

                            <td>
                                @if($branch->is_active)
                                    <span class="branch-status branch-active">
                                        <span class="branch-status-dot"></span>
                                        Active
                                    </span>
                                @else
                                    <span class="branch-status branch-inactive">
                                        <span class="branch-status-dot"></span>
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('branches.edit', $branch->id) }}"
                                   class="branch-action branch-edit"
                                   title="Edit Branch">
                                    <i class="fas fa-pen"></i>
                                </a>

                                @if(!$branch->is_main)
                                    <form action="{{ route('branches.toggle-status', $branch->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to change this branch status?')">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="branch-action branch-toggle"
                                                title="{{ $branch->is_active ? 'Deactivate Branch' : 'Activate Branch' }}">
                                            <i class="fas {{ $branch->is_active ? 'fa-ban' : 'fa-check' }}"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="branch-empty">
                                    <div class="branch-empty-icon">
                                        <i class="fas fa-code-branch"></i>
                                    </div>

                                    <h5>No Branches Found</h5>

                                    <p>
                                        You haven't added any branches yet.
                                        Create your first branch to get started.
                                    </p>

                                    <a href="{{ route('branches.create') }}"
                                       class="branch-hero-btn branch-new-btn">
                                        <i class="fas fa-plus mr-2"></i>
                                        Create First Branch
                                    </a>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        @if($branches->hasPages())
            <div class="branch-pagination">
                {{ $branches->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
