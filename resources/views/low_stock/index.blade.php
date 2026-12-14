
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 low-stock-page">

<style>
    .low-stock-page {
        --primary: #205c5b;
        --primary-dark: #173943;
        --primary-light: #277c73;
        --orange: #f47738;
        --border: #e5eceb;
        --text: #24343b;
    }

    /* HEADER */
    .low-stock-header {
        position: relative;
        overflow: hidden;
        background: linear-gradient(115deg,#173943 0%,#205c5b 54%,#277c73 100%);
        color: #fff;
        border-radius: 22px;
        padding: 27px 30px;
        box-shadow: 0 12px 30px rgba(23,57,67,.16);
    }

    .low-stock-header:after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        border-radius: 50%;
        right: -65px;
        top: -120px;
        background: rgba(255,255,255,.07);
    }

    .low-stock-header-content {
        position: relative;
        z-index: 2;
    }

    .low-stock-title {
        font-size: 24px;
        font-weight: 800;
        color: #fff;
        margin-bottom: 7px;
    }

    .low-stock-subtitle {
        font-size: 13px;
        color: rgba(255,255,255,.78);
        margin: 0;
    }

    .low-stock-header-icon {
        width: 58px;
        height: 58px;
        flex: 0 0 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,.15);
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 18px;
        color: #fff;
        font-size: 24px;
        box-shadow: 0 7px 18px rgba(0,0,0,.10);
    }

    /* HEADER COUNT */
    .low-stock-total {
        min-width: 155px;
        padding: 14px 20px;
        border-radius: 16px;
        text-align: center;
        background: rgba(255,255,255,.13);
        border: 1px solid rgba(255,255,255,.18);
        backdrop-filter: blur(5px);
    }

    .low-stock-total-label {
        color: rgba(255,255,255,.78);
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 3px;
    }

    .low-stock-total-number {
        color: #fff;
        font-size: 30px;
        font-weight: 800;
        line-height: 1.2;
    }

    /* MAIN CARD */
    .low-stock-card {
        border: 1px solid var(--border);
        border-radius: 22px;
        background: #fff;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(23,57,67,.07);
    }

    .low-stock-card-header {
        padding: 22px 25px;
        background: linear-gradient(135deg,#fff,#f4faf8);
        border-bottom: 1px solid var(--border);
    }

    .low-stock-card-title {
        color: #173943;
        font-size: 17px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .low-stock-card-subtitle {
        color: #87969a;
        font-size: 12px;
    }

    .low-stock-heading-icon {
        width: 42px;
        height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: #fff0e9;
        color: #e56b32;
        font-size: 17px;
        margin-right: 12px;
    }

    /* TABLE */
    .low-stock-table {
        margin-bottom: 0;
        min-width: 850px;
    }

    .low-stock-table thead th {
        background: #f5f9f8;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .55px;
        color: #718187;
        font-weight: 800;
        white-space: nowrap;
        padding: 16px 14px;
        border-top: none;
        border-bottom: 1px solid #e8efed;
    }

    .low-stock-table td {
        vertical-align: middle;
        padding: 16px 14px;
        border-top: 1px solid #edf2f1;
        color: #52636a;
        font-size: 13px;
    }

    .low-stock-table tbody tr {
        transition: background .2s ease;
    }

    .low-stock-table tbody tr:hover {
        background: #f7fbf9;
    }

    .low-stock-product-name {
        color: #263b42;
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .low-stock-inventory-id {
        color: #91a0a5;
        font-size: 11px;
    }

    /* STOCK BADGES */
    .stock-badge,
    .minimum-badge,
    .shortage-badge {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
    }

    .stock-badge {
        background: #fff0ed;
        color: #c24136;
        border: 1px solid #f8d9d4;
    }

    .minimum-badge {
        background: #fff7e6;
        color: #a66a12;
        border: 1px solid #f6e7bf;
    }

    .shortage-badge {
        background: #fff0e8;
        color: #df642e;
        border: 1px solid #f7d8c8;
    }

    .low-stock-status {
        display: inline-block;
        background: #fff0ed;
        color: #c24136;
        border: 1px solid #f8d9d4;
        border-radius: 30px;
        padding: 7px 12px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .low-stock-status i {
        font-size: 9px;
        margin-right: 5px;
    }

    /* EMPTY STATE */
    .low-stock-empty {
        padding: 55px 20px !important;
        text-align: center;
    }

    .low-stock-empty-icon {
        width: 75px;
        height: 75px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 17px;
        border-radius: 23px;
        background: #eaf6ef;
        color: #25845c;
        font-size: 31px;
        box-shadow: 0 7px 18px rgba(37,132,92,.09);
    }

    .low-stock-empty-title {
        color: #25845c;
        font-weight: 800;
        font-size: 17px;
        margin-bottom: 7px;
    }

    .low-stock-empty-text {
        color: #87969a;
        font-size: 13px;
        margin-bottom: 0;
    }

    /* PAGINATION */
    .low-stock-footer {
        padding: 18px 24px;
        background: #fff;
        border-top: 1px solid #edf2f1;
    }

    .low-stock-footer nav {
        margin-bottom: 0;
    }

    .low-stock-footer .pagination {
        margin-bottom: 0;
    }

    .low-stock-footer .page-link {
        color: #205c5b;
        border-color: #e4ecea;
        border-radius: 8px;
        margin: 0 2px;
    }

    .low-stock-footer .page-item.active .page-link {
        background: #205c5b;
        border-color: #205c5b;
        color: #fff;
    }

    /* RESPONSIVE */
    @media(max-width:768px) {
        .low-stock-header {
            padding: 20px;
        }

        .low-stock-title {
            font-size: 20px;
        }

        .low-stock-card-header {
            padding: 18px;
        }

        .low-stock-total {
            margin-top: 16px;
            min-width: 130px;
        }

        .low-stock-total-number {
            font-size: 25px;
        }

        .low-stock-table td,
        .low-stock-table th {
            padding: 13px 11px;
        }
    }

    @media(max-width:480px) {
        .low-stock-header-icon {
            width: 48px;
            height: 48px;
            flex-basis: 48px;
            font-size: 20px;
        }

        .low-stock-header-content > .d-flex {
            align-items: flex-start !important;
        }
    }
</style>

{{-- PAGE HEADER --}}
<div class="low-stock-header mb-4">
    <div class="low-stock-header-content d-flex justify-content-between align-items-center flex-wrap">

        <div class="d-flex align-items-center">
            <div class="low-stock-header-icon mr-3">
                <i class="fas fa-exclamation-triangle"></i>
            </div>

            <div>
                <h3 class="low-stock-title">
                    Low Stock Alerts
                </h3>
                <p class="low-stock-subtitle">
                    Monitor products that are below their minimum stock level.
                </p>
            </div>
        </div>

        <div class="low-stock-total">
            <div class="low-stock-total-label">
                <i class="fas fa-boxes mr-1"></i>
                Total Low Stock Items
            </div>
            <div class="low-stock-total-number">
                {{ $totalLowStock }}
            </div>
        </div>

    </div>
</div>

{{-- TABLE CARD --}}
<div class="low-stock-card">

    <div class="low-stock-card-header">
        <div class="d-flex align-items-center">
            <div class="low-stock-heading-icon">
                <i class="fas fa-boxes"></i>
            </div>

            <div>
                <h5 class="low-stock-card-title">
                    Low Stock Inventory
                </h5>
                <div class="low-stock-card-subtitle">
                    Products that require stock replenishment.
                </div>
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">

            <table class="table low-stock-table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Variant</th>
                        <th>Batch</th>
                        <th>Current Stock</th>
                        <th>Minimum Stock</th>
                        <th>Shortage</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($lowStocks as $stock)
                        <tr>
                            <td class="font-weight-bold text-muted">
                                {{ $lowStocks->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="low-stock-product-name">
                                    {{ $stock->product?->product_name ?? 'N/A' }}
                                </div>
                                <small class="low-stock-inventory-id">
                                    <i class="fas fa-barcode mr-1"></i>
                                    Inventory ID: {{ $stock->id }}
                                </small>
                            </td>

                            <td>
                                {{ $stock->product_variant_id ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $stock->product_batch_id ?? 'N/A' }}
                            </td>

                            <td>
                                <span class="stock-badge">
                                    <i class="fas fa-cubes mr-1"></i>
                                    {{ number_format((float)$stock->quantity, 3) }}
                                </span>
                            </td>

                            <td>
                                <span class="minimum-badge">
                                    {{ number_format((float)$stock->minimum_stock, 3) }}
                                </span>
                            </td>

                            <td>
                                <span class="shortage-badge">
                                    <i class="fas fa-arrow-down mr-1"></i>
                                    {{ number_format(max((float)$stock->minimum_stock - (float)$stock->quantity, 0), 3) }}
                                </span>
                            </td>

                            <td>
                                <span class="low-stock-status">
                                    <i class="fas fa-circle"></i>
                                    Low Stock
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="low-stock-empty">
                                <div class="low-stock-empty-icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>

                                <h5 class="low-stock-empty-title">
                                    All Stock Levels Healthy
                                </h5>

                                <p class="low-stock-empty-text">
                                    No products are currently below minimum stock.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

    {{-- PAGINATION --}}
    @if($lowStocks->hasPages())
        <div class="low-stock-footer">
            {{ $lowStocks->links() }}
        </div>
    @endif

</div>

</div>
@endsection
