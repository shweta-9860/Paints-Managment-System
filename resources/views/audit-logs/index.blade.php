@extends('layouts.app')

@section('title', 'Audit Control Center | ZapPaintPro')
@section('page_title', 'Audit Control Center')
@section('page_subtitle', 'Security monitoring, financial activity and system change history')

@section('content')

@php
    $totalLogs = $logs->total();

    $createdCount = $logs->getCollection()->where('action', 'created')->count();
    $updatedCount = $logs->getCollection()->where('action', 'updated')->count();
    $deletedCount = $logs->getCollection()->where('action', 'deleted')->count();

    $actionColors = [
        'created' => [
            'bg' => '#d1fae5',
            'color' => '#065f46',
            'border' => '#a7f3d0',
            'icon' => 'fa-plus'
        ],
        'updated' => [
            'bg' => '#fef3c7',
            'color' => '#b45309',
            'border' => '#fde68a',
            'icon' => 'fa-pen'
        ],
        'deleted' => [
            'bg' => '#fce7f3',
            'color' => '#be185d',
            'border' => '#fbcfe8',
            'icon' => 'fa-trash'
        ],
    ];

    $pageActionTotal = $createdCount + $updatedCount + $deletedCount;

    $createdWidth = $pageActionTotal > 0
        ? ($createdCount / $pageActionTotal) * 100 : 0;

    $updatedWidth = $pageActionTotal > 0
        ? ($updatedCount / $pageActionTotal) * 100 : 0;

    $deletedWidth = $pageActionTotal > 0
        ? ($deletedCount / $pageActionTotal) * 100 : 0;
@endphp

<style>
/* =========================================================
   ZAPPAINTPRO - AUDIT CONTROL CENTER
   3D TACTILE STUDIO THEME
   Bootstrap 4 Compatible
========================================================= */

.audit-pro {
    --au-ink: #13112b;
    --au-muted: #5c647d;
    --au-cyan: #06b6d4;
    --au-violet: #7c3aed;
    --au-magenta: #ec4899;
    --au-emerald: #10b981;
    --au-amber: #f59e0b;
    --au-cobalt: #2563eb;
    --au-border: #dde4ff;

    color: var(--au-ink);
    font-family: 'DM Sans', 'Manrope', sans-serif;
    padding: 14px 5px 30px;
}

.audit-pro * {
    box-sizing: border-box;
}

/* =====================================
   HERO BANNER
===================================== */
.audit-pro .hero {
    position: relative;
    overflow: hidden;
    padding: 27px 30px;
    border-radius: 24px;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    color: #fff;
    margin-bottom: 24px;
}

.audit-pro .hero:before {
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

.audit-pro .hero:after {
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

.audit-pro .hero-content {
    position: relative;
    z-index: 2;
}

.audit-pro .hero-kicker {
    color: #e0f7fa;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
    text-transform: uppercase;
}

.audit-pro .hero-title {
    font-family: 'Manrope', sans-serif;
    font-size: 24px;
    font-weight: 800;
    letter-spacing: -0.35px;
    margin: 7px 0 6px;
    color: #fff;
}

.audit-pro .hero-description {
    color: #cbd5e1;
    font-size: 12.5px;
    margin: 0;
}

.audit-pro .security-pill {
    display: inline-flex;
    align-items: center;
    padding: 7px 13px;
    border: 1px solid rgba(255, 255, 255, 0.22);
    background: rgba(255, 255, 255, 0.12);
    border-radius: 10px;
    color: #fff;
    font-size: 10.5px;
    font-weight: 800;
}

.audit-pro .security-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #34d399;
    box-shadow: 0 0 10px rgba(52, 211, 153, 0.75);
    margin-right: 7px;
}

.audit-pro .hero-icon {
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
.audit-pro .metric-card {
    position: relative;
    overflow: hidden;
    min-height: 138px;
    height: 100%;
    padding: 19px 20px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 22px;
    box-shadow:
        0 16px 32px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
        inset 0 -3px 6px rgba(148, 163, 184, 0.14);
    transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
    isolation: isolate;
}

.audit-pro .metric-card:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow:
        0 24px 40px -12px rgba(30, 27, 75, 0.20),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
        inset 0 -3px 6px rgba(148, 163, 184, 0.16);
}

.audit-pro .metric-top {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.audit-pro .metric-tag {
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.65px;
    color: var(--au-muted);
    text-transform: uppercase;
}

.audit-pro .metric-icon {
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.45);
}

.audit-pro .metric-total .metric-icon {
    background: linear-gradient(145deg, #f59e0b, #d97706);
    box-shadow: 0 10px 20px -6px rgba(245, 158, 11, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.audit-pro .metric-created .metric-icon {
    background: linear-gradient(145deg, #10b981, #059669);
    box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.audit-pro .metric-updated .metric-icon {
    background: linear-gradient(145deg, #ec4899, #db2777);
    box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.audit-pro .metric-deleted .metric-icon {
    background: linear-gradient(145deg, #2563eb, #1d4ed8);
    box-shadow: 0 10px 20px -6px rgba(37, 99, 235, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.audit-pro .metric-number {
    position: relative;
    z-index: 2;
    font-family: 'Manrope', sans-serif;
    font-size: 24px;
    line-height: 1.2;
    font-weight: 800;
    letter-spacing: -0.5px;
    margin-top: 8px;
    color: var(--au-ink);
}

.audit-pro .metric-label {
    position: relative;
    z-index: 2;
    font-size: 11px;
    font-weight: 800;
    color: var(--au-ink);
    margin-top: 4px;
}

.audit-pro .metric-foot {
    position: relative;
    z-index: 2;
    color: var(--au-muted);
    font-size: 10px;
    font-weight: 500;
    margin-top: 3px;
}

.audit-pro .metric-total {
    background: linear-gradient(145deg, #ffffff 0%, #fef3c7 100%);
}

.audit-pro .metric-created {
    background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
}

.audit-pro .metric-updated {
    background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
}

.audit-pro .metric-deleted {
    background: linear-gradient(145deg, #ffffff 0%, #dbeafe 100%);
}

/* =====================================
   SECTION CARDS & DISTRIBUTION
===================================== */
.audit-pro .section-card {
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    overflow: hidden;
}

.audit-pro .section-head {
    padding: 19px 24px;
    background: linear-gradient(110deg, #ffffff, #f8faff);
    border-bottom: 1px solid var(--au-border);
}

.audit-pro .section-heading-icon {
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
    margin-right: 10px;
    box-shadow: 0 8px 16px -6px rgba(124, 58, 237, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.audit-pro .section-title {
    display: flex;
    align-items: center;
    font-family: 'Manrope', sans-serif;
    font-size: 16px;
    font-weight: 800;
    color: var(--au-ink);
    margin: 0;
}

.audit-pro .section-subtitle {
    font-size: 11.5px;
    font-weight: 500;
    color: var(--au-muted);
    margin-top: 4px;
}

.audit-pro .records-badge {
    display: inline-flex;
    align-items: center;
    padding: 6px 13px;
    border-radius: 10px;
    background: #f5f7ff;
    border: 1px solid #ddd6fe;
    color: var(--au-violet);
    font-size: 11px;
    font-weight: 800;
}

.audit-pro .distribution {
    padding: 20px 24px;
}

.audit-pro .distribution-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 13px;
}

.audit-pro .distribution-title {
    display: flex;
    align-items: center;
    font-family: 'Manrope', sans-serif;
    font-size: 13px;
    font-weight: 800;
    color: var(--au-ink);
}

.audit-pro .distribution-caption {
    font-size: 11px;
    font-weight: 600;
    color: var(--au-muted);
}

.audit-pro .distribution-track {
    display: flex;
    width: 100%;
    height: 11px;
    border-radius: 20px;
    overflow: hidden;
    background: #eef2ff;
    border: 1px solid var(--au-border);
    gap: 3px;
}

.audit-pro .distribution-track span {
    min-width: 0;
    transition: width 0.3s ease;
    border-radius: 10px;
}

.audit-pro .distribution-legend {
    display: flex;
    flex-wrap: wrap;
    gap: 18px;
    margin-top: 13px;
}

.audit-pro .legend-item {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 11px;
    color: var(--au-muted);
    font-weight: 700;
}

.audit-pro .legend-dot {
    width: 9px;
    height: 9px;
    border-radius: 3px;
}

/* =====================================
   FILTER PANEL
===================================== */
.audit-pro .filter-panel {
    padding: 20px 24px;
    background: #f8faff;
    border-bottom: 1px solid var(--au-border);
}

.audit-pro .field-label {
    display: block;
    font-size: 10px;
    font-weight: 800;
    color: var(--au-muted);
    letter-spacing: 0.65px;
    text-transform: uppercase;
    margin-bottom: 7px;
}

.audit-pro .form-control {
    height: 43px;
    border: 1px solid var(--au-border);
    background: #fff;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
    color: var(--au-ink);
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: border 0.2s, box-shadow 0.2s;
}

.audit-pro .form-control:hover {
    border-color: #c7d2fe;
}

.audit-pro .form-control:focus {
    border-color: var(--au-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    outline: none;
}

.audit-pro .search-wrap {
    position: relative;
}

.audit-pro .search-wrap i {
    position: absolute;
    top: 15px;
    left: 13px;
    color: var(--au-violet);
    font-size: 12px;
}

.audit-pro .search-wrap input {
    padding-left: 36px;
}

.audit-pro .btn-search {
    height: 43px;
    border: 1px solid rgba(255, 255, 255, 0.28);
    border-radius: 12px;
    padding: 0 12px;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    color: #fff;
    font-size: 11.5px;
    font-weight: 800;
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.45),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    transition: all 0.22s ease;
    cursor: pointer;
}

.audit-pro .btn-search:hover {
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.58),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    color: #fff;
}

.audit-pro .btn-reset {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 38px;
    border: 1px solid var(--au-border);
    border-radius: 11px;
    padding: 7px 14px;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    color: var(--au-ink) !important;
    font-size: 11px;
    font-weight: 800;
    text-decoration: none !important;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    transition: all 0.2s ease;
}

.audit-pro .btn-reset:hover {
    background: #eef2ff;
    border-color: #c7d2fe;
    color: var(--au-violet) !important;
    transform: translateY(-1px);
}

/* =====================================
   SCROLLABLE AUDIT TABLE
===================================== */
.audit-pro .audit-table-wrap {
    width: 100%;
    max-height: 440px;
    overflow: auto;
    background: #fff;
    scrollbar-width: thin;
    scrollbar-color: #c7d2fe #f5f7ff;
}

.audit-pro .audit-table-wrap::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

.audit-pro .audit-table-wrap::-webkit-scrollbar-track {
    background: #f5f7ff;
    border-radius: 10px;
}

.audit-pro .audit-table-wrap::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, #06b6d4, #7c3aed);
    border-radius: 10px;
}

.audit-pro .audit-table-wrap::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(180deg, #7c3aed, #ec4899);
}

.audit-pro .audit-table {
    width: 100%;
    min-width: 1020px;
    margin: 0;
    border-collapse: separate;
    border-spacing: 0;
}

.audit-pro .audit-table thead th {
    position: sticky;
    top: 0;
    z-index: 3;
    background: #f5f7ff;
    border-top: 0;
    border-bottom: 1px solid var(--au-border);
    padding: 14px 15px;
    white-space: nowrap;
    color: var(--au-muted);
    font-size: 10px;
    letter-spacing: 0.65px;
    font-weight: 800;
    text-transform: uppercase;
}

.audit-pro .audit-table tbody td {
    border-top: 1px solid #eef2ff;
    padding: 14px 15px;
    vertical-align: middle;
    font-size: 12px;
    font-weight: 600;
    color: var(--au-muted);
}

.audit-pro .audit-table tbody tr.main-row {
    transition: background 0.18s ease;
}

.audit-pro .audit-table tbody tr.main-row:hover td {
    background: #f8faff;
}

.audit-pro .row-number {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 30px;
    padding: 4px 8px;
    border-radius: 9px;
    background: #f5f7ff;
    border: 1px solid var(--au-border);
    color: var(--au-ink);
    font-size: 11px;
    font-weight: 800;
}

.audit-pro .user-cell {
    display: flex;
    align-items: center;
    gap: 10px;
}

.audit-pro .user-avatar {
    width: 36px;
    height: 36px;
    min-width: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #fff;
    font-size: 13px;
    font-weight: 800;
    box-shadow: 0 6px 14px -6px rgba(124, 58, 237, 0.45);
}

.audit-pro .user-name {
    font-family: 'Manrope', sans-serif;
    font-size: 12px;
    color: var(--au-ink);
    font-weight: 800;
    white-space: nowrap;
}

.audit-pro .sub-text {
    font-size: 10.5px;
    font-weight: 500;
    color: var(--au-muted);
    margin-top: 3px;
}

.audit-pro .module-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 10px;
    border-radius: 9px;
    background: #f5f7ff;
    border: 1px solid #ddd6fe;
    color: var(--au-violet);
    font-size: 10.5px;
    font-weight: 800;
    white-space: nowrap;
}

.audit-pro .action-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 11px;
    border-radius: 9px;
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    white-space: nowrap;
}

.audit-pro .description {
    color: var(--au-ink);
    font-size: 11.5px;
    font-weight: 600;
    line-height: 1.55;
    min-width: 160px;
}

.audit-pro .date-main {
    color: var(--au-ink);
    font-weight: 800;
    font-size: 11.5px;
    white-space: nowrap;
}

.audit-pro .date-time {
    color: var(--au-muted);
    font-size: 10.5px;
    font-weight: 500;
    margin-top: 3px;
}

.audit-pro .ip-label {
    font-family: Consolas, monospace;
    font-size: 11px;
    font-weight: 700;
    color: var(--au-muted);
    white-space: nowrap;
}

.audit-pro .view-change {
    display: inline-flex;
    align-items: center;
    border: 1px solid var(--au-border);
    background: linear-gradient(145deg, #ffffff, #f8faff);
    color: var(--au-ink);
    border-radius: 10px;
    padding: 7px 11px;
    font-size: 10.5px;
    font-weight: 800;
    transition: all 0.2s ease;
    white-space: nowrap;
    cursor: pointer;
    box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.10);
}

.audit-pro .view-change:hover {
    background: #eef2ff;
    border-color: #c7d2fe;
    color: var(--au-violet);
    transform: translateY(-1px);
}

/* =====================================
   CHANGE INSPECTOR
===================================== */
.audit-pro .details-row td {
    background: #f8faff;
    padding: 18px 20px !important;
}

.audit-pro .change-card {
    border: 1px solid var(--au-border);
    border-radius: 16px;
    background: #fff;
    overflow: hidden;
    height: 100%;
    box-shadow: 0 8px 20px -10px rgba(30, 27, 75, 0.10);
}

.audit-pro .change-head {
    padding: 12px 15px;
    background: linear-gradient(110deg, #ffffff, #f8faff);
    border-bottom: 1px solid var(--au-border);
    font-family: 'Manrope', sans-serif;
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: 0.5px;
}

.audit-pro .change-body {
    padding: 12px;
    background: #fff;
}

.audit-pro .json-box {
    margin: 0;
    background: #f5f7ff;
    border: 1px solid var(--au-border);
    border-radius: 11px;
    padding: 12px;
    color: var(--au-ink);
    font-family: Consolas, monospace;
    font-size: 10.5px;
    line-height: 1.65;
    white-space: pre-wrap;
    word-break: break-word;
    max-height: 230px;
    overflow: auto;
}

.audit-pro .metadata {
    color: var(--au-muted);
    font-size: 11px;
    font-weight: 500;
    margin-top: 13px;
    word-break: break-word;
}

/* =====================================
   EMPTY STATE
===================================== */
.audit-pro .empty-state {
    padding: 46px 20px;
    text-align: center;
}

.audit-pro .empty-icon {
    width: 68px;
    height: 68px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 20px;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #fff;
    font-size: 25px;
    margin: 0 auto 14px;
    box-shadow: 0 12px 24px -8px rgba(124, 58, 237, 0.45);
}

.audit-pro .empty-state h5 {
    font-family: 'Manrope', sans-serif;
    font-size: 15px;
    font-weight: 800;
    color: var(--au-ink);
}

.audit-pro .empty-state p {
    color: var(--au-muted);
    font-size: 12px;
    font-weight: 500;
}

/* =========================================================
   AUDIT LOGS - BOOTSTRAP 4 PAGINATION
========================================================= */
.audit-pro .audit-pagination-wrapper {
    min-height: 75px;
    gap: 12px;
}

.audit-pro .audit-pagination-info {
    color: var(--au-muted);
    font-size: 11.5px;
    font-weight: 600;
}

.audit-pro .audit-pagination-info strong {
    color: var(--au-ink);
    font-weight: 800;
}

.audit-pro .audit-pagination {
    display: flex;
    align-items: center;
    justify-content: flex-end;
}

.audit-pro .audit-pagination nav {
    display: flex;
    align-items: center;
}

.audit-pro .audit-pagination .pagination {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 5px;
    margin: 0;
    padding: 0;
}

.audit-pro .audit-pagination .page-item {
    margin: 0;
}

.audit-pro .audit-pagination .page-link {
    min-width: 38px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 7px 11px;
    border: 1px solid var(--au-border);
    border-radius: 10px !important;
    background: #fff;
    color: var(--au-ink);
    font-size: 11.5px;
    font-weight: 800;
    box-shadow: none !important;
    line-height: 1.2;
}

.audit-pro .audit-pagination .page-link:hover {
    background: #eef2ff;
    border-color: #c7d2fe;
    color: var(--au-violet);
}

.audit-pro .audit-pagination .page-item.active .page-link {
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    border-color: transparent;
    color: #fff;
}

.audit-pro .audit-pagination .page-item.disabled .page-link {
    background: #f8faff;
    color: #94a3b8;
    border-color: var(--au-border);
    cursor: not-allowed;
}

.audit-pro .audit-pagination svg {
    width: 14px !important;
    height: 14px !important;
    max-width: 14px !important;
    max-height: 14px !important;
    vertical-align: middle;
}

/* =====================================
   SECURITY FOOTER
===================================== */
.audit-pro .footer-note {
    display: flex;
    align-items: center;
    padding: 15px 18px;
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-left: 4px solid var(--au-violet);
    border-radius: 18px;
    color: var(--au-muted);
    font-size: 11.5px;
    font-weight: 600;
    box-shadow: 0 12px 26px -12px rgba(30, 27, 75, 0.12);
}

.audit-pro .footer-note i {
    font-size: 17px;
    color: var(--au-violet);
    margin-right: 12px;
    flex-shrink: 0;
}

/* =====================================
   RESPONSIVE
===================================== */
@media(max-width:767px) {
    .audit-pro {
        padding: 10px 0 25px;
    }

    .audit-pro .hero {
        padding: 21px 18px;
        border-radius: 20px;
    }

    .audit-pro .hero-title {
        font-size: 20px;
    }

    .audit-pro .hero-icon {
        width: 44px;
        height: 44px;
        font-size: 17px;
        border-radius: 13px;
    }

    .audit-pro .metric-card {
        min-height: 128px;
        padding: 17px 18px;
        border-radius: 20px;
    }

    .audit-pro .metric-number {
        font-size: 21px;
    }

    .audit-pro .section-card {
        border-radius: 20px;
    }

    .audit-pro .section-head,
    .audit-pro .filter-panel,
    .audit-pro .distribution {
        padding: 17px 16px;
    }

    .audit-pro .distribution-legend {
        gap: 11px;
    }

    .audit-pro .footer-note {
        align-items: flex-start;
        border-radius: 16px;
    }

    .audit-pro .audit-pagination-wrapper {
        justify-content: center !important;
        text-align: center;
    }

    .audit-pro .audit-pagination {
        width: 100%;
        justify-content: center;
    }

    .audit-pro .audit-pagination .page-link {
        min-width: 34px;
        height: 34px;
        padding: 6px 9px;
    }
}
</style>

<div class="audit-pro">

    {{-- HERO BANNER --}}
    <div class="hero">
        <div class="hero-content">
            <div class="row align-items-center">

                <div class="col-md-9">
                    <div class="hero-kicker">
                        <i class="fas fa-fingerprint mr-1"></i>
                        ZAPPAINTPRO SECURITY SUITE
                    </div>

                    <h2 class="hero-title">Audit Control Center</h2>

                    <p class="hero-description">
                        Every important action. Every financial change. One secure history.
                    </p>

                    <div class="mt-3">
                        <span class="security-pill">
                            <span class="security-dot"></span>
                            Audit Monitoring Active
                        </span>

                        <span class="security-pill ml-2">
                            <i class="fas fa-lock mr-2"></i>
                            Read Only Records
                        </span>
                    </div>
                </div>

                <div class="col-md-3 d-none d-md-flex justify-content-end">
                    <div class="hero-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- KPI CARDS --}}
    <div class="row mb-3">

        {{-- TOTAL LOGS --}}
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="metric-card metric-total">

                <div class="metric-top">
                    <span class="metric-tag">TOTAL ACTIVITY</span>

                    <div class="metric-icon">
                        <i class="fas fa-layer-group"></i>
                    </div>
                </div>

                <div class="metric-number">
                    {{ number_format($totalLogs) }}
                </div>

                <div class="metric-label">Total Matching Logs</div>

                <div class="metric-foot">
                    Records matching selected filters
                </div>

            </div>
        </div>

        {{-- CREATED --}}
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="metric-card metric-created">

                <div class="metric-top">
                    <span class="metric-tag">NEW RECORDS</span>

                    <div class="metric-icon">
                        <i class="fas fa-plus-circle"></i>
                    </div>
                </div>

                <div class="metric-number">
                    {{ number_format($createdCount) }}
                </div>

                <div class="metric-label">Created Activities</div>

                <div class="metric-foot">
                    Records on current page
                </div>

            </div>
        </div>

        {{-- UPDATED --}}
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="metric-card metric-updated">

                <div class="metric-top">
                    <span class="metric-tag">MODIFICATIONS</span>

                    <div class="metric-icon">
                        <i class="fas fa-pen-to-square"></i>
                    </div>
                </div>

                <div class="metric-number">
                    {{ number_format($updatedCount) }}
                </div>

                <div class="metric-label">Updated Activities</div>

                <div class="metric-foot">
                    Records on current page
                </div>

            </div>
        </div>

        {{-- DELETED --}}
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="metric-card metric-deleted">

                <div class="metric-top">
                    <span class="metric-tag">REMOVALS</span>

                    <div class="metric-icon">
                        <i class="fas fa-trash-alt"></i>
                    </div>
                </div>

                <div class="metric-number">
                    {{ number_format($deletedCount) }}
                </div>

                <div class="metric-label">Deleted Activities</div>

                <div class="metric-foot">
                    Records on current page
                </div>

            </div>
        </div>

    </div>

    {{-- ACTIVITY DISTRIBUTION --}}
    <div class="section-card mb-4">

        <div class="distribution">

            <div class="distribution-head">
                <div class="distribution-title">
                    <i class="fas fa-chart-bar mr-2" style="color:var(--au-violet);"></i>
                    Activity Distribution
                </div>

                <div class="distribution-caption">
                    Current page overview
                </div>
            </div>

            <div class="distribution-track">
                <span style="width:{{ $createdWidth }}%;background:var(--au-emerald);"></span>
                <span style="width:{{ $updatedWidth }}%;background:var(--au-amber);"></span>
                <span style="width:{{ $deletedWidth }}%;background:var(--au-magenta);"></span>
            </div>

            <div class="distribution-legend">

                <div class="legend-item">
                    <span class="legend-dot" style="background:var(--au-emerald);"></span>
                    Created ({{ $createdCount }})
                </div>

                <div class="legend-item">
                    <span class="legend-dot" style="background:var(--au-amber);"></span>
                    Updated ({{ $updatedCount }})
                </div>

                <div class="legend-item">
                    <span class="legend-dot" style="background:var(--au-magenta);"></span>
                    Deleted ({{ $deletedCount }})
                </div>

            </div>

        </div>

    </div>

    {{-- AUDIT HISTORY --}}
    <div class="section-card">

        {{-- SECTION HEADER --}}
        <div class="section-head d-flex justify-content-between align-items-center flex-wrap">

            <div>
                <h5 class="section-title">
                    <span class="section-heading-icon"><i class="fas fa-history"></i></span>
                    Activity Timeline
                </h5>

                <div class="section-subtitle">
                    Detailed history of user actions and business changes
                </div>
            </div>

            <span class="records-badge mt-2 mt-md-0">
                <i class="fas fa-database mr-2"></i>
                {{ number_format($totalLogs) }} Records
            </span>

        </div>

        {{-- ADVANCED FILTERS --}}
        <div class="filter-panel">

            <form method="GET" action="{{ route('audit-logs.index') }}">

                <div class="row">

                    <div class="col-xl-3 col-md-6 mb-3">
                        <label class="field-label">SEARCH ACTIVITIES</label>

                        <div class="search-wrap">
                            <i class="fas fa-search"></i>

                            <input type="text"
                                   name="search"
                                   class="form-control"
                                   placeholder="Description, user, IP..."
                                   value="{{ request('search') }}">
                        </div>
                    </div>

                    <div class="col-xl-2 col-md-6 mb-3">
                        <label class="field-label">MODULE</label>

                        <select name="module" class="form-control">
                            <option value="">All Modules</option>

                            @foreach($modules as $module)
                                <option value="{{ $module }}"
                                    @selected(request('module') == $module)>
                                    {{ $module }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xl-2 col-md-6 mb-3">
                        <label class="field-label">ACTION TYPE</label>

                        <select name="action" class="form-control">
                            <option value="">All Actions</option>

                            @foreach($actions as $action)
                                <option value="{{ $action }}"
                                    @selected(request('action') == $action)>
                                    {{ ucfirst($action) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xl-2 col-md-6 mb-3">
                        <label class="field-label">USER</label>

                        <select name="user_id" class="form-control">
                            <option value="">All Users</option>

                            @foreach($users as $filterUser)
                                <option value="{{ $filterUser->id }}"
                                    @selected(request('user_id') == $filterUser->id)>
                                    {{ $filterUser->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xl-1 col-md-6 mb-3">
                        <label class="field-label">FROM DATE</label>

                        <input type="date"
                               name="from_date"
                               class="form-control"
                               value="{{ request('from_date') }}">
                    </div>

                    <div class="col-xl-1 col-md-6 mb-3">
                        <label class="field-label">TO DATE</label>

                        <input type="date"
                               name="to_date"
                               class="form-control"
                               value="{{ request('to_date') }}">
                    </div>

                    <div class="col-xl-1 col-md-12 mb-3 d-flex align-items-end">
                        <button type="submit" class="btn-search btn-block">
                            <i class="fas fa-filter mr-1"></i>
                            <span class="d-xl-none">Filter</span>
                        </button>
                    </div>

                </div>

                <div class="d-flex justify-content-between align-items-center flex-wrap">

                    <small style="font-size:11px; color:var(--au-muted); font-weight:500;">
                        <i class="fas fa-shield-alt mr-1" style="color:var(--au-violet);"></i>
                        Results are restricted to your authorized shop and branch.
                    </small>

                    <a href="{{ route('audit-logs.index') }}"
                       class="btn-reset mt-2 mt-md-0">

                        <i class="fas fa-redo-alt mr-1"></i>
                        Clear Filters

                    </a>

                </div>

            </form>

        </div>

        {{-- AUDIT TABLE --}}
        <div class="audit-table-wrap">

            <table class="table audit-table">

                <thead>
                    <tr>
                        <th style="width:55px;">#</th>
                        <th style="min-width:165px;">USER / ACTOR</th>
                        <th style="min-width:135px;">MODULE</th>
                        <th style="min-width:105px;">ACTION</th>
                        <th style="min-width:190px;">ACTIVITY DETAILS</th>
                        <th style="min-width:125px;">TIMESTAMP</th>
                        <th style="min-width:115px;">IP ADDRESS</th>
                        <th style="min-width:95px;">CHANGES</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($logs as $log)

                        @php
                            $actionStyle = $actionColors[$log->action] ?? [
                                'bg' => '#f5f7ff',
                                'color' => '#6d28d9',
                                'border' => '#ddd6fe',
                                'icon' => 'fa-bolt'
                            ];

                            $initial = strtoupper(substr($log->user_name ?: 'S', 0, 1));
                            $detailsId = 'audit-details-' . $log->id;
                        @endphp

                        <tr class="main-row">

                            <td>
                                <div class="row-number">
                                    {{ $logs->firstItem() + $loop->index }}
                                </div>
                            </td>

                            <td>
                                <div class="user-cell">

                                    <div class="user-avatar">
                                        {{ $initial }}
                                    </div>

                                    <div>
                                        <div class="user-name">
                                            {{ $log->user_name ?: 'System' }}
                                        </div>

                                        <div class="sub-text">
                                            User ID: {{ $log->user_id ?? 'System' }}
                                        </div>
                                    </div>

                                </div>
                            </td>

                            <td>
                                <span class="module-chip">
                                    <i class="fas fa-cube"></i>
                                    {{ $log->module }}
                                </span>
                            </td>

                            <td>
                                <span class="action-chip"
                                      style="background:{{ $actionStyle['bg'] }};color:{{ $actionStyle['color'] }};border:1px solid {{ $actionStyle['border'] }};">

                                    <i class="fas {{ $actionStyle['icon'] }}"></i>
                                    {{ ucfirst($log->action) }}

                                </span>
                            </td>

                            <td>
                                <div class="description">
                                    {{ $log->description ?: 'System activity recorded' }}
                                </div>

                                @if($log->auditable_type)
                                    <div class="sub-text">
                                        {{ class_basename($log->auditable_type) }}
                                        #{{ $log->auditable_id }}
                                    </div>
                                @endif
                            </td>

                            <td>
                                <div class="date-main">
                                    {{ $log->created_at?->format('d M Y') ?? 'N/A' }}
                                </div>

                                <div class="date-time">
                                    <i class="far fa-clock mr-1"></i>
                                    {{ $log->created_at?->format('h:i:s A') ?? '' }}
                                </div>
                            </td>

                            <td>
                                <span class="ip-label">
                                    {{ $log->ip_address ?: 'N/A' }}
                                </span>
                            </td>

                            <td>
                                <button type="button"
                                        class="view-change"
                                        data-toggle="collapse"
                                        data-target="#{{ $detailsId }}"
                                        aria-expanded="false">

                                    <i class="fas fa-code-branch mr-1"></i>
                                    Inspect

                                </button>
                            </td>

                        </tr>

                        {{-- CHANGE INSPECTOR --}}
                        <tr class="collapse details-row" id="{{ $detailsId }}">

                            <td colspan="8">

                                <div class="row">

                                    <div class="col-lg-6 mb-3 mb-lg-0">

                                        <div class="change-card">

                                            <div class="change-head" style="color:#be185d;">
                                                <i class="fas fa-arrow-left mr-2"></i>
                                                PREVIOUS VALUES
                                            </div>

                                            <div class="change-body">

                                                <pre class="json-box">{{ $log->old_values ? json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : 'No previous values recorded.' }}</pre>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="col-lg-6">

                                        <div class="change-card">

                                            <div class="change-head" style="color:#065f46;">
                                                <i class="fas fa-arrow-right mr-2"></i>
                                                NEW VALUES
                                            </div>

                                            <div class="change-body">

                                                <pre class="json-box">{{ $log->new_values ? json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : 'No new values recorded.' }}</pre>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <div class="row metadata">

                                    <div class="col-md-6">
                                        <i class="fas fa-desktop mr-1"></i>
                                        <strong>Browser:</strong>
                                        {{ $log->user_agent ?: 'N/A' }}
                                    </div>

                                    <div class="col-md-6 text-md-right">
                                        <i class="fas fa-fingerprint mr-1"></i>
                                        <strong>Audit Reference:</strong>
                                        #{{ $log->id }}
                                    </div>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8">

                                <div class="empty-state">

                                    <div class="empty-icon">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>

                                    <h5>No Activity Found</h5>

                                    <p>
                                        No audit records match your selected filters.
                                        Try changing or clearing your filters.
                                    </p>

                                    <a href="{{ route('audit-logs.index') }}"
                                       class="btn-reset">

                                        <i class="fas fa-redo-alt mr-1"></i>
                                        Reset Search

                                    </a>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- UPDATED BOOTSTRAP 4 PAGINATION --}}
        @if($logs->total() > 0)

            <div class="section-head audit-pagination-wrapper d-flex justify-content-between align-items-center flex-wrap" style="border-top:1px solid var(--au-border); border-bottom:0;">

                <div class="audit-pagination-info">

                    Showing
                    <strong>{{ $logs->firstItem() }}</strong>

                    to
                    <strong>{{ $logs->lastItem() }}</strong>

                    of
                    <strong>{{ number_format($logs->total()) }}</strong>

                    records

                </div>

                <div class="audit-pagination mt-2 mt-md-0">

                    {{ $logs->appends(request()->query())->links('pagination::bootstrap-4') }}

                </div>

            </div>

        @endif

    </div>

    {{-- SECURITY FOOTER --}}
    <div class="footer-note mt-4">

        <i class="fas fa-shield-alt"></i>

        <span>
            Audit history is displayed in read-only mode.
            Editing and deletion are not available from this screen.
        </span>

    </div>

</div>

@endsection