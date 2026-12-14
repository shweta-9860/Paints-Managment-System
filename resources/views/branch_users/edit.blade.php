@extends('layouts.app')

@section('title', 'Edit Branch User')
@section('page_title', 'Edit Branch User')
@section('page_subtitle', 'Update branch administrator account details')

@section('content')

<style>
    :root {
        --bue-ink: #13112b;
        --bue-muted: #5c647d;
        --bue-cyan: #06b6d4;
        --bue-violet: #7c3aed;
        --bue-magenta: #ec4899;
        --bue-emerald: #10b981;
        --bue-cobalt: #2563eb;
    }

    .bue-page {
        padding: 12px 0 35px;
        color: var(--bue-ink);
        font-family: 'DM Sans', 'Inter', sans-serif;
    }

    /* 3D STUDIO HERO BANNER */
    .bue-hero {
        position: relative;
        overflow: hidden;
        padding: 28px 30px;
        border-radius: 24px;
        color: #ffffff;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
        margin-bottom: 25px;
    }

    .bue-hero:before {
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

    .bue-hero:after {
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

    .bue-hero-inner {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 18px;
    }

    .bue-heading {
        display: flex;
        align-items: center;
    }

    .bue-icon {
        width: 58px;
        height: 58px;
        min-width: 58px;
        border-radius: 17px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #ffffff;
        font-size: 22px;
        margin-right: 16px;
        box-shadow:
            0 12px 22px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .bue-title {
        font-family: 'Manrope', sans-serif;
        font-size: 23px;
        font-weight: 800;
        letter-spacing: -0.4px;
        color: #ffffff;
        margin: 0 0 6px;
    }

    .bue-subtitle {
        color: #cbd5e1;
        font-size: 12.5px;
        margin: 0;
    }

    .bue-hero-actions {
        display: flex;
        align-items: center;
    }

    /* BUTTONS */
    .bue-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 19px;
        border-radius: 13px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none !important;
        cursor: pointer;
        transition: all 0.22s ease;
    }

    .bue-btn:hover {
        transform: translateY(-2px);
    }

    .bue-btn-light {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.24);
        color: #ffffff !important;
        box-shadow: 0 8px 18px -6px rgba(0, 0, 0, 0.25);
    }

    .bue-btn-light:hover {
        background: #ffffff;
        color: var(--bue-ink) !important;
        border-color: #ffffff;
    }

    .bue-btn-primary {
        border: 1px solid rgba(255, 255, 255, 0.28);
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        color: #ffffff !important;
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
            inset 0 -2px 4px rgba(30, 27, 75, 0.25);
    }

    .bue-btn-primary:hover {
        color: #ffffff !important;
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    /* MAIN FORM CARD */
    .bue-card {
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        overflow: hidden;
    }

    .bue-card-header {
        padding: 21px 25px;
        border-bottom: 1px solid #e0e7ff;
        background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
        display: flex;
        align-items: center;
    }

    .bue-card-header-icon {
        width: 44px;
        height: 44px;
        min-width: 44px;
        border-radius: 14px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        margin-right: 13px;
        box-shadow:
            0 10px 20px -6px rgba(124, 58, 237, 0.45),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .bue-card-header h5 {
        color: var(--bue-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 16px;
        font-weight: 800;
        margin: 0 0 3px;
    }

    .bue-card-header p {
        color: var(--bue-muted);
        font-size: 11.5px;
        margin: 0;
    }

    .bue-card-body {
        padding: 26px;
    }

    /* INFORMATION NOTE */
    .bue-info {
        background: linear-gradient(135deg, #f5f7ff 0%, #ede9fe 100%);
        border: 1px solid #ddd6fe;
        border-radius: 15px;
        padding: 15px 18px;
        color: var(--bue-ink);
        font-size: 12px;
        line-height: 1.7;
        margin-bottom: 24px;
        box-shadow: 0 6px 14px -6px rgba(124, 58, 237, 0.14);
    }

    .bue-info i {
        color: var(--bue-violet);
        margin-right: 8px;
    }

    /* 3D TACTILE CLAY FORM SECTIONS */
    .bue-section {
        border-radius: 22px;
        padding: 22px;
        margin-bottom: 22px;
        border: 1px solid rgba(255, 255, 255, 0.92);
        box-shadow:
            0 14px 28px -12px rgba(30, 27, 75, 0.12),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
            inset 0 -3px 6px rgba(148, 163, 184, 0.12);
    }

    .bue-section-blue {
        background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
    }

    .bue-section-orange {
        background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
    }

    .bue-section-green {
        background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
    }

    .bue-section-heading {
        display: flex;
        align-items: center;
        padding-bottom: 14px;
        margin-bottom: 20px;
        border-bottom: 1px solid rgba(92, 100, 125, 0.14);
    }

    .bue-section-heading i {
        width: 36px;
        height: 36px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 11px;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.45);
        font-size: 14px;
    }

    .bue-section-blue .bue-section-heading i {
        background: linear-gradient(145deg, #06b6d4, #2563eb);
        box-shadow: 0 8px 16px -5px rgba(6, 182, 212, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .bue-section-orange .bue-section-heading i {
        background: linear-gradient(145deg, #7c3aed, #ec4899);
        box-shadow: 0 8px 16px -5px rgba(124, 58, 237, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .bue-section-green .bue-section-heading i {
        background: linear-gradient(145deg, #10b981, #059669);
        box-shadow: 0 8px 16px -5px rgba(16, 185, 129, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .bue-section-heading h6 {
        margin: 0;
        font-family: 'Manrope', sans-serif;
        font-size: 14px;
        font-weight: 800;
        color: var(--bue-ink);
    }

    .bue-section-heading small {
        display: block;
        color: var(--bue-muted);
        font-size: 11px;
        margin-top: 2px;
    }

    /* FORM FIELDS */
    .bue-label {
        display: block;
        color: var(--bue-ink);
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .bue-required {
        color: #ec4899;
    }

    .bue-input-wrap {
        position: relative;
    }

    .bue-input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--bue-violet);
        font-size: 13px;
        z-index: 2;
    }

    .bue-input,
    .bue-select {
        width: 100%;
        height: 45px;
        border: 1px solid #dde4ff;
        border-radius: 12px;
        background: #ffffff;
        color: var(--bue-ink);
        font-size: 12.5px;
        padding: 10px 13px 10px 39px;
        outline: none;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
        transition: all 0.2s ease;
    }

    .bue-input:hover,
    .bue-select:hover {
        border-color: #c7d2fe;
    }

    .bue-input:focus,
    .bue-select:focus {
        border-color: var(--bue-violet);
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    }

    .bue-input::placeholder {
        color: #94a3b8;
    }

    .bue-field {
        margin-bottom: 20px;
    }

    .bue-help {
        color: var(--bue-muted);
        font-size: 10.5px;
        margin-top: 6px;
        line-height: 1.5;
    }

    .bue-error {
        color: #be185d;
        font-size: 11px;
        font-weight: 700;
        margin-top: 6px;
        display: block;
    }

    .bue-input.is-invalid,
    .bue-select.is-invalid {
        border-color: #ec4899;
    }

    /* FOOTER */
    .bue-form-footer {
        border-top: 1px solid #e0e7ff;
        padding: 20px 26px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
    }

    .bue-footer-note {
        color: var(--bue-muted);
        font-size: 11px;
        font-weight: 600;
    }

    .bue-footer-note i {
        color: var(--bue-violet);
        margin-right: 5px;
    }

    .bue-footer-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .bue-cancel {
        background: linear-gradient(145deg, #ffffff, #f8faff);
        color: var(--bue-ink) !important;
        border: 1px solid #dde4ff;
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    }

    .bue-cancel:hover {
        background: #eef2ff;
        color: var(--bue-violet) !important;
        border-color: #c7d2fe;
    }

    /* RESPONSIVE */
    @media(max-width: 767px) {
        .bue-hero {
            padding: 21px 18px;
        }

        .bue-title {
            font-size: 19px;
        }

        .bue-hero-inner {
            align-items: flex-start;
        }

        .bue-hero-actions {
            width: 100%;
        }

        .bue-hero-actions .bue-btn {
            width: 100%;
        }

        .bue-card-body {
            padding: 18px;
        }

        .bue-section {
            padding: 16px;
        }

        .bue-form-footer {
            padding: 18px;
        }

        .bue-footer-note {
            width: 100%;
        }

        .bue-footer-actions {
            width: 100%;
        }

        .bue-footer-actions .bue-btn {
            flex: 1;
        }
    }
</style>

<div class="bue-page">

    {{-- HERO BANNER --}}
    <div class="bue-hero">
        <div class="bue-hero-inner">

            <div class="bue-heading">
                <div class="bue-icon">
                    <i class="fas fa-user-edit"></i>
                </div>

                <div>
                    <h3 class="bue-title">Edit Branch User</h3>
                    <p class="bue-subtitle">
                        Update account information and branch assignment.
                    </p>
                </div>
            </div>

            <div class="bue-hero-actions">
                <a href="{{ route('branch-users.index') }}" class="bue-btn bue-btn-light">
                    <i class="fas fa-arrow-left"></i>
                    Back to Branch Users
                </a>
            </div>

        </div>
    </div>

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="alert alert-danger" style="border-radius:15px;font-size:12.5px;background:#fce7f3;color:#be185d;border:none;">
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

    {{-- FORM --}}
    <form action="{{ route('branch-users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="bue-card">

            <div class="bue-card-header">
                <div class="bue-card-header-icon">
                    <i class="fas fa-id-card"></i>
                </div>

                <div>
                    <h5>Update User Account</h5>
                    <p>Edit the details of {{ $user->name }}.</p>
                </div>
            </div>

            <div class="bue-card-body">

                <div class="bue-info">
                    <i class="fas fa-info-circle"></i>
                    Update the user's details below. If you do not want to change
                    the password, leave both password fields empty.
                </div>

                {{-- BASIC ACCOUNT INFORMATION --}}
                <div class="bue-section bue-section-blue">

                    <div class="bue-section-heading">
                        <i class="fas fa-user-circle"></i>
                        <div>
                            <h6>Basic Account Information</h6>
                            <small>Update the administrator's personal and login details</small>
                        </div>
                    </div>

                    <div class="row">

                        {{-- NAME --}}
                        <div class="col-md-6">
                            <div class="bue-field">
                                <label class="bue-label">
                                    Full Name <span class="bue-required">*</span>
                                </label>

                                <div class="bue-input-wrap">
                                    <i class="fas fa-user bue-input-icon"></i>
                                    <input type="text"
                                           name="name"
                                           class="bue-input @error('name') is-invalid @enderror"
                                           value="{{ old('name', $user->name) }}"
                                           placeholder="Enter full name"
                                           required>
                                </div>

                                @error('name')
                                    <span class="bue-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- USERNAME --}}
                        <div class="col-md-6">
                            <div class="bue-field">
                                <label class="bue-label">
                                    Username <span class="bue-required">*</span>
                                </label>

                                <div class="bue-input-wrap">
                                    <i class="fas fa-user-tag bue-input-icon"></i>
                                    <input type="text"
                                           name="username"
                                           class="bue-input @error('username') is-invalid @enderror"
                                           value="{{ old('username', $user->username) }}"
                                           placeholder="Enter username"
                                           autocomplete="off"
                                           required>
                                </div>

                                @error('username')
                                    <span class="bue-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- EMAIL --}}
                        <div class="col-md-6">
                            <div class="bue-field">
                                <label class="bue-label">Email Address</label>

                                <div class="bue-input-wrap">
                                    <i class="fas fa-envelope bue-input-icon"></i>
                                    <input type="email"
                                           name="email"
                                           class="bue-input @error('email') is-invalid @enderror"
                                           value="{{ old('email', $user->email) }}"
                                           placeholder="Enter email address">
                                </div>

                                @error('email')
                                    <span class="bue-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                    </div>
                </div>

                {{-- BRANCH ASSIGNMENT --}}
                <div class="bue-section bue-section-orange">

                    <div class="bue-section-heading">
                        <i class="fas fa-code-branch"></i>
                        <div>
                            <h6>Branch Assignment</h6>
                            <small>Select the branch this administrator will manage</small>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="bue-field mb-0">
                                <label class="bue-label">
                                    Assign Branch <span class="bue-required">*</span>
                                </label>

                                <div class="bue-input-wrap">
                                    <i class="fas fa-code-branch bue-input-icon"></i>

                                    <select name="branch_id"
                                            class="bue-select @error('branch_id') is-invalid @enderror"
                                            required>

                                        <option value="">Select Branch</option>

                                        @foreach($branches as $branch)
                                            <option value="{{ $branch->id }}"
                                                {{ old('branch_id', $user->branch_id) == $branch->id ? 'selected' : '' }}>
                                                {{ $branch->branch_name }}
                                                ({{ $branch->branch_code }})
                                                @if(!$branch->is_active)
                                                    - Inactive
                                                @endif
                                            </option>
                                        @endforeach

                                    </select>
                                </div>

                                @error('branch_id')
                                    <span class="bue-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                </div>

                {{-- PASSWORD INFORMATION --}}
                <div class="bue-section bue-section-green mb-0">

                    <div class="bue-section-heading">
                        <i class="fas fa-lock"></i>
                        <div>
                            <h6>Password Update</h6>
                            <small>Change the login password only when required</small>
                        </div>
                    </div>

                    <div class="row">

                        {{-- PASSWORD --}}
                        <div class="col-md-6">
                            <div class="bue-field mb-md-0">
                                <label class="bue-label">New Password</label>

                                <div class="bue-input-wrap">
                                    <i class="fas fa-lock bue-input-icon"></i>
                                    <input type="password"
                                           name="password"
                                           class="bue-input @error('password') is-invalid @enderror"
                                           placeholder="Enter new password"
                                           autocomplete="new-password">
                                </div>

                                <div class="bue-help">
                                    Leave empty to keep the existing password. Minimum 8 characters.
                                </div>

                                @error('password')
                                    <span class="bue-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- CONFIRM PASSWORD --}}
                        <div class="col-md-6">
                            <div class="bue-field mb-0">
                                <label class="bue-label">Confirm New Password</label>

                                <div class="bue-input-wrap">
                                    <i class="fas fa-shield-alt bue-input-icon"></i>
                                    <input type="password"
                                           name="password_confirmation"
                                           class="bue-input"
                                           placeholder="Re-enter new password"
                                           autocomplete="new-password">
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            {{-- FORM FOOTER --}}
            <div class="bue-form-footer">

                <div class="bue-footer-note">
                    <i class="fas fa-shield-alt"></i>
                    Branch user account details are managed by Main Admin.
                </div>

                <div class="bue-footer-actions">

                    <a href="{{ route('branch-users.index') }}"
                       class="bue-btn bue-cancel">
                        <i class="fas fa-times"></i>
                        Cancel
                    </a>

                    <button type="submit" class="bue-btn bue-btn-primary">
                        <i class="fas fa-save"></i>
                        Update Branch User
                    </button>

                </div>

            </div>

        </div>

    </form>

</div>

@endsection