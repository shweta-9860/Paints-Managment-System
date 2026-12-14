
@extends('superadmin.layouts.app')

@section('title', 'Edit Subscription Plan')

@section('content')

<div class="container-fluid subscription-plan-page">

    {{-- Premium Header --}}
    <div class="sp-hero mb-4">
        <div class="sp-hero-content">
            <div>
                <span class="sp-hero-tag">
                    <i class="fas fa-crown mr-1"></i> SUBSCRIPTION MANAGEMENT
                </span>

                <h3 class="font-weight-bold mt-2 mb-2">
                    <i class="fas fa-edit mr-2"></i>
                    Edit Subscription Plan
                </h3>

                <p class="mb-0">
                    Update {{ $subscriptionPlan->name }} plan details, pricing and module access.
                </p>
            </div>

            <a href="{{ route('superadmin.subscription-plans.index') }}"
               class="btn sp-back-btn mt-3 mt-md-0">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Plans
            </a>
        </div>

        <div class="sp-hero-decoration sp-decoration-one"></div>
        <div class="sp-hero-decoration sp-decoration-two"></div>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger sp-error-alert mb-4">
            <div class="d-flex align-items-center mb-2">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <strong>Please correct the following errors:</strong>
            </div>

            <ul class="mb-0 pl-4">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('superadmin.subscription-plans.update', $subscriptionPlan) }}"
          method="POST">

        @csrf
        @method('PUT')

        {{-- Basic Plan Information --}}
        <div class="sp-section-card mb-4">

            <div class="sp-section-header">
                <div class="d-flex align-items-center">
                    <div class="sp-section-icon sp-icon-blue">
                        <i class="fas fa-info-circle"></i>
                    </div>

                    <div>
                        <h5 class="mb-1">Basic Plan Information</h5>
                        <small>Manage subscription plan name and description</small>
                    </div>
                </div>

                <span class="sp-section-number">01</span>
            </div>

            <div class="sp-section-body">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="sp-label">
                            Plan Name <span class="text-danger">*</span>
                        </label>

                        <div class="sp-input-wrapper">
                            <i class="fas fa-tag"></i>
                            <input type="text"
                                   name="name"
                                   class="form-control sp-input"
                                   value="{{ old('name', $subscriptionPlan->name) }}"
                                   maxlength="100"
                                   placeholder="Enter subscription plan name"
                                   required>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="sp-label">Description</label>

                        <div class="sp-input-wrapper">
                            <i class="fas fa-align-left"></i>
                            <input type="text"
                                   name="description"
                                   class="form-control sp-input"
                                   value="{{ old('description', $subscriptionPlan->description) }}"
                                   maxlength="1000"
                                   placeholder="Enter plan description">
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Subscription Pricing --}}
        <div class="sp-section-card mb-4">

            <div class="sp-section-header">
                <div class="d-flex align-items-center">
                    <div class="sp-section-icon sp-icon-green">
                        <i class="fas fa-rupee-sign"></i>
                    </div>

                    <div>
                        <h5 class="mb-1">Subscription Pricing</h5>
                        <small>Configure pricing for different billing cycles</small>
                    </div>
                </div>

                <span class="sp-section-number">02</span>
            </div>

            <div class="sp-section-body">
                <div class="row">

                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="sp-price-card price-blue">
                            <div class="sp-price-icon">
                                <i class="fas fa-calendar-alt"></i>
                            </div>

                            <label class="sp-label">
                                Monthly Price (₹) <span class="text-danger">*</span>
                            </label>

                            <input type="number"
                                   name="monthly_price"
                                   class="form-control sp-input"
                                   value="{{ old('monthly_price', $subscriptionPlan->monthly_price) }}"
                                   min="0"
                                   step="0.01"
                                   placeholder="0.00"
                                   required>
                            <small>Monthly billing cycle</small>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="sp-price-card price-green">
                            <div class="sp-price-icon">
                                <i class="fas fa-calendar-week"></i>
                            </div>

                            <label class="sp-label">
                                Quarterly Price (₹) <span class="text-danger">*</span>
                            </label>

                            <input type="number"
                                   name="quarterly_price"
                                   class="form-control sp-input"
                                   value="{{ old('quarterly_price', $subscriptionPlan->quarterly_price) }}"
                                   min="0"
                                   step="0.01"
                                   placeholder="0.00"
                                   required>
                            <small>Every 3 months</small>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="sp-price-card price-orange">
                            <div class="sp-price-icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>

                            <label class="sp-label">
                                Half-Yearly Price (₹) <span class="text-danger">*</span>
                            </label>

                            <input type="number"
                                   name="half_yearly_price"
                                   class="form-control sp-input"
                                   value="{{ old('half_yearly_price', $subscriptionPlan->half_yearly_price) }}"
                                   min="0"
                                   step="0.01"
                                   placeholder="0.00"
                                   required>
                            <small>Every 6 months</small>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="sp-price-card price-purple">
                            <div class="sp-price-icon">
                                <i class="fas fa-calendar"></i>
                            </div>

                            <label class="sp-label">
                                Yearly Price (₹) <span class="text-danger">*</span>
                            </label>

                            <input type="number"
                                   name="yearly_price"
                                   class="form-control sp-input"
                                   value="{{ old('yearly_price', $subscriptionPlan->yearly_price) }}"
                                   min="0"
                                   step="0.01"
                                   placeholder="0.00"
                                   required>
                            <small>Annual billing cycle</small>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Trial & Usage Limits --}}
        <div class="sp-section-card mb-4">

            <div class="sp-section-header">
                <div class="d-flex align-items-center">
                    <div class="sp-section-icon sp-icon-orange">
                        <i class="fas fa-sliders-h"></i>
                    </div>

                    <div>
                        <h5 class="mb-1">Trial Period & Usage Limits</h5>
                        <small>Configure trial duration and account limitations</small>
                    </div>
                </div>

                <span class="sp-section-number">03</span>
            </div>

            <div class="sp-section-body">
                <div class="row">

                    <div class="col-lg-4 col-md-6 mb-3">
                        <div class="sp-limit-card limit-blue">
                            <div class="sp-limit-icon">
                                <i class="fas fa-gift"></i>
                            </div>

                            <label class="sp-label">
                                Free Trial Days <span class="text-danger">*</span>
                            </label>

                            <input type="number"
                                   name="trial_days"
                                   class="form-control sp-input"
                                   value="{{ old('trial_days', $subscriptionPlan->trial_days) }}"
                                   min="0"
                                   max="365"
                                   required>

                            <small>Enter trial duration in days</small>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 mb-3">
                        <div class="sp-limit-card limit-green">
                            <div class="sp-limit-icon">
                                <i class="fas fa-users"></i>
                            </div>

                            <label class="sp-label">Maximum Users</label>

                            <input type="number"
                                   name="max_users"
                                   class="form-control sp-input"
                                   value="{{ old('max_users', $subscriptionPlan->max_users) }}"
                                   min="1"
                                   placeholder="Unlimited">

                            <small>Leave blank for unlimited users</small>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 mb-3">
                        <div class="sp-limit-card limit-purple">
                            <div class="sp-limit-icon">
                                <i class="fas fa-code-branch"></i>
                            </div>

                            <label class="sp-label">Maximum Branches</label>

                            <input type="number"
                                   name="max_branches"
                                   class="form-control sp-input"
                                   value="{{ old('max_branches', $subscriptionPlan->max_branches) }}"
                                   min="1"
                                   placeholder="Unlimited">

                            <small>Leave blank for unlimited branches</small>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Module Selection --}}
        <div class="sp-section-card mb-4">

            <div class="sp-section-header">
                <div class="d-flex align-items-center">
                    <div class="sp-section-icon sp-icon-purple">
                        <i class="fas fa-puzzle-piece"></i>
                    </div>

                    <div>
                        <h5 class="mb-1">Plan Module Access</h5>
                        <small>Choose which modules will be available in this plan</small>
                    </div>
                </div>

                <span class="sp-section-number">04</span>
            </div>

            <div class="sp-section-body">

                <div class="sp-module-toolbar mb-4">
                    <div>
                        <h6 class="font-weight-bold mb-1">Available System Modules</h6>
                        <small>Select the modules included in this subscription plan.</small>
                    </div>

                    <div class="d-flex flex-wrap mt-2 mt-md-0">
                        <button type="button"
                                class="btn sp-select-btn mr-2 mb-1"
                                id="selectAllModules">
                            <i class="fas fa-check-double mr-1"></i>
                            Select All
                        </button>

                        <button type="button"
                                class="btn sp-clear-btn mb-1"
                                id="clearAllModules">
                            <i class="fas fa-times mr-1"></i>
                            Clear All
                        </button>
                    </div>
                </div>

                @php
                    $currentModules = old('modules', $selectedModules);
                @endphp

                <div class="row">

                    @foreach($modules as $key => $label)

                        <div class="col-xl-3 col-lg-4 col-md-6 mb-3">

                            <label class="sp-module-option d-flex align-items-center h-100">

                                <input type="checkbox"
                                       name="modules[]"
                                       value="{{ $key }}"
                                       class="module-checkbox">

                                <span class="sp-module-check">
                                    <i class="fas fa-check"></i>
                                </span>

                                <span class="sp-module-name">
                                    {{ $label }}
                                </span>

                            </label>

                        </div>

                    @endforeach

                </div>

                <div class="sp-module-summary">
                    <div class="d-flex align-items-center">
                        <div class="sp-summary-icon">
                            <i class="fas fa-puzzle-piece"></i>
                        </div>

                        <div>
                            <strong>Selected Modules</strong>
                            <small class="d-block">Total modules included in this plan</small>
                        </div>
                    </div>

                    <div class="sp-module-count">
                        <span id="selectedModuleCount">0</span>
                        <small>Modules</small>
                    </div>
                </div>

            </div>
        </div>

        {{-- Plan Status --}}
        <div class="sp-section-card mb-4">

            <div class="sp-section-body">
                <div class="sp-status-panel">
                    <div class="d-flex align-items-center">
                        <div class="sp-status-icon">
                            <i class="fas fa-toggle-on"></i>
                        </div>

                        <div>
                            <h6 class="font-weight-bold mb-1">Subscription Plan Status</h6>
                            <small>Enable or disable this subscription plan</small>
                        </div>
                    </div>

                    <div class="custom-control custom-switch sp-custom-switch">
                        <input type="checkbox"
                               class="custom-control-input"
                               id="is_active"
                               name="is_active"
                               value="1"
                               {{ old('is_active', $subscriptionPlan->is_active) ? 'checked' : '' }}>

                        <label class="custom-control-label font-weight-bold"
                               for="is_active">
                            Active
                        </label>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Actions --}}
        <div class="sp-form-actions mb-4">
            <a href="{{ route('superadmin.subscription-plans.index') }}"
               class="btn sp-cancel-btn">
                <i class="fas fa-times mr-1"></i>
                Cancel
            </a>

            <button type="submit" class="btn sp-submit-btn">
                <i class="fas fa-save mr-2"></i>
                Update Subscription Plan
            </button>
        </div>

    </form>

</div>

@endsection

@push('styles')
<style>
    .subscription-plan-page {
        font-family: 'Inter', sans-serif;
        color: #263b50;
    }

    /* Hero */
    .sp-hero {
        position: relative;
        overflow: hidden;
        border-radius: 20px;
        padding: 30px;
        color: #fff;
        background: linear-gradient(120deg, #082f52, #087e8b);
        box-shadow: 0 10px 25px rgba(8, 47, 82, .20);
    }

    .sp-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
    }

    .sp-hero-tag {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 30px;
        background: rgba(255,255,255,.15);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
    }

    .sp-hero h3 {
        font-size: 25px;
        letter-spacing: -.5px;
    }

    .sp-hero p {
        color: rgba(255,255,255,.82);
        font-size: 13px;
    }

    .sp-back-btn {
        padding: 11px 18px;
        border-radius: 10px;
        color: #07516b;
        font-size: 12px;
        font-weight: 800;
        box-shadow: 0 5px 12px rgba(0,0,0,.12);
    }

    .sp-back-btn:hover {
        background: #eaf8ff;
        color: #07516b;
        transform: translateY(-2px);
    }

    .sp-hero-decoration {
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.06);
    }

    .sp-decoration-one {
        width: 210px;
        height: 210px;
        right: 12%;
        top: -120px;
    }

    .sp-decoration-two {
        width: 140px;
        height: 140px;
        right: 2%;
        bottom: -95px;
    }

    /* Section Cards */
    .sp-section-card {
        background: #fff;
        border: 1px solid #e9f0f6;
        border-radius: 17px;
        overflow: hidden;
        box-shadow: 0 5px 18px rgba(24, 60, 90, .07),
                    0 2px 4px rgba(24, 60, 90, .03);
        transition: all .25s ease;
    }

    .sp-section-card:hover {
        box-shadow: 0 9px 25px rgba(24, 60, 90, .10);
    }

    .sp-section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 24px;
        border-bottom: 1px solid #edf2f7;
        background: linear-gradient(180deg, #fff, #fbfdff);
    }

    .sp-section-header h5 {
        color: #16466b;
        font-size: 15px;
        font-weight: 800;
    }

    .sp-section-header small {
        color: #8999a9;
        font-size: 11px;
    }

    .sp-section-number {
        color: #d5e2ee;
        font-size: 25px;
        font-weight: 900;
    }

    .sp-section-body {
        padding: 24px;
    }

    .sp-section-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        margin-right: 13px;
        font-size: 17px;
        box-shadow: inset 0 2px 5px rgba(255,255,255,.65),
                    0 4px 9px rgba(0,0,0,.05);
    }

    .sp-icon-blue {
        color: #2476bd;
        background: #e5f2ff;
    }

    .sp-icon-green {
        color: #15966c;
        background: #e0f8ed;
    }

    .sp-icon-orange {
        color: #d98220;
        background: #fff0dc;
    }

    .sp-icon-purple {
        color: #7952c7;
        background: #f0e9ff;
    }

    /* Form Fields */
    .sp-label {
        display: block;
        margin-bottom: 8px;
        color: #344f68;
        font-size: 12px;
        font-weight: 800;
    }

    .sp-input-wrapper {
        position: relative;
    }

    .sp-input-wrapper > i {
        position: absolute;
        left: 13px;
        top: 14px;
        color: #8ba3b8;
        font-size: 13px;
        z-index: 2;
    }

    .sp-input,
    .form-control.sp-input {
        min-height: 43px;
        border: 1px solid #dce7f0;
        border-radius: 10px;
        background: #f9fbfe;
        color: #263b50;
        font-size: 12px;
        font-weight: 600;
        box-shadow: inset 0 1px 2px rgba(20, 50, 80, .025);
        transition: all .2s ease;
    }

    .sp-input-wrapper .sp-input {
        padding-left: 37px;
    }

    .sp-input:focus {
        background: #fff;
        border-color: #2585bd;
        box-shadow: 0 0 0 .17rem rgba(37, 133, 189, .12);
    }

    .sp-input::placeholder {
        color: #a4b2bf;
        font-weight: 400;
    }

    /* Pricing Cards */
    .sp-price-card {
        height: 100%;
        padding: 17px;
        border-radius: 15px;
        border: 1px solid transparent;
        transition: all .25s ease;
    }

    .sp-price-card:hover,
    .sp-limit-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(30, 60, 90, .10);
    }

    .price-blue {
        background: linear-gradient(145deg, #f0f7ff, #e3f0ff);
        border-color: #d7e9ff;
        box-shadow: 0 5px 12px rgba(45, 120, 190, .08);
    }

    .price-green {
        background: linear-gradient(145deg, #edfff7, #ddf8eb);
        border-color: #d2f0e1;
        box-shadow: 0 5px 12px rgba(30, 150, 100, .08);
    }

    .price-orange {
        background: linear-gradient(145deg, #fff8ed, #ffeed7);
        border-color: #f8e5c8;
        box-shadow: 0 5px 12px rgba(210, 135, 35, .08);
    }

    .price-purple {
        background: linear-gradient(145deg, #f7f2ff, #eee5ff);
        border-color: #e8dcff;
        box-shadow: 0 5px 12px rgba(120, 80, 190, .08);
    }

    .sp-price-icon,
    .sp-limit-icon {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
        border-radius: 11px;
        background: rgba(255,255,255,.75);
        color: #2879b5;
        box-shadow: 0 3px 8px rgba(20, 50, 80, .07);
    }

    .price-green .sp-price-icon,
    .limit-green .sp-limit-icon {
        color: #15966c;
    }

    .price-orange .sp-price-icon {
        color: #d98220;
    }

    .price-purple .sp-price-icon,
    .limit-purple .sp-limit-icon {
        color: #7952c7;
    }

    .sp-price-card small,
    .sp-limit-card small {
        display: block;
        margin-top: 8px;
        color: #8295a7;
        font-size: 10px;
    }

    /* Usage Limits */
    .sp-limit-card {
        height: 100%;
        padding: 18px;
        border: 1px solid transparent;
        border-radius: 15px;
        transition: all .25s ease;
    }

    .limit-blue {
        background: linear-gradient(145deg, #f0f7ff, #e4f1ff);
        border-color: #dceaff;
    }

    .limit-green {
        background: linear-gradient(145deg, #edfff7, #e0f8ed);
        border-color: #d8f0e4;
    }

    .limit-purple {
        background: linear-gradient(145deg, #f7f2ff, #eee6ff);
        border-color: #e8ddff;
    }

    /* Module Toolbar */
    .sp-module-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        padding: 15px 17px;
        border-radius: 13px;
        background: #f4f9fe;
        border: 1px solid #e2edf7;
    }

    .sp-module-toolbar h6 {
        color: #16466b;
        font-size: 13px;
    }

    .sp-module-toolbar small {
        color: #8a9bac;
        font-size: 11px;
    }

    .sp-select-btn,
    .sp-clear-btn {
        padding: 8px 13px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 800;
    }

    .sp-select-btn {
        color: #fff;
        background: #087e8b;
        border: 1px solid #087e8b;
    }

    .sp-select-btn:hover {
        background: #066a75;
        color: #fff;
    }

    .sp-clear-btn {
        color: #60778b;
        background: #fff;
        border: 1px solid #dce7f0;
    }

    .sp-clear-btn:hover {
        background: #edf4fa;
        color: #16466b;
    }

    /* Module Options */
    .sp-module-option {
        position: relative;
        min-height: 62px;
        padding: 13px 14px;
        border-radius: 12px;
        border: 1px solid #e0ebf5;
        background: linear-gradient(145deg, #f8fbff, #eff6fd);
        cursor: pointer;
        transition: all .22s ease;
        box-shadow: 0 3px 8px rgba(25, 70, 110, .035);
    }

    .sp-module-option:hover {
        background: #e7f3ff;
        border-color: #80b8e8;
        transform: translateY(-3px);
        box-shadow: 0 7px 15px rgba(20, 75, 120, .10);
    }

    .module-checkbox {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .sp-module-check {
        width: 22px;
        height: 22px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 11px;
        border: 1.5px solid #c5d6e5;
        border-radius: 6px;
        background: #fff;
        color: transparent;
        font-size: 11px;
        transition: all .2s ease;
    }

    .sp-module-name {
        color: #3d566d;
        font-size: 11px;
        font-weight: 800;
    }

    .sp-module-option:has(.module-checkbox:checked) {
        background: linear-gradient(145deg, #eaf7ff, #e1f2ff);
        border-color: #60a8d8;
        box-shadow: inset 0 0 0 1px rgba(60, 145, 205, .12),
                    0 5px 12px rgba(30, 110, 170, .08);
    }

    .module-checkbox:checked + .sp-module-check {
        background: #087e8b;
        border-color: #087e8b;
        color: #fff;
        box-shadow: 0 3px 7px rgba(8, 126, 139, .25);
    }

    .sp-module-option:focus-within {
        outline: 2px solid rgba(37, 133, 189, .25);
        outline-offset: 2px;
    }

    .sp-module-summary {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 18px;
        border: 1px solid #dcebf7;
        border-radius: 13px;
        background: linear-gradient(110deg, #eff8ff, #f5faff);
    }

    .sp-summary-icon {
        width: 39px;
        height: 39px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        border-radius: 11px;
        color: #2476bd;
        background: #dceeff;
    }

    .sp-module-summary strong {
        display: block;
        color: #16466b;
        font-size: 12px;
    }

    .sp-module-summary small {
        color: #8a9bac;
        font-size: 10px;
    }

    .sp-module-count {
        min-width: 65px;
        text-align: center;
        color: #087e8b;
    }

    .sp-module-count span {
        display: block;
        font-size: 23px;
        line-height: 1.1;
        font-weight: 900;
    }

    .sp-module-count small {
        font-weight: 700;
    }

    /* Status */
    .sp-status-panel {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        padding: 18px;
        border: 1px solid #dcefe6;
        border-radius: 14px;
        background: linear-gradient(110deg, #f0fff7, #e9f9f0);
    }

    .sp-status-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 13px;
        border-radius: 12px;
        background: #d8f5e6;
        color: #15966c;
        font-size: 18px;
    }

    .sp-status-panel h6 {
        color: #23664d;
        font-size: 13px;
    }

    .sp-status-panel small {
        color: #7e9c8e;
        font-size: 11px;
    }

    .sp-custom-switch {
        padding-left: 3rem;
    }

    .sp-custom-switch .custom-control-label {
        color: #23754f;
        font-size: 12px;
        padding-top: 3px;
        cursor: pointer;
    }

    .sp-custom-switch .custom-control-label::before {
        width: 2.3rem;
        height: 1.2rem;
        left: -3rem;
        border-radius: 20px;
    }

    .sp-custom-switch .custom-control-label::after {
        width: calc(1.2rem - 4px);
        height: calc(1.2rem - 4px);
        left: calc(-3rem + 2px);
        border-radius: 50%;
    }

    .sp-custom-switch .custom-control-input:checked ~ .custom-control-label::before {
        background: #15966c;
        border-color: #15966c;
    }

    /* Form Actions */
    .sp-form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        flex-wrap: wrap;
        padding: 18px 20px;
        border-radius: 15px;
        background: #fff;
        border: 1px solid #e7eef5;
        box-shadow: 0 5px 16px rgba(24, 60, 90, .06);
    }

    .sp-cancel-btn,
    .sp-submit-btn {
        padding: 11px 21px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 800;
        transition: all .2s ease;
    }

    .sp-cancel-btn {
        margin-right: 10px;
        color: #60778b;
        background: #f1f5f9;
        border: 1px solid #e0e8ef;
    }

    .sp-cancel-btn:hover {
        background: #e5edf4;
        color: #16466b;
    }

    .sp-submit-btn {
        color: #fff;
        background: linear-gradient(120deg, #087e8b, #086b91);
        border: 0;
        box-shadow: 0 5px 12px rgba(8, 126, 139, .22);
    }

    .sp-submit-btn:hover {
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 17px rgba(8, 126, 139, .30);
    }

    .sp-error-alert {
        border: 0;
        border-left: 4px solid #dc3545;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(220, 53, 69, .08);
        font-size: 12px;
    }

    /* Responsive */
    @media (max-width: 767px) {
        .sp-hero {
            padding: 22px 18px;
        }

        .sp-hero h3 {
            font-size: 20px;
        }

        .sp-section-header {
            padding: 16px;
        }

        .sp-section-body {
            padding: 17px;
        }

        .sp-section-number {
            font-size: 20px;
        }

        .sp-module-toolbar {
            align-items: flex-start;
        }

        .sp-status-panel {
            align-items: flex-start;
            gap: 15px;
        }

        .sp-form-actions {
            justify-content: stretch;
        }

        .sp-cancel-btn,
        .sp-submit-btn {
            flex: 1;
            text-align: center;
            margin-bottom: 5px;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const checkboxes = document.querySelectorAll('.module-checkbox');
        const countDisplay = document.getElementById('selectedModuleCount');

        const currentModules = @json(array_values($currentModules));

        function updateCount() {
            countDisplay.textContent =
                document.querySelectorAll('.module-checkbox:checked').length;
        }

        // Restore currently selected modules.
        checkboxes.forEach(function (checkbox) {
            checkbox.checked = currentModules.includes(checkbox.value);
        });

        // Select all modules.
        document.getElementById('selectAllModules').addEventListener('click', function () {
            checkboxes.forEach(function (checkbox) {
                checkbox.checked = true;
            });

            updateCount();
        });

        // Clear all modules.
        document.getElementById('clearAllModules').addEventListener('click', function () {
            checkboxes.forEach(function (checkbox) {
                checkbox.checked = false;
            });

            updateCount();
        });

        // Update count on individual selection.
        checkboxes.forEach(function (checkbox) {
            checkbox.addEventListener('change', updateCount);
        });

        updateCount();

    });
</script>
@endpush
