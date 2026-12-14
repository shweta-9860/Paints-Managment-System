@extends('layouts.app')

@section('title', 'Colour Mixing Formulas')
@section('page_title', 'Colour Mixing Formulas')
@section('page_subtitle', 'Manage shade-wise paint mixing recipes')

@section('content')

<style>
.cmf-index {
    --cmf-ink: #13112b;
    --cmf-muted: #5c647d;
    --cmf-cyan: #06b6d4;
    --cmf-violet: #7c3aed;
    --cmf-magenta: #ec4899;
    --cmf-emerald: #10b981;
    --cmf-cobalt: #2563eb;
    --cmf-border: #dde4ff;

    padding: 14px 5px 30px;
    color: var(--cmf-ink);
    font-family: 'DM Sans', 'Manrope', sans-serif;
}

.cmf-index * {
    box-sizing: border-box;
}

/* 3D TACTILE STUDIO HERO */
.cmf-index .cmf-hero {
    position: relative;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    overflow: hidden;
    padding: 27px 30px;
    margin-bottom: 24px;
    border: 1px solid rgba(255, 255, 255, 0.14);
    border-radius: 24px;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
}

.cmf-index .cmf-hero::before {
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

.cmf-index .cmf-hero::after {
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

.cmf-index .cmf-hero-content,
.cmf-index .cmf-hero-actions {
    position: relative;
    z-index: 2;
}

.cmf-index .cmf-eyebrow {
    color: #e0f7fa;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
    margin-bottom: 8px;
    text-transform: uppercase;
}

.cmf-index .cmf-hero h3 {
    font-family: 'Manrope', sans-serif;
    margin: 0 0 6px;
    font-size: 24px;
    font-weight: 800;
    color: #fff;
    letter-spacing: -0.35px;
}

.cmf-index .cmf-hero p {
    margin: 0;
    color: #cbd5e1;
    font-size: 12.5px;
}

.cmf-index .cmf-hero-actions {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
}

.cmf-index .cmf-hero-icon {
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.35);
    color: #fff;
    font-size: 17px;
    box-shadow:
        0 10px 20px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.cmf-index .cmf-create-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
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
    white-space: nowrap;
    transition: all 0.22s ease;
}

.cmf-index .cmf-create-btn:hover {
    color: #fff !important;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

/* 3D TACTILE CLAY KPI CARDS */
.cmf-index .cmf-stat-card {
    position: relative;
    height: 100%;
    min-height: 132px;
    padding: 21px 22px;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 22px;
    box-shadow:
        0 16px 32px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
        inset 0 -3px 6px rgba(148, 163, 184, 0.14);
    transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
    isolation: isolate;
}

.cmf-index .cmf-stat-card:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow:
        0 24px 40px -12px rgba(30, 27, 75, 0.20),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
        inset 0 -3px 6px rgba(148, 163, 184, 0.16);
}

.cmf-index .cmf-stat-purple {
    background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
}

.cmf-index .cmf-stat-green {
    background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
}

.cmf-index .cmf-stat-red {
    background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
}

.cmf-index .cmf-stat-top {
    position: relative;
    z-index: 1;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.cmf-index .cmf-stat-label {
    color: var(--cmf-muted);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.65px;
    text-transform: uppercase;
}

.cmf-index .cmf-stat-icon {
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

.cmf-index .cmf-purple {
    background: linear-gradient(145deg, #7c3aed, #6d28d9);
    box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.cmf-index .cmf-green {
    background: linear-gradient(145deg, #10b981, #059669);
    box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.cmf-index .cmf-red {
    background: linear-gradient(145deg, #ec4899, #be185d);
    box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.cmf-index .cmf-stat-value {
    font-family: 'Manrope', sans-serif;
    position: relative;
    z-index: 1;
    margin-top: 8px;
    font-size: 27px;
    font-weight: 800;
    line-height: 1.15;
    color: var(--cmf-ink);
    letter-spacing: -0.4px;
}

.cmf-index .cmf-stat-note {
    position: relative;
    z-index: 1;
    margin-top: 6px;
    color: var(--cmf-muted);
    font-size: 11px;
    font-weight: 500;
}

/* TABLE CARD */
.cmf-index .cmf-table-card {
    margin-top: 10px;
    overflow: hidden;
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    transition: box-shadow 0.24s ease;
}

.cmf-index .cmf-table-card:hover {
    box-shadow:
        0 20px 38px -12px rgba(30, 27, 75, 0.18),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
}

.cmf-index .cmf-table-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    flex-wrap: wrap;
    padding: 20px 24px;
    border-bottom: 1px solid var(--cmf-border);
    background: linear-gradient(110deg, #ffffff, #f8faff);
}

.cmf-index .cmf-table-header h5 {
    font-family: 'Manrope', sans-serif;
    margin: 0 0 4px;
    color: var(--cmf-ink);
    font-size: 16px;
    font-weight: 800;
}

.cmf-index .cmf-table-header p {
    margin: 0;
    color: var(--cmf-muted);
    font-size: 11.5px;
    font-weight: 500;
}

.cmf-index .cmf-filter-area {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.cmf-index .cmf-search {
    position: relative;
    min-width: 250px;
}

.cmf-index .cmf-search i {
    position: absolute;
    left: 13px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--cmf-violet);
    font-size: 12.5px;
}

.cmf-index .cmf-search input,
.cmf-index .cmf-filter-area select {
    height: 42px;
    border: 1px solid var(--cmf-border);
    border-radius: 12px;
    background: #fff;
    color: var(--cmf-ink);
    font-size: 12.5px;
    font-weight: 600;
    outline: none;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: all 0.2s ease;
}

.cmf-index .cmf-search input {
    width: 100%;
    padding: 9px 13px 9px 36px;
}

.cmf-index .cmf-filter-area select {
    min-width: 140px;
    padding: 8px 12px;
}

.cmf-index .cmf-search input::placeholder {
    color: #94a3b8;
    font-weight: 500;
}

.cmf-index .cmf-search input:hover,
.cmf-index .cmf-filter-area select:hover {
    border-color: #c7d2fe;
}

.cmf-index .cmf-search input:focus,
.cmf-index .cmf-filter-area select:focus {
    border-color: var(--cmf-violet);
    background: #fff;
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
}

/* TABLE & SCROLLER */
.cmf-index .cmf-table-body-wrap {
    padding: 20px 24px 8px;
}

.cmf-index .cmf-table-wrap {
    width: 100%;
    max-height: 460px;
    overflow: auto;
    border: 1px solid var(--cmf-border);
    border-radius: 14px;
    background: #fff;
    scrollbar-width: thin;
    scrollbar-color: #c7d2fe #f5f7ff;
}

.cmf-index .cmf-table-wrap::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

.cmf-index .cmf-table-wrap::-webkit-scrollbar-track {
    background: #f5f7ff;
    border-radius: 10px;
}

.cmf-index .cmf-table-wrap::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, #06b6d4, #7c3aed);
    border-radius: 10px;
}

.cmf-index .cmf-table-wrap::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(180deg, #7c3aed, #ec4899);
}

.cmf-index .cmf-table {
    width: 100%;
    min-width: 1050px;
    margin: 0;
    background: #fff;
    border-collapse: separate;
    border-spacing: 0;
}

.cmf-index .cmf-table thead th {
    position: sticky;
    top: 0;
    z-index: 3;
    padding: 14px 14px;
    background: #f5f7ff;
    color: var(--cmf-muted);
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.65px;
    white-space: nowrap;
    border-bottom: 1px solid var(--cmf-border);
}

.cmf-index .cmf-table tbody td {
    padding: 14px 14px;
    vertical-align: middle;
    border-top: 1px solid #eef2ff;
    color: var(--cmf-muted);
    font-size: 12.5px;
    font-weight: 600;
}

.cmf-index .cmf-table tbody tr:first-child td {
    border-top: none;
}

.cmf-index .cmf-table tbody tr {
    transition: background 0.18s ease;
}

.cmf-index .cmf-table tbody tr:hover td {
    background: #f8faff;
}

.cmf-index .cmf-code {
    display: inline-block;
    padding: 5px 10px;
    border: 1px solid #ddd6fe;
    border-radius: 9px;
    color: var(--cmf-violet);
    background: #f5f7ff;
    font-weight: 800;
    font-size: 11px;
    white-space: nowrap;
}

.cmf-index .cmf-shade-info {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 155px;
}

.cmf-index .cmf-shade-color {
    width: 34px;
    height: 34px;
    flex-shrink: 0;
    border: 2px solid #fff;
    border-radius: 10px;
    box-shadow:
        0 0 0 1px var(--cmf-border),
        0 4px 10px -3px rgba(30, 27, 75, 0.18);
}

.cmf-index .cmf-shade-info strong {
    font-family: 'Manrope', sans-serif;
    display: block;
    color: var(--cmf-ink);
    font-size: 12.5px;
    font-weight: 800;
}

.cmf-index .cmf-shade-info small {
    display: block;
    margin-top: 2px;
    color: var(--cmf-muted);
    font-size: 10.5px;
    font-weight: 600;
}

.cmf-index .cmf-product-name {
    font-family: 'Manrope', sans-serif;
    color: var(--cmf-ink);
    font-weight: 800;
}

.cmf-index .cmf-sub-text {
    display: block;
    margin-top: 3px;
    color: var(--cmf-muted);
    font-size: 10.5px;
    font-weight: 500;
}

.cmf-index .cmf-pack {
    display: inline-block;
    padding: 5px 10px;
    border: 1px solid #c7d2fe;
    border-radius: 9px;
    color: var(--cmf-cobalt);
    background: #eef2ff;
    font-weight: 800;
    font-size: 11px;
    white-space: nowrap;
}

.cmf-index .cmf-tinter-count {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 10px;
    border: 1px solid #a7f3d0;
    border-radius: 9px;
    color: #065f46;
    background: #d1fae5;
    font-weight: 800;
    font-size: 11px;
    white-space: nowrap;
}

.cmf-index .cmf-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 11px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.cmf-index .cmf-status span {
    width: 6px;
    height: 6px;
    border-radius: 50%;
}

.cmf-index .cmf-status.active {
    color: #065f46;
    background: #d1fae5;
}

.cmf-index .cmf-status.active span {
    background: #059669;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.22);
}

.cmf-index .cmf-status.inactive {
    color: #be185d;
    background: #fce7f3;
}

.cmf-index .cmf-status.inactive span {
    background: #be185d;
}

/* ACTION BUTTONS */
.cmf-index .cmf-actions {
    display: flex;
    align-items: center;
    gap: 6px;
}

.cmf-index .cmf-actions form {
    margin: 0;
}

.cmf-index .cmf-action-btn {
    width: 34px;
    height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    text-decoration: none !important;
    font-size: 11.5px;
    cursor: pointer;
    box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.12);
    transition: all 0.2s ease;
}

.cmf-index .cmf-action-btn:hover {
    transform: translateY(-2px);
}

.cmf-index .cmf-action-btn.edit {
    background: #eef2ff;
    color: var(--cmf-cobalt) !important;
    border: 1px solid #c7d2fe;
}

.cmf-index .cmf-action-btn.edit:hover {
    background: var(--cmf-cobalt);
    color: #fff !important;
}

.cmf-index .cmf-action-btn.delete {
    background: #fce7f3;
    color: #be185d !important;
    border: 1px solid #fbcfe8;
}

.cmf-index .cmf-action-btn.delete:hover {
    color: #fff !important;
    background: #be185d;
    border-color: #be185d;
}

/* EMPTY STATE */
.cmf-index .cmf-empty {
    padding: 48px 20px !important;
    text-align: center;
}

.cmf-index .cmf-empty-icon {
    width: 72px;
    height: 72px;
    display: flex;
    align-items: center;
    justify-content: center;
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

.cmf-index .cmf-empty h5 {
    font-family: 'Manrope', sans-serif;
    color: var(--cmf-ink);
    font-weight: 800;
    font-size: 16px;
}

.cmf-index .cmf-empty p {
    color: var(--cmf-muted);
    font-size: 12.5px;
    font-weight: 500;
}

/* PAGINATION */
.cmf-index .cmf-pagination {
    padding: 16px 24px 20px;
}

.cmf-index .cmf-pagination nav {
    display: flex;
    justify-content: flex-end;
}

.cmf-index .cmf-pagination p {
    color: var(--cmf-muted);
    font-size: 12px;
}

.cmf-index .cmf-pagination .page-link {
    color: var(--cmf-ink);
    border-color: var(--cmf-border);
    border-radius: 10px !important;
    margin: 0 2px;
    font-size: 11.5px;
    font-weight: 700;
    transition: all 0.2s ease;
}

.cmf-index .cmf-pagination .page-item.active .page-link {
    color: #fff;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border-color: transparent;
}

.cmf-index .cmf-pagination .page-link:hover {
    background: #eef2ff;
    border-color: #c7d2fe;
    color: var(--cmf-violet);
}

/* ALERT */
.cmf-index .alert {
    border-radius: 14px;
    font-size: 12.5px;
    font-weight: 600;
}

.cmf-index .alert-success {
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #a7f3d0;
    border-left: 4px solid var(--cmf-emerald);
}

.cmf-index .alert .close {
    color: inherit;
}

/* RESPONSIVE */
@media(max-width: 768px) {
    .cmf-index {
        padding: 10px 0 25px;
    }

    .cmf-index .cmf-hero {
        padding: 21px 18px;
        border-radius: 20px;
        flex-wrap: wrap;
    }

    .cmf-index .cmf-hero h3 {
        font-size: 20px;
    }

    .cmf-index .cmf-hero-actions {
        width: 100%;
        justify-content: space-between;
    }

    .cmf-index .cmf-table-card {
        border-radius: 20px;
    }

    .cmf-index .cmf-table-header {
        align-items: stretch;
        padding: 17px;
    }

    .cmf-index .cmf-table-body-wrap {
        padding: 16px 17px 8px;
    }

    .cmf-index .cmf-filter-area {
        width: 100%;
    }

    .cmf-index .cmf-search {
        min-width: 100%;
    }

    .cmf-index .cmf-filter-area select {
        flex: 1;
    }

    .cmf-index .cmf-pagination {
        padding: 14px 17px 18px;
    }

    .cmf-index .cmf-pagination nav {
        justify-content: center;
    }
}
</style>

@php
    $totalFormulas = $formulas->total();
    $activeFormulas = \App\Models\ColourMixingFormula::where('is_active', true)->count();
    $inactiveFormulas = \App\Models\ColourMixingFormula::where('is_active', false)->count();
@endphp

<div class="cmf-index">

    {{-- HEADER --}}
    <div class="cmf-hero">
        <div class="cmf-hero-content">
            <div class="cmf-eyebrow">
                <i class="fas fa-flask mr-1"></i>
                TINTING &amp; FORMULA STUDIO
            </div>
            <h3>
                <i class="fas fa-flask mr-2"></i>
                Colour Mixing Formulas
            </h3>
            <p>Manage colour recipes, base paints and tinter combinations.</p>
        </div>

        <div class="cmf-hero-actions">
            <div class="cmf-hero-icon">
                <i class="fas fa-palette"></i>
            </div>

            <a href="{{ route('colour-mixing-formulas.create') }}" class="cmf-create-btn">
                <i class="fas fa-plus"></i>
                Create Formula
            </a>
        </div>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="row">

        <div class="col-xl-4 col-md-4 col-12 mb-3">
            <div class="cmf-stat-card cmf-stat-purple">
                <div class="cmf-stat-top">
                    <span class="cmf-stat-label">Total Formulas</span>
                    <div class="cmf-stat-icon cmf-purple">
                        <i class="fas fa-flask"></i>
                    </div>
                </div>
                <div class="cmf-stat-value">{{ $totalFormulas }}</div>
                <div class="cmf-stat-note">Total configured mixing recipes</div>
            </div>
        </div>

        <div class="col-xl-4 col-md-4 col-12 mb-3">
            <div class="cmf-stat-card cmf-stat-green">
                <div class="cmf-stat-top">
                    <span class="cmf-stat-label">Active Formulas</span>
                    <div class="cmf-stat-icon cmf-green">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <div class="cmf-stat-value">{{ $activeFormulas }}</div>
                <div class="cmf-stat-note">Available for tinting operations</div>
            </div>
        </div>

        <div class="col-xl-4 col-md-4 col-12 mb-3">
            <div class="cmf-stat-card cmf-stat-red">
                <div class="cmf-stat-top">
                    <span class="cmf-stat-label">Inactive Formulas</span>
                    <div class="cmf-stat-icon cmf-red">
                        <i class="fas fa-pause-circle"></i>
                    </div>
                </div>
                <div class="cmf-stat-value">{{ $inactiveFormulas }}</div>
                <div class="cmf-stat-note">Currently disabled recipes</div>
            </div>
        </div>

    </div>

    {{-- FORMULA TABLE --}}
    <div class="cmf-table-card">

        <div class="cmf-table-header">
            <div>
                <h5>
                    <i class="fas fa-list-ul mr-2" style="color:var(--cmf-violet)"></i>
                    Formula Records
                </h5>
                <p>View and manage all saved colour mixing formulas.</p>
            </div>

            <div class="cmf-filter-area">

                <div class="cmf-search">
                    <i class="fas fa-search"></i>
                    <input type="text"
                           id="formulaSearch"
                           placeholder="Search formula, shade, product...">
                </div>

                <select id="statusFilter">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>

            </div>
        </div>

        <div class="cmf-table-body-wrap">
            <div class="cmf-table-wrap">

                <table class="cmf-table" id="formulaTable">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Formula Details</th>
                            <th>Colour Shade</th>
                            <th>Base Paint</th>
                            <th>Pack Size</th>
                            <th>Base Quantity</th>
                            <th>Tinters</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($formulas as $formula)

                            <tr class="formula-row"
                                data-status="{{ $formula->is_active ? 'active' : 'inactive' }}">

                                <td>
                                    <span class="text-muted font-weight-bold">
                                        {{ $formulas->firstItem() + $loop->index }}
                                    </span>
                                </td>

                                <td>
                                    <span class="cmf-code">
                                        {{ $formula->formula_code }}
                                    </span>

                                    <span class="cmf-sub-text">
                                        Created {{ $formula->created_at?->format('d M Y') }}
                                    </span>
                                </td>

                                <td>
                                    <div class="cmf-shade-info">

                                        <div class="cmf-shade-color"
                                             style="background-color: {{ $formula->colourShade->hex_color ?? '#ffffff' }}">
                                        </div>

                                        <div>
                                            <strong>
                                                {{ $formula->colourShade->shade_name ?? 'N/A' }}
                                            </strong>

                                            <small>
                                                {{ $formula->colourShade->shade_code ?? '' }}
                                            </small>
                                        </div>

                                    </div>
                                </td>

                                <td>
                                    <span class="cmf-product-name">
                                        {{ $formula->baseProduct->product_name ?? 'N/A' }}
                                    </span>

                                    @if($formula->baseVariant)
                                        <span class="cmf-sub-text">
                                            {{ $formula->baseVariant->variant_name }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="cmf-pack">
                                        {{ $formula->pack_size }}
                                    </span>
                                </td>

                                <td>
                                    <strong style="color:var(--cmf-ink)">
                                        {{ number_format((float)$formula->base_quantity, 3) }}
                                    </strong>
                                    <span class="text-muted">
                                        {{ $formula->base_unit }}
                                    </span>
                                </td>

                                <td>
                                    <span class="cmf-tinter-count">
                                        <i class="fas fa-vial"></i>
                                        {{ $formula->items->count() }}
                                        {{ $formula->items->count() == 1 ? 'Tinter' : 'Tinters' }}
                                    </span>
                                </td>

                                <td>
                                    @if($formula->is_active)
                                        <span class="cmf-status active">
                                            <span></span>
                                            Active
                                        </span>
                                    @else
                                        <span class="cmf-status inactive">
                                            <span></span>
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="cmf-actions">

                                        <a href="{{ route('colour-mixing-formulas.edit', $formula->id) }}"
                                           class="cmf-action-btn edit"
                                           title="Edit Formula">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('colour-mixing-formulas.destroy', $formula->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this formula?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="cmf-action-btn delete"
                                                    title="Delete Formula">
                                                <i class="fas fa-trash"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="cmf-empty">

                                    <div class="cmf-empty-icon">
                                        <i class="fas fa-flask"></i>
                                    </div>

                                    <h5>No Mixing Formulas Found</h5>

                                    <p>
                                        You have not created any colour mixing formulas yet.
                                        Start by creating your first formula.
                                    </p>

                                    <a href="{{ route('colour-mixing-formulas.create') }}"
                                       class="cmf-create-btn mt-2">
                                        <i class="fas fa-plus"></i>
                                        Create First Formula
                                    </a>

                                </td>
                            </tr>

                        @endforelse

                        <tr id="noSearchResults" style="display:none;">
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="fas fa-search fa-2x mb-3 d-block"></i>
                                No matching formulas found.
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>
        </div>

        @if($formulas->hasPages())
            <div class="cmf-pagination">
                {{ $formulas->links() }}
            </div>
        @endif

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('formulaSearch');
    const statusFilter = document.getElementById('statusFilter');
    const rows = document.querySelectorAll('.formula-row');
    const noResults = document.getElementById('noSearchResults');

    function filterFormulas() {

        const searchValue = searchInput.value.toLowerCase().trim();
        const selectedStatus = statusFilter.value;

        let visibleCount = 0;

        rows.forEach(row => {

            const rowText = row.innerText.toLowerCase();
            const rowStatus = row.dataset.status;

            const matchesSearch = rowText.includes(searchValue);
            const matchesStatus = !selectedStatus || rowStatus === selectedStatus;

            const visible = matchesSearch && matchesStatus;

            row.style.display = visible ? '' : 'none';

            if (visible) {
                visibleCount++;
            }
        });

        noResults.style.display = visibleCount === 0 && rows.length > 0 ? '' : 'none';
    }

    searchInput.addEventListener('input', filterFormulas);
    statusFilter.addEventListener('change', filterFormulas);

});
</script>

@endsection