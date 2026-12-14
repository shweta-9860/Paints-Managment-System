
@extends('reports.layout')

@section('title', 'Stock Report')

@section('export_buttons')
    <div class="stock-report-page">
        <a href="{{ route('reports.stock.pdf', request()->only(['from_date', 'to_date'])) }}"
           class="sr-export-btn sr-export-pdf">
            <i class="fas fa-file-pdf"></i>
            Export PDF
        </a>

        <a href="{{ route('reports.stock.excel', request()->only(['from_date', 'to_date'])) }}"
           class="sr-export-btn sr-export-excel">
            <i class="fas fa-file-excel"></i>
            Export Excel
        </a>
    </div>
@endsection

@section('summary')

<style>
    .stock-report-page {
        --sr-blue: #1677F2;
        --sr-dark-blue: #075BBA;
        --sr-text: #17324d;
        --sr-muted: #718096;
        --sr-border: #e5edf6;
        padding-bottom: 15px;
    }

    /* Export Buttons */
    .stock-report-page .sr-export-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none !important;
        transition: all .25s ease;
        margin-left: 5px;
        box-shadow: 0 4px 9px rgba(20, 50, 80, .12);
    }

    .stock-report-page .sr-export-pdf {
        color: #fff !important;
        background: linear-gradient(135deg, #ef5350, #c62828);
    }

    .stock-report-page .sr-export-excel {
        color: #fff !important;
        background: linear-gradient(135deg, #27ae60, #16834a);
    }

    .stock-report-page .sr-export-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 14px rgba(20, 50, 80, .18);
    }

    /* KPI Cards */
    .stock-report-page .sr-stat-card {
        position: relative;
        overflow: hidden;
        min-height: 132px;
        padding: 20px;
        border-radius: 16px;
        border: 1px solid rgba(255,255,255,.8);
        transition: all .25s ease;
        box-shadow:
            0 7px 16px rgba(25, 55, 90, .08),
            inset 0 1px 2px rgba(255,255,255,.8);
    }

    .stock-report-page .sr-stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 13px 23px rgba(25, 55, 90, .14);
    }

    .stock-report-page .sr-stat-card:before,
    .stock-report-page .sr-stat-card:after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.28);
        pointer-events: none;
    }

    .stock-report-page .sr-stat-card:before {
        width: 115px;
        height: 115px;
        right: -35px;
        top: -45px;
    }

    .stock-report-page .sr-stat-card:after {
        width: 65px;
        height: 65px;
        right: 35px;
        bottom: -38px;
        background: rgba(255,255,255,.18);
    }

    .stock-report-page .sr-stat-blue {
        background: linear-gradient(135deg, #e8f2ff, #d6e8ff);
    }

    .stock-report-page .sr-stat-green {
        background: linear-gradient(135deg, #e2f8ee, #c9f0dc);
    }

    .stock-report-page .sr-stat-orange {
        background: linear-gradient(135deg, #fff1df, #ffe1bb);
    }

    .stock-report-page .sr-stat-purple {
        background: linear-gradient(135deg, #f0eaff, #dfd4ff);
    }

    .stock-report-page .sr-stat-content {
        position: relative;
        z-index: 2;
    }

    .stock-report-page .sr-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 15px;
    }

    .stock-report-page .sr-stat-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 18px;
        box-shadow: 0 4px 9px rgba(30, 60, 100, .10);
    }

    .stock-report-page .sr-stat-blue .sr-stat-icon {
        background: #c4ddff;
        color: #1765bd;
    }

    .stock-report-page .sr-stat-green .sr-stat-icon {
        background: #bcebd1;
        color: #16834d;
    }

    .stock-report-page .sr-stat-orange .sr-stat-icon {
        background: #ffdbad;
        color: #c27616;
    }

    .stock-report-page .sr-stat-purple .sr-stat-icon {
        background: #d8caff;
        color: #6945c5;
    }

    .stock-report-page .sr-stat-label {
        color: #52677e;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .45px;
    }

    .stock-report-page .sr-stat-value {
        color: #17324d;
        font-size: 25px;
        line-height: 1.2;
        font-weight: 800;
        letter-spacing: -.5px;
    }

    .stock-report-page .sr-stat-note {
        color: #70839a;
        font-size: 11px;
        margin-top: 5px;
        font-weight: 600;
    }

    /* Section Panels */
    .stock-report-page .sr-panel {
        background: #fff;
        border: 1px solid #e7edf5;
        border-radius: 15px;
        box-shadow: 0 5px 16px rgba(30, 60, 90, .06);
        overflow: hidden;
        margin-bottom: 22px;
    }

    .stock-report-page .sr-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 17px 20px;
        border-bottom: 1px solid #eaf0f7;
        background: linear-gradient(110deg, #fff, #f5f9ff);
    }

    .stock-report-page .sr-panel-title {
        display: flex;
        align-items: center;
        gap: 11px;
        margin: 0;
        color: #173b5b;
        font-size: 15px;
        font-weight: 800;
    }

    .stock-report-page .sr-panel-icon {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #e3efff;
        color: #1768c2;
        font-size: 15px;
    }

    .stock-report-page .sr-panel-subtitle {
        color: #8493a6;
        font-size: 11px;
        margin-top: 3px;
        font-weight: 500;
    }

    .stock-report-page .sr-panel-body {
        padding: 18px;
    }

    /* Tables */
    .stock-report-page .sr-table {
        width: 100%;
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
        white-space: nowrap;
    }

    .stock-report-page .sr-table thead th {
        background: #eaf3ff;
        color: #285478;
        border-top: 0;
        border-bottom: 1px solid #dce9f8;
        border-right: 1px solid #e1ebf6;
        padding: 13px 12px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .35px;
        vertical-align: middle;
    }

    .stock-report-page .sr-table thead th:first-child {
        border-radius: 8px 0 0 0;
    }

    .stock-report-page .sr-table thead th:last-child {
        border-radius: 0 8px 0 0;
        border-right: 0;
    }

    .stock-report-page .sr-table tbody td {
        color: #465c72;
        padding: 12px;
        font-size: 12px;
        vertical-align: middle;
        border-top: 1px solid #edf1f6;
        border-right: 1px solid #f0f3f7;
    }

    .stock-report-page .sr-table tbody td:last-child {
        border-right: 0;
    }

    .stock-report-page .sr-table tbody tr {
        transition: background .2s ease;
    }

    .stock-report-page .sr-table tbody tr:hover {
        background: #f5f9ff;
    }

    .stock-report-page .sr-product-name {
        color: #1e4263;
        font-weight: 700;
    }

    .stock-report-page .sr-amount {
        color: #1d4668;
        font-weight: 700;
    }

    .stock-report-page .sr-number {
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    /* Status Pills */
    .stock-report-page .sr-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .stock-report-page .sr-status-danger {
        background: #ffe5e5;
        color: #c0392b;
    }

    .stock-report-page .sr-status-warning {
        background: #fff1d6;
        color: #b9770e;
    }

    .stock-report-page .sr-status-success {
        background: #dcf7e8;
        color: #16834d;
    }

    .stock-report-page .sr-qty-in {
        color: #159653;
        font-weight: 800;
    }

    .stock-report-page .sr-qty-out {
        color: #d64545;
        font-weight: 800;
    }

    .stock-report-page .sr-transaction {
        display: inline-block;
        padding: 5px 9px;
        background: #edf4ff;
        color: #2865a2;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 700;
    }

    /* Empty State */
    .stock-report-page .sr-empty {
        padding: 35px 15px !important;
        text-align: center;
        color: #8a9aab !important;
    }

    .stock-report-page .sr-empty i {
        display: block;
        font-size: 27px;
        color: #b9cce0;
        margin-bottom: 10px;
    }

    /* Pagination */
    .stock-report-page .pagination {
        margin-bottom: 0;
        justify-content: flex-end;
    }

    .stock-report-page .page-link {
        border-radius: 7px !important;
        margin: 0 3px;
        border: 1px solid #e1eaf5;
        color: #2767a5;
        font-size: 12px;
        font-weight: 600;
    }

    .stock-report-page .page-item.active .page-link {
        background: linear-gradient(135deg, #1677F2, #075BBA);
        border-color: #1677F2;
        color: #fff;
    }

    .stock-report-page .sr-pagination {
        padding-top: 15px;
    }

    .stock-report-page .sr-section-divider {
        border: 0;
        border-top: 1px dashed #d9e4f0;
        margin: 25px 0;
    }

    @media(max-width: 767px) {
        .stock-report-page .sr-stat-value {
            font-size: 22px;
        }

        .stock-report-page .sr-panel-header {
            padding: 14px;
        }

        .stock-report-page .sr-panel-body {
            padding: 12px;
        }

        .stock-report-page .sr-export-btn {
            margin: 3px;
            padding: 8px 11px;
            font-size: 11px;
        }
    }
</style>

<div class="stock-report-page">

    {{-- Summary Cards --}}
    <div class="row mb-2">

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="sr-stat-card sr-stat-blue">
                <div class="sr-stat-content">
                    <div class="sr-stat-top">
                        <div class="sr-stat-label">Total Products</div>
                        <div class="sr-stat-icon">
                            <i class="fas fa-boxes"></i>
                        </div>
                    </div>
                    <div class="sr-stat-value">
                        {{ number_format($totalProducts) }}
                    </div>
                    <div class="sr-stat-note">Products in inventory</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="sr-stat-card sr-stat-green">
                <div class="sr-stat-content">
                    <div class="sr-stat-top">
                        <div class="sr-stat-label">Total Stock Quantity</div>
                        <div class="sr-stat-icon">
                            <i class="fas fa-cubes"></i>
                        </div>
                    </div>
                    <div class="sr-stat-value">
                        {{ number_format($totalQuantity, 3) }}
                    </div>
                    <div class="sr-stat-note">Combined current stock</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="sr-stat-card sr-stat-orange">
                <div class="sr-stat-content">
                    <div class="sr-stat-top">
                        <div class="sr-stat-label">Low Stock Products</div>
                        <div class="sr-stat-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </div>
                    <div class="sr-stat-value">
                        {{ number_format($lowStockProducts) }}
                    </div>
                    <div class="sr-stat-note">Products requiring attention</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="sr-stat-card sr-stat-purple">
                <div class="sr-stat-content">
                    <div class="sr-stat-top">
                        <div class="sr-stat-label">Total Stock Value</div>
                        <div class="sr-stat-icon">
                            <i class="fas fa-rupee-sign"></i>
                        </div>
                    </div>
                    <div class="sr-stat-value">
                        ₹{{ number_format($stockValue, 2) }}
                    </div>
                    <div class="sr-stat-note">Current inventory valuation</div>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection

@section('table_title', 'Current Stock Details')

@section('table_content')

<div class="stock-report-page">

    {{-- Current Stock Details --}}
    <div class="sr-panel">
        <div class="sr-panel-header">
            <div>
                <h5 class="sr-panel-title">
                    <span class="sr-panel-icon">
                        <i class="fas fa-warehouse"></i>
                    </span>
                    Current Stock Details
                </h5>
                <div class="sr-panel-subtitle">
                    Product-wise stock availability and valuation
                </div>
            </div>
        </div>

        <div class="sr-panel-body">
            <div class="table-responsive">
                <table class="table sr-table">
                    <thead>
                        <tr>
                            <th>Sr. No.</th>
                            <th>Product</th>
                            <th>Variant</th>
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
                                $available = $inventory->quantity - $inventory->reserved_quantity;
                                $stockAmount = $inventory->quantity * $inventory->average_cost;
                            @endphp

                            <tr>
                                <td class="sr-number">
                                    {{ $inventories->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <span class="sr-product-name">
                                        {{ $inventory->product->product_name ?? 'N/A' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $inventory->variant->variant_name ?? 'N/A' }}
                                </td>

                                <td class="sr-number">
                                    {{ number_format($inventory->opening_stock, 3) }}
                                </td>

                                <td class="sr-number">
                                    {{ number_format($inventory->quantity, 3) }}
                                </td>

                                <td class="sr-number">
                                    {{ number_format($inventory->reserved_quantity, 3) }}
                                </td>

                                <td class="sr-number">
                                    {{ number_format($available, 3) }}
                                </td>

                                <td class="sr-number">
                                    {{ number_format($inventory->minimum_stock, 3) }}
                                </td>

                                <td class="sr-amount">
                                    ₹{{ number_format($inventory->average_cost, 2) }}
                                </td>

                                <td class="sr-amount">
                                    ₹{{ number_format($stockAmount, 2) }}
                                </td>

                                <td>
                                    @if($inventory->quantity <= 0)
                                        <span class="sr-status sr-status-danger">
                                            <i class="fas fa-times-circle"></i>
                                            Out of Stock
                                        </span>
                                    @elseif($inventory->quantity <= $inventory->minimum_stock)
                                        <span class="sr-status sr-status-warning">
                                            <i class="fas fa-exclamation-circle"></i>
                                            Low Stock
                                        </span>
                                    @else
                                        <span class="sr-status sr-status-success">
                                            <i class="fas fa-check-circle"></i>
                                            In Stock
                                        </span>
                                    @endif
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="11" class="sr-empty">
                                    <i class="fas fa-box-open"></i>
                                    No stock records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($inventories->hasPages())
                <div class="sr-pagination">
                    {{ $inventories->links() }}
                </div>
            @endif
        </div>
    </div>

    <hr class="sr-section-divider">

    {{-- Stock Movement History --}}
    <div class="sr-panel">
        <div class="sr-panel-header">
            <div>
                <h5 class="sr-panel-title">
                    <span class="sr-panel-icon">
                        <i class="fas fa-exchange-alt"></i>
                    </span>
                    Stock Movement History
                </h5>
                <div class="sr-panel-subtitle">
                    Complete record of stock inward and outward transactions
                </div>
            </div>
        </div>

        <div class="sr-panel-body">
            <div class="table-responsive">
                <table class="table sr-table">
                    <thead>
                        <tr>
                            <th>Sr. No.</th>
                            <th>Date</th>
                            <th>Product</th>
                            <th>Transaction Type</th>
                            <th>Reference Number</th>
                            <th>Quantity In</th>
                            <th>Quantity Out</th>
                            <th>Before Stock</th>
                            <th>After Stock</th>
                            <th>Unit Cost</th>
                            <th>Total Cost</th>
                            <th>Notes</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($movements as $movement)
                            <tr>
                                <td class="sr-number">
                                    {{ $movements->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ $movement->created_at?->format('d-m-Y h:i A') }}
                                </td>

                                <td>
                                    <span class="sr-product-name">
                                        {{ $movement->inventory->product->product_name ?? 'N/A' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="sr-transaction">
                                        {{ ucfirst(str_replace('_', ' ', $movement->transaction_type)) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $movement->reference_number ?? 'N/A' }}
                                </td>

                                <td class="sr-qty-in">
                                    {{ number_format($movement->quantity_in, 3) }}
                                </td>

                                <td class="sr-qty-out">
                                    {{ number_format($movement->quantity_out, 3) }}
                                </td>

                                <td class="sr-number">
                                    {{ number_format($movement->before_quantity, 3) }}
                                </td>

                                <td class="sr-number">
                                    {{ number_format($movement->after_quantity, 3) }}
                                </td>

                                <td class="sr-amount">
                                    ₹{{ number_format($movement->unit_cost, 2) }}
                                </td>

                                <td class="sr-amount">
                                    ₹{{ number_format($movement->total_cost, 2) }}
                                </td>

                                <td>
                                    {{ $movement->notes ?? '—' }}
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="12" class="sr-empty">
                                    <i class="fas fa-exchange-alt"></i>
                                    No stock movements found for this period.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($movements->hasPages())
                <div class="sr-pagination">
                    {{ $movements->links() }}
                </div>
            @endif
        </div>
    </div>

</div>

@endsection
