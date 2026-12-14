
@extends('superadmin.layouts.app')

@section('title', 'Subscription Upgrade Requests')

@section('content')

<div class="container-fluid upgrade-page">

    {{-- Premium Header --}}
    <div class="upgrade-hero mb-4">
        <div class="upgrade-hero-content">
            <div>
                <span class="upgrade-hero-tag">
                    <i class="fas fa-shield-alt mr-1"></i>
                    SUPER ADMIN MANAGEMENT
                </span>

                <h3 class="font-weight-bold mt-2 mb-2">
                    <i class="fas fa-file-invoice-dollar mr-2"></i>
                    Subscription Upgrade Requests
                </h3>

                <p class="mb-0">
                    Review shop payment submissions, verify transactions and manage plan activations.
                </p>
            </div>

            <div class="mt-3 mt-md-0">
                <div class="upgrade-admin-badge">
                    <i class="fas fa-user-shield mr-2"></i>
                    Super Admin Panel
                </div>
            </div>
        </div>

        <div class="upgrade-decoration upgrade-decoration-one"></div>
        <div class="upgrade-decoration upgrade-decoration-two"></div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show upgrade-alert">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- Error Messages --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show upgrade-alert">
            <strong>
                <i class="fas fa-exclamation-circle mr-2"></i>
                Please check the following:
            </strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- Statistics --}}
    <div class="row upgrade-stats">

        <div class="col-xl col-lg-4 col-md-4 col-6 mb-3">
            <div class="card upgrade-stat stat-blue">
                <div class="card-body">
                    <div class="stat-top">
                        <div class="stat-icon">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <span class="stat-number-label">01</span>
                    </div>

                    <h3>{{ $stats['total'] }}</h3>
                    <p>Total Requests</p>
                </div>
            </div>
        </div>

        <div class="col-xl col-lg-4 col-md-4 col-6 mb-3">
            <div class="card upgrade-stat stat-orange">
                <div class="card-body">
                    <div class="stat-top">
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <span class="stat-number-label">02</span>
                    </div>

                    <h3>{{ $stats['pending'] }}</h3>
                    <p>Pending Payments</p>
                </div>
            </div>
        </div>

        <div class="col-xl col-lg-4 col-md-4 col-6 mb-3">
            <div class="card upgrade-stat stat-purple">
                <div class="card-body">
                    <div class="stat-top">
                        <div class="stat-icon">
                            <i class="fas fa-search-dollar"></i>
                        </div>
                        <span class="stat-number-label">03</span>
                    </div>

                    <h3>{{ $stats['verification'] }}</h3>
                    <p>Under Verification</p>
                </div>
            </div>
        </div>

        <div class="col-xl col-lg-4 col-md-4 col-6 mb-3">
            <div class="card upgrade-stat stat-green">
                <div class="card-body">
                    <div class="stat-top">
                        <div class="stat-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <span class="stat-number-label">04</span>
                    </div>

                    <h3>{{ $stats['activated'] }}</h3>
                    <p>Activated</p>
                </div>
            </div>
        </div>

        <div class="col-xl col-lg-4 col-md-4 col-6 mb-3">
            <div class="card upgrade-stat stat-red">
                <div class="card-body">
                    <div class="stat-top">
                        <div class="stat-icon">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <span class="stat-number-label">05</span>
                    </div>

                    <h3>{{ $stats['rejected'] }}</h3>
                    <p>Rejected</p>
                </div>
            </div>
        </div>

    </div>

    {{-- Upgrade Requests Directory --}}
    <div class="card upgrade-panel mt-2">

        <div class="card-header">
            <div class="upgrade-directory-header">

                <div class="upgrade-directory-title">
                    <div class="directory-icon">
                        <i class="fas fa-list-alt"></i>
                    </div>

                    <div>
                        <h5>Upgrade Request Directory</h5>
                        <small>Monitor and manage subscription upgrade applications</small>
                    </div>
                </div>

                <form method="GET"
                      action="{{ route('superadmin.subscription-upgrade-requests.index') }}"
                      class="upgrade-filter-form">

                    <select name="status"
                            class="form-control filter-select"
                            onchange="this.form.submit()">

                        <option value="">All Requests</option>

                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>

                        <option value="payment_submitted" {{ request('status') === 'payment_submitted' ? 'selected' : '' }}>
                            Payment Submitted
                        </option>

                        <option value="under_verification" {{ request('status') === 'under_verification' ? 'selected' : '' }}>
                            Under Verification
                        </option>

                        <option value="activated" {{ request('status') === 'activated' ? 'selected' : '' }}>
                            Activated
                        </option>

                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>
                            Rejected
                        </option>

                    </select>

                    <a href="{{ route('superadmin.subscription-upgrade-requests.index') }}"
                       class="btn filter-reset-btn"
                       title="Reset Filters">
                        <i class="fas fa-sync-alt"></i>
                    </a>

                </form>

            </div>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table upgrade-table">

                    <thead>
                        <tr>
                            <th>Request</th>
                            <th>Shop Details</th>
                            <th>Plan Upgrade</th>
                            <th>Billing Cycle</th>
                            <th>Amount</th>
                            <th>Payment Details</th>
                            <th>Submitted On</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($upgradeRequests as $item)

                            <tr>

                                {{-- Request ID --}}
                                <td>
                                    <span class="request-id">
                                        #{{ $item->id }}
                                    </span>
                                </td>

                                {{-- Shop --}}
                                <td>
                                    <div class="shop-info">
                                        <div class="shop-icon">
                                            <i class="fas fa-store"></i>
                                        </div>

                                        <div>
                                            <div class="shop-name">
                                                {{ $item->shop->name ?? 'Deleted Shop' }}
                                            </div>

                                            <small>
                                                Shop ID: {{ $item->shop_id }}
                                            </small>
                                        </div>
                                    </div>
                                </td>

                                {{-- Plan Upgrade --}}
                                <td>
                                    <div class="plan-upgrade">

                                        <span class="plan-old">
                                            {{ $item->currentPlan->name ?? 'No Previous Plan' }}
                                        </span>

                                        <i class="fas fa-arrow-right plan-arrow"></i>

                                        <span class="plan-new">
                                            {{ $item->requestedPlan->name ?? 'Plan Unavailable' }}
                                        </span>

                                    </div>
                                </td>

                                {{-- Billing Cycle --}}
                                <td>
                                    <span class="billing-pill">
                                        <i class="fas fa-calendar-alt mr-1"></i>
                                        {{ str_replace('_', ' ', $item->billing_cycle ?? '-') }}
                                    </span>
                                </td>

                                {{-- Amount --}}
                                <td>
                                    <div class="amount-value">
                                        ₹{{ number_format((float) $item->amount, 2) }}
                                    </div>
                                </td>

                                {{-- Payment Details --}}
                                <td>
                                    <div class="payment-info">
                                        <span class="payment-method">
                                            {{ str_replace('_', ' ', $item->payment_method ?? '-') }}
                                        </span>

                                        @if($item->transaction_reference)
                                            <small>
                                                <i class="fas fa-receipt mr-1"></i>
                                                Ref: {{ $item->transaction_reference }}
                                            </small>
                                        @endif
                                    </div>
                                </td>

                                {{-- Submitted Date --}}
                                <td>
                                    <div class="submitted-date">
                                        <i class="far fa-calendar-alt mr-1"></i>

                                        {{ $item->submitted_at
                                            ? $item->submitted_at->format('d M Y, h:i A')
                                            : $item->created_at->format('d M Y, h:i A') }}
                                    </div>
                                </td>

                                {{-- Status --}}
                                <td>
                                    <span class="status-pill status-{{ str_replace('_', '-', $item->status) }}">
                                        <span class="status-dot"></span>
                                        {{ str_replace('_', ' ', $item->status) }}
                                    </span>
                                </td>

                                {{-- Action --}}
                                <td class="text-center">
                                    <a href="{{ route('superadmin.subscription-upgrade-requests.show', $item->id) }}"
                                       class="btn btn-view-request">
                                        <i class="fas fa-eye mr-1"></i>
                                        View
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9">

                                    <div class="empty-state">
                                        <div class="empty-icon">
                                            <i class="fas fa-inbox"></i>
                                        </div>

                                        <h5>No Upgrade Requests Found</h5>

                                        <p>
                                            Shop upgrade requests will appear here after payment submission.
                                        </p>

                                        <a href="{{ route('superadmin.subscription-upgrade-requests.index') }}"
                                           class="btn empty-reset-btn">
                                            <i class="fas fa-sync-alt mr-1"></i>
                                            View All Requests
                                        </a>
                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>

        {{-- Pagination --}}
        @if($upgradeRequests->hasPages())
            <div class="card-footer upgrade-pagination">

                <div class="d-flex justify-content-between align-items-center flex-wrap">

                    <small class="pagination-info mb-2 mb-md-0">
                        Showing
                        <strong>{{ $upgradeRequests->firstItem() }}</strong>
                        to
                        <strong>{{ $upgradeRequests->lastItem() }}</strong>
                        of
                        <strong>{{ $upgradeRequests->total() }}</strong>
                        requests
                    </small>

                    {{ $upgradeRequests->links() }}

                </div>

            </div>
        @endif

    </div>

</div>

@endsection

@push('styles')
<style>
    .upgrade-page {
        font-family: 'Inter', sans-serif;
        color: #263b50;
    }

    /* Hero Banner */
    .upgrade-hero {
        position: relative;
        overflow: hidden;
        padding: 29px 30px;
        border-radius: 19px;
        color: #fff;
        background: linear-gradient(120deg, #082f52, #087e8b);
        box-shadow: 0 10px 25px rgba(8, 47, 82, .20);
    }

    .upgrade-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
    }

    .upgrade-hero-tag {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 30px;
        background: rgba(255,255,255,.15);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .upgrade-hero h3 {
        font-size: 24px;
        font-weight: 800;
        letter-spacing: -.4px;
    }

    .upgrade-hero p {
        font-size: 12px;
        color: rgba(255,255,255,.83);
    }

    .upgrade-admin-badge {
        display: inline-block;
        padding: 11px 16px;
        border-radius: 10px;
        background: rgba(255,255,255,.16);
        border: 1px solid rgba(255,255,255,.20);
        color: #fff;
        font-size: 11px;
        font-weight: 800;
        backdrop-filter: blur(5px);
    }

    .upgrade-decoration {
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.06);
    }

    .upgrade-decoration-one {
        width: 220px;
        height: 220px;
        right: 12%;
        top: -135px;
    }

    .upgrade-decoration-two {
        width: 145px;
        height: 145px;
        right: 2%;
        bottom: -105px;
    }

    /* Alerts */
    .upgrade-alert {
        border: 0;
        border-radius: 11px;
        font-size: 12px;
        box-shadow: 0 4px 12px rgba(31,45,61,.06);
    }

    /* KPI Cards */
    .upgrade-stat {
        position: relative;
        min-height: 135px;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,.8);
        border-radius: 16px;
        transition: all .25s ease;
        box-shadow: 0 6px 14px rgba(31,45,61,.08),
                    inset 0 1px 2px rgba(255,255,255,.9);
    }

    .upgrade-stat:after {
        content: "";
        position: absolute;
        width: 110px;
        height: 110px;
        border-radius: 50%;
        right: -34px;
        bottom: -54px;
        background: rgba(255,255,255,.30);
    }

    .upgrade-stat:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 22px rgba(31,45,61,.13);
    }

    .upgrade-stat .card-body {
        position: relative;
        z-index: 1;
        padding: 17px 18px;
    }

    .stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 9px;
    }

    .upgrade-stat .stat-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: rgba(255,255,255,.75);
        font-size: 18px;
        box-shadow: 0 4px 9px rgba(31,45,61,.06);
    }

    .stat-number-label {
        color: rgba(40,60,80,.22);
        font-size: 23px;
        font-weight: 900;
    }

    .upgrade-stat h3 {
        margin: 0;
        color: #23364d;
        font-size: 26px;
        font-weight: 900;
    }

    .upgrade-stat p {
        margin: 3px 0 0;
        color: #52657a;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .6px;
    }

    .stat-blue { background: linear-gradient(145deg,#edf5ff,#dceaff); }
    .stat-orange { background: linear-gradient(145deg,#fff8ed,#ffebd0); }
    .stat-purple { background: linear-gradient(145deg,#f7f2ff,#eae0ff); }
    .stat-green { background: linear-gradient(145deg,#effff6,#dcf5e7); }
    .stat-red { background: linear-gradient(145deg,#fff2f2,#ffe1e1); }

    .stat-blue .stat-icon { color: #2672ce; }
    .stat-orange .stat-icon { color: #d88722; }
    .stat-purple .stat-icon { color: #7952c7; }
    .stat-green .stat-icon { color: #15965c; }
    .stat-red .stat-icon { color: #d84a4a; }

    /* Main Directory Panel */
    .upgrade-panel {
        overflow: hidden;
        border: 1px solid #e8eff5;
        border-radius: 17px;
        background: #fff;
        box-shadow: 0 6px 20px rgba(31,45,61,.07);
    }

    .upgrade-panel .card-header {
        padding: 19px 22px;
        border-bottom: 1px solid #edf1f5;
        background: #fff;
    }

    .upgrade-directory-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .upgrade-directory-title {
        display: flex;
        align-items: center;
    }

    .directory-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        border-radius: 12px;
        color: #2476bd;
        background: #e5f2ff;
        font-size: 17px;
        box-shadow: inset 0 2px 5px rgba(255,255,255,.7);
    }

    .upgrade-directory-title h5 {
        margin: 0 0 4px;
        color: #16466b;
        font-size: 15px;
        font-weight: 800;
    }

    .upgrade-directory-title small {
        color: #8999a9;
        font-size: 10px;
    }

    /* Filters */
    .upgrade-filter-form {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .filter-select {
        min-width: 180px;
        height: 39px;
        border: 1px solid #dce7f0;
        border-radius: 9px;
        background: #f9fbfe;
        color: #40566e;
        font-size: 11px;
        font-weight: 700;
    }

    .filter-select:focus {
        border-color: #2585bd;
        box-shadow: 0 0 0 .15rem rgba(37,133,189,.12);
    }

    .filter-reset-btn {
        width: 39px;
        height: 39px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #dce7f0;
        border-radius: 9px;
        background: #f4f8fc;
        color: #54718c;
    }

    .filter-reset-btn:hover {
        background: #e7f3ff;
        color: #087e8b;
    }

    /* Table */
    .upgrade-table {
        margin-bottom: 0;
        min-width: 1150px;
    }

    .upgrade-table thead th {
        padding: 15px 13px;
        border: 0;
        background: #edf5fc;
        color: #315575;
        font-size: 10px;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: .45px;
        white-space: nowrap;
    }

    .upgrade-table tbody td {
        padding: 15px 13px;
        vertical-align: middle;
        border-top: 1px solid #edf2f7;
        color: #42556a;
        font-size: 11px;
    }

    .upgrade-table tbody tr {
        transition: background .2s ease;
    }

    .upgrade-table tbody tr:hover {
        background: #f7fbff;
    }

    .request-id {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 7px;
        background: #eaf3ff;
        color: #2672ce;
        font-size: 11px;
        font-weight: 900;
    }

    /* Shop Information */
    .shop-info {
        display: flex;
        align-items: center;
        min-width: 145px;
    }

    .shop-icon {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 9px;
        border-radius: 10px;
        background: #e5f2ff;
        color: #2672ce;
    }

    .shop-name {
        color: #203b58;
        font-size: 11px;
        font-weight: 800;
    }

    .shop-info small {
        color: #91a0ae;
        font-size: 9px;
    }

    /* Plan Upgrade */
    .plan-upgrade {
        min-width: 165px;
        line-height: 1.8;
    }

    .plan-old {
        color: #8191a2;
        font-size: 10px;
        font-weight: 700;
    }

    .plan-new {
        color: #087e8b;
        font-size: 11px;
        font-weight: 900;
    }

    .plan-arrow {
        margin: 0 5px;
        color: #0b8790;
        font-size: 10px;
    }

    /* Billing and Amount */
    .billing-pill {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 7px;
        background: #f0f6fc;
        color: #52708d;
        font-size: 9px;
        font-weight: 800;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .amount-value {
        color: #203b58;
        font-size: 12px;
        font-weight: 900;
        white-space: nowrap;
    }

    /* Payment */
    .payment-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 115px;
    }

    .payment-method {
        color: #405c76;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .payment-info small {
        color: #91a0ae;
        font-size: 9px;
        word-break: break-word;
    }

    /* Date */
    .submitted-date {
        min-width: 120px;
        color: #64788b;
        font-size: 10px;
        white-space: nowrap;
    }

    /* Status */
    .status-pill {
        display: inline-flex;
        align-items: center;
        padding: 7px 10px;
        border-radius: 30px;
        font-size: 9px;
        font-weight: 900;
        white-space: nowrap;
        text-transform: uppercase;
        letter-spacing: .3px;
    }

    .status-dot {
        width: 6px;
        height: 6px;
        margin-right: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-pending {
        background: #fff0d9;
        color: #a66a0a;
    }

    .status-payment_submitted {
        background: #e2f1ff;
        color: #1769aa;
    }

    .status-under_verification {
        background: #eee8ff;
        color: #7045b5;
    }

    .status-activated {
        background: #dff6e9;
        color: #14804b;
    }

    .status-rejected {
        background: #ffe5e5;
        color: #c03939;
    }

    /* View Button */
    .btn-view-request {
        padding: 8px 13px;
        border: 0;
        border-radius: 8px;
        background: linear-gradient(120deg, #126b91, #087e8b);
        color: #fff !important;
        font-size: 10px;
        font-weight: 800;
        box-shadow: 0 3px 7px rgba(8,126,139,.15);
        transition: all .2s ease;
        white-space: nowrap;
    }

    .btn-view-request:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(8,126,139,.25);
    }

    /* Empty State */
    .empty-state {
        padding: 55px 15px;
        text-align: center;
        color: #8292a5;
    }

    .empty-icon {
        width: 75px;
        height: 75px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        border-radius: 22px;
        background: #eff6fc;
        color: #a9bed0;
        font-size: 30px;
        box-shadow: inset 0 2px 5px rgba(255,255,255,.8);
    }

    .empty-state h5 {
        margin-bottom: 7px;
        color: #40566e;
        font-size: 15px;
        font-weight: 800;
    }

    .empty-state p {
        margin-bottom: 17px;
        font-size: 11px;
    }

    .empty-reset-btn {
        padding: 8px 14px;
        border-radius: 8px;
        background: #eaf3ff;
        color: #2672ce;
        font-size: 10px;
        font-weight: 800;
    }

    .empty-reset-btn:hover {
        background: #dcecff;
        color: #175cae;
    }

    /* Pagination */
    .upgrade-pagination {
        padding: 15px 20px;
        border-top: 1px solid #edf2f7;
        background: #fff;
    }

    .pagination-info {
        color: #8292a5;
        font-size: 10px;
    }

    .pagination-info strong {
        color: #315575;
    }

    .upgrade-pagination .pagination {
        margin-bottom: 0;
    }

    .upgrade-pagination .page-link {
        margin: 0 2px;
        border: 1px solid #e3ebf3;
        border-radius: 7px;
        color: #52708d;
        font-size: 11px;
    }

    .upgrade-pagination .page-item.active .page-link {
        border-color: #087e8b;
        background: #087e8b;
        color: #fff;
    }

    /* Responsive */
    @media(max-width: 991px) {
        .upgrade-directory-header {
            align-items: flex-start;
        }

        .upgrade-filter-form {
            width: 100%;
        }

        .filter-select {
            flex: 1;
        }
    }

    @media(max-width: 767px) {
        .upgrade-hero {
            padding: 22px 19px;
        }

        .upgrade-hero h3 {
            font-size: 20px;
        }

        .upgrade-hero p {
            font-size: 11px;
            line-height: 1.6;
        }

        .upgrade-admin-badge {
            font-size: 10px;
        }

        .upgrade-stat {
            min-height: 120px;
        }

        .upgrade-stat .card-body {
            padding: 14px;
        }

        .upgrade-stat h3 {
            font-size: 23px;
        }

        .upgrade-stat p {
            font-size: 9px;
        }

        .upgrade-panel .card-header {
            padding: 16px;
        }

        .upgrade-directory-title h5 {
            font-size: 13px;
        }

        .upgrade-directory-title small {
            font-size: 9px;
        }

        .upgrade-pagination {
            padding: 13px;
        }
    }

    @media(max-width: 420px) {
        .upgrade-stat .stat-icon {
            width: 37px;
            height: 37px;
            font-size: 16px;
        }

        .upgrade-stat h3 {
            font-size: 21px;
        }

        .upgrade-filter-form {
            flex-wrap: nowrap;
        }
    }
</style>
@endpush
