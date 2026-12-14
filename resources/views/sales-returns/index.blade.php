@extends('layouts.app')

@section('title', 'Sales Return History')
@section('page_title', 'Sales Return Management')
@section('page_subtitle', 'Manage and track customer sales returns')

@section('content')

<style>
    .return-page {
        --srh-ink: #13112b;
        --srh-muted: #5c647d;
        --srh-cyan: #06b6d4;
        --srh-violet: #7c3aed;
        --srh-magenta: #ec4899;
        --srh-emerald: #10b981;
        --srh-cobalt: #2563eb;
        color: var(--srh-ink);
        font-family: 'DM Sans', 'Manrope', sans-serif;
        padding-bottom: 26px;
    }

    .return-page * {
        box-sizing: border-box;
    }

    /* =========================
       3D TACTILE STUDIO HERO
    ========================== */
    .return-page .top-card {
        position: relative;
        overflow: hidden;
        padding: 28px 30px;
        margin-bottom: 23px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        flex-wrap: wrap;
        border-radius: 24px;
        color: #fff;
        border: 1px solid rgba(255, 255, 255, 0.14);
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    }

    .return-page .top-card:before {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        right: 115px;
        top: -120px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
        pointer-events: none;
    }

    .return-page .top-card:after {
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

    .return-page .header-info {
        display: flex;
        align-items: center;
        gap: 16px;
        position: relative;
        z-index: 2;
    }

    .return-page .header-icon {
        width: 58px;
        height: 58px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 18px;
        color: #fff;
        font-size: 22px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.35);
        box-shadow:
            0 12px 24px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .return-page .top-card h5 {
        font-family: 'Manrope', sans-serif;
        font-size: 23px;
        font-weight: 800;
        color: #fff;
        margin: 0 0 6px;
        letter-spacing: -0.35px;
    }

    .return-page .top-card p {
        color: #cbd5e1;
        margin: 0;
        font-size: 12.5px;
    }

    /* =========================
       BUTTONS
    ========================== */
    .return-page .btn-primary-custom {
        position: relative;
        z-index: 2;
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        border: 1px solid rgba(255, 255, 255, 0.28);
        color: #fff;
        padding: 11px 19px;
        border-radius: 13px;
        font-size: 12.5px;
        font-weight: 800;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
            inset 0 -2px 4px rgba(30, 27, 75, 0.25);
        transition: all 0.22s ease;
    }

    .return-page .btn-primary-custom:hover {
        color: #fff;
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    /* =========================
       3D TACTILE CLAY KPI CARDS
    ========================== */
    .return-page .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 17px;
        margin-bottom: 23px;
    }

    .return-page .kpi-card {
        position: relative;
        min-height: 142px;
        padding: 20px;
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 22px;
        overflow: hidden;
        box-shadow:
            0 16px 32px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
            inset 0 -3px 6px rgba(148, 163, 184, 0.14);
        transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
        isolation: isolate;
    }

    .return-page .kpi-card:after {
        content: "";
        position: absolute;
        z-index: -1;
        width: 105px;
        height: 105px;
        right: -30px;
        bottom: -34px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.36);
        pointer-events: none;
    }

    .return-page .kpi-card:hover {
        transform: translateY(-6px) scale(1.01);
        box-shadow:
            0 24px 40px -12px rgba(30, 27, 75, 0.20),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
            inset 0 -3px 6px rgba(148, 163, 184, 0.16);
    }

    .return-page .orange-card {
        background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
    }

    .return-page .red-card {
        background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
    }

    .return-page .teal-card {
        background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
    }

    .return-page .blue-card {
        background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
    }

    .return-page .kpi-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: relative;
        z-index: 2;
    }

    .return-page .kpi-icon {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255, 255, 255, 0.45);
        border-radius: 14px;
        font-size: 16px;
        color: #ffffff;
    }

    .return-page .icon-orange {
        background: linear-gradient(145deg, #7c3aed, #ec4899);
        box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .return-page .icon-red {
        background: linear-gradient(145deg, #ec4899, #be185d);
        box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .return-page .icon-teal {
        background: linear-gradient(145deg, #10b981, #059669);
        box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .return-page .icon-blue {
        background: linear-gradient(145deg, #06b6d4, #2563eb);
        box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.55), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .return-page .kpi-label {
        color: var(--srh-muted);
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.7px;
        text-transform: uppercase;
    }

    .return-page .kpi-value {
        position: relative;
        z-index: 2;
        margin-top: 12px;
        color: var(--srh-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 27px;
        font-weight: 800;
        letter-spacing: -0.4px;
        line-height: 1.2;
    }

    .return-page .kpi-note {
        position: relative;
        z-index: 2;
        margin-top: 5px;
        color: var(--srh-muted);
        font-size: 10.5px;
        font-weight: 500;
    }

    /* =========================
       MAIN CARDS
    ========================== */
    .return-page .main-card {
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        overflow: hidden;
        transition: box-shadow 0.24s ease;
    }

    .return-page .main-card:hover {
        box-shadow:
            0 20px 38px -12px rgba(30, 27, 75, 0.18),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
    }

    /* =========================
       FILTER CARD
    ========================== */
    .return-page .filter-card {
        padding: 22px 24px;
        margin-bottom: 22px;
    }

    .return-page .section-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 19px;
        padding-bottom: 14px;
        border-bottom: 1px solid #e0e7ff;
    }

    .return-page .section-heading-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        color: #ffffff;
        border-radius: 13px;
        border: 1px solid rgba(255, 255, 255, 0.45);
        box-shadow: 0 8px 16px -6px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .return-page .section-heading h6 {
        font-family: 'Manrope', sans-serif;
        font-size: 15px;
        font-weight: 800;
        margin: 0;
        color: var(--srh-ink);
    }

    .return-page .form-label {
        font-size: 11.5px;
        font-weight: 800;
        color: var(--srh-ink);
        margin-bottom: 8px;
    }

    .return-page .form-control,
    .return-page .form-select {
        min-height: 44px;
        border: 1px solid #dde4ff;
        border-radius: 12px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--srh-ink);
        background-color: #ffffff;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
        transition: all 0.2s ease;
    }

    .return-page .form-control:hover,
    .return-page .form-select:hover {
        border-color: #c7d2fe;
    }

    .return-page .form-control:focus,
    .return-page .form-select:focus {
        border-color: var(--srh-violet);
        background: #fff;
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
        outline: none;
    }

    .return-page .filter-btn {
        min-height: 44px;
        border-radius: 12px;
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        border: 1px solid rgba(255, 255, 255, 0.28);
        font-size: 12px;
        font-weight: 800;
        box-shadow:
            0 8px 18px -6px rgba(37, 99, 235, 0.48),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
        transition: all 0.2s ease;
    }

    .return-page .filter-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 22px -6px rgba(124, 58, 237, 0.58);
    }

    .return-page .reset-btn {
        min-height: 44px;
        width: 44px;
        flex-shrink: 0;
        border-radius: 12px;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        color: var(--srh-ink);
        border: 1px solid #dde4ff;
        box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.10);
        transition: all 0.2s ease;
    }

    .return-page .reset-btn:hover {
        color: var(--srh-violet);
        background: #eef2ff;
        border-color: #c7d2fe;
    }

    /* =========================
       TABLE HEADER
    ========================== */
    .return-page .table-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid #e0e7ff;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
    }

    .return-page .table-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .return-page .table-title-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.45);
        box-shadow: 0 8px 16px -6px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .return-page .table-card-header h6 {
        font-family: 'Manrope', sans-serif;
        font-size: 15px;
        font-weight: 800;
        color: var(--srh-ink);
        margin: 0 0 3px;
    }

    .return-page .table-card-header small {
        color: var(--srh-muted);
        font-size: 11px;
    }

    .return-page .record-count {
        padding: 7px 14px;
        border-radius: 30px;
        background: #f5f7ff;
        color: var(--srh-violet);
        font-size: 11px;
        font-weight: 800;
        border: 1px solid #ddd6fe;
    }

    /* =========================
       TABLE
    ========================== */
    .return-page table {
        margin: 0;
        white-space: nowrap;
        border-collapse: separate;
        border-spacing: 0;
    }

    .return-page thead th {
        background: #f5f7ff;
        color: var(--srh-muted);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.65px;
        padding: 15px 16px;
        border-top: 0;
        border-bottom: 1px solid #dde4ff;
    }

    .return-page tbody td {
        padding: 15px 16px;
        vertical-align: middle;
        font-size: 12px;
        color: var(--srh-muted);
        border-color: #eef2ff;
        background: #ffffff;
    }

    .return-page tbody tr {
        transition: background 0.18s ease;
    }

    .return-page tbody tr:hover td {
        background: #f8faff;
    }

    .return-page .return-number {
        color: var(--srh-violet);
        font-weight: 800;
        text-decoration: none;
        font-size: 12.5px;
    }

    .return-page .return-number:hover {
        color: var(--srh-ink);
        text-decoration: underline;
    }

    .return-page .customer-name {
        font-weight: 800;
        color: var(--srh-ink);
    }

    .return-page .muted {
        color: var(--srh-muted);
        font-size: 10.5px;
        margin-top: 3px;
    }

    .return-page .invoice-number {
        font-weight: 700;
        color: var(--srh-ink);
    }

    .return-page .amount {
        font-weight: 800;
        color: var(--srh-ink);
        font-size: 13px;
    }

    /* =========================
       STATUS BADGES
    ========================== */
    .return-page .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
        text-transform: capitalize;
        border: 1px solid transparent;
    }

    .return-page .status-completed {
        background: #d1fae5;
        color: #047857;
        border-color: #a7f3d0;
    }

    .return-page .status-pending {
        background: #fef3c7;
        color: #b45309;
        border-color: #fde68a;
    }

    .return-page .status-cancelled {
        background: #fce7f3;
        color: #be185d;
        border-color: #fbcfe8;
    }

    .return-page .type-badge {
        display: inline-block;
        background: #f5f7ff;
        color: var(--srh-violet);
        padding: 6px 11px;
        border-radius: 9px;
        font-size: 10px;
        font-weight: 800;
        text-transform: capitalize;
        border: 1px solid #ddd6fe;
    }

    /* =========================
       ACTION BUTTONS
    ========================== */
    .return-page .action-group {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
    }

    .return-page .view-btn {
        width: 36px;
        height: 36px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        border-radius: 10px;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        color: var(--srh-ink);
        text-decoration: none !important;
        border: 1px solid #dde4ff;
        box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.10);
        transition: all 0.2s ease;
    }

    .return-page .view-btn:hover {
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border-color: transparent;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 16px -5px rgba(124, 58, 237, 0.45);
    }

    .return-page .print-btn {
        background: #d1fae5;
        color: #047857;
        border-color: #a7f3d0;
    }

    .return-page .print-btn:hover {
        background: linear-gradient(135deg, #10b981, #059669);
        border-color: transparent;
        color: #fff;
        box-shadow: 0 8px 16px -5px rgba(16, 185, 129, 0.45);
    }

    /* =========================
       EMPTY STATE
    ========================== */
    .return-page .empty-state {
        padding: 60px 20px;
        text-align: center;
        color: var(--srh-muted);
    }

    .return-page .empty-icon {
        width: 72px;
        height: 72px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 22px;
        margin: 0 auto 17px;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        color: #ffffff;
        font-size: 27px;
        box-shadow:
            0 12px 24px -8px rgba(124, 58, 237, 0.45),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .return-page .empty-state h6 {
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        color: var(--srh-ink);
        font-size: 15px;
        margin-bottom: 7px;
    }

    .return-page .empty-state p {
        font-size: 12px;
        margin-bottom: 20px;
    }

    /* =========================
       PAGINATION
    ========================== */
    .return-page .pagination {
        margin: 0;
        gap: 4px;
    }

    .return-page .pagination .page-link {
        border-radius: 10px;
        margin: 0 2px;
        color: var(--srh-ink);
        background: #ffffff;
        border: 1px solid #dde4ff;
        font-size: 11.5px;
        font-weight: 700;
        box-shadow: 0 3px 8px -4px rgba(30, 27, 75, 0.08);
        transition: all 0.2s ease;
    }

    .return-page .pagination .page-link:hover {
        background: #eef2ff;
        border-color: #c7d2fe;
        color: var(--srh-violet);
    }

    .return-page .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border-color: transparent;
        color: #fff;
        box-shadow: 0 6px 14px -4px rgba(124, 58, 237, 0.45);
    }

    /* =========================
       RESPONSIVE
    ========================== */
    @media(max-width: 1100px) {
        .return-page .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 768px) {
        .return-page .top-card {
            align-items: flex-start;
            padding: 21px;
            border-radius: 20px;
        }

        .return-page .header-info {
            align-items: flex-start;
        }

        .return-page .top-card h5 {
            font-size: 19px;
        }

        .return-page .top-card .btn-primary-custom {
            width: 100%;
        }

        .return-page .main-card {
            border-radius: 20px;
        }

        .return-page .filter-card {
            padding: 17px;
        }

        .return-page .table-card-header {
            padding: 17px;
        }
    }

    @media(max-width: 480px) {
        .return-page .stats-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .return-page .kpi-card {
            min-height: 126px;
            border-radius: 18px;
        }

        .return-page .header-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
        }
    }
</style>

<div class="return-page">

    {{-- PAGE HEADER --}}
    <div class="top-card mb-4">

        <div class="header-info">
            <div class="header-icon">
                <i class="fas fa-undo-alt"></i>
            </div>

            <div>
                <div style="font-size:10px;font-weight:800;letter-spacing:1.2px;color:#e0f7fa;margin-bottom:6px;">
                    SALES MANAGEMENT / RETURNS
                </div>

                <h5>Sales Return History</h5>

                <p>
                    View and manage all completed, pending and cancelled sales returns.
                </p>
            </div>
        </div>

        <a href="{{ route('sales-returns.create') }}" class="btn-primary-custom">
            <i class="fas fa-plus"></i>
            Create Sales Return
        </a>

    </div>

    {{-- KPI CARDS --}}
    <div class="stats-grid">

        <div class="kpi-card blue-card">
            <div class="kpi-top">
                <div class="kpi-label">Total Returns</div>
                <div class="kpi-icon icon-blue">
                    <i class="fas fa-undo-alt"></i>
                </div>
            </div>

            <div class="kpi-value">{{ $salesReturns->total() }}</div>
            <div class="kpi-note">Total matching return records</div>
        </div>

        <div class="kpi-card teal-card">
            <div class="kpi-top">
                <div class="kpi-label">Completed</div>
                <div class="kpi-icon icon-teal">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>

            <div class="kpi-value">
                {{ $salesReturns->getCollection()->where('status', 'completed')->count() }}
            </div>
            <div class="kpi-note">Completed returns on this page</div>
        </div>

        <div class="kpi-card orange-card">
            <div class="kpi-top">
                <div class="kpi-label">Pending</div>
                <div class="kpi-icon icon-orange">
                    <i class="fas fa-clock"></i>
                </div>
            </div>

            <div class="kpi-value">
                {{ $salesReturns->getCollection()->where('status', 'pending')->count() }}
            </div>
            <div class="kpi-note">Pending returns on this page</div>
        </div>

        <div class="kpi-card red-card">
            <div class="kpi-top">
                <div class="kpi-label">Cancelled</div>
                <div class="kpi-icon icon-red">
                    <i class="fas fa-times-circle"></i>
                </div>
            </div>

            <div class="kpi-value">
                {{ $salesReturns->getCollection()->where('status', 'cancelled')->count() }}
            </div>
            <div class="kpi-note">Cancelled returns on this page</div>
        </div>

    </div>

    {{-- FILTER SECTION --}}
    <div class="main-card filter-card">

        <div class="section-heading">
            <div class="section-heading-icon">
                <i class="fas fa-filter"></i>
            </div>
            <h6>Filter Sales Returns</h6>
        </div>

        <form method="GET" action="{{ route('sales-returns.index') }}">
            <div class="row align-items-end">

                <div class="col-lg-4 col-md-6 mb-3">
                    <label class="form-label">Search Return / Invoice / Customer</label>
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Enter return number, invoice or customer..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-lg-2 col-md-6 mb-3">
                    <label class="form-label">From Date</label>
                    <input type="date"
                           name="from_date"
                           class="form-control"
                           value="{{ request('from_date') }}">
                </div>

                <div class="col-lg-2 col-md-6 mb-3">
                    <label class="form-label">To Date</label>
                    <input type="date"
                           name="to_date"
                           class="form-control"
                           value="{{ request('to_date') }}">
                </div>

                <div class="col-lg-2 col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="">All Status</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div class="col-lg-2 col-md-6 mb-3">
                    <label class="form-label d-none d-lg-block">&nbsp;</label>

                    <div class="d-flex align-items-center">
                        <button type="submit" class="btn btn-primary filter-btn w-100 mr-2 text-white">
                            <i class="fas fa-search mr-1"></i> Filter
                        </button>

                        <a href="{{ route('sales-returns.index') }}"
                           class="btn reset-btn d-flex align-items-center justify-content-center"
                           title="Reset filters">
                            <i class="fas fa-redo"></i>
                        </a>
                    </div>
                </div>

            </div>
        </form>
    </div>

    {{-- RETURNS TABLE --}}
    <div class="main-card">

        <div class="table-card-header">

            <div class="table-title">
                <div class="table-title-icon">
                    <i class="fas fa-list"></i>
                </div>

                <div>
                    <h6>All Sales Returns</h6>
                    <small>Manage your customer return transactions</small>
                </div>
            </div>

            <span class="record-count">
                <i class="fas fa-database mr-1"></i>
                {{ $salesReturns->total() }} Records
            </span>

        </div>

        <div class="table-responsive">
            <table class="table">

                <thead>
                    <tr>
                        <th>Return Number</th>
                        <th>Original Invoice</th>
                        <th>Customer</th>
                        <th>Return Date</th>
                        <th>Return Type</th>
                        <th>Items</th>
                        <th>Return Amount</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($salesReturns as $return)

                        <tr>
                            <td>
                                <a href="{{ route('sales-returns.show', $return->id) }}"
                                   class="return-number">
                                    {{ $return->return_number }}
                                </a>
                                <div class="muted">ID: #{{ $return->id }}</div>
                            </td>

                            <td>
                                <span class="invoice-number">
                                    {{ $return->bill->invoice_number ?? 'N/A' }}
                                </span>
                            </td>

                            <td>
                                <div class="customer-name">
                                    {{ $return->customer->name ?? 'Walk-in Customer' }}
                                </div>

                                @if($return->customer && $return->customer->phone)
                                    <div class="muted">{{ $return->customer->phone }}</div>
                                @endif
                            </td>

                            <td>
                                <strong>
                                    {{ $return->return_date ? $return->return_date->format('d M Y') : 'N/A' }}
                                </strong>
                            </td>

                            <td>
                                <span class="type-badge">
                                    {{ ucfirst($return->return_type) }}
                                </span>
                            </td>

                            <td>
                                <strong>{{ $return->items->count() }}</strong>
                                <div class="muted">Products</div>
                            </td>

                            <td>
                                <span class="amount">
                                    ₹{{ number_format((float) $return->total_amount, 2) }}
                                </span>
                            </td>

                            <td>
                                <span class="status-badge status-{{ $return->status }}">
                                    @if($return->status === 'completed')
                                        <i class="fas fa-check-circle"></i>
                                    @elseif($return->status === 'pending')
                                        <i class="fas fa-clock"></i>
                                    @elseif($return->status === 'cancelled')
                                        <i class="fas fa-times-circle"></i>
                                    @endif

                                    {{ ucfirst($return->status) }}
                                </span>
                            </td>

                            <td>
                                <div class="action-group">

                                    <a href="{{ route('sales-returns.show', $return->id) }}"
                                       class="view-btn"
                                       title="View Return Details">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('sales-returns.receipt', $return->id) }}"
                                       class="view-btn print-btn"
                                       title="Print Receipt"
                                       target="_blank">
                                        <i class="fas fa-print"></i>
                                    </a>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="9">
                                <div class="empty-state">

                                    <div class="empty-icon">
                                        <i class="fas fa-undo-alt"></i>
                                    </div>

                                    <h6>No Sales Returns Found</h6>

                                    <p>
                                        There are no sales return records matching your search.
                                    </p>

                                    <a href="{{ route('sales-returns.create') }}"
                                       class="btn-primary-custom">
                                        <i class="fas fa-plus"></i>
                                        Create First Return
                                    </a>

                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        @if($salesReturns->hasPages())
            <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap" style="gap:12px;border-color:#e0e7ff !important;background:#f8faff;">

                <small class="text-muted">
                    Showing {{ $salesReturns->firstItem() }} to {{ $salesReturns->lastItem() }}
                    of {{ $salesReturns->total() }} records
                </small>

                {{ $salesReturns->withQueryString()->links() }}

            </div>
        @endif

    </div>

</div>

@endsection