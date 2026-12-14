
@extends('superadmin.layouts.app')

@section('title', 'User Management')

@section('content')

<style>
    .users-page {
        padding-bottom: 25px;
    }

    .users-banner {
        background: linear-gradient(120deg, #073b50, #087e8b);
        color: #fff;
        border-radius: 18px;
        padding: 25px 28px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(7, 59, 80, .18);
    }

    .users-banner:before,
    .users-banner:after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
    }

    .users-banner:before {
        width: 190px;
        height: 190px;
        right: 8%;
        top: -100px;
    }

    .users-banner:after {
        width: 130px;
        height: 130px;
        right: 24%;
        bottom: -90px;
    }

    .users-banner h3 {
        font-weight: 800;
        margin-bottom: 7px;
        position: relative;
        z-index: 1;
    }

    .users-banner p {
        margin: 0;
        color: rgba(255,255,255,.8);
        position: relative;
        z-index: 1;
        font-size: 13px;
    }

    .users-banner .banner-icon {
        width: 58px;
        height: 58px;
        border-radius: 16px;
        background: rgba(255,255,255,.16);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        position: relative;
        z-index: 1;
    }

    /* Statistics Cards */

    .user-stat-card {
        border: 0;
        border-radius: 17px;
        padding: 20px;
        min-height: 125px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 7px 18px rgba(31,45,61,.08),
                    inset 0 -4px 0 rgba(0,0,0,.025);
        transition: .25s ease;
    }

    .user-stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 13px 25px rgba(31,45,61,.13);
    }

    .user-stat-card:after {
        content: "";
        position: absolute;
        width: 105px;
        height: 105px;
        border-radius: 50%;
        right: -32px;
        top: -38px;
        background: rgba(255,255,255,.35);
    }

    .stat-blue {
        background: linear-gradient(135deg,#e4f1ff,#cfe5ff);
    }

    .stat-green {
        background: linear-gradient(135deg,#e1f8ed,#c9f0dc);
    }

    .stat-red {
        background: linear-gradient(135deg,#ffe9e9,#ffd6d6);
    }

    .stat-icon {
        width: 43px;
        height: 43px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        margin-bottom: 12px;
        background: rgba(255,255,255,.7);
        box-shadow: 0 4px 9px rgba(0,0,0,.06);
    }

    .stat-blue .stat-icon { color: #1673ca; }
    .stat-green .stat-icon { color: #15945a; }
    .stat-red .stat-icon { color: #d94343; }

    .stat-label {
        color: #526273;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .stat-number {
        font-size: 27px;
        font-weight: 800;
        color: #18354b;
        line-height: 1.2;
    }

    /* Directory */

    .directory-card {
        background: #fff;
        border: 0;
        border-radius: 17px;
        box-shadow: 0 6px 22px rgba(31,45,61,.07);
        overflow: hidden;
    }

    .directory-header {
        padding: 19px 22px;
        border-bottom: 1px solid #edf1f5;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .directory-header h5 {
        font-weight: 800;
        color: #17384d;
        margin: 0;
        font-size: 16px;
    }

    .directory-body {
        padding: 20px 22px;
    }

    /* Filters */

    .filter-control {
        border: 1px solid #dce7f0;
        background: #f8fbfe;
        border-radius: 9px;
        min-height: 42px;
        font-size: 13px;
    }

    .filter-control:focus {
        border-color: #1689a3;
        box-shadow: 0 0 0 3px rgba(22,137,163,.1);
    }

    /* Buttons */

    .btn-users-primary {
        background: linear-gradient(135deg,#087e9b,#07516e);
        border: 0;
        color: #fff;
        border-radius: 9px;
        padding: 10px 16px;
        font-size: 13px;
        font-weight: 700;
        box-shadow: 0 4px 10px rgba(7,81,110,.18);
        transition: .2s ease;
    }

    .btn-users-primary:hover {
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 7px 14px rgba(7,81,110,.22);
    }

    /* Table */

    .users-table {
        margin-bottom: 0;
        min-width: 950px;
    }

    .users-table thead th {
        background: #eaf4fb;
        color: #28536d;
        border: 0;
        padding: 14px 12px;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .45px;
        white-space: nowrap;
    }

    .users-table tbody td {
        padding: 14px 12px;
        vertical-align: middle;
        border-color: #edf1f5;
        color: #425466;
        font-size: 13px;
    }

    .users-table tbody tr {
        transition: .2s ease;
    }

    .users-table tbody tr:hover {
        background: #f8fbfe;
    }

    .user-avatar {
        width: 39px;
        height: 39px;
        min-width: 39px;
        border-radius: 12px;
        background: linear-gradient(135deg,#d8efff,#c8e5f5);
        color: #126b91;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        margin-right: 10px;
    }

    .user-name {
        font-weight: 800;
        color: #17384d;
    }

    .user-subtext {
        font-size: 11px;
        color: #8291a0;
        margin-top: 3px;
    }

    /* Status */

    .status-pill {
        display: inline-flex;
        align-items: center;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .status-active {
        background: #e0f7eb;
        color: #16834e;
    }

    .status-inactive {
        background: #ffe8e8;
        color: #c33b3b;
    }

    /* Action Buttons */

    .user-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
    }

    .action-btn {
        width: 34px;
        height: 34px;
        border: 0;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none !important;
        font-size: 12px;
        transition: .2s ease;
        cursor: pointer;
        flex-shrink: 0;
    }

    .action-btn:hover {
        transform: translateY(-2px);
    }

    .action-edit {
        background: #e6f1ff;
        color: #2475bd;
    }

    .action-edit:hover {
        background: #2475bd;
        color: #fff;
    }

    .action-permission {
        background: #f0eaff;
        color: #7651bc;
    }

    .action-permission:hover {
        background: #7651bc;
        color: #fff;
    }

    .action-active {
        background: #e1f7eb;
        color: #159257;
    }

    .action-active:hover {
        background: #159257;
        color: #fff;
    }

    .action-inactive {
        background: #fff0df;
        color: #c47a19;
    }

    .action-inactive:hover {
        background: #c47a19;
        color: #fff;
    }

    /* Assign Plan Button */

    .btn-assign-plan {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 34px;
        padding: 0 12px;
        border-radius: 9px;
        border: 1px solid #f3d59a;
        background: linear-gradient(135deg,#fff7e5,#ffedc2);
        color: #a76513 !important;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none !important;
        white-space: nowrap;
        transition: all .22s ease;
        box-shadow: 0 3px 8px rgba(183,126,31,.08);
    }

    .btn-assign-plan i {
        font-size: 12px;
        color: #d28b16;
    }

    .btn-assign-plan:hover {
        background: linear-gradient(135deg,#e9a52e,#d58a15);
        border-color: #d58a15;
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow: 0 6px 13px rgba(183,126,31,.20);
    }

    .btn-assign-plan:hover i {
        color: #fff;
    }

    .assign-plan-disabled {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 8px 10px;
        border-radius: 9px;
        background: #f1f3f5;
        color: #8994a2;
        font-size: 10px;
        font-weight: 700;
        cursor: not-allowed;
        white-space: nowrap;
    }

    /* Empty State */

    .empty-state {
        padding: 45px 15px;
        text-align: center;
        color: #8291a0;
    }

    .empty-state i {
        font-size: 38px;
        color: #b9cbd8;
        margin-bottom: 12px;
    }

    .pagination {
        margin-bottom: 0;
    }

    @media(max-width:767px) {
        .users-banner {
            padding: 20px;
        }

        .directory-body {
            padding: 15px;
        }

        .directory-header {
            padding: 16px;
        }

        .directory-header h5 {
            font-size: 14px;
        }

        .btn-users-primary {
            font-size: 12px;
            padding: 9px 12px;
        }
    }
</style>

<div class="users-page">

    {{-- Page Banner --}}
    <div class="users-banner">

        <div class="d-flex align-items-center justify-content-between flex-wrap">

            <div class="mb-3 mb-md-0">

                <h3>
                    <i class="fas fa-users-cog mr-2"></i>
                    User Management
                </h3>

                <p>
                    Manage Branch Users, account status and module-wise permissions.
                </p>

            </div>

            <div class="banner-icon">
                <i class="fas fa-user-shield"></i>
            </div>

        </div>

    </div>

    {{-- KPI Cards --}}
    <div class="row mb-4">

        <div class="col-lg-4 col-md-6 mb-3">

            <div class="user-stat-card stat-blue">

                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>

                <div class="stat-label">Total Branch Users</div>

                <div class="stat-number">
                    {{ number_format($totalUsers) }}
                </div>

            </div>

        </div>

        <div class="col-lg-4 col-md-6 mb-3">

            <div class="user-stat-card stat-green">

                <div class="stat-icon">
                    <i class="fas fa-user-check"></i>
                </div>

                <div class="stat-label">Active Users</div>

                <div class="stat-number">
                    {{ number_format($activeUsers) }}
                </div>

            </div>

        </div>

        <div class="col-lg-4 col-md-6 mb-3">

            <div class="user-stat-card stat-red">

                <div class="stat-icon">
                    <i class="fas fa-user-slash"></i>
                </div>

                <div class="stat-label">Inactive Users</div>

                <div class="stat-number">
                    {{ number_format($inactiveUsers) }}
                </div>

            </div>

        </div>

    </div>

    {{-- User Directory --}}
    <div class="directory-card">

        <div class="directory-header">

            <h5>
                <i class="fas fa-address-book text-info mr-2"></i>
                Branch User Directory
            </h5>

            <a href="{{ route('superadmin.users.create') }}"
               class="btn btn-users-primary">

                <i class="fas fa-plus mr-1"></i>
                Create New User

            </a>

        </div>

        <div class="directory-body">

            {{-- Filters --}}
            <form method="GET"
                  action="{{ route('superadmin.users.index') }}"
                  class="mb-4">

                <div class="row">

                    <div class="col-lg-4 col-md-6 mb-2">

                        <input type="text"
                               name="search"
                               class="form-control filter-control"
                               placeholder="Search name, username or email..."
                               value="{{ request('search') }}">

                    </div>

                    <div class="col-lg-3 col-md-6 mb-2">

                        <select name="shop_id"
                                class="form-control filter-control">

                            <option value="">All Shops</option>

                            @foreach($shops as $shop)

                                <option value="{{ $shop->id }}"
                                    {{ (string) request('shop_id') === (string) $shop->id ? 'selected' : '' }}>

                                    {{ $shop->shop_name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-lg-2 col-md-6 mb-2">

                        <select name="status"
                                class="form-control filter-control">

                            <option value="">All Status</option>

                            <option value="active"
                                {{ request('status') === 'active' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="inactive"
                                {{ request('status') === 'inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                    </div>

                    <div class="col-lg-3 col-md-6 mb-2">

                        <button type="submit"
                                class="btn btn-users-primary mr-1">

                            <i class="fas fa-search mr-1"></i>
                            Filter

                        </button>

                        <a href="{{ route('superadmin.users.index') }}"
                           class="btn btn-light border"
                           style="border-radius:9px;padding:10px 13px;">

                            <i class="fas fa-redo"></i>

                        </a>

                    </div>

                </div>

            </form>

            {{-- Users Table --}}
            <div class="table-responsive">

                <table class="table users-table">

                    <thead>

                        <tr>
                            <th>User</th>
                            <th>Username / Email</th>
                            <th>Shop</th>
                            <th>Assigned Branch</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th class="text-center">Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($users as $user)

                            <tr>

                                {{-- User --}}
                                <td>

                                    <div class="d-flex align-items-center">

                                        <span class="user-avatar">

                                            {{ strtoupper(substr($user->name, 0, 1)) }}

                                        </span>

                                        <div>

                                            <div class="user-name">
                                                {{ $user->name }}
                                            </div>

                                            <div class="user-subtext">
                                                Branch User
                                            </div>

                                        </div>

                                    </div>

                                </td>

                                {{-- Username / Email --}}
                                <td>

                                    <div class="font-weight-bold">
                                        {{ $user->username }}
                                    </div>

                                    <div class="user-subtext">
                                        {{ $user->email }}
                                    </div>

                                </td>

                                {{-- Shop --}}
                                <td>

                                    <div class="font-weight-bold">
                                        {{ $user->shop?->shop_name ?? 'N/A' }}
                                    </div>

                                </td>

                                {{-- Assigned Branch --}}
                                <td>

                                    {{ $user->branch?->branch_name ?? 'N/A' }}

                                </td>

                                {{-- Status --}}
                                <td>

                                    @if($user->is_active)

                                        <span class="status-pill status-active">

                                            <i class="fas fa-check-circle mr-1"></i>
                                            Active

                                        </span>

                                    @else

                                        <span class="status-pill status-inactive">

                                            <i class="fas fa-times-circle mr-1"></i>
                                            Inactive

                                        </span>

                                    @endif

                                </td>

                                {{-- Created --}}
                                <td>

                                    {{ $user->created_at?->format('d M Y') ?? 'N/A' }}

                                </td>

                                {{-- Actions --}}
                                <td>

                                    <div class="user-actions">

                                        {{-- Edit User --}}
                                        <a href="{{ route('superadmin.users.edit', $user->id) }}"
                                           class="action-btn action-edit"
                                           title="Edit User">

                                            <i class="fas fa-edit"></i>

                                        </a>

                                        {{-- Assign Subscription Plan --}}
                                        @if($user->shop_id)

                                            <a href="{{ route('superadmin.shops.subscription', $user->shop_id) }}"
                                               class="btn-assign-plan"
                                               title="Assign or Upgrade Subscription Plan">

                                                <i class="fas fa-crown"></i>

                                                <span>Assign Plan</span>

                                            </a>

                                        @else

                                            <span class="assign-plan-disabled"
                                                  title="This user is not assigned to any shop">

                                                <i class="fas fa-ban"></i>
                                                No Shop

                                            </span>

                                        @endif

                                        {{-- Manage Permissions --}}
                                        <a href="{{ route('superadmin.users.permissions', $user->id) }}"
                                           class="action-btn action-permission"
                                           title="Manage Permissions">

                                            <i class="fas fa-key"></i>

                                        </a>

                                        {{-- Activate / Deactivate User --}}
                                        <form action="{{ route('superadmin.users.status', $user->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to {{ $user->is_active ? 'deactivate' : 'activate' }} this user?');">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="action-btn {{ $user->is_active ? 'action-inactive' : 'action-active' }}"
                                                    title="{{ $user->is_active ? 'Deactivate User' : 'Activate User' }}">

                                                <i class="fas {{ $user->is_active ? 'fa-user-slash' : 'fa-user-check' }}"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7">

                                    <div class="empty-state">

                                        <i class="fas fa-users-slash d-block"></i>

                                        <h6 class="font-weight-bold text-dark">
                                            No Branch Users Found
                                        </h6>

                                        <p class="mb-0">
                                            Create a new Branch User or change your search filters.
                                        </p>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            @if($users->hasPages())

                <div class="d-flex justify-content-between align-items-center flex-wrap mt-4">

                    <small class="text-muted mb-2">

                        Showing {{ $users->firstItem() ?? 0 }}
                        to {{ $users->lastItem() ?? 0 }}
                        of {{ $users->total() }} users

                    </small>

                    <div>
                        {{ $users->links() }}
                    </div>

                </div>

            @endif

        </div>

    </div>

</div>

@endsection
