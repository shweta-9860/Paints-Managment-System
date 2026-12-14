
@extends('superadmin.layouts.app')

@section('title', 'Shop Subscription')

@section('content')

<style>
    .subscription-page {
        font-family: 'Inter', sans-serif;
    }

    .subscription-banner {
        background: linear-gradient(120deg, #123b59, #176b83);
        color: #fff;
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 22px;
        box-shadow: 0 8px 22px rgba(18,59,89,.16);
    }

    .subscription-banner h3 {
        font-size: 22px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .subscription-banner p {
        margin: 0;
        color: rgba(255,255,255,.8);
        font-size: 13px;
    }

    .subscription-panel {
        background: #fff;
        border: 1px solid #e8eef4;
        border-radius: 15px;
        padding: 24px;
        box-shadow: 0 5px 18px rgba(31,55,75,.055);
        margin-bottom: 22px;
    }

    .subscription-panel h5 {
        color: #183b55;
        font-weight: 800;
        font-size: 16px;
        margin-bottom: 20px;
    }

    .subscription-panel label {
        color: #526477;
        font-size: 12px;
        font-weight: 700;
    }

    .subscription-panel .form-control {
        height: 43px;
        border: 1px solid #dce6ef;
        border-radius: 9px;
        font-size: 13px;
        box-shadow: none;
    }

    .subscription-panel textarea.form-control {
        height: auto;
    }

    .subscription-panel .form-control:focus {
        border-color: #2785b7;
        box-shadow: 0 0 0 3px rgba(39,133,183,.10);
    }

    .btn-subscription {
        background: linear-gradient(135deg,#176c91,#155578);
        border: 0;
        color: #fff;
        border-radius: 9px;
        padding: 10px 20px;
        font-size: 13px;
        font-weight: 800;
    }

    .btn-subscription:hover {
        color: #fff;
        background: #104563;
    }

    .btn-back {
        background: #edf4f9;
        color: #31546d;
        border-radius: 9px;
        padding: 10px 17px;
        font-size: 13px;
        font-weight: 700;
    }

    .current-plan {
        background: #f2f8fc;
        border: 1px solid #dceaf3;
        border-radius: 12px;
        padding: 17px;
        margin-bottom: 22px;
    }

    .current-plan strong {
        color: #183b55;
    }

    .module-list {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
        margin-top: 10px;
    }

    .module-badge {
        background: #e4f2fb;
        color: #28658e;
        padding: 6px 10px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
    }
</style>

<div class="container-fluid subscription-page">

    <div class="subscription-banner">
        <h3>
            <i class="fas fa-crown mr-2"></i>
            SHOP SUBSCRIPTION MANAGEMENT
        </h3>
        <p>
            Assign, upgrade and manage subscription plans for this shop.
        </p>
    </div>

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

    <div class="subscription-panel">

        <h5>
            <i class="fas fa-store text-primary mr-2"></i>
            Shop Information
        </h5>

        <div class="row">
            <div class="col-md-4 mb-2">
                <small class="text-muted">Shop Name</small>
                <div><strong>{{ $shop->shop_name }}</strong></div>
            </div>

            <div class="col-md-4 mb-2">
                <small class="text-muted">Shop ID</small>
                <div><strong>#{{ $shop->id }}</strong></div>
            </div>

            <div class="col-md-4 mb-2">
                <small class="text-muted">Shop Status</small>
                <div>
                    @if($shop->is_active)
                        <span class="badge badge-success">Active</span>
                    @else
                        <span class="badge badge-danger">Inactive</span>
                    @endif
                </div>
            </div>
        </div>

    </div>

    @if($latestSubscription)
        <div class="current-plan">

            <h6 class="font-weight-bold text-primary mb-3">
                <i class="fas fa-history mr-2"></i>
                Latest Subscription Record
            </h6>

            <div class="row">
                <div class="col-md-3 mb-2">
                    <small class="text-muted">Plan</small>
                    <div>
                        <strong>{{ $latestSubscription->plan->name ?? 'Plan unavailable' }}</strong>
                    </div>
                </div>

                <div class="col-md-3 mb-2">
                    <small class="text-muted">Status</small>
                    <div>
                        <strong>{{ ucfirst($latestSubscription->status) }}</strong>
                    </div>
                </div>

                <div class="col-md-3 mb-2">
                    <small class="text-muted">Start Date</small>
                    <div>
                        <strong>
                            {{ $latestSubscription->starts_at?->format('d M Y') ?? '—' }}
                        </strong>
                    </div>
                </div>

                <div class="col-md-3 mb-2">
                    <small class="text-muted">Expiry Date</small>
                    <div>
                        <strong>
                            {{ $latestSubscription->expires_at?->format('d M Y') ?? '—' }}
                        </strong>
                    </div>
                </div>
            </div>

            @if($latestSubscription->plan)
                <div class="module-list">
                    @forelse($latestSubscription->plan->modules as $module)
                        <span class="module-badge">
                            {{ ucwords(str_replace('_', ' ', $module->module_key)) }}
                        </span>
                    @empty
                        <span class="text-muted small">No modules assigned to this plan.</span>
                    @endforelse
                </div>
            @endif

        </div>
    @endif

    <div class="subscription-panel">

        <h5>
            <i class="fas fa-crown text-warning mr-2"></i>
            Assign / Upgrade Subscription Plan
        </h5>

        @if($plans->isEmpty())

            <div class="alert alert-warning mb-0">
                No active subscription plans are available.
                Please create or activate a plan first.
            </div>

        @else

            <form method="POST"
                  action="{{ route('superadmin.shops.subscription.update', $shop->id) }}">

                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>Select Subscription Plan *</label>

                        <select name="subscription_plan_id"
                                id="subscription_plan_id"
                                class="form-control"
                                required>

                            <option value="">Choose Plan</option>

                            @foreach($plans as $plan)
                                <option value="{{ $plan->id }}"
                                        {{ old('subscription_plan_id') == $plan->id ? 'selected' : '' }}>
                                    {{ $plan->name }}
                                    ({{ $plan->modules->count() }} Modules)
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Billing Cycle *</label>

                        <select name="billing_cycle"
                                class="form-control"
                                required>

                            <option value="monthly" {{ old('billing_cycle') == 'monthly' ? 'selected' : '' }}>
                                Monthly
                            </option>

                            <option value="quarterly" {{ old('billing_cycle') == 'quarterly' ? 'selected' : '' }}>
                                Quarterly
                            </option>

                            <option value="half_yearly" {{ old('billing_cycle') == 'half_yearly' ? 'selected' : '' }}>
                                Half Yearly
                            </option>

                            <option value="yearly" {{ old('billing_cycle') == 'yearly' ? 'selected' : '' }}>
                                Yearly
                            </option>

                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Subscription Start Date *</label>

                        <input type="date"
                               name="starts_at"
                               class="form-control"
                               value="{{ old('starts_at', now()->format('Y-m-d')) }}"
                               required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Custom Expiry Date</label>

                        <input type="date"
                               name="expires_at"
                               class="form-control"
                               value="{{ old('expires_at') }}">

                        <small class="text-muted">
                            Leave blank to calculate automatically.
                        </small>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Subscription Status *</label>

                        <select name="status"
                                class="form-control"
                                required>

                            <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="trial" {{ old('status') == 'trial' ? 'selected' : '' }}>
                                Trial
                            </option>

                        </select>
                    </div>

                    <div class="col-12 mb-3">
                        <label>Admin Notes</label>

                        <textarea name="notes"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Enter payment reference or subscription notes...">{{ old('notes') }}</textarea>
                    </div>

                </div>

                <hr>

                <div class="d-flex flex-wrap justify-content-between">

                    <a href="{{ route('superadmin.shops.index') }}"
                       class="btn btn-back">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Back to Shops
                    </a>

                    <button type="submit"
                            class="btn btn-subscription"
                            onclick="return confirm('Are you sure you want to assign this subscription plan?');">

                        <i class="fas fa-check-circle mr-1"></i>
                        Assign Subscription

                    </button>

                </div>

            </form>

        @endif

    </div>

</div>

@endsection
