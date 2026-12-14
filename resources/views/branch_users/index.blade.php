@extends('layouts.app')

@section('title', 'Branch Users')
@section('page_title', 'Branch Users')
@section('page_subtitle', 'Manage branch administrators and their assigned branches')

@section('content')

<style>
    :root {
        --bu-ink: #13112b;
        --bu-muted: #5c647d;
        --bu-cyan: #06b6d4;
        --bu-violet: #7c3aed;
        --bu-magenta: #ec4899;
        --bu-emerald: #10b981;
        --bu-cobalt: #2563eb;
    }

    .bu-page {
        padding: 12px 0 35px;
        color: var(--bu-ink);
        font-family: 'DM Sans', 'Inter', sans-serif;
    }

    /* =========================
       3D STUDIO HERO BANNER
    ========================= */
    .bu-hero {
        position: relative;
        overflow: hidden;
        padding: 27px 30px;
        border-radius: 24px;
        color: #ffffff;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
        margin-bottom: 24px;
    }

    .bu-hero:before {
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

    .bu-hero:after {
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

    .bu-hero-content {
        position: relative;
        z-index: 2;
    }

    .bu-heading {
        display: flex;
        align-items: center;
    }

    .bu-icon {
        width: 58px;
        height: 58px;
        min-width: 58px;
        border-radius: 17px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #ffffff;
        font-size: 23px;
        margin-right: 16px;
        box-shadow:
            0 12px 22px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .bu-title {
        font-family: 'Manrope', sans-serif;
        font-size: 24px;
        font-weight: 800;
        letter-spacing: -0.4px;
        color: #ffffff;
        margin: 0 0 6px;
    }

    .bu-subtitle {
        color: #cbd5e1;
        margin: 0;
        font-size: 13px;
    }

    .bu-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .bu-btn {
        border-radius: 13px;
        padding: 11px 18px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.22s ease;
        cursor: pointer;
    }

    .bu-btn i {
        margin-right: 8px;
    }

    .bu-btn:hover {
        transform: translateY(-2px);
    }

    .bu-btn-primary {
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.28);
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
            inset 0 -2px 4px rgba(30, 27, 75, 0.25);
    }

    .bu-btn-primary:hover {
        color: #ffffff !important;
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .bu-btn-light {
        color: #ffffff !important;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.24);
        box-shadow: 0 8px 18px -6px rgba(0, 0, 0, 0.25);
    }

    .bu-btn-light:hover {
        color: var(--bu-ink) !important;
        background: #ffffff;
        border-color: #ffffff;
    }

    /* =========================
       3D TACTILE CLAY STAT CARDS
    ========================= */
    .bu-stats {
        margin-bottom: 24px;
    }

    .bu-stat-card {
        position: relative;
        overflow: hidden;
        border-radius: 22px;
        padding: 20px 21px;
        min-height: 138px;
        height: 100%;
        border: 1px solid rgba(255, 255, 255, 0.92);
        box-shadow:
            0 16px 32px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
            inset 0 -3px 6px rgba(148, 163, 184, 0.14);
        transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
        isolation: isolate;
    }

    .bu-stat-card:after {
        content: "";
        position: absolute;
        width: 110px;
        height: 110px;
        border-radius: 50%;
        right: -30px;
        bottom: -36px;
        background: rgba(255, 255, 255, 0.36);
        z-index: -1;
    }

    .bu-stat-card:hover {
        transform: translateY(-6px) scale(1.01);
        box-shadow:
            0 24px 40px -12px rgba(30, 27, 75, 0.20),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
            inset 0 -3px 6px rgba(148, 163, 184, 0.16);
    }

    .bu-stat-orange {
        background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
    }

    .bu-stat-blue {
        background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
    }

    .bu-stat-green {
        background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
    }

    .bu-stat-top {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 7px;
    }

    .bu-stat-label {
        color: var(--bu-muted);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.65px;
        text-transform: uppercase;
    }

    .bu-stat-icon {
        width: 43px;
        height: 43px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.45);
        font-size: 17px;
    }

    .bu-stat-orange .bu-stat-icon {
        background: linear-gradient(145deg, #06b6d4, #2563eb);
        box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.55), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .bu-stat-blue .bu-stat-icon {
        background: linear-gradient(145deg, #7c3aed, #ec4899);
        box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .bu-stat-green .bu-stat-icon {
        background: linear-gradient(145deg, #10b981, #059669);
        box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .bu-stat-number {
        position: relative;
        z-index: 2;
        color: var(--bu-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 27px;
        line-height: 1.15;
        letter-spacing: -0.5px;
        font-weight: 800;
        margin: 4px 0 6px;
    }

    .bu-stat-description {
        position: relative;
        z-index: 2;
        color: var(--bu-muted);
        font-size: 10.5px;
        font-weight: 600;
        margin: 0;
    }

    /* =========================
       TABLE CARD
    ========================= */
    .bu-table-card {
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        overflow: hidden;
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    }

    .bu-table-header {
        padding: 21px 24px;
        border-bottom: 1px solid #e0e7ff;
        background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
    }

    .bu-table-header h5 {
        font-family: 'Manrope', sans-serif;
        font-size: 16.5px;
        font-weight: 800;
        color: var(--bu-ink);
        margin: 0;
    }

    .bu-table-header h5 i {
        color: var(--bu-violet);
    }

    .bu-table-header p {
        color: var(--bu-muted);
        font-size: 11.5px;
        margin: 5px 0 0;
    }

    .bu-count-badge {
        display: inline-flex;
        align-items: center;
        padding: 7px 13px;
        border-radius: 30px;
        background: #ede9fe;
        color: var(--bu-violet);
        font-size: 11px;
        font-weight: 800;
        border: 1px solid #ddd6fe;
    }

    .bu-table {
        margin: 0;
        min-width: 950px;
    }

    .bu-table thead th {
        background: #f5f7ff;
        color: var(--bu-muted);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.65px;
        padding: 15px 17px;
        border: none;
        border-bottom: 1px solid #dde4ff;
        white-space: nowrap;
    }

    .bu-table tbody td {
        padding: 15px 17px;
        vertical-align: middle;
        border-top: 1px solid #eef2ff;
        color: var(--bu-muted);
        font-size: 12px;
    }

    .bu-table tbody tr {
        transition: background 0.2s ease;
    }

    .bu-table tbody tr:hover {
        background: #f8faff;
    }

    .bu-user {
        display: flex;
        align-items: center;
        min-width: 175px;
    }

    .bu-avatar {
        width: 41px;
        height: 41px;
        border-radius: 13px;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-weight: 800;
        font-size: 15px;
        flex-shrink: 0;
        margin-right: 11px;
        box-shadow: 0 8px 16px -6px rgba(124, 58, 237, 0.42);
    }

    .bu-user-name {
        color: var(--bu-ink);
        font-weight: 800;
        font-size: 12.5px;
        margin-bottom: 3px;
    }

    .bu-user-role {
        color: var(--bu-muted);
        font-size: 10.5px;
    }

    .bu-branch {
        display: inline-flex;
        align-items: center;
        background: #eef2ff;
        color: var(--bu-ink);
        padding: 6px 11px;
        border-radius: 8px;
        font-size: 10.5px;
        font-weight: 800;
        white-space: nowrap;
        border: 1px solid #dde4ff;
    }

    .bu-branch i {
        margin-right: 6px;
        color: var(--bu-violet);
    }

    .bu-username {
        font-weight: 800;
        color: var(--bu-ink);
    }

    .bu-email {
        color: var(--bu-muted);
        word-break: break-word;
    }

    .bu-edit {
        background: #eff6ff;
        color: #2563eb !important;
        border: 1px solid #bfdbfe;
        border-radius: 10px;
        padding: 8px 12px;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        box-shadow: 0 5px 12px -4px rgba(37, 99, 235, 0.14);
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .bu-edit i {
        margin-right: 6px;
    }

    .bu-edit:hover {
        background: linear-gradient(135deg, #06b6d4, #2563eb);
        color: #ffffff !important;
        border-color: transparent;
        transform: translateY(-2px);
    }

    /* =========================
       ACTIVE / DEACTIVATED STATUS
    ========================= */
    .bu-status {
        display: inline-flex;
        align-items: center;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .bu-status i {
        margin-right: 6px;
    }

    .bu-status-active {
        background: #d1fae5;
        color: #047857;
    }

    .bu-status-inactive {
        background: #fce7f3;
        color: #be185d;
    }

    .bu-toggle {
        border-radius: 9px;
        padding: 7px 11px;
        font-size: 10px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
        margin-top: 7px;
        white-space: nowrap;
    }

    .bu-toggle i {
        margin-right: 5px;
    }

    .bu-toggle:hover {
        transform: translateY(-2px);
    }

    .bu-toggle-active {
        color: #be185d;
        background: #fdf2f8;
        border: 1px solid #fbcfe8;
    }

    .bu-toggle-active:hover {
        color: #ffffff;
        background: linear-gradient(135deg, #ec4899, #be185d);
        border-color: transparent;
    }

    .bu-toggle-inactive {
        color: #047857;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
    }

    .bu-toggle-inactive:hover {
        color: #ffffff;
        background: linear-gradient(135deg, #10b981, #059669);
        border-color: transparent;
    }

    .bu-action-group {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        min-width: 115px;
    }

    .bu-action-group form {
        margin: 0;
    }

    /* =========================
       EMPTY STATE
    ========================= */
    .bu-empty {
        padding: 55px 20px;
        text-align: center;
    }

    .bu-empty-icon {
        width: 72px;
        height: 72px;
        border-radius: 22px;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
        margin: 0 auto 16px;
        box-shadow: 0 12px 24px -8px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .bu-empty h5 {
        color: var(--bu-ink);
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        margin-bottom: 7px;
        font-size: 16px;
    }

    .bu-empty p {
        color: var(--bu-muted);
        font-size: 12px;
        margin-bottom: 18px;
    }

    /* =========================
       ALERTS & PAGINATION
    ========================= */
    .bu-alert {
        border-radius: 14px;
        border: none;
        background: #fce7f3;
        color: #be185d;
        padding: 13px 17px;
        margin-bottom: 18px;
        font-size: 12.5px;
    }

    .bu-pagination {
        padding: 17px 22px;
        border-top: 1px solid #e0e7ff;
        background: #f8faff;
    }

    .bu-pagination nav {
        margin: 0;
    }

    .bu-pagination .pagination {
        margin-bottom: 0;
    }

    .bu-pagination .page-link {
        color: var(--bu-ink);
        border-color: #dde4ff;
        font-size: 11.5px;
        font-weight: 700;
        border-radius: 10px;
        margin: 0 2px;
        transition: all 0.2s ease;
    }

    .bu-pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border-color: transparent;
        color: #ffffff;
        box-shadow: 0 6px 14px -4px rgba(124, 58, 237, 0.45);
    }

    .bu-pagination .page-link:hover {
        background: #eef2ff;
        border-color: #c7d2fe;
        color: var(--bu-violet);
    }

    /* =========================
       RESPONSIVE
    ========================= */
    @media(max-width: 767px) {
        .bu-hero {
            padding: 22px 18px;
        }

        .bu-title {
            font-size: 19px;
        }

        .bu-icon {
            width: 49px;
            height: 49px;
            min-width: 49px;
            font-size: 20px;
            margin-right: 12px;
        }

        .bu-hero-actions {
            margin-top: 18px;
        }

        .bu-actions {
            justify-content: flex-start;
            width: 100%;
        }

        .bu-actions .bu-btn {
            flex: 1;
        }

        .bu-stat-card {
            min-height: 125px;
        }

        .bu-table-header {
            padding: 18px;
        }

        .bu-pagination {
            overflow-x: auto;
        }
    }

    @media(max-width: 480px) {
        .bu-heading {
            align-items: flex-start;
        }

        .bu-actions {
            flex-direction: column;
        }

        .bu-actions .bu-btn {
            width: 100%;
        }

        .bu-table-header {
            gap: 12px;
        }
    }
</style>

<div class="bu-page">

    @if(session('error'))
        <div class="alert alert-danger bu-alert">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- HERO BANNER --}}
    <div class="bu-hero">
        <div class="bu-hero-content">
            <div class="row align-items-center">

                <div class="col-md-8">
                    <div class="bu-heading">
                        <div class="bu-icon">
                            <i class="fas fa-users-cog"></i>
                        </div>

                        <div>
                            <h3 class="bu-title">Branch User Management</h3>
                            <p class="bu-subtitle">
                                Create and manage administrator accounts for your branches.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 bu-hero-actions">
                    <div class="bu-actions">

                        <a href="{{ route('branches.index') }}" class="bu-btn bu-btn-light">
                            <i class="fas fa-arrow-left"></i>
                            Back to Branches
                        </a>

                        <a href="{{ route('branch-users.create') }}" class="bu-btn bu-btn-primary">
                            <i class="fas fa-user-plus"></i>
                            Add New User
                        </a>

                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- STATISTICS CARDS --}}
    <div class="row bu-stats">

        {{-- Total Users --}}
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="bu-stat-card bu-stat-orange">

                <div class="bu-stat-top">
                    <span class="bu-stat-label">Total Branch Users</span>

                    <div class="bu-stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                </div>

                <h3 class="bu-stat-number">{{ $totalUsers }}</h3>

                <p class="bu-stat-description">
                    Administrator accounts under your shop
                </p>

            </div>
        </div>

        {{-- Total Branches --}}
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="bu-stat-card bu-stat-blue">

                <div class="bu-stat-top">
                    <span class="bu-stat-label">Total Branches</span>

                    <div class="bu-stat-icon">
                        <i class="fas fa-code-branch"></i>
                    </div>
                </div>

                <h3 class="bu-stat-number">{{ $totalBranches }}</h3>

                <p class="bu-stat-description">
                    Registered shop locations
                </p>

            </div>
        </div>

        {{-- User Management --}}
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="bu-stat-card bu-stat-green">

                <div class="bu-stat-top">
                    <span class="bu-stat-label">User Management</span>

                    <div class="bu-stat-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                </div>

                <h3 class="bu-stat-number">Active</h3>

                <p class="bu-stat-description">
                    Manage branch administrator access
                </p>

            </div>
        </div>

    </div>

    {{-- BRANCH USERS TABLE --}}
    <div class="bu-table-card">

        <div class="bu-table-header">

            <div>
                <h5>
                    <i class="fas fa-user-shield mr-2"></i>
                    Branch Administrators
                </h5>

                <p>
                    All branch administrator accounts under your shop.
                </p>
            </div>

            <span class="bu-count-badge">
                <i class="fas fa-users mr-2"></i>
                {{ $users->total() }} Users
            </span>

        </div>

        @if($users->count())

            <div class="table-responsive">

                <table class="table bu-table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User Details</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Assigned Branch</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($users as $index => $user)

                            <tr>

                                <td>
                                    {{ $users->firstItem() + $index }}
                                </td>

                                <td>
                                    <div class="bu-user">

                                        <div class="bu-avatar">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>

                                        <div>
                                            <div class="bu-user-name">
                                                {{ $user->name }}
                                            </div>

                                            <div class="bu-user-role">
                                                Branch Administrator
                                            </div>
                                        </div>

                                    </div>
                                </td>

                                <td>
                                    <span class="bu-username">
                                        {{ $user->username }}
                                    </span>
                                </td>

                                <td>
                                    <span class="bu-email">
                                        {{ $user->email ?? 'Not Provided' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="bu-branch">
                                        <i class="fas fa-code-branch"></i>
                                        {{ $user->branch?->branch_name ?? 'Not Assigned' }}
                                    </span>
                                </td>

                                {{-- ACTIVE / DEACTIVATED STATUS --}}
                                <td>
                                    @if($user->is_active)
                                        <span class="bu-status bu-status-active">
                                            <i class="fas fa-check-circle"></i>
                                            Active
                                        </span>
                                    @else
                                        <span class="bu-status bu-status-inactive">
                                            <i class="fas fa-times-circle"></i>
                                            Deactivated
                                        </span>
                                    @endif
                                </td>

                                {{-- EDIT / ACTIVATE / DEACTIVATE ACTIONS --}}
                                <td>
                                    <div class="bu-action-group">

                                        <a href="{{ route('branch-users.edit', $user->id) }}"
                                           class="bu-edit">
                                            <i class="fas fa-edit"></i>
                                            Edit User
                                        </a>

                                        <form action="{{ route('branch-users.status', $user->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('{{ $user->is_active ? 'Are you sure you want to deactivate this branch user?' : 'Are you sure you want to activate this branch user?' }}');">

                                            @csrf
                                            @method('PATCH')

                                            @if($user->is_active)
                                                <button type="submit"
                                                        class="bu-toggle bu-toggle-active">
                                                    <i class="fas fa-user-slash"></i>
                                                    Deactivate
                                                </button>
                                            @else
                                                <button type="submit"
                                                        class="bu-toggle bu-toggle-inactive">
                                                    <i class="fas fa-user-check"></i>
                                                    Activate
                                                </button>
                                            @endif

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="bu-pagination">
                {{ $users->links() }}
            </div>

        @else

            {{-- EMPTY STATE --}}
            <div class="bu-empty">

                <div class="bu-empty-icon">
                    <i class="fas fa-user-plus"></i>
                </div>

                <h5>No Branch Users Found</h5>

                <p>
                    You have not created any branch administrator accounts yet.
                </p>

                <a href="{{ route('branch-users.create') }}"
                   class="bu-btn bu-btn-primary">
                    <i class="fas fa-plus"></i>
                    Create First Branch User
                </a>

            </div>

        @endif

    </div>

</div>

@endsection