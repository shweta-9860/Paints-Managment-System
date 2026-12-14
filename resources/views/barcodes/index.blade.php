@extends('layouts.app')

@section('title', 'Barcode Management')
@section('page_title', 'Barcode Management')
@section('page_subtitle', 'Manage, preview and print product barcodes')

@push('styles')
<style>
/* =========================================
   ZAPPAINTPRO - BARCODE MANAGEMENT
   3D Tactile Studio Theme (Cyan + Violet + Magenta)
========================================= */

:root {
    --bm-ink: #13112b;
    --bm-muted: #5c647d;
    --bm-cyan: #06b6d4;
    --bm-violet: #7c3aed;
    --bm-magenta: #ec4899;
    --bm-emerald: #10b981;
    --bm-cobalt: #2563eb;
}

.barcode-wrapper {
    padding: 5px 0 35px;
    color: var(--bm-ink);
    font-family: 'DM Sans', 'Inter', sans-serif;
    animation: barcodePageEnter .4s ease;
}

@keyframes barcodePageEnter {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* =========================================
   3D STUDIO HERO BANNER
========================================= */

.barcode-hero {
    position: relative;
    overflow: hidden;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 25px;
    padding: 27px 32px;
    margin-bottom: 24px;
    border-radius: 24px;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    color: #ffffff;
}

.barcode-hero:before {
    content: "";
    position: absolute;
    width: 240px;
    height: 240px;
    right: 100px;
    top: -120px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
    pointer-events: none;
}

.barcode-hero:after {
    content: "";
    position: absolute;
    width: 200px;
    height: 200px;
    right: -40px;
    bottom: -105px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(236, 72, 153, 0.25), transparent 70%);
    pointer-events: none;
}

.barcode-hero-content {
    position: relative;
    z-index: 2;
}

.barcode-hero-label {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 12px;
    margin-bottom: 11px;
    border: 1px solid rgba(255, 255, 255, 0.20);
    border-radius: 30px;
    background: rgba(255, 255, 255, 0.10);
    color: #67e8f9;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.barcode-hero h2 {
    margin: 0 0 8px;
    color: #ffffff;
    font-family: 'Manrope', sans-serif;
    font-size: 24px;
    font-weight: 800;
    letter-spacing: -0.4px;
}

.barcode-hero p {
    margin: 0;
    color: #cbd5e1;
    font-size: 12.5px;
}

.barcode-hero-art {
    position: relative;
    z-index: 2;
    width: 78px;
    height: 78px;
    min-width: 78px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(255, 255, 255, 0.35);
    border-radius: 22px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    color: #ffffff;
    font-size: 32px;
    box-shadow:
        0 12px 24px -6px rgba(124, 58, 237, 0.58),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

/* =========================================
   3D TACTILE CLAY SUMMARY CARDS
========================================= */

.barcode-summary {
    position: relative;
    overflow: hidden;
    min-height: 148px;
    height: 100%;
    padding: 20px 21px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 22px;
    box-shadow:
        0 16px 32px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
        inset 0 -3px 6px rgba(148, 163, 184, 0.14);
    transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
    isolation: isolate;
}

.barcode-summary:after {
    content: "";
    position: absolute;
    width: 110px;
    height: 110px;
    right: -32px;
    bottom: -36px;
    background: rgba(255, 255, 255, 0.36);
    border-radius: 50%;
    z-index: -1;
}

.barcode-summary:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow:
        0 24px 40px -12px rgba(30, 27, 75, 0.20),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
        inset 0 -3px 6px rgba(148, 163, 184, 0.16);
}

.barcode-summary.products-card {
    background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
}

.barcode-summary.variants-card {
    background: linear-gradient(145deg, #ffffff 0%, #e0e7ff 100%);
}

.barcode-summary.total-card {
    background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
}

.summary-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
    z-index: 2;
}

.summary-top-label {
    color: var(--bm-muted);
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.65px;
}

.summary-icon {
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 15px;
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.45);
    font-size: 17px;
}

.products-card .summary-icon {
    background: linear-gradient(145deg, #06b6d4, #2563eb);
    box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.55), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.variants-card .summary-icon {
    background: linear-gradient(145deg, #2563eb, #7c3aed);
    box-shadow: 0 10px 20px -6px rgba(37, 99, 235, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.total-card .summary-icon {
    background: linear-gradient(145deg, #ec4899, #be185d);
    box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.summary-number {
    position: relative;
    z-index: 2;
    margin-top: 12px;
    color: var(--bm-ink);
    font-family: 'Manrope', sans-serif;
    font-size: 27px;
    line-height: 1.15;
    font-weight: 800;
    letter-spacing: -0.5px;
}

.summary-label {
    position: relative;
    z-index: 2;
    margin-top: 5px;
    color: var(--bm-muted);
    font-size: 10.5px;
    font-weight: 600;
}

/* =========================================
   MAIN BARCODE PANEL
========================================= */

.barcode-panel {
    overflow: hidden;
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
}

.barcode-panel-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    padding: 21px 24px;
    border-bottom: 1px solid #e0e7ff;
    background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
}

.barcode-panel-title {
    display: flex;
    align-items: center;
    gap: 11px;
    margin-bottom: 4px;
    color: var(--bm-ink);
    font-family: 'Manrope', sans-serif;
    font-size: 16.5px;
    font-weight: 800;
}

.barcode-panel-title-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 13px;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #ffffff;
    font-size: 16px;
    box-shadow: 0 8px 18px -6px rgba(124, 58, 237, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.barcode-panel-subtitle {
    color: var(--bm-muted);
    font-size: 11.5px;
}

.barcode-record-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 14px;
    border: 1px solid #ddd6fe;
    border-radius: 30px;
    background: #ede9fe;
    color: var(--bm-violet);
    font-size: 11px;
    font-weight: 800;
}

/* =========================================
   TOOLBAR
========================================= */

.barcode-toolbar {
    padding: 21px 24px 10px;
    border-bottom: 1px solid #e0e7ff;
    background: #f8faff;
}

.barcode-toolbar label {
    display: block;
    margin-bottom: 8px;
    color: var(--bm-ink);
    font-size: 11px;
    font-weight: 800;
}

.barcode-toolbar label i {
    color: var(--bm-violet);
}

.barcode-toolbar .form-control {
    height: 42px;
    border: 1px solid #dde4ff;
    border-radius: 11px;
    background: #ffffff;
    color: var(--bm-ink);
    font-size: 12px;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: all 0.2s ease;
}

.barcode-toolbar .form-control:focus {
    border-color: var(--bm-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
}

.barcode-toolbar .form-control.bg-white {
    display: flex;
    align-items: center;
    color: var(--bm-violet);
    font-weight: 800;
}

/* =========================================
   3D BUTTONS
========================================= */

.barcode-btn {
    min-height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 0 15px;
    border: 1px solid transparent;
    border-radius: 11px;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none !important;
    transition: all 0.22s ease;
    cursor: pointer;
}

.barcode-btn:hover {
    transform: translateY(-2px);
}

.barcode-btn-search,
.barcode-btn-print {
    color: #ffffff !important;
    border: 1px solid rgba(255, 255, 255, 0.28);
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
        inset 0 -2px 4px rgba(30, 27, 75, 0.25);
}

.barcode-btn-search:hover,
.barcode-btn-print:hover {
    color: #ffffff !important;
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.barcode-btn-reset {
    border: 1px solid #dde4ff;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    color: var(--bm-ink) !important;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
}

.barcode-btn-reset:hover {
    border-color: #c7d2fe;
    background: #eef2ff;
    color: var(--bm-violet) !important;
}

.barcode-btn-select {
    border: 1px solid #ddd6fe;
    background: #f3e8ff;
    color: var(--bm-violet) !important;
    box-shadow: 0 5px 12px -4px rgba(124, 58, 237, 0.14);
}

.barcode-btn-select:hover {
    border-color: var(--bm-violet);
    background: #ede9fe;
    color: var(--bm-ink) !important;
}

/* =========================================
   TABLE
========================================= */

.barcode-table {
    min-width: 1000px;
    margin-bottom: 0;
}

.barcode-table thead th {
    padding: 15px 12px;
    border-top: none;
    border-bottom: 1px solid #dde4ff;
    background: #f5f7ff;
    color: var(--bm-muted);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.65px;
    text-transform: uppercase;
    vertical-align: middle;
    white-space: nowrap;
}

.barcode-table tbody td {
    padding: 14px 12px;
    border-color: #eef2ff;
    color: var(--bm-muted);
    font-size: 12px;
    vertical-align: middle;
}

.barcode-table tbody tr {
    transition: background 0.2s ease;
}

.barcode-table tbody tr:hover {
    background: #f8faff;
}

.barcode-select {
    width: 17px;
    height: 17px;
    cursor: pointer;
    accent-color: var(--bm-violet);
    vertical-align: middle;
}

.product-name {
    color: var(--bm-ink);
    font-size: 12px;
    font-weight: 800;
}

.barcode-type {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 11px;
    border-radius: 30px;
    font-size: 9.5px;
    font-weight: 800;
    letter-spacing: 0.5px;
}

.product-type {
    border: 1px solid #bfdbfe;
    background: #eff6ff;
    color: #2563eb;
}

.variant-type {
    border: 1px solid #ddd6fe;
    background: #f3e8ff;
    color: #7c3aed;
}

.barcode-preview {
    display: block;
    width: 145px;
    height: 53px;
    margin: auto;
    object-fit: contain;
}

.barcode-code {
    margin-top: 4px;
    color: var(--bm-ink);
    font-family: Consolas, monospace;
    font-size: 10px;
    font-weight: 700;
    text-align: center;
    white-space: nowrap;
}

.barcode-size {
    min-width: 125px;
    height: 37px !important;
    padding: 0 9px !important;
    border: 1px solid #dde4ff !important;
    border-radius: 10px !important;
    background: #ffffff !important;
    color: var(--bm-ink) !important;
    font-size: 11px !important;
    font-weight: 700 !important;
}

.barcode-size:focus {
    border-color: var(--bm-violet) !important;
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14) !important;
}

.barcode-print-btn {
    padding: 7px 13px;
    border: 1px solid #ddd6fe;
    border-radius: 10px;
    background: #f3e8ff;
    color: var(--bm-violet);
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
    transition: all 0.2s ease;
    cursor: pointer;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.14);
}

.barcode-print-btn:hover {
    border-color: transparent;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    color: #ffffff;
    box-shadow: 0 8px 16px -4px rgba(124, 58, 237, 0.35);
    transform: translateY(-2px);
}

/* =========================================
   TABLE FOOTER & EMPTY STATE
========================================= */

.table-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    padding: 15px 22px;
    border-top: 1px solid #e0e7ff;
    background: #f8faff;
    color: var(--bm-muted);
    font-size: 11px;
}

.table-footer i {
    color: var(--bm-violet);
}

.barcode-empty {
    padding: 55px 20px !important;
    text-align: center;
}

.barcode-empty-icon {
    width: 74px;
    height: 74px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    border-radius: 22px;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    color: #ffffff;
    font-size: 28px;
    box-shadow: 0 12px 24px -8px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.barcode-empty h6 {
    color: var(--bm-ink);
    font-size: 15px;
    font-weight: 800;
}

.barcode-empty p {
    color: var(--bm-muted);
    font-size: 12px;
}

/* =========================================
   RESPONSIVE
========================================= */

@media(max-width: 767px) {
    .barcode-hero {
        padding: 22px;
    }

    .barcode-hero h2 {
        font-size: 20px;
    }

    .barcode-hero-art {
        width: 62px;
        height: 62px;
        min-width: 62px;
        border-radius: 17px;
        font-size: 26px;
    }

    .barcode-summary {
        min-height: 130px;
    }

    .barcode-panel-header,
    .barcode-toolbar {
        padding: 16px;
    }

    .summary-number {
        font-size: 24px;
    }

    .table-footer {
        padding: 14px 16px;
    }
}

@media(max-width: 480px) {
    .barcode-hero {
        align-items: flex-start;
    }

    .barcode-hero-art {
        width: 48px;
        height: 48px;
        min-width: 48px;
        font-size: 20px;
    }

    .barcode-hero h2 {
        font-size: 18px;
    }

    .barcode-record-badge {
        width: 100%;
        justify-content: center;
    }
}

/* =========================================
   PRINT LAYOUT
========================================= */

.print-area {
    display: none;
}

@media print {
    @page {
        margin: 2mm;
    }

    body * {
        visibility: hidden !important;
    }

    #barcodePrintArea,
    #barcodePrintArea * {
        visibility: visible !important;
    }

    #barcodePrintArea {
        display: block !important;
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }

    .print-label {
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        vertical-align: top;
        overflow: hidden;
        box-sizing: border-box;
        padding: 1.5mm;
        margin: 1mm;
        page-break-inside: avoid;
        break-inside: avoid;
    }

    .print-label.size-50 {
        width: 50mm;
        height: 25mm;
    }

    .print-label.size-70 {
        width: 70mm;
        height: 35mm;
    }

    .print-label img {
        width: 95%;
        height: 55%;
        object-fit: contain;
    }

    .print-name {
        font-size: 8pt;
        font-weight: bold;
        line-height: 1.1;
        max-width: 100%;
    }

    .print-code {
        font-family: monospace;
        font-size: 7pt;
        margin-top: 1mm;
    }
}
</style>
@endpush

@section('content')

<div class="container-fluid barcode-wrapper">

    {{-- 3D STUDIO HERO BANNER --}}
    <div class="barcode-hero">

        <div class="barcode-hero-content">
            <div class="barcode-hero-label">
                <i class="fas fa-barcode"></i>
                Inventory Management
            </div>

            <h2>Barcode Management</h2>

            <p>
                Generate, preview and print professional product barcode labels
                for your inventory.
            </p>
        </div>

        <div class="barcode-hero-art">
            <i class="fas fa-barcode"></i>
        </div>

    </div>

    {{-- 3D TACTILE CLAY SUMMARY CARDS --}}
    <div class="row mb-4">

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="barcode-summary products-card">

                <div class="summary-top">
                    <div class="summary-top-label">Product Barcodes</div>

                    <div class="summary-icon">
                        <i class="fas fa-box"></i>
                    </div>
                </div>

                <div class="summary-number">
                    {{ $products->count() }}
                </div>

                <div class="summary-label">
                    Products with barcodes
                </div>

            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="barcode-summary variants-card">

                <div class="summary-top">
                    <div class="summary-top-label">Variant Barcodes</div>

                    <div class="summary-icon">
                        <i class="fas fa-layer-group"></i>
                    </div>
                </div>

                <div class="summary-number">
                    {{ $variants->count() }}
                </div>

                <div class="summary-label">
                    Variants with barcodes
                </div>

            </div>
        </div>

        <div class="col-lg-4 col-md-12 mb-3">
            <div class="barcode-summary total-card">

                <div class="summary-top">
                    <div class="summary-top-label">Total Barcodes</div>

                    <div class="summary-icon">
                        <i class="fas fa-barcode"></i>
                    </div>
                </div>

                <div class="summary-number">
                    {{ $products->count() + $variants->count() }}
                </div>

                <div class="summary-label">
                    Total available barcode records
                </div>

            </div>
        </div>

    </div>

    {{-- MAIN BARCODE PANEL --}}
    <div class="barcode-panel">

        <div class="barcode-panel-header">

            <div>
                <div class="barcode-panel-title">
                    <div class="barcode-panel-title-icon">
                        <i class="fas fa-list-alt"></i>
                    </div>

                    Barcode Register
                </div>

                <div class="barcode-panel-subtitle">
                    View and manage all product and variant barcode records
                </div>
            </div>

            <div class="barcode-record-badge">
                <i class="fas fa-database"></i>
                {{ $products->count() + $variants->count() }} Records
            </div>

        </div>

        {{-- SEARCH AND BULK ACTIONS --}}
        <div class="barcode-toolbar">

            <form method="GET" action="{{ route('barcodes.index') }}">

                <div class="row align-items-end">

                    <div class="col-lg-5 col-md-6 mb-3">
                        <label>
                            <i class="fas fa-search mr-1"></i>
                            Search Product / SKU / Barcode
                        </label>

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            value="{{ $search }}"
                            placeholder="Enter product name, SKU or barcode..."
                        >
                    </div>

                    <div class="col-lg-2 col-md-3 mb-3">
                        <button type="submit"
                                class="barcode-btn barcode-btn-search btn-block">
                            <i class="fas fa-search"></i>
                            Search
                        </button>
                    </div>

                    <div class="col-lg-2 col-md-3 mb-3">
                        <a href="{{ route('barcodes.index') }}"
                           class="barcode-btn barcode-btn-reset btn-block">
                            <i class="fas fa-redo"></i>
                            Reset
                        </a>
                    </div>

                </div>

            </form>

            {{-- BULK PRINT CONTROLS --}}
            <div class="row align-items-end">

                <div class="col-lg-2 col-md-4 mb-3">
                    <label>
                        <i class="fas fa-check-square mr-1"></i>
                        Selected Records
                    </label>

                    <div class="form-control bg-white">
                        <strong id="selectedCount">0</strong>
                        &nbsp;Selected
                    </div>
                </div>

                <div class="col-lg-2 col-md-4 mb-3">
                    <label>
                        <i class="fas fa-ruler-combined mr-1"></i>
                        Bulk Label Size
                    </label>

                    <select id="bulkLabelSize" class="form-control">
                        <option value="50">50 &times; 25 mm</option>
                        <option value="70">70 &times; 35 mm</option>
                    </select>
                </div>

                <div class="col-lg-2 col-md-4 mb-3">
                    <label>
                        <i class="fas fa-copy mr-1"></i>
                        Copies Per Item
                    </label>

                    <input
                        type="number"
                        id="bulkCopies"
                        class="form-control"
                        min="1"
                        max="500"
                        value="1"
                    >
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <button type="button"
                            class="barcode-btn barcode-btn-print btn-block"
                            onclick="printSelected()">
                        <i class="fas fa-print"></i>
                        Bulk Print Selected
                    </button>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <button type="button"
                            class="barcode-btn barcode-btn-select btn-block"
                            id="selectAllButton"
                            onclick="toggleSelectAll()">
                        <i class="fas fa-check-square"></i>
                        Select All
                    </button>
                </div>

            </div>

        </div>

        {{-- BARCODE TABLE --}}
        <div class="table-responsive">

            <table class="table barcode-table">

                <thead>
                    <tr>
                        <th width="45">
                            <input
                                type="checkbox"
                                id="selectAll"
                                class="barcode-select"
                                aria-label="Select all barcodes"
                            >
                        </th>

                        <th width="65">Sr. No.</th>
                        <th width="100">Type</th>
                        <th>Product Name</th>
                        <th>SKU</th>
                        <th width="210" class="text-center">Barcode</th>
                        <th width="145">Label Size</th>
                        <th width="110" class="text-center">Print</th>
                    </tr>
                </thead>

                <tbody>

                    @php
                        $barcodeRows = collect();

                        foreach ($products as $product) {
                            $barcodeRows->push([
                                'type' => 'Product',
                                'name' => $product->product_name,
                                'sku' => $product->sku,
                                'barcode' => $product->barcode,
                                'url' => route('products.barcode', $product->id),
                                'id' => 'product-' . $product->id,
                            ]);
                        }

                        foreach ($variants as $variant) {
                            $barcodeRows->push([
                                'type' => 'Variant',
                                'name' => ($variant->product->product_name ?? 'Product') . ' - ' . $variant->variant_name,
                                'sku' => $variant->sku,
                                'barcode' => $variant->barcode,
                                'url' => route('products.variants.barcode', $variant->id),
                                'id' => 'variant-' . $variant->id,
                            ]);
                        }
                    @endphp

                    @forelse($barcodeRows as $index => $item)

                        <tr>

                            <td>
                                <input
                                    type="checkbox"
                                    class="barcode-select item-checkbox"
                                    data-name="{{ $item['name'] }}"
                                    data-code="{{ $item['barcode'] }}"
                                    data-url="{{ $item['url'] }}"
                                    data-size="50"
                                    aria-label="Select barcode"
                                >
                            </td>

                            <td>
                                <span class="font-weight-bold">
                                    {{ $index + 1 }}
                                </span>
                            </td>

                            <td>
                                @if($item['type'] === 'Product')
                                    <span class="barcode-type product-type">
                                        PRODUCT
                                    </span>
                                @else
                                    <span class="barcode-type variant-type">
                                        VARIANT
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="product-name">
                                    {{ $item['name'] }}
                                </div>
                            </td>

                            <td>
                                <span class="text-muted">
                                    {{ $item['sku'] ?: 'N/A' }}
                                </span>
                            </td>

                            <td class="text-center">

                                <img
                                    src="{{ $item['url'] }}"
                                    class="barcode-preview"
                                    alt="Barcode"
                                >

                                <div class="barcode-code">
                                    {{ $item['barcode'] }}
                                </div>

                            </td>

                            <td>
                                <select
                                    class="form-control barcode-size"
                                    onchange="updateRowSize(this)"
                                >
                                    <option value="50">50 &times; 25 mm</option>
                                    <option value="70">70 &times; 35 mm</option>
                                </select>
                            </td>

                            <td class="text-center">

                                <button
                                    type="button"
                                    class="barcode-print-btn"
                                    onclick="printSingle(this)"
                                    data-name="{{ $item['name'] }}"
                                    data-code="{{ $item['barcode'] }}"
                                    data-url="{{ $item['url'] }}"
                                    data-size="50"
                                >
                                    <i class="fas fa-print mr-1"></i>
                                    Print
                                </button>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="barcode-empty">

                                <div class="barcode-empty-icon">
                                    <i class="fas fa-barcode"></i>
                                </div>

                                <h6>No Barcodes Found</h6>

                                <p class="mb-0">
                                    Products and variants with generated barcodes will appear here.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- TABLE FOOTER --}}
        <div class="table-footer">

            <span>
                <i class="fas fa-database mr-1"></i>
                Showing {{ $barcodeRows->count() }} barcode records
            </span>

            <span>
                <i class="fas fa-info-circle mr-1"></i>
                Select items to print multiple labels
            </span>

        </div>

    </div>

</div>

{{-- HIDDEN PRINT AREA --}}
<div id="barcodePrintArea" class="print-area"></div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const checkboxes = document.querySelectorAll('.item-checkbox');
    const selectAll = document.getElementById('selectAll');
    const selectedCount = document.getElementById('selectedCount');
    const selectAllButton = document.getElementById('selectAllButton');

    function updateCount() {

        const selected = document.querySelectorAll('.item-checkbox:checked').length;

        selectedCount.textContent = selected;

        selectAll.checked =
            checkboxes.length > 0 && selected === checkboxes.length;

        selectAll.indeterminate =
            selected > 0 && selected < checkboxes.length;

        selectAllButton.innerHTML =
            selected === checkboxes.length && checkboxes.length > 0
            ? '<i class="fas fa-times mr-1"></i> Deselect All'
            : '<i class="fas fa-check-square mr-1"></i> Select All';
    }

    checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', updateCount);
    });

    selectAll.addEventListener('change', function () {

        checkboxes.forEach(function (checkbox) {
            checkbox.checked = selectAll.checked;
        });

        updateCount();
    });

    updateCount();

});

function toggleSelectAll() {

    const checkboxes = document.querySelectorAll('.item-checkbox');

    const selected = document.querySelectorAll('.item-checkbox:checked').length;

    const shouldSelect = selected !== checkboxes.length;

    checkboxes.forEach(function (checkbox) {
        checkbox.checked = shouldSelect;
    });

    const selectAll = document.getElementById('selectAll');

    selectAll.checked = shouldSelect;
    selectAll.indeterminate = false;

    document.getElementById('selectedCount').textContent =
        shouldSelect ? checkboxes.length : 0;

    document.getElementById('selectAllButton').innerHTML =
        shouldSelect
        ? '<i class="fas fa-times mr-1"></i> Deselect All'
        : '<i class="fas fa-check-square mr-1"></i> Select All';
}

function updateRowSize(select) {

    const row = select.closest('tr');

    const checkbox = row.querySelector('.item-checkbox');

    const button = row.querySelector('.barcode-print-btn');

    checkbox.dataset.size = select.value;

    button.dataset.size = select.value;
}

function createPrintLabel(item) {

    const label = document.createElement('div');

    label.className = 'print-label size-' + item.size;

    const name = document.createElement('div');

    name.className = 'print-name';

    name.textContent = item.name;

    const image = document.createElement('img');

    image.src = item.url;

    image.alt = 'Barcode';

    const code = document.createElement('div');

    code.className = 'print-code';

    code.textContent = item.code;

    label.appendChild(name);

    label.appendChild(image);

    label.appendChild(code);

    return label;
}

function startPrinting(items) {

    if (!items.length) {
        alert('Please select at least one barcode.');
        return;
    }

    const printArea = document.getElementById('barcodePrintArea');

    printArea.innerHTML = '';

    items.forEach(function (item) {

        for (let i = 0; i < item.copies; i++) {

            printArea.appendChild(createPrintLabel(item));

        }

    });

    const images = printArea.querySelectorAll('img');

    Promise.all(
        Array.from(images).map(function (img) {

            if (img.complete && img.naturalWidth > 0) {
                return Promise.resolve();
            }

            return new Promise(function (resolve) {

                img.onload = resolve;

                img.onerror = resolve;

            });

        })
    ).then(function () {

        window.print();

    });
}

function printSingle(button) {

    const item = {
        name: button.dataset.name,
        code: button.dataset.code,
        url: button.dataset.url,
        size: button.dataset.size || '50',
        copies: 1
    };

    startPrinting([item]);
}

function printSelected() {

    const selected = document.querySelectorAll('.item-checkbox:checked');

    if (!selected.length) {

        alert('Please select at least one product or variant.');

        return;
    }

    const copies = parseInt(document.getElementById('bulkCopies').value, 10);

    if (!Number.isInteger(copies) || copies < 1 || copies > 500) {

        alert('Please enter copies between 1 and 500.');

        return;
    }

    const bulkSize = document.getElementById('bulkLabelSize').value;

    const items = Array.from(selected).map(function (checkbox) {

        return {
            name: checkbox.dataset.name,
            code: checkbox.dataset.code,
            url: checkbox.dataset.url,
            size: bulkSize,
            copies: copies
        };

    });

    startPrinting(items);
}
</script>
@endpush
