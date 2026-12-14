@extends('layouts.app')

@section('page_title', 'Upgrade Subscription')
@section('page_subtitle', 'Select a plan and submit your manual payment details')

@section('content')

<style>
    .upgrade-page {
        --up-ink: #13112b;
        --up-muted: #5c647d;
        --up-cyan: #06b6d4;
        --up-violet: #7c3aed;
        --up-magenta: #ec4899;
        --up-emerald: #10b981;
        --up-amber: #f59e0b;
        --up-cobalt: #2563eb;
        --up-border: #dde4ff;
        color: var(--up-ink);
        padding: 14px 5px 30px;
        font-family: 'DM Sans', 'Manrope', sans-serif;
    }

    .upgrade-page * {
        box-sizing: border-box;
    }

    /* =====================================
       3D TACTILE STUDIO HERO BANNER
    ===================================== */
    .upgrade-banner {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        color: #fff;
        border-radius: 24px;
        padding: 27px 30px;
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    }

    .upgrade-banner:before {
        content: '';
        position: absolute;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
        right: 115px;
        top: -120px;
        pointer-events: none;
    }

    .upgrade-banner:after {
        content: '';
        position: absolute;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(236, 72, 153, 0.25), transparent 70%);
        right: -35px;
        bottom: -100px;
        pointer-events: none;
    }

    .upgrade-banner-inner {
        position: relative;
        z-index: 2;
    }

    .upgrade-eyebrow {
        color: #e0f7fa;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
        margin-bottom: 8px;
        text-transform: uppercase;
    }

    .upgrade-hero-icon {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        border-radius: 15px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 19px;
        box-shadow:
            0 10px 20px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .upgrade-banner h3 {
        font-family: 'Manrope', sans-serif;
        font-size: 24px;
        font-weight: 800;
        color: #fff;
        margin: 0 0 6px;
        letter-spacing: -0.35px;
    }

    .upgrade-banner p {
        color: #cbd5e1;
        font-size: 12.5px;
        margin: 0;
    }

    .upgrade-back-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 40px;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        color: var(--up-ink) !important;
        border: 1px solid var(--up-border);
        border-radius: 12px;
        padding: 8px 16px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none !important;
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.12);
        transition: all 0.22s ease;
    }

    .upgrade-back-btn:hover {
        background: #eef2ff;
        color: var(--up-violet) !important;
        border-color: #c7d2fe;
        transform: translateY(-1px);
    }

    /* =====================================
       MAIN PANELS
    ===================================== */
    .upgrade-panel {
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        padding: 24px;
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        margin-bottom: 24px;
        transition: box-shadow 0.24s ease;
    }

    .upgrade-panel:hover {
        box-shadow:
            0 20px 38px -12px rgba(30, 27, 75, 0.18),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
    }

    .upgrade-section-title {
        display: flex;
        align-items: center;
        font-family: 'Manrope', sans-serif;
        font-size: 16px;
        font-weight: 800;
        color: var(--up-ink);
        border-bottom: 1px solid var(--up-border);
        padding-bottom: 14px;
        margin-bottom: 20px;
    }

    .upgrade-section-icon {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        border-radius: 11px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        margin-right: 10px;
        box-shadow:
            0 8px 16px -6px rgba(124, 58, 237, 0.48),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .upgrade-page .form-control {
        border-radius: 12px;
        border: 1px solid var(--up-border);
        background: #fff;
        color: var(--up-ink);
        font-size: 12.5px;
        font-weight: 600;
        min-height: 43px;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
        transition: all 0.2s ease;
    }

    .upgrade-page .form-control:hover {
        border-color: #c7d2fe;
    }

    .upgrade-page .form-control:focus {
        border-color: var(--up-violet);
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
        outline: none;
    }

    .upgrade-page .form-control::placeholder {
        color: #94a3b8;
        font-weight: 500;
    }

    .upgrade-page textarea.form-control {
        min-height: 92px;
        resize: vertical;
    }

    .upgrade-page .form-label {
        display: block;
        font-weight: 800;
        font-size: 11.5px;
        color: var(--up-ink);
        margin-bottom: 7px;
    }

    .upgrade-page .text-danger {
        color: var(--up-magenta) !important;
        font-weight: 800;
    }

    /* =====================================
       CURRENT PLAN & SUMMARY BOXES
    ===================================== */
    .current-plan-badge-icon {
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        border-radius: 14px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        box-shadow:
            0 10px 20px -6px rgba(124, 58, 237, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .upgrade-status-pill {
        display: inline-flex;
        align-items: center;
        padding: 6px 13px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 800;
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }

    .plan-summary {
        background: linear-gradient(145deg, #ffffff 0%, #f5f7ff 100%);
        border: 1px solid var(--up-border);
        border-left: 4px solid var(--up-violet);
        border-radius: 18px;
        padding: 18px 20px;
        box-shadow: 0 8px 20px -10px rgba(30, 27, 75, 0.10);
    }

    .plan-stat-box {
        background: #ffffff;
        border: 1px solid var(--up-border);
        border-radius: 12px;
        padding: 10px 12px;
    }

    .amount-box {
        position: relative;
        overflow: hidden;
        background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 18px;
        padding: 18px 20px;
        box-shadow:
            0 14px 28px -12px rgba(16, 185, 129, 0.25),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
    }

    .amount-value {
        font-family: 'Manrope', sans-serif;
        font-size: 26px;
        color: var(--up-ink);
        font-weight: 800;
        letter-spacing: -0.5px;
    }

    .btn-submit-upgrade {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 44px;
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        color: #fff !important;
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 13px;
        padding: 11px 22px;
        font-size: 12.5px;
        font-weight: 800;
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
        transition: all 0.22s ease;
        cursor: pointer;
    }

    .btn-submit-upgrade:hover {
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .btn-cancel-upgrade {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 42px;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        color: var(--up-ink) !important;
        border: 1px solid var(--up-border);
        border-radius: 13px;
        padding: 10px 18px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none !important;
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
        transition: all 0.22s ease;
    }

    .btn-cancel-upgrade:hover {
        background: #eef2ff;
        color: var(--up-violet) !important;
        border-color: #c7d2fe;
        transform: translateY(-1px);
    }

    .payment-info {
        background: #f5f7ff;
        border: 1px solid #ddd6fe;
        border-left: 4px solid var(--up-violet);
        border-radius: 13px;
        padding: 13px 16px;
        color: var(--up-muted);
        font-size: 12px;
        font-weight: 500;
        line-height: 1.6;
    }

    .payment-info i {
        color: var(--up-violet);
    }

    .module-list {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
        margin-top: 10px;
    }

    .module-chip {
        background: #fff;
        border: 1px solid #ddd6fe;
        color: var(--up-violet);
        border-radius: 10px;
        padding: 5px 10px;
        font-size: 11px;
        font-weight: 700;
    }

    /* Alerts */
    .upgrade-page .alert {
        border-radius: 14px;
        font-size: 12.5px;
        font-weight: 600;
    }

    .upgrade-page .alert-warning {
        background: #fef3c7;
        color: #b45309;
        border: 1px solid #fde68a;
        border-left: 4px solid var(--up-amber);
    }

    .upgrade-page .alert-danger {
        background: #fce7f3;
        color: #be185d;
        border: 1px solid #fbcfe8;
        border-left: 4px solid var(--up-magenta);
        box-shadow: 0 8px 20px -12px rgba(190, 24, 93, 0.25);
    }

    .upgrade-page .alert-danger ul {
        padding-left: 20px;
    }

    @media(max-width:767px) {
        .upgrade-page {
            padding: 10px 0 25px;
        }

        .upgrade-banner {
            padding: 21px 18px;
            border-radius: 20px;
        }

        .upgrade-banner h3 {
            font-size: 20px;
        }

        .upgrade-hero-icon {
            width: 44px;
            height: 44px;
            border-radius: 13px;
            font-size: 17px;
        }

        .upgrade-back-btn {
            margin-top: 15px;
            width: 100%;
        }

        .upgrade-panel {
            padding: 18px 16px;
            border-radius: 20px;
        }

        .amount-value {
            font-size: 22px;
        }
    }
</style>

<div class="upgrade-page">

    <div class="upgrade-banner mb-4">
        <div class="upgrade-banner-inner d-flex justify-content-between align-items-center flex-wrap">
            <div class="d-flex align-items-center">
                <div class="upgrade-hero-icon mr-3">
                    <i class="fas fa-arrow-circle-up"></i>
                </div>
                <div>
                    <div class="upgrade-eyebrow">
                        <i class="fas fa-crown mr-1"></i>
                        BILLING &amp; SUBSCRIPTION STUDIO
                    </div>
                    <h3>Upgrade Your Subscription</h3>
                    <p>
                        Choose your preferred plan and submit payment details for verification.
                    </p>
                </div>
            </div>

            <a href="{{ route('subscription-upgrades.index') }}"
               class="upgrade-back-btn">
                <i class="fas fa-arrow-left mr-1"></i> Back
            </a>
        </div>
    </div>

    @if(session('warning'))
        <div class="alert alert-warning">{{ session('warning') }}</div>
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

    {{-- Current Plan --}}
    @if($currentSubscription)
        <div class="upgrade-panel">
            <div class="d-flex align-items-center flex-wrap" style="gap:12px;">
                <div class="current-plan-badge-icon">
                    <i class="fas fa-gem"></i>
                </div>
                <div>
                    <div style="color:var(--up-muted); font-size:10px; font-weight:800; letter-spacing:0.65px; text-transform:uppercase;">
                        YOUR CURRENT PLAN
                    </div>
                    <h5 class="mb-0" style="font-family:'Manrope',sans-serif; font-weight:800; color:var(--up-ink);">
                        {{ $currentSubscription->plan->name ?? 'Current Plan' }}
                    </h5>
                </div>
                <div class="ml-auto">
                    <span class="upgrade-status-pill">
                        {{ ucfirst($currentSubscription->status) }}
                    </span>
                </div>
            </div>
        </div>
    @endif

    <form action="{{ route('subscription-upgrades.store') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        <div class="row">

            <div class="col-lg-8">

                {{-- Plan Selection --}}
                <div class="upgrade-panel">
                    <h5 class="upgrade-section-title">
                        <span class="upgrade-section-icon"><i class="fas fa-cubes"></i></span>
                        1. Select Subscription Plan
                    </h5>

                    <div class="form-group">
                        <label class="form-label">Available Plans <span class="text-danger">*</span></label>

                        <select name="requested_plan_id"
                                id="requested_plan_id"
                                class="form-control @error('requested_plan_id') is-invalid @enderror"
                                required>
                            <option value="">-- Select Subscription Plan --</option>

                            @foreach($plans as $plan)
                                <option value="{{ $plan->id }}"
                                    data-monthly="{{ $plan->monthly_price }}"
                                    data-quarterly="{{ $plan->quarterly_price }}"
                                    data-half-yearly="{{ $plan->half_yearly_price }}"
                                    data-yearly="{{ $plan->yearly_price }}"
                                    data-description="{{ $plan->description }}"
                                    data-users="{{ $plan->max_users }}"
                                    data-branches="{{ $plan->max_branches }}"
                                    {{ old('requested_plan_id') == $plan->id ? 'selected' : '' }}>
                                    {{ $plan->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('requested_plan_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div id="selectedPlanInfo" class="plan-summary" style="display:none;">
                        <h5 id="selectedPlanName" style="font-family:'Manrope',sans-serif; font-weight:800; color:var(--up-ink); margin-bottom:6px;"></h5>
                        <p id="selectedPlanDescription" class="small mb-3" style="color:var(--up-muted); font-weight:500;"></p>

                        <div class="row">
                            <div class="col-6 col-md-4 mb-2">
                                <div class="plan-stat-box">
                                    <small class="d-block" style="color:var(--up-muted); font-size:10px; font-weight:800; text-transform:uppercase;">Maximum Users</small>
                                    <div style="font-weight:800; color:var(--up-ink); font-size:13px;" id="selectedPlanUsers">—</div>
                                </div>
                            </div>

                            <div class="col-6 col-md-4 mb-2">
                                <div class="plan-stat-box">
                                    <small class="d-block" style="color:var(--up-muted); font-size:10px; font-weight:800; text-transform:uppercase;">Maximum Branches</small>
                                    <div style="font-weight:800; color:var(--up-ink); font-size:13px;" id="selectedPlanBranches">—</div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <small style="color:var(--up-muted); font-size:10px; font-weight:800; letter-spacing:0.5px;">AVAILABLE MODULES</small>
                            <div id="selectedPlanModules" class="module-list">
                                <span class="small" style="color:var(--up-muted); font-weight:500;">Module information is available in the selected plan.</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mt-4 mb-0">
                        <label class="form-label">Billing Cycle <span class="text-danger">*</span></label>

                        <select name="billing_cycle"
                                id="billing_cycle"
                                class="form-control @error('billing_cycle') is-invalid @enderror"
                                required>
                            <option value="">-- Select Billing Cycle --</option>
                            <option value="monthly" {{ old('billing_cycle') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                            <option value="quarterly" {{ old('billing_cycle') == 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                            <option value="half_yearly" {{ old('billing_cycle') == 'half_yearly' ? 'selected' : '' }}>Half Yearly</option>
                            <option value="yearly" {{ old('billing_cycle') == 'yearly' ? 'selected' : '' }}>Yearly</option>
                        </select>

                        @error('billing_cycle')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- Payment Details --}}
                <div class="upgrade-panel">
                    <h5 class="upgrade-section-title">
                        <span class="upgrade-section-icon"><i class="fas fa-money-check-alt"></i></span>
                        2. Manual Payment Details
                    </h5>

                    <div class="payment-info mb-4">
                        <i class="fas fa-info-circle mr-2"></i>
                        Make the payment using your shop's approved payment method. Upload the payment receipt or screenshot. Super Admin will verify the payment before activating your plan.
                    </div>

                    <div class="form-group">
                        <label class="form-label">Payment Method <span class="text-danger">*</span></label>

                        <select name="payment_method"
                                id="payment_method"
                                class="form-control @error('payment_method') is-invalid @enderror"
                                required>
                            <option value="">-- Select Payment Method --</option>
                            <option value="upi" {{ old('payment_method') == 'upi' ? 'selected' : '' }}>UPI</option>
                            <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                            <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                        </select>

                        @error('payment_method')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group" id="transactionReferenceGroup">
                        <label class="form-label">
                            Transaction / Reference Number
                            <span id="referenceRequired" class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="transaction_reference"
                               id="transaction_reference"
                               class="form-control @error('transaction_reference') is-invalid @enderror"
                               value="{{ old('transaction_reference') }}"
                               maxlength="150"
                               placeholder="Enter UPI transaction ID or bank reference number">

                        @error('transaction_reference')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="d-block mt-1" style="color:var(--up-muted); font-size:11px; font-weight:500;">Required for UPI and Bank Transfer payments.</small>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Payment Date <span class="text-danger">*</span></label>

                        <input type="date"
                               name="payment_date"
                               class="form-control @error('payment_date') is-invalid @enderror"
                               value="{{ old('payment_date', now()->format('Y-m-d')) }}"
                               max="{{ now()->format('Y-m-d') }}"
                               required>

                        @error('payment_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Payment Receipt / Screenshot <span class="text-danger">*</span></label>

                        <input type="file"
                               name="payment_proof"
                               class="form-control @error('payment_proof') is-invalid @enderror"
                               accept=".jpg,.jpeg,.png,.webp"
                               required>

                        @error('payment_proof')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="d-block mt-1" style="color:var(--up-muted); font-size:11px; font-weight:500;">
                            Allowed formats: JPG, JPEG, PNG, WEBP. Maximum file size: 5 MB.
                        </small>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Payment Notes</label>
                        <textarea name="payment_notes"
                                  class="form-control"
                                  rows="3"
                                  maxlength="1000"
                                  placeholder="Additional payment information (optional)">{{ old('payment_notes') }}</textarea>
                    </div>

                    <div class="form-group mb-0">
                        <label class="form-label">Upgrade Request Remarks</label>
                        <textarea name="request_note"
                                  class="form-control"
                                  rows="3"
                                  maxlength="1000"
                                  placeholder="Any message for Super Admin (optional)">{{ old('request_note') }}</textarea>
                    </div>

                </div>
            </div>

            {{-- Amount Summary --}}
            <div class="col-lg-4">
                <div class="upgrade-panel">
                    <h5 class="upgrade-section-title">
                        <span class="upgrade-section-icon"><i class="fas fa-receipt"></i></span>
                        Payment Summary
                    </h5>

                    <div class="amount-box mb-3">
                        <div class="small" style="color:var(--up-muted); font-size:10px; font-weight:800; letter-spacing:0.65px;">PAYABLE AMOUNT</div>
                        <div class="amount-value" id="payableAmount">₹0.00</div>
                        <small style="color:var(--up-muted); font-size:11.5px; font-weight:600;" id="billingSummary">
                            Select a plan and billing cycle
                        </small>
                    </div>

                    <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid var(--up-border); font-size:12.5px;">
                        <span style="color:var(--up-muted); font-weight:600;">Selected Plan</span>
                        <strong style="color:var(--up-ink); font-weight:800;" id="summaryPlan">—</strong>
                    </div>

                    <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid var(--up-border); font-size:12.5px;">
                        <span style="color:var(--up-muted); font-weight:600;">Billing Cycle</span>
                        <strong style="color:var(--up-ink); font-weight:800;" id="summaryCycle">—</strong>
                    </div>

                    <div class="d-flex justify-content-between py-2" style="font-size:12.5px;">
                        <span style="color:var(--up-muted); font-weight:600;">Payment Mode</span>
                        <strong style="color:var(--up-ink); font-weight:800;" id="summaryPayment">—</strong>
                    </div>

                    <hr style="border-color:var(--up-border);">

                    <div class="payment-info">
                        <i class="fas fa-shield-alt mr-1"></i>
                        Your upgrade will be activated only after Super Admin verifies your payment.
                    </div>

                    <button type="submit"
                            class="btn btn-submit-upgrade btn-block mt-4"
                            onclick="return confirm('Are you sure you want to submit this subscription upgrade request?');">
                        <i class="fas fa-paper-plane mr-2"></i>Submit Upgrade Request
                    </button>

                    <a href="{{ route('subscription-upgrades.index') }}"
                       class="btn btn-cancel-upgrade btn-block mt-2">
                        Cancel
                    </a>
                </div>
            </div>

        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const planSelect = document.getElementById('requested_plan_id');
    const cycleSelect = document.getElementById('billing_cycle');
    const paymentSelect = document.getElementById('payment_method');

    const payableAmount = document.getElementById('payableAmount');
    const billingSummary = document.getElementById('billingSummary');

    const transactionReference = document.getElementById('transaction_reference');
    const referenceGroup = document.getElementById('transactionReferenceGroup');
    const referenceRequired = document.getElementById('referenceRequired');

    const planInfo = document.getElementById('selectedPlanInfo');

    const cycleLabels = {
        monthly: 'Monthly',
        quarterly: 'Quarterly',
        half_yearly: 'Half Yearly',
        yearly: 'Yearly'
    };

    function updateSummary() {

        const selectedOption = planSelect.options[planSelect.selectedIndex];
        const planSelected = planSelect.value !== '';

        if (!planSelected) {
            planInfo.style.display = 'none';
            payableAmount.textContent = '₹0.00';
            billingSummary.textContent = 'Select a plan and billing cycle';
            document.getElementById('summaryPlan').textContent = '—';
            return;
        }

        planInfo.style.display = 'block';

        const planName = selectedOption.text.trim();
        const cycle = cycleSelect.value;

        document.getElementById('selectedPlanName').textContent = planName;
        document.getElementById('selectedPlanDescription').textContent =
            selectedOption.dataset.description || 'No description available.';

        document.getElementById('selectedPlanUsers').textContent =
            selectedOption.dataset.users || '—';

        document.getElementById('selectedPlanBranches').textContent =
            selectedOption.dataset.branches || '—';

        document.getElementById('summaryPlan').textContent = planName;

        let amount = 0;

        if (cycle) {
            const priceKey = {
                monthly: 'monthly',
                quarterly: 'quarterly',
                half_yearly: 'halfYearly',
                yearly: 'yearly'
            };

            amount = parseFloat(selectedOption.dataset[priceKey[cycle]]) || 0;

            payableAmount.textContent = '₹' + amount.toLocaleString('en-IN', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });

            billingSummary.textContent = cycleLabels[cycle] + ' Subscription';
            document.getElementById('summaryCycle').textContent = cycleLabels[cycle];
        } else {
            payableAmount.textContent = '₹0.00';
            billingSummary.textContent = 'Select a billing cycle';
            document.getElementById('summaryCycle').textContent = '—';
        }
    }

    function updatePaymentMethod() {

        const method = paymentSelect.value;

        document.getElementById('summaryPayment').textContent =
            method ? method.replace('_', ' ').toUpperCase() : '—';

        if (method === 'upi' || method === 'bank_transfer') {
            referenceGroup.style.display = 'block';
            referenceRequired.style.display = 'inline';
            transactionReference.required = true;
        } else if (method === 'cash') {
            referenceGroup.style.display = 'none';
            referenceRequired.style.display = 'none';
            transactionReference.required = false;
            transactionReference.value = '';
        } else {
            referenceGroup.style.display = 'block';
            referenceRequired.style.display = 'none';
            transactionReference.required = false;
        }
    }

    planSelect.addEventListener('change', updateSummary);
    cycleSelect.addEventListener('change', updateSummary);
    paymentSelect.addEventListener('change', updatePaymentMethod);

    updateSummary();
    updatePaymentMethod();
});
</script>

@endsection