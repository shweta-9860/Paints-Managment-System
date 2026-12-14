@extends('layouts.app')

@section('title', 'Backup & Restore | ZapPaintPro')
@section('page_title', 'Backup & Restore Center')
@section('page_subtitle', 'Secure database backup, restoration and backup history management')

@section('content')

@php
    $completedBackups = $backups->where('status', 'completed');
    $failedBackups = $backups->where('status', 'failed');

    $totalBackups = $backups->count();
    $completedCount = $completedBackups->count();
    $failedCount = $failedBackups->count();
@endphp

<style>
/* =====================================================
   ZAPPAINTPRO BACKUP & RESTORE
   3D TACTILE STUDIO UI
   Bootstrap 4 / AdminLTE Compatible
===================================================== */

.backup-page {
    --bk-ink: #13112b;
    --bk-muted: #5c647d;
    --bk-cyan: #06b6d4;
    --bk-violet: #7c3aed;
    --bk-magenta: #ec4899;
    --bk-emerald: #10b981;
    --bk-amber: #f59e0b;
    --bk-cobalt: #2563eb;
    --bk-border: #dde4ff;
    color: var(--bk-ink);
    padding: 14px 5px 30px;
    font-family: 'DM Sans', 'Manrope', sans-serif;
}

.backup-page * {
    box-sizing: border-box;
}

/* =====================================
   HERO BANNER
===================================== */
.backup-hero {
    position: relative;
    overflow: hidden;
    padding: 27px 30px;
    border-radius: 24px;
    color: #fff;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
}

.backup-hero:before {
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

.backup-hero:after {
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

.hero-decoration {
    display: none;
}

.backup-hero .row {
    position: relative;
    z-index: 2;
}

.hero-kicker {
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
    color: #e0f7fa;
    text-transform: uppercase;
}

.backup-hero h2 {
    font-family: 'Manrope', sans-serif;
    font-size: 24px;
    font-weight: 800;
    margin: 7px 0 6px;
    letter-spacing: -0.35px;
    color: #fff;
}

.backup-hero p {
    font-size: 12.5px;
    color: #cbd5e1;
    margin: 0;
}

.hero-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.hero-tags span {
    display: inline-flex;
    align-items: center;
    padding: 6px 12px;
    border-radius: 10px;
    border: 1px solid rgba(255, 255, 255, 0.22);
    background: rgba(255, 255, 255, 0.12);
    color: #fff;
    font-size: 10.5px;
    font-weight: 800;
}

.hero-icon {
    width: 48px;
    height: 48px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
    color: #fff;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.35);
    box-shadow:
        0 10px 20px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

/* =====================================
   3D TACTILE CLAY KPI CARDS
===================================== */
.metric-card {
    position: relative;
    overflow: hidden;
    min-height: 138px;
    height: 100%;
    padding: 19px 20px;
    border-radius: 22px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    box-shadow:
        0 16px 32px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
        inset 0 -3px 6px rgba(148, 163, 184, 0.14);
    transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
    isolation: isolate;
}

.metric-card:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow:
        0 24px 40px -12px rgba(30, 27, 75, 0.20),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
        inset 0 -3px 6px rgba(148, 163, 184, 0.16);
}

.metric-top {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.metric-tag {
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.65px;
    color: var(--bk-muted);
    text-transform: uppercase;
}

.metric-icon {
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.45);
    font-size: 16px;
}

.metric-total .icon-orange {
    background: linear-gradient(145deg, #f59e0b, #d97706);
    box-shadow: 0 10px 20px -6px rgba(245, 158, 11, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.metric-completed .icon-green {
    background: linear-gradient(145deg, #10b981, #059669);
    box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.metric-failed .icon-red {
    background: linear-gradient(145deg, #ec4899, #db2777);
    box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.metric-security .icon-blue {
    background: linear-gradient(145deg, #2563eb, #1d4ed8);
    box-shadow: 0 10px 20px -6px rgba(37, 99, 235, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.metric-number {
    position: relative;
    z-index: 2;
    font-family: 'Manrope', sans-serif;
    margin-top: 8px;
    font-size: 24px;
    line-height: 1.2;
    font-weight: 800;
    color: var(--bk-ink);
    letter-spacing: -0.5px;
}

.metric-label {
    position: relative;
    z-index: 2;
    margin-top: 4px;
    font-size: 11px;
    font-weight: 800;
    color: var(--bk-ink);
}

.metric-foot {
    position: relative;
    z-index: 2;
    margin-top: 3px;
    font-size: 10px;
    font-weight: 500;
    color: var(--bk-muted);
}

.metric-total {
    background: linear-gradient(145deg, #ffffff 0%, #fef3c7 100%);
}

.metric-completed {
    background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
}

.metric-failed {
    background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
}

.metric-security {
    background: linear-gradient(145deg, #ffffff 0%, #dbeafe 100%);
}

/* =====================================
   ALERTS
===================================== */
.custom-alert {
    border-radius: 14px;
    padding: 13px 16px;
    font-size: 12.5px;
    font-weight: 600;
}

.custom-alert.alert-danger {
    background: #fce7f3;
    border: 1px solid #fbcfe8;
    border-left: 4px solid var(--bk-magenta);
    color: #be185d;
    box-shadow: 0 8px 20px -12px rgba(190, 24, 93, 0.25);
}

/* =====================================
   OPERATION CARDS
===================================== */
.operation-card {
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    overflow: hidden;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    transition: box-shadow 0.24s ease;
}

.operation-card:hover {
    box-shadow:
        0 20px 38px -12px rgba(30, 27, 75, 0.18),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
}

.operation-header {
    display: flex;
    align-items: center;
    padding: 18px 22px;
    border-bottom: 1px solid var(--bk-border);
    background: linear-gradient(110deg, #ffffff, #f8faff);
}

.operation-icon {
    width: 40px;
    height: 40px;
    min-width: 40px;
    border-radius: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 13px;
    color: #fff;
    font-size: 15px;
    border: 1px solid rgba(255, 255, 255, 0.45);
}

.create-icon {
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    box-shadow: 0 8px 16px -6px rgba(124, 58, 237, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.restore-icon {
    background: linear-gradient(145deg, #ec4899, #db2777);
    box-shadow: 0 8px 16px -6px rgba(236, 72, 153, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.operation-header h5 {
    font-family: 'Manrope', sans-serif;
    margin: 0;
    color: var(--bk-ink);
    font-size: 15.5px;
    font-weight: 800;
}

.operation-header p {
    margin: 3px 0 0;
    color: var(--bk-muted);
    font-size: 11.5px;
    font-weight: 500;
}

.operation-body {
    padding: 22px;
}

.operation-description {
    color: var(--bk-muted);
    font-size: 12px;
    font-weight: 500;
    line-height: 1.7;
    margin-bottom: 16px;
}

/* =====================================
   INFO BOXES
===================================== */
.backup-info {
    padding: 13px 15px;
    border-radius: 13px;
    font-size: 11.5px;
    font-weight: 500;
    line-height: 1.65;
    margin: 16px 0 18px;
}

.info-blue {
    background: #f5f7ff;
    color: var(--bk-muted);
    border: 1px solid #ddd6fe;
    border-left: 4px solid var(--bk-violet);
}

.info-blue .info-title {
    color: var(--bk-ink);
}

.info-blue .info-title i {
    color: var(--bk-violet);
}

.info-red {
    background: #fce7f3;
    color: #be185d;
    border: 1px solid #fbcfe8;
    border-left: 4px solid var(--bk-magenta);
}

.info-red .info-title {
    color: #be185d;
}

.info-title {
    font-weight: 800;
    margin-bottom: 3px;
}

/* =====================================
   BUTTONS
===================================== */
.backup-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    border-radius: 13px;
    padding: 10px 20px;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    transition: all 0.22s ease;
}

.backup-btn:hover {
    transform: translateY(-2px);
}

.btn-create {
    color: #fff !important;
    border: 1px solid rgba(255, 255, 255, 0.28);
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
}

.btn-create:hover,
.btn-create:focus {
    color: #fff !important;
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.btn-restore {
    color: #fff !important;
    border: 1px solid rgba(255, 255, 255, 0.28);
    background: linear-gradient(135deg, #ec4899, #db2777);
    box-shadow:
        0 10px 20px -6px rgba(236, 72, 153, 0.48),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
}

.btn-restore:hover,
.btn-restore:focus {
    color: #fff !important;
    box-shadow:
        0 14px 26px -6px rgba(219, 39, 119, 0.60),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.btn-restore:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    transform: none;
}

/* =====================================
   FORM CONTROLS
===================================== */
.form-label-custom {
    display: block;
    color: var(--bk-ink);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.5px;
    margin-bottom: 7px;
}

.backup-page .form-control {
    height: 43px;
    border: 1px solid var(--bk-border);
    background: #fff;
    border-radius: 12px;
    color: var(--bk-ink);
    font-size: 12.5px;
    font-weight: 600;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: all 0.2s ease;
}

.backup-page .form-control:hover {
    border-color: #c7d2fe;
}

.backup-page .form-control:focus {
    background: #fff;
    border-color: var(--bk-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    outline: none;
}

.backup-page .form-check-input {
    accent-color: var(--bk-violet);
}

.backup-page .form-check-label {
    color: var(--bk-ink);
    font-size: 11.5px;
    font-weight: 600;
    line-height: 1.5;
}

/* =====================================
   HISTORY CARD & SCROLLABLE TABLE
===================================== */
.history-card {
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    overflow: hidden;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
}

.history-header {
    padding: 20px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    background: linear-gradient(110deg, #ffffff, #f8faff);
    border-bottom: 1px solid var(--bk-border);
}

.history-header h5 {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0;
    font-family: 'Manrope', sans-serif;
    color: var(--bk-ink);
    font-size: 16px;
    font-weight: 800;
}

.history-header p {
    margin: 4px 0 0;
    color: var(--bk-muted);
    font-size: 11.5px;
    font-weight: 500;
}

.history-icon {
    width: 38px;
    height: 38px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #fff;
    font-size: 14px;
    box-shadow: 0 8px 16px -6px rgba(124, 58, 237, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.history-count {
    display: inline-flex;
    align-items: center;
    padding: 6px 13px;
    border-radius: 10px;
    background: #f5f7ff;
    border: 1px solid #ddd6fe;
    color: var(--bk-violet);
    font-size: 11px;
    font-weight: 800;
}

.backup-table-wrap {
    width: 100%;
    max-height: 440px;
    overflow: auto;
    scrollbar-width: thin;
    scrollbar-color: #c7d2fe #f5f7ff;
}

.backup-table-wrap::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

.backup-table-wrap::-webkit-scrollbar-track {
    background: #f5f7ff;
    border-radius: 10px;
}

.backup-table-wrap::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, #06b6d4, #7c3aed);
    border-radius: 10px;
}

.backup-table-wrap::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(180deg, #7c3aed, #ec4899);
}

.backup-table {
    width: 100%;
    min-width: 820px;
    margin: 0;
    border-collapse: separate;
    border-spacing: 0;
}

.backup-table thead th {
    position: sticky;
    top: 0;
    z-index: 3;
    background: #f5f7ff;
    border-top: 0;
    border-bottom: 1px solid var(--bk-border);
    padding: 14px 15px;
    white-space: nowrap;
    color: var(--bk-muted);
    font-size: 10px;
    letter-spacing: 0.65px;
    font-weight: 800;
    text-transform: uppercase;
}

.backup-table tbody td {
    border-top: 1px solid #eef2ff;
    padding: 14px 15px;
    vertical-align: middle;
    font-size: 12px;
    font-weight: 600;
    color: var(--bk-muted);
}

.backup-table tbody tr:first-child td {
    border-top: none;
}

.backup-table tbody tr {
    transition: background 0.18s ease;
}

.backup-table tbody tr:hover td {
    background: #f8faff;
}

.row-number {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 28px;
    padding: 4px 8px;
    border-radius: 8px;
    background: #f5f7ff;
    border: 1px solid var(--bk-border);
    color: var(--bk-ink);
    font-size: 11px;
    font-weight: 800;
}

.backup-file-icon {
    width: 36px;
    height: 36px;
    min-width: 36px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #fff;
    margin-right: 11px;
    font-size: 14px;
    box-shadow: 0 6px 14px -6px rgba(124, 58, 237, 0.45);
}

.backup-name {
    font-family: 'Manrope', sans-serif;
    font-size: 12.5px;
    font-weight: 800;
    color: var(--bk-ink);
    word-break: break-word;
}

.backup-date {
    font-size: 11px;
    font-weight: 600;
    color: var(--bk-muted);
    white-space: nowrap;
}

.backup-size {
    font-family: 'Manrope', sans-serif;
    font-size: 11.5px;
    font-weight: 800;
    color: var(--bk-ink);
    white-space: nowrap;
}

/* =====================================
   STATUS PILLS
===================================== */
.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 5px 11px;
    border-radius: 9px;
    font-size: 10.5px;
    font-weight: 800;
    white-space: nowrap;
}

.status-completed {
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #a7f3d0;
}

.status-failed {
    background: #fce7f3;
    color: #be185d;
    border: 1px solid #fbcfe8;
}

/* =====================================
   ACTION BUTTONS
===================================== */
.download-btn,
.delete-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    padding: 7px 12px;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
    text-decoration: none !important;
    transition: all 0.2s ease;
}

.download-btn {
    border: 1px solid #c7d2fe;
    background: linear-gradient(145deg, #ffffff, #f5f7ff);
    color: var(--bk-violet) !important;
    box-shadow: 0 4px 10px -4px rgba(124, 58, 237, 0.16);
}

.download-btn:hover {
    background: #eef2ff;
    border-color: var(--bk-violet);
    color: var(--bk-ink) !important;
    transform: translateY(-1px);
}

.delete-form {
    display: inline-block;
    margin-left: 6px;
}

.delete-btn {
    border: 1px solid #fbcfe8;
    background: #fce7f3;
    color: #be185d;
    cursor: pointer;
}

.delete-btn:hover {
    background: #fbcfe8;
    border-color: #f472b6;
    color: #9d174d;
    transform: translateY(-1px);
}

/* =====================================
   EMPTY STATE & SECURITY FOOTER
===================================== */
.empty-backup {
    padding: 42px 15px !important;
    text-align: center;
    color: var(--bk-muted) !important;
}

.empty-backup-icon {
    width: 68px;
    height: 68px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 14px;
    border-radius: 20px;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #fff;
    font-size: 25px;
    box-shadow: 0 12px 24px -8px rgba(124, 58, 237, 0.45);
}

.empty-backup-title {
    font-family: 'Manrope', sans-serif;
    color: var(--bk-ink);
    font-size: 13.5px;
    font-weight: 800;
}

.footer-note {
    display: flex;
    align-items: center;
    padding: 15px 18px;
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-left: 4px solid var(--bk-violet);
    border-radius: 18px;
    color: var(--bk-muted);
    font-size: 11.5px;
    font-weight: 600;
    box-shadow: 0 12px 26px -12px rgba(30, 27, 75, 0.12);
}

.footer-note i {
    font-size: 17px;
    color: var(--bk-violet);
    margin-right: 12px;
    flex-shrink: 0;
}

/* =====================================
   RESPONSIVE
===================================== */
@media(max-width:767px) {
    .backup-page {
        padding: 10px 0 25px;
    }

    .backup-hero {
        padding: 21px 18px;
        border-radius: 20px;
    }

    .backup-hero h2 {
        font-size: 20px;
    }

    .hero-tags {
        gap: 6px;
    }

    .hero-tags span {
        font-size: 10px;
    }

    .metric-card {
        min-height: 128px;
        border-radius: 20px;
        padding: 17px 18px;
    }

    .metric-number {
        font-size: 21px;
    }

    .operation-card,
    .history-card {
        border-radius: 20px;
    }

    .operation-header,
    .operation-body,
    .history-header {
        padding: 17px 16px;
    }

    .history-header {
        align-items: flex-start;
    }

    .footer-note {
        align-items: flex-start;
        border-radius: 16px;
    }

    .delete-form {
        margin-left: 0;
        margin-top: 6px;
    }
}

@media(max-width:480px) {
    .backup-btn {
        width: 100%;
    }

    .history-count {
        margin-top: 5px;
    }
}
</style>

<div class="backup-page">

    {{-- HERO BANNER --}}
    <div class="backup-hero mb-4">
        <div class="hero-decoration hero-decoration-one"></div>
        <div class="hero-decoration hero-decoration-two"></div>

        <div class="row align-items-center position-relative">
            <div class="col-md-9">
                <div class="hero-kicker">
                    <i class="fas fa-database mr-2"></i>
                    ZAPPAINTPRO DATA SECURITY
                </div>

                <h2>Backup &amp; Restore Center</h2>

                <p>
                    Protect your business data with secure database backups
                    and reliable restoration management.
                </p>

                <div class="hero-tags mt-3">
                    <span><i class="fas fa-shield-alt mr-1"></i> Database Protection</span>
                    <span><i class="fas fa-lock mr-1"></i> Secure Backup Management</span>
                </div>
            </div>

            <div class="col-md-3 d-none d-md-flex justify-content-end">
                <div class="hero-icon">
                    <i class="fas fa-server"></i>
                </div>
            </div>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger custom-alert alert-dismissible fade show">
            <i class="fas fa-exclamation-circle mr-2"></i>
            <strong>Error!</strong> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger custom-alert">
            <strong>
                <i class="fas fa-exclamation-circle mr-2"></i>
                Please check the following:
            </strong>
            <ul class="mb-0 mt-2 pl-4">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- KPI CARDS --}}
    <div class="row mb-3">

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="metric-card metric-total">
                <div class="metric-top">
                    <span class="metric-tag">TOTAL BACKUPS</span>
                    <div class="metric-icon icon-orange">
                        <i class="fas fa-database"></i>
                    </div>
                </div>
                <div class="metric-number">{{ number_format($totalBackups) }}</div>
                <div class="metric-label">Backup Records</div>
                <div class="metric-foot">All recorded backup operations</div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="metric-card metric-completed">
                <div class="metric-top">
                    <span class="metric-tag">SUCCESSFUL</span>
                    <div class="metric-icon icon-green">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <div class="metric-number">{{ number_format($completedCount) }}</div>
                <div class="metric-label">Completed Backups</div>
                <div class="metric-foot">Successfully created backups</div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="metric-card metric-failed">
                <div class="metric-top">
                    <span class="metric-tag">FAILED OPERATIONS</span>
                    <div class="metric-icon icon-red">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                </div>
                <div class="metric-number">{{ number_format($failedCount) }}</div>
                <div class="metric-label">Failed Backups</div>
                <div class="metric-foot">Operations requiring attention</div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="metric-card metric-security">
                <div class="metric-top">
                    <span class="metric-tag">DATA SECURITY</span>
                    <div class="metric-icon icon-blue">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                </div>
                <div class="metric-number">AES-256</div>
                <div class="metric-label">ZIP Encryption</div>
                <div class="metric-foot">Configured backup encryption</div>
            </div>
        </div>

    </div>

    {{-- CREATE BACKUP & RESTORE --}}
    <div class="row">

        {{-- CREATE BACKUP --}}
        <div class="col-lg-6 mb-4">
            <div class="operation-card h-100">

                <div class="operation-header">
                    <div class="operation-icon create-icon">
                        <i class="fas fa-file-archive"></i>
                    </div>
                    <div>
                        <h5>Create Database Backup</h5>
                        <p>Generate a secure database backup</p>
                    </div>
                </div>

                <div class="operation-body">
                    <p class="operation-description">
                        Create a complete backup of your database with
                        automatic AES-256 ZIP encryption. Keep a secure
                        copy of your business data for future recovery.
                    </p>

                    <div class="backup-info info-blue">
                        <div class="info-title">
                            <i class="fas fa-shield-alt mr-1"></i>
                            Secure Backup Protection
                        </div>
                        <div>
                            Every new backup uses the same configured
                            AES-256 ZIP password. Enter the configured
                            password when extracting the backup.
                        </div>
                    </div>

                    <form action="{{ route('backups.store') }}" method="POST">
                        @csrf

                        <button type="submit" class="backup-btn btn-create">
                            <i class="fas fa-database mr-2"></i>
                            Create Backup
                        </button>
                    </form>
                </div>

            </div>
        </div>

        {{-- RESTORE BACKUP --}}
        <div class="col-lg-6 mb-4">
            <div class="operation-card h-100">

                <div class="operation-header">
                    <div class="operation-icon restore-icon">
                        <i class="fas fa-rotate-left"></i>
                    </div>
                    <div>
                        <h5>Restore Database</h5>
                        <p>Restore from an existing backup</p>
                    </div>
                </div>

                <div class="operation-body">

                    <form action="{{ route('backups.restore') }}"
                          method="POST"
                          onsubmit="return confirm('WARNING! This will overwrite the complete database, including all shops and branches. An automatic safety backup will be created first. Do you want to continue?');">

                        @csrf

                        <div class="form-group">
                            <label class="form-label-custom">
                                <i class="fas fa-folder-open mr-1"></i>
                                SELECT BACKUP
                            </label>

                            <select name="backup_id" class="form-control" required>
                                <option value="">Choose a backup</option>

                                @foreach($backups as $backup)
                                    @if($backup->status === 'completed')
                                        <option value="{{ $backup->id }}"
                                            @selected(old('backup_id') == $backup->id)>
                                            {{ $backup->original_name }}
                                            - {{ $backup->created_at->format('d-m-Y h:i A') }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                        <div class="backup-info info-red">
                            <div class="info-title">
                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                Important Database Warning
                            </div>
                            <div>
                                Restoring replaces the complete database.
                                All shops and branches may be affected.
                                An automatic safety backup is created first.
                            </div>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="confirm_restore"
                                   value="1"
                                   id="confirmRestore"
                                   required>

                            <label class="form-check-label small" for="confirmRestore">
                                I understand and confirm full database restoration.
                            </label>
                        </div>

                        <button type="submit"
                                class="backup-btn btn-restore"
                                @if($completedCount === 0) disabled @endif>
                            <i class="fas fa-rotate-left mr-2"></i>
                            Restore Database
                        </button>

                        @if($completedCount === 0)
                            <div class="mt-2" style="font-size:11px; color:var(--bk-muted); font-weight:500;">
                                <i class="fas fa-info-circle mr-1"></i>
                                No completed backups available for restoration.
                            </div>
                        @endif

                    </form>
                </div>

            </div>
        </div>

    </div>

    {{-- BACKUP HISTORY --}}
    <div class="history-card">

        <div class="history-header">
            <div>
                <h5>
                    <span class="history-icon">
                        <i class="fas fa-clock-rotate-left"></i>
                    </span>
                    Backup History
                </h5>
                <p>View, download and delete your previous database backups.</p>
            </div>

            <span class="history-count">
                <i class="fas fa-database mr-2"></i>
                {{ number_format($totalBackups) }} Records
            </span>
        </div>

        <div class="backup-table-wrap">
            <table class="table backup-table">

                <thead>
                    <tr>
                        <th style="width:60px;">#</th>
                        <th style="min-width:220px;">BACKUP NAME</th>
                        <th style="min-width:160px;">DATE &amp; TIME</th>
                        <th style="min-width:110px;">FILE SIZE</th>
                        <th style="min-width:120px;">STATUS</th>
                        <th style="min-width:190px;">ACTION</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($backups as $backup)
                        <tr>
                            <td>
                                <span class="row-number">{{ $loop->iteration }}</span>
                            </td>

                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="backup-file-icon">
                                        <i class="fas fa-file-zipper"></i>
                                    </div>
                                    <div class="backup-name">
                                        {{ $backup->original_name }}
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="backup-date">
                                    <i class="far fa-calendar-alt mr-1"></i>
                                    {{ $backup->created_at->format('d-m-Y') }}
                                </div>
                                <div class="backup-date mt-1">
                                    <i class="far fa-clock mr-1"></i>
                                    {{ $backup->created_at->format('h:i A') }}
                                </div>
                            </td>

                            <td>
                                <span class="backup-size">
                                    {{ number_format($backup->file_size / 1024, 2) }} KB
                                </span>
                            </td>

                            <td>
                                @if($backup->status === 'completed')
                                    <span class="status-badge status-completed">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Completed
                                    </span>
                                @else
                                    <span class="status-badge status-failed">
                                        <i class="fas fa-times-circle mr-1"></i>
                                        Failed
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($backup->status === 'completed')
                                    <a href="{{ route('backups.download', $backup->file_name) }}?v={{ $backup->updated_at->timestamp }}"
                                       class="download-btn">
                                        <i class="fas fa-download mr-1"></i>
                                        Download
                                    </a>
                                @else
                                    <span class="small" style="color:var(--bk-muted); font-weight:600;">
                                        <i class="fas fa-ban mr-1"></i>
                                        Unavailable
                                    </span>
                                @endif

                                <form action="{{ route('backups.destroy', $backup->id) }}"
                                      method="POST"
                                      class="delete-form"
                                      onsubmit="return confirm('Are you sure you want to permanently delete this backup? This action cannot be undone.');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete-btn">
                                        <i class="fas fa-trash-alt mr-1"></i>
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-backup">
                                <div class="empty-backup-icon">
                                    <i class="fas fa-box-open"></i>
                                </div>
                                <div class="empty-backup-title">
                                    No Database Backups Found
                                </div>
                                <div class="small mt-2">
                                    Create your first database backup to get started.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

    {{-- SECURITY FOOTER --}}
    <div class="footer-note mt-4">
        <i class="fas fa-shield-alt"></i>
        <span>
            Database backups are important for business continuity.
            Always keep a secure copy of your latest backup before
            performing major database changes or restoration.
        </span>
    </div>

</div>

@endsection