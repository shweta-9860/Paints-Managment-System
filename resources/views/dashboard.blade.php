@extends('layouts.app')

@section('title', 'Business Studio')
@section('page_title', 'Business Studio')

@section('page_subtitle')
    <div class="zps-sub-bar">
        <div class="zps-greeting">
            <span class="zps-live-dot"></span>
            Welcome back, <strong>{{ auth()->user()->name ?? 'User' }}</strong> — Studio Floor Live
        </div>
        <div class="zps-date-capsule">
            <i class="far fa-calendar-alt"></i>
            {{ now()->format('d M Y, l') }}
        </div>
    </div>
@endsection

@php
    $sidebarUser = auth()->user();

    $isBranchUser = $sidebarUser
        && $sidebarUser->role === 'branch_user';

    $branchUserModules = $isBranchUser
        ? $sidebarUser->modulePermissions()->pluck('module_key')->toArray()
        : [];

    $canSeeModule = function (string $module) use ($isBranchUser, $branchUserModules): bool {
        return !$isBranchUser || in_array($module, $branchUserModules, true);
    };
@endphp

@push('styles')
<style>
    :root {
        --zps-canvas: #eef2ff;
        --zps-card: #ffffff;
        --zps-ink: #13112b;
        --zps-muted: #5c647d;
        --zps-coral: #ff3b6b;
        --zps-orange: #ff7a18;
        --zps-teal: #00b4a6;
        --zps-cobalt: #2563eb;
        --zps-violet: #7c3aed;
        --zps-amber: #f59e0b;
        --zps-rose: #ec4899;
        --zps-clay-shadow:
            12px 16px 30px rgba(30, 27, 75, 0.09),
            -6px -6px 16px rgba(255, 255, 255, 0.96),
            inset 0 2px 2px rgba(255, 255, 255, 1),
            inset 0 -3px 6px rgba(79, 70, 229, 0.05);
        --zps-clay-hover:
            18px 24px 40px rgba(30, 27, 75, 0.16),
            -6px -6px 18px rgba(255, 255, 255, 1),
            inset 0 2px 3px rgba(255, 255, 255, 1);
    }

    .zps-sub-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        width: 100%;
        font-size: 12px;
        color: var(--zps-muted);
    }

    .zps-greeting {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .zps-greeting strong {
        color: var(--zps-ink);
        font-weight: 800;
    }

    .zps-live-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #00d084;
        box-shadow: 0 0 0 4px rgba(0, 208, 132, 0.24);
    }

    .zps-date-capsule {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 14px;
        border-radius: 14px;
        background: linear-gradient(135deg, #ffffff, #f5f3ff);
        border: 1px solid rgba(124, 58, 237, 0.14);
        color: var(--zps-ink);
        font-size: 11px;
        font-weight: 700;
        box-shadow: var(--zps-clay-shadow);
    }

    .zps-date-capsule i {
        color: var(--zps-coral);
    }

    /* =================================================
       1. 3D TACTILE SHOWROOM BANNER (PAINT SWATCH FAN)
       ================================================= */
    .zps-hero-studio {
        position: relative;
        display: grid;
        grid-template-columns: minmax(0, 1.25fr) minmax(280px, 0.95fr);
        gap: 24px;
        padding: 28px 32px;
        margin-bottom: 24px;
        border-radius: 28px;
        background: linear-gradient(135deg, #ffffff 0%, #fff1f5 48%, #ede9fe 100%);
        border: 1px solid rgba(255, 255, 255, 0.95);
        box-shadow: var(--zps-clay-shadow);
        overflow: hidden;
    }

    .zps-hero-studio::before {
        content: "";
        position: absolute;
        width: 360px;
        height: 360px;
        right: -90px;
        top: -130px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 59, 107, 0.18), rgba(124, 58, 237, 0.10) 55%, transparent 72%);
        pointer-events: none;
    }

    .zps-hero-studio::after {
        content: "";
        position: absolute;
        width: 260px;
        height: 260px;
        left: 28%;
        bottom: -140px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(0, 180, 166, 0.16), transparent 70%);
        pointer-events: none;
    }

    .zps-hero-left {
        position: relative;
        z-index: 2;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .zps-badge-3d {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        width: fit-content;
        padding: 6px 14px;
        border-radius: 999px;
        background: linear-gradient(135deg, #1e1b4b, #312e81);
        color: #ffffff;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.9px;
        text-transform: uppercase;
        box-shadow: 0 10px 20px rgba(30, 27, 75, 0.25);
    }

    .zps-badge-3d i {
        color: #ff7a18;
    }

    .zps-hero-left h2 {
        margin: 14px 0 8px;
        font-family: 'Manrope', sans-serif;
        font-size: 28px;
        font-weight: 800;
        color: var(--zps-ink);
        letter-spacing: -0.6px;
        line-height: 1.2;
    }

    .zps-hero-left h2 span {
        background: linear-gradient(90deg, #ff3b6b 0%, #ff7a18 45%, #7c3aed 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .zps-hero-left p {
        margin: 0 0 20px;
        color: var(--zps-muted);
        font-size: 12px;
        line-height: 1.65;
        max-width: 480px;
    }

    .zps-cta-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .zps-cta-primary {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 12px 21px;
        border-radius: 15px;
        background: linear-gradient(135deg, #ff3b6b 0%, #ff7a18 100%);
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
        box-shadow:
            0 12px 24px -6px rgba(255, 59, 107, 0.50),
            inset 0 2px 2px rgba(255, 255, 255, 0.45),
            inset 0 -3px 0 rgba(190, 24, 93, 0.35);
        transition: transform 0.22s ease, box-shadow 0.22s ease;
    }

    .zps-cta-primary:hover {
        color: #ffffff;
        text-decoration: none;
        transform: translateY(-3px);
        box-shadow: 0 16px 30px -6px rgba(255, 59, 107, 0.62);
    }

    .zps-cta-secondary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 18px;
        border-radius: 15px;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid rgba(37, 99, 235, 0.16);
        color: #1e1b4b;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
        box-shadow: var(--zps-clay-shadow);
        transition: transform 0.22s ease, color 0.2s ease;
    }

    .zps-cta-secondary:hover {
        color: var(--zps-violet);
        text-decoration: none;
        transform: translateY(-3px);
    }

    /* RIGHT SIDE: 3D INTERACTIVE PAINT SWATCH FAN + SLIDE FRAME */
    .zps-hero-right {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 205px;
        perspective: 1100px;
    }

    .zps-swatch-deck {
        position: relative;
        width: 100%;
        height: 205px;
        transform-style: preserve-3d;
        transition: transform 0.25s ease-out;
    }

    .zps-swatch-back-1,
    .zps-swatch-back-2 {
        position: absolute;
        inset: 10px 24px;
        border-radius: 22px;
        transition: transform 0.35s ease;
    }

    .zps-swatch-back-1 {
        background: linear-gradient(135deg, #ff3b6b, #ffb703);
        transform: rotate(-7deg) translate(-16px, 6px) translateZ(-20px);
        box-shadow: 0 14px 28px rgba(255, 59, 107, 0.34);
    }

    .zps-swatch-back-2 {
        background: linear-gradient(135deg, #00b4a6, #3b82f6);
        transform: rotate(6deg) translate(16px, 6px) translateZ(-10px);
        box-shadow: 0 14px 28px rgba(59, 130, 246, 0.32);
    }

    .zps-hero-studio:hover .zps-swatch-back-1 {
        transform: rotate(-11deg) translate(-24px, 4px) translateZ(-20px);
    }

    .zps-hero-studio:hover .zps-swatch-back-2 {
        transform: rotate(10deg) translate(24px, 4px) translateZ(-10px);
    }

    .zps-swatch-main {
        position: absolute;
        inset: 0 18px;
        border-radius: 22px;
        overflow: hidden;
        border: 3px solid #ffffff;
        background: #1e1b4b;
        box-shadow:
            0 22px 40px -10px rgba(30, 27, 75, 0.38),
            inset 0 1px 2px rgba(255, 255, 255, 0.6);
        transform: translateZ(20px);
    }

    .zps-slide-img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0;
        transition: opacity 0.8s ease;
    }

    .zps-slide-img.active {
        opacity: 1;
    }

    .zps-swatch-caption {
        position: absolute;
        left: 12px;
        right: 12px;
        bottom: 12px;
        padding: 9px 12px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(8px);
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 8px 18px rgba(19, 17, 43, 0.18);
    }

    .zps-swatch-caption span {
        font-size: 10px;
        font-weight: 800;
        color: var(--zps-ink);
    }

    .zps-swatch-caption span i {
        color: var(--zps-violet);
    }

    .zps-swatch-dots {
        display: flex;
        gap: 5px;
    }

    .zps-sdot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        border: 0;
        padding: 0;
        background: #cbd5e1;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .zps-sdot.active {
        width: 18px;
        border-radius: 8px;
        background: linear-gradient(90deg, #ff3b6b, #ff7a18);
    }

    /* =================================================
       2. ASYMMETRIC 3D CLAY KPI MATRIX (4 TILES + 2 ORBS)
       ================================================= */
    .zps-metrics-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.5fr) minmax(290px, 0.85fr);
        gap: 20px;
        margin-bottom: 24px;
    }

    .zps-clay-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        perspective: 1000px;
    }

    .zps-clay-card {
        position: relative;
        padding: 20px 22px;
        border-radius: 24px;
        background: var(--zps-card);
        border: 1px solid rgba(255, 255, 255, 0.9);
        box-shadow: var(--zps-clay-shadow);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 132px;
        transform-style: preserve-3d;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .zps-clay-card:hover {
        transform: translateY(-5px) rotateX(2deg);
        box-shadow: var(--zps-clay-hover);
    }

    .zps-clay-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .zps-clay-label {
        font-size: 11px;
        font-weight: 800;
        color: var(--zps-muted);
        text-transform: uppercase;
        letter-spacing: 0.6px;
    }

    .zps-clay-orb {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        color: #ffffff;
        background: var(--orb-bg);
        box-shadow:
            0 10px 18px -4px var(--orb-shadow),
            inset 0 2px 3px rgba(255, 255, 255, 0.65),
            inset 0 -3px 5px rgba(0, 0, 0, 0.22);
        transform: translateZ(16px);
    }

    .zps-clay-val {
        margin-top: 10px;
        font-family: 'Manrope', sans-serif;
        font-size: 24px;
        font-weight: 800;
        color: var(--zps-ink);
        letter-spacing: -0.6px;
    }

    .zps-clay-foot {
        margin-top: 4px;
        font-size: 10px;
        font-weight: 600;
        color: #848ea6;
    }

    /* RIGHT SIDE: 2 STACKED 3D HIGHLIGHT PODS */
    .zps-pod-stack {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .zps-pod-card {
        flex: 1;
        padding: 18px 22px;
        border-radius: 24px;
        background: var(--zps-card);
        border: 1px solid rgba(255, 255, 255, 0.9);
        box-shadow: var(--zps-clay-shadow);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .zps-pod-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--zps-clay-hover);
    }

    .zps-pod-info span {
        display: block;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.7px;
        color: var(--zps-muted);
    }

    .zps-pod-info strong {
        display: block;
        margin: 4px 0 2px;
        font-family: 'Manrope', sans-serif;
        font-size: 24px;
        font-weight: 800;
        color: var(--zps-ink);
    }

    .zps-pod-info small {
        font-size: 10px;
        color: #848ea6;
    }

    .zps-pod-ring {
        width: 60px;
        height: 60px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: #ffffff;
        background: var(--orb-bg);
        box-shadow:
            0 12px 22px -6px var(--orb-shadow),
            inset 0 2px 3px rgba(255, 255, 255, 0.6);
        flex-shrink: 0;
    }

    /* =================================================
       3. 3-COLUMN STUDIO BOARD (ACTIONS | CHART | STOCK)
       ================================================= */
    .zps-board-grid {
        display: grid;
        grid-template-columns: 230px minmax(0, 1.35fr) 310px;
        gap: 20px;
        margin-bottom: 24px;
        align-items: stretch;
    }

    .zps-surface {
        background: var(--zps-card);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 26px;
        box-shadow: var(--zps-clay-shadow);
        padding: 20px;
        display: flex;
        flex-direction: column;
    }

    .zps-surface-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }

    .zps-surface-head h3 {
        margin: 0;
        font-family: 'Manrope', sans-serif;
        font-size: 14px;
        font-weight: 800;
        color: var(--zps-ink);
    }

    .zps-chip-soft {
        padding: 5px 11px;
        border-radius: 999px;
        background: linear-gradient(135deg, #fff1f5, #ede9fe);
        color: var(--zps-violet);
        font-size: 10px;
        font-weight: 800;
    }

    /* VERTICAL 3D ACTION LAUNCHER */
    .zps-launcher-list {
        display: flex;
        flex-direction: column;
        gap: 9px;
        flex: 1;
        justify-content: space-between;
    }

    .zps-launch-btn {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 10px 12px;
        border-radius: 15px;
        background: linear-gradient(145deg, #f8faff, #f1f5ff);
        border: 1px solid #e6ecff;
        color: var(--zps-ink);
        text-decoration: none;
        font-size: 11px;
        font-weight: 800;
        box-shadow: inset 0 1px 0 #ffffff, 0 4px 10px rgba(79, 70, 229, 0.06);
        transition: all 0.2s ease;
    }

    .zps-launch-btn:hover {
        background: linear-gradient(135deg, #1e1b4b, #4338ca);
        border-color: #3730a3;
        color: #ffffff;
        text-decoration: none;
        transform: translateX(4px);
        box-shadow: 0 10px 20px -6px rgba(67, 56, 202, 0.42);
    }

    .zps-launch-ico {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        background: linear-gradient(145deg, #ff3b6b, #ff7a18);
        color: #ffffff;
        box-shadow: 0 5px 12px rgba(255, 59, 107, 0.30);
        flex-shrink: 0;
        transition: transform 0.2s ease, background 0.2s ease;
    }

    .zps-launch-btn:hover .zps-launch-ico {
        background: linear-gradient(145deg, #00d084, #00b4a6);
        transform: scale(1.06);
    }

    /* CHART BOX */
    .zps-chart-holder {
        position: relative;
        flex: 1;
        min-height: 255px;
    }

    /* 3D STOCK CAPSULE METER */
    .zps-stock-cards {
        display: flex;
        flex-direction: column;
        gap: 12px;
        flex: 1;
        justify-content: center;
    }

    .zps-stock-capsule {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 13px 15px;
        border-radius: 18px;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid #edf2ff;
        box-shadow: 0 6px 14px rgba(30, 27, 75, 0.05), inset 0 1px 0 #ffffff;
    }

    .zps-stock-capsule-left {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .zps-cap-dot {
        width: 14px;
        height: 34px;
        border-radius: 999px;
        background: var(--cap-color);
        box-shadow: 0 6px 14px var(--cap-shadow);
    }

    .zps-stock-capsule strong {
        display: block;
        font-size: 12px;
        font-weight: 800;
        color: var(--zps-ink);
    }

    .zps-stock-capsule span {
        font-size: 10px;
        color: var(--zps-muted);
    }

    .zps-cap-num {
        font-family: 'Manrope', sans-serif;
        font-size: 20px;
        font-weight: 800;
        color: var(--zps-ink);
    }

    .zps-stock-cta {
        margin-top: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px;
        border-radius: 14px;
        background: linear-gradient(135deg, #2563eb, #7c3aed);
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        box-shadow: 0 8px 18px -5px rgba(37, 99, 235, 0.45);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .zps-stock-cta:hover {
        color: #ffffff;
        text-decoration: none;
        transform: translateY(-2px);
        box-shadow: 0 12px 22px -5px rgba(124, 58, 237, 0.55);
    }

    /* =================================================
       4. RECENT SALES RECEIPT STRIP (HORIZONTAL CARDS)
       ================================================= */
    .zps-receipt-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 14px;
    }

    .zps-receipt-card {
        position: relative;
        padding: 16px 18px;
        border-radius: 18px;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px dashed #c7d2fe;
        display: flex;
        flex-direction: column;
        gap: 10px;
        transition: transform 0.2s ease, background 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .zps-receipt-card:hover {
        background: #ffffff;
        border-style: solid;
        border-color: #a5b4fc;
        transform: translateY(-3px);
        box-shadow: 0 14px 26px -10px rgba(79, 70, 229, 0.18);
    }

    .zps-receipt-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .zps-inv-tag {
        font-size: 11px;
        font-weight: 800;
        color: var(--zps-cobalt);
    }

    .zps-paid-pill {
        padding: 3px 10px;
        border-radius: 999px;
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #047857;
        font-size: 9px;
        font-weight: 800;
    }

    .zps-receipt-cust {
        font-size: 13px;
        font-weight: 800;
        color: var(--zps-ink);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .zps-receipt-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 8px;
        border-top: 1px solid #e5e7eb;
        font-size: 11px;
        color: var(--zps-muted);
    }

    .zps-receipt-bottom strong {
        font-family: 'Manrope', sans-serif;
        font-size: 14px;
        font-weight: 800;
        color: var(--zps-ink);
    }

    /* SKELETON */
    .dashboard-skeleton {
        display: block;
        margin-bottom: 22px;
        transition: opacity 0.18s ease, visibility 0.18s ease;
    }

    .dashboard-skeleton.is-hidden {
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        height: 0;
        margin: 0;
        overflow: hidden;
    }

    .skeleton-shape {
        position: relative;
        overflow: hidden;
        border-radius: 20px;
        background: #e0e7ff;
    }

    .skeleton-shape::after {
        content: "";
        position: absolute;
        inset: 0;
        transform: translateX(-100%);
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.78), transparent);
        animation: zpsShimmer 1.05s linear infinite;
    }

    @keyframes zpsShimmer {
        100% { transform: translateX(100%); }
    }

    .dashboard-content.is-loading {
        display: none;
    }

    /* RESPONSIVE */
    @media (max-width: 1199px) {
        .zps-board-grid {
            grid-template-columns: 1fr;
        }

        .zps-launcher-list {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 991px) {
        .zps-hero-studio,
        .zps-metrics-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 575px) {
        .zps-clay-grid {
            grid-template-columns: 1fr;
        }

        .zps-launcher-list {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid">

    {{-- SKELETON --}}
    <div class="dashboard-skeleton" id="dashboardSkeleton" aria-hidden="true">
        <div class="skeleton-shape" style="height: 220px; margin-bottom: 20px;"></div>
        <div class="skeleton-shape" style="height: 240px; margin-bottom: 20px;"></div>
        <div class="skeleton-shape" style="height: 280px;"></div>
    </div>

    <div class="dashboard-content is-loading" id="dashboardContent">

        {{-- 1. 3D TACTILE SHOWROOM HERO --}}
        <div class="zps-hero-studio" id="zpsHeroStudio">
            <div class="zps-hero-left">
                <span class="zps-badge-3d">
                    <i class="fas fa-fill-drip"></i>
                    • ZAPPAINTPRO • 
                </span>

                <h2>
                    Welcome Back <span>Admin !</span>
                </h2>

                <p>
                    Instant POS billing, live shade inventory tracking, and real-time profit analytics built exclusively for modern paint stores.
                </p>

                <div class="zps-cta-row">
                    @if($canSeeModule('pos'))
                        <a href="{{ route('pos-billing.index') }}" class="zps-cta-primary">
                            <i class="fas fa-plus-circle"></i>
                            Create New Sale
                        </a>
                    @endif

                   
                </div>
            </div>

            {{-- 3D PAINT SWATCH FAN SLIDER --}}
            <div class="zps-hero-right">
                <div class="zps-swatch-deck" id="zpsSwatchDeck">
                    <div class="zps-swatch-back-1"></div>
                    <div class="zps-swatch-back-2"></div>

                    <div class="zps-swatch-main">
                        <img src="{{ asset('storage/images/color background.png') }}" class="zps-slide-img active" alt="Paint Studio">
                        <img src="{{ asset('storage/images/color2.jpg') }}" class="zps-slide-img" alt="Color Shades">
                        <img src="{{ asset('storage/images/Painting art in progress, a Photo by Beautiful things.jpg') }}" class="zps-slide-img" alt="Art Finishes">

                        <div class="zps-swatch-caption">
                            <span><i class="fas fa-palette mr-1"></i> Shade Gallery</span>
                            <div class="zps-swatch-dots">
                                <button type="button" class="zps-sdot active" aria-label="Slide 1"></button>
                                <button type="button" class="zps-sdot" aria-label="Slide 2"></button>
                                <button type="button" class="zps-sdot" aria-label="Slide 3"></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. ASYMMETRIC 3D CLAY METRIC MATRIX --}}
        <div class="zps-metrics-layout">

            {{-- LEFT 4 CLAY CARDS --}}
            <div class="zps-clay-grid">
                <div class="zps-clay-card" style="--orb-bg: linear-gradient(145deg, #ff3b6b, #ff7a18); --orb-shadow: rgba(255, 59, 107, 0.45);">
                    <div class="zps-clay-head">
                        <span class="zps-clay-label">Today's Sales</span>
                        <div class="zps-clay-orb"><i class="fas fa-shopping-cart"></i></div>
                    </div>
                    <div class="zps-clay-val">₹{{ number_format($todaySales ?? 0, 2) }}</div>
                    <div class="zps-clay-foot">Completed billing today</div>
                </div>

                <div class="zps-clay-card" style="--orb-bg: linear-gradient(145deg, #ec4899, #be185d); --orb-shadow: rgba(236, 72, 153, 0.42);">
                    <div class="zps-clay-head">
                        <span class="zps-clay-label">Today's Expenses</span>
                        <div class="zps-clay-orb"><i class="fas fa-receipt"></i></div>
                    </div>
                    <div class="zps-clay-val">₹{{ number_format($todayExpenses ?? 0, 2) }}</div>
                    <div class="zps-clay-foot">Total expenses logged today</div>
                </div>

                <div class="zps-clay-card" style="--orb-bg: linear-gradient(145deg, #00d084, #009688); --orb-shadow: rgba(0, 180, 166, 0.42);">
                    <div class="zps-clay-head">
                        <span class="zps-clay-label">Today's Profit</span>
                        <div class="zps-clay-orb"><i class="fas fa-chart-line"></i></div>
                    </div>
                    <div class="zps-clay-val">₹{{ number_format($todayProfit ?? 0, 2) }}</div>
                    <div class="zps-clay-foot">Estimated net margin today</div>
                </div>

                <div class="zps-clay-card" style="--orb-bg: linear-gradient(145deg, #3b82f6, #1d4ed8); --orb-shadow: rgba(37, 99, 235, 0.42);">
                    <div class="zps-clay-head">
                        <span class="zps-clay-label">Total Products</span>
                        <div class="zps-clay-orb"><i class="fas fa-box"></i></div>
                    </div>
                    <div class="zps-clay-val">{{ number_format($totalProducts ?? 0) }}</div>
                    <div class="zps-clay-foot">Available in paint catalog</div>
                </div>
            </div>

            {{-- RIGHT 2 STACKED 3D PODS --}}
            <div class="zps-pod-stack">
                <div class="zps-pod-card" style="--orb-bg: linear-gradient(145deg, #8b5cf6, #6d28d9); --orb-shadow: rgba(124, 58, 237, 0.42);">
                    <div class="zps-pod-info">
                        <span>Total Customers</span>
                        <strong>{{ number_format($totalCustomers ?? 0) }}</strong>
                        <small>Registered shop customers & contractors</small>
                    </div>
                    <div class="zps-pod-ring">
                        <i class="fas fa-users"></i>
                    </div>
                </div>

                <div class="zps-pod-card" style="--orb-bg: linear-gradient(145deg, #ffb703, #fb8500); --orb-shadow: rgba(251, 133, 0, 0.42);">
                    <div class="zps-pod-info">
                        <span>Out of Stock</span>
                        <strong>{{ number_format($outOfStock ?? 0) }}</strong>
                        <small>Shades/items requiring restock</small>
                    </div>
                    <div class="zps-pod-ring">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
            </div>

        </div>

        {{-- 3. 3-COLUMN STUDIO BOARD (LAUNCHER | 3D PILLAR CHART | STOCK CAPSULES) --}}
        <div class="zps-board-grid">

            {{-- COL 1: QUICK LAUNCHER --}}
            <div class="zps-surface">
                <div class="zps-surface-head">
                    <h3>Quick Launcher</h3>
                </div>

                <div class="zps-launcher-list">
                    @if($canSeeModule('pos'))
                        <a href="{{ route('pos-billing.index') }}" class="zps-launch-btn">
                            <div class="zps-launch-ico"><i class="fas fa-cash-register"></i></div>
                            <span>New Sale</span>
                        </a>
                    @endif

                    @if($canSeeModule('products'))
                        <a href="{{ route('products.index') }}" class="zps-launch-btn">
                            <div class="zps-launch-ico"><i class="fas fa-box"></i></div>
                            <span>Products</span>
                        </a>
                    @endif

                    @if($canSeeModule('inventory'))
                        <a href="{{ route('inventory.index') }}" class="zps-launch-btn">
                            <div class="zps-launch-ico"><i class="fas fa-warehouse"></i></div>
                            <span>Inventory</span>
                        </a>
                    @endif

                    @if($canSeeModule('customers'))
                        <a href="{{ route('customers.index') }}" class="zps-launch-btn">
                            <div class="zps-launch-ico"><i class="fas fa-users"></i></div>
                            <span>Customers</span>
                        </a>
                    @endif

                    @if($canSeeModule('purchases'))
                        <a href="{{ route('purchase-invoices.index') }}" class="zps-launch-btn">
                            <div class="zps-launch-ico"><i class="fas fa-file-invoice"></i></div>
                            <span>Purchases</span>
                        </a>
                    @endif

                    @if($canSeeModule('reports'))
                        <a href="{{ route('reports.index') }}" class="zps-launch-btn">
                            <div class="zps-launch-ico"><i class="fas fa-chart-line"></i></div>
                            <span>Reports</span>
                        </a>
                    @endif
                </div>
            </div>

            {{-- COL 2: WEEKLY SALES 3D PILLAR CHART --}}
            <div class="zps-surface">
                <div class="zps-surface-head">
                    <h3>Weekly Sales Pulse</h3>
                    <span class="zps-chip-soft"><i class="fas fa-signal mr-1"></i> 7-Day Revenue</span>
                </div>

                <div class="zps-chart-holder">
                    <canvas id="weeklySalesChart"></canvas>
                </div>
            </div>

            {{-- COL 3: STOCK CAPSULE METER --}}
            @if($canSeeModule('inventory'))
                <div class="zps-surface">
                    <div class="zps-surface-head">
                        <h3>Stock Watch</h3>
                        <span class="zps-chip-soft">Live</span>
                    </div>

                    <div class="zps-stock-cards">
                        <div class="zps-stock-capsule" style="--cap-color: linear-gradient(180deg, #ffb703, #fb8500); --cap-shadow: rgba(251, 133, 0, 0.35);">
                            <div class="zps-stock-capsule-left">
                                <div class="zps-cap-dot"></div>
                                <div>
                                    <strong>Low Stock</strong>
                                    <span>Below minimum level</span>
                                </div>
                            </div>
                            <div class="zps-cap-num">{{ number_format($lowStock ?? 0) }}</div>
                        </div>

                        <div class="zps-stock-capsule" style="--cap-color: linear-gradient(180deg, #ff3b6b, #be185d); --cap-shadow: rgba(255, 59, 107, 0.35);">
                            <div class="zps-stock-capsule-left">
                                <div class="zps-cap-dot"></div>
                                <div>
                                    <strong>Out of Stock</strong>
                                    <span>Zero quantity items</span>
                                </div>
                            </div>
                            <div class="zps-cap-num">{{ number_format($outOfStock ?? 0) }}</div>
                        </div>

                        <div class="zps-stock-capsule" style="--cap-color: linear-gradient(180deg, #00d084, #2563eb); --cap-shadow: rgba(37, 99, 235, 0.35);">
                            <div class="zps-stock-capsule-left">
                                <div class="zps-cap-dot"></div>
                                <div>
                                    <strong>Total Catalog</strong>
                                    <span>Active shop products</span>
                                </div>
                            </div>
                            <div class="zps-cap-num">{{ number_format($totalProducts ?? 0) }}</div>
                        </div>
                    </div>

                    <a href="{{ route('inventory.index') }}" class="zps-stock-cta">
                        Open Inventory Manager <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            @endif

        </div>

       {{-- 4. PAINT STUDIO QUICK WORKBENCH (REPLACES RECENT SALES) --}}
        <div class="zps-surface">
            <div class="zps-surface-head">
                <h3>Paint Studio Workbench</h3>
                @if($canSeeModule('colour_shades'))
                    <a href="{{ route('colour-shades.index') }}" class="zps-chip-soft" style="text-decoration: none;">
                        Explore Shades <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                @endif
            </div>

            <div class="zps-receipt-grid">
                @if($canSeeModule('colour_shades'))
                    <a href="{{ route('colour-shades.index') }}" class="zps-receipt-card" style="text-decoration: none;">
                        <div class="zps-receipt-top">
                            <span class="zps-inv-tag" style="color: #0891b2;"><i class="fas fa-droplet mr-1"></i> SHADES</span>
                            <span class="zps-paid-pill" style="background: linear-gradient(135deg, #cffafe, #a5f3fc); color: #0e7490;">
                                {{ number_format($totalShades ?? ($totalProducts ?? 0)) }} Active
                            </span>
                        </div>
                        <div class="zps-receipt-cust">Colour Shades Catalog</div>
                        <div class="zps-receipt-bottom">
                            <span>Browse interior & exterior shades</span>
                            <strong style="color: #0891b2;"><i class="fas fa-arrow-right"></i></strong>
                        </div>
                    </a>
                @endif

                @if($canSeeModule('paint_finishes'))
                    <a href="{{ route('paint-finishes.index') }}" class="zps-receipt-card" style="text-decoration: none;">
                        <div class="zps-receipt-top">
                            <span class="zps-inv-tag" style="color: #7c3aed;"><i class="fas fa-palette mr-1"></i> FINISHES</span>
                            <span class="zps-paid-pill" style="background: linear-gradient(135deg, #ede9fe, #ddd6fe); color: #6d28d9;">
                                Matte • Gloss • Satin
                            </span>
                        </div>
                        <div class="zps-receipt-cust">Paint Finishes</div>
                        <div class="zps-receipt-bottom">
                            <span>Surface sheen & finish types</span>
                            <strong style="color: #7c3aed;"><i class="fas fa-arrow-right"></i></strong>
                        </div>
                    </a>
                @endif

                @if($canSeeModule('colour_mixing'))
                    <a href="{{ route('colour-mixing-formulas.index') }}" class="zps-receipt-card" style="text-decoration: none;">
                        <div class="zps-receipt-top">
                            <span class="zps-inv-tag" style="color: #db2777;"><i class="fas fa-flask mr-1"></i> TINTING</span>
                            <span class="zps-paid-pill" style="background: linear-gradient(135deg, #fce7f3, #fbcfe8); color: #be185d;">
                                Formulas
                            </span>
                        </div>
                        <div class="zps-receipt-cust">Colour Mixing Formulas</div>
                        <div class="zps-receipt-bottom">
                            <span>Custom tinting & base ratios</span>
                            <strong style="color: #db2777;"><i class="fas fa-arrow-right"></i></strong>
                        </div>
                    </a>
                @endif

                @if($canSeeModule('paint_calculator'))
                    <a href="{{ route('paint-calculator.index') }}" class="zps-receipt-card" style="text-decoration: none;">
                        <div class="zps-receipt-top">
                            <span class="zps-inv-tag" style="color: #2563eb;"><i class="fas fa-calculator mr-1"></i> ESTIMATOR</span>
                            <span class="zps-paid-pill" style="background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #1d4ed8;">
                                Sq.Ft / Litres
                            </span>
                        </div>
                        <div class="zps-receipt-cust">Paint Calculator</div>
                        <div class="zps-receipt-bottom">
                            <span>Wall area & litre requirement</span>
                            <strong style="color: #2563eb;"><i class="fas fa-arrow-right"></i></strong>
                        </div>
                    </a>
                @endif
            </div>
        </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // 1. Skeleton hide
    const skeleton = document.getElementById('dashboardSkeleton');
    const content = document.getElementById('dashboardContent');

    window.setTimeout(function () {
        if (content) content.classList.remove('is-loading');
        if (skeleton) skeleton.classList.add('is-hidden');
    }, 200);

    // 2. 3D Swatch Fan Tilt on Mouse Move
    const studio = document.getElementById('zpsHeroStudio');
    const deck = document.getElementById('zpsSwatchDeck');

    if (studio && deck && window.matchMedia('(pointer: fine)').matches) {
        studio.addEventListener('mousemove', function (e) {
            const rect = studio.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width - 0.5;
            const y = (e.clientY - rect.top) / rect.height - 0.5;
            deck.style.transform = `rotateY(${x * 16}deg) rotateX(${-y * 12}deg)`;
        });

        studio.addEventListener('mouseleave', function () {
            deck.style.transform = 'rotateY(0deg) rotateX(0deg)';
        });
    }

    // 3. Swatch Slideshow
    const imgs = document.querySelectorAll('.zps-slide-img');
    const dots = document.querySelectorAll('.zps-sdot');

    if (imgs.length > 0) {
        let cur = 0;
        let t = null;

        function setSlide(i) {
            cur = (i + imgs.length) % imgs.length;
            imgs.forEach((el, idx) => el.classList.toggle('active', idx === cur));
            dots.forEach((d, idx) => d.classList.toggle('active', idx === cur));
        }

        function startLoop() {
            if (t) clearInterval(t);
            t = setInterval(() => setSlide(cur + 1), 4500);
        }

        dots.forEach((dot, idx) => {
            dot.addEventListener('click', () => { setSlide(idx); startLoop(); });
        });

        startLoop();
    }

    // 4. 3D Capsule Bar Chart
    const chartEl = document.getElementById('weeklySalesChart');
    if (chartEl && typeof Chart !== 'undefined') {
        const ctx = chartEl.getContext('2d');
        const labels = @json($weeklySalesLabels ?? []);
        const data = @json($weeklySalesData ?? []);

        const grad = ctx.createLinearGradient(0, 0, 0, 260);
        grad.addColorStop(0, '#ff3b6b');
        grad.addColorStop(0.5, '#7c3aed');
        grad.addColorStop(1, '#00b4a6');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Sales (₹)',
                    data: data,
                    backgroundColor: grad,
                    borderRadius: 12,
                    borderSkipped: false,
                    maxBarThickness: 32
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e1b4b',
                        padding: 12,
                        cornerRadius: 12,
                        displayColors: false,
                        callbacks: {
                            label: ctx => 'Sales: ₹' + Number(ctx.parsed.y || 0).toLocaleString('en-IN', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            })
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#5c647d', font: { size: 11, weight: '700' } }
                    },
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        grid: { color: '#eef2ff' },
                        ticks: {
                            color: '#5c647d',
                            font: { size: 11 },
                            callback: v => '₹' + Number(v).toLocaleString('en-IN')
                        }
                    }
                }
            }
        });
    }
});
</script>
@endpush