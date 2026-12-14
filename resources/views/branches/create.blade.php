@extends('layouts.app')

@section('title', 'Add New Branch')
@section('page_title', 'Add New Branch')
@section('page_subtitle', 'Register a new shop branch')

@section('content')

<style>
    :root {
        --bc-ink: #13112b;
        --bc-muted: #5c647d;
        --bc-cyan: #06b6d4;
        --bc-violet: #7c3aed;
        --bc-magenta: #ec4899;
        --bc-emerald: #10b981;
        --bc-cobalt: #2563eb;
    }

    .branch-create-page {
        padding: 12px 0 35px;
        color: var(--bc-ink);
        font-family: 'DM Sans', 'Inter', sans-serif;
    }

    /* ==============================
       3D STUDIO HERO BANNER
    ============================== */
    .branch-create-banner {
        position: relative;
        overflow: hidden;
        padding: 28px 30px;
        margin-bottom: 25px;
        border-radius: 24px;
        color: #ffffff;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    }

    .branch-create-banner:before {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        right: 95px;
        top: -120px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
        pointer-events: none;
    }

    .branch-create-banner:after {
        content: "";
        position: absolute;
        width: 200px;
        height: 200px;
        right: -35px;
        bottom: -100px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(236, 72, 153, 0.25), transparent 70%);
        pointer-events: none;
    }

    .branch-banner-content {
        position: relative;
        z-index: 2;
    }

    .branch-banner-icon {
        width: 58px;
        height: 58px;
        min-width: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 17px;
        color: #ffffff;
        font-size: 22px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.35);
        box-shadow:
            0 12px 22px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .branch-banner-title {
        color: #ffffff;
        font-family: 'Manrope', sans-serif;
        font-size: 24px;
        font-weight: 800;
        letter-spacing: -0.4px;
        margin: 0 0 6px;
    }

    .branch-banner-subtitle {
        color: #cbd5e1;
        font-size: 12.5px;
        margin: 0;
    }

    .branch-banner-info {
        margin-top: 16px;
        color: #cbd5e1;
        font-size: 11px;
    }

    .branch-banner-info i {
        color: #67e8f9;
    }

    /* BACK BUTTON */
    .branch-back-btn {
        min-height: 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 18px;
        border-radius: 13px;
        color: #ffffff !important;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.24);
        box-shadow: 0 8px 18px -6px rgba(0, 0, 0, 0.25);
        text-decoration: none !important;
        font-size: 12px;
        font-weight: 800;
        transition: all 0.22s ease;
    }

    .branch-back-btn:hover {
        color: var(--bc-ink) !important;
        background: #ffffff;
        border-color: #ffffff;
        transform: translateY(-2px);
    }

    /* ==============================
       FORM MAIN CARD
    ============================== */
    .branch-form-card {
        overflow: hidden;
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    }

    .branch-form-header {
        display: flex;
        align-items: center;
        padding: 21px 25px;
        background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
        border-bottom: 1px solid #e0e7ff;
    }

    .branch-form-header-icon {
        width: 45px;
        height: 45px;
        min-width: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 13px;
        border-radius: 14px;
        color: #ffffff;
        font-size: 17px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        box-shadow:
            0 10px 20px -6px rgba(124, 58, 237, 0.45),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .branch-form-header h5 {
        color: var(--bc-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 16px;
        font-weight: 800;
        margin: 0 0 3px;
    }

    .branch-form-header small {
        color: var(--bc-muted);
        font-size: 11.5px;
    }

    .branch-form-body {
        padding: 25px;
    }

    /* ==============================
       3D TACTILE CLAY SECTION CARDS
    ============================== */
    .branch-section-card {
        position: relative;
        overflow: hidden;
        padding: 23px;
        margin-bottom: 22px;
        border-radius: 22px;
        border: 1px solid rgba(255, 255, 255, 0.92);
        box-shadow:
            0 14px 28px -12px rgba(30, 27, 75, 0.12),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
            inset 0 -3px 6px rgba(148, 163, 184, 0.12);
        transition: all 0.25s ease;
    }

    .branch-section-card:hover {
        box-shadow:
            0 18px 34px -12px rgba(30, 27, 75, 0.16),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.98);
    }

    .branch-section-card:last-child {
        margin-bottom: 0;
    }

    .branch-section-blue {
        background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
    }

    .branch-section-orange {
        background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
    }

    .branch-section-green {
        background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
    }

    .branch-section-heading {
        display: flex;
        align-items: center;
        padding-bottom: 15px;
        margin-bottom: 21px;
        border-bottom: 1px solid rgba(92, 100, 125, 0.14);
    }

    .branch-section-icon {
        width: 40px;
        height: 40px;
        min-width: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        border-radius: 13px;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.45);
        font-size: 16px;
    }

    .branch-section-blue .branch-section-icon {
        background: linear-gradient(145deg, #06b6d4, #2563eb);
        box-shadow: 0 8px 18px -5px rgba(6, 182, 212, 0.50), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .branch-section-orange .branch-section-icon {
        background: linear-gradient(145deg, #7c3aed, #ec4899);
        box-shadow: 0 8px 18px -5px rgba(124, 58, 237, 0.50), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .branch-section-green .branch-section-icon {
        background: linear-gradient(145deg, #10b981, #059669);
        box-shadow: 0 8px 18px -5px rgba(16, 185, 129, 0.50), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .branch-section-heading h6 {
        color: var(--bc-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 14px;
        font-weight: 800;
        margin: 0 0 3px;
    }

    .branch-section-heading small {
        color: var(--bc-muted);
        font-size: 11px;
    }

    /* ==============================
       FORM FIELDS
    ============================== */
    .branch-field {
        margin-bottom: 19px;
    }

    .branch-field:last-child {
        margin-bottom: 0;
    }

    .branch-form-label {
        display: block;
        color: var(--bc-ink);
        font-size: 11.5px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .branch-required {
        color: #ec4899;
    }

    .branch-input-wrap {
        position: relative;
    }

    .branch-input-wrap > i {
        position: absolute;
        top: 15px;
        left: 14px;
        z-index: 2;
        color: var(--bc-violet);
        font-size: 12.5px;
    }

    .branch-form-control {
        width: 100%;
        height: 44px;
        padding: 10px 13px 10px 38px;
        color: var(--bc-ink);
        background: #ffffff;
        border: 1px solid #dde4ff;
        border-radius: 12px;
        outline: none;
        font-size: 12.5px;
        transition: all 0.2s ease;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    }

    .branch-form-control::placeholder {
        color: #94a3b8;
    }

    .branch-form-control:hover {
        border-color: #c7d2fe;
    }

    .branch-form-control:focus {
        background: #ffffff;
        border-color: var(--bc-violet);
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    }

    textarea.branch-form-control {
        height: 95px;
        resize: vertical;
        padding-top: 13px;
        padding-left: 14px;
    }

    .branch-form-control.is-invalid {
        border-color: #ec4899;
    }

    .invalid-feedback {
        display: block;
        color: #be185d;
        font-size: 11px;
        font-weight: 700;
        margin-top: 5px;
    }

    .branch-field-hint {
        display: block;
        margin-top: 6px;
        color: var(--bc-muted);
        font-size: 10.5px;
    }

    /* ==============================
       INFORMATION NOTE
    ============================== */
    .branch-info-note {
        display: flex;
        align-items: flex-start;
        padding: 15px 18px;
        margin-top: 22px;
        border: 1px solid #ddd6fe;
        border-radius: 15px;
        color: var(--bc-ink);
        background: linear-gradient(135deg, #f5f7ff 0%, #ede9fe 100%);
        font-size: 11.5px;
        line-height: 1.7;
        box-shadow: 0 6px 14px -6px rgba(124, 58, 237, 0.16);
    }

    .branch-info-note i {
        margin-right: 11px;
        margin-top: 3px;
        font-size: 16px;
        color: var(--bc-violet);
    }

    /* ==============================
       FORM FOOTER
    ============================== */
    .branch-form-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        padding: 19px 25px;
        background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
        border-top: 1px solid #e0e7ff;
    }

    .branch-footer-note {
        color: var(--bc-muted);
        font-size: 11px;
        font-weight: 600;
    }

    .branch-footer-note i {
        color: var(--bc-violet);
    }

    .branch-form-buttons {
        display: flex;
        align-items: center;
    }

    .branch-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 20px;
        margin-left: 9px;
        border-radius: 13px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none !important;
        cursor: pointer;
        transition: all 0.22s ease;
    }

    /* CANCEL BUTTON */
    .branch-btn-cancel {
        color: var(--bc-ink) !important;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid #dde4ff;
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    }

    .branch-btn-cancel:hover {
        color: var(--bc-violet) !important;
        background: #eef2ff;
        border-color: #c7d2fe;
        transform: translateY(-2px);
    }

    /* SAVE BUTTON */
    .branch-btn-save {
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.28);
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
            inset 0 -2px 4px rgba(30, 27, 75, 0.25);
    }

    .branch-btn-save:hover {
        color: #ffffff !important;
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .branch-btn-save:active {
        transform: translateY(1px);
    }

    .branch-btn i {
        margin-right: 7px;
    }

    /* ==============================
       VALIDATION ALERT
    ============================== */
    .branch-validation-alert {
        border: none;
        border-radius: 15px;
        background: #fce7f3;
        color: #be185d;
        box-shadow: 0 6px 16px -6px rgba(236, 72, 153, 0.25);
        font-size: 12.5px;
    }

    /* ==============================
       RESPONSIVE
    ============================== */
    @media(max-width: 991px) {
        .branch-banner-actions {
            margin-top: 20px;
            text-align: left !important;
        }
    }

    @media(max-width: 767px) {
        .branch-create-banner {
            padding: 22px 18px;
        }

        .branch-banner-title {
            font-size: 20px;
        }

        .branch-banner-icon {
            width: 53px;
            height: 53px;
            min-width: 53px;
            font-size: 21px;
        }

        .branch-form-body {
            padding: 17px;
        }

        .branch-section-card {
            padding: 18px;
        }

        .branch-form-header {
            padding: 18px;
        }

        .branch-form-footer {
            padding: 17px;
        }

        .branch-footer-note {
            width: 100%;
            margin-bottom: 14px;
        }

        .branch-form-buttons {
            width: 100%;
        }

        .branch-btn {
            flex: 1;
            margin-left: 0;
            margin-right: 7px;
        }

        .branch-btn:last-child {
            margin-right: 0;
        }
    }
</style>

<div class="branch-create-page">

    {{-- ==============================
         3D STUDIO BANNER
    ============================== --}}
    <div class="branch-create-banner">
        <div class="branch-banner-content">
            <div class="row align-items-center">

                <div class="col-lg-8 col-md-12">
                    <div class="d-flex align-items-center">

                        <div class="branch-banner-icon mr-3">
                            <i class="fas fa-code-branch"></i>
                        </div>

                        <div>
                            <h3 class="branch-banner-title">Create New Branch</h3>

                            <p class="branch-banner-subtitle">
                                Register a new shop location and manage your business network.
                            </p>
                        </div>

                    </div>

                    <div class="branch-banner-info">
                        <i class="fas fa-shield-alt mr-1"></i>
                        Branch Registration

                        <span class="mx-2">&bull;</span>

                        <i class="fas fa-store mr-1"></i>
                        Shop Location Management
                    </div>
                </div>

                <div class="col-lg-4 col-md-12 text-lg-right branch-banner-actions">
                    <a href="{{ route('branches.index') }}" class="branch-back-btn">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Branches
                    </a>
                </div>

            </div>
        </div>
    </div>

    {{-- ==============================
         VALIDATION ERRORS
    ============================== --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show branch-validation-alert">
            <strong>
                <i class="fas fa-exclamation-circle mr-2"></i>
                Please correct the following errors:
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

    {{-- ==============================
         MAIN FORM CARD
    ============================== --}}
    <div class="branch-form-card">

        <div class="branch-form-header">
            <div class="branch-form-header-icon">
                <i class="fas fa-edit"></i>
            </div>

            <div>
                <h5>Branch Information</h5>
                <small>Enter the details of your new shop branch below.</small>
            </div>
        </div>

        <form action="{{ route('branches.store') }}" method="POST">
            @csrf

            <div class="branch-form-body">

                {{-- ==============================
                     BASIC INFORMATION
                ============================== --}}
                <div class="branch-section-card branch-section-blue">

                    <div class="branch-section-heading">
                        <div class="branch-section-icon">
                            <i class="fas fa-building"></i>
                        </div>

                        <div>
                            <h6>Basic Branch Information</h6>
                            <small>Enter branch name and unique identification code.</small>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-md-6">
                            <div class="branch-field">
                                <label class="branch-form-label">
                                    Branch Name <span class="branch-required">*</span>
                                </label>

                                <div class="branch-input-wrap">
                                    <i class="fas fa-store"></i>

                                    <input type="text"
                                           name="branch_name"
                                           class="branch-form-control @error('branch_name') is-invalid @enderror"
                                           placeholder="e.g. Pune City Branch"
                                           value="{{ old('branch_name') }}"
                                           required>
                                </div>

                                @error('branch_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="branch-field">
                                <label class="branch-form-label">
                                    Branch Code <span class="branch-required">*</span>
                                </label>

                                <div class="branch-input-wrap">
                                    <i class="fas fa-barcode"></i>

                                    <input type="text"
                                           name="branch_code"
                                           class="branch-form-control @error('branch_code') is-invalid @enderror"
                                           placeholder="e.g. PUNE001"
                                           value="{{ old('branch_code') }}"
                                           maxlength="50"
                                           required>
                                </div>

                                <small class="branch-field-hint">
                                    Enter a unique code for this branch.
                                </small>

                                @error('branch_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                    </div>
                </div>

                {{-- ==============================
                     CONTACT INFORMATION
                ============================== --}}
                <div class="branch-section-card branch-section-orange">

                    <div class="branch-section-heading">
                        <div class="branch-section-icon">
                            <i class="fas fa-address-book"></i>
                        </div>

                        <div>
                            <h6>Contact Information</h6>
                            <small>Add the contact details for this branch.</small>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-md-6">
                            <div class="branch-field">
                                <label class="branch-form-label">Phone Number</label>

                                <div class="branch-input-wrap">
                                    <i class="fas fa-phone-alt"></i>

                                    <input type="tel"
                                           name="phone"
                                           class="branch-form-control @error('phone') is-invalid @enderror"
                                           placeholder="10 digit mobile number"
                                           value="{{ old('phone') }}"
                                           maxlength="10"
                                           inputmode="numeric">
                                </div>

                                <small class="branch-field-hint">
                                    Enter a valid 10-digit mobile number.
                                </small>

                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                    </div>
                </div>

                {{-- ==============================
                     ADDRESS INFORMATION
                ============================== --}}
                <div class="branch-section-card branch-section-green">

                    <div class="branch-section-heading">
                        <div class="branch-section-icon">
                            <i class="fas fa-map-marked-alt"></i>
                        </div>

                        <div>
                            <h6>Branch Address</h6>
                            <small>Provide the complete location of your shop branch.</small>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-md-12">
                            <div class="branch-field">
                                <label class="branch-form-label">Full Address</label>

                                <div class="branch-input-wrap">
                                    <textarea name="address"
                                              class="branch-form-control @error('address') is-invalid @enderror"
                                              placeholder="Enter complete branch address...">{{ old('address') }}</textarea>
                                </div>

                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="branch-field">
                                <label class="branch-form-label">City</label>

                                <div class="branch-input-wrap">
                                    <i class="fas fa-city"></i>

                                    <input type="text"
                                           name="city"
                                           class="branch-form-control @error('city') is-invalid @enderror"
                                           placeholder="Enter city"
                                           value="{{ old('city') }}">
                                </div>

                                @error('city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="branch-field">
                                <label class="branch-form-label">State</label>

                                <div class="branch-input-wrap">
                                    <i class="fas fa-map"></i>

                                    <input type="text"
                                           name="state"
                                           class="branch-form-control @error('state') is-invalid @enderror"
                                           placeholder="Enter state"
                                           value="{{ old('state') }}">
                                </div>

                                @error('state')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="branch-field">
                                <label class="branch-form-label">Pincode</label>

                                <div class="branch-input-wrap">
                                    <i class="fas fa-map-pin"></i>

                                    <input type="text"
                                           name="pincode"
                                           class="branch-form-control @error('pincode') is-invalid @enderror"
                                           placeholder="6 digit pincode"
                                           value="{{ old('pincode') }}"
                                           maxlength="6"
                                           inputmode="numeric">
                                </div>

                                @error('pincode')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                    </div>
                </div>

                {{-- ==============================
                     INFORMATION NOTE
                ============================== --}}
                <div class="branch-info-note">
                    <i class="fas fa-info-circle"></i>

                    <div>
                        <strong>Important Note:</strong>
                        This branch will be registered under your current shop.
                        It will be created as an active branch. The Main Branch cannot be changed from this form.
                    </div>
                </div>

            </div>

            {{-- ==============================
                 FORM FOOTER
            ============================== --}}
            <div class="branch-form-footer">

                <div class="branch-footer-note">
                    <i class="fas fa-lock mr-1"></i>
                    Branch details are managed by Main Admin.
                </div>

                <div class="branch-form-buttons">

                    <a href="{{ route('branches.index') }}" class="branch-btn branch-btn-cancel">
                        <i class="fas fa-times"></i>
                        Cancel
                    </a>

                    <button type="submit" class="branch-btn branch-btn-save">
                        <i class="fas fa-save"></i>
                        Save Branch
                    </button>

                </div>

            </div>

        </form>
    </div>

</div>

@endsection