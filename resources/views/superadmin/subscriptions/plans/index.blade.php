
@extends('superadmin.layouts.app')

@section('title', 'Subscription Plans')

@section('content')

<style>
    .sp-page {
        color: #243650;
    }

    /* Header */
    .sp-hero {
        position: relative;
        overflow: hidden;
        border: 0;
        border-radius: 20px;
        background: linear-gradient(120deg, #082f52 0%, #075d78 55%, #087e8b 100%);
        box-shadow: 0 12px 28px rgba(8, 65, 91, .20),
                    0 4px 9px rgba(8, 65, 91, .10);
    }

    .sp-hero::before,
    .sp-hero::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
        pointer-events: none;
    }

    .sp-hero::before {
        width: 230px;
        height: 230px;
        right: 8%;
        top: -135px;
    }

    .sp-hero::after {
        width: 170px;
        height: 170px;
        right: -35px;
        bottom: -100px;
    }

    .sp-hero-content {
        position: relative;
        z-index: 1;
    }

    .sp-hero h3 {
        font-size: 23px;
        font-weight: 800;
        letter-spacing: -.5px;
    }

    .sp-hero p {
        font-size: 12px;
        color: rgba(255,255,255,.82);
    }

    .sp-hero-icon {
        width: 49px;
        height: 49px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,.15);
        color: #fff;
        font-size: 21px;
        margin-right: 12px;
        box-shadow: inset 0 1px 5px rgba(255,255,255,.15),
                    0 5px 12px rgba(0,0,0,.12);
    }

    .sp-create-btn {
        background: #fff;
        color: #07516b !important;
        border: 0;
        border-radius: 11px;
        padding: 11px 18px;
        font-size: 12px;
        font-weight: 800;
        box-shadow: 0 5px 13px rgba(0,0,0,.13);
        transition: all .25s ease;
    }

    .sp-create-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 9px 18px rgba(0,0,0,.19);
        background: #eafafa;
    }

    /* KPI Cards */
    .sp-stat-card {
        position: relative;
        overflow: hidden;
        min-height: 132px;
        border: 0;
        border-radius: 17px;
        transition: all .28s ease;
    }

    .sp-stat-card:hover {
        transform: translateY(-6px);
    }

    .sp-stat-card::before {
        content: "";
        position: absolute;
        width: 125px;
        height: 125px;
        border-radius: 50%;
        right: -37px;
        top: -48px;
        background: rgba(255,255,255,.42);
    }

    .sp-stat-card::after {
        content: "";
        position: absolute;
        width: 75px;
        height: 75px;
        border-radius: 50%;
        right: 30px;
        bottom: -50px;
        background: rgba(255,255,255,.30);
    }

    .sp-stat-card .card-body {
        position: relative;
        z-index: 1;
        padding: 21px;
    }

    .sp-stat-blue {
        background: linear-gradient(135deg, #eaf3ff, #d9eaff);
        box-shadow: 0 7px 18px rgba(42, 102, 170, .12),
                    inset 0 1px 2px rgba(255,255,255,.9);
    }

    .sp-stat-green {
        background: linear-gradient(135deg, #e8f8ef, #d2f2df);
        box-shadow: 0 7px 18px rgba(32, 145, 83, .12),
                    inset 0 1px 2px rgba(255,255,255,.9);
    }

    .sp-stat-orange {
        background: linear-gradient(135deg, #fff4e5, #ffe8c7);
        box-shadow: 0 7px 18px rgba(190, 122, 30, .12),
                    inset 0 1px 2px rgba(255,255,255,.9);
    }

    .sp-stat-icon {
        width: 55px;
        height: 55px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        box-shadow: 4px 5px 10px rgba(0,0,0,.08),
                    inset 1px 1px 2px rgba(255,255,255,.85);
    }

    .sp-stat-blue .sp-stat-icon {
        background: #cfe3ff;
        color: #2463a8;
    }

    .sp-stat-green .sp-stat-icon {
        background: #c9f0d9;
        color: #16834a;
    }

    .sp-stat-orange .sp-stat-icon {
        background: #ffe1b4;
        color: #bd7515;
    }

    .sp-stat-number {
        font-size: 29px;
        line-height: 1.2;
        font-weight: 800;
        color: #243650;
        margin-bottom: 5px;
    }

    .sp-stat-label {
        font-size: 11px;
        color: #718096;
        font-weight: 700;
        letter-spacing: .35px;
        text-transform: uppercase;
    }

    .sp-stat-note {
        font-size: 10px;
        color: #8794a6;
        margin-top: 5px;
    }

    /* Directory */
    .sp-directory {
        border: 0;
        border-radius: 19px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 8px 25px rgba(31, 55, 85, .08),
                    0 2px 5px rgba(31, 55, 85, .04);
    }

    .sp-directory-header {
        padding: 19px 23px;
        background: linear-gradient(180deg, #fff, #fafdff);
        border-bottom: 1px solid #edf2f7;
    }

    .sp-directory-title {
        color: #123b5d;
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .sp-directory-subtitle {
        color: #91a0b1;
        font-size: 10px;
        margin: 0;
    }

    .sp-table {
        margin-bottom: 0;
        white-space: nowrap;
    }

    .sp-table thead th {
        background: #edf5fc;
        color: #17476c;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .4px;
        text-transform: uppercase;
        padding: 15px 13px;
        border: 0;
        vertical-align: middle;
    }

    .sp-table tbody td {
        padding: 15px 13px;
        border-top: 1px solid #f0f3f7;
        vertical-align: middle;
        font-size: 11px;
        color: #53657c;
    }

    .sp-table tbody tr {
        transition: all .2s ease;
    }

    .sp-table tbody tr:hover {
        background: #f7fbff;
    }

    .sp-table tbody tr:hover td:first-child {
        box-shadow: inset 3px 0 #087f83;
    }

    .sp-plan-name {
        color: #16466b;
        font-size: 12px;
        font-weight: 800;
    }

    .sp-plan-slug {
        color: #9aa8b8;
        font-size: 10px;
        margin-top: 4px;
    }

    .sp-price {
        color: #253f5c;
        font-size: 11px;
        font-weight: 800;
    }

    .sp-module-badge {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 8px;
        background: #eaf5ff;
        color: #2873ae;
        font-size: 10px;
        font-weight: 800;
        box-shadow: inset 0 1px 2px rgba(255,255,255,.8);
    }

    .sp-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 8px;
        font-size: 10px;
        font-weight: 800;
    }

    .sp-status-active {
        background: #e5f8ed;
        color: #16834a;
    }

    .sp-status-inactive {
        background: #fff0f0;
        color: #d64545;
    }

    .sp-status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    /* Action Buttons */
    .sp-action-btn {
        width: 31px;
        height: 31px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        margin: 0 2px;
        font-size: 11px;
        transition: all .2s ease;
    }

    .sp-action-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 9px rgba(0,0,0,.10);
    }

    .sp-edit-btn {
        color: #2674c8;
        border: 1px solid #cfe2f9;
        background: #f0f7ff;
    }

    .sp-status-btn {
        color: #bd801e;
        border: 1px solid #f7dfb2;
        background: #fff9ec;
    }

    .sp-delete-btn {
        color: #d64b55;
        border: 1px solid #f5cdd0;
        background: #fff3f3;
    }

    .sp-empty {
        padding: 55px 20px !important;
        text-align: center;
    }

    .sp-empty-icon {
        width: 75px;
        height: 75px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 17px;
        border-radius: 22px;
        background: #edf5fc;
        color: #6695b7;
        font-size: 29px;
        box-shadow: 5px 6px 12px rgba(35, 78, 111, .08);
    }

    .sp-empty h5 {
        color: #23435f;
        font-weight: 800;
        font-size: 15px;
    }

    .sp-empty p {
        color: #8a9bad;
        font-size: 11px;
    }

    .sp-alert {
        border: 0;
        border-radius: 12px;
        font-size: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,.04);
    }

    .sp-pagination {
        padding: 17px 22px;
        border-top: 1px solid #edf2f7;
        background: #fff;
    }

    .sp-pagination nav {
        margin: 0;
    }

    .sp-pagination .pagination {
        margin-bottom: 0;
    }

    .sp-pagination .page-link {
        border-radius: 7px;
        margin: 0 3px;
        border-color: #e7edf4;
        color: #2873ae;
        font-size: 11px;
    }

    .sp-pagination .page-item.active .page-link {
        background: #087f83;
        border-color: #087f83;
        color: #fff;
    }

    @media(max-width: 767px) {
        .sp-hero h3 {
            font-size: 19px;
        }

        .sp-hero .card-body {
            padding: 22px !important;
        }

        .sp-stat-card .card-body {
            padding: 16px;
        }

        .sp-stat-number {
            font-size: 24px;
        }

        .sp-directory-header {
            padding: 16px;
        }
    }
</style>

<div class="container-fluid sp-page">

    {{-- Page Header --}}
    <div class="card sp-hero mb-4">
        <div class="card-body p-4">
            <div class="sp-hero-content d-flex justify-content-between align-items-center flex-wrap">

                <div class="d-flex align-items-center">
                    <div class="sp-hero-icon">
                        <i class="fas fa-crown"></i>
                    </div>

                    <div>
                        <h3 class="mb-2 text-white">
                            Subscription Plans
                        </h3>

                        <p class="mb-0">
                            Manage pricing, trial periods and module access for shops.
                        </p>
                    </div>
                </div>

                <a href="{{ route('superadmin.subscription-plans.create') }}"
                   class="btn sp-create-btn mt-3 mt-md-0">
                    <i class="fas fa-plus mr-2"></i>
                    Create New Plan
                </a>

            </div>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show sp-alert">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show sp-alert">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- Statistics --}}
    <div class="row mb-3">

        {{-- Total Plans --}}
        <div class="col-xl-4 col-md-6 mb-3">
            <div class="card sp-stat-card sp-stat-blue h-100">
                <div class="card-body d-flex align-items-center">

                    <div class="sp-stat-icon mr-3">
                        <i class="fas fa-layer-group"></i>
                    </div>

                    <div>
                        <div class="sp-stat-number">
                            {{ $plans->total() }}
                        </div>

                        <div class="sp-stat-label">
                            Total Plans
                        </div>

                        <div class="sp-stat-note">
                            All registered subscription plans
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Active Plans --}}
        <div class="col-xl-4 col-md-6 mb-3">
            <div class="card sp-stat-card sp-stat-green h-100">
                <div class="card-body d-flex align-items-center">

                    <div class="sp-stat-icon mr-3">
                        <i class="fas fa-check-circle"></i>
                    </div>

                    <div>
                        <div class="sp-stat-number">
                            {{ \App\Models\SubscriptionPlan::where('is_active', true)->count() }}
                        </div>

                        <div class="sp-stat-label">
                            Active Plans
                        </div>

                        <div class="sp-stat-note">
                            Currently available plans
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Modules --}}
        <div class="col-xl-4 col-md-6 mb-3">
            <div class="card sp-stat-card sp-stat-orange h-100">
                <div class="card-body d-flex align-items-center">

                    <div class="sp-stat-icon mr-3">
                        <i class="fas fa-puzzle-piece"></i>
                    </div>

                    <div>
                        <div class="sp-stat-number">
                            {{ $plans->sum('modules_count') }}
                        </div>

                        <div class="sp-stat-label">
                            Modules in Current List
                        </div>

                        <div class="sp-stat-note">
                            Total modules across displayed plans
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

    {{-- Plans Directory --}}
    <div class="card sp-directory">

        <div class="sp-directory-header d-flex justify-content-between align-items-center flex-wrap">

            <div>
                <h5 class="sp-directory-title">
                    <i class="fas fa-list-alt mr-2"></i>
                    Plans Directory
                </h5>

                <p class="sp-directory-subtitle">
                    View and manage all subscription plans and pricing details.
                </p>
            </div>

            <span class="badge badge-light px-3 py-2 mt-2 mt-md-0"
                  style="border-radius:8px;color:#2873ae;font-size:10px;">
                <i class="fas fa-database mr-1"></i>
                {{ $plans->total() }} Records
            </span>

        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover sp-table">

                    <thead>
                        <tr>
                            <th class="pl-4">#</th>
                            <th>Plan Name</th>
                            <th>Monthly Price</th>
                            <th>Quarterly</th>
                            <th>Half-Yearly</th>
                            <th>Yearly</th>
                            <th>Trial</th>
                            <th>Modules</th>
                            <th>Status</th>
                            <th class="text-center pr-4">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($plans as $index => $plan)

                            <tr>

                                <td class="pl-4 font-weight-bold">
                                    {{ $plans->firstItem() + $index }}
                                </td>

                                <td>
                                    <div class="sp-plan-name">
                                        {{ $plan->name }}
                                    </div>

                                    <div class="sp-plan-slug">
                                        {{ $plan->slug }}
                                    </div>
                                </td>

                                <td>
                                    <span class="sp-price">
                                        ₹{{ number_format((float)$plan->monthly_price, 2) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="sp-price">
                                        ₹{{ number_format((float)$plan->quarterly_price, 2) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="sp-price">
                                        ₹{{ number_format((float)$plan->half_yearly_price, 2) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="sp-price">
                                        ₹{{ number_format((float)$plan->yearly_price, 2) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="font-weight-bold text-secondary">
                                        {{ $plan->trial_days }} Days
                                    </span>
                                </td>

                                <td>
                                    <span class="sp-module-badge">
                                        <i class="fas fa-puzzle-piece mr-1"></i>
                                        {{ $plan->modules_count }} Modules
                                    </span>
                                </td>

                                <td>
                                    @if($plan->is_active)
                                        <span class="sp-status sp-status-active">
                                            <span class="sp-status-dot"></span>
                                            Active
                                        </span>
                                    @else
                                        <span class="sp-status sp-status-inactive">
                                            <span class="sp-status-dot"></span>
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center pr-4">

                                    <div class="d-flex justify-content-center align-items-center">

                                        {{-- Edit --}}
                                        <a href="{{ route('superadmin.subscription-plans.edit', $plan) }}"
                                           class="sp-action-btn sp-edit-btn"
                                           title="Edit Plan">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        {{-- Toggle Status --}}
                                        <form action="{{ route('superadmin.subscription-plans.toggle-status', $plan) }}"
                                              method="POST"
                                              class="mx-1">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="sp-action-btn sp-status-btn"
                                                    title="Change Status">
                                                <i class="fas fa-power-off"></i>
                                            </button>
                                        </form>

                                        {{-- Delete --}}
                                        <form action="{{ route('superadmin.subscription-plans.destroy', $plan) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this plan?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="sp-action-btn sp-delete-btn"
                                                    title="Delete Plan">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="10" class="sp-empty">

                                    <div class="sp-empty-icon">
                                        <i class="fas fa-box-open"></i>
                                    </div>

                                    <h5>
                                        No Subscription Plans Found
                                    </h5>

                                    <p>
                                        Create your first subscription plan to get started.
                                    </p>

                                    <a href="{{ route('superadmin.subscription-plans.create') }}"
                                       class="btn btn-primary btn-sm px-4 py-2"
                                       style="border-radius:9px;font-weight:700;">
                                        <i class="fas fa-plus mr-1"></i>
                                        Create First Plan
                                    </a>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- Pagination --}}
        @if($plans->hasPages())
            <div class="sp-pagination">
                {{ $plans->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
