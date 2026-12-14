
@extends('superadmin.layouts.app')

@section('title', 'System Settings')

@section('content')

<style>
    .sa-settings {
        padding-bottom: 35px;
        color: #334155;
        font-family: 'Inter', sans-serif;
    }

    .sa-settings-hero {
        background: linear-gradient(115deg, #082F52 0%, #075B83 65%, #0B7894 100%);
        border-radius: 15px;
        padding: 27px 30px;
        color: #fff;
        position: relative;
        overflow: hidden;
        margin-bottom: 22px;
        box-shadow: 0 8px 22px rgba(8, 47, 82, .15);
    }

    .sa-settings-hero:before,
    .sa-settings-hero:after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.055);
        pointer-events: none;
    }

    .sa-settings-hero:before {
        width: 230px;
        height: 230px;
        right: -55px;
        top: -125px;
    }

    .sa-settings-hero:after {
        width: 160px;
        height: 160px;
        right: 115px;
        bottom: -115px;
    }

    .sa-settings-hero-content {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }

    .sa-settings-hero h3 {
        font-size: 23px;
        font-weight: 800;
        margin: 0 0 7px;
        color: #fff;
    }

    .sa-settings-hero p {
        margin: 0;
        color: rgba(255,255,255,.78);
        font-size: 13px;
    }

    .sa-settings-hero-icon {
        width: 62px;
        height: 62px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
        color: #fff;
        background: rgba(255,255,255,.13);
        border: 1px solid rgba(255,255,255,.16);
    }

    /* Tabs Navigation */
    .sa-tabs-wrapper {
        background: #fff;
        border: 1px solid #e7edf3;
        border-radius: 12px;
        padding: 9px;
        margin-bottom: 22px;
        box-shadow: 0 3px 13px rgba(15,43,70,.04);
    }

    .sa-settings-tabs {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        border: 0;
    }

    .sa-settings-tabs .nav-item {
        flex: 1;
        min-width: 145px;
    }

    .sa-settings-tabs .nav-link {
        display: flex;
        align-items: center;
        gap: 11px;
        border: 1px solid transparent;
        border-radius: 9px;
        padding: 12px 14px;
        color: #64748b;
        background: #fff;
        transition: all .2s ease;
        min-height: 65px;
    }

    .sa-settings-tabs .nav-link:hover {
        background: #f5f9fc;
        border-color: #e5edf4;
        color: #075B83;
    }

    .sa-settings-tabs .nav-link.active {
        color: #075B83;
        background: #eaf5fa;
        border-color: #cfe8f2;
        box-shadow: inset 0 0 0 1px rgba(7,91,131,.03);
    }

    .sa-tab-icon {
        width: 39px;
        height: 39px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .sa-tab-icon.general {
        color: #08769a;
        background: #e5f5fb;
    }

    .sa-tab-icon.login {
        color: #d97706;
        background: #fff3e5;
    }

    .sa-tab-icon.password {
        color: #16865a;
        background: #e8f8f0;
    }

    .sa-tab-icon.security {
        color: #7456c8;
        background: #f1edff;
    }

    .sa-tab-text {
        min-width: 0;
    }

    .sa-tab-text strong {
        display: block;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 3px;
        color: inherit;
    }

    .sa-tab-text small {
        display: block;
        font-size: 10px;
        color: #929eab;
        white-space: normal;
    }

    /* Settings Cards */
    .sa-settings-card {
        background: #fff;
        border: 1px solid #e7edf3;
        border-radius: 13px;
        margin-bottom: 23px;
        box-shadow: 0 4px 16px rgba(15,43,70,.045);
        overflow: hidden;
    }

    .sa-settings-card-header {
        padding: 19px 21px;
        display: flex;
        align-items: center;
        gap: 13px;
        border-bottom: 1px solid #edf1f5;
    }

    .sa-section-icon {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .sa-section-icon.general {
        color: #08769a;
        background: #e5f5fb;
    }

    .sa-section-icon.login {
        color: #d97706;
        background: #fff3e5;
    }

    .sa-section-icon.password {
        color: #16865a;
        background: #e8f8f0;
    }

    .sa-section-icon.security {
        color: #7456c8;
        background: #f1edff;
    }

    .sa-settings-card-header h5 {
        color: #17324d;
        font-size: 15px;
        font-weight: 800;
        margin: 0 0 4px;
    }

    .sa-settings-card-header p {
        color: #8996a5;
        font-size: 11px;
        margin: 0;
        line-height: 1.5;
    }

    .sa-section-number {
        margin-left: auto;
        color: #a2adba;
        font-size: 12px;
        font-weight: 800;
    }

    .sa-settings-card-body {
        padding: 21px;
    }

    /* Form Controls */
    .sa-settings .form-group {
        margin-bottom: 17px;
    }

    .sa-settings label.field-label {
        display: block;
        color: #40546a;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .sa-settings .form-control {
        height: 41px;
        border: 1px solid #dfe6ed;
        border-radius: 7px;
        font-size: 12px;
        color: #34495e;
        box-shadow: none;
        background-color: #fff;
    }

    .sa-settings textarea.form-control {
        height: auto;
        min-height: 78px;
        resize: vertical;
    }

    .sa-settings .form-control:focus {
        border-color: #1677F2;
        box-shadow: 0 0 0 3px rgba(22,119,242,.08);
    }

    .sa-settings .form-control::placeholder {
        color: #a7b1bd;
    }

    .sa-field-help {
        color: #94a0ad;
        font-size: 10px;
        margin-top: 5px;
        line-height: 1.5;
    }

    .sa-settings-divider {
        border-top: 1px solid #edf1f5;
        margin: 17px 0;
    }

    .sa-settings-subtitle {
        color: #075B83;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .55px;
        margin: 0 0 15px;
    }

    /* Toggle Rows */
    .sa-toggle-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #f0f3f6;
    }

    .sa-toggle-row:last-child {
        border-bottom: 0;
    }

    .sa-toggle-title {
        color: #34495e;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 3px;
    }

    .sa-toggle-description {
        color: #929eab;
        font-size: 10px;
        margin: 0;
        line-height: 1.5;
    }

    .sa-switch {
        position: relative;
        display: inline-block;
        width: 42px;
        height: 23px;
        margin: 0;
        flex-shrink: 0;
    }

    .sa-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .sa-switch-slider {
        position: absolute;
        inset: 0;
        background: #cbd5e1;
        border-radius: 30px;
        cursor: pointer;
        transition: .2s;
    }

    .sa-switch-slider:before {
        content: "";
        position: absolute;
        width: 17px;
        height: 17px;
        left: 3px;
        bottom: 3px;
        background: #fff;
        border-radius: 50%;
        transition: .2s;
        box-shadow: 0 1px 3px rgba(0,0,0,.15);
    }

    .sa-switch input:checked + .sa-switch-slider {
        background: #1677F2;
    }

    .sa-switch input:checked + .sa-switch-slider:before {
        transform: translateX(19px);
    }

    /* Image Upload */
    .sa-upload-box {
        border: 1px dashed #cbd7e3;
        border-radius: 9px;
        padding: 13px;
        background: #f9fbfd;
    }

    .sa-upload-box img {
        max-width: 135px;
        max-height: 60px;
        object-fit: contain;
        display: block;
        margin-bottom: 10px;
    }

    .sa-upload-box img.favicon {
        width: 42px;
        height: 42px;
    }

    .sa-upload-box input {
        font-size: 11px;
        width: 100%;
    }

    /* Footer */
    .sa-settings-footer {
        border-top: 1px solid #edf1f5;
        margin-top: 17px;
        padding-top: 17px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .sa-save-note {
        color: #9aa5b1;
        font-size: 10px;
    }

    .sa-save-btn {
        border: 0;
        background: #075B83;
        color: #fff;
        border-radius: 7px;
        padding: 10px 17px;
        font-size: 11px;
        font-weight: 700;
        transition: .2s;
        white-space: nowrap;
    }

    .sa-save-btn:hover {
        background: #082F52;
        color: #fff;
        box-shadow: 0 4px 10px rgba(8,47,82,.17);
        transform: translateY(-1px);
    }

    .sa-save-btn i {
        margin-right: 5px;
    }

    .sa-settings-alert {
        border-radius: 9px;
        font-size: 12px;
        margin-bottom: 20px;
    }

    .sa-info-box {
        background: #f0f7ff;
        border: 1px solid #dcecff;
        color: #42617f;
        padding: 12px 14px;
        border-radius: 8px;
        font-size: 11px;
        line-height: 1.6;
    }

    .sa-info-box i {
        color: #1677F2;
        margin-right: 5px;
    }

    /* Tab Content */
    .sa-tab-pane {
        display: none;
        animation: saFadeIn .25s ease;
    }

    .sa-tab-pane.active {
        display: block;
    }

    @keyframes saFadeIn {
        from {
            opacity: 0;
            transform: translateY(5px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media(max-width: 767px) {
        .sa-settings-hero {
            padding: 21px;
        }

        .sa-settings-hero h3 {
            font-size: 20px;
        }

        .sa-settings-card-body {
            padding: 16px;
        }

        .sa-settings-card-header {
            padding: 16px;
        }

        .sa-save-note {
            display: none;
        }

        .sa-settings-footer {
            justify-content: flex-end;
        }

        .sa-settings-tabs .nav-item {
            flex: 1 1 calc(50% - 8px);
            min-width: 130px;
        }

        .sa-settings-tabs .nav-link {
            padding: 10px;
        }

        .sa-tab-text small {
            font-size: 9px;
        }
    }

    @media(max-width: 420px) {
        .sa-settings-tabs .nav-item {
            flex: 1 1 100%;
        }
    }
</style>

<div class="sa-settings">

    {{-- PAGE HEADER --}}
    <div class="sa-settings-hero">
        <div class="sa-settings-hero-content">
            <div>
                <h3><i class="fas fa-cog mr-2"></i> System Settings</h3>
                <p>Manage your platform configuration, authentication and security policies.</p>
            </div>

            <div class="sa-settings-hero-icon">
                <i class="fas fa-sliders-h"></i>
            </div>
        </div>
    </div>

    {{-- SUCCESS / ERROR MESSAGES --}}
    @if(session('success'))
        <div class="alert alert-success sa-settings-alert">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger sa-settings-alert">
            <strong>
                <i class="fas fa-exclamation-circle mr-2"></i>
                Please correct the following errors:
            </strong>

            <ul class="mb-0 mt-2 pl-4">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- SETTINGS TABS --}}
    <div class="sa-tabs-wrapper">
        <ul class="nav nav-tabs sa-settings-tabs" id="saSettingsTabs">

            <li class="nav-item">
                <a href="#general-settings"
                   class="nav-link sa-tab-link"
                   data-tab="general-settings">

                    <span class="sa-tab-icon general">
                        <i class="fas fa-globe"></i>
                    </span>

                    <span class="sa-tab-text">
                        <strong>General Settings</strong>
                        <small>Platform & Branding</small>
                    </span>
                </a>
            </li>

            <li class="nav-item">
                <a href="#login-settings"
                   class="nav-link sa-tab-link"
                   data-tab="login-settings">

                    <span class="sa-tab-icon login">
                        <i class="fas fa-user-lock"></i>
                    </span>

                    <span class="sa-tab-text">
                        <strong>Login Attempts</strong>
                        <small>Login Protection</small>
                    </span>
                </a>
            </li>

            <li class="nav-item">
                <a href="#password-settings"
                   class="nav-link sa-tab-link"
                   data-tab="password-settings">

                    <span class="sa-tab-icon password">
                        <i class="fas fa-key"></i>
                    </span>

                    <span class="sa-tab-text">
                        <strong>Password Policy</strong>
                        <small>Password Security</small>
                    </span>
                </a>
            </li>

            <li class="nav-item">
                <a href="#two-factor-settings"
                   class="nav-link sa-tab-link"
                   data-tab="two-factor-settings">

                    <span class="sa-tab-icon security">
                        <i class="fas fa-shield-alt"></i>
                    </span>

                    <span class="sa-tab-text">
                        <strong>Two-Factor Security</strong>
                        <small>2FA & OTP Settings</small>
                    </span>
                </a>
            </li>

        </ul>
    </div>

    {{-- TAB 1: GENERAL SETTINGS --}}
    <div class="sa-tab-pane" id="general-settings">

        <div class="sa-settings-card">

            <div class="sa-settings-card-header">
                <div class="sa-section-icon general">
                    <i class="fas fa-globe"></i>
                </div>

                <div>
                    <h5>General Settings</h5>
                    <p>Platform identity, company details, branding and regional preferences.</p>
                </div>

                <span class="sa-section-number">01</span>
            </div>

            <div class="sa-settings-card-body">

                <form method="POST"
                      action="{{ route('superadmin.settings.general.update') }}"
                      enctype="multipart/form-data">

                    @csrf

                    <h6 class="sa-settings-subtitle">Platform Information</h6>

                    <div class="row">

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="field-label">Platform Name *</label>

                                <input type="text"
                                       name="platform_name"
                                       class="form-control"
                                       value="{{ old('platform_name', $settings['platform_name'] ?? 'ZapPaintPro') }}"
                                       placeholder="Enter platform name"
                                       required>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="field-label">Company Name</label>

                                <input type="text"
                                       name="company_name"
                                       class="form-control"
                                       value="{{ old('company_name', $settings['company_name'] ?? '') }}"
                                       placeholder="Enter company name">
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="field-label">Contact Email</label>

                                <input type="email"
                                       name="contact_email"
                                       class="form-control"
                                       value="{{ old('contact_email', $settings['contact_email'] ?? '') }}"
                                       placeholder="support@example.com">
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="field-label">Contact Phone</label>

                                <input type="text"
                                       name="contact_phone"
                                       class="form-control"
                                       value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}"
                                       placeholder="Enter contact number">
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="field-label">Website URL</label>

                                <input type="url"
                                       name="website_url"
                                       class="form-control"
                                       value="{{ old('website_url', $settings['website_url'] ?? '') }}"
                                       placeholder="https://example.com">
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="field-label">Company Address</label>

                                <textarea name="company_address"
                                          class="form-control"
                                          rows="2"
                                          placeholder="Enter company address">{{ old('company_address', $settings['company_address'] ?? '') }}</textarea>
                            </div>
                        </div>

                    </div>

                    <div class="sa-settings-divider"></div>

                    <h6 class="sa-settings-subtitle">Branding & Identity</h6>

                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="field-label">Platform Logo</label>

                                <div class="sa-upload-box">

                                    @if(!empty($settings['platform_logo']))
                                        <img src="{{ asset('storage/' . $settings['platform_logo']) }}"
                                             alt="Platform Logo">
                                    @endif

                                    <input type="file"
                                           name="platform_logo"
                                           accept=".jpg,.jpeg,.png,.webp">

                                    <div class="sa-field-help">
                                        JPG, PNG or WEBP. Maximum size 2 MB.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="field-label">Platform Favicon</label>

                                <div class="sa-upload-box">

                                    @if(!empty($settings['platform_favicon']))
                                        <img src="{{ asset('storage/' . $settings['platform_favicon']) }}"
                                             class="favicon"
                                             alt="Platform Favicon">
                                    @endif

                                    <input type="file"
                                           name="platform_favicon"
                                           accept=".ico,.png,.jpg,.jpeg">

                                    <div class="sa-field-help">
                                        ICO, PNG or JPG. Maximum size 1 MB.
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="sa-settings-divider"></div>

                    <h6 class="sa-settings-subtitle">Regional Preferences</h6>

                    <div class="row">

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="field-label">Default Language *</label>

                                <select name="default_language"
                                        class="form-control"
                                        required>

                                    @foreach($languages as $code => $language)
                                        <option value="{{ $code }}"
                                            {{ old('default_language', $settings['default_language'] ?? 'en') == $code ? 'selected' : '' }}>
                                            {{ $language }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="field-label">Default Currency *</label>

                                <select name="default_currency"
                                        class="form-control"
                                        required>

                                    @foreach($currencies as $code => $currency)
                                        <option value="{{ $code }}"
                                            {{ old('default_currency', $settings['default_currency'] ?? 'INR') == $code ? 'selected' : '' }}>
                                            {{ $currency }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="field-label">Timezone *</label>

                                <select name="timezone"
                                        class="form-control"
                                        required>

                                    @foreach($timezones as $timezone)
                                        <option value="{{ $timezone }}"
                                            {{ old('timezone', $settings['timezone'] ?? 'Asia/Kolkata') == $timezone ? 'selected' : '' }}>
                                            {{ $timezone }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="field-label">Date Format *</label>

                                <select name="date_format"
                                        class="form-control"
                                        required>

                                    @foreach($dateFormats as $format => $label)
                                        <option value="{{ $format }}"
                                            {{ old('date_format', $settings['date_format'] ?? 'd-m-Y') == $format ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="field-label">Time Format *</label>

                                <select name="time_format"
                                        class="form-control"
                                        required>

                                    @foreach($timeFormats as $format => $label)
                                        <option value="{{ $format }}"
                                            {{ old('time_format', $settings['time_format'] ?? 'h:i A') == $format ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="sa-settings-footer">
                        <span class="sa-save-note">
                            Changes apply to platform configuration.
                        </span>

                        <button type="submit" class="sa-save-btn">
                            <i class="fas fa-save"></i>
                            Save General Settings
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>

    {{-- TAB 2: LOGIN ATTEMPTS --}}
    <div class="sa-tab-pane" id="login-settings">

        <div class="sa-settings-card">

            <div class="sa-settings-card-header">
                <div class="sa-section-icon login">
                    <i class="fas fa-user-lock"></i>
                </div>

                <div>
                    <h5>Login Attempts Settings</h5>
                    <p>Control failed login attempts, tracking and account lockout.</p>
                </div>

                <span class="sa-section-number">02</span>
            </div>

            <div class="sa-settings-card-body">

                <form method="POST"
                      action="{{ route('superadmin.settings.login-attempts.update') }}">

                    @csrf

                    <div class="row">

                        <div class="col-lg-6">

                            <h6 class="sa-settings-subtitle">Login Protection</h6>

                            <div class="sa-toggle-row">
                                <div>
                                    <div class="sa-toggle-title">Login Attempt Limit</div>
                                    <p class="sa-toggle-description">
                                        Enable automatic lockout after failed attempts.
                                    </p>
                                </div>

                                <label class="sa-switch">
                                    <input type="checkbox"
                                           name="login_attempt_limit_enabled"
                                           value="1"
                                           {{ old('login_attempt_limit_enabled', $settings['login_attempt_limit_enabled'] ?? true) ? 'checked' : '' }}>
                                    <span class="sa-switch-slider"></span>
                                </label>
                            </div>

                            <div class="sa-toggle-row">
                                <div>
                                    <div class="sa-toggle-title">Failed Login Tracking</div>
                                    <p class="sa-toggle-description">
                                        Store failed login and OTP attempts in audit logs.
                                    </p>
                                </div>

                                <label class="sa-switch">
                                    <input type="checkbox"
                                           name="failed_login_tracking_enabled"
                                           value="1"
                                           {{ old('failed_login_tracking_enabled', $settings['failed_login_tracking_enabled'] ?? true) ? 'checked' : '' }}>
                                    <span class="sa-switch-slider"></span>
                                </label>
                            </div>

                        </div>

                        <div class="col-lg-6">

                            <h6 class="sa-settings-subtitle">Attempt Configuration</h6>

                            <div class="form-group">
                                <label class="field-label">Maximum Login Attempts *</label>

                                <input type="number"
                                       name="max_login_attempts"
                                       class="form-control"
                                       min="1"
                                       max="20"
                                       value="{{ old('max_login_attempts', $settings['max_login_attempts'] ?? 3) }}"
                                       required>

                                <div class="sa-field-help">
                                    Maximum failed attempts allowed before account lockout.
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="field-label">Account Lockout Duration (Seconds) *</label>

                                <input type="number"
                                       name="lockout_duration_seconds"
                                       class="form-control"
                                       min="10"
                                       max="3600"
                                       value="{{ old('lockout_duration_seconds', $settings['lockout_duration_seconds'] ?? 30) }}"
                                       required>

                                <div class="sa-field-help">
                                    Account will remain locked for the configured number of seconds after maximum failed attempts.
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="field-label">Login Attempt Reset Time (Minutes) *</label>

                                <input type="number"
                                       name="login_attempt_reset_minutes"
                                       class="form-control"
                                       min="1"
                                       max="1440"
                                       value="{{ old('login_attempt_reset_minutes', $settings['login_attempt_reset_minutes'] ?? 15) }}"
                                       required>

                                <div class="sa-field-help">
                                    Time window used to count failed login attempts.
                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="sa-info-box mt-3">
                        <i class="fas fa-info-circle"></i>
                        These settings are intended for Super Admin login protection.
                        Default security policy: 3 failed attempts followed by a 30-second lockout.
                    </div>

                    <div class="sa-settings-footer">
                        <span class="sa-save-note">
                            Super Admin login protection.
                        </span>

                        <button type="submit" class="sa-save-btn">
                            <i class="fas fa-save"></i>
                            Save Login Settings
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>

    {{-- TAB 3: PASSWORD POLICY --}}
    <div class="sa-tab-pane" id="password-settings">

        {{-- PASSWORD POLICY SETTINGS --}}
        <div class="sa-settings-card">

            <div class="sa-settings-card-header">
                <div class="sa-section-icon password">
                    <i class="fas fa-key"></i>
                </div>

                <div>
                    <h5>Password Policy</h5>
                    <p>Configure password complexity, expiry and reuse restrictions.</p>
                </div>

                <span class="sa-section-number">03</span>
            </div>

            <div class="sa-settings-card-body">

                <form method="POST"
                      action="{{ route('superadmin.settings.password.update') }}">

                    @csrf

                    <div class="row">

                        <div class="col-lg-6">

                            <h6 class="sa-settings-subtitle">Password Configuration</h6>

                            <div class="form-group">
                                <label class="field-label">Minimum Password Length *</label>

                                <input type="number"
                                       name="password_min_length"
                                       class="form-control"
                                       min="8"
                                       max="64"
                                       value="{{ old('password_min_length', $settings['password_min_length'] ?? 8) }}"
                                       required>
                            </div>

                            <div class="form-group">
                                <label class="field-label">Password Expiry (Days) *</label>

                                <input type="number"
                                       name="password_expiry_days"
                                       class="form-control"
                                       min="0"
                                       max="365"
                                       value="{{ old('password_expiry_days', $settings['password_expiry_days'] ?? 0) }}"
                                       required>

                                <div class="sa-field-help">
                                    Enter 0 to disable password expiry.
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="field-label">Password History Count *</label>

                                <input type="number"
                                       name="password_reuse_limit"
                                       class="form-control"
                                       min="0"
                                       max="20"
                                       value="{{ old('password_reuse_limit', $settings['password_reuse_limit'] ?? 3) }}"
                                       required>

                                <div class="sa-field-help">
                                    Previous passwords that cannot be reused. 0 disables history checks.
                                </div>
                            </div>

                        </div>

                        <div class="col-lg-6">

                            <h6 class="sa-settings-subtitle">Password Requirements</h6>

                            @foreach([
                                'password_require_uppercase' => [
                                    'Uppercase Letters',
                                    'Require at least one A-Z character.'
                                ],
                                'password_require_lowercase' => [
                                    'Lowercase Letters',
                                    'Require at least one a-z character.'
                                ],
                                'password_require_number' => [
                                    'Numbers',
                                    'Require at least one numeric digit.'
                                ],
                                'password_require_special' => [
                                    'Special Characters',
                                    'Require at least one special character.'
                                ],
                            ] as $key => $item)

                                <div class="sa-toggle-row">
                                    <div>
                                        <div class="sa-toggle-title">{{ $item[0] }}</div>
                                        <p class="sa-toggle-description">{{ $item[1] }}</p>
                                    </div>

                                    <label class="sa-switch">
                                        <input type="checkbox"
                                               name="{{ $key }}"
                                               value="1"
                                               {{ old($key, $settings[$key] ?? true) ? 'checked' : '' }}>
                                        <span class="sa-switch-slider"></span>
                                    </label>
                                </div>

                            @endforeach

                            <div class="sa-toggle-row">
                                <div>
                                    <div class="sa-toggle-title">Force Password Change</div>
                                    <p class="sa-toggle-description">
                                        Require Super Admin password change when policy demands it.
                                    </p>
                                </div>

                                <label class="sa-switch">
                                    <input type="checkbox"
                                           name="force_password_change"
                                           value="1"
                                           {{ old('force_password_change', $settings['force_password_change'] ?? false) ? 'checked' : '' }}>
                                    <span class="sa-switch-slider"></span>
                                </label>
                            </div>

                        </div>

                    </div>

                    <div class="sa-info-box mt-3">
                        <i class="fas fa-info-circle"></i>
                        Password policy settings are intended for Super Admin accounts.
                        Enforcement must also be implemented in the Super Admin password update flow.
                    </div>

                    <div class="sa-settings-footer">
                        <span class="sa-save-note">
                            Super Admin password policy.
                        </span>

                        <button type="submit" class="sa-save-btn">
                            <i class="fas fa-save"></i>
                            Save Password Settings
                        </button>
                    </div>

                </form>

            </div>
        </div>

        {{-- CHANGE SUPER ADMIN PASSWORD --}}
        <div class="sa-settings-card">

            <div class="sa-settings-card-header">
                <div class="sa-section-icon password">
                    <i class="fas fa-lock"></i>
                </div>

                <div>
                    <h5>Change Super Admin Password</h5>
                    <p>Update your Super Admin account password securely.</p>
                </div>

                <span class="sa-section-number">SECURE</span>
            </div>

            <div class="sa-settings-card-body">

                <form method="POST"
                      action="{{ route('superadmin.change-password.update') }}">

                    @csrf

                    <h6 class="sa-settings-subtitle">Account Password</h6>

                    <div class="row">

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="field-label">Current Password *</label>

                                <input type="password"
                                       name="current_password"
                                       id="sa_current_password"
                                       class="form-control"
                                       placeholder="Enter current password"
                                       autocomplete="current-password"
                                       required>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="field-label">New Password *</label>

                                <input type="password"
                                       name="new_password"
                                       id="sa_new_password"
                                       class="form-control"
                                       placeholder="Enter new password"
                                       autocomplete="new-password"
                                       required>

                                <div class="sa-field-help">
                                    Minimum {{ $settings['password_min_length'] ?? 8 }} characters.
                                    Follow the password requirements configured above.
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="field-label">Confirm New Password *</label>

                                <input type="password"
                                       name="new_password_confirmation"
                                       id="sa_confirm_password"
                                       class="form-control"
                                       placeholder="Confirm new password"
                                       autocomplete="new-password"
                                       required>
                            </div>
                        </div>

                        <div class="col-lg-6 d-flex align-items-center">
                            <div class="form-group mb-3">

                                <div class="sa-toggle-row" style="border:0;">

                                    <div>
                                        <div class="sa-toggle-title">
                                            Show Passwords
                                        </div>

                                        <p class="sa-toggle-description">
                                            Toggle password visibility.
                                        </p>
                                    </div>

                                    <label class="sa-switch">
                                        <input type="checkbox"
                                               id="sa_show_passwords"
                                               value="1">

                                        <span class="sa-switch-slider"></span>
                                    </label>

                                </div>

                            </div>
                        </div>

                    </div>

                    <div class="sa-info-box mt-2">
                        <i class="fas fa-shield-alt"></i>

                        Your new password must follow the configured Password Policy.
                        Previously used passwords cannot be reused according to the
                        Password History Count.
                    </div>

                    <div class="sa-settings-footer">

                        <span class="sa-save-note">
                            Verify your current password before updating.
                        </span>

                        <button type="submit" class="sa-save-btn">
                            <i class="fas fa-key"></i>
                            Change Password
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>

    {{-- TAB 4: TWO FACTOR AUTHENTICATION --}}
    <div class="sa-tab-pane" id="two-factor-settings">

        <div class="sa-settings-card">

            <div class="sa-settings-card-header">
                <div class="sa-section-icon security">
                    <i class="fas fa-shield-alt"></i>
                </div>

                <div>
                    <h5>Two-Factor Authentication (2FA)</h5>
                    <p>Manage additional verification and trusted device policies for Super Admin accounts.</p>
                </div>

                <span class="sa-section-number">04</span>
            </div>

            <div class="sa-settings-card-body">

                <form method="POST"
                      action="{{ route('superadmin.settings.two-factor.update') }}">

                    @csrf

                    <div class="row">

                        <div class="col-lg-6">

                            <h6 class="sa-settings-subtitle">Authentication Controls</h6>

                            @foreach([
                                'two_factor_enabled' => [
                                    'Enable Two-Factor Authentication',
                                    'Allow Super Admin accounts to use additional login verification.'
                                ],
                                'two_factor_mandatory' => [
                                    'Mandatory 2FA',
                                    'Require every Super Admin account to enroll in 2FA.'
                                ],
                                'google_authenticator_enabled' => [
                                    'Google Authenticator',
                                    'Allow Google Authenticator for generating OTP codes.'
                                ],
                                'otp_verification_enabled' => [
                                    'OTP Verification',
                                    'Require OTP verification during the login process.'
                                ],
                            ] as $key => $item)

                                <div class="sa-toggle-row">
                                    <div>
                                        <div class="sa-toggle-title">{{ $item[0] }}</div>
                                        <p class="sa-toggle-description">{{ $item[1] }}</p>
                                    </div>

                                    <label class="sa-switch">
                                        <input type="checkbox"
                                               name="{{ $key }}"
                                               value="1"
                                               {{ old($key, $settings[$key] ?? false) ? 'checked' : '' }}>
                                        <span class="sa-switch-slider"></span>
                                    </label>
                                </div>

                            @endforeach

                        </div>

                        <div class="col-lg-6">

                            <h6 class="sa-settings-subtitle">Trusted Device Policy</h6>

                            <div class="sa-toggle-row">
                                <div>
                                    <div class="sa-toggle-title">Enable Trusted Devices</div>
                                    <p class="sa-toggle-description">
                                        Allow verified devices to be remembered for a limited period.
                                    </p>
                                </div>

                                <label class="sa-switch">
                                    <input type="checkbox"
                                           name="trusted_device_enabled"
                                           value="1"
                                           {{ old('trusted_device_enabled', $settings['trusted_device_enabled'] ?? false) ? 'checked' : '' }}>
                                    <span class="sa-switch-slider"></span>
                                </label>
                            </div>

                            <div class="form-group mt-4">
                                <label class="field-label">Trusted Device Duration (Days) *</label>

                                <input type="number"
                                       name="trusted_device_days"
                                       class="form-control"
                                       min="1"
                                       max="365"
                                       value="{{ old('trusted_device_days', $settings['trusted_device_days'] ?? 30) }}"
                                       required>

                                <div class="sa-field-help">
                                    Number of days a verified device can remain trusted.
                                </div>
                            </div>

                            <div class="sa-info-box mt-3">
                                <i class="fas fa-info-circle"></i>
                                Mandatory 2FA requires Two-Factor Authentication,
                                Google Authenticator and OTP Verification to be enabled.
                            </div>

                        </div>

                    </div>

                    <div class="sa-settings-footer">
                        <span class="sa-save-note">
                            Additional protection for Super Admin login.
                        </span>

                        <button type="submit" class="sa-save-btn">
                            <i class="fas fa-save"></i>
                            Save 2FA Settings
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>

</div>

{{-- TAB NAVIGATION SCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const tabLinks = document.querySelectorAll('.sa-tab-link');
    const tabPanes = document.querySelectorAll('.sa-tab-pane');

    function activateTab(tabId, updateUrl = true) {

        const targetPane = document.getElementById(tabId);

        if (!targetPane || !targetPane.classList.contains('sa-tab-pane')) {
            tabId = 'general-settings';
        }

        tabLinks.forEach(function (link) {
            link.classList.remove('active');
        });

        tabPanes.forEach(function (pane) {
            pane.classList.remove('active');
        });

        const activeLink = document.querySelector(
            '.sa-tab-link[data-tab="' + tabId + '"]'
        );

        const activePane = document.getElementById(tabId);

        if (activeLink && activePane) {
            activeLink.classList.add('active');
            activePane.classList.add('active');
        }

        if (updateUrl) {
            history.replaceState(null, '', '#' + tabId);
        }
    }

    tabLinks.forEach(function (link) {

        link.addEventListener('click', function (event) {

            event.preventDefault();

            const tabId = this.getAttribute('data-tab');

            activateTab(tabId);
        });

    });

    const initialTab = window.location.hash.replace('#', '');

    const validTabs = [
        'general-settings',
        'login-settings',
        'password-settings',
        'two-factor-settings'
    ];

    if (validTabs.includes(initialTab)) {
        activateTab(initialTab, false);
    } else {
        activateTab('general-settings', false);
    }

    {{-- Open tab containing validation errors --}}
    @if($errors->any())

        const errorFieldNames = @json(array_keys($errors->getMessages()));

        const generalFields = [
            'platform_name',
            'company_name',
            'contact_email',
            'contact_phone',
            'website_url',
            'company_address',
            'platform_logo',
            'platform_favicon',
            'default_language',
            'default_currency',
            'timezone',
            'date_format',
            'time_format'
        ];

        const loginFields = [
            'login_attempt_limit_enabled',
            'failed_login_tracking_enabled',
            'max_login_attempts',
            'lockout_duration_seconds',
            'login_attempt_reset_minutes'
        ];

        const passwordFields = [
            'password_min_length',
            'password_expiry_days',
            'password_reuse_limit',
            'password_require_uppercase',
            'password_require_lowercase',
            'password_require_number',
            'password_require_special',
            'force_password_change',
            'current_password',
            'new_password',
            'new_password_confirmation'
        ];

        const twoFactorFields = [
            'two_factor_enabled',
            'two_factor_mandatory',
            'google_authenticator_enabled',
            'otp_verification_enabled',
            'trusted_device_enabled',
            'trusted_device_days'
        ];

        if (errorFieldNames.some(field => generalFields.includes(field))) {
            activateTab('general-settings');
        } else if (errorFieldNames.some(field => loginFields.includes(field))) {
            activateTab('login-settings');
        } else if (errorFieldNames.some(field => passwordFields.includes(field))) {
            activateTab('password-settings');
        } else if (errorFieldNames.some(field => twoFactorFields.includes(field))) {
            activateTab('two-factor-settings');
        }

    @endif

    {{-- Show / Hide Passwords --}}
    const showPasswords = document.getElementById('sa_show_passwords');

    if (showPasswords) {

        showPasswords.addEventListener('change', function () {

            const passwordInputIds = [
                'sa_current_password',
                'sa_new_password',
                'sa_confirm_password'
            ];

            passwordInputIds.forEach(function (fieldId) {

                const field = document.getElementById(fieldId);

                if (field) {
                    field.type = this.checked ? 'text' : 'password';
                }

            }, this);

        });

    }

});
</script>

@endsection
