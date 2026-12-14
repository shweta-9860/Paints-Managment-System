@extends('layouts.app')

@section('title', 'General Settings')
@section('page_title', 'General Settings')
@section('page_subtitle', 'Manage your shop preferences and system configuration')

@section('content')

<style>
.general-settings-page {
    --gs-ink: #13112b;
    --gs-muted: #5c647d;
    --gs-cyan: #06b6d4;
    --gs-violet: #7c3aed;
    --gs-magenta: #ec4899;
    --gs-emerald: #10b981;
    --gs-amber: #f59e0b;
    --gs-cobalt: #2563eb;
    --gs-border: #dde4ff;
    padding: 14px 5px 30px;
    color: var(--gs-ink);
    font-family: 'DM Sans', 'Manrope', sans-serif;
}

.general-settings-page * {
    box-sizing: border-box;
}

/* =====================================
   3D TACTILE STUDIO PAGE BANNER
===================================== */
.gs-banner {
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

.gs-banner:before {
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

.gs-banner:after {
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

.gs-banner-content {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    gap: 16px;
}

.gs-eyebrow {
    color: #e0f7fa;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
    margin-bottom: 7px;
    text-transform: uppercase;
}

.gs-banner-icon {
    width: 48px;
    height: 48px;
    min-width: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 15px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.35);
    color: #fff;
    font-size: 19px;
    box-shadow:
        0 10px 20px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.gs-banner h3 {
    font-family: 'Manrope', sans-serif;
    font-size: 24px;
    font-weight: 800;
    margin: 0 0 6px;
    letter-spacing: -0.35px;
    color: #fff;
}

.gs-banner p {
    color: #cbd5e1;
    font-size: 12.5px;
    margin: 0;
}

.gs-banner-badge {
    position: relative;
    z-index: 2;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.22);
    border-radius: 12px;
    padding: 8px 14px;
    color: #fff;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
}

/* =====================================
   3D TACTILE CLAY OVERVIEW CARDS
===================================== */
.gs-overview {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    min-height: 112px;
    padding: 19px 21px;
    border-radius: 22px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    overflow: hidden;
    box-shadow:
        0 16px 32px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
        inset 0 -3px 6px rgba(148, 163, 184, 0.14);
    transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
    isolation: isolate;
}

.gs-overview:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow:
        0 24px 40px -12px rgba(30, 27, 75, 0.20),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
        inset 0 -3px 6px rgba(148, 163, 184, 0.16);
}

.gs-overview-icon {
    position: relative;
    z-index: 2;
    width: 44px;
    height: 44px;
    min-width: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    color: #fff;
    font-size: 16px;
    border: 1px solid rgba(255, 255, 255, 0.45);
}

.gs-overview-info {
    position: relative;
    z-index: 2;
    min-width: 0;
}

.gs-overview-info span {
    display: block;
    color: var(--gs-muted);
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.65px;
    margin-bottom: 6px;
}

.gs-overview-info h5 {
    font-family: 'Manrope', sans-serif;
    color: var(--gs-ink);
    font-size: 20px;
    font-weight: 800;
    margin: 0;
    letter-spacing: -0.4px;
    word-break: break-word;
}

.ov-blue {
    background: linear-gradient(145deg, #ffffff 0%, #dbeafe 100%);
}
.ov-blue .gs-overview-icon {
    background: linear-gradient(145deg, #2563eb, #1d4ed8);
    box-shadow: 0 10px 20px -6px rgba(37, 99, 235, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.ov-green {
    background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
}
.ov-green .gs-overview-icon {
    background: linear-gradient(145deg, #10b981, #059669);
    box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.ov-orange {
    background: linear-gradient(145deg, #ffffff 0%, #fef3c7 100%);
}
.ov-orange .gs-overview-icon {
    background: linear-gradient(145deg, #f59e0b, #d97706);
    box-shadow: 0 10px 20px -6px rgba(245, 158, 11, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

/* =====================================
   SETTINGS PANELS
===================================== */
.gs-panel {
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    overflow: hidden;
    margin-bottom: 24px;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    transition: box-shadow 0.24s ease;
}

.gs-panel:hover {
    box-shadow:
        0 20px 38px -12px rgba(30, 27, 75, 0.18),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
}

.gs-panel-header {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 18px 24px;
    background: linear-gradient(110deg, #ffffff, #f8faff);
    border-bottom: 1px solid var(--gs-border);
}

.gs-section-icon {
    width: 40px;
    height: 40px;
    min-width: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 13px;
    color: #fff;
    font-size: 15px;
    border: 1px solid rgba(255, 255, 255, 0.45);
}

.gs-panel-header h5 {
    font-family: 'Manrope', sans-serif;
    margin: 0 0 3px;
    color: var(--gs-ink);
    font-size: 15.5px;
    font-weight: 800;
}

.gs-panel-header p {
    margin: 0;
    color: var(--gs-muted);
    font-size: 11.5px;
    font-weight: 500;
}

.gs-panel-body {
    padding: 23px 24px;
}

.icon-blue {
    background: linear-gradient(145deg, #2563eb, #1d4ed8);
    box-shadow: 0 8px 16px -6px rgba(37, 99, 235, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.icon-green {
    background: linear-gradient(145deg, #10b981, #059669);
    box-shadow: 0 8px 16px -6px rgba(16, 185, 129, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.icon-purple {
    background: linear-gradient(145deg, #7c3aed, #6d28d9);
    box-shadow: 0 8px 16px -6px rgba(124, 58, 237, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.icon-orange {
    background: linear-gradient(145deg, #f59e0b, #d97706);
    box-shadow: 0 8px 16px -6px rgba(245, 158, 11, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.icon-teal {
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    box-shadow: 0 8px 16px -6px rgba(124, 58, 237, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

/* =====================================
   FORM CONTROLS
===================================== */
.general-settings-page label:not(.modern-switch):not(.remove-logo-label) {
    display: block;
    color: var(--gs-ink);
    font-size: 11.5px;
    font-weight: 800;
    margin-bottom: 7px;
}

.general-settings-page .form-control {
    height: 43px;
    border: 1px solid var(--gs-border);
    border-radius: 12px;
    background: #fff;
    color: var(--gs-ink);
    font-size: 12.5px;
    font-weight: 600;
    padding: 9px 13px;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: all 0.2s ease;
}

.general-settings-page .form-control:hover {
    border-color: #c7d2fe;
}

.general-settings-page .form-control:focus {
    background: #fff;
    border-color: var(--gs-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    outline: none;
}

.gs-input-icon {
    position: relative;
}

.gs-input-icon > i {
    position: absolute;
    left: 14px;
    top: 14px;
    z-index: 2;
    color: var(--gs-violet);
    font-size: 13px;
}

.gs-input-icon .form-control {
    padding-left: 39px;
}

.gs-hint {
    display: block;
    margin-top: 6px;
    color: var(--gs-muted);
    font-size: 11px;
    font-weight: 500;
}

/* =====================================
   SETTING TOGGLES
===================================== */
.gs-setting-option {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 3px 0;
}

.gs-setting-option h6 {
    font-family: 'Manrope', sans-serif;
    color: var(--gs-ink);
    font-size: 13px;
    font-weight: 800;
    margin: 0 0 4px;
}

.gs-setting-option p {
    color: var(--gs-muted);
    font-size: 11.5px;
    font-weight: 500;
    margin: 0;
}

.gs-divider {
    border-top: 1px solid var(--gs-border);
    margin: 18px 0;
}

.modern-switch {
    position: relative;
    display: inline-block;
    width: 48px;
    height: 26px;
    margin: 0;
    flex-shrink: 0;
}

.modern-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.switch-slider {
    position: absolute;
    cursor: pointer;
    inset: 0;
    background: #cbd5e1;
    border-radius: 30px;
    transition: 0.25s;
}

.switch-slider:before {
    content: "";
    position: absolute;
    width: 20px;
    height: 20px;
    left: 3px;
    bottom: 3px;
    background: #fff;
    border-radius: 50%;
    transition: 0.25s;
    box-shadow: 0 2px 5px rgba(19, 17, 43, 0.2);
}

.modern-switch input:checked + .switch-slider {
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
}

.modern-switch input:checked + .switch-slider:before {
    transform: translateX(22px);
}

.modern-switch input:focus + .switch-slider {
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.16);
}

/* =====================================
   LOGO PREVIEW & UPLOAD
===================================== */
.gs-logo-preview {
    text-align: center;
    margin-bottom: 20px;
}

.gs-logo-box {
    width: 100%;
    min-height: 175px;
    padding: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border: 2px dashed #c7d2fe;
    border-radius: 18px;
    background: linear-gradient(145deg, #ffffff 0%, #f5f7ff 100%);
}

.gs-logo-box img {
    max-width: 100%;
    max-height: 145px;
    object-fit: contain;
}

.gs-logo-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 9px;
    font-family: 'Manrope', sans-serif;
    color: var(--gs-ink);
    font-size: 15px;
    font-weight: 800;
}

.gs-logo-placeholder i {
    color: var(--gs-violet);
    font-size: 44px;
}

.gs-logo-caption {
    display: block;
    margin-top: 10px;
    color: var(--gs-muted);
    font-size: 10.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.gs-upload-area {
    padding: 17px;
    text-align: center;
    background: #f8faff;
    border: 1px solid var(--gs-border);
    border-radius: 16px;
}

.gs-upload-label {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-height: 40px;
    padding: 10px 20px;
    border-radius: 12px;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    border: 1px solid rgba(255, 255, 255, 0.28);
    color: #fff !important;
    font-size: 12px !important;
    font-weight: 800 !important;
    cursor: pointer;
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.45),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    transition: all 0.22s ease;
}

.gs-upload-label:hover {
    color: #fff !important;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.58),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.remove-logo-option {
    padding: 12px;
    background: #fce7f3;
    border: 1px solid #fbcfe8;
    border-radius: 12px;
}

.remove-logo-label {
    display: flex;
    align-items: center;
    gap: 9px;
    margin: 0;
    color: #be185d !important;
    font-size: 12px !important;
    font-weight: 800 !important;
    cursor: pointer;
}

.remove-logo-label input {
    width: 15px;
    height: 15px;
    accent-color: var(--gs-magenta);
}

.gs-logo-info {
    padding: 10px 12px;
    border-radius: 12px;
    background: #f5f7ff;
    border: 1px solid #ddd6fe;
    color: var(--gs-violet);
    font-size: 11px;
    font-weight: 700;
    text-align: center;
}

/* =====================================
   PROFILE CARD
===================================== */
.gs-profile-cover {
    height: 105px;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #7c3aed 100%);
}

.gs-profile-content {
    padding: 0 22px 23px;
    text-align: center;
}

.gs-profile-logo {
    width: 72px;
    height: 72px;
    margin: -36px auto 13px;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 4px solid #fff;
    border-radius: 20px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    color: #fff;
    font-size: 26px;
    box-shadow: 0 10px 22px -8px rgba(124, 58, 237, 0.45);
}

.gs-profile-content h4 {
    font-family: 'Manrope', sans-serif;
    color: var(--gs-ink);
    font-size: 18px;
    font-weight: 800;
    margin: 0 0 4px;
}

.gs-profile-content > p {
    color: var(--gs-muted);
    font-size: 11.5px;
    font-weight: 500;
    margin-bottom: 12px;
}

.gs-profile-status {
    display: inline-flex;
    align-items: center;
    padding: 6px 13px;
    border-radius: 10px;
    background: #d1fae5;
    border: 1px solid #a7f3d0;
    color: #065f46;
    font-size: 10.5px;
    font-weight: 800;
}

.gs-status-dot {
    display: inline-block;
    width: 7px;
    height: 7px;
    background: var(--gs-emerald);
    border-radius: 50%;
    margin-right: 6px;
}

.gs-profile-divider {
    border-top: 1px solid var(--gs-border);
    margin: 20px 0 10px;
}

.gs-profile-info {
    display: flex;
    align-items: center;
    gap: 12px;
    text-align: left;
    padding: 12px 0;
    border-bottom: 1px solid #eef2ff;
}

.gs-profile-info:last-child {
    border-bottom: none;
}

.gs-info-icon {
    width: 38px;
    height: 38px;
    min-width: 38px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 14px;
}

.gs-profile-info h6 {
    font-family: 'Manrope', sans-serif;
    color: var(--gs-ink);
    font-size: 12.5px;
    font-weight: 800;
    margin: 0 0 3px;
}

.gs-profile-info p {
    color: var(--gs-muted);
    font-size: 11px;
    font-weight: 500;
    margin: 0;
}

/* =====================================
   HELP CARD
===================================== */
.gs-help-card {
    padding: 22px;
    border-radius: 22px;
    background: linear-gradient(145deg, #ffffff 0%, #fef3c7 100%);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-left: 4px solid var(--gs-amber);
    box-shadow: 0 16px 32px -12px rgba(30, 27, 75, 0.12);
}

.gs-help-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 12px;
    border-radius: 12px;
    background: linear-gradient(145deg, #f59e0b, #d97706);
    color: #fff;
    font-size: 15px;
    box-shadow: 0 8px 16px -6px rgba(245, 158, 11, 0.45);
}

.gs-help-card h6 {
    font-family: 'Manrope', sans-serif;
    color: var(--gs-ink);
    font-size: 13.5px;
    font-weight: 800;
    margin-bottom: 6px;
}

.gs-help-card p {
    color: var(--gs-muted);
    font-size: 11.5px;
    font-weight: 500;
    line-height: 1.65;
    margin: 0;
}

/* =====================================
   SAVE BAR
===================================== */
.gs-save-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;
    padding: 20px 24px;
    margin-bottom: 24px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 22px;
    background: rgba(255, 255, 255, 0.94);
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
}

.gs-save-bar h6 {
    font-family: 'Manrope', sans-serif;
    color: var(--gs-ink);
    font-size: 14px;
    font-weight: 800;
    margin: 0 0 4px;
}

.gs-save-bar p {
    color: var(--gs-muted);
    font-size: 11.5px;
    font-weight: 500;
    margin: 0;
}

.gs-save-actions {
    display: flex;
    gap: 10px;
}

.gs-btn-reset,
.gs-btn-save {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    padding: 10px 20px;
    border-radius: 13px;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    transition: all 0.22s ease;
}

.gs-btn-reset {
    background: linear-gradient(145deg, #ffffff, #f8faff);
    color: var(--gs-ink);
    border: 1px solid var(--gs-border);
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
}

.gs-btn-reset:hover {
    background: #eef2ff;
    color: var(--gs-violet);
    border-color: #c7d2fe;
    transform: translateY(-1px);
}

.gs-btn-save {
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.28);
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
}

.gs-btn-save:hover {
    color: #fff;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

/* =====================================
   ALERTS
===================================== */
.gs-alert {
    border-radius: 14px;
    font-size: 12.5px;
    font-weight: 600;
}

.gs-alert.alert-danger {
    background: #fce7f3;
    color: #be185d;
    border: 1px solid #fbcfe8;
    border-left: 4px solid var(--gs-magenta);
    box-shadow: 0 8px 20px -12px rgba(190, 24, 93, 0.25);
}

/* =====================================
   RESPONSIVE
===================================== */
@media(max-width: 767.98px) {
    .general-settings-page {
        padding: 10px 0 25px;
    }

    .gs-banner {
        padding: 21px 18px;
        border-radius: 20px;
    }

    .gs-banner h3 {
        font-size: 20px;
    }

    .gs-banner-icon {
        width: 44px;
        height: 44px;
        min-width: 44px;
        border-radius: 13px;
        font-size: 17px;
    }

    .gs-banner-badge {
        display: none;
    }

    .gs-overview {
        min-height: 100px;
        border-radius: 20px;
        padding: 17px 18px;
    }

    .gs-overview-info h5 {
        font-size: 18px;
    }

    .gs-panel {
        border-radius: 20px;
    }

    .gs-panel-header,
    .gs-panel-body {
        padding: 17px 16px;
    }

    .gs-save-bar {
        border-radius: 20px;
        padding: 18px 16px;
        align-items: stretch;
        flex-direction: column;
    }

    .gs-save-actions {
        width: 100%;
    }

    .gs-save-actions button {
        flex: 1;
    }
}
</style>

<div class="container-fluid general-settings-page">

    {{-- PAGE BANNER --}}
    <div class="gs-banner">
        <div class="d-flex flex-wrap justify-content-between align-items-center" style="position:relative; z-index:2; gap:12px;">
            <div class="gs-banner-content">
                <div class="gs-banner-icon">
                    <i class="fas fa-sliders-h"></i>
                </div>
                <div>
                    <div class="gs-eyebrow">
                        <i class="fas fa-cog mr-1"></i>
                        SYSTEM &amp; ADMINISTRATION STUDIO
                    </div>
                    <h3>General Settings</h3>
                    <p>Manage your shop preferences and system configuration</p>
                </div>
            </div>

            <div class="gs-banner-badge">
                <i class="fas fa-shield-alt mr-1"></i>
                Configuration Center
            </div>
        </div>
    </div>

    {{-- ERROR MESSAGE --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show gs-alert">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="alert alert-danger gs-alert">
            <strong>
                <i class="fas fa-exclamation-circle mr-2"></i>
                Please correct these errors:
            </strong>
            <ul class="mb-0 mt-2 pl-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- OVERVIEW CARDS --}}
    <div class="row mb-3">

        <div class="col-md-4 mb-3">
            <div class="gs-overview ov-green">
                <div class="gs-overview-info">
                    <span>GST Configuration</span>
                    <h5>{{ $settings->gst_enabled ? 'Enabled' : 'Disabled' }}</h5>
                </div>
                <div class="gs-overview-icon">
                    <i class="fas fa-receipt"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="gs-overview ov-blue">
                <div class="gs-overview-info">
                    <span>Shop Currency</span>
                    <h5>
                        {{ $settings->currency_symbol ?? '₹' }}
                        {{ $settings->currency_code ?? 'INR' }}
                    </h5>
                </div>
                <div class="gs-overview-icon">
                    <i class="fas fa-coins"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="gs-overview ov-orange">
                <div class="gs-overview-info">
                    <span>Invoice Prefix</span>
                    <h5>{{ $settings->invoice_prefix ?? 'ZPP' }}</h5>
                </div>
                <div class="gs-overview-icon">
                    <i class="fas fa-file-invoice"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- MAIN SETTINGS FORM --}}
    <form action="{{ route('general-settings.update') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="row">

            {{-- LEFT COLUMN --}}
            <div class="col-xl-8">

                {{-- GST SETTINGS --}}
                <div class="gs-panel">

                    <div class="gs-panel-header">
                        <div class="gs-section-icon icon-teal">
                            <i class="fas fa-percent"></i>
                        </div>
                        <div>
                            <h5>Tax &amp; GST Settings</h5>
                            <p>Configure GST preferences for billing</p>
                        </div>
                    </div>

                    <div class="gs-panel-body">

                        <div class="gs-setting-option">
                            <div>
                                <h6>Enable GST Billing</h6>
                                <p>Allow GST calculation in POS billing</p>
                            </div>

                            <label class="modern-switch">
                                <input type="checkbox"
                                       name="gst_enabled"
                                       value="1"
                                       {{ old('gst_enabled', $settings->gst_enabled) ? 'checked' : '' }}>
                                <span class="switch-slider"></span>
                            </label>
                        </div>

                        <div class="form-group mt-4 mb-0">
                            <label>Default GST Rate (%)</label>

                            <div class="gs-input-icon">
                                <i class="fas fa-percent"></i>
                                <input type="number"
                                       name="gst_rate"
                                       class="form-control"
                                       min="0"
                                       max="100"
                                       step="0.01"
                                       value="{{ old('gst_rate', $settings->gst_rate) }}"
                                       required>
                            </div>

                            <small class="gs-hint">
                                Default GST percentage applied in billing.
                            </small>
                        </div>

                    </div>
                </div>

                {{-- INVOICE SETTINGS --}}
                <div class="gs-panel">

                    <div class="gs-panel-header">
                        <div class="gs-section-icon icon-blue">
                            <i class="fas fa-file-invoice"></i>
                        </div>
                        <div>
                            <h5>Invoice Settings</h5>
                            <p>Customize your invoice preferences</p>
                        </div>
                    </div>

                    <div class="gs-panel-body">

                        <div class="form-group">
                            <label>Invoice Prefix</label>

                            <div class="gs-input-icon">
                                <i class="fas fa-hashtag"></i>
                                <input type="text"
                                       name="invoice_prefix"
                                       class="form-control"
                                       maxlength="20"
                                       value="{{ old('invoice_prefix', $settings->invoice_prefix) }}"
                                       required>
                            </div>

                            <small class="gs-hint">
                                Example: ZPP, INV, BILL
                            </small>
                        </div>

                        <div class="gs-setting-option">
                            <div>
                                <h6>Show GST Details on Invoice</h6>
                                <p>Display GST breakup and tax information</p>
                            </div>

                            <label class="modern-switch">
                                <input type="checkbox"
                                       name="show_gst_on_invoice"
                                       value="1"
                                       {{ old('show_gst_on_invoice', $settings->show_gst_on_invoice) ? 'checked' : '' }}>
                                <span class="switch-slider"></span>
                            </label>
                        </div>

                        <div class="gs-divider"></div>

                        <div class="gs-setting-option">
                            <div>
                                <h6>Show Shop Logo on Invoice</h6>
                                <p>Display your shop branding on printed invoices</p>
                            </div>

                            <label class="modern-switch">
                                <input type="checkbox"
                                       name="show_logo_on_invoice"
                                       value="1"
                                       {{ old('show_logo_on_invoice', $settings->show_logo_on_invoice) ? 'checked' : '' }}>
                                <span class="switch-slider"></span>
                            </label>
                        </div>

                    </div>
                </div>

                {{-- CURRENCY SETTINGS --}}
                <div class="gs-panel">

                    <div class="gs-panel-header">
                        <div class="gs-section-icon icon-green">
                            <i class="fas fa-coins"></i>
                        </div>
                        <div>
                            <h5>Currency &amp; Financial Year</h5>
                            <p>Manage currency and accounting preferences</p>
                        </div>
                    </div>

                    <div class="gs-panel-body">

                        <div class="row">

                            <div class="col-md-6 form-group">
                                <label>Currency Code</label>
                                <input type="text"
                                       name="currency_code"
                                       class="form-control"
                                       maxlength="3"
                                       style="text-transform:uppercase"
                                       value="{{ old('currency_code', $settings->currency_code ?? 'INR') }}"
                                       required>
                                <small class="gs-hint">
                                    Example: INR, USD, EUR
                                </small>
                            </div>

                            <div class="col-md-6 form-group">
                                <label>Currency Symbol</label>
                                <input type="text"
                                       name="currency_symbol"
                                       class="form-control"
                                       maxlength="5"
                                       value="{{ old('currency_symbol', $settings->currency_symbol ?? '₹') }}"
                                       required>
                                <small class="gs-hint">
                                    Example: ₹, $, €
                                </small>
                            </div>

                        </div>

                        <div class="form-group mb-0">
                            <label>Financial Year</label>

                            <div class="gs-input-icon">
                                <i class="fas fa-calendar-alt"></i>
                                <input type="text"
                                       name="financial_year"
                                       class="form-control"
                                       placeholder="2026-2027"
                                       value="{{ old('financial_year', $settings->financial_year) }}">
                            </div>
                        </div>

                    </div>
                </div>

                {{-- PAYMENT SETTINGS --}}
                <div class="gs-panel">

                    <div class="gs-panel-header">
                        <div class="gs-section-icon icon-orange">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <div>
                            <h5>Payment Settings</h5>
                            <p>Choose your default payment method</p>
                        </div>
                    </div>

                    <div class="gs-panel-body">

                        <div class="form-group mb-0">
                            <label>Default Payment Method</label>

                            <select name="default_payment_method"
                                    class="form-control"
                                    required>

                                @foreach([
                                    'cash' => 'Cash',
                                    'upi' => 'UPI',
                                    'card' => 'Card',
                                    'bank_transfer' => 'Bank Transfer'
                                ] as $value => $label)

                                    <option value="{{ $value }}"
                                        {{ old('default_payment_method', $settings->default_payment_method) == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>

                                @endforeach

                            </select>
                        </div>

                    </div>
                </div>

                {{-- SAVE SETTINGS --}}
                <div class="gs-save-bar">

                    <div>
                        <h6>Save Configuration</h6>
                        <p>Changes will be saved to your settings database.</p>
                    </div>

                    <div class="gs-save-actions">
                        <button type="reset" class="gs-btn-reset">
                            <i class="fas fa-undo mr-1"></i>
                            Reset
                        </button>

                        <button type="submit" class="gs-btn-save">
                            <i class="fas fa-save mr-2"></i>
                            Save Settings
                        </button>
                    </div>

                </div>

            </div>

            {{-- RIGHT COLUMN --}}
            <div class="col-xl-4">

                {{-- SHOP LOGO --}}
                <div class="gs-panel">

                    <div class="gs-panel-header">
                        <div class="gs-section-icon icon-teal">
                            <i class="fas fa-image"></i>
                        </div>
                        <div>
                            <h5>Shop Logo</h5>
                            <p>Upload your shop branding</p>
                        </div>
                    </div>

                    <div class="gs-panel-body">

                        <div class="gs-logo-preview">
                            <div class="gs-logo-box">

                                <img id="logoPreview"
                                     src="{{ $settings->logo_url ?: '' }}"
                                     alt="Shop Logo Preview"
                                     style="{{ $settings->logo_url ? '' : 'display:none;' }}">

                                <div id="logoPlaceholder"
                                     class="gs-logo-placeholder"
                                     style="{{ $settings->logo_url ? 'display:none;' : '' }}">
                                    <i class="fas fa-paint-roller"></i>
                                    <span>ZapPaintPro</span>
                                </div>

                            </div>

                            <span class="gs-logo-caption">
                                Current Shop Logo
                            </span>
                        </div>

                        <div class="gs-upload-area">

                            <label for="shopLogo" class="gs-upload-label">
                                <i class="fas fa-cloud-upload-alt"></i>
                                Choose Logo
                            </label>

                            <input type="file"
                                   name="logo"
                                   id="shopLogo"
                                   class="d-none"
                                   accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                            <small class="gs-hint text-center">
                                JPG, JPEG, PNG or WEBP
                                <br>
                                Maximum file size: 2 MB
                            </small>

                            @error('logo')
                                <div class="small mt-2" style="color:var(--gs-magenta); font-weight:700;">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        @if($settings->logo_url)
                            <div class="remove-logo-option mt-3">
                                <label class="remove-logo-label">
                                    <input type="checkbox"
                                           name="remove_logo"
                                           value="1"
                                           id="removeLogo">
                                    <span>
                                        <i class="fas fa-trash-alt mr-1"></i>
                                        Remove current logo
                                    </span>
                                </label>
                            </div>
                        @endif

                        <div class="gs-logo-info mt-3">
                            <i class="fas fa-cloud mr-1"></i>
                            Logo will be securely stored on Cloudinary.
                        </div>

                    </div>
                </div>

                {{-- PROFILE INFORMATION --}}
                <div class="gs-panel">

                    <div class="gs-profile-cover"></div>

                    <div class="gs-profile-content">

                        <div class="gs-profile-logo">
                            <i class="fas fa-paint-roller"></i>
                        </div>

                        <h4>ZapPaintPro</h4>
                        <p>Paint Shop Management System</p>

                        <div class="gs-profile-status">
                            <span class="gs-status-dot"></span>
                            Configuration Panel
                        </div>

                        <div class="gs-profile-divider"></div>

                        <div class="gs-profile-info">
                            <div class="gs-info-icon icon-teal">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div>
                                <h6>Branch Settings</h6>
                                <p>Branch-wise configuration</p>
                            </div>
                        </div>

                        <div class="gs-profile-info">
                            <div class="gs-info-icon icon-blue">
                                <i class="fas fa-database"></i>
                            </div>
                            <div>
                                <h6>Database Storage</h6>
                                <p>Settings saved securely</p>
                            </div>
                        </div>

                        <div class="gs-profile-info">
                            <div class="gs-info-icon icon-green">
                                <i class="fas fa-file-invoice"></i>
                            </div>
                            <div>
                                <h6>Invoice Preferences</h6>
                                <p>Manage billing appearance</p>
                            </div>
                        </div>

                        <div class="gs-profile-info">
                            <div class="gs-info-icon icon-orange">
                                <i class="fas fa-wallet"></i>
                            </div>
                            <div>
                                <h6>Payment Preferences</h6>
                                <p>Default payment configuration</p>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- HELP CARD --}}
                <div class="gs-help-card mb-4">

                    <div class="gs-help-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>

                    <h6>Settings Tips</h6>

                    <p>
                        Keep your GST, invoice and currency settings accurate
                        to maintain consistent billing records.
                    </p>

                </div>

            </div>

        </div>
    </form>

</div>

{{-- LOGO LIVE PREVIEW --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const logoInput = document.getElementById('shopLogo');
    const logoPreview = document.getElementById('logoPreview');
    const logoPlaceholder = document.getElementById('logoPlaceholder');
    const removeLogo = document.getElementById('removeLogo');

    if (logoInput) {
        logoInput.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) {
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Please select a JPG, PNG or WEBP image.');
                this.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Logo image must be smaller than 2 MB.');
                this.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                logoPreview.src = event.target.result;
                logoPreview.style.display = 'block';

                if (logoPlaceholder) {
                    logoPlaceholder.style.display = 'none';
                }

                if (removeLogo) {
                    removeLogo.checked = false;
                }
            };

            reader.readAsDataURL(file);
        });
    }

    if (removeLogo) {
        removeLogo.addEventListener('change', function () {
            if (this.checked && logoInput) {
                logoInput.value = '';
            }
        });
    }

});
</script>

@endsection