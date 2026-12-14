
@extends('superadmin.layouts.app')

@section('title', 'Create Subscription Plan')

@section('content')

<style>
    .sp-create-page {
        color: #243650;
    }

    /* Hero Header */
    .sp-create-hero {
        position: relative;
        overflow: hidden;
        border: 0;
        border-radius: 20px;
        background: linear-gradient(120deg, #082f52 0%, #075d78 55%, #087e8b 100%);
        box-shadow: 0 12px 28px rgba(8,65,91,.20),
                    0 4px 9px rgba(8,65,91,.10);
    }

    .sp-create-hero::before,
    .sp-create-hero::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
        pointer-events: none;
    }

    .sp-create-hero::before {
        width: 230px;
        height: 230px;
        right: 8%;
        top: -135px;
    }

    .sp-create-hero::after {
        width: 170px;
        height: 170px;
        right: -35px;
        bottom: -100px;
    }

    .sp-hero-content {
        position: relative;
        z-index: 1;
    }

    .sp-hero-icon {
        width: 50px;
        height: 50px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,.15);
        color: #fff;
        font-size: 21px;
        margin-right: 14px;
        box-shadow: inset 0 1px 5px rgba(255,255,255,.15),
                    0 5px 12px rgba(0,0,0,.12);
    }

    .sp-create-hero h3 {
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -.4px;
    }

    .sp-create-hero p {
        font-size: 12px;
        color: rgba(255,255,255,.82);
    }

    .sp-back-btn {
        background: #fff;
        color: #07516b !important;
        border: 0;
        border-radius: 11px;
        padding: 11px 17px;
        font-size: 12px;
        font-weight: 800;
        box-shadow: 0 5px 13px rgba(0,0,0,.13);
        transition: all .25s ease;
    }

    .sp-back-btn:hover {
        transform: translateY(-3px);
        background: #eafafa;
        box-shadow: 0 9px 18px rgba(0,0,0,.18);
    }

    /* Form Section Cards */
    .sp-form-card {
        border: 0;
        border-radius: 18px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 8px 25px rgba(31,55,85,.075),
                    0 2px 5px rgba(31,55,85,.035);
        transition: all .25s ease;
    }

    .sp-form-card:hover {
        box-shadow: 0 11px 28px rgba(31,55,85,.10),
                    0 3px 8px rgba(31,55,85,.04);
    }

    .sp-section-header {
        padding: 19px 23px;
        background: linear-gradient(180deg,#fff,#fafdff);
        border-bottom: 1px solid #edf2f7;
        display: flex;
        align-items: center;
    }

    .sp-section-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        font-size: 16px;
        box-shadow: 3px 4px 9px rgba(0,0,0,.07),
                    inset 1px 1px 2px rgba(255,255,255,.9);
    }

    .sp-icon-blue {
        background: #dcecff;
        color: #2873ae;
    }

    .sp-icon-green {
        background: #d8f5e4;
        color: #16834a;
    }

    .sp-icon-orange {
        background: #ffebcc;
        color: #bd7515;
    }

    .sp-icon-purple {
        background: #eee5ff;
        color: #7952b3;
    }

    .sp-icon-teal {
        background: #d9f5f2;
        color: #087f83;
    }

    .sp-section-title {
        color: #123b5d;
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 3px;
    }

    .sp-section-subtitle {
        color: #91a0b1;
        font-size: 10px;
        margin: 0;
    }

    .sp-section-body {
        padding: 24px;
    }

    /* Form Controls */
    .sp-field-label {
        display: block;
        color: #304b68;
        font-size: 11px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .sp-required {
        color: #e05260;
    }

    .sp-form-control {
        width: 100%;
        min-height: 44px;
        padding: 10px 13px;
        border: 1px solid #dce7f0;
        border-radius: 10px;
        background: #fbfdff;
        color: #30445e;
        font-size: 12px;
        transition: all .2s ease;
    }

    .sp-form-control::placeholder {
        color: #a8b4c2;
    }

    .sp-form-control:focus {
        outline: none;
        border-color: #2585bd;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(37,133,189,.10),
                    0 3px 8px rgba(37,133,189,.05);
    }

    textarea.sp-form-control {
        min-height: 95px;
        resize: vertical;
    }

    .sp-field-help {
        display: block;
        color: #93a0af;
        font-size: 10px;
        margin-top: 6px;
    }

    .sp-input-group {
        position: relative;
    }

    .sp-input-prefix {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #087f83;
        font-size: 13px;
        font-weight: 800;
        z-index: 2;
    }

    .sp-input-group .sp-form-control {
        padding-left: 30px;
    }

    /* Pricing Cards */
    .sp-price-card {
        height: 100%;
        padding: 16px;
        border-radius: 14px;
        border: 1px solid #e4edf5;
        background: linear-gradient(145deg,#fff,#f7fbff);
        box-shadow: 0 4px 10px rgba(35,75,110,.045),
                    inset 0 1px 2px #fff;
        transition: all .25s ease;
    }

    .sp-price-card:hover {
        transform: translateY(-4px);
        border-color: #b8d9ee;
        box-shadow: 0 9px 18px rgba(35,75,110,.09);
    }

    .sp-price-card label {
        color: #456078;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .4px;
        margin-bottom: 10px;
    }

    /* Module Cards */
    .sp-module-option {
        position: relative;
        display: flex;
        align-items: center;
        min-height: 60px;
        height: 100%;
        padding: 13px;
        margin: 0;
        border-radius: 12px;
        border: 1px solid #e0ebf5;
        background: linear-gradient(145deg,#f8fbff,#edf5fc);
        cursor: pointer;
        transition: all .22s ease;
        box-shadow: 0 3px 7px rgba(35,75,110,.035),
                    inset 0 1px 2px rgba(255,255,255,.9);
    }

    .sp-module-option:hover {
        transform: translateY(-3px);
        border-color: #83bce3;
        background: #edf7ff;
        box-shadow: 0 7px 15px rgba(20,75,120,.09);
    }

    .sp-module-option.selected {
        background: linear-gradient(135deg,#e3f5f3,#d5efed);
        border-color: #75c7bf;
        box-shadow: 0 5px 12px rgba(8,127,131,.09),
                    inset 0 1px 2px rgba(255,255,255,.9);
    }

    .sp-module-checkbox {
        width: 17px;
        height: 17px;
        margin: 0 10px 0 0;
        accent-color: #087f83;
        flex-shrink: 0;
        cursor: pointer;
    }

    .sp-module-label {
        color: #344e68;
        font-size: 11px;
        font-weight: 700;
        line-height: 1.4;
    }

    .sp-module-option.selected .sp-module-label {
        color: #087f83;
    }

    .sp-module-toolbar {
        display: flex;
        gap: 7px;
        flex-wrap: wrap;
    }

    .sp-module-tool-btn {
        border-radius: 8px;
        padding: 7px 12px;
        font-size: 10px;
        font-weight: 800;
        transition: .2s;
    }

    .sp-module-tool-btn:hover {
        transform: translateY(-2px);
    }

    .sp-selected-counter {
        display: inline-flex;
        align-items: center;
        padding: 9px 13px;
        border-radius: 9px;
        background: #e6f6f5;
        color: #087f83;
        font-size: 11px;
        font-weight: 800;
    }

    /* Status Switch */
    .sp-status-panel {
        padding: 18px;
        border-radius: 13px;
        background: linear-gradient(135deg,#f2faf6,#e9f7ef);
        border: 1px solid #d7efdf;
        box-shadow: inset 0 1px 2px rgba(255,255,255,.9);
    }

    .sp-status-title {
        color: #245a3e;
        font-size: 12px;
        font-weight: 800;
    }

    .sp-status-description {
        color: #7b9b88;
        font-size: 10px;
        margin-top: 4px;
    }

    .sp-status-toggle {
        width: 45px;
        height: 23px;
        cursor: pointer;
    }

    .sp-status-toggle:checked {
        background-color: #087f83;
        border-color: #087f83;
    }

    /* Validation */
    .sp-validation {
        border: 0;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(220,53,69,.06);
        font-size: 12px;
    }

    /* Footer Buttons */
    .sp-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
        padding: 18px 20px;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 6px 18px rgba(31,55,85,.06);
    }

    .sp-cancel-btn,
    .sp-save-btn {
        min-height: 43px;
        padding: 11px 20px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 800;
        transition: all .25s ease;
    }

    .sp-cancel-btn {
        background: #f0f4f8;
        color: #52657a;
        border: 1px solid #e3eaf0;
    }

    .sp-cancel-btn:hover {
        background: #e5ebf1;
        color: #30445e;
        transform: translateY(-2px);
    }

    .sp-save-btn {
        background: linear-gradient(120deg,#087f83,#12aaa2);
        border: 0;
        color: #fff;
        box-shadow: 0 5px 13px rgba(8,127,131,.22);
    }

    .sp-save-btn:hover {
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 9px 18px rgba(8,127,131,.28);
    }

    @media(max-width:767px) {
        .sp-create-hero h3 {
            font-size: 18px;
        }

        .sp-create-hero .card-body {
            padding: 20px !important;
        }

        .sp-section-body {
            padding: 17px;
        }

        .sp-section-header {
            padding: 16px;
        }

        .sp-form-actions {
            justify-content: stretch;
        }

        .sp-form-actions a,
        .sp-form-actions button {
            flex: 1;
            text-align: center;
        }
    }
</style>

<div class="container-fluid sp-create-page">

    {{-- Header --}}
    <div class="card sp-create-hero mb-4">
        <div class="card-body p-4">

            <div class="sp-hero-content d-flex justify-content-between align-items-center flex-wrap">

                <div class="d-flex align-items-center">
                    <div class="sp-hero-icon">
                        <i class="fas fa-crown"></i>
                    </div>

                    <div>
                        <h3 class="text-white mb-2">
                            Create Subscription Plan
                        </h3>

                        <p class="mb-0">
                            Configure pricing, trial period, limits and module access.
                        </p>
                    </div>
                </div>

                <a href="{{ route('superadmin.subscription-plans.index') }}"
                   class="btn sp-back-btn mt-3 mt-md-0">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Plans
                </a>

            </div>

        </div>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show sp-validation">
            <strong>
                <i class="fas fa-exclamation-circle mr-2"></i>
                Please correct the following errors:
            </strong>

            <ul class="mb-0 mt-2 pl-4">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <form action="{{ route('superadmin.subscription-plans.store') }}"
          method="POST">

        @csrf

        {{-- Basic Details --}}
        <div class="card sp-form-card mb-4">

            <div class="sp-section-header">
                <div class="sp-section-icon sp-icon-blue">
                    <i class="fas fa-info-circle"></i>
                </div>

                <div>
                    <h5 class="sp-section-title">
                        Basic Plan Information
                    </h5>

                    <p class="sp-section-subtitle">
                        Enter the name and description of your subscription plan.
                    </p>
                </div>
            </div>

            <div class="sp-section-body">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="sp-field-label">
                            Plan Name <span class="sp-required">*</span>
                        </label>

                        <input type="text"
                               name="name"
                               class="sp-form-control"
                               value="{{ old('name') }}"
                               placeholder="Example: Basic, Standard, Premium"
                               maxlength="100"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="sp-field-label">
                            Description
                        </label>

                        <input type="text"
                               name="description"
                               class="sp-form-control"
                               value="{{ old('description') }}"
                               placeholder="Short description of this plan"
                               maxlength="1000">
                    </div>

                </div>

            </div>
        </div>

        {{-- Pricing --}}
        <div class="card sp-form-card mb-4">

            <div class="sp-section-header">
                <div class="sp-section-icon sp-icon-green">
                    <i class="fas fa-rupee-sign"></i>
                </div>

                <div>
                    <h5 class="sp-section-title">
                        Subscription Pricing
                    </h5>

                    <p class="sp-section-subtitle">
                        Set the subscription amount for each billing cycle.
                    </p>
                </div>
            </div>

            <div class="sp-section-body">

                <div class="row">

                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="sp-price-card">

                            <label>
                                Monthly Price (₹) <span class="sp-required">*</span>
                            </label>

                            <div class="sp-input-group">
                                <span class="sp-input-prefix">₹</span>

                                <input type="number"
                                       name="monthly_price"
                                       class="sp-form-control"
                                       value="{{ old('monthly_price', 0) }}"
                                       min="0"
                                       step="0.01"
                                       required>
                            </div>

                            <small class="sp-field-help">
                                One month billing
                            </small>

                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="sp-price-card">

                            <label>
                                Quarterly Price (₹) <span class="sp-required">*</span>
                            </label>

                            <div class="sp-input-group">
                                <span class="sp-input-prefix">₹</span>

                                <input type="number"
                                       name="quarterly_price"
                                       class="sp-form-control"
                                       value="{{ old('quarterly_price', 0) }}"
                                       min="0"
                                       step="0.01"
                                       required>
                            </div>

                            <small class="sp-field-help">
                                Three months billing
                            </small>

                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="sp-price-card">

                            <label>
                                Half-Yearly Price (₹) <span class="sp-required">*</span>
                            </label>

                            <div class="sp-input-group">
                                <span class="sp-input-prefix">₹</span>

                                <input type="number"
                                       name="half_yearly_price"
                                       class="sp-form-control"
                                       value="{{ old('half_yearly_price', 0) }}"
                                       min="0"
                                       step="0.01"
                                       required>
                            </div>

                            <small class="sp-field-help">
                                Six months billing
                            </small>

                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="sp-price-card">

                            <label>
                                Yearly Price (₹) <span class="sp-required">*</span>
                            </label>

                            <div class="sp-input-group">
                                <span class="sp-input-prefix">₹</span>

                                <input type="number"
                                       name="yearly_price"
                                       class="sp-form-control"
                                       value="{{ old('yearly_price', 0) }}"
                                       min="0"
                                       step="0.01"
                                       required>
                            </div>

                            <small class="sp-field-help">
                                Twelve months billing
                            </small>

                        </div>
                    </div>

                </div>

            </div>
        </div>

        {{-- Trial & Limits --}}
        <div class="card sp-form-card mb-4">

            <div class="sp-section-header">
                <div class="sp-section-icon sp-icon-orange">
                    <i class="fas fa-sliders-h"></i>
                </div>

                <div>
                    <h5 class="sp-section-title">
                        Trial Period & Usage Limits
                    </h5>

                    <p class="sp-section-subtitle">
                        Configure free trial duration and account limits.
                    </p>
                </div>
            </div>

            <div class="sp-section-body">

                <div class="row">

                    <div class="col-lg-4 col-md-6 mb-3">
                        <label class="sp-field-label">
                            Free Trial Days <span class="sp-required">*</span>
                        </label>

                        <input type="number"
                               name="trial_days"
                               class="sp-form-control"
                               value="{{ old('trial_days', 0) }}"
                               min="0"
                               max="365"
                               required>

                        <small class="sp-field-help">
                            Enter 0 if this plan has no free trial.
                        </small>
                    </div>

                    <div class="col-lg-4 col-md-6 mb-3">
                        <label class="sp-field-label">
                            Maximum Users
                        </label>

                        <input type="number"
                               name="max_users"
                               class="sp-form-control"
                               value="{{ old('max_users') }}"
                               min="1"
                               placeholder="Leave blank for unlimited">

                        <small class="sp-field-help">
                            Blank means unlimited users.
                        </small>
                    </div>

                    <div class="col-lg-4 col-md-6 mb-3">
                        <label class="sp-field-label">
                            Maximum Branches
                        </label>

                        <input type="number"
                               name="max_branches"
                               class="sp-form-control"
                               value="{{ old('max_branches') }}"
                               min="1"
                               placeholder="Leave blank for unlimited">

                        <small class="sp-field-help">
                            Blank means unlimited branches.
                        </small>
                    </div>

                </div>

            </div>
        </div>

        {{-- Modules --}}
        <div class="card sp-form-card mb-4">

            <div class="sp-section-header">

                <div class="sp-section-icon sp-icon-purple">
                    <i class="fas fa-puzzle-piece"></i>
                </div>

                <div class="flex-grow-1">
                    <h5 class="sp-section-title">
                        Plan Module Access
                    </h5>

                    <p class="sp-section-subtitle">
                        Select the modules included in this subscription plan.
                    </p>
                </div>

                <div class="sp-module-toolbar ml-auto">

                    <button type="button"
                            class="btn btn-outline-primary sp-module-tool-btn"
                            id="selectAllModules">
                        <i class="fas fa-check-double mr-1"></i>
                        Select All
                    </button>

                    <button type="button"
                            class="btn btn-outline-secondary sp-module-tool-btn"
                            id="clearAllModules">
                        <i class="fas fa-times mr-1"></i>
                        Clear All
                    </button>

                </div>

            </div>

            <div class="sp-section-body">

                <div class="row">

                    @foreach($modules as $key => $label)

                        <div class="col-xl-3 col-lg-4 col-md-6 mb-3">

                            <label class="sp-module-option">

                                <input type="checkbox"
                                       name="modules[]"
                                       value="{{ $key }}"
                                       class="sp-module-checkbox"
                                       {{ in_array($key, old('modules', [])) ? 'checked' : '' }}>

                                <span class="sp-module-label">
                                    {{ $label }}
                                </span>

                            </label>

                        </div>

                    @endforeach

                </div>

                <div class="d-flex justify-content-between align-items-center flex-wrap mt-2">

                    <span class="sp-selected-counter">
                        <i class="fas fa-check-circle mr-2"></i>
                        Selected Modules:
                        <span id="selectedModuleCount" class="ml-1">0</span>
                    </span>

                    <small class="text-muted mt-2">
                        <i class="fas fa-info-circle mr-1"></i>
                        Select the features available in this plan.
                    </small>

                </div>

            </div>
        </div>

        {{-- Status --}}
        <div class="card sp-form-card mb-4">

            <div class="sp-section-header">
                <div class="sp-section-icon sp-icon-teal">
                    <i class="fas fa-toggle-on"></i>
                </div>

                <div>
                    <h5 class="sp-section-title">
                        Plan Availability
                    </h5>

                    <p class="sp-section-subtitle">
                        Control whether this plan is available for shop subscriptions.
                    </p>
                </div>
            </div>

            <div class="sp-section-body">

                <div class="sp-status-panel d-flex justify-content-between align-items-center flex-wrap">

                    <div class="mb-2 mb-md-0">
                        <div class="sp-status-title">
                            Activate this subscription plan
                        </div>

                        <div class="sp-status-description">
                            Active plans can be assigned to shops.
                        </div>
                    </div>

                    <div class="custom-control custom-switch">
                        <input type="checkbox"
                               class="custom-control-input sp-status-toggle"
                               id="is_active"
                               name="is_active"
                               value="1"
                               {{ old('is_active', '1') ? 'checked' : '' }}>

                        <label class="custom-control-label"
                               for="is_active">
                        </label>
                    </div>

                </div>

            </div>
        </div>

        {{-- Submit Actions --}}
        <div class="sp-form-actions mb-4">

            <a href="{{ route('superadmin.subscription-plans.index') }}"
               class="btn sp-cancel-btn">
                <i class="fas fa-times mr-1"></i>
                Cancel
            </a>

            <button type="submit"
                    class="btn sp-save-btn">
                <i class="fas fa-save mr-2"></i>
                Save Subscription Plan
            </button>

        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const checkboxes = document.querySelectorAll('.sp-module-checkbox');
    const countDisplay = document.getElementById('selectedModuleCount');

    const selectAllButton = document.getElementById('selectAllModules');
    const clearAllButton = document.getElementById('clearAllModules');

    function updateModuleSelection() {

        let selectedCount = 0;

        checkboxes.forEach(function (checkbox) {

            const option = checkbox.closest('.sp-module-option');

            if (checkbox.checked) {
                selectedCount++;
                option.classList.add('selected');
            } else {
                option.classList.remove('selected');
            }

        });

        countDisplay.textContent = selectedCount;
    }

    selectAllButton.addEventListener('click', function () {

        checkboxes.forEach(function (checkbox) {
            checkbox.checked = true;
        });

        updateModuleSelection();
    });

    clearAllButton.addEventListener('click', function () {

        checkboxes.forEach(function (checkbox) {
            checkbox.checked = false;
        });

        updateModuleSelection();
    });

    checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', updateModuleSelection);
    });

    updateModuleSelection();

});
</script>
@endpush
