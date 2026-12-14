@extends('layouts.app')

@section('title', 'Physical Stock Verification')
@section('page_title', 'Physical Stock Verification')
@section('page_subtitle', 'Manage physical inventory counts and stock variances')

@section('content')

<div class="container-fluid py-4 stock-page">

    @php
        $lowStockCount = \App\Models\Inventory::whereColumn(
            'quantity', '<=', 'minimum_stock'
        )->where('minimum_stock', '>', 0)->count();

        $pending = $counts->where('status', 'pending')->count();
        $approved = $counts->where('status', 'approved')->count();
        $rejected = $counts->where('status', 'rejected')->count();
    @endphp

    <style>
        :root {
            --psv-ink: #13112b;
            --psv-muted: #5c647d;
            --psv-cyan: #06b6d4;
            --psv-violet: #7c3aed;
            --psv-magenta: #ec4899;
            --psv-emerald: #10b981;
            --psv-cobalt: #2563eb;
        }

        .stock-page {
            color: var(--psv-ink);
            font-family: 'DM Sans', 'Manrope', sans-serif;
            padding-bottom: 30px;
        }

        /* =========================
           3D STUDIO HEADER BANNER
        ========================= */
        .stock-header {
            position: relative;
            overflow: hidden;
            padding: 28px 30px;
            margin-bottom: 25px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 24px;
            background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
            box-shadow:
                0 20px 38px -12px rgba(19, 17, 43, 0.34),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
            color: #ffffff;
        }

        .stock-header:before {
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

        .stock-header:after {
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

        .stock-header-content {
            position: relative;
            z-index: 2;
        }

        .stock-title-icon {
            width: 60px;
            height: 60px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 17px;
            border: 1px solid rgba(255, 255, 255, 0.35);
            border-radius: 18px;
            color: #ffffff;
            background: linear-gradient(145deg, #06b6d4, #7c3aed);
            box-shadow:
                0 12px 22px -6px rgba(124, 58, 237, 0.55),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
            font-size: 23px;
        }

        .stock-title {
            margin: 0 0 7px;
            color: #ffffff;
            font-family: 'Manrope', sans-serif;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -0.4px;
        }

        .stock-subtitle {
            margin: 0;
            color: #cbd5e1;
            font-size: 12.5px;
        }

        /* Header Buttons */
        .stock-btn {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 43px;
            padding: 10px 18px;
            border-radius: 13px;
            font-size: 11.5px;
            font-weight: 800;
            transition: all 0.22s ease;
        }

        .stock-btn-primary {
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #ffffff;
            background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
            box-shadow:
                0 10px 20px -6px rgba(37, 99, 235, 0.50),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
                inset 0 -2px 4px rgba(30, 27, 75, 0.25);
        }

        .stock-btn-primary:hover {
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow:
                0 14px 26px -6px rgba(124, 58, 237, 0.62),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
            text-decoration: none;
        }

        .stock-btn-danger {
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #ffffff;
            background: rgba(255, 255, 255, 0.12);
            box-shadow: 0 8px 18px -6px rgba(0, 0, 0, 0.25);
        }

        .stock-btn-danger:hover {
            border-color: #ffffff;
            color: var(--psv-ink);
            background: #ffffff;
            transform: translateY(-2px);
            text-decoration: none;
        }

        .stock-low-badge {
            position: absolute;
            top: -9px;
            right: -8px;
            min-width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 5px;
            border: 2px solid #1e1b4b;
            border-radius: 50px;
            color: #ffffff;
            background: linear-gradient(145deg, #ec4899, #be185d);
            box-shadow: 0 6px 14px -4px rgba(236, 72, 153, 0.55);
            font-size: 10px;
            font-weight: 800;
        }

        /* =========================
           3D TACTILE CLAY STAT CARDS
        ========================= */
        .stock-stat {
            position: relative;
            overflow: hidden;
            height: 100%;
            min-height: 155px;
            padding: 21px 22px;
            border: 1px solid rgba(255, 255, 255, 0.92);
            border-radius: 22px;
            background: linear-gradient(145deg, var(--stat-bg-start), var(--stat-bg-end));
            box-shadow:
                0 16px 32px -12px rgba(30, 27, 75, 0.14),
                inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
                inset 0 -3px 6px rgba(148, 163, 184, 0.14);
            transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
            isolation: isolate;
        }

        .stock-stat:hover {
            transform: translateY(-6px) scale(1.01);
            box-shadow:
                0 24px 40px -12px rgba(30, 27, 75, 0.20),
                inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
                inset 0 -3px 6px rgba(148, 163, 184, 0.16);
        }

        .stock-stat:after {
            content: "";
            position: absolute;
            z-index: -1;
            width: 110px;
            height: 110px;
            right: -30px;
            bottom: -36px;
            background: rgba(255, 255, 255, 0.36);
            border-radius: 50%;
            pointer-events: none;
        }

        .stock-stat-top {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .stock-stat-label {
            color: var(--psv-muted);
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.65px;
        }

        .stock-stat-icon {
            width: 46px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, 0.45);
            border-radius: 14px;
            color: #ffffff;
            font-size: 18px;
        }

        .stock-stat-number {
            position: relative;
            z-index: 1;
            margin: 14px 0 0;
            color: var(--psv-ink);
            font-family: 'Manrope', sans-serif;
            font-size: 32px;
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.5px;
        }

        .stock-stat-note {
            position: relative;
            z-index: 1;
            margin-top: 8px;
            color: var(--psv-muted);
            font-size: 11px;
            font-weight: 600;
        }

        .stat-pending {
            --stat-bg-start: #ffffff;
            --stat-bg-end: #e0f7fa;
        }

        .stat-pending .stock-stat-icon {
            background: linear-gradient(145deg, #06b6d4, #2563eb);
            box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.55), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        }

        .stat-approved {
            --stat-bg-start: #ffffff;
            --stat-bg-end: #d1fae5;
        }

        .stat-approved .stock-stat-icon {
            background: linear-gradient(145deg, #10b981, #059669);
            box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        }

        .stat-rejected {
            --stat-bg-start: #ffffff;
            --stat-bg-end: #fce7f3;
        }

        .stat-rejected .stock-stat-icon {
            background: linear-gradient(145deg, #ec4899, #be185d);
            box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        }

        /* Alerts */
        .stock-alert {
            border: none;
            border-radius: 15px;
            padding: 14px 18px;
            box-shadow: 0 6px 16px -6px rgba(236, 72, 153, 0.25);
            font-size: 12.5px;
        }

        .stock-alert-success {
            color: #047857;
            background: #d1fae5;
        }

        .stock-alert-danger {
            color: #be185d;
            background: #fce7f3;
        }

        /* History Card */
        .stock-history-card {
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.92);
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.94);
            box-shadow:
                0 16px 34px -12px rgba(30, 27, 75, 0.14),
                inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        }

        .stock-history-header {
            padding: 21px 24px;
            border-bottom: 1px solid #e0e7ff;
            background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
        }

        .stock-history-icon {
            width: 45px;
            height: 45px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 13px;
            border: 1px solid rgba(255, 255, 255, 0.45);
            border-radius: 14px;
            color: #ffffff;
            background: linear-gradient(145deg, #06b6d4, #7c3aed);
            box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
            font-size: 18px;
        }

        .stock-history-header h5 {
            margin: 0 0 4px;
            color: var(--psv-ink);
            font-family: 'Manrope', sans-serif;
            font-size: 15.5px;
            font-weight: 800;
        }

        .stock-history-header small {
            color: var(--psv-muted);
            font-size: 11px;
        }

        .stock-record-badge {
            display: inline-flex;
            align-items: center;
            padding: 9px 14px;
            border: 1px solid #ddd6fe;
            border-radius: 12px;
            color: var(--psv-violet);
            background: #f5f7ff;
            font-size: 11px;
            font-weight: 800;
        }

        /* Table */
        .stock-table {
            min-width: 850px;
            margin-bottom: 0;
        }

        .stock-table thead th {
            padding: 15px 18px;
            border-top: none;
            border-bottom: 1px solid #dde4ff;
            color: var(--psv-muted);
            background: #f5f7ff;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.65px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .stock-table tbody td {
            padding: 16px 18px;
            border-top: none;
            border-bottom: 1px solid #eef2ff;
            color: var(--psv-muted);
            vertical-align: middle;
            font-size: 12px;
        }

        .stock-table tbody tr {
            transition: background 0.18s ease;
        }

        .stock-table tbody tr:hover {
            background: #f8faff;
        }

        .stock-table tbody tr:last-child td {
            border-bottom: none;
        }

        .stock-count-number {
            color: var(--psv-violet);
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .stock-product-badge {
            display: inline-flex;
            align-items: center;
            padding: 7px 11px;
            border: 1px solid #ddd6fe;
            border-radius: 10px;
            color: var(--psv-ink);
            background: #f5f7ff;
            font-size: 10.5px;
            font-weight: 800;
            white-space: nowrap;
        }

        .stock-product-badge i {
            color: var(--psv-cyan);
        }

        .stock-user-icon {
            width: 29px;
            height: 29px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 7px;
            border-radius: 10px;
            color: var(--psv-violet);
            background: #ede9fe;
            font-size: 11px;
        }

        .stock-status {
            display: inline-flex;
            align-items: center;
            padding: 7px 11px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .stock-status i {
            margin-right: 5px;
        }

        .stock-status-pending {
            color: #b45309;
            background: #fef3c7;
        }

        .stock-status-approved {
            color: #047857;
            background: #d1fae5;
        }

        .stock-status-rejected {
            color: #be185d;
            background: #fce7f3;
        }

        .stock-view-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 13px;
            border: 1px solid #dde4ff;
            border-radius: 10px;
            color: var(--psv-ink);
            background: linear-gradient(145deg, #ffffff, #f8faff);
            box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.10);
            font-size: 10.5px;
            font-weight: 800;
            white-space: nowrap;
            transition: all 0.2s ease;
        }

        .stock-view-btn:hover {
            border-color: transparent;
            color: #ffffff;
            background: linear-gradient(135deg, #06b6d4, #7c3aed);
            text-decoration: none;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px -5px rgba(124, 58, 237, 0.45);
        }

        /* Empty State */
        .stock-empty {
            padding: 55px 20px !important;
            text-align: center;
        }

        .stock-empty-icon {
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            border: 1px solid rgba(255, 255, 255, 0.45);
            border-radius: 22px;
            color: #ffffff;
            background: linear-gradient(135deg, #06b6d4, #7c3aed);
            box-shadow: 0 12px 24px -8px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
            font-size: 27px;
        }

        .stock-empty h6 {
            color: var(--psv-ink);
            font-family: 'Manrope', sans-serif;
            font-size: 15px;
            font-weight: 800;
        }

        .stock-empty p {
            color: var(--psv-muted);
            font-size: 11.5px;
        }

        /* Pagination */
        .stock-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            padding: 17px 23px;
            border-top: 1px solid #e0e7ff;
            background: #f8faff;
        }

        .stock-footer small {
            color: var(--psv-muted);
            font-size: 11px;
            font-weight: 600;
        }

        .stock-footer .pagination {
            margin: 0;
        }

        .stock-footer .page-link {
            margin: 0 3px;
            border: 1px solid #dde4ff;
            border-radius: 10px !important;
            color: var(--psv-ink);
            font-size: 11.5px;
            font-weight: 700;
            transition: all 0.2s ease;
        }

        .stock-footer .page-link:hover {
            border-color: #c7d2fe;
            color: var(--psv-violet);
            background: #eef2ff;
        }

        .stock-footer .page-item.active .page-link {
            border-color: transparent;
            color: #ffffff;
            background: linear-gradient(135deg, #06b6d4, #7c3aed);
            box-shadow: 0 6px 14px -4px rgba(124, 58, 237, 0.45);
        }

        @media(max-width: 767px) {
            .stock-page {
                padding: 15px 5px 25px;
            }

            .stock-header {
                padding: 20px;
                border-radius: 20px;
            }

            .stock-header-content {
                display: block !important;
            }

            .stock-title {
                font-size: 19px;
            }

            .stock-title-icon {
                width: 48px;
                height: 48px;
                margin-right: 12px;
                border-radius: 14px;
                font-size: 19px;
            }

            .stock-header-actions {
                margin-top: 18px;
            }

            .stock-header-actions .stock-btn {
                margin-bottom: 8px;
            }

            .stock-stat {
                min-height: 135px;
                padding: 18px;
            }

            .stock-stat-number {
                font-size: 28px;
            }

            .stock-history-header {
                padding: 17px;
            }

            .stock-history-header .stock-record-badge {
                margin-top: 12px;
            }

            .stock-footer {
                display: block;
                padding: 16px;
            }

            .stock-footer .pagination {
                margin-top: 12px;
            }
        }
    </style>

    {{-- 3D STUDIO HEADER --}}
    <div class="stock-header">

        <div class="stock-header-content d-flex justify-content-between align-items-center flex-wrap">

            <div class="d-flex align-items-center">

                <div class="stock-title-icon">
                    <i class="fas fa-clipboard-check"></i>
                </div>

                <div>
                    <h3 class="stock-title">Physical Stock Verification</h3>
                    <p class="stock-subtitle">
                        Manage physical inventory counts and stock variances.
                    </p>
                </div>

            </div>

            <div class="stock-header-actions">

                <a href="{{ route('low-stock.index') }}"
                   class="btn stock-btn stock-btn-danger mr-2">

                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Low Stock Alerts

                    @if($lowStockCount > 0)
                        <span class="stock-low-badge">
                            {{ $lowStockCount > 99 ? '99+' : $lowStockCount }}
                        </span>
                    @endif

                </a>

                <a href="{{ route('stock-counts.create') }}"
                   class="btn stock-btn stock-btn-primary">

                    <i class="fas fa-plus mr-2"></i>
                    New Stock Count

                </a>

            </div>

        </div>

    </div>

    {{-- FLASH MESSAGES --}}

    @if(session('error'))
        <div class="alert stock-alert stock-alert-danger alert-dismissible fade show">

            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>

        </div>
    @endif

    @if($errors->any())
        <div class="alert stock-alert stock-alert-danger">

            <strong>Please correct the following errors:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    {{-- 3D TACTILE STATISTICS --}}
    <div class="row mb-4">

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="stock-stat stat-pending">

                <div class="stock-stat-top">
                    <span class="stock-stat-label">Pending Counts</span>

                    <div class="stock-stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>

                <h3 class="stock-stat-number">{{ $pending }}</h3>

                <div class="stock-stat-note">
                    <i class="fas fa-hourglass-half mr-1"></i>
                    Awaiting verification approval
                </div>

            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="stock-stat stat-approved">

                <div class="stock-stat-top">
                    <span class="stock-stat-label">Approved Counts</span>

                    <div class="stock-stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>

                <h3 class="stock-stat-number">{{ $approved }}</h3>

                <div class="stock-stat-note">
                    <i class="fas fa-check mr-1"></i>
                    Successfully verified records
                </div>

            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="stock-stat stat-rejected">

                <div class="stock-stat-top">
                    <span class="stock-stat-label">Rejected Counts</span>

                    <div class="stock-stat-icon">
                        <i class="fas fa-times-circle"></i>
                    </div>
                </div>

                <h3 class="stock-stat-number">{{ $rejected }}</h3>

                <div class="stock-stat-note">
                    <i class="fas fa-exclamation-circle mr-1"></i>
                    Records requiring correction
                </div>

            </div>
        </div>

    </div>

    {{-- STOCK COUNT HISTORY --}}
    <div class="stock-history-card">

        <div class="stock-history-header">

            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <div class="d-flex align-items-center">

                    <div class="stock-history-icon">
                        <i class="fas fa-history"></i>
                    </div>

                    <div>
                        <h5>Stock Count History</h5>

                        <small>
                            Review and manage physical inventory verification records.
                        </small>
                    </div>

                </div>

                <span class="stock-record-badge">
                    <i class="fas fa-database mr-2"></i>
                    Total Records: {{ $counts->total() }}
                </span>

            </div>

        </div>

        <div class="table-responsive">

            <table class="table stock-table">

                <thead>
                    <tr>
                        <th>Count Number</th>
                        <th>Date</th>
                        <th>Products</th>
                        <th>Created By</th>
                        <th>Status</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($counts as $count)

                    <tr>

                        <td>
                            <span class="stock-count-number">
                                {{ $count->count_number }}
                            </span>
                        </td>

                        <td>
                            <i class="far fa-calendar-alt text-muted mr-2"></i>
                            {{ $count->count_date?->format('d M Y') ?? 'N/A' }}
                        </td>

                        <td>
                            <span class="stock-product-badge">
                                <i class="fas fa-boxes mr-1"></i>
                                {{ $count->items_count }} Products
                            </span>
                        </td>

                        <td>
                            <span class="stock-user-icon">
                                <i class="fas fa-user"></i>
                            </span>

                            {{ $count->creator?->name ?? 'N/A' }}
                        </td>

                        <td>

                            <span class="stock-status
                                {{ $count->status === 'approved'
                                    ? 'stock-status-approved'
                                    : ($count->status === 'rejected'
                                        ? 'stock-status-rejected'
                                        : 'stock-status-pending') }}">

                                @if($count->status === 'approved')
                                    <i class="fas fa-check-circle"></i>
                                @elseif($count->status === 'rejected')
                                    <i class="fas fa-times-circle"></i>
                                @else
                                    <i class="fas fa-clock"></i>
                                @endif

                                {{ ucfirst($count->status) }}

                            </span>

                        </td>

                        <td class="text-right">

                            <a href="{{ route('stock-counts.show', $count->id) }}"
                               class="btn stock-view-btn">

                                <i class="fas fa-eye mr-1"></i>
                                View / Enter Count

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="stock-empty">

                            <div class="stock-empty-icon">
                                <i class="fas fa-clipboard-list"></i>
                            </div>

                            <h6>No Stock Counts Found</h6>

                            <p class="mb-3">
                                Create your first physical stock count.
                            </p>

                            <a href="{{ route('stock-counts.create') }}"
                               class="btn stock-btn stock-btn-primary">

                                <i class="fas fa-plus mr-2"></i>
                                Create Stock Count

                            </a>

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($counts->hasPages())

            <div class="stock-footer">

                <small>
                    Showing {{ $counts->firstItem() }} to {{ $counts->lastItem() }}
                    of {{ $counts->total() }} records
                </small>

                {{ $counts->links('pagination::bootstrap-4') }}

            </div>

        @endif

    </div>

</div>

@endsection