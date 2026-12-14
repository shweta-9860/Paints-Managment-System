
@extends('layouts.app')

@section('title', 'Stock Ledger')
@section('page_title', 'Stock Ledger')
@section('page_subtitle', 'Complete inventory transaction history')

@push('styles')
<style>
    .ledger-page {
        padding-bottom: 30px;
        font-family: 'DM Sans', 'Manrope', sans-serif;
    }

    /* PAGE BANNER - DEEP OCEAN BLUE */
    .ledger-hero {
        position: relative;
        overflow: hidden;
        border-radius: 22px;
        padding: 30px 32px;
        margin-bottom: 25px;
        color: #fff;
        background: linear-gradient(
            115deg,
            #082F52 0%,
            #075B83 55%,
            #0B7894 100%
        );
        box-shadow:
            0 12px 28px rgba(8, 47, 82, .20),
            0 4px 8px rgba(8, 47, 82, .08);
    }

    .ledger-hero::before {
        content: '';
        position: absolute;
        width: 230px;
        height: 230px;
        border-radius: 50%;
        right: 90px;
        top: -145px;
        background: rgba(255,255,255,.07);
    }

    .ledger-hero::after {
        content: '';
        position: absolute;
        width: 170px;
        height: 170px;
        border-radius: 50%;
        right: -45px;
        bottom: -105px;
        background: rgba(255,255,255,.08);
    }

    .ledger-hero-content {
        position: relative;
        z-index: 2;
    }

    .ledger-hero h2 {
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 8px;
        color: #fff;
    }

    .ledger-hero p {
        margin: 0;
        color: rgba(255,255,255,.82);
        font-size: 13px;
    }

    .ledger-hero-icon {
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
        background: rgba(255,255,255,.13);
        border: 1px solid rgba(255,255,255,.18);
        color: #fff;
        font-size: 36px;
        z-index: 2;
    }

    /* SUMMARY CARDS */
    .ledger-stat-card {
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(30, 50, 70, .05);
        border-radius: 19px;
        padding: 20px;
        min-height: 125px;
        margin-bottom: 20px;
        box-shadow: 0 7px 18px rgba(25, 45, 65, .07);
        transition: all .25s ease;
    }

    .ledger-stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(25, 45, 65, .12);
    }

    .ledger-stat-card::after {
        content: '';
        position: absolute;
        width: 105px;
        height: 105px;
        border-radius: 50%;
        right: -30px;
        bottom: -45px;
        background: rgba(255,255,255,.45);
    }

    .ledger-stat-card.orange {
        background: linear-gradient(135deg, #fff8f0, #ffead9);
    }

    .ledger-stat-card.blue {
        background: linear-gradient(135deg, #f5f9ff, #e5effb);
    }

    .ledger-stat-card.green {
        background: linear-gradient(135deg, #f3fcf8, #e0f3eb);
    }

    .ledger-stat-card.purple {
        background: linear-gradient(135deg, #faf8ff, #eeeaff);
    }

    .ledger-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        z-index: 1;
    }

    .ledger-stat-label {
        color: #687581;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 9px;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    .ledger-stat-description {
        color: #7d8a91;
        font-size: 11px;
        margin: 0;
    }

    .ledger-stat-icon {
        width: 45px;
        height: 45px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        background: rgba(255,255,255,.72);
        box-shadow: 0 4px 10px rgba(30,50,70,.06);
    }

    .orange .ledger-stat-icon { color: #ed873d; }
    .blue .ledger-stat-icon { color: #5285c6; }
    .green .ledger-stat-icon { color: #319b70; }
    .purple .ledger-stat-icon { color: #8770c5; }

    /* MAIN PANEL */
    .ledger-panel {
        background: #fff;
        border: 1px solid #edf0f2;
        border-radius: 21px;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(30, 50, 70, .065);
    }

    .ledger-panel-header {
        padding: 21px 24px;
        border-bottom: 1px solid #edf0f2;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
    }

    .ledger-panel-title {
        display: flex;
        align-items: center;
        color: #203e46;
        font-size: 17px;
        font-weight: 800;
        margin: 0;
    }

    .ledger-panel-title i {
        color: #075B83;
        margin-right: 10px;
        font-size: 19px;
    }

    .ledger-panel-subtitle {
        color: #87939b;
        font-size: 12px;
        margin: 5px 0 0 29px;
    }

    .ledger-panel-body {
        padding: 23px 24px;
    }

    /* BUTTON */
    .ledger-btn {
        border-radius: 10px;
        padding: 9px 15px;
        font-size: 12px;
        font-weight: 700;
        transition: all .2s ease;
    }

    .ledger-btn-back {
        background: #fff;
        color: #075B83;
        border: 1px solid #d5e6ee;
        box-shadow: 0 4px 9px rgba(7,91,131,.05);
    }

    .ledger-btn-back:hover {
        background: #edf7fb;
        color: #082F52;
        border-color: #9fc9da;
        transform: translateY(-1px);
        box-shadow: 0 5px 12px rgba(7,91,131,.10);
    }

    /* SEARCH */
    .ledger-search {
        max-width: 410px;
        margin-bottom: 20px;
    }

    .ledger-search .form-control {
        height: 42px;
        border-radius: 10px 0 0 10px;
        border: 1px solid #e4e9ed;
        font-size: 13px;
        box-shadow: none;
    }

    .ledger-search .form-control:focus {
        border-color: #0B7894;
        box-shadow: 0 0 0 3px rgba(11,120,148,.10);
    }

    .ledger-search .btn {
        border-radius: 0 10px 10px 0;
        background: linear-gradient(135deg, #075B83, #0B7894);
        border-color: #075B83;
        color: #fff;
        padding: 0 17px;
        transition: all .2s ease;
    }

    .ledger-search .btn:hover {
        background: linear-gradient(135deg, #082F52, #075B83);
        border-color: #082F52;
    }

    /* TABLE */
    .ledger-table {
        margin-bottom: 0;
        white-space: nowrap;
    }

    .ledger-table thead th {
        background: #edf5f9;
        color: #164b66;
        border-top: 0;
        border-bottom: 1px solid #dceaf1;
        padding: 13px 12px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .35px;
        vertical-align: middle;
    }

    .ledger-table tbody td {
        padding: 13px 12px;
        font-size: 12px;
        color: #52616b;
        vertical-align: middle;
        border-top: 1px solid #edf1f2;
    }

    .ledger-table tbody tr {
        transition: background .2s ease;
    }

    .ledger-table tbody tr:hover {
        background: #f4f9fc;
    }

    .ledger-product-name {
        color: #263f48;
        font-weight: 700;
    }

    .ledger-date {
        color: #52616b;
        font-weight: 600;
    }

    .ledger-reference {
        color: #71818a;
        font-weight: 600;
    }

    .ledger-transaction-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        color: #075B83;
        background: #e6f2f8;
    }

    .ledger-stock-in {
        color: #21845c !important;
        font-weight: 800;
    }

    .ledger-stock-out {
        color: #d45d5d !important;
        font-weight: 800;
    }

    .ledger-after {
        color: #075B83;
        font-weight: 800;
    }

    .ledger-empty {
        padding: 45px 15px !important;
        color: #89969d !important;
    }

    .ledger-empty i {
        display: block;
        font-size: 34px;
        color: #b5c6c4;
        margin-bottom: 12px;
    }

    /* PAGINATION */
    .ledger-pagination {
        padding-top: 20px;
    }

    .ledger-pagination .pagination {
        margin-bottom: 0;
        flex-wrap: wrap;
    }

    .ledger-pagination .page-link {
        color: #075B83;
        border-radius: 7px;
        margin: 0 2px;
        border-color: #dceaf1;
        font-size: 12px;
        transition: all .2s ease;
    }

    .ledger-pagination .page-link:hover {
        background: #edf7fb;
        border-color: #a9cddd;
        color: #082F52;
    }

    .ledger-pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #075B83, #0B7894);
        border-color: #075B83;
        color: #fff;
    }

    @media (max-width: 767px) {
        .ledger-hero {
            padding: 24px 22px;
        }

        .ledger-hero h2 {
            font-size: 21px;
        }

        .ledger-hero-icon {
            width: 58px;
            height: 58px;
            right: 18px;
            font-size: 25px;
        }

        .ledger-panel-header {
            padding: 18px;
            align-items: flex-start;
        }

        .ledger-panel-header > div:last-child {
            margin-top: 14px;
        }

        .ledger-panel-body {
            padding: 18px;
        }
    }
</style>
@endpush

@section('content')

<div class="container-fluid ledger-page">

    {{-- PAGE BANNER --}}
    <div class="ledger-hero">
        <div class="ledger-hero-content">
            <h2><i class="fas fa-book mr-2"></i> Stock Ledger Overview</h2>
            <p>Track every stock movement, transaction reference and inventory quantity change.</p>
        </div>

        <div class="ledger-hero-icon">
            <i class="fas fa-book-open"></i>
        </div>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="row">

        <div class="col-xl-3 col-md-6">
            <div class="ledger-stat-card orange">
                <div class="ledger-stat-top">
                    <div>
                        <div class="ledger-stat-label">Stock Ledger</div>
                        <p class="ledger-stat-description">Complete transaction history</p>
                    </div>
                    <div class="ledger-stat-icon">
                        <i class="fas fa-book"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="ledger-stat-card blue">
                <div class="ledger-stat-top">
                    <div>
                        <div class="ledger-stat-label">Stock In</div>
                        <p class="ledger-stat-description">Incoming stock transactions</p>
                    </div>
                    <div class="ledger-stat-icon">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="ledger-stat-card green">
                <div class="ledger-stat-top">
                    <div>
                        <div class="ledger-stat-label">Stock Out</div>
                        <p class="ledger-stat-description">Outgoing stock transactions</p>
                    </div>
                    <div class="ledger-stat-icon">
                        <i class="fas fa-arrow-up"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="ledger-stat-card purple">
                <div class="ledger-stat-top">
                    <div>
                        <div class="ledger-stat-label">Stock Balance</div>
                        <p class="ledger-stat-description">Before and after movement tracking</p>
                    </div>
                    <div class="ledger-stat-icon">
                        <i class="fas fa-scale-balanced"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- STOCK MOVEMENT PANEL --}}
    <div class="ledger-panel">

        <div class="ledger-panel-header">

            <div>
                <h3 class="ledger-panel-title">
                    <i class="fas fa-clock-rotate-left"></i>
                    Stock Movement History
                </h3>
                <p class="ledger-panel-subtitle">
                    Complete record of inventory transactions
                </p>
            </div>

            <div>
                <a href="{{ route('inventory.index') }}"
                   class="btn ledger-btn ledger-btn-back">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Back to Inventory
                </a>
            </div>

        </div>

        <div class="ledger-panel-body">

            {{-- SEARCH --}}
            <form method="GET"
                  action="{{ url()->current() }}"
                  class="ledger-search">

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

                <table class="table ledger-table">

                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Product</th>
                            <th>Transaction</th>
                            <th>Reference</th>
                            <th>Stock In</th>
                            <th>Stock Out</th>
                            <th>Before</th>
                            <th>After</th>
                            <th>Unit Cost</th>
                            <th>Total Cost</th>
                            <th>User</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($ledgers as $ledger)

                        <tr>
                            <td>
                                <span class="ledger-date">
                                    {{ $ledger->created_at->format('d-m-Y H:i') }}
                                </span>
                            </td>

                            <td>
                                <span class="ledger-product-name">
                                    {{ $ledger->inventory?->product?->product_name ?? 'N/A' }}
                                </span>
                            </td>

                            <td>
                                <span class="ledger-transaction-badge">
                                    {{ ucfirst(str_replace('_', ' ', $ledger->transaction_type)) }}
                                </span>
                            </td>

                            <td>
                                <span class="ledger-reference">
                                    {{ $ledger->reference_number ?? '-' }}
                                </span>
                            </td>

                            <td class="ledger-stock-in">
                                {{ number_format($ledger->quantity_in, 3) }}
                            </td>

                            <td class="ledger-stock-out">
                                {{ number_format($ledger->quantity_out, 3) }}
                            </td>

                            <td>
                                {{ number_format($ledger->before_quantity, 3) }}
                            </td>

                            <td>
                                <span class="ledger-after">
                                    {{ number_format($ledger->after_quantity, 3) }}
                                </span>
                            </td>

                            <td>
                                ₹{{ number_format($ledger->unit_cost, 2) }}
                            </td>

                            <td>
                                <strong>
                                    ₹{{ number_format($ledger->total_cost, 2) }}
                                </strong>
                            </td>

                            <td>
                                {{ $ledger->user->name ?? 'System' }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="11" class="text-center ledger-empty">
                                <i class="fas fa-book-open"></i>
                                <strong>No stock transactions found.</strong>
                                <div class="small mt-1">
                                    Stock movement records will appear here when transactions are created.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="ledger-pagination">
                {{ $ledgers->appends(request()->query())->links('pagination::bootstrap-4') }}
            </div>

        </div>

    </div>

</div>

@endsection
