@extends('layouts.app')

@section('title', 'Two-Factor Authentication | ZapPaintPro')
@section('page_title', 'Two-Factor Authentication')
@section('page_subtitle', 'Manage your account security and verification settings')

@section('content')

<style>
    .security-page {
        --sc-ink: #13112b;
        --sc-muted: #5c647d;
        --sc-cyan: #06b6d4;
        --sc-violet: #7c3aed;
        --sc-magenta: #ec4899;
        --sc-emerald: #10b981;
        --sc-amber: #f59e0b;
        --sc-cobalt: #2563eb;
        --sc-border: #dde4ff;
        color: var(--sc-ink);
        padding: 14px 5px 30px;
        font-family: 'DM Sans', 'Manrope', sans-serif;
    }

    .security-page * {
        box-sizing: border-box;
    }

    /* =====================================
       3D TACTILE STUDIO PAGE BANNER
    ===================================== */
    .security-banner {
        position: relative;
        overflow: hidden;
        padding: 27px 30px;
        margin-bottom: 24px;
        border-radius: 24px;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
        color: #fff;
    }

    .security-banner:before {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
        right: 115px;
        top: -120px;
        pointer-events: none;
    }

    .security-banner:after {
        content: "";
        position: absolute;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(236, 72, 153, 0.25), transparent 70%);
        right: -35px;
        bottom: -100px;
        pointer-events: none;
    }

    .security-banner-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
    }

    .security-eyebrow {
        color: #e0f7fa;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
        margin-bottom: 7px;
        text-transform: uppercase;
    }

    .security-banner-icon {
        width: 48px;
        height: 48px;
        min-width: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 16px;
        border-radius: 15px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #fff;
        font-size: 19px;
        box-shadow:
            0 10px 20px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .security-banner h3 {
        font-family: 'Manrope', sans-serif;
        font-size: 24px;
        font-weight: 800;
        margin: 0 0 6px;
        letter-spacing: -0.35px;
        color: #fff;
    }

    .security-banner p {
        color: #cbd5e1;
        font-size: 12.5px;
        margin: 0;
    }

    /* =====================================
       COMMON CARD
    ===================================== */
    .security-card {
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        background: rgba(255, 255, 255, 0.94);
        margin-bottom: 24px;
        overflow: hidden;
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        transition: box-shadow 0.24s ease;
    }

    .security-card:hover {
        box-shadow:
            0 20px 38px -12px rgba(30, 27, 75, 0.18),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
    }

    .security-card .card-header {
        display: flex;
        align-items: center;
        padding: 18px 24px;
        background: linear-gradient(110deg, #ffffff, #f8faff);
        border-bottom: 1px solid var(--sc-border);
    }

    .security-card .card-body {
        padding: 24px;
    }

    .security-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        color: #fff;
        font-size: 16px;
        margin-right: 14px;
        box-shadow:
            0 8px 16px -6px rgba(124, 58, 237, 0.48),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .security-card-title {
        font-family: 'Manrope', sans-serif;
        color: var(--sc-ink);
        font-size: 16px;
        font-weight: 800;
        margin: 0 0 3px;
    }

    .security-card-subtitle {
        color: var(--sc-muted);
        font-size: 12px;
        font-weight: 500;
        margin: 0;
    }

    /* =====================================
       STATUS BADGES
    ===================================== */
    .security-status {
        display: inline-flex;
        align-items: center;
        font-size: 11px;
        padding: 7px 14px;
        border-radius: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .status-enabled {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }

    .status-disabled {
        background: #fef3c7;
        color: #b45309;
        border: 1px solid #fde68a;
    }

    /* =====================================
       SECTION HEADINGS
    ===================================== */
    .security-section-heading {
        display: flex;
        align-items: center;
        font-family: 'Manrope', sans-serif;
        color: var(--sc-ink);
        font-size: 15px;
        font-weight: 800;
        margin: 24px 0 14px;
    }

    .security-section-heading i {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        margin-right: 10px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        color: #fff;
        font-size: 13px;
        box-shadow:
            0 8px 16px -6px rgba(124, 58, 237, 0.48),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    /* =====================================
       QR CODE & SECRET BOX
    ===================================== */
    .qr-wrapper {
        display: inline-block;
        padding: 16px;
        background: #fff;
        border: 1px solid var(--sc-border);
        border-radius: 18px;
        margin: 12px 0 16px;
        box-shadow: 0 10px 24px -10px rgba(30, 27, 75, 0.14);
    }

    .qr-wrapper img {
        width: 220px;
        height: 220px;
        display: block;
    }

    .secret-box {
        background: #f5f7ff;
        border: 1px dashed #a78bfa;
        padding: 13px 15px;
        border-radius: 12px;
        word-break: break-all;
        font-family: monospace;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 1px;
        color: var(--sc-violet);
    }

    /* =====================================
       RECOVERY CODES
    ===================================== */
    .recovery-panel {
        background: linear-gradient(145deg, #ffffff 0%, #fef3c7 100%);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-left: 4px solid var(--sc-amber);
        border-radius: 18px;
        padding: 20px;
        box-shadow: 0 10px 24px -12px rgba(30, 27, 75, 0.12);
    }

    .recovery-code {
        display: block;
        padding: 10px 12px;
        background: #fff;
        border: 1px solid var(--sc-border);
        border-radius: 10px;
        font-family: monospace;
        font-size: 13.5px;
        font-weight: 700;
        text-align: center;
        letter-spacing: 1px;
        color: var(--sc-ink);
        box-shadow: 0 4px 10px -6px rgba(30, 27, 75, 0.08);
    }

    /* =====================================
       FORM CONTROLS
    ===================================== */
    .security-page .form-control {
        height: 43px;
        border-radius: 12px;
        border: 1px solid var(--sc-border);
        background: #fff;
        color: var(--sc-ink);
        font-size: 12.5px;
        font-weight: 600;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
        transition: all 0.2s ease;
    }

    .security-page .form-control:hover {
        border-color: #c7d2fe;
    }

    .security-page .form-control:focus {
        border-color: var(--sc-violet);
        background: #fff;
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
        outline: none;
    }

    .security-page label {
        display: block;
        color: var(--sc-ink);
        font-size: 11.5px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .otp-field {
        max-width: 260px;
        letter-spacing: 6px;
        font-size: 20px !important;
        font-weight: 800 !important;
        text-align: center;
    }

    /* =====================================
       BUTTONS
    ===================================== */
    .security-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 42px;
        border-radius: 13px;
        padding: 10px 20px;
        font-size: 12px;
        font-weight: 800;
        transition: all 0.22s ease;
        cursor: pointer;
    }

    .security-btn:hover {
        transform: translateY(-2px);
    }

    .btn-security-primary {
        color: #fff !important;
        border: 1px solid rgba(255, 255, 255, 0.28);
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    }

    .btn-security-primary:hover {
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .btn-security-success {
        color: #fff !important;
        border: 1px solid rgba(255, 255, 255, 0.28);
        background: linear-gradient(135deg, #10b981, #059669);
        box-shadow:
            0 10px 20px -6px rgba(16, 185, 129, 0.48),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    }

    .btn-security-danger {
        color: #fff !important;
        border: 1px solid rgba(255, 255, 255, 0.28);
        background: linear-gradient(135deg, #ec4899, #db2777);
        box-shadow:
            0 10px 20px -6px rgba(236, 72, 153, 0.48),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    }

    .btn-security-outline {
        color: var(--sc-ink) !important;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid var(--sc-border);
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    }

    .btn-security-outline:hover {
        color: var(--sc-violet) !important;
        background: #eef2ff;
        border-color: #c7d2fe;
    }

    /* =====================================
       ALERTS & ICON ACCENTS
    ===================================== */
    .security-page .alert {
        border-radius: 14px;
        font-size: 12.5px;
        font-weight: 600;
        padding: 13px 16px;
    }

    .security-page .alert-danger {
        background: #fce7f3;
        color: #be185d;
        border: 1px solid #fbcfe8;
        border-left: 4px solid var(--sc-magenta);
        box-shadow: 0 8px 20px -12px rgba(190, 24, 93, 0.25);
    }

    .security-info-box {
        background: #f5f7ff;
        border: 1px solid #ddd6fe !important;
        border-left: 4px solid var(--sc-violet) !important;
        color: var(--sc-ink);
    }

    .security-info-box i {
        color: var(--sc-violet);
    }

    .security-success-box {
        background: #d1fae5;
        border: 1px solid #a7f3d0 !important;
        border-left: 4px solid var(--sc-emerald) !important;
        color: #065f46;
    }

    .security-warning-box {
        background: #fef3c7;
        border: 1px solid #fde68a !important;
        border-left: 4px solid var(--sc-amber) !important;
        color: #b45309;
    }

    .security-danger-header {
        background: linear-gradient(110deg, #ffffff, #fce7f3) !important;
    }

    .security-danger-icon {
        background: linear-gradient(145deg, #ec4899, #db2777);
        box-shadow: 0 8px 16px -6px rgba(236, 72, 153, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .security-amber-icon {
        background: linear-gradient(145deg, #f59e0b, #d97706);
        box-shadow: 0 8px 16px -6px rgba(245, 158, 11, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .security-purple-icon {
        background: linear-gradient(145deg, #7c3aed, #6d28d9);
        box-shadow: 0 8px 16px -6px rgba(124, 58, 237, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    @media(max-width: 767.98px) {
        .security-page {
            padding: 10px 0 25px;
        }

        .security-banner {
            padding: 21px 18px;
            border-radius: 20px;
        }

        .security-banner h3 {
            font-size: 20px;
        }

        .security-banner-icon {
            width: 44px;
            height: 44px;
            min-width: 44px;
            border-radius: 13px;
            font-size: 17px;
            margin-right: 12px;
        }

        .security-card {
            border-radius: 20px;
        }

        .security-card .card-header {
            padding: 16px;
        }

        .security-card .card-body {
            padding: 18px 16px;
        }

        .qr-wrapper img {
            width: 190px;
            height: 190px;
        }

        .security-card .ml-auto {
            margin-left: 0 !important;
        }
    }
</style>

<div class="security-page">

    {{-- PAGE BANNER --}}
    <div class="security-banner">
        <div class="security-banner-content">
            <div class="security-banner-icon">
                <i class="fas fa-shield-alt"></i>
            </div>

            <div>
                <div class="security-eyebrow">
                    <i class="fas fa-shield-alt mr-1"></i>
                    SECURITY &amp; ACCESS STUDIO
                </div>
                <h3>Account Security &amp; Protection</h3>
                <p>
                    Protect your ZapPaintPro account with two-factor authentication
                    and secure recovery options.
                </p>
            </div>
        </div>
    </div>

    {{-- ERROR MESSAGE --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>
                <i class="fas fa-exclamation-triangle mr-1"></i>
                Please correct the following errors:
            </strong>

            <ul class="mb-0 pl-3 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- RECOVERY CODES --}}
    @if(session()->has('recovery_codes'))
        <div class="card security-card">
            <div class="card-header">
                <div class="security-icon security-amber-icon">
                    <i class="fas fa-key"></i>
                </div>

                <div>
                    <h5 class="security-card-title">
                        Save Your Recovery Codes
                    </h5>
                    <p class="security-card-subtitle">
                        Keep these codes safe for emergency account access.
                    </p>
                </div>
            </div>

            <div class="card-body">
                <div class="recovery-panel">

                    <div class="alert security-warning-box mb-3">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        These codes are displayed only once. Save them in a secure
                        place. Each code can be used only one time.
                    </div>

                    <div class="row">
                        @foreach(session('recovery_codes') as $code)
                            <div class="col-md-4 col-sm-6 mb-2">
                                <span class="recovery-code">{{ $code }}</span>
                            </div>
                        @endforeach
                    </div>

                    <button type="button"
                            class="btn security-btn btn-security-outline mt-3"
                            onclick="copyRecoveryCodes()">
                        <i class="fas fa-copy mr-1"></i>
                        Copy Recovery Codes
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- MAIN SECURITY STATUS --}}
    <div class="card security-card">

        <div class="card-header flex-wrap">

            <div class="security-icon">
                <i class="fas fa-shield-alt"></i>
            </div>

            <div>
                <h5 class="security-card-title">
                    Two-Factor Authentication
                </h5>
                <p class="security-card-subtitle">
                    Add an extra layer of protection to your account.
                </p>
            </div>

            <div class="ml-auto mt-2 mt-md-0">
                @if($user->two_factor_enabled)
                    <span class="security-status status-enabled">
                        <i class="fas fa-check-circle mr-1"></i>
                        Enabled
                    </span>
                @else
                    <span class="security-status status-disabled">
                        <i class="fas fa-times-circle mr-1"></i>
                        Disabled
                    </span>
                @endif
            </div>

        </div>

        <div class="card-body">

            @if($user->two_factor_enabled)

                <div class="alert security-success-box">
                    <i class="fas fa-lock mr-2"></i>
                    Your account is protected with two-factor authentication.
                </div>

                <p class="mb-0" style="color:var(--sc-muted); font-size:12.5px; font-weight:500;">
                    You will need your authenticator app code whenever you log in.
                    Keep your recovery codes in a safe location.
                </p>

            @else

                <div class="alert security-info-box">
                    <i class="fas fa-info-circle mr-2"></i>
                    Two-factor authentication is currently disabled. Enable it
                    to require an additional verification code during login.
                </div>

                @if(!$setupSecret)

                    <form action="{{ route('two-factor.setup') }}" method="POST">
                        @csrf

                        <button type="submit"
                                class="btn security-btn btn-security-primary">
                            <i class="fas fa-shield-alt mr-2"></i>
                            Set Up Two-Factor Authentication
                        </button>
                    </form>

                @else

                    <div class="row">

                        {{-- STEP 1 --}}
                        <div class="col-lg-6 mb-4 mb-lg-0">

                            <div class="security-section-heading mt-0">
                                <i class="fas fa-qrcode"></i>
                                Step 1: Scan QR Code
                            </div>

                            <p class="small" style="color:var(--sc-muted); font-weight:500;">
                                Open Google Authenticator or another compatible
                                authenticator app and scan this QR code.
                            </p>

                            <div class="text-center">
                                <div class="qr-wrapper">
                                    <img src="{{ $qrCode }}"
                                         alt="Authenticator QR Code">
                                </div>
                            </div>

                            <p class="small mb-2" style="color:var(--sc-muted); font-weight:500;">
                                Can't scan the QR code? Enter this setup key manually:
                            </p>

                            <div class="secret-box mb-3">
                                {{ $setupSecret }}
                            </div>

                            <div class="alert security-info-box mb-0">
                                <i class="fas fa-info-circle mr-1"></i>
                                Do not share this setup key with anyone.
                            </div>

                        </div>

                        {{-- STEP 2 --}}
                        <div class="col-lg-6">

                            <div class="security-section-heading mt-0">
                                <i class="fas fa-mobile-alt"></i>
                                Step 2: Verify Authenticator
                            </div>

                            <p class="small" style="color:var(--sc-muted); font-weight:500;">
                                Enter the current 6-digit code shown in your
                                authenticator app to complete setup.
                            </p>

                            <form action="{{ route('two-factor.confirm') }}"
                                  method="POST">
                                @csrf

                                <div class="form-group">
                                    <label>
                                        6-Digit Verification Code
                                    </label>

                                    <input type="text"
                                           name="code"
                                           class="form-control otp-field"
                                           placeholder="000000"
                                           inputmode="numeric"
                                           pattern="[0-9]{6}"
                                           maxlength="6"
                                           autocomplete="one-time-code"
                                           required>
                                </div>

                                <button type="submit"
                                        class="btn security-btn btn-security-success">
                                    <i class="fas fa-check mr-2"></i>
                                    Verify &amp; Enable
                                </button>
                            </form>

                        </div>

                    </div>

                @endif

            @endif

        </div>
    </div>

    {{-- ENABLED ACCOUNT MANAGEMENT --}}
    @if($user->two_factor_enabled)

        {{-- RECOVERY CODE MANAGEMENT --}}
        <div class="card security-card">

            <div class="card-header">
                <div class="security-icon security-purple-icon">
                    <i class="fas fa-key"></i>
                </div>

                <div>
                    <h5 class="security-card-title">
                        Recovery Codes
                    </h5>
                    <p class="security-card-subtitle">
                        Manage your backup login verification codes.
                    </p>
                </div>
            </div>

            <div class="card-body">

                <p class="small mb-4" style="color:var(--sc-muted); font-weight:500;">
                    Recovery codes can be used if you lose access to your
                    authenticator app. Generating new codes replaces all
                    previously generated recovery codes.
                </p>

                <form action="{{ route('two-factor.recovery-codes') }}"
                      method="POST">
                    @csrf

                    <div class="form-row">

                        <div class="form-group col-md-4">
                            <label>Account Password</label>

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   autocomplete="current-password"
                                   required>
                        </div>

                        <div class="form-group col-md-4">
                            <label>Current Authenticator Code</label>

                            <input type="text"
                                   name="code"
                                   class="form-control"
                                   placeholder="6-digit code"
                                   inputmode="numeric"
                                   pattern="[0-9]{6}"
                                   maxlength="6"
                                   required>
                        </div>

                        <div class="form-group col-md-4 d-flex align-items-end">
                            <button type="submit"
                                    class="btn security-btn btn-security-outline"
                                    onclick="return confirm('Generate new recovery codes? All old codes will stop working.')">
                                <i class="fas fa-sync-alt mr-2"></i>
                                Regenerate Codes
                            </button>
                        </div>

                    </div>
                </form>

            </div>
        </div>

        {{-- DISABLE TWO FACTOR --}}
        <div class="card security-card">

            <div class="card-header security-danger-header">
                <div class="security-icon security-danger-icon">
                    <i class="fas fa-lock-open"></i>
                </div>

                <div>
                    <h5 class="security-card-title" style="color:#be185d;">
                        Disable Two-Factor Authentication
                    </h5>
                    <p class="security-card-subtitle">
                        Remove additional login verification from your account.
                    </p>
                </div>
            </div>

            <div class="card-body">

                <div class="alert security-warning-box">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Disabling this feature will remove the extra login
                    verification from your account.
                </div>

                <form action="{{ route('two-factor.disable') }}"
                      method="POST">
                    @csrf

                    <div class="form-row">

                        <div class="form-group col-md-4">
                            <label>Account Password</label>

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   autocomplete="current-password"
                                   required>
                        </div>

                        <div class="form-group col-md-4">
                            <label>Current Authenticator Code</label>

                            <input type="text"
                                   name="code"
                                   class="form-control"
                                   placeholder="6-digit code"
                                   inputmode="numeric"
                                   pattern="[0-9]{6}"
                                   maxlength="6"
                                   required>
                        </div>

                        <div class="form-group col-md-4 d-flex align-items-end">
                            <button type="submit"
                                    class="btn security-btn btn-security-danger"
                                    onclick="return confirm('Are you sure you want to disable two-factor authentication?')">
                                <i class="fas fa-times mr-2"></i>
                                Disable 2FA
                            </button>
                        </div>

                    </div>
                </form>

            </div>
        </div>

    @endif

</div>

@endsection

@push('scripts')
<script>
    function copyRecoveryCodes() {
        const codes = @json(session('recovery_codes', []));
        const text = codes.join('\n');

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(function () {
                alert('Recovery codes copied successfully.');
            }).catch(function () {
                alert('Unable to copy codes. Please copy them manually.');
            });
        } else {
            const textarea = document.createElement('textarea');
            textarea.value = text;
            document.body.appendChild(textarea);
            textarea.select();

            try {
                document.execCommand('copy');
                alert('Recovery codes copied successfully.');
            } catch (error) {
                alert('Unable to copy codes. Please copy them manually.');
            }

            document.body.removeChild(textarea);
        }
    }
</script>
@endpush