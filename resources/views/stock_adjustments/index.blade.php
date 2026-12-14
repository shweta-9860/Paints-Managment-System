@extends('layouts.app')

@section('title', 'Stock Adjustments')
@section('page_title', 'Stock Adjustments')
@section('page_subtitle', 'Manage inventory corrections and stock movements')

@push('styles')
<style>
    :root {
        --sa-ink: #13112b;
        --sa-muted: #5c647d;
        --sa-cyan: #06b6d4;
        --sa-violet: #7c3aed;
        --sa-magenta: #ec4899;
        --sa-emerald: #10b981;
        --sa-cobalt: #2563eb;
    }

    .sa-page {
        padding: 10px 5px 30px;
        color: var(--sa-ink);
        font-family: 'DM Sans', 'Manrope', sans-serif;
    }

    /* =========================
       3D STUDIO HERO BANNER
    ========================= */
    .sa-hero {
        position: relative;
        overflow: hidden;
        padding: 27px 30px;
        margin-bottom: 24px;
        border-radius: 24px;
        color: #ffffff;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    }

    .sa-hero::before {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        right: 105px;
        top: -120px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
        pointer-events: none;
    }

    .sa-hero::after {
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

    .sa-hero h3 {
        position: relative;
        z-index: 2;
        margin: 0 0 7px;
        color: #ffffff;
        font-family: 'Manrope', sans-serif;
        font-size: 23px;
        font-weight: 800;
        letter-spacing: -0.4px;
    }

    .sa-hero p {
        position: relative;
        z-index: 2;
        margin: 0;
        color: #cbd5e1;
        font-size: 13px;
    }

    .sa-hero-icon {
        position: absolute;
        right: 32px;
        top: 50%;
        transform: translateY(-50%);
        width: 72px;
        height: 72px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 21px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #ffffff;
        font-size: 28px;
        box-shadow:
            0 12px 22px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        z-index: 2;
    }

    /* Create Button */
    .sa-create-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 19px;
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 13px;
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
            inset 0 -2px 4px rgba(30, 27, 75, 0.25);
        transition: all 0.22s ease;
    }

    .sa-create-btn:hover {
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .sa-create-btn:focus {
        color: #ffffff;
        outline: none;
    }

    /* =========================
       3D TACTILE CLAY KPI CARDS
    ========================= */
    .sa-summary-card {
        position: relative;
        overflow: hidden;
        min-height: 150px;
        padding: 19px 20px;
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 22px;
        box-shadow:
            0 16px 32px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
            inset 0 -3px 6px rgba(148, 163, 184, 0.14);
        transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
        isolation: isolate;
    }

    .sa-summary-card:hover {
        transform: translateY(-6px) scale(1.01);
        box-shadow:
            0 24px 40px -12px rgba(30, 27, 75, 0.20),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
            inset 0 -3px 6px rgba(148, 163, 184, 0.16);
    }

    .sa-summary-card:after {
        content: "";
        position: absolute;
        z-index: -1;
        width: 110px;
        height: 110px;
        bottom: -36px;
        right: -30px;
        background: rgba(255, 255, 255, 0.36);
        border-radius: 50%;
        pointer-events: none;
    }

    .sa-summary-label {
        color: var(--sa-muted);
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.65px;
        text-transform: uppercase;
    }

    .sa-summary-card h2 {
        position: relative;
        z-index: 1;
        margin: 16px 0 0;
        color: var(--sa-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 29px;
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -0.5px;
    }

    .sa-summary-card p {
        position: relative;
        z-index: 1;
        margin: 8px 0 0;
        color: var(--sa-muted);
        font-size: 11px;
        font-weight: 600;
    }

    .sa-summary-icon {
        position: absolute;
        top: 18px;
        right: 19px;
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255, 255, 255, 0.45);
        border-radius: 14px;
        color: #ffffff;
        font-size: 17px;
    }

    .sa-pending {
        background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
    }

    .sa-pending .sa-summary-icon {
        background: linear-gradient(145deg, #06b6d4, #2563eb);
        box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.55), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .sa-approved {
        background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
    }

    .sa-approved .sa-summary-icon {
        background: linear-gradient(145deg, #10b981, #059669);
        box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .sa-rejected {
        background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
    }

    .sa-rejected .sa-summary-icon {
        background: linear-gradient(145deg, #ec4899, #be185d);
        box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    /* Records Panel */
    .sa-table-card {
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        background: rgba(255, 255, 255, 0.94);
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    }

    .sa-table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 21px 24px;
        border-bottom: 1px solid #e0e7ff;
        background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
    }

    .sa-table-heading {
        display: flex;
        align-items: center;
    }

    .sa-table-heading-icon {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        border-radius: 14px;
        color: #ffffff;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        font-size: 17px;
    }

    .sa-table-header h5 {
        margin: 0;
        color: var(--sa-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 15.5px;
        font-weight: 800;
    }

    .sa-table-header small {
        display: block;
        margin-top: 3px;
        color: var(--sa-muted);
        font-size: 11px;
    }

    /* Search */
    .sa-search {
        position: relative;
        width: 270px;
        max-width: 100%;
    }

    .sa-search i {
        position: absolute;
        top: 50%;
        left: 14px;
        transform: translateY(-50%);
        color: var(--sa-violet);
        font-size: 13px;
    }

    .sa-search input {
        width: 100%;
        height: 43px;
        padding: 10px 13px 10px 38px;
        border: 1px solid #dde4ff;
        border-radius: 12px;
        outline: none;
        color: var(--sa-ink);
        background: #ffffff;
        font-size: 12px;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
        transition: all 0.2s ease;
    }

    .sa-search input:focus {
        border-color: var(--sa-violet);
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    }

    /* Table */
    .sa-table {
        margin: 0;
        white-space: nowrap;
    }

    .sa-table thead th {
        padding: 15px 16px;
        border-top: none;
        border-bottom: 1px solid #dde4ff;
        color: var(--sa-muted);
        background: #f5f7ff;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.65px;
        text-transform: uppercase;
    }

    .sa-table tbody td {
        padding: 16px;
        border-top: 1px solid #eef2ff;
        color: var(--sa-muted);
        vertical-align: middle;
        font-size: 12px;
    }

    .sa-table tbody tr {
        transition: background 0.18s ease;
    }

    .sa-table tbody tr:hover {
        background: #f8faff;
    }

    .sa-table tbody tr:first-child td {
        border-top: none;
    }

    .sa-id {
        color: var(--sa-violet);
        font-weight: 800;
    }

    .sa-product-name {
        color: var(--sa-ink);
        font-weight: 800;
    }

    .sa-subtext {
        display: block;
        margin-top: 4px;
        color: var(--sa-muted);
        font-size: 10px;
    }

    .sa-type,
    .sa-status {
        display: inline-flex;
        align-items: center;
        padding: 7px 10px;
        border-radius: 9px;
        font-size: 10px;
        font-weight: 800;
    }

    .sa-type i,
    .sa-status i {
        margin-right: 5px;
    }

    .sa-type-in {
        color: #047857;
        background: #d1fae5;
    }

    .sa-type-out {
        color: #be185d;
        background: #fce7f3;
    }

    .sa-status {
        border-radius: 20px;
        padding: 7px 11px;
    }

    .sa-status-pending {
        color: #b45309;
        background: #fef3c7;
    }

    .sa-status-approved {
        color: #047857;
        background: #d1fae5;
    }

    .sa-status-rejected {
        color: #be185d;
        background: #fce7f3;
    }

    /* Action Buttons */
    .sa-action-group {
        display: flex;
        align-items: center;
    }

    .sa-action-btn {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 6px;
        border: 1px solid rgba(255, 255, 255, 0.35);
        border-radius: 10px;
        color: #ffffff;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .sa-action-btn:hover {
        color: #ffffff;
        transform: translateY(-2px);
    }

    .sa-action-approve {
        background: linear-gradient(135deg, #10b981, #059669);
        box-shadow: 0 6px 14px -4px rgba(16, 185, 129, 0.45);
    }

    .sa-action-reject {
        background: linear-gradient(135deg, #ec4899, #be185d);
        box-shadow: 0 6px 14px -4px rgba(236, 72, 153, 0.45);
    }

    .sa-processed {
        color: var(--sa-muted);
        font-size: 11px;
        font-weight: 700;
    }

    /* Empty State */
    .sa-empty {
        padding: 60px 20px !important;
        text-align: center;
        white-space: normal;
    }

    .sa-empty-icon {
        width: 70px;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 17px;
        border-radius: 22px;
        color: #ffffff;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        box-shadow: 0 12px 24px -8px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
        font-size: 27px;
    }

    .sa-empty h5 {
        color: var(--sa-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 15.5px;
        font-weight: 800;
    }

    .sa-empty p {
        color: var(--sa-muted);
        font-size: 12px;
    }

    .sa-no-results {
        padding: 22px;
        color: var(--sa-muted);
        text-align: center;
        font-size: 12px;
    }

    /* Pagination */
    .sa-pagination {
        padding: 17px 23px;
        border-top: 1px solid #e0e7ff;
        background: #f8faff;
    }

    .sa-pagination .pagination {
        margin: 0;
        flex-wrap: wrap;
    }

    .sa-pagination .page-link {
        margin: 0 3px;
        border: 1px solid #dde4ff;
        border-radius: 10px !important;
        color: var(--sa-ink);
        font-size: 11.5px;
        font-weight: 700;
        transition: all 0.2s ease;
    }

    .sa-pagination .page-link:hover {
        color: var(--sa-violet);
        background: #eef2ff;
        border-color: #c7d2fe;
    }

    .sa-pagination .page-item.active .page-link {
        border-color: transparent;
        color: #ffffff;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        box-shadow: 0 6px 14px -4px rgba(124, 58, 237, 0.45);
    }

    /* Alerts */
    .sa-alert {
        border: none;
        border-radius: 15px;
        background: #fce7f3;
        color: #be185d;
        font-size: 12.5px;
        box-shadow: 0 6px 16px -6px rgba(236, 72, 153, 0.25);
    }

    @media(max-width: 767px) {
        .sa-page {
            padding-left: 0;
            padding-right: 0;
        }

        .sa-hero {
            padding: 22px 19px;
        }

        .sa-hero h3 {
            font-size: 19px;
        }

        .sa-hero-icon {
            right: 17px;
            width: 52px;
            height: 52px;
            border-radius: 15px;
            font-size: 22px;
        }

        .sa-summary-card {
            min-height: 135px;
            padding: 17px;
        }

        .sa-summary-card h2 {
            font-size: 27px;
        }

        .sa-table-header {
            padding: 17px;
        }

        .sa-table-header .sa-header-actions {
            width: 100%;
            margin-top: 8px;
        }

        .sa-search {
            width: 100%;
            margin-bottom: 10px;
            margin-right: 0 !important;
        }

        .sa-header-actions .sa-create-btn {
            width: 100%;
        }

        .sa-pagination {
            padding: 15px;
        }
    }
</style>
@endpush

@section('content')

<div class="container-fluid sa-page">

    {{-- Dashboard Style Header --}}
    <div class="sa-hero">
        <div class="pr-5">
            <h3>Stock Adjustments</h3>
            <p>Manage inventory corrections, quantity changes and stock movements.</p>
        </div>

        <div class="sa-hero-icon">
            <i class="fas fa-sliders-h"></i>
        </div>
    </div>

    {{-- Alerts --}}

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show sa-alert">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}

            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Summary Cards --}}
    <div class="row mb-4">

        <div class="col-xl-4 col-md-4 col-sm-6 col-12 mb-3">
            <div class="sa-summary-card sa-pending">
                <div class="sa-summary-label">Pending Adjustments</div>

                <div class="sa-summary-icon">
                    <i class="fas fa-clock"></i>
                </div>

                <h2>{{ $pending }}</h2>
                <p>Awaiting approval</p>
            </div>
        </div>

        <div class="col-xl-4 col-md-4 col-sm-6 col-12 mb-3">
            <div class="sa-summary-card sa-approved">
                <div class="sa-summary-label">Approved Adjustments</div>

                <div class="sa-summary-icon">
                    <i class="fas fa-check-circle"></i>
                </div>

                <h2>{{ $approved }}</h2>
                <p>Successfully processed</p>
            </div>
        </div>

        <div class="col-xl-4 col-md-4 col-sm-6 col-12 mb-3">
            <div class="sa-summary-card sa-rejected">
                <div class="sa-summary-label">Rejected Adjustments</div>

                <div class="sa-summary-icon">
                    <i class="fas fa-times-circle"></i>
                </div>

                <h2>{{ $rejected }}</h2>
                <p>Not approved requests</p>
            </div>
        </div>

    </div>

    {{-- Adjustment Records --}}
    <div class="sa-table-card">

        <div class="sa-table-header">

            <div class="sa-table-heading">
                <div class="sa-table-heading-icon">
                    <i class="fas fa-clipboard-list"></i>
                </div>

                <div>
                    <h5>Adjustment Records</h5>
                    <small>Review and process stock adjustment requests</small>
                </div>
            </div>

            <div class="sa-header-actions d-flex align-items-center flex-wrap">

                <div class="sa-search mr-3">
                    <i class="fas fa-search"></i>
                    <input type="text"
                           id="adjustmentSearch"
                           placeholder="Search product, reason, status...">
                </div>

                <a href="{{ route('stock-adjustments.create') }}"
                   class="btn sa-create-btn">
                    <i class="fas fa-plus mr-2"></i>
                    New Adjustment
                </a>

            </div>

        </div>

        <div class="table-responsive">

            <table class="table sa-table" id="adjustmentTable">

                <thead>
                    <tr>
                        <th>Adjustment</th>
                        <th>Product</th>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>Unit Cost</th>
                        <th>Total Cost</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Created By</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($adjustments as $adjustment)

                    <tr>

                        <td>
                            <span class="sa-id">#ADJ-{{ $adjustment->id }}</span>
                        </td>

                        <td>
                            <span class="sa-product-name">
                                {{ $adjustment->inventory?->product?->product_name ?? 'N/A' }}
                            </span>

                            <span class="sa-subtext">
                                Inventory ID: {{ $adjustment->inventory_id }}
                            </span>
                        </td>

                        <td>
                            @if($adjustment->adjustment_type === 'increase')
                                <span class="sa-type sa-type-in">
                                    <i class="fas fa-arrow-up"></i>
                                    Increase
                                </span>
                            @else
                                <span class="sa-type sa-type-out">
                                    <i class="fas fa-arrow-down"></i>
                                    Decrease
                                </span>
                            @endif
                        </td>

                        <td class="font-weight-bold">
                            {{ number_format((float)$adjustment->quantity, 3) }}
                        </td>

                        <td>
                            ₹{{ number_format((float)$adjustment->unit_cost, 2) }}
                        </td>

                        <td class="font-weight-bold">
                            ₹{{ number_format((float)$adjustment->total_cost, 2) }}
                        </td>

                        <td>{{ $adjustment->reason }}</td>

                        <td>
                            @if($adjustment->status === 'pending')
                                <span class="sa-status sa-status-pending">
                                    <i class="fas fa-clock"></i>
                                    Pending
                                </span>
                            @elseif($adjustment->status === 'approved')
                                <span class="sa-status sa-status-approved">
                                    <i class="fas fa-check-circle"></i>
                                    Approved
                                </span>
                            @else
                                <span class="sa-status sa-status-rejected">
                                    <i class="fas fa-times-circle"></i>
                                    Rejected
                                </span>
                            @endif
                        </td>

                        <td>
                            {{ $adjustment->creator?->name ?? 'N/A' }}
                        </td>

                        <td>
                            {{ $adjustment->created_at?->format('d M Y') }}

                            <span class="sa-subtext">
                                {{ $adjustment->created_at?->format('h:i A') }}
                            </span>
                        </td>

                        <td>
                            @if($adjustment->status === 'pending')

                                <div class="sa-action-group">

                                    <form method="POST"
                                          action="{{ route('stock-adjustments.approve', $adjustment->id) }}"
                                          onsubmit="return confirm('Approve this adjustment? Stock quantity will be updated.')">
                                        @csrf

                                        <button type="submit"
                                                class="sa-action-btn sa-action-approve"
                                                title="Approve Adjustment">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('stock-adjustments.reject', $adjustment->id) }}"
                                          onsubmit="return confirm('Reject this adjustment?')">
                                        @csrf

                                        <button type="submit"
                                                class="sa-action-btn sa-action-reject"
                                                title="Reject Adjustment">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>

                                </div>

                            @else
                                <span class="sa-processed">
                                    <i class="fas fa-check-double mr-1"></i>
                                    Processed
                                </span>
                            @endif
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="11" class="sa-empty">

                            <div class="sa-empty-icon">
                                <i class="fas fa-box-open"></i>
                            </div>

                            <h5>No Stock Adjustments Found</h5>

                            <p class="mb-3">
                                No adjustment records are available yet.
                            </p>

                            <a href="{{ route('stock-adjustments.create') }}"
                               class="btn sa-create-btn">
                                <i class="fas fa-plus mr-2"></i>
                                Create First Adjustment
                            </a>

                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

            <div id="searchNoResults" class="sa-no-results d-none">
                <i class="fas fa-search mr-2"></i>
                No matching adjustment records found.
            </div>

        </div>

        {{-- Pagination --}}
        @if($adjustments->hasPages())
            <div class="sa-pagination">
                {{ $adjustments->appends(request()->query())->links('pagination::bootstrap-4') }}
            </div>
        @endif

    </div>

</div>

{{-- Search Script --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('adjustmentSearch');
    const table = document.getElementById('adjustmentTable');
    const noResults = document.getElementById('searchNoResults');

    if (!searchInput || !table || !noResults) {
        return;
    }

    searchInput.addEventListener('input', function () {

        const searchValue = this.value.toLowerCase().trim();
        const rows = table.querySelectorAll('tbody tr');

        let visibleRows = 0;

        rows.forEach(function (row) {

            if (row.querySelector('.sa-empty')) {
                return;
            }

            const text = row.textContent.toLowerCase();
            const matches = text.includes(searchValue);

            row.style.display = matches ? '' : 'none';

            if (matches) {
                visibleRows++;
            }
        });

        noResults.classList.toggle('d-none', visibleRows !== 0);

    });

});
</script>

@endsection