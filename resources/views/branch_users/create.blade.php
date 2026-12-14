@extends('layouts.app')

@section('title', 'Add Branch User')
@section('page_title', 'Add Branch User')
@section('page_subtitle', 'Create a login account for a branch administrator')

@section('content')

<style>
    :root {
        --buc-ink: #13112b;
        --buc-muted: #5c647d;
        --buc-cyan: #06b6d4;
        --buc-violet: #7c3aed;
        --buc-magenta: #ec4899;
        --buc-emerald: #10b981;
        --buc-cobalt: #2563eb;
    }

    .buc-page {
        padding: 12px 0 35px;
        color: var(--buc-ink);
        font-family: 'DM Sans', 'Inter', sans-serif;
    }

    /* =========================
       3D STUDIO HERO BANNER
    ========================= */
    .buc-hero {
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
    }

    .buc-hero::before {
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

    .buc-hero::after {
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

    .buc-hero-content {
        position: relative;
        z-index: 2;
    }

    .buc-hero-icon {
        width: 58px;
        height: 58px;
        border-radius: 17px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 22px;
        box-shadow:
            0 12px 22px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        flex-shrink: 0;
    }

    .buc-hero h3 {
        font-family: 'Manrope', sans-serif;
        font-size: 23px;
        font-weight: 800;
        letter-spacing: -0.4px;
        margin: 0 0 6px;
        color: #ffffff;
    }

    .buc-hero p {
        margin: 0;
        color: #cbd5e1;
        font-size: 13px;
    }

    .buc-back-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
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

    .buc-back-btn:hover {
        background: #ffffff;
        color: var(--buc-ink) !important;
        border-color: #ffffff;
        transform: translateY(-2px);
    }

    /* =========================
       INFORMATION NOTE
    ========================= */
    .buc-info {
        display: flex;
        align-items: flex-start;
        padding: 15px 18px;
        border-radius: 15px;
        background: linear-gradient(135deg, #f5f7ff 0%, #ede9fe 100%);
        border: 1px solid #ddd6fe;
        color: var(--buc-ink);
        font-size: 12px;
        line-height: 1.7;
        margin-bottom: 22px;
        box-shadow: 0 6px 14px -6px rgba(124, 58, 237, 0.14);
    }

    .buc-info i {
        margin-right: 11px;
        margin-top: 2px;
        font-size: 15px;
        color: var(--buc-violet);
    }

    /* =========================
       3D TACTILE CLAY FORM CARDS
    ========================= */
    .buc-card {
        position: relative;
        overflow: hidden;
        border-radius: 22px;
        padding: 23px;
        height: 100%;
        border: 1px solid rgba(255, 255, 255, 0.92);
        box-shadow:
            0 16px 32px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
            inset 0 -3px 6px rgba(148, 163, 184, 0.14);
        transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
        margin-bottom: 22px;
    }

    .buc-card:hover {
        transform: translateY(-4px);
        box-shadow:
            0 22px 38px -12px rgba(30, 27, 75, 0.18),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.98);
    }

    .buc-card::after {
        content: "";
        position: absolute;
        width: 140px;
        height: 140px;
        right: -45px;
        bottom: -55px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.36);
        pointer-events: none;
    }

    .buc-card-blue {
        background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
    }

    .buc-card-green {
        background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
    }

    .buc-card-orange {
        background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
    }

    .buc-card-heading {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 13px;
        padding-bottom: 18px;
        margin-bottom: 21px;
        border-bottom: 1px solid rgba(92, 100, 125, 0.14);
    }

    .buc-card-icon {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.45);
        font-size: 17px;
        flex-shrink: 0;
    }

    .buc-card-blue .buc-card-icon {
        background: linear-gradient(145deg, #06b6d4, #2563eb);
        box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .buc-card-green .buc-card-icon {
        background: linear-gradient(145deg, #10b981, #059669);
        box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .buc-card-orange .buc-card-icon {
        background: linear-gradient(145deg, #7c3aed, #ec4899);
        box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .buc-card-heading h5 {
        color: var(--buc-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 15.5px;
        font-weight: 800;
        margin: 0 0 3px;
    }

    .buc-card-heading p {
        color: var(--buc-muted);
        font-size: 11px;
        margin: 0;
    }

    .buc-card-body {
        position: relative;
        z-index: 1;
    }

    /* =========================
       FORM FIELDS
    ========================= */
    .buc-label {
        display: block;
        color: var(--buc-ink);
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .buc-required {
        color: #ec4899;
    }

    .buc-input-wrap {
        position: relative;
    }

    .buc-input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--buc-violet);
        font-size: 13px;
        z-index: 2;
    }

    .buc-input,
    .buc-select {
        width: 100%;
        height: 45px;
        border: 1px solid #dde4ff;
        border-radius: 12px;
        background: #ffffff;
        color: var(--buc-ink);
        font-size: 12.5px;
        padding: 10px 13px 10px 40px;
        outline: none;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
        transition: all 0.2s ease;
    }

    .buc-input:hover,
    .buc-select:hover {
        border-color: #c7d2fe;
    }

    .buc-input:focus,
    .buc-select:focus {
        border-color: var(--buc-violet);
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    }

    .buc-input::placeholder {
        color: #94a3b8;
    }

    .buc-input.is-invalid,
    .buc-select.is-invalid {
        border-color: #ec4899;
    }

    .buc-input.is-invalid:focus,
    .buc-select.is-invalid:focus {
        box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.14);
    }

    .buc-help {
        color: var(--buc-muted);
        font-size: 10.5px;
        margin-top: 6px;
        line-height: 1.5;
    }

    .buc-field {
        margin-bottom: 20px;
    }

    .buc-error {
        color: #be185d;
        font-size: 11px;
        font-weight: 700;
        margin-top: 6px;
        display: block;
    }

    /* =========================
       FORM FOOTER
    ========================= */
    .buc-form-footer {
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 20px;
        padding: 18px 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        box-shadow:
            0 14px 28px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    }

    .buc-footer-note {
        color: var(--buc-muted);
        font-size: 11px;
        font-weight: 600;
    }

    .buc-footer-note i {
        color: var(--buc-violet);
        margin-right: 6px;
    }

    .buc-buttons {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .buc-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 20px;
        border-radius: 13px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none !important;
        transition: all 0.22s ease;
        cursor: pointer;
    }

    .buc-btn-light {
        background: linear-gradient(145deg, #ffffff, #f8faff);
        color: var(--buc-ink) !important;
        border: 1px solid #dde4ff;
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    }

    .buc-btn-light:hover {
        background: #eef2ff;
        color: var(--buc-violet) !important;
        border-color: #c7d2fe;
        transform: translateY(-2px);
    }

    .buc-btn-primary {
        border: 1px solid rgba(255, 255, 255, 0.28);
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        color: #ffffff !important;
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
            inset 0 -2px 4px rgba(30, 27, 75, 0.25);
    }

    .buc-btn-primary:hover {
        color: #ffffff !important;
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .buc-alert {
        border-radius: 15px;
        font-size: 12.5px;
        margin-bottom: 18px;
        border: none;
        background: #fce7f3;
        color: #be185d;
        box-shadow: 0 6px 16px -6px rgba(236, 72, 153, 0.25);
    }

    /* =========================
       RESPONSIVE
    ========================= */
    @media(max-width: 767px) {
        .buc-hero {
            padding: 22px 18px;
        }

        .buc-hero h3 {
            font-size: 19px;
        }

        .buc-hero-actions {
            margin-top: 18px;
            text-align: left !important;
        }

        .buc-card {
            padding: 19px;
        }

        .buc-form-footer {
            padding: 16px;
        }

        .buc-buttons {
            width: 100%;
        }

        .buc-buttons a,
        .buc-buttons button {
            flex: 1;
        }
    }

    @media(max-width: 480px) {
        .buc-hero-icon {
            width: 49px;
            height: 49px;
            font-size: 20px;
        }

        .buc-buttons {
            flex-direction: column;
        }

        .buc-buttons a,
        .buc-buttons button {
            width: 100%;
        }
    }
</style>

<div class="buc-page">

    {{-- HERO BANNER --}}
    <div class="buc-hero">
        <div class="buc-hero-content">
            <div class="row align-items-center">

                <div class="col-md-8">
                    <div class="d-flex align-items-center">
                        <div class="buc-hero-icon mr-3">
                            <i class="fas fa-user-plus"></i>
                        </div>

                        <div>
                            <h3>Add New Branch User</h3>
                            <p>Create an administrator account and assign it to a branch.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 text-md-right buc-hero-actions">
                    <a href="{{ route('branch-users.index') }}" class="buc-back-btn">
                        <i class="fas fa-arrow-left"></i>
                        Back to Branch Users
                    </a>
                </div>

            </div>
        </div>
    </div>

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="alert alert-danger buc-alert">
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

    {{-- USER FORM --}}
    <form action="{{ route('branch-users.store') }}" method="POST">
        @csrf

        {{-- INFORMATION NOTE --}}
        <div class="buc-info">
            <i class="fas fa-info-circle"></i>
            <div>
                <strong>Branch User Information:</strong>
                Each branch user will receive a separate username and password.
                The user will be assigned to the branch selected below.
            </div>
        </div>

        <div class="row">

            {{-- PERSONAL INFORMATION --}}
            <div class="col-lg-6">
                <div class="buc-card buc-card-blue">

                    <div class="buc-card-heading">
                        <div class="buc-card-icon">
                            <i class="fas fa-user-circle"></i>
                        </div>

                        <div>
                            <h5>Personal Information</h5>
                            <p>Enter the branch administrator's details.</p>
                        </div>
                    </div>

                    <div class="buc-card-body">

                        {{-- FULL NAME --}}
                        <div class="buc-field">
                            <label class="buc-label">
                                Full Name <span class="buc-required">*</span>
                            </label>

                            <div class="buc-input-wrap">
                                <i class="fas fa-user buc-input-icon"></i>

                                <input type="text"
                                       name="name"
                                       class="buc-input @error('name') is-invalid @enderror"
                                       placeholder="Enter full name"
                                       value="{{ old('name') }}"
                                       required>
                            </div>

                            @error('name')
                                <span class="buc-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- USERNAME --}}
                        <div class="buc-field">
                            <label class="buc-label">
                                Username <span class="buc-required">*</span>
                            </label>

                            <div class="buc-input-wrap">
                                <i class="fas fa-user-tag buc-input-icon"></i>

                                <input type="text"
                                       name="username"
                                       class="buc-input @error('username') is-invalid @enderror"
                                       placeholder="Enter login username"
                                       value="{{ old('username') }}"
                                       autocomplete="off"
                                       required>
                            </div>

                            <div class="buc-help">
                                This username will be used during login.
                            </div>

                            @error('username')
                                <span class="buc-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- EMAIL --}}
                        <div class="buc-field mb-0">
                            <label class="buc-label">Email Address</label>

                            <div class="buc-input-wrap">
                                <i class="fas fa-envelope buc-input-icon"></i>

                                <input type="email"
                                       name="email"
                                       class="buc-input @error('email') is-invalid @enderror"
                                       placeholder="Enter email address"
                                       value="{{ old('email') }}">
                            </div>

                            <div class="buc-help">
                                Email address is optional.
                            </div>

                            @error('email')
                                <span class="buc-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- BRANCH ASSIGNMENT --}}
            <div class="col-lg-6">
                <div class="buc-card buc-card-green">

                    <div class="buc-card-heading">
                        <div class="buc-card-icon">
                            <i class="fas fa-code-branch"></i>
                        </div>

                        <div>
                            <h5>Branch Assignment</h5>
                            <p>Select the branch for this administrator.</p>
                        </div>
                    </div>

                    <div class="buc-card-body">

                        <div class="buc-field">
                            <label class="buc-label">
                                Assign Branch <span class="buc-required">*</span>
                            </label>

                            <div class="buc-input-wrap">
                                <i class="fas fa-store buc-input-icon"></i>

                                <select name="branch_id"
                                        class="buc-select @error('branch_id') is-invalid @enderror"
                                        required>

                                    <option value="">Select Branch</option>

                                    @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}"
                                            {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                            {{ $branch->branch_name }}
                                            ({{ $branch->branch_code }})
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            <div class="buc-help">
                                The selected branch will be assigned to this user account.
                            </div>

                            @error('branch_id')
                                <span class="buc-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="buc-info mb-0">
                            <i class="fas fa-shield-alt"></i>
                            <div>
                                <strong>Branch Data Security:</strong>
                                This administrator will access data according to the assigned branch.
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- LOGIN SECURITY --}}
            <div class="col-12">
                <div class="buc-card buc-card-orange">

                    <div class="buc-card-heading">
                        <div class="buc-card-icon">
                            <i class="fas fa-lock"></i>
                        </div>

                        <div>
                            <h5>Login Security</h5>
                            <p>Set a secure password for the branch administrator.</p>
                        </div>
                    </div>

                    <div class="buc-card-body">

                        <div class="row">

                            {{-- PASSWORD --}}
                            <div class="col-md-6">
                                <div class="buc-field">
                                    <label class="buc-label">
                                        Password <span class="buc-required">*</span>
                                    </label>

                                    <div class="buc-input-wrap">
                                        <i class="fas fa-lock buc-input-icon"></i>

                                        <input type="password"
                                               name="password"
                                               class="buc-input @error('password') is-invalid @enderror"
                                               placeholder="Enter password"
                                               autocomplete="new-password"
                                               required>
                                    </div>

                                    <div class="buc-help">
                                        Minimum 8 characters required.
                                    </div>

                                    @error('password')
                                        <span class="buc-error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- CONFIRM PASSWORD --}}
                            <div class="col-md-6">
                                <div class="buc-field">
                                    <label class="buc-label">
                                        Confirm Password <span class="buc-required">*</span>
                                    </label>

                                    <div class="buc-input-wrap">
                                        <i class="fas fa-shield-alt buc-input-icon"></i>

                                        <input type="password"
                                               name="password_confirmation"
                                               class="buc-input"
                                               placeholder="Re-enter password"
                                               autocomplete="new-password"
                                               required>
                                    </div>

                                    <div class="buc-help">
                                        Enter the same password again for confirmation.
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>

        </div>

        {{-- FORM FOOTER --}}
        <div class="buc-form-footer">

            <div class="buc-footer-note">
                <i class="fas fa-shield-alt"></i>
                Branch administrator credentials are securely managed.
            </div>

            <div class="buc-buttons">

                <a href="{{ route('branch-users.index') }}"
                   class="buc-btn buc-btn-light">
                    <i class="fas fa-times"></i>
                    Cancel
                </a>

                <button type="submit" class="buc-btn buc-btn-primary">
                    <i class="fas fa-save"></i>
                    Create Branch User
                </button>

            </div>

        </div>

    </form>

</div>

@endsection
