@extends('layouts.app')

@section('title', 'Contractor Management')
@section('page_title', 'Contractor Management')
@section('page_subtitle', 'Manage contractors, contact details and commission rules')

@section('content')

<style>
/* =========================================
   CONTRACTOR MANAGEMENT - 3D TACTILE STUDIO
========================================= */

.contractor-page {
    --cm-ink: #13112b;
    --cm-muted: #5c647d;
    --cm-cyan: #06b6d4;
    --cm-violet: #7c3aed;
    --cm-magenta: #ec4899;
    --cm-emerald: #10b981;
    --cm-cobalt: #2563eb;
    --cm-border: #dde4ff;

    padding: 14px 5px 30px;
    color: var(--cm-ink);
    font-family: 'DM Sans', 'Manrope', sans-serif;
}

.contractor-page * {
    box-sizing: border-box;
}

/* 3D TACTILE STUDIO HERO */
.contractor-page .contractor-hero {
    position: relative;
    overflow: hidden;
    padding: 27px 30px;
    border-radius: 24px;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
}

.contractor-page .contractor-hero:before {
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

.contractor-page .contractor-hero:after {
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

.contractor-page .contractor-hero-content {
    position: relative;
    z-index: 2;
}

.contractor-page .contractor-eyebrow {
    color: #e0f7fa;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
    margin-bottom: 8px;
}

.contractor-page .contractor-title {
    font-family: 'Manrope', sans-serif;
    display: flex;
    align-items: center;
    color: #fff;
    font-size: 24px;
    font-weight: 800;
    margin-bottom: 8px;
    letter-spacing: -0.35px;
}

.contractor-page .contractor-title-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    margin-right: 14px;
    border-radius: 14px;
    color: #fff;
    font-size: 17px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.35);
    box-shadow:
        0 10px 20px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.contractor-page .contractor-subtitle {
    color: #cbd5e1;
    font-size: 12.5px;
    padding-left: 58px;
}

/* PRIMARY CTA BUTTON */
.contractor-page .btn-add-contractor {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 18px;
    min-height: 42px;
    border: 1px solid rgba(255, 255, 255, 0.28);
    border-radius: 13px;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    color: #fff !important;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none !important;
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    transition: all 0.22s ease;
}

.contractor-page .btn-add-contractor:hover {
    color: #fff !important;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

/* ALERTS */
.contractor-page .contractor-alert {
    border-radius: 14px;
    background: #fce7f3;
    color: #be185d;
    border: 1px solid #fbcfe8;
    border-left: 4px solid var(--cm-magenta);
    box-shadow: 0 8px 20px -12px rgba(190, 24, 93, 0.25);
    font-size: 12.5px;
    font-weight: 600;
}

/* =========================================
   3D TACTILE CLAY SUMMARY KPI CARDS
========================================= */

.contractor-page .contractor-summary-card {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    min-height: 132px;
    padding: 21px 22px;
    overflow: hidden;
    border-radius: 22px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
    box-shadow:
        0 16px 32px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
        inset 0 -3px 6px rgba(148, 163, 184, 0.14);
    isolation: isolate;
}

.contractor-page .contractor-summary-card:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow:
        0 24px 40px -12px rgba(30, 27, 75, 0.20),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
        inset 0 -3px 6px rgba(148, 163, 184, 0.16);
}

.contractor-page .summary-purple {
    background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
}

.contractor-page .summary-teal {
    background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
}

.contractor-page .summary-red {
    background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
}

.contractor-page .summary-content {
    position: relative;
    z-index: 2;
}

.contractor-page .summary-label {
    display: block;
    color: var(--cm-muted);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.65px;
    text-transform: uppercase;
    margin-bottom: 7px;
}

.contractor-page .summary-content h3 {
    font-family: 'Manrope', sans-serif;
    color: var(--cm-ink);
    font-size: 27px;
    font-weight: 800;
    margin: 0 0 5px;
    letter-spacing: -0.4px;
}

.contractor-page .summary-content small {
    color: var(--cm-muted);
    font-size: 11px;
    font-weight: 600;
}

.contractor-page .summary-icon {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    border-radius: 14px;
    font-size: 16px;
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.45);
}

.contractor-page .summary-icon.purple {
    background: linear-gradient(145deg, #7c3aed, #6d28d9);
    box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.contractor-page .summary-icon.teal {
    background: linear-gradient(145deg, #10b981, #059669);
    box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.contractor-page .summary-icon.red {
    background: linear-gradient(145deg, #ec4899, #be185d);
    box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.contractor-page .summary-decoration {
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

/* =========================================
   DIRECTORY CARD
========================================= */

.contractor-page .contractor-main-card {
    overflow: hidden;
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    transition: box-shadow 0.24s ease;
}

.contractor-page .contractor-main-card:hover {
    box-shadow:
        0 20px 38px -12px rgba(30, 27, 75, 0.18),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
}

.contractor-page .contractor-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 21px 25px;
    border-bottom: 1px solid var(--cm-border);
    background: linear-gradient(110deg, #ffffff, #f8faff);
}

.contractor-page .directory-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    margin-right: 13px;
    color: #ffffff;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    border-radius: 13px;
    font-size: 16px;
    box-shadow:
        0 8px 16px -6px rgba(124, 58, 237, 0.48),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.contractor-page .contractor-card-header h5 {
    font-family: 'Manrope', sans-serif;
    color: var(--cm-ink);
    font-size: 16px;
    font-weight: 800;
}

.contractor-page .contractor-card-header p {
    color: var(--cm-muted);
    font-size: 11.5px;
}

.contractor-page .directory-count {
    padding: 7px 13px;
    border-radius: 10px;
    background: #f5f7ff;
    border: 1px solid #ddd6fe;
    color: var(--cm-violet);
    font-size: 10.5px;
    font-weight: 800;
}

.contractor-page .contractor-card-body {
    padding: 24px;
}

/* =========================================
   SEARCH AND FILTER
========================================= */

.contractor-page .contractor-filter {
    padding: 18px;
    border-radius: 16px;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    border: 1px solid var(--cm-border);
}

.contractor-page .filter-label {
    display: block;
    color: var(--cm-ink);
    font-size: 11.5px;
    font-weight: 800;
    margin-bottom: 7px;
}

.contractor-page .filter-label i {
    color: var(--cm-violet);
}

.contractor-page .contractor-input-group {
    position: relative;
}

.contractor-page .contractor-input-group > i {
    position: absolute;
    left: 13px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--cm-muted);
    font-size: 12.5px;
    z-index: 2;
}

.contractor-page .contractor-input-group .form-control {
    height: 43px;
    padding-left: 38px;
}

.contractor-page .contractor-input-group .form-control,
.contractor-page .contractor-select {
    border: 1px solid var(--cm-border);
    border-radius: 12px;
    background: #fff;
    color: var(--cm-ink);
    font-size: 12.5px;
    font-weight: 600;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: all 0.2s ease;
}

.contractor-page .contractor-select {
    height: 43px;
    padding-left: 13px;
    cursor: pointer;
}

.contractor-page .contractor-input-group .form-control:hover,
.contractor-page .contractor-select:hover {
    border-color: #c7d2fe;
}

.contractor-page .contractor-input-group .form-control:focus,
.contractor-page .contractor-select:focus {
    border-color: var(--cm-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    outline: none;
}

.contractor-page .contractor-input-group .form-control::placeholder {
    color: #94a3b8;
    font-size: 12px;
    font-weight: 500;
}

.contractor-page .btn-filter-search {
    height: 43px;
    flex: 1;
    border: 1px solid rgba(255, 255, 255, 0.28);
    border-radius: 12px;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    color: #fff;
    font-size: 12px;
    font-weight: 800;
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    transition: all 0.22s ease;
    cursor: pointer;
}

.contractor-page .btn-filter-search:hover {
    color: #fff;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.contractor-page .btn-filter-reset {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 43px;
    height: 43px;
    border: 1px solid var(--cm-border);
    border-radius: 12px;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    color: var(--cm-ink) !important;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    transition: all 0.2s ease;
    text-decoration: none !important;
}

.contractor-page .btn-filter-reset:hover {
    background: #eef2ff;
    color: var(--cm-violet) !important;
    border-color: #c7d2fe;
    transform: translateY(-1px);
}

/* =========================================
   CONTRACTOR TABLE & SCROLLER
========================================= */

.contractor-page .contractor-table-wrapper {
    border: 1px solid var(--cm-border);
    border-radius: 14px;
    background: #fff;
    max-height: 460px;
    overflow: auto;
    scrollbar-width: thin;
    scrollbar-color: #c7d2fe #f5f7ff;
}

.contractor-page .contractor-table-wrapper::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

.contractor-page .contractor-table-wrapper::-webkit-scrollbar-track {
    background: #f5f7ff;
    border-radius: 10px;
}

.contractor-page .contractor-table-wrapper::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, #06b6d4, #7c3aed);
    border-radius: 10px;
}

.contractor-page .contractor-table-wrapper::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(180deg, #7c3aed, #ec4899);
}

.contractor-page .contractor-table {
    margin-bottom: 0;
    min-width: 850px;
    background: #fff;
    border-collapse: separate;
    border-spacing: 0;
}

.contractor-page .contractor-table thead th {
    position: sticky;
    top: 0;
    z-index: 3;
    padding: 14px 13px;
    border-top: 0;
    border-bottom: 1px solid var(--cm-border);
    background: #f5f7ff;
    color: var(--cm-muted);
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.65px;
    white-space: nowrap;
}

.contractor-page .contractor-table tbody td {
    padding: 14px 13px;
    border-top: 1px solid #eef2ff;
    vertical-align: middle;
}

.contractor-page .contractor-table tbody tr {
    transition: background 0.18s ease;
}

.contractor-page .contractor-table tbody tr:hover td {
    background: #f8faff;
}

/* CONTRACTOR NAME */
.contractor-page .contractor-name-cell {
    display: flex;
    align-items: center;
    min-width: 170px;
}

.contractor-page .contractor-avatar {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    flex-shrink: 0;
    margin-right: 11px;
    border-radius: 12px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #fff;
    font-size: 14px;
    font-weight: 800;
    box-shadow: 0 6px 14px -4px rgba(124, 58, 237, 0.45);
}

.contractor-page .contractor-name {
    font-family: 'Manrope', sans-serif;
    color: var(--cm-ink);
    font-size: 13px;
    font-weight: 800;
}

.contractor-page .contractor-code {
    color: var(--cm-muted);
    font-size: 10.5px;
    margin-top: 3px;
    font-weight: 600;
}

/* CONTACT */
.contractor-page .contact-phone {
    color: var(--cm-ink);
    font-size: 12px;
    font-weight: 700;
}

.contractor-page .contact-phone i {
    color: var(--cm-violet);
    font-size: 10.5px;
}

.contractor-page .contact-person {
    color: var(--cm-muted);
    font-size: 11px;
    margin-top: 4px;
    font-weight: 500;
}

.contractor-page .contact-person i {
    color: var(--cm-cyan);
}

/* COMMISSION */
.contractor-page .commission-value {
    font-family: 'Manrope', sans-serif;
    display: inline-block;
    font-size: 14px;
    font-weight: 800;
}

.contractor-page .percentage-commission {
    color: var(--cm-violet);
}

.contractor-page .fixed-commission {
    color: var(--cm-cobalt);
}

.contractor-page .commission-label {
    display: block;
    color: var(--cm-muted);
    font-size: 10.5px;
    margin-top: 3px;
    font-weight: 600;
}

/* STATUS */
.contractor-page .contractor-status {
    display: inline-flex;
    align-items: center;
    padding: 5px 11px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 800;
}

.contractor-page .contractor-status span {
    width: 6px;
    height: 6px;
    margin-right: 6px;
    border-radius: 50%;
}

.contractor-page .active-status {
    color: #065f46;
    background: #d1fae5;
}

.contractor-page .active-status span {
    background: #059669;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.22);
}

.contractor-page .inactive-status {
    color: #475569;
    background: #f1f5f9;
}

.contractor-page .inactive-status span {
    background: #94a3b8;
}

/* ACTIONS */
.contractor-page .contractor-actions {
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.contractor-page .action-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border-radius: 10px;
    font-size: 11.5px;
    transition: all 0.2s ease;
    box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.12);
    text-decoration: none !important;
    cursor: pointer;
}

.contractor-page .view-btn {
    background: #e0f2fe;
    border: 1px solid #bae6fd;
    color: #0284c7 !important;
}

.contractor-page .view-btn:hover {
    background: #0284c7;
    color: #fff !important;
    transform: translateY(-2px);
}

.contractor-page .edit-btn {
    background: #eef2ff;
    border: 1px solid #c7d2fe;
    color: var(--cm-cobalt) !important;
}

.contractor-page .edit-btn:hover {
    background: var(--cm-cobalt);
    color: #fff !important;
    transform: translateY(-2px);
}

.contractor-page .status-btn {
    background: #d1fae5;
    border: 1px solid #a7f3d0;
    color: #059669 !important;
}

.contractor-page .status-btn:hover {
    background: #059669;
    color: #fff !important;
    transform: translateY(-2px);
}

.contractor-page .delete-btn {
    background: #fce7f3;
    border: 1px solid #fbcfe8;
    color: #be185d !important;
}

.contractor-page .delete-btn:hover {
    background: #be185d;
    color: #fff !important;
    transform: translateY(-2px);
}

/* =========================================
   EMPTY STATE
========================================= */

.contractor-page .contractor-empty-state {
    padding: 48px 15px;
    text-align: center;
}

.contractor-page .empty-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 72px;
    height: 72px;
    margin: 0 auto 16px;
    border-radius: 22px;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #fff;
    font-size: 26px;
    box-shadow:
        0 12px 24px -8px rgba(124, 58, 237, 0.45),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.contractor-page .contractor-empty-state h5 {
    font-family: 'Manrope', sans-serif;
    color: var(--cm-ink);
    font-weight: 800;
}

.contractor-page .contractor-empty-state p {
    color: var(--cm-muted);
    font-size: 12px;
    margin-bottom: 18px;
}

/* =========================================
   PAGINATION
========================================= */

.contractor-page .contractor-pagination {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding-top: 20px;
}

.contractor-page .pagination-info {
    color: var(--cm-muted);
    font-size: 11.5px;
    font-weight: 500;
}

.contractor-page .pagination-info strong {
    color: var(--cm-ink);
}

.contractor-page .contractor-pagination .pagination {
    margin-bottom: 0;
    gap: 4px;
}

.contractor-page .contractor-pagination .page-link {
    margin: 0;
    border: 1px solid var(--cm-border);
    border-radius: 10px !important;
    color: var(--cm-ink);
    font-size: 11.5px;
    font-weight: 700;
    transition: all 0.2s ease;
}

.contractor-page .contractor-pagination .page-link:hover {
    background: #eef2ff;
    border-color: #c7d2fe;
    color: var(--cm-violet);
}

.contractor-page .contractor-pagination .page-item.active .page-link {
    border-color: transparent;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    color: #fff;
}

/* =========================================
   RESPONSIVE
========================================= */

@media(max-width: 767px) {

    .contractor-page {
        padding: 10px 0 25px;
    }

    .contractor-page .contractor-hero {
        padding: 21px 18px;
        border-radius: 20px;
    }

    .contractor-page .contractor-title {
        font-size: 20px;
    }

    .contractor-page .contractor-subtitle {
        padding-left: 0;
        margin-top: 6px;
    }

    .contractor-page .contractor-header-action {
        width: 100%;
    }

    .contractor-page .contractor-header-action .btn {
        width: 100%;
    }

    .contractor-page .contractor-card-body {
        padding: 15px;
    }

    .contractor-page .contractor-card-header {
        padding: 17px;
    }

    .contractor-page .contractor-summary-card {
        min-height: 118px;
        padding: 18px;
    }

    .contractor-page .summary-content h3 {
        font-size: 24px;
    }

    .contractor-page .contractor-pagination {
        align-items: flex-start;
        flex-direction: column;
    }

    .contractor-page .contractor-filter-actions {
        width: 100%;
    }
}

@media(max-width: 480px) {

    .contractor-page .contractor-title {
        font-size: 18.5px;
    }

    .contractor-page .contractor-title-icon {
        width: 40px;
        height: 40px;
    }

    .contractor-page .contractor-card-header {
        align-items: flex-start;
        flex-direction: column;
        gap: 13px;
    }

    .contractor-page .directory-count {
        align-self: flex-start;
    }

    .contractor-page .summary-icon {
        width: 42px;
        height: 42px;
        font-size: 15px;
    }
}
</style>

<div class="container-fluid contractor-page">

    {{-- PAGE HEADER --}}
    <div class="contractor-hero mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center contractor-hero-content">

            <div>
                <div class="contractor-eyebrow">
                    <i class="fas fa-layer-group mr-1"></i>
                    BUSINESS MANAGEMENT
                </div>

                <h2 class="contractor-title">
                    <span class="contractor-title-icon">
                        <i class="fas fa-handshake"></i>
                    </span>
                    Contractor Management
                </h2>

                <p class="contractor-subtitle mb-0">
                    Manage contractors, contact details and commission rules
                </p>
            </div>

            <div class="mt-3 mt-md-0 contractor-header-action">
                <a href="{{ route('contractors.create') }}" class="btn btn-add-contractor">
                    <i class="fas fa-plus mr-2"></i>
                    Add Contractor
                </a>
            </div>

        </div>
    </div>

    {{-- ALERTS --}}
    @if($errors->any())
        <div class="alert alert-danger contractor-alert">
            <strong>
                <i class="fas fa-exclamation-circle mr-2"></i>
                Please check the following:
            </strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- SUMMARY CARDS --}}
    <div class="row contractor-summary mb-3">

        {{-- TOTAL CONTRACTORS --}}
        <div class="col-xl-4 col-md-4 col-sm-6 mb-3">
            <div class="contractor-summary-card summary-purple">

                <div class="summary-content">
                    <span class="summary-label">Total Contractors</span>

                    <h3>{{ $contractors->total() }}</h3>

                    <small>
                        <i class="fas fa-users mr-1"></i>
                        Registered contractors
                    </small>
                </div>

                <div class="summary-icon purple">
                    <i class="fas fa-users"></i>
                </div>

                <div class="summary-decoration"></div>
            </div>
        </div>

        {{-- ACTIVE CONTRACTORS --}}
        <div class="col-xl-4 col-md-4 col-sm-6 mb-3">
            <div class="contractor-summary-card summary-teal">

                <div class="summary-content">
                    <span class="summary-label">Active Contractors</span>

                    <h3>
                        {{ $contractors->getCollection()->where('is_active', true)->count() }}
                    </h3>

                    <small>
                        <i class="fas fa-user-check mr-1"></i>
                        Active on this page
                    </small>
                </div>

                <div class="summary-icon teal">
                    <i class="fas fa-user-check"></i>
                </div>

                <div class="summary-decoration"></div>
            </div>
        </div>

        {{-- INACTIVE CONTRACTORS --}}
        <div class="col-xl-4 col-md-4 col-sm-6 mb-3">
            <div class="contractor-summary-card summary-red">

                <div class="summary-content">
                    <span class="summary-label">Inactive Contractors</span>

                    <h3>
                        {{ $contractors->getCollection()->where('is_active', false)->count() }}
                    </h3>

                    <small>
                        <i class="fas fa-user-slash mr-1"></i>
                        Inactive on this page
                    </small>
                </div>

                <div class="summary-icon red">
                    <i class="fas fa-user-slash"></i>
                </div>

                <div class="summary-decoration"></div>
            </div>
        </div>

    </div>

    {{-- CONTRACTOR DIRECTORY --}}
    <div class="contractor-main-card">

        <div class="contractor-card-header">

            <div class="d-flex align-items-center">
                <div class="directory-icon">
                    <i class="fas fa-address-book"></i>
                </div>

                <div>
                    <h5 class="mb-1">Contractor Directory</h5>
                    <p class="mb-0">
                        View and manage your contractor records
                    </p>
                </div>
            </div>

            <span class="directory-count">
                <i class="fas fa-database mr-1"></i>
                {{ $contractors->total() }} Records
            </span>

        </div>

        <div class="contractor-card-body">

            {{-- SEARCH AND FILTER --}}
            <form method="GET"
                  action="{{ route('contractors.index') }}"
                  class="contractor-filter mb-4">

                <div class="row align-items-end">

                    {{-- SEARCH --}}
                    <div class="col-lg-6 col-md-6 mb-3 mb-lg-0">
                        <label class="filter-label">
                            <i class="fas fa-search mr-1"></i>
                            Search Contractors
                        </label>

                        <div class="contractor-input-group">
                            <i class="fas fa-search"></i>

                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Search code, name, phone or contact person..."
                                value="{{ request('search') }}"
                            >
                        </div>
                    </div>

                    {{-- STATUS FILTER --}}
                    <div class="col-lg-3 col-md-3 mb-3 mb-lg-0">
                        <label class="filter-label">
                            <i class="fas fa-filter mr-1"></i>
                            Contractor Status
                        </label>

                        <select name="status" class="form-control contractor-select">

                            <option value="">All Status</option>

                            <option value="active"
                                {{ request('status') === 'active' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="inactive"
                                {{ request('status') === 'inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>
                    </div>

                    {{-- FILTER BUTTONS --}}
                    <div class="col-lg-3 col-md-3">
                        <div class="d-flex contractor-filter-actions">

                            <button type="submit"
                                    class="btn btn-filter-search mr-2">
                                <i class="fas fa-search mr-1"></i>
                                Search
                            </button>

                            <a href="{{ route('contractors.index') }}"
                               class="btn btn-filter-reset"
                               title="Reset Filters">
                                <i class="fas fa-redo"></i>
                            </a>

                        </div>
                    </div>

                </div>
            </form>

            {{-- SCROLLABLE TABLE --}}
            <div class="contractor-table-wrapper">

                <table class="table contractor-table">

                    <thead>
                        <tr>
                            <th>Contractor</th>
                            <th>Contact Details</th>
                            <th>Commission Rule</th>
                            <th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($contractors as $contractor)

                            <tr>

                                {{-- CONTRACTOR --}}
                                <td>
                                    <div class="contractor-name-cell">

                                        <div class="contractor-avatar">
                                            {{ strtoupper(substr($contractor->name ?? 'C', 0, 1)) }}
                                        </div>

                                        <div>
                                            <div class="contractor-name">
                                                {{ $contractor->name }}
                                            </div>

                                            <div class="contractor-code">
                                                <i class="fas fa-fingerprint mr-1"></i>
                                                {{ $contractor->contractor_code ?: 'No code' }}
                                            </div>
                                        </div>

                                    </div>
                                </td>

                                {{-- CONTACT DETAILS --}}
                                <td>
                                    <div class="contact-phone">
                                        <i class="fas fa-phone-alt mr-2"></i>
                                        {{ $contractor->phone ?: '—' }}
                                    </div>

                                    <div class="contact-person">
                                        <i class="fas fa-user mr-2"></i>
                                        {{ $contractor->contact_person ?: 'No contact person' }}
                                    </div>
                                </td>

                                {{-- COMMISSION RULE --}}
                                <td>

                                    @if($contractor->commission_type === 'percentage')

                                        <span class="commission-value percentage-commission">
                                            {{ number_format((float) $contractor->commission_rate, 2) }}%
                                        </span>

                                        <small class="commission-label">
                                            <i class="fas fa-percent mr-1"></i>
                                            Percentage Commission
                                        </small>

                                    @else

                                        <span class="commission-value fixed-commission">
                                            ₹{{ number_format((float) $contractor->commission_rate, 2) }}
                                        </span>

                                        <small class="commission-label">
                                            <i class="fas fa-rupee-sign mr-1"></i>
                                            Fixed Commission
                                        </small>

                                    @endif

                                </td>

                                {{-- STATUS --}}
                                <td>
                                    @if($contractor->is_active)

                                        <span class="contractor-status active-status">
                                            <span></span>
                                            Active
                                        </span>

                                    @else

                                        <span class="contractor-status inactive-status">
                                            <span></span>
                                            Inactive
                                        </span>

                                    @endif
                                </td>

                                {{-- ACTIONS --}}
                                <td class="text-right text-nowrap">

                                    <div class="contractor-actions">

                                        {{-- VIEW --}}
                                        <a href="{{ route('contractors.show', $contractor) }}"
                                           class="action-btn view-btn"
                                           title="View Contractor">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        {{-- EDIT --}}
                                        <a href="{{ route('contractors.edit', $contractor) }}"
                                           class="action-btn edit-btn"
                                           title="Edit Contractor">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        {{-- TOGGLE STATUS --}}
                                        <form action="{{ route('contractors.status', $contractor) }}"
                                              method="POST"
                                              class="d-inline">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="action-btn status-btn"
                                                    title="Toggle Status">

                                                <i class="fas fa-power-off"></i>

                                            </button>

                                        </form>

                                        {{-- DELETE --}}
                                        <form action="{{ route('contractors.destroy', $contractor) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this contractor?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="action-btn delete-btn"
                                                    title="Delete Contractor">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            {{-- EMPTY STATE --}}
                            <tr>
                                <td colspan="5">

                                    <div class="contractor-empty-state">

                                        <div class="empty-icon">
                                            <i class="fas fa-users"></i>
                                        </div>

                                        <h5>No Contractors Found</h5>

                                        <p>
                                            There are no contractor records matching your search.
                                        </p>

                                        <a href="{{ route('contractors.create') }}"
                                           class="btn btn-add-contractor">
                                            <i class="fas fa-plus mr-2"></i>
                                            Add First Contractor
                                        </a>

                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="contractor-pagination">

                <div class="pagination-info">
                    Showing
                    <strong>{{ $contractors->firstItem() ?? 0 }}</strong>
                    to
                    <strong>{{ $contractors->lastItem() ?? 0 }}</strong>
                    of
                    <strong>{{ $contractors->total() }}</strong>
                    records
                </div>

                <div class="contractor-pagination-links">
                    {{ $contractors->appends(request()->query())->links() }}
                </div>

            </div>

        </div>

    </div>

</div>

@endsection
