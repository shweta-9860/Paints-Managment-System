@extends('layouts.app')

@section('title', 'Edit Branch')
@section('page_title', 'Edit Branch')
@section('page_subtitle', 'Update your branch information')

@section('content')

<style>
    :root {
        --be-ink: #13112b;
        --be-muted: #5c647d;
        --be-cyan: #06b6d4;
        --be-violet: #7c3aed;
        --be-magenta: #ec4899;
        --be-emerald: #10b981;
        --be-cobalt: #2563eb;
    }

    .branch-edit-page {
        padding: 12px 0 35px;
        color: var(--be-ink);
        font-family: 'DM Sans', 'Inter', sans-serif;
    }

    /* =========================
       3D STUDIO HERO BANNER
    ========================= */
    .edit-hero {
        position: relative;
        overflow: hidden;
        padding: 27px 30px;
        border-radius: 24px;
        color: #ffffff;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
        margin-bottom: 24px;
        isolation: isolate;
    }

    .edit-hero::before {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        right: 95px;
        top: -120px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
        pointer-events: none;
        z-index: -1;
    }

    .edit-hero::after {
        content: "";
        position: absolute;
        width: 200px;
        height: 200px;
        right: -35px;
        bottom: -100px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(236, 72, 153, 0.25), transparent 70%);
        pointer-events: none;
        z-index: -1;
    }

    .edit-hero-content {
        position: relative;
        z-index: 2;
    }

    .edit-hero-icon {
        width: 58px;
        height: 58px;
        flex-shrink: 0;
        border-radius: 17px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        box-shadow:
            0 12px 22px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .edit-hero h3 {
        font-family: 'Manrope', sans-serif;
        font-size: 23px;
        font-weight: 800;
        letter-spacing: -0.4px;
        margin: 0 0 6px;
        color: #ffffff;
    }

    .edit-hero p {
        margin: 0;
        color: #cbd5e1;
        font-size: 13px;
    }

    /* BACK BUTTON */
    .back-branch-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 18px;
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.24);
        border-radius: 13px;
        text-decoration: none !important;
        font-size: 12px;
        font-weight: 800;
        box-shadow: 0 8px 18px -6px rgba(0, 0, 0, 0.25);
        transition: all 0.22s ease;
    }

    .back-branch-btn i {
        margin-right: 8px;
    }

    .back-branch-btn:hover {
        background: #ffffff;
        color: var(--be-ink) !important;
        border-color: #ffffff;
        transform: translateY(-2px);
    }

    /* =========================
       MAIN FORM CARD
    ========================= */
    .edit-form-card {
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        overflow: hidden;
    }

    .form-card-heading {
        padding: 21px 25px;
        border-bottom: 1px solid #e0e7ff;
        background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
        display: flex;
        align-items: center;
    }

    .form-heading-icon {
        width: 45px;
        height: 45px;
        flex-shrink: 0;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        box-shadow:
            0 10px 20px -6px rgba(124, 58, 237, 0.45),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        font-size: 17px;
        margin-right: 13px;
    }

    .form-card-heading h5 {
        font-family: 'Manrope', sans-serif;
        font-size: 16px;
        font-weight: 800;
        margin: 0 0 3px;
        color: var(--be-ink);
    }

    .form-card-heading small {
        color: var(--be-muted);
        font-size: 11.5px;
    }

    .edit-form-body {
        padding: 26px;
    }

    /* =========================
       3D TACTILE CLAY SECTION CARDS
    ========================= */
    .form-section {
        padding: 22px;
        border-radius: 22px;
        margin-bottom: 22px;
        border: 1px solid rgba(255, 255, 255, 0.92);
        box-shadow:
            0 14px 28px -12px rgba(30, 27, 75, 0.12),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
            inset 0 -3px 6px rgba(148, 163, 184, 0.12);
    }

    .section-basic {
        background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
    }

    .section-contact {
        background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
    }

    .section-address {
        background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
    }

    .form-section-title {
        display: flex;
        align-items: center;
        color: var(--be-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid rgba(92, 100, 125, 0.14);
    }

    .form-section-title i {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        margin-right: 11px;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.45);
        font-size: 14px;
    }

    .section-basic .form-section-title i {
        background: linear-gradient(145deg, #06b6d4, #2563eb);
        box-shadow: 0 8px 16px -5px rgba(6, 182, 212, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .section-contact .form-section-title i {
        background: linear-gradient(145deg, #7c3aed, #ec4899);
        box-shadow: 0 8px 16px -5px rgba(124, 58, 237, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .section-address .form-section-title i {
        background: linear-gradient(145deg, #10b981, #059669);
        box-shadow: 0 8px 16px -5px rgba(16, 185, 129, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .branch-field {
        margin-bottom: 19px;
    }

    .branch-field:last-child {
        margin-bottom: 0;
    }

    .branch-form-label {
        display: block;
        color: var(--be-ink);
        font-size: 11.5px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .required-star {
        color: #ec4899;
    }

    .branch-input-wrap {
        position: relative;
    }

    .branch-input-wrap > i {
        position: absolute;
        left: 14px;
        top: 15px;
        color: var(--be-violet);
        font-size: 12.5px;
        z-index: 2;
    }

    .branch-form-control {
        width: 100%;
        height: 44px;
        border: 1px solid #dde4ff;
        border-radius: 12px;
        background: #ffffff;
        color: var(--be-ink);
        padding: 10px 13px 10px 39px;
        font-size: 12.5px;
        outline: none;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
        transition: all 0.2s ease;
    }

    .branch-form-control:hover {
        border-color: #c7d2fe;
    }

    .branch-form-control:focus {
        border-color: var(--be-violet);
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    }

    textarea.branch-form-control {
        height: 100px;
        resize: vertical;
        padding: 13px 14px;
        line-height: 1.6;
    }

    .branch-form-control.is-invalid {
        border-color: #ec4899;
    }

    .invalid-feedback {
        display: block;
        font-size: 11px;
        font-weight: 700;
        margin-top: 5px;
        color: #be185d;
    }

    .field-hint {
        display: block;
        font-size: 10.5px;
        color: var(--be-muted);
        margin-top: 6px;
    }

    /* =========================
       NOTICES
    ========================= */
    .branch-main-notice {
        padding: 14px 18px;
        border-radius: 15px;
        background: linear-gradient(135deg, #fff8f0 0%, #ffedd5 100%);
        border: 1px solid #fed7aa;
        color: #9a3412;
        font-size: 11.5px;
        line-height: 1.7;
        margin-bottom: 22px;
        box-shadow: 0 6px 14px -6px rgba(249, 115, 22, 0.16);
    }

    .branch-info-note {
        padding: 15px 18px;
        border-radius: 15px;
        background: linear-gradient(135deg, #f5f7ff 0%, #ede9fe 100%);
        border: 1px solid #ddd6fe;
        color: var(--be-ink);
        font-size: 11.5px;
        line-height: 1.75;
        box-shadow: 0 6px 14px -6px rgba(124, 58, 237, 0.14);
    }

    .branch-info-note i {
        margin-right: 8px;
        color: var(--be-violet);
    }

    /* =========================
       FORM FOOTER
    ========================= */
    .form-bottom {
        padding: 20px 26px;
        border-top: 1px solid #e0e7ff;
        background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
    }

    .form-note {
        color: var(--be-muted);
        font-size: 11px;
        font-weight: 600;
    }

    .form-note i {
        color: var(--be-violet);
    }

    .form-buttons {
        display: flex;
        align-items: center;
    }

    .btn-cancel-branch,
    .btn-update-branch {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 20px;
        border-radius: 13px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none !important;
        transition: all 0.22s ease;
        cursor: pointer;
    }

    /* CANCEL BUTTON */
    .btn-cancel-branch {
        color: var(--be-ink) !important;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid #dde4ff;
        margin-right: 10px;
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    }

    .btn-cancel-branch:hover {
        color: var(--be-violet) !important;
        background: #eef2ff;
        border-color: #c7d2fe;
        transform: translateY(-2px);
    }

    /* UPDATE BUTTON */
    .btn-update-branch {
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.28);
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
            inset 0 -2px 4px rgba(30, 27, 75, 0.25);
    }

    .btn-update-branch:hover {
        color: #ffffff !important;
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .btn-update-branch:active {
        transform: translateY(1px);
    }

    .btn-cancel-branch i,
    .btn-update-branch i {
        margin-right: 7px;
    }

    /* =========================
       VALIDATION ALERT
    ========================= */
    .branch-error-alert {
        border: none;
        border-radius: 15px;
        background: #fce7f3;
        color: #be185d;
        box-shadow: 0 6px 16px -6px rgba(236, 72, 153, 0.25);
        font-size: 12.5px;
    }

    .branch-error-alert ul {
        padding-left: 20px;
    }

    @media(max-width: 767px) {
        .edit-hero {
            padding: 22px 18px;
        }

        .edit-hero h3 {
            font-size: 19px;
        }

        .edit-hero-actions {
            margin-top: 18px;
            text-align: left !important;
        }

        .edit-form-body {
            padding: 17px;
        }

        .form-section {
            padding: 17px;
        }

        .form-bottom {
            padding: 18px;
            align-items: flex-start;
        }

        .form-note {
            margin-bottom: 15px;
        }

        .form-buttons {
            width: 100%;
        }

        .form-buttons a,
        .form-buttons button {
            flex: 1;
        }
    }
</style>

<div class="branch-edit-page">

    {{-- =========================
         3D STUDIO HEADER
    ========================== --}}
    <div class="edit-hero">
        <div class="edit-hero-content">
            <div class="row align-items-center">

                <div class="col-md-8">
                    <div class="d-flex align-items-center">
                        <div class="edit-hero-icon mr-3">
                            <i class="fas fa-store-alt"></i>
                        </div>

                        <div>
                            <h3>Edit Branch Details</h3>
                            <p>Update your existing shop branch information.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 text-md-right edit-hero-actions">
                    <a href="{{ route('branches.index') }}" class="back-branch-btn">
                        <i class="fas fa-arrow-left"></i>
                        Back to Branches
                    </a>
                </div>

            </div>
        </div>
    </div>

    {{-- =========================
         VALIDATION ERRORS
    ========================== --}}
    @if($errors->any())
        <div class="alert alert-danger branch-error-alert">
            <strong>
                <i class="fas fa-exclamation-circle mr-2"></i>
                Please correct the following errors:
            </strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- =========================
         EDIT FORM CARD
    ========================== --}}
    <div class="edit-form-card">

        <div class="form-card-heading">
            <div class="form-heading-icon">
                <i class="fas fa-edit"></i>
            </div>

            <div>
                <h5>Branch Information</h5>
                <small>Editing: {{ $branch->branch_name }}</small>
            </div>
        </div>

        <form action="{{ route('branches.update', $branch->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="edit-form-body">

                {{-- MAIN BRANCH NOTICE --}}
                @if($branch->is_main)
                    <div class="branch-main-notice">
                        <i class="fas fa-info-circle mr-1"></i>
                        <strong>Main Branch:</strong>
                        This is your Main Branch. You can update its details,
                        but its Main Branch status cannot be changed.
                    </div>
                @endif

                {{-- =========================
                     BASIC INFORMATION
                ========================== --}}
                <div class="form-section section-basic">

                    <div class="form-section-title">
                        <i class="fas fa-building"></i>
                        Basic Branch Information
                    </div>

                    <div class="row">

                        <div class="col-md-6">
                            <div class="branch-field">

                                <label class="branch-form-label">
                                    Branch Name <span class="required-star">*</span>
                                </label>

                                <div class="branch-input-wrap">
                                    <i class="fas fa-store"></i>

                                    <input type="text"
                                           name="branch_name"
                                           class="branch-form-control @error('branch_name') is-invalid @enderror"
                                           value="{{ old('branch_name', $branch->branch_name) }}"
                                           placeholder="Enter branch name"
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
                                    Branch Code <span class="required-star">*</span>
                                </label>

                                <div class="branch-input-wrap">
                                    <i class="fas fa-barcode"></i>

                                    <input type="text"
                                           name="branch_code"
                                           class="branch-form-control @error('branch_code') is-invalid @enderror"
                                           value="{{ old('branch_code', $branch->branch_code) }}"
                                           placeholder="Enter branch code"
                                           maxlength="50"
                                           required>
                                </div>

                                <small class="field-hint">
                                    Branch code must be unique within your shop.
                                </small>

                                @error('branch_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>
                        </div>

                    </div>
                </div>

                {{-- =========================
                     CONTACT INFORMATION
                ========================== --}}
                <div class="form-section section-contact">

                    <div class="form-section-title">
                        <i class="fas fa-address-book"></i>
                        Contact Information
                    </div>

                    <div class="row">

                        <div class="col-md-6">
                            <div class="branch-field">

                                <label class="branch-form-label">
                                    Phone Number
                                </label>

                                <div class="branch-input-wrap">
                                    <i class="fas fa-phone-alt"></i>

                                    <input type="tel"
                                           name="phone"
                                           class="branch-form-control @error('phone') is-invalid @enderror"
                                           value="{{ old('phone', $branch->phone) }}"
                                           placeholder="10 digit mobile number"
                                           maxlength="10"
                                           inputmode="numeric">
                                </div>

                                <small class="field-hint">
                                    Enter a valid 10-digit mobile number.
                                </small>

                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>
                        </div>

                    </div>
                </div>

                {{-- =========================
                     ADDRESS INFORMATION
                ========================== --}}
                <div class="form-section section-address">

                    <div class="form-section-title">
                        <i class="fas fa-map-marked-alt"></i>
                        Branch Address
                    </div>

                    <div class="row">

                        <div class="col-md-12">
                            <div class="branch-field">

                                <label class="branch-form-label">
                                    Full Address
                                </label>

                                <div class="branch-input-wrap">
                                    <textarea name="address"
                                              class="branch-form-control @error('address') is-invalid @enderror"
                                              placeholder="Enter complete branch address...">{{ old('address', $branch->address) }}</textarea>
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
                                           value="{{ old('city', $branch->city) }}"
                                           placeholder="Enter city">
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
                                           value="{{ old('state', $branch->state) }}"
                                           placeholder="Enter state">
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
                                           value="{{ old('pincode', $branch->pincode) }}"
                                           placeholder="6 digit pincode"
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

                {{-- SYSTEM INFORMATION NOTE --}}
                <div class="branch-info-note">
                    <i class="fas fa-info-circle"></i>
                    <strong>Note:</strong>
                    Shop assignment and Main Branch status are controlled by the system
                    and cannot be changed through this form.
                </div>

            </div>

            {{-- =========================
                 FORM FOOTER
            ========================== --}}
            <div class="form-bottom">

                <div class="form-note">
                    <i class="fas fa-shield-alt mr-1"></i>
                    Only authorized Main Admin can update branches.
                </div>

                <div class="form-buttons">

                    <a href="{{ route('branches.index') }}" class="btn-cancel-branch">
                        <i class="fas fa-times"></i>
                        Cancel
                    </a>

                    <button type="submit" class="btn-update-branch">
                        <i class="fas fa-save"></i>
                        Update Branch
                    </button>

                </div>
            </div>

        </form>

    </div>

</div>

@endsection