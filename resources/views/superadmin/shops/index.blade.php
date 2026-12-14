
@extends('superadmin.layouts.app')

@section('title', 'Shop Management')

@section('content')

<style>
    .shop-page {
        font-family: 'Inter', sans-serif;
    }

    .shop-banner {
        position: relative;
        overflow: hidden;
        border-radius: 16px;
        padding: 27px 30px;
        color: #fff;
        background: linear-gradient(120deg, #123b59, #176b83);
        box-shadow: 0 8px 22px rgba(18, 59, 89, .20);
        margin-bottom: 25px;
    }

    .shop-banner:before,
    .shop-banner:after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
    }

    .shop-banner:before {
        width: 190px;
        height: 190px;
        right: 70px;
        top: -105px;
    }

    .shop-banner:after {
        width: 130px;
        height: 130px;
        right: -25px;
        bottom: -75px;
    }

    .shop-banner h3 {
        font-size: 23px;
        font-weight: 800;
        margin-bottom: 7px;
        position: relative;
        z-index: 1;
    }

    .shop-banner p {
        margin: 0;
        color: rgba(255,255,255,.82);
        font-size: 13px;
        position: relative;
        z-index: 1;
    }

    .shop-banner-icon {
        position: absolute;
        right: 30px;
        top: 22px;
        font-size: 65px;
        opacity: .13;
    }

    .shop-banner-actions {
        position: relative;
        z-index: 2;
        margin-top: 18px;
    }

    .btn-add-shop {
        display: inline-block;
        background: #fff;
        color: #155578;
        border: 0;
        border-radius: 9px;
        padding: 10px 18px;
        font-size: 13px;
        font-weight: 800;
        box-shadow: 0 4px 12px rgba(0,0,0,.13);
        transition: all .2s ease;
    }

    .btn-add-shop:hover {
        color: #123b59;
        background: #eaf5fb;
        transform: translateY(-2px);
    }

    .shop-stat-card {
        position: relative;
        overflow: hidden;
        border: 0;
        border-radius: 15px;
        min-height: 125px;
        padding: 19px;
        margin-bottom: 20px;
        box-shadow: 0 5px 12px rgba(31, 55, 75, .07),
                    inset 0 1px 2px rgba(255,255,255,.8);
        transition: all .25s ease;
    }

    .shop-stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 22px rgba(31, 55, 75, .13);
    }

    .shop-stat-card:after {
        content: "";
        position: absolute;
        width: 105px;
        height: 105px;
        border-radius: 50%;
        right: -30px;
        top: -35px;
        background: rgba(255,255,255,.30);
    }

    .stat-blue { background: linear-gradient(135deg, #e4efff, #cbdfff); }
    .stat-green { background: linear-gradient(135deg, #e0f8ed, #c6efdc); }
    .stat-red { background: linear-gradient(135deg, #ffe9e9, #ffd5d5); }
    .stat-purple { background: linear-gradient(135deg, #f0e9ff, #dfd2ff); }
    .stat-orange { background: linear-gradient(135deg, #fff1df, #ffdfbd); }

    .stat-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: rgba(255,255,255,.72);
        font-size: 19px;
        margin-bottom: 12px;
        box-shadow: 0 3px 7px rgba(0,0,0,.06);
    }

    .stat-label {
        color: #526477;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .45px;
    }

    .stat-value {
        color: #19364f;
        font-size: 25px;
        font-weight: 800;
        line-height: 1.2;
    }

    .shop-panel {
        background: #fff;
        border-radius: 15px;
        border: 1px solid #e8eef4;
        box-shadow: 0 5px 18px rgba(31, 55, 75, .055);
        margin-bottom: 25px;
        overflow: hidden;
    }

    .shop-panel-header {
        padding: 19px 22px;
        border-bottom: 1px solid #edf1f5;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .shop-panel-header h5 {
        color: #183b55;
        font-size: 16px;
        font-weight: 800;
        margin: 0;
    }

    .shop-panel-header p {
        color: #8493a2;
        font-size: 12px;
        margin: 5px 0 0;
    }

    .shop-filter-area {
        padding: 18px 22px;
        background: #fbfdff;
        border-bottom: 1px solid #edf1f5;
    }

    .shop-filter-area .form-control {
        height: 41px;
        border-radius: 9px;
        border: 1px solid #dce6ef;
        font-size: 13px;
        box-shadow: none;
    }

    .shop-filter-area .form-control:focus {
        border-color: #2785b7;
        box-shadow: 0 0 0 3px rgba(39,133,183,.10);
    }

    .btn-shop-primary {
        background: linear-gradient(135deg, #176c91, #155578);
        border: 0;
        color: #fff;
        border-radius: 9px;
        padding: 10px 17px;
        font-size: 13px;
        font-weight: 700;
        box-shadow: 0 4px 9px rgba(21,85,120,.18);
    }

    .btn-shop-primary:hover {
        color: #fff;
        background: linear-gradient(135deg, #125a7b, #104563);
    }

    .btn-shop-light {
        background: #edf4f9;
        color: #31546d;
        border: 1px solid #dce8f0;
        border-radius: 9px;
        padding: 9px 14px;
        font-size: 13px;
        font-weight: 700;
    }

    .shop-table {
        margin-bottom: 0;
    }

    .shop-table thead th {
        background: #edf5fb;
        color: #38566d;
        border-top: 0;
        border-bottom: 1px solid #dfeaf2;
        padding: 14px 13px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        white-space: nowrap;
        letter-spacing: .35px;
    }

    .shop-table tbody td {
        padding: 14px 13px;
        vertical-align: middle;
        color: #526477;
        font-size: 12px;
        border-top: 1px solid #eff3f6;
    }

    .shop-table tbody tr:hover {
        background: #f8fbfe;
    }

    .shop-name {
        color: #183b55;
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .shop-subtext {
        color: #91a0ae;
        font-size: 11px;
    }

    .shop-id {
        display: inline-block;
        background: #eaf2fb;
        color: #28658e;
        padding: 5px 9px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 800;
    }

    .shop-status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .status-active {
        color: #168451;
        background: #e2f7ec;
    }

    .status-inactive {
        color: #c13c45;
        background: #ffe8e9;
    }

    .shop-count {
        display: inline-block;
        min-width: 30px;
        text-align: center;
        padding: 5px 8px;
        border-radius: 7px;
        background: #f0f5fa;
        color: #315b78;
        font-weight: 800;
    }

    .shop-action-buttons {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .btn-shop-edit,
    .btn-shop-activate,
    .btn-shop-deactivate {
        display: inline-block;
        border: 0;
        border-radius: 7px;
        padding: 7px 10px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        text-decoration: none !important;
    }

    .btn-shop-edit {
        background: #e6f1ff;
        color: #28658e;
    }

    .btn-shop-edit:hover {
        background: #d4e7ff;
        color: #174d78;
    }

    .btn-shop-activate {
        background: #e2f7ec;
        color: #168451;
    }

    .btn-shop-activate:hover {
        background: #c9efda;
        color: #10683e;
    }

    .btn-shop-deactivate {
        background: #ffe8e9;
        color: #c13c45;
    }

    .btn-shop-deactivate:hover {
        background: #ffd5d8;
        color: #a32933;
    }

    .shop-action-buttons form {
        margin: 0;
    }

    .shop-empty {
        padding: 55px 15px !important;
        text-align: center;
    }

    .shop-empty i {
        font-size: 38px;
        color: #b7c8d6;
        margin-bottom: 12px;
    }

    .shop-empty h6 {
        color: #34536b;
        font-weight: 800;
    }

    .shop-empty p {
        color: #91a0ae;
        font-size: 12px;
        margin-bottom: 0;
    }

    .shop-pagination {
        padding: 17px 22px;
        border-top: 1px solid #edf1f5;
    }

    .shop-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .shop-pagination .pagination {
        margin-bottom: 0;
    }

    .shop-pagination .page-link {
        color: #28658e;
        border-radius: 7px;
        margin: 0 2px;
        border-color: #e2ebf2;
        font-size: 12px;
    }

    .shop-pagination .page-item.active .page-link {
        background: #176c91;
        border-color: #176c91;
        color: #fff;
    }

    @media(max-width: 767px) {
        .shop-banner {
            padding: 23px 20px;
        }

        .shop-banner h3 {
            font-size: 19px;
        }

        .shop-banner-icon {
            right: 15px;
            font-size: 48px;
        }

        .shop-panel-header {
            align-items: flex-start;
        }

        .shop-table {
            min-width: 1100px;
        }
    }
</style>

<div class="container-fluid shop-page">

    {{-- Page Banner --}}
    <div class="shop-banner">

        <i class="fas fa-store-alt shop-banner-icon"></i>

        <h3>
            <i class="fas fa-store mr-2"></i>
            SHOP MANAGEMENT
        </h3>

        <p>
            Manage registered paint shops, shop owners, branches and shop status from one place.
        </p>

        <div class="shop-banner-actions">
            <a href="{{ route('superadmin.shops.create') }}" class="btn btn-add-shop">
                <i class="fas fa-plus-circle mr-1"></i>
                Add New Shop
            </a>
        </div>

    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- KPI Cards --}}
    <div class="row">

        <div class="col-xl col-md-4 col-6">
            <div class="shop-stat-card stat-blue">
                <div class="stat-icon text-primary">
                    <i class="fas fa-store"></i>
                </div>
                <div class="stat-label">Total Shops</div>
                <div class="stat-value">{{ number_format($totalShops) }}</div>
            </div>
        </div>

        <div class="col-xl col-md-4 col-6">
            <div class="shop-stat-card stat-green">
                <div class="stat-icon text-success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-label">Active Shops</div>
                <div class="stat-value">{{ number_format($activeShops) }}</div>
            </div>
        </div>

        <div class="col-xl col-md-4 col-6">
            <div class="shop-stat-card stat-red">
                <div class="stat-icon text-danger">
                    <i class="fas fa-ban"></i>
                </div>
                <div class="stat-label">Inactive Shops</div>
                <div class="stat-value">{{ number_format($inactiveShops) }}</div>
            </div>
        </div>

        <div class="col-xl col-md-4 col-6">
            <div class="shop-stat-card stat-purple">
                <div class="stat-icon" style="color:#7553c7;">
                    <i class="fas fa-code-branch"></i>
                </div>
                <div class="stat-label">Total Branches</div>
                <div class="stat-value">{{ number_format($totalBranches) }}</div>
            </div>
        </div>

        <div class="col-xl col-md-4 col-6">
            <div class="shop-stat-card stat-orange">
                <div class="stat-icon" style="color:#d47a20;">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="stat-label">Shop Admins</div>
                <div class="stat-value">{{ number_format($totalShopAdmins) }}</div>
            </div>
        </div>

    </div>

    {{-- Shops Directory --}}
    <div class="shop-panel">

        <div class="shop-panel-header">
            <div>
                <h5>
                    <i class="fas fa-list-ul mr-2 text-primary"></i>
                    Registered Shops Directory
                </h5>
                <p>Search and manage all shops registered in ZapPaintPro.</p>
            </div>

            <div>
                <span class="badge badge-light p-2">
                    {{ $shops->total() }} Shops Found
                </span>
            </div>
        </div>

        {{-- Search & Filters --}}
        <div class="shop-filter-area">

            <form method="GET" action="{{ route('superadmin.shops.index') }}">

                <div class="row align-items-end">

                    <div class="col-lg-7 col-md-6 mb-2 mb-md-0">
                        <label class="small font-weight-bold text-secondary">
                            Search Shops
                        </label>

                        <div class="input-group">

                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white border-right-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                            </div>

                            <input
                                type="text"
                                name="search"
                                class="form-control border-left-0"
                                placeholder="Search shop name, legal name, GSTIN, phone or email..."
                                value="{{ request('search') }}"
                            >

                        </div>
                    </div>

                    <div class="col-lg-3 col-md-3 col-7 mb-2 mb-md-0">
                        <label class="small font-weight-bold text-secondary">
                            Shop Status
                        </label>

                        <select name="status" class="form-control">

                            <option value="">All Status</option>

                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>
                    </div>

                    <div class="col-lg-2 col-md-3 col-5">
                        <button type="submit" class="btn btn-shop-primary btn-block">
                            <i class="fas fa-filter mr-1"></i>
                            Filter
                        </button>
                    </div>

                </div>

                @if(request()->filled('search') || request()->filled('status'))
                    <div class="mt-3">
                        <a href="{{ route('superadmin.shops.index') }}" class="btn btn-shop-light btn-sm">
                            <i class="fas fa-redo-alt mr-1"></i>
                            Clear Filters
                        </a>
                    </div>
                @endif

            </form>

        </div>

        {{-- Shops Table --}}
        <div class="table-responsive">

            <table class="table shop-table">

                <thead>
                    <tr>
                        <th>Shop ID</th>
                        <th>Shop Details</th>
                        <th>Shop Owner / Admin</th>
                        <th>Mobile</th>
                        <th>GSTIN</th>
                        <th>Branches</th>
                        <th>Users</th>
                        <th>Status</th>
                        <th>Registered On</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($shops as $shop)

                        <tr>

                            <td>
                                <span class="shop-id">#{{ $shop->id }}</span>
                            </td>

                            <td>
                                <div class="shop-name">
                                    {{ $shop->shop_name }}
                                </div>

                                <div class="shop-subtext">
                                    {{ $shop->legal_name ?: 'Legal name not added' }}
                                </div>
                            </td>

                            <td>

                                @if($shop->mainAdmin)

                                    <div class="font-weight-bold text-dark">
                                        {{ $shop->mainAdmin->name }}
                                    </div>

                                    <div class="shop-subtext">
                                        {{ $shop->mainAdmin->email ?: 'Email not available' }}
                                    </div>

                                @else

                                    <span class="text-muted">Not assigned</span>

                                @endif

                            </td>

                            <td>
                                {{ $shop->phone ?: '—' }}
                            </td>

                            <td>
                                {{ $shop->gstin ?: '—' }}
                            </td>

                            <td>
                                <span class="shop-count">
                                    {{ $shop->branches_count }}
                                </span>
                            </td>

                            <td>
                                <span class="shop-count">
                                    {{ $shop->users_count }}
                                </span>
                            </td>

                            <td>

                                @if($shop->is_active)

                                    <span class="shop-status status-active">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Active
                                    </span>

                                @else

                                    <span class="shop-status status-inactive">
                                        <i class="fas fa-times-circle mr-1"></i>
                                        Inactive
                                    </span>

                                @endif

                            </td>

                            <td>
                                <span class="text-dark">
                                    {{ $shop->created_at ? $shop->created_at->format('d M Y') : '—' }}
                                </span>

                                <div class="shop-subtext">
                                    {{ $shop->created_at ? $shop->created_at->format('h:i A') : '' }}
                                </div>
                            </td>

                            {{-- ACTION BUTTONS --}}
                            <td>

                                <div class="shop-action-buttons">

                                    {{-- Edit --}}
                                    <a href="{{ route('superadmin.shops.edit', $shop->id) }}"
                                       class="btn-shop-edit"
                                       title="Edit Shop">

                                        <i class="fas fa-edit mr-1"></i>
                                        Edit

                                    </a>
{{-- Subscription Assignment --}}
<a href="{{ route('superadmin.shops.subscription', $shop->id) }}"
   class="btn-shop-edit"
   title="Assign or Upgrade Subscription"
   style="background:#fff0d9;color:#a76513;">

    <i class="fas fa-crown mr-1"></i>
     Assign Plan

</a>
                                    {{-- Deactivate --}}
                                    @if($shop->is_active)

                                        <form method="POST"
                                              action="{{ route('superadmin.shops.status', $shop->id) }}"
                                              onsubmit="return confirm('Are you sure you want to deactivate this shop? All users of this shop will be blocked from accessing the system.');">

                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="status" value="inactive">

                                            <button type="submit" class="btn-shop-deactivate">
                                                <i class="fas fa-ban mr-1"></i>
                                                Deactivate
                                            </button>

                                        </form>

                                    {{-- Activate --}}
                                    @else

                                        <form method="POST"
                                              action="{{ route('superadmin.shops.status', $shop->id) }}"
                                              onsubmit="return confirm('Are you sure you want to activate this shop?');">

                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="status" value="active">

                                            <button type="submit" class="btn-shop-activate">
                                                <i class="fas fa-check-circle mr-1"></i>
                                                Activate
                                            </button>

                                        </form>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="10" class="shop-empty">

                                <i class="fas fa-store-alt d-block"></i>

                                <h6>No Shops Found</h6>

                                <p>
                                    No shops match your search or filter criteria.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($shops->hasPages())

            <div class="shop-pagination">
                {{ $shops->links() }}
            </div>

        @endif

    </div>

</div>

@endsection
