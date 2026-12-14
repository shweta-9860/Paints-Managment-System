
@extends('superadmin.layouts.app')

@section('title', 'Branch Management')

@section('content')

<style>
    .branch-page {
        padding: 5px 0 25px;
        color: #263746;
    }

    .branch-banner {
        position: relative;
        overflow: hidden;
        padding: 28px 30px;
        border-radius: 18px;
        color: #fff;
        background: linear-gradient(120deg, #123b59, #176b87, #168c91);
        box-shadow: 0 12px 28px rgba(16, 67, 91, .22);
        margin-bottom: 25px;
    }

    .branch-banner:before,
    .branch-banner:after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
    }

    .branch-banner:before {
        width: 190px;
        height: 190px;
        right: 90px;
        top: -105px;
    }

    .branch-banner:after {
        width: 125px;
        height: 125px;
        right: -25px;
        bottom: -65px;
    }

    .branch-banner h2 {
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .branch-banner p {
        margin: 0;
        color: rgba(255,255,255,.82);
        font-size: 13px;
    }

    .branch-banner-icon {
        width: 62px;
        height: 62px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,.16);
        border: 1px solid rgba(255,255,255,.22);
        border-radius: 17px;
        font-size: 27px;
    }

    .branch-kpi {
        position: relative;
        overflow: hidden;
        min-height: 125px;
        padding: 19px;
        border-radius: 16px;
        border: 1px solid rgba(0,0,0,.035);
        box-shadow: 0 7px 18px rgba(30,60,80,.09),
                    inset 0 1px 0 rgba(255,255,255,.8);
        transition: .25s;
    }

    .branch-kpi:hover {
        transform: translateY(-4px);
        box-shadow: 0 13px 25px rgba(30,60,80,.15);
    }

    .branch-kpi:after {
        content: "";
        position: absolute;
        width: 105px;
        height: 105px;
        right: -32px;
        top: -35px;
        border-radius: 50%;
        background: rgba(255,255,255,.30);
    }

    .kpi-blue { background: linear-gradient(135deg,#dceeff,#c8e3ff); }
    .kpi-green { background: linear-gradient(135deg,#d9f8e9,#c0f0d9); }
    .kpi-red { background: linear-gradient(135deg,#ffe4e5,#ffd1d5); }
    .kpi-purple { background: linear-gradient(135deg,#eee5ff,#ddd0ff); }

    .kpi-content {
        position: relative;
        z-index: 1;
    }

    .kpi-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: rgba(255,255,255,.75);
        font-size: 18px;
        margin-bottom: 12px;
        box-shadow: 0 4px 9px rgba(0,0,0,.06);
    }

    .kpi-value {
        font-size: 25px;
        font-weight: 800;
        line-height: 1.2;
        color: #18374b;
    }

    .kpi-label {
        color: #526b7c;
        font-size: 12px;
        font-weight: 700;
        margin-top: 4px;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    .branch-panel {
        background: #fff;
        border-radius: 17px;
        border: 1px solid #e9eff4;
        box-shadow: 0 7px 22px rgba(31,65,88,.07);
        overflow: hidden;
        margin-top: 25px;
    }

    .branch-panel-header {
        padding: 20px 23px;
        border-bottom: 1px solid #edf1f5;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .branch-panel-title {
        font-size: 17px;
        font-weight: 800;
        color: #203c50;
        margin: 0;
    }

    .branch-panel-subtitle {
        color: #8494a1;
        font-size: 12px;
        margin-top: 4px;
    }

    .branch-primary-btn {
        background: linear-gradient(135deg,#176b91,#168b9a);
        color: #fff !important;
        border: none;
        border-radius: 9px;
        padding: 10px 17px;
        font-size: 12px;
        font-weight: 700;
        box-shadow: 0 5px 12px rgba(23,107,145,.20);
    }

    .branch-primary-btn:hover {
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(23,107,145,.28);
    }

    .branch-filter {
        padding: 17px 23px;
        background: #f8fbfd;
        border-bottom: 1px solid #edf1f5;
    }

    .branch-filter .form-control {
        height: 40px;
        border-radius: 9px;
        border: 1px solid #dce7ef;
        background: #fff;
        font-size: 12px;
        box-shadow: none;
    }

    .branch-table {
        margin: 0;
        min-width: 850px;
    }

    .branch-table thead th {
        background: #eaf4fb;
        color: #31566f;
        border: none;
        padding: 14px 16px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .4px;
        white-space: nowrap;
    }

    .branch-table tbody td {
        padding: 14px 16px;
        vertical-align: middle;
        border-top: 1px solid #eef2f6;
        font-size: 12px;
        color: #526474;
    }

    .branch-table tbody tr:hover {
        background: #f8fbfe;
    }

    .branch-name {
        color: #203e52;
        font-weight: 800;
        font-size: 13px;
    }

    .branch-code {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 7px;
        background: #edf5fb;
        color: #27658a;
        font-weight: 800;
        font-size: 11px;
    }

    .branch-shop {
        font-weight: 700;
        color: #39566a;
    }

    .branch-status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
    }

    .status-active {
        background: #ddf7e9;
        color: #16804b;
    }

    .status-inactive {
        background: #ffe4e5;
        color: #c43d4b;
    }

    .status-main {
        background: #eee8ff;
        color: #7051bd;
    }

    .branch-action {
        width: 31px;
        height: 31px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        border: none;
        text-decoration: none !important;
        margin-right: 3px;
        font-size: 12px;
        cursor: pointer;
    }

    .action-edit {
        background: #e4f1ff;
        color: #2674bb;
    }

    .action-active {
        background: #ddf7e9;
        color: #16804b;
    }

    .action-inactive {
        background: #ffe4e5;
        color: #c43d4b;
    }

    .branch-pagination {
        padding: 17px 22px;
        border-top: 1px solid #edf1f5;
    }

    .branch-pagination nav {
        margin: 0;
    }

    .branch-pagination .pagination {
        margin-bottom: 0;
        justify-content: flex-end;
    }

    .branch-empty {
        padding: 45px 20px;
        text-align: center;
        color: #8a9aa8;
    }

    .branch-empty i {
        font-size: 35px;
        color: #b7cbd9;
        margin-bottom: 12px;
    }

    @media(max-width:767px) {
        .branch-banner {
            padding: 22px 18px;
        }

        .branch-banner h2 {
            font-size: 20px;
        }

        .branch-panel-header {
            padding: 17px;
        }

        .branch-filter {
            padding: 15px;
        }
    }
</style>

<div class="branch-page">

    {{-- Page Banner --}}
    <div class="branch-banner">
        <div class="d-flex align-items-center justify-content-between flex-wrap">
            <div class="mb-3 mb-md-0">
                <h2>
                    <i class="fas fa-code-branch mr-2"></i>
                    BRANCH MANAGEMENT CENTER
                </h2>
                <p>Manage all registered shop branches from one central dashboard.</p>
                <p class="mt-2 font-weight-bold">
                    ZAPPAINTPRO SUPER ADMINISTRATION
                </p>
            </div>

            <div class="branch-banner-icon">
                <i class="fas fa-building"></i>
            </div>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- KPI Cards --}}
    <div class="row">

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="branch-kpi kpi-blue">
                <div class="kpi-content">
                    <div class="kpi-icon text-primary">
                        <i class="fas fa-code-branch"></i>
                    </div>
                    <div class="kpi-value">{{ number_format($totalBranches) }}</div>
                    <div class="kpi-label">Total Branches</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="branch-kpi kpi-green">
                <div class="kpi-content">
                    <div class="kpi-icon text-success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="kpi-value">{{ number_format($activeBranches) }}</div>
                    <div class="kpi-label">Active Branches</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="branch-kpi kpi-red">
                <div class="kpi-content">
                    <div class="kpi-icon text-danger">
                        <i class="fas fa-ban"></i>
                    </div>
                    <div class="kpi-value">{{ number_format($inactiveBranches) }}</div>
                    <div class="kpi-label">Inactive Branches</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="branch-kpi kpi-purple">
                <div class="kpi-content">
                    <div class="kpi-icon" style="color:#7555bb;">
                        <i class="fas fa-store"></i>
                    </div>
                    <div class="kpi-value">{{ number_format($totalShops) }}</div>
                    <div class="kpi-label">Total Shops</div>
                </div>
            </div>
        </div>

    </div>

    {{-- Branch Directory --}}
    <div class="branch-panel">

        <div class="branch-panel-header">
            <div>
                <h5 class="branch-panel-title">
                    <i class="fas fa-list-ul mr-2 text-info"></i>
                    Branch Directory
                </h5>
                <div class="branch-panel-subtitle">
                    View and manage branches registered under all shops.
                </div>
            </div>

            <a href="{{ route('superadmin.branches.create') }}"
               class="btn branch-primary-btn">
                <i class="fas fa-plus mr-1"></i>
                Add New Branch
            </a>
        </div>

        {{-- Search and Filters --}}
        <div class="branch-filter">
            <form method="GET"
                  action="{{ route('superadmin.branches.index') }}">

                <div class="row align-items-end">

                    <div class="col-lg-4 col-md-6 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted">
                            Search Branch
                        </label>

                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Branch name, code or shop..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-lg-3 col-md-6 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted">
                            Select Shop
                        </label>

                        <select name="shop_id" class="form-control">
                            <option value="">All Shops</option>

                            @foreach($shops as $shop)
                                <option value="{{ $shop->id }}"
                                    {{ request('shop_id') == $shop->id ? 'selected' : '' }}>
                                    {{ $shop->shop_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6 mb-2 mb-lg-0">
                        <label class="small font-weight-bold text-muted">
                            Status
                        </label>

                        <select name="status" class="form-control">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <button type="submit" class="btn branch-primary-btn mr-1">
                            <i class="fas fa-search mr-1"></i> Search
                        </button>

                        <a href="{{ route('superadmin.branches.index') }}"
                           class="btn btn-light border"
                           style="border-radius:9px;height:40px;font-size:12px;">
                            <i class="fas fa-redo mr-1"></i> Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>

        {{-- Branch Table --}}
        <div class="table-responsive">

            <table class="table branch-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Branch Details</th>
                        <th>Branch Code</th>
                        <th>Shop</th>
                        <th>Location</th>
                        <th>Contact</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($branches as $branch)

                        <tr>

                            <td>
                                <span class="font-weight-bold">
                                    {{ $branches->firstItem() + $loop->index }}
                                </span>
                            </td>

                            <td>
                                <div class="branch-name">
                                    {{ $branch->branch_name }}
                                </div>

                                @if($branch->is_main)
                                    <span class="branch-status status-main mt-1">
                                        <i class="fas fa-star mr-1"></i>
                                        Main Branch
                                    </span>
                                @else
                                    <small class="text-muted">
                                        Additional Branch
                                    </small>
                                @endif
                            </td>

                            <td>
                                <span class="branch-code">
                                    {{ $branch->branch_code }}
                                </span>
                            </td>

                            <td>
                                <div class="branch-shop">
                                    {{ $branch->shop->shop_name ?? 'N/A' }}
                                </div>
                            </td>

                            <td>
                                {{ $branch->city ?: '—' }}
                                @if($branch->state)
                                    <div class="small text-muted">
                                        {{ $branch->state }}
                                    </div>
                                @endif
                            </td>

                            <td>
                                {{ $branch->phone ?: '—' }}
                            </td>

                            <td>
                                @if($branch->is_active)
                                    <span class="branch-status status-active">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Active
                                    </span>
                                @else
                                    <span class="branch-status status-inactive">
                                        <i class="fas fa-times-circle mr-1"></i>
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">

                                @if(!$branch->is_main)

                                    <a href="{{ route('superadmin.branches.edit', $branch->id) }}"
                                       class="branch-action action-edit"
                                       title="Edit Branch">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('superadmin.branches.status', $branch->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to {{ $branch->is_active ? 'deactivate' : 'activate' }} this branch?');">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="branch-action {{ $branch->is_active ? 'action-inactive' : 'action-active' }}"
                                                title="{{ $branch->is_active ? 'Deactivate' : 'Activate' }} Branch">

                                            <i class="fas {{ $branch->is_active ? 'fa-ban' : 'fa-check' }}"></i>

                                        </button>
                                    </form>

                                @else

                                    <span class="small text-muted">
                                        <i class="fas fa-lock mr-1"></i>
                                        Protected
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8">
                                <div class="branch-empty">
                                    <i class="fas fa-code-branch d-block"></i>
                                    <h6 class="font-weight-bold text-secondary">
                                        No Branches Found
                                    </h6>
                                    <p class="small mb-0">
                                        No branches match your current search or filters.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($branches->hasPages())
            <div class="branch-pagination">
                {{ $branches->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
