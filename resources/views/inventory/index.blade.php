@extends('layouts.app')

@section('title', 'Inventory Management')
@section('page_title', 'Inventory Management')
@section('page_subtitle', 'Manage stock, quantities and inventory valuation')

@section('content')

@php
    $formatQty = function ($value) {
        return rtrim(
            rtrim(number_format((float) $value, 3, '.', ''), '0'),
            '.'
        );
    };
@endphp

@push('styles')
<style>
    :root {
        --inv-ink: #13112b;
        --inv-muted: #5c647d;
        --inv-cyan: #06b6d4;
        --inv-violet: #7c3aed;
        --inv-magenta: #ec4899;
        --inv-emerald: #10b981;
        --inv-cobalt: #2563eb;
    }

    .inventory-page {
        padding-bottom: 30px;
        color: var(--inv-ink);
        font-family: 'DM Sans', 'Manrope', sans-serif;
    }

    /* =========================
       3D STUDIO PAGE BANNER
    ========================= */
    .inventory-hero {
        position: relative;
        overflow: hidden;
        border-radius: 24px;
        padding: 30px 32px;
        margin-bottom: 25px;
        color: #ffffff;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    }

    .inventory-hero::before {
        content: '';
        position: absolute;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        right: 115px;
        top: -120px;
        background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
        pointer-events: none;
    }

    .inventory-hero::after {
        content: '';
        position: absolute;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        right: -35px;
        bottom: -100px;
        background: radial-gradient(circle, rgba(236, 72, 153, 0.25), transparent 70%);
        pointer-events: none;
    }

    .inventory-hero-content {
        position: relative;
        z-index: 2;
        padding-right: 105px;
    }

    .inventory-hero h2 {
        font-family: 'Manrope', sans-serif;
        font-size: 25px;
        font-weight: 800;
        letter-spacing: -0.4px;
        margin-bottom: 8px;
        color: #ffffff;
    }

    .inventory-hero p {
        margin: 0;
        color: #cbd5e1;
        font-size: 13px;
    }

    .inventory-hero-icon {
        position: absolute;
        right: 35px;
        top: 50%;
        transform: translateY(-50%);
        width: 82px;
        height: 82px;
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #ffffff;
        font-size: 34px;
        box-shadow:
            0 12px 22px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        transition: transform 0.28s ease;
        z-index: 2;
    }

    .inventory-hero:hover .inventory-hero-icon {
        transform: translateY(-50%) scale(1.04) rotate(-3deg);
    }

    /* =========================
       3D TACTILE CLAY SUMMARY CARDS
    ========================= */
    .inventory-stat-card {
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 22px;
        padding: 21px 20px;
        min-height: 135px;
        margin-bottom: 20px;
        box-shadow:
            0 16px 32px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
            inset 0 -3px 6px rgba(148, 163, 184, 0.14);
        transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
        isolation: isolate;
    }

    .inventory-stat-card:hover {
        transform: translateY(-6px) scale(1.01);
        box-shadow:
            0 24px 40px -12px rgba(30, 27, 75, 0.20),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
            inset 0 -3px 6px rgba(148, 163, 184, 0.16);
    }

    .inventory-stat-card::after {
        content: '';
        position: absolute;
        width: 110px;
        height: 110px;
        border-radius: 50%;
        right: -30px;
        bottom: -36px;
        background: rgba(255, 255, 255, 0.36);
        z-index: -1;
    }

    .inventory-stat-card.orange {
        background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
    }

    .inventory-stat-card.blue {
        background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
    }

    .inventory-stat-card.yellow {
        background: linear-gradient(145deg, #ffffff 0%, #fef3c7 100%);
    }

    .inventory-stat-card.red {
        background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
    }

    .inventory-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        position: relative;
        z-index: 1;
    }

    .inventory-stat-label {
        color: var(--inv-muted);
        font-size: 11px;
        font-weight: 800;
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 0.65px;
    }

    .inventory-stat-value {
        color: var(--inv-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 27px;
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -0.5px;
        margin-bottom: 0;
    }

    .inventory-stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.45);
        flex-shrink: 0;
    }

    .orange .inventory-stat-icon {
        background: linear-gradient(145deg, #06b6d4, #2563eb);
        box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.55), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .blue .inventory-stat-icon {
        background: linear-gradient(145deg, #7c3aed, #ec4899);
        box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .yellow .inventory-stat-icon {
        background: linear-gradient(145deg, #f59e0b, #d97706);
        box-shadow: 0 10px 20px -6px rgba(245, 158, 11, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .red .inventory-stat-icon {
        background: linear-gradient(145deg, #ec4899, #be185d);
        box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    /* =========================
       MAIN PANEL
    ========================= */
    .inventory-panel {
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        overflow: hidden;
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    }

    .inventory-panel-header {
        padding: 21px 24px;
        border-bottom: 1px solid #e0e7ff;
        background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .inventory-panel-title {
        display: flex;
        align-items: center;
        color: var(--inv-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 17px;
        font-weight: 800;
        margin: 0;
    }

    .inventory-panel-title i {
        color: var(--inv-violet);
        margin-right: 10px;
        font-size: 18px;
    }

    .inventory-panel-subtitle {
        color: var(--inv-muted);
        font-size: 12px;
        margin: 5px 0 0 28px;
    }

    .inventory-panel-body {
        padding: 23px 24px;
    }

    /* BUTTONS */
    .inventory-btn {
        border-radius: 13px;
        padding: 10px 16px;
        font-size: 12px;
        font-weight: 800;
        transition: all 0.22s ease;
        margin-left: 6px;
    }

    .inventory-btn-primary {
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        border: 1px solid rgba(255, 255, 255, 0.28);
        color: #ffffff;
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
            inset 0 -2px 4px rgba(30, 27, 75, 0.25);
    }

    .inventory-btn-primary:hover {
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .inventory-btn-outline {
        background: linear-gradient(145deg, #ffffff, #f8faff);
        color: var(--inv-ink);
        border: 1px solid #dde4ff;
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    }

    .inventory-btn-outline:hover {
        background: #eef2ff;
        color: var(--inv-violet);
        border-color: #c7d2fe;
        transform: translateY(-2px);
    }

    /* SEARCH */
    .inventory-search {
        max-width: 410px;
        margin-bottom: 20px;
    }

    .inventory-search .form-control {
        height: 42px;
        border-radius: 12px 0 0 12px;
        border: 1px solid #dde4ff;
        background: #ffffff;
        color: var(--inv-ink);
        font-size: 12.5px;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    }

    .inventory-search .form-control:focus {
        border-color: var(--inv-violet);
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    }

    .inventory-search .btn {
        border-radius: 0 12px 12px 0;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border: none;
        color: #ffffff;
        padding: 0 18px;
        box-shadow: 0 6px 14px -5px rgba(124, 58, 237, 0.45);
        transition: all 0.2s ease;
    }

    .inventory-search .btn:hover {
        opacity: 0.94;
        color: #ffffff;
    }

    /* TABLE */
    .inventory-table {
        margin-bottom: 0;
        white-space: nowrap;
    }

    .inventory-table thead th {
        background: #f5f7ff;
        color: var(--inv-muted);
        border-top: 0;
        border-bottom: 1px solid #dde4ff;
        padding: 13px 12px;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.65px;
        vertical-align: middle;
    }

    .inventory-table tbody td {
        padding: 13px 12px;
        font-size: 12px;
        color: var(--inv-muted);
        vertical-align: middle;
        border-top: 1px solid #eef2ff;
    }

    .inventory-table tbody tr {
        transition: background 0.2s ease;
    }

    .inventory-table tbody tr:hover {
        background: #f8faff;
    }

    .inventory-product-name {
        color: var(--inv-ink);
        font-weight: 800;
    }

    .inventory-current-stock {
        color: var(--inv-violet);
        font-weight: 800;
    }

    .inventory-status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
    }

    .inventory-status.available {
        color: #047857;
        background: #d1fae5;
    }

    .inventory-status.low {
        color: #b45309;
        background: #fef3c7;
    }

    .inventory-status.out {
        color: #be185d;
        background: #fce7f3;
    }

    .inventory-empty {
        padding: 45px 15px !important;
        color: var(--inv-muted) !important;
    }

    .inventory-empty i {
        display: block;
        width: 64px;
        height: 64px;
        line-height: 64px;
        border-radius: 20px;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        color: #ffffff;
        font-size: 26px;
        margin: 0 auto 14px;
        box-shadow: 0 12px 24px -8px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    /* PAGINATION */
    .inventory-pagination {
        padding-top: 20px;
    }

    .inventory-pagination .pagination {
        margin-bottom: 0;
    }

    .inventory-pagination .page-link {
        color: var(--inv-ink);
        border-radius: 10px;
        margin: 0 2px;
        border-color: #dde4ff;
        font-size: 11.5px;
        font-weight: 700;
        transition: all 0.2s ease;
    }

    .inventory-pagination .page-link:hover {
        background: #eef2ff;
        border-color: #c7d2fe;
        color: var(--inv-violet);
    }

    .inventory-pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border-color: transparent;
        color: #ffffff;
        box-shadow: 0 6px 14px -4px rgba(124, 58, 237, 0.45);
    }

    @media (max-width: 767px) {
        .inventory-hero {
            padding: 24px 22px;
        }

        .inventory-hero-content {
            padding-right: 76px;
        }

        .inventory-hero h2 {
            font-size: 21px;
        }

        .inventory-hero-icon {
            width: 58px;
            height: 58px;
            right: 18px;
            font-size: 24px;
        }

        .inventory-stat-value {
            font-size: 23px;
        }

        .inventory-panel-header {
            padding: 18px;
            align-items: flex-start;
        }

        .inventory-panel-header > div:last-child {
            width: 100%;
        }

        .inventory-panel-body {
            padding: 18px;
        }

        .inventory-btn {
            margin: 4px 3px 0 0;
        }
    }
</style>
@endpush

<div class="container-fluid inventory-page">

    {{-- PAGE BANNER --}}
    <div class="inventory-hero">
        <div class="inventory-hero-content">
            <h2><i class="fas fa-warehouse mr-2"></i> Inventory Overview</h2>
            <p>Monitor stock levels, track inventory valuation and manage available quantities.</p>
        </div>

        <div class="inventory-hero-icon">
            <i class="fas fa-boxes-stacked"></i>
        </div>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="row">

        <div class="col-xl-3 col-md-6">
            <div class="inventory-stat-card orange">
                <div class="inventory-stat-top">
                    <div>
                        <div class="inventory-stat-label">Total Stock Quantity</div>
                        <h3 class="inventory-stat-value">{{ $formatQty($totalStock) }}</h3>
                    </div>
                    <div class="inventory-stat-icon">
                        <i class="fas fa-boxes-stacked"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="inventory-stat-card blue">
                <div class="inventory-stat-top">
                    <div>
                        <div class="inventory-stat-label">Stock Valuation</div>
                        <h3 class="inventory-stat-value">₹{{ number_format($stockValue, 2) }}</h3>
                    </div>
                    <div class="inventory-stat-icon">
                        <i class="fas fa-indian-rupee-sign"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="inventory-stat-card yellow">
                <div class="inventory-stat-top">
                    <div>
                        <div class="inventory-stat-label">Low Stock Items</div>
                        <h3 class="inventory-stat-value">{{ $lowStock }}</h3>
                    </div>
                    <div class="inventory-stat-icon">
                        <i class="fas fa-triangle-exclamation"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="inventory-stat-card red">
                <div class="inventory-stat-top">
                    <div>
                        <div class="inventory-stat-label">Out of Stock Items</div>
                        <h3 class="inventory-stat-value">{{ $outOfStock }}</h3>
                    </div>
                    <div class="inventory-stat-icon">
                        <i class="fas fa-box-open"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- INVENTORY STOCK PANEL --}}
    <div class="inventory-panel">

        <div class="inventory-panel-header">

            <div>
                <h3 class="inventory-panel-title">
                    <i class="fas fa-warehouse"></i>
                    Inventory Stock
                </h3>
                <p class="inventory-panel-subtitle">
                    View and monitor product-wise stock details
                </p>
            </div>

            <div>
                <a href="{{ route('inventory.ledger') }}"
                   class="btn inventory-btn inventory-btn-outline">
                    <i class="fas fa-book mr-1"></i> Stock Ledger
                </a>

                <a href="{{ route('inventory.opening.create') }}"
                   class="btn inventory-btn inventory-btn-primary">
                    <i class="fas fa-plus mr-1"></i> Opening Stock
                </a>
            </div>

        </div>

        <div class="inventory-panel-body">

            {{-- SEARCH --}}
            <form method="GET"
                  action="{{ route('inventory.index') }}"
                  class="inventory-search">

                <div class="input-group">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search product..."
                           value="{{ request('search') }}">

                    <div class="input-group-append">
                        <button class="btn" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>

            </form>

            {{-- TABLE --}}
            <div class="table-responsive">

                <table class="table inventory-table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>Variant</th>
                            <th>Batch</th>
                            <th>Opening Stock</th>
                            <th>Current Stock</th>
                            <th>Reserved</th>
                            <th>Available</th>
                            <th>Minimum Stock</th>
                            <th>Average Cost</th>
                            <th>Stock Value</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($inventories as $inventory)

                        @php
                            $unit = $inventory->product?->unit ?? '';
                        @endphp

                        <tr>
                            <td>{{ $inventories->firstItem() + $loop->index }}</td>

                            <td>
                                <span class="inventory-product-name">
                                    {{ $inventory->product?->product_name ?? 'N/A' }}
                                </span>
                            </td>

                            <td>{{ $inventory->variant?->variant_name ?? '-' }}</td>

                            <td>{{ $inventory->batch?->batch_number ?? '-' }}</td>

                            <td>
                                {{ $formatQty($inventory->opening_stock) }}
                                {{ $unit }}
                            </td>

                            <td>
                                <span class="inventory-current-stock">
                                    {{ $formatQty($inventory->quantity) }}
                                    {{ $unit }}
                                </span>
                            </td>

                            <td>
                                {{ $formatQty($inventory->reserved_quantity) }}
                                {{ $unit }}
                            </td>

                            <td>
                                {{ $formatQty($inventory->available_quantity) }}
                                {{ $unit }}
                            </td>

                            <td>
                                {{ $formatQty($inventory->minimum_stock) }}
                                {{ $unit }}
                            </td>

                            <td>₹{{ number_format($inventory->average_cost, 2) }}</td>

                            <td>
                                <strong>
                                    ₹{{ number_format(
                                        $inventory->quantity * $inventory->average_cost,
                                        2
                                    ) }}
                                </strong>
                            </td>

                            <td>
                                @if($inventory->quantity <= 0)
                                    <span class="inventory-status out">
                                        <i class="fas fa-times-circle mr-1"></i> Out of Stock
                                    </span>
                                @elseif($inventory->is_low_stock)
                                    <span class="inventory-status low">
                                        <i class="fas fa-exclamation-circle mr-1"></i> Low Stock
                                    </span>
                                @else
                                    <span class="inventory-status available">
                                        <i class="fas fa-check-circle mr-1"></i> Available
                                    </span>
                                @endif
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="12" class="text-center inventory-empty">
                                <i class="fas fa-box-open"></i>
                                <strong>No inventory records found.</strong>
                                <div class="small mt-1">Inventory records will appear here once stock is added.</div>
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="inventory-pagination">
                {{ $inventories->links() }}
            </div>

        </div>

    </div>

</div>

@endsection