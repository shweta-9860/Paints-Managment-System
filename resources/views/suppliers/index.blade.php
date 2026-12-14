@extends('layouts.app')

@section('title', 'Suppliers Management')
@section('page_title', 'Suppliers Management')
@section('page_subtitle', 'Manage supplier profiles, GST details and payment information')

@section('content')

<div class="container-fluid py-4 supplier-index-page">

<style>
/* =========================================================
   ZAPPAINTPRO - SUPPLIER MANAGEMENT
   3D Tactile Studio | Bootstrap 4 | AdminLTE
========================================================= */

.supplier-index-page {
    --sp-ink: #13112b;
    --sp-muted: #5c647d;
    --sp-cyan: #06b6d4;
    --sp-violet: #7c3aed;
    --sp-magenta: #ec4899;
    --sp-emerald: #10b981;
    --sp-cobalt: #2563eb;
    --sp-border: #dde4ff;
    color: var(--sp-ink);
    font-family: 'DM Sans', 'Manrope', sans-serif;
}

.supplier-index-page * {
    box-sizing: border-box;
}

/* 3D TACTILE STUDIO HERO */
.supplier-index-page .sp-hero {
    position: relative;
    overflow: hidden;
    padding: 28px 30px;
    border-radius: 24px;
    color: #fff;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
}

.supplier-index-page .sp-hero:before {
    content: "";
    position: absolute;
    width: 240px;
    height: 240px;
    right: 115px;
    top: -120px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
    pointer-events: none;
}

.supplier-index-page .sp-hero:after {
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

.supplier-index-page .sp-hero-content {
    position: relative;
    z-index: 2;
}

.supplier-index-page .sp-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #e0f7fa;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
    margin-bottom: 10px;
}

.supplier-index-page .sp-hero h2 {
    font-family: 'Manrope', sans-serif;
    font-size: 25px;
    font-weight: 800;
    letter-spacing: -0.35px;
    color: #fff;
    margin: 0 0 8px;
}

.supplier-index-page .sp-hero p {
    color: #cbd5e1;
    font-size: 12.5px;
    margin: 0;
    max-width: 550px;
}

.supplier-index-page .sp-hero-icon {
    width: 44px;
    height: 44px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.35);
    margin-right: 10px;
    font-size: 17px;
    box-shadow:
        0 10px 20px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

/* BUTTONS */
.supplier-index-page .sp-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 18px;
    min-height: 42px;
    border-radius: 13px;
    border: 1px solid transparent;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none !important;
    cursor: pointer;
    transition: all 0.22s ease;
}

.supplier-index-page .sp-btn-primary {
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    border-color: rgba(255, 255, 255, 0.28);
    color: #ffffff !important;
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
}

.supplier-index-page .sp-btn-primary:hover {
    color: #ffffff !important;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.supplier-index-page .sp-btn-secondary {
    background: linear-gradient(145deg, #ffffff, #f8faff);
    color: var(--sp-ink) !important;
    border-color: var(--sp-border);
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
}

.supplier-index-page .sp-btn-secondary:hover {
    background: #eef2ff;
    color: var(--sp-violet) !important;
    border-color: #c7d2fe;
    transform: translateY(-1px);
}

/* 3D TACTILE CLAY STAT CARDS */
.supplier-index-page .sp-stat-card {
    position: relative;
    overflow: hidden;
    min-height: 132px;
    padding: 20px;
    border-radius: 22px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    background: #fff;
    box-shadow:
        0 16px 32px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
        inset 0 -3px 6px rgba(148, 163, 184, 0.14);
    transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
    isolation: isolate;
}

.supplier-index-page .sp-stat-card:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow:
        0 24px 40px -12px rgba(30, 27, 75, 0.20),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
        inset 0 -3px 6px rgba(148, 163, 184, 0.16);
}

.supplier-index-page .sp-stat-card:after {
    content: "";
    position: absolute;
    z-index: -1;
    width: 105px;
    height: 105px;
    right: -30px;
    bottom: -34px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.36);
    pointer-events: none;
}

.supplier-index-page .sp-stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
    z-index: 2;
}

.supplier-index-page .sp-stat-label {
    color: var(--sp-muted);
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.65px;
}

.supplier-index-page .sp-stat-value {
    font-family: 'Manrope', sans-serif;
    font-size: 28px;
    font-weight: 800;
    color: var(--sp-ink);
    margin-top: 12px;
    line-height: 1.1;
    letter-spacing: -0.4px;
    position: relative;
    z-index: 2;
}

.supplier-index-page .sp-stat-icon {
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    font-size: 16px;
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.45);
}

.supplier-index-page .sp-stat-total {
    background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
}
.supplier-index-page .sp-stat-total .sp-stat-icon {
    background: linear-gradient(145deg, #7c3aed, #ec4899);
    box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.supplier-index-page .sp-stat-active {
    background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
}
.supplier-index-page .sp-stat-active .sp-stat-icon {
    background: linear-gradient(145deg, #10b981, #059669);
    box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.supplier-index-page .sp-stat-inactive {
    background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
}
.supplier-index-page .sp-stat-inactive .sp-stat-icon {
    background: linear-gradient(145deg, #ec4899, #be185d);
    box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

/* MAIN CARD */
.supplier-index-page .sp-card {
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    overflow: hidden;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    transition: box-shadow 0.24s ease;
}

.supplier-index-page .sp-card:hover {
    box-shadow:
        0 20px 38px -12px rgba(30, 27, 75, 0.18),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
}

.supplier-index-page .sp-card-header {
    padding: 20px 24px;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    border-bottom: 1px solid #e0e7ff;
}

.supplier-index-page .sp-card-title {
    font-family: 'Manrope', sans-serif;
    color: var(--sp-ink);
    font-size: 16px;
    font-weight: 800;
    margin: 0;
}

.supplier-index-page .sp-card-title i {
    color: var(--sp-violet);
    margin-right: 8px;
}

.supplier-index-page .sp-card-subtitle {
    color: var(--sp-muted);
    font-size: 11px;
    margin-top: 5px;
}

/* FILTERS */
.supplier-index-page .sp-filter-area {
    padding: 18px 24px;
    background: #ffffff;
    border-bottom: 1px solid #e0e7ff;
}

.supplier-index-page .sp-label {
    display: block;
    color: var(--sp-ink);
    font-size: 11.5px;
    font-weight: 800;
    margin-bottom: 7px;
}

.supplier-index-page .sp-input {
    width: 100%;
    height: 43px;
    border: 1px solid var(--sp-border);
    border-radius: 12px;
    padding: 9px 13px;
    color: var(--sp-ink);
    background: #ffffff;
    outline: none;
    font-size: 12.5px;
    font-weight: 600;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: all 0.2s ease;
}

.supplier-index-page .sp-input:hover {
    border-color: #c7d2fe;
}

.supplier-index-page .sp-input:focus {
    border-color: var(--sp-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
}

.supplier-index-page .sp-input::placeholder {
    color: #94a3b8;
    font-weight: 500;
}

.supplier-index-page .sp-filter-btn {
    height: 43px;
    padding: 0 18px;
    border-radius: 12px;
    border: 1px solid rgba(255, 255, 255, 0.28);
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    color: #fff;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    box-shadow:
        0 8px 18px -6px rgba(37, 99, 235, 0.48),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    transition: all 0.2s ease;
}

.supplier-index-page .sp-filter-btn:hover {
    transform: translateY(-1px);
    box-shadow:
        0 12px 22px -6px rgba(124, 58, 237, 0.58),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.supplier-index-page .sp-reset-btn {
    height: 43px;
    padding: 0 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    border: 1px solid var(--sp-border);
    border-radius: 12px;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    color: var(--sp-ink) !important;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none !important;
    box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.08);
    transition: all 0.2s ease;
}

.supplier-index-page .sp-reset-btn:hover {
    background: #eef2ff;
    color: var(--sp-violet) !important;
    border-color: #c7d2fe;
}

/* TABLE */
.supplier-index-page .sp-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.supplier-index-page .sp-table {
    width: 100%;
    min-width: 1050px;
    margin: 0;
    border-collapse: separate;
    border-spacing: 0;
}

.supplier-index-page .sp-table thead th {
    background: #f5f7ff;
    color: var(--sp-muted);
    padding: 14px 15px;
    border-top: 1px solid var(--sp-border);
    border-bottom: 1px solid var(--sp-border);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.65px;
    text-transform: uppercase;
    white-space: nowrap;
}

.supplier-index-page .sp-table tbody td {
    padding: 15px;
    border-top: 1px solid #eef2ff;
    vertical-align: middle;
    font-size: 12px;
    color: var(--sp-muted);
    background: #ffffff;
}

.supplier-index-page .sp-table tbody tr {
    transition: background 0.18s ease;
}

.supplier-index-page .sp-table tbody tr:hover td {
    background: #f8faff;
}

.supplier-index-page .sp-supplier-name {
    font-family: 'Manrope', sans-serif;
    color: var(--sp-ink);
    font-size: 13px;
    font-weight: 800;
    margin-bottom: 5px;
}

.supplier-index-page .sp-supplier-code {
    display: inline-flex;
    padding: 4px 9px;
    border-radius: 9px;
    background: #f5f7ff;
    border: 1px solid #ddd6fe;
    color: var(--sp-violet);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.3px;
}

.supplier-index-page .sp-contact {
    color: var(--sp-ink);
    font-weight: 700;
    margin-bottom: 4px;
}

.supplier-index-page .sp-muted {
    color: var(--sp-muted);
    font-size: 11px;
}

.supplier-index-page .sp-gstin {
    color: var(--sp-ink);
    font-weight: 800;
    font-size: 11px;
    letter-spacing: 0.3px;
}

.supplier-index-page .sp-balance {
    font-family: 'Manrope', sans-serif;
    color: var(--sp-ink);
    font-weight: 800;
    font-size: 12.5px;
}

.supplier-index-page .sp-balance-type {
    display: inline-block;
    margin-top: 5px;
    padding: 4px 8px;
    border-radius: 8px;
    font-size: 9px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.supplier-index-page .sp-payable {
    background: #fef3c7;
    color: #92400e;
}

.supplier-index-page .sp-advance {
    background: #d1fae5;
    color: #065f46;
}

/* STATUS */
.supplier-index-page .sp-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 11px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.25px;
}

.supplier-index-page .sp-status:before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
}

.supplier-index-page .sp-status-active {
    background: #d1fae5;
    color: #065f46;
}
.supplier-index-page .sp-status-active:before {
    background: #10b981;
}

.supplier-index-page .sp-status-inactive {
    background: #fce7f3;
    color: #be185d;
}
.supplier-index-page .sp-status-inactive:before {
    background: #ec4899;
}

/* ACTIONS */
.supplier-index-page .sp-actions {
    display: flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
}

.supplier-index-page .sp-action-btn {
    width: 34px;
    height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    border: 1px solid transparent;
    text-decoration: none !important;
    cursor: pointer;
    box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.12);
    transition: all 0.2s ease;
}

.supplier-index-page .sp-action-edit {
    background: #eef2ff;
    border-color: #c7d2fe;
    color: var(--sp-cobalt) !important;
}
.supplier-index-page .sp-action-edit:hover {
    background: var(--sp-cobalt);
    color: #fff !important;
    transform: translateY(-2px);
}

.supplier-index-page .sp-action-ledger {
    background: #d1fae5;
    border-color: #a7f3d0;
    color: #059669 !important;
}
.supplier-index-page .sp-action-ledger:hover {
    background: #059669;
    color: #fff !important;
    transform: translateY(-2px);
}

.supplier-index-page .sp-action-delete {
    background: #fce7f3;
    border-color: #fbcfe8;
    color: #be185d;
}
.supplier-index-page .sp-action-delete:hover {
    background: #be185d;
    color: #fff;
    transform: translateY(-2px);
}

/* EMPTY STATE */
.supplier-index-page .sp-empty {
    padding: 55px 20px;
    text-align: center;
}

.supplier-index-page .sp-empty-icon {
    width: 74px;
    height: 74px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 17px;
    border-radius: 22px;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #ffffff;
    font-size: 27px;
    box-shadow:
        0 12px 24px -8px rgba(124, 58, 237, 0.45),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.supplier-index-page .sp-empty h5 {
    font-family: 'Manrope', sans-serif;
    color: var(--sp-ink);
    font-size: 16px;
    font-weight: 800;
    margin-bottom: 7px;
}

.supplier-index-page .sp-empty p {
    color: var(--sp-muted);
    font-size: 12px;
    margin-bottom: 18px;
}

/* FOOTER */
.supplier-index-page .sp-card-footer {
    padding: 15px 24px;
    background: #f8faff;
    border-top: 1px solid #e0e7ff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.supplier-index-page .sp-record-info {
    color: var(--sp-muted);
    font-size: 11.5px;
    font-weight: 600;
}

/* PAGINATION */
.supplier-index-page .sp-card-footer nav {
    margin: 0;
}

.supplier-index-page .sp-card-footer .pagination {
    margin: 0;
    gap: 4px;
}

.supplier-index-page .sp-card-footer .page-link {
    min-width: 32px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px !important;
    border: 1px solid var(--sp-border);
    background: #ffffff;
    color: var(--sp-ink);
    font-size: 11.5px;
    font-weight: 700;
    padding: 5px 10px;
    box-shadow: none;
}

.supplier-index-page .sp-card-footer .page-link:hover {
    background: #eef2ff;
    color: var(--sp-violet);
}

.supplier-index-page .sp-card-footer .page-item.active .page-link {
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border-color: transparent;
    color: #fff;
}

.supplier-index-page .sp-card-footer .page-item.disabled .page-link {
    color: #94a3b8;
    background: #f8faff;
}

.supplier-index-page .sp-card-footer nav svg,
.supplier-index-page .sp-card-footer .pagination svg {
    width: 15px !important;
    height: 15px !important;
}

/* ALERT */
.supplier-index-page .sp-alert {
    border-radius: 14px;
    font-size: 12.5px;
    font-weight: 600;
    box-shadow: 0 8px 20px -12px rgba(30, 27, 75, 0.14);
}

/* RESPONSIVE */
@media(max-width: 767px) {
    .supplier-index-page .sp-hero {
        padding: 22px 18px;
        border-radius: 20px;
    }

    .supplier-index-page .sp-hero h2 {
        font-size: 22px;
    }

    .supplier-index-page .sp-stat-card {
        min-height: 114px;
        padding: 16px;
        border-radius: 18px;
    }

    .supplier-index-page .sp-stat-value {
        font-size: 24px;
    }

    .supplier-index-page .sp-card {
        border-radius: 20px;
    }

    .supplier-index-page .sp-card-header,
    .supplier-index-page .sp-filter-area {
        padding: 17px 15px;
    }

    .supplier-index-page .sp-card-footer {
        padding: 15px;
        align-items: flex-start;
        flex-direction: column;
    }

    .supplier-index-page .sp-card-footer nav {
        max-width: 100%;
        overflow-x: auto;
    }
}
</style>

{{-- HERO --}}
<div class="sp-hero mb-4">
    <div class="sp-hero-content d-flex justify-content-between align-items-center flex-wrap">

        <div>
            <div class="sp-eyebrow">
                <i class="fas fa-truck"></i>
                PURCHASES & PROCUREMENT
            </div>

            <h2>
                <span class="sp-hero-icon">
                    <i class="fas fa-users"></i>
                </span>
                Supplier Management
            </h2>

            <p>
                Manage supplier profiles, contact information, GST details,
                opening balances and payment terms.
            </p>
        </div>

        <div class="mt-3 mt-md-0">
            <a href="{{ route('suppliers.create') }}" class="sp-btn sp-btn-primary">
                <i class="fas fa-plus-circle"></i>
                Add New Supplier
            </a>
        </div>

    </div>
</div>

{{-- FLASH MESSAGES --}}


@if(session('error'))
    <div class="alert alert-danger sp-alert mb-4">
        <i class="fas fa-exclamation-circle mr-2"></i>
        {{ session('error') }}
    </div>
@endif

{{-- STATISTICS --}}
<div class="row mb-4">

    <div class="col-lg-4 col-md-4 col-12 mb-3">
        <div class="sp-stat-card sp-stat-total">
            <div class="sp-stat-top">
                <div class="sp-stat-label">Total Suppliers</div>
                <div class="sp-stat-icon">
                    <i class="fas fa-truck"></i>
                </div>
            </div>
            <div class="sp-stat-value">
                {{ number_format($totalSuppliers) }}
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-4 col-12 mb-3">
        <div class="sp-stat-card sp-stat-active">
            <div class="sp-stat-top">
                <div class="sp-stat-label">Active Suppliers</div>
                <div class="sp-stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
            <div class="sp-stat-value">
                {{ number_format($activeSuppliers) }}
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-4 col-12 mb-3">
        <div class="sp-stat-card sp-stat-inactive">
            <div class="sp-stat-top">
                <div class="sp-stat-label">Inactive Suppliers</div>
                <div class="sp-stat-icon">
                    <i class="fas fa-user-slash"></i>
                </div>
            </div>
            <div class="sp-stat-value">
                {{ number_format($inactiveSuppliers) }}
            </div>
        </div>
    </div>

</div>

{{-- SUPPLIER LIST --}}
<div class="sp-card">

    <div class="sp-card-header d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h5 class="sp-card-title">
                <i class="fas fa-address-book"></i>
                Supplier Directory
            </h5>
            <div class="sp-card-subtitle">
                View and manage all registered suppliers.
            </div>
        </div>

        <div class="mt-2 mt-md-0">
            <span class="sp-supplier-code">
                {{ number_format($suppliers->total()) }} RECORDS
            </span>
        </div>
    </div>

    {{-- SEARCH & FILTER --}}
    <div class="sp-filter-area">

        <form method="GET" action="{{ route('suppliers.index') }}">
            <div class="row align-items-end">

                <div class="col-lg-6 col-md-6 mb-2 mb-md-0">
                    <label class="sp-label">Search Suppliers</label>

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           class="sp-input"
                           placeholder="Search code, supplier name, contact, mobile or GSTIN...">
                </div>

                <div class="col-lg-3 col-md-3 mb-2 mb-md-0">
                    <label class="sp-label">Supplier Status</label>

                    <select name="status" class="sp-input">
                        <option value="">All Suppliers</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>

                <div class="col-lg-3 col-md-3">
                    <div class="d-flex" style="gap:7px;">
                        <button type="submit" class="sp-filter-btn flex-grow-1">
                            <i class="fas fa-search mr-1"></i>
                            Search
                        </button>

                        <a href="{{ route('suppliers.index') }}" class="sp-reset-btn">
                            <i class="fas fa-redo"></i>
                            Reset
                        </a>
                    </div>
                </div>

            </div>
        </form>

    </div>

    {{-- TABLE --}}
    <div class="sp-table-wrap">

        <table class="sp-table">

            <thead>
                <tr>
                    <th style="width:65px;">#</th>
                    <th>Supplier Details</th>
                    <th>Contact Information</th>
                    <th>GST / PAN</th>
                    <th>Location</th>
                    <th>Opening Balance</th>
                    <th>Status</th>
                    <th style="width:125px;">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($suppliers as $index => $supplier)

                    <tr>

                        {{-- SERIAL NUMBER --}}
                        <td>
                            <span class="sp-muted">
                                {{ $suppliers->firstItem() + $index }}
                            </span>
                        </td>

                        {{-- SUPPLIER DETAILS --}}
                        <td>
                            <div class="sp-supplier-name">
                                {{ $supplier->supplier_name }}
                            </div>

                            <span class="sp-supplier-code">
                                {{ $supplier->supplier_code }}
                            </span>

                            @if($supplier->contact_person)
                                <div class="sp-muted mt-2">
                                    <i class="fas fa-user mr-1"></i>
                                    {{ $supplier->contact_person }}
                                </div>
                            @endif
                        </td>

                        {{-- CONTACT --}}
                        <td>
                            @if($supplier->phone)
                                <div class="sp-contact">
                                    <i class="fas fa-phone-alt mr-1"></i>
                                    {{ $supplier->phone }}
                                </div>
                            @endif

                            @if($supplier->alternate_phone)
                                <div class="sp-muted mb-1">
                                    <i class="fas fa-phone mr-1"></i>
                                    {{ $supplier->alternate_phone }}
                                </div>
                            @endif

                            @if($supplier->email)
                                <div class="sp-muted">
                                    <i class="fas fa-envelope mr-1"></i>
                                    {{ $supplier->email }}
                                </div>
                            @endif

                            @if(!$supplier->phone && !$supplier->alternate_phone && !$supplier->email)
                                <span class="sp-muted">No contact details</span>
                            @endif
                        </td>

                        {{-- GST / PAN --}}
                        <td>
                            @if($supplier->gstin)
                                <div class="sp-gstin">
                                    {{ $supplier->gstin }}
                                </div>
                            @else
                                <div class="sp-muted">GSTIN not added</div>
                            @endif

                            @if($supplier->pan)
                                <div class="sp-muted mt-1">
                                    PAN: {{ $supplier->pan }}
                                </div>
                            @endif
                        </td>

                        {{-- LOCATION --}}
                        <td>
                            @if($supplier->city || $supplier->state)
                                <div class="sp-contact">
                                    <i class="fas fa-map-marker-alt mr-1"></i>
                                    {{ $supplier->city ?: '' }}
                                </div>

                                @if($supplier->state)
                                    <div class="sp-muted">
                                        {{ $supplier->state }}
                                    </div>
                                @endif

                                @if($supplier->pincode)
                                    <div class="sp-muted">
                                        PIN: {{ $supplier->pincode }}
                                    </div>
                                @endif
                            @else
                                <span class="sp-muted">Location not added</span>
                            @endif
                        </td>

                        {{-- OPENING BALANCE --}}
                        <td>
                            <div class="sp-balance">
                                ₹{{ number_format((float)$supplier->opening_balance, 2) }}
                            </div>

                            @if($supplier->opening_balance_type === 'advance')
                                <span class="sp-balance-type sp-advance">
                                    Advance
                                </span>
                            @else
                                <span class="sp-balance-type sp-payable">
                                    Payable
                                </span>
                            @endif

                            <div class="sp-muted mt-1">
                                {{ $supplier->payment_terms_days ?? 0 }} Days Credit
                            </div>
                        </td>

                        {{-- STATUS --}}
                        <td>
                            @if($supplier->is_active)
                                <span class="sp-status sp-status-active">
                                    Active
                                </span>
                            @else
                                <span class="sp-status sp-status-inactive">
                                    Inactive
                                </span>
                            @endif
                        </td>

                        {{-- ACTIONS --}}
                        <td>
                            <div class="sp-actions">

                                {{-- EDIT --}}
                                <a href="{{ route('suppliers.edit', $supplier->id) }}"
                                   class="sp-action-btn sp-action-edit"
                                   title="Edit Supplier">
                                    <i class="fas fa-edit"></i>
                                </a>

                                {{-- LEDGER --}}
                                @if(\Illuminate\Support\Facades\Route::has('suppliers.ledger'))
                                    <a href="{{ route('suppliers.ledger', $supplier->id) }}"
                                       class="sp-action-btn sp-action-ledger"
                                       title="Supplier Ledger">
                                        <i class="fas fa-book-open"></i>
                                    </a>
                                @endif

                                {{-- DELETE --}}
                                <form action="{{ route('suppliers.destroy', $supplier->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this supplier? This action cannot be undone.');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="sp-action-btn sp-action-delete"
                                            title="Delete Supplier">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8">

                            <div class="sp-empty">

                                <div class="sp-empty-icon">
                                    <i class="fas fa-truck"></i>
                                </div>

                                @if(request()->filled('search') || request()->filled('status'))
                                    <h5>No Matching Suppliers Found</h5>
                                    <p>
                                        No suppliers match your search or selected status.
                                        Try changing your filters.
                                    </p>

                                    <a href="{{ route('suppliers.index') }}"
                                       class="sp-btn sp-btn-secondary">
                                        <i class="fas fa-redo"></i>
                                        Clear Filters
                                    </a>
                                @else
                                    <h5>No Suppliers Added Yet</h5>
                                    <p>
                                        Start by adding your first supplier to manage
                                        purchases and supplier payments.
                                    </p>

                                    <a href="{{ route('suppliers.create') }}"
                                       class="sp-btn sp-btn-primary">
                                        <i class="fas fa-plus-circle"></i>
                                        Add First Supplier
                                    </a>
                                @endif

                            </div>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION --}}
    @if($suppliers->total() > 0)

        <div class="sp-card-footer">

            <div class="sp-record-info">
                Showing
                <strong>{{ $suppliers->firstItem() }}</strong>
                to
                <strong>{{ $suppliers->lastItem() }}</strong>
                of
                <strong>{{ $suppliers->total() }}</strong>
                suppliers
            </div>

            <div>
                {{ $suppliers->onEachSide(1)->links('pagination::bootstrap-4') }}
            </div>

        </div>

    @endif

</div>

</div>

@endsection