@extends('layouts.app')

@section('title', 'Add Product Variant')
@section('page_title', 'Add Product Variant')
@section('page_subtitle', 'Create a new product size, base, finish or shade')

@push('styles')
<style>
/* ==========================================
   ZAPPAINTPRO - GLOBAL VARIANT CREATE
   3D Tactile Studio Theme (Cyan + Violet + Magenta)
   Bootstrap 4 Compatible
========================================== */

:root {
    --gvc-ink: #13112b;
    --gvc-muted: #5c647d;
    --gvc-cyan: #06b6d4;
    --gvc-violet: #7c3aed;
    --gvc-magenta: #ec4899;
    --gvc-emerald: #10b981;
    --gvc-cobalt: #2563eb;
}

.global-variant-page {
    padding: 5px 0 35px;
    color: var(--gvc-ink);
    font-family: 'DM Sans', 'Inter', sans-serif;
    animation: variantPageEnter .45s ease;
}

@keyframes variantPageEnter {
    from {
        opacity: 0;
        transform: translateY(12px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ==========================================
   3D STUDIO TOP BANNER
========================================== */

.variant-page-banner {
    position: relative;
    overflow: hidden;
    padding: 27px 30px;
    margin-bottom: 24px;
    border-radius: 24px;
    color: #ffffff;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
}

.variant-page-banner::before {
    content: "";
    position: absolute;
    width: 240px;
    height: 240px;
    right: 90px;
    top: -115px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
    pointer-events: none;
}

.variant-page-banner::after {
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

.variant-banner-content {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
}

.variant-banner-title {
    display: flex;
    align-items: center;
    color: #ffffff;
    font-family: 'Manrope', sans-serif;
    font-size: 24px;
    font-weight: 800;
    letter-spacing: -0.4px;
    margin-bottom: 7px;
}

.variant-banner-icon {
    width: 50px;
    height: 50px;
    min-width: 50px;
    margin-right: 14px;
    border-radius: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.35);
    color: #ffffff;
    font-size: 20px;
    box-shadow:
        0 12px 22px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.variant-banner-subtitle {
    margin: 0;
    padding-left: 64px;
    color: #cbd5e1;
    font-size: 12px;
}

.variant-back-btn {
    position: relative;
    z-index: 2;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 11px 18px;
    border-radius: 13px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.24);
    color: #ffffff !important;
    text-decoration: none !important;
    font-size: 12px;
    font-weight: 700;
    box-shadow:
        0 8px 18px -6px rgba(0, 0, 0, 0.25),
        inset 0 1px 0 rgba(255, 255, 255, 0.25);
    transition: all 0.22s ease;
}

.variant-back-btn:hover {
    background: #ffffff;
    border-color: #ffffff;
    color: var(--gvc-ink) !important;
    transform: translateY(-2px);
}

/* ==========================================
   3D MAIN FORM CARD
========================================== */

.global-variant-card {
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    overflow: hidden;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
}

/* ==========================================
   FORM TOP STRIP
========================================== */

.variant-form-top {
    padding: 22px 27px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
    border-bottom: 1px solid #e0e7ff;
}

.variant-form-top h5 {
    margin: 0 0 4px;
    color: var(--gvc-ink);
    font-family: 'Manrope', sans-serif;
    font-size: 16px;
    font-weight: 800;
}

.variant-form-top p {
    margin: 0;
    color: var(--gvc-muted);
    font-size: 11.5px;
}

.variant-form-top-icon {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 15px;
    color: #ffffff;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    box-shadow:
        0 8px 18px -6px rgba(124, 58, 237, 0.48),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    font-size: 19px;
}

/* ==========================================
   FORM BODY
========================================== */

.variant-form-body {
    padding: 27px;
}

/* ==========================================
   3D TACTILE CLAY SECTION CARDS
========================================== */

.variant-section {
    padding: 23px;
    margin-bottom: 22px;
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    box-shadow:
        0 12px 26px -10px rgba(30, 27, 75, 0.12),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.9);
    transition: all 0.25s ease;
}

.variant-section:hover {
    transform: translateY(-2px);
    box-shadow:
        0 18px 32px -10px rgba(30, 27, 75, 0.17),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.95);
}

.variant-section-blue {
    background: linear-gradient(145deg, #ffffff 0%, #e0e7ff 100%);
}

.variant-section-orange {
    background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
}

.variant-section-yellow {
    background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
}

.variant-section-green {
    background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
}

/* ==========================================
   SECTION HEADING
========================================== */

.variant-section-heading {
    display: flex;
    align-items: center;
    margin-bottom: 22px;
}

.variant-section-icon {
    width: 45px;
    height: 45px;
    min-width: 45px;
    margin-right: 13px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.45);
    font-size: 17px;
}

.variant-section-blue .variant-section-icon {
    background: linear-gradient(145deg, #2563eb, #7c3aed);
    box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.variant-section-orange .variant-section-icon {
    background: linear-gradient(145deg, #ec4899, #be185d);
    box-shadow: 0 8px 18px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.variant-section-yellow .variant-section-icon {
    background: linear-gradient(145deg, #7c3aed, #2563eb);
    box-shadow: 0 8px 18px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.variant-section-green .variant-section-icon {
    background: linear-gradient(145deg, #10b981, #059669);
    box-shadow: 0 8px 18px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.variant-section-heading h6 {
    margin: 0 0 3px;
    color: var(--gvc-ink);
    font-family: 'Manrope', sans-serif;
    font-size: 14.5px;
    font-weight: 800;
}

.variant-section-heading p {
    margin: 0;
    color: var(--gvc-muted);
    font-size: 11px;
}

/* ==========================================
   FORM LABELS
========================================== */

.global-variant-page .form-group {
    margin-bottom: 18px;
}

.global-variant-page .form-group label {
    display: block;
    margin-bottom: 8px;
    color: var(--gvc-ink);
    font-size: 12px;
    font-weight: 800;
}

.variant-required {
    color: var(--gvc-magenta);
    margin-left: 3px;
}

/* ==========================================
   FORM CONTROLS
========================================== */

.global-variant-page .form-control {
    width: 100%;
    height: 47px;
    padding: 10px 14px;
    border: 1px solid #dde4ff;
    border-radius: 12px;
    background-color: #ffffff;
    color: var(--gvc-ink);
    font-size: 12.5px;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: all 0.22s ease;
}

.global-variant-page select.form-control {
    padding-right: 30px;
    cursor: pointer;
}

.global-variant-page .form-control:hover {
    border-color: #c7d2fe;
}

.global-variant-page .form-control:focus {
    border-color: var(--gvc-violet);
    outline: none;
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
}

.global-variant-page .form-control::placeholder {
    color: #94a3b8;
    font-size: 11.5px;
}

/* ==========================================
   INPUT GROUP
========================================== */

.global-variant-page .input-group {
    display: flex !important;
    flex-wrap: nowrap !important;
    align-items: stretch !important;
    width: 100%;
    position: relative;
    border-radius: 12px;
    box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.08);
}

.global-variant-page .input-group-prepend {
    display: flex !important;
    flex: 0 0 auto !important;
    width: auto !important;
    margin: 0 !important;
}

.global-variant-page .input-group-prepend .input-group-text {
    display: flex !important;
    align-items: center;
    justify-content: center;
    width: 46px;
    min-width: 46px;
    height: 47px;
    padding: 0;
    border: 1px solid #dde4ff;
    border-right: 0;
    border-radius: 12px 0 0 12px !important;
    background: linear-gradient(135deg, #eef2ff, #ede9fe);
    color: var(--gvc-violet);
    font-size: 15px;
    font-weight: 800;
}

.global-variant-page .input-group > .form-control {
    display: block !important;
    flex: 1 1 auto !important;
    width: 1% !important;
    min-width: 0 !important;
    height: 47px;
    margin: 0 !important;
    border-radius: 0 12px 12px 0 !important;
}

/* ==========================================
   STATUS SWITCH
========================================== */

.variant-status-box {
    padding: 15px 17px;
    background: rgba(255, 255, 255, 0.88);
    border: 1px solid #dde4ff;
    border-radius: 14px;
}

.variant-status-box .custom-control-label {
    color: var(--gvc-ink);
    font-size: 12.5px;
    font-weight: 800;
    padding-top: 2px;
    cursor: pointer;
}

.variant-status-box .custom-control-input:checked ~ .custom-control-label::before {
    background-color: var(--gvc-violet);
    border-color: var(--gvc-violet);
}

/* ==========================================
   VALIDATION
========================================== */

.global-variant-page .alert {
    border: none;
    border-radius: 14px;
    box-shadow: 0 8px 20px -8px rgba(190, 24, 93, 0.22);
    font-size: 12.5px;
}

.global-variant-page .alert-danger {
    background: #fce7f3;
    color: #be185d;
}

/* ==========================================
   FOOTER
========================================== */

.variant-form-footer {
    padding: 21px 27px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    background: #f8faff;
    border-top: 1px solid #e0e7ff;
}

.variant-footer-note {
    color: var(--gvc-muted);
    font-size: 11.5px;
}

.variant-footer-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
}

/* ==========================================
   3D BUTTONS
========================================== */

.variant-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 43px;
    padding: 10px 20px;
    margin-left: 9px;
    border-radius: 13px;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none !important;
    transition: all 0.22s ease;
    cursor: pointer;
}

.variant-btn-back {
    color: var(--gvc-ink) !important;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    border: 1px solid #dde4ff;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
}

.variant-btn-back:hover {
    color: var(--gvc-violet) !important;
    background: #eef2ff;
    border-color: #c7d2fe;
    transform: translateY(-2px);
}

.variant-btn-save {
    color: #ffffff !important;
    border: 1px solid rgba(255, 255, 255, 0.28);
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
        inset 0 -2px 4px rgba(30, 27, 75, 0.25);
}

.variant-btn-save:hover {
    color: #ffffff !important;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.variant-btn-save:active {
    transform: translateY(1px);
}

/* ==========================================
   RESPONSIVE
========================================== */

@media(max-width: 767px) {
    .variant-page-banner {
        padding: 21px;
    }

    .variant-banner-title {
        font-size: 20px;
    }

    .variant-banner-content {
        align-items: flex-start;
    }

    .variant-back-btn {
        margin-top: 17px;
    }

    .variant-form-body {
        padding: 15px;
    }

    .variant-section {
        padding: 17px;
    }

    .variant-form-top {
        padding: 18px;
    }

    .variant-form-footer {
        padding: 17px;
    }

    .variant-footer-note {
        margin-bottom: 13px;
    }

    .variant-footer-actions {
        width: 100%;
    }

    .variant-btn {
        flex: 1;
        margin: 0 5px 0 0;
    }
}

@media(max-width: 420px) {
    .variant-banner-subtitle {
        padding-left: 0;
    }

    .variant-banner-title {
        font-size: 18px;
    }

    .variant-banner-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
    }

    .variant-section-heading h6 {
        font-size: 13px;
    }
}
</style>
@endpush

@section('content')

<div class="global-variant-page">

    {{-- 3D STUDIO TOP BANNER --}}
    <div class="variant-page-banner">
        <div class="variant-banner-content">

            <div>
                <div class="variant-banner-title">
                    <span class="variant-banner-icon">
                        <i class="fas fa-layer-group"></i>
                    </span>
                    Create Product Variant
                </div>

                <p class="variant-banner-subtitle">
                    Add product size, base, finish, shade and pricing details
                </p>
            </div>

            <a href="{{ route('products.variants.all') }}"
               class="variant-back-btn">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Variants
            </a>

        </div>
    </div>

    {{-- MAIN FORM CARD --}}
    <div class="global-variant-card">

        {{-- FORM HEADER --}}
        <div class="variant-form-top">
            <div>
                <h5>
                    <i class="fas fa-clipboard-list mr-2" style="color: var(--gvc-violet);"></i>
                    Variant Information
                </h5>
                <p>Complete the details below to create a new product variant</p>
            </div>

            <div class="variant-form-top-icon">
                <i class="fas fa-paint-roller"></i>
            </div>
        </div>

        @if($errors->any())
            <div class="px-4 pt-4">
                <div class="alert alert-danger mb-0">
                    <strong>
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        Please correct the following errors:
                    </strong>

                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('products.variants.global-store') }}"
              method="POST">
            @csrf

            <div class="variant-form-body">

                {{-- PRODUCT INFORMATION --}}
                <div class="variant-section variant-section-blue">

                    <div class="variant-section-heading">
                        <div class="variant-section-icon">
                            <i class="fas fa-box"></i>
                        </div>

                        <div>
                            <h6>Product & Variant Information</h6>
                            <p>Select the main product and define variant attributes</p>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>
                                    Select Product<span class="variant-required">*</span>
                                </label>

                                <select name="product_id"
                                        class="form-control"
                                        required>
                                    <option value="">-- Select Product --</option>

                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}"
                                            {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                            {{ $product->product_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>
                                    Variant Name<span class="variant-required">*</span>
                                </label>

                                <input type="text"
                                       name="variant_name"
                                       class="form-control"
                                       value="{{ old('variant_name') }}"
                                       placeholder="Example: White Paint 1 Litre Gloss"
                                       required>
                            </div>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Size</label>

                                <select name="size" class="form-control">
                                    <option value="">Select Size</option>

                                    @foreach(['500 ML','1 Litre','4 Litre','10 Litre','20 Litre'] as $size)
                                        <option value="{{ $size }}"
                                            {{ old('size') == $size ? 'selected' : '' }}>
                                            {{ $size }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Base</label>

                                <select name="base" class="form-control">
                                    <option value="">Select Base</option>

                                    @foreach(['White Base','Pastel Base','Medium Base','Deep Base','Clear Base'] as $base)
                                        <option value="{{ $base }}"
                                            {{ old('base') == $base ? 'selected' : '' }}>
                                            {{ $base }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Finish</label>

                                <select name="finish" class="form-control">
                                    <option value="">Select Finish</option>

                                    @foreach(['Matte','Satin','Gloss','Semi-Gloss','Eggshell'] as $finish)
                                        <option value="{{ $finish }}"
                                            {{ old('finish') == $finish ? 'selected' : '' }}>
                                            {{ $finish }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Shade</label>

                                <input type="text"
                                       name="shade"
                                       class="form-control"
                                       value="{{ old('shade') }}"
                                       placeholder="e.g. Ivory">
                            </div>
                        </div>

                    </div>
                </div>

                {{-- SKU & PRICING --}}
                <div class="variant-section variant-section-orange">

                    <div class="variant-section-heading">
                        <div class="variant-section-icon">
                            <i class="fas fa-tags"></i>
                        </div>

                        <div>
                            <h6>SKU & Pricing Information</h6>
                            <p>Enter unique SKU, barcode and product prices</p>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>
                                    SKU<span class="variant-required">*</span>
                                </label>

                                <input type="text"
                                       name="sku"
                                       class="form-control"
                                       value="{{ old('sku') }}"
                                       placeholder="Enter unique SKU"
                                       required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Barcode</label>

                                <input type="text"
                                       name="barcode"
                                       class="form-control"
                                       value="{{ old('barcode') }}"
                                       placeholder="Barcode (optional)">
                            </div>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>
                                    Purchase Price (₹)<span class="variant-required">*</span>
                                </label>

                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">₹</span>
                                    </div>

                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           name="purchase_price"
                                           class="form-control"
                                           value="{{ old('purchase_price', 0) }}"
                                           required>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>
                                    Selling Price (₹)<span class="variant-required">*</span>
                                </label>

                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">₹</span>
                                    </div>

                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           name="selling_price"
                                           class="form-control"
                                           value="{{ old('selling_price', 0) }}"
                                           required>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>
                                    MRP (₹)<span class="variant-required">*</span>
                                </label>

                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">₹</span>
                                    </div>

                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           name="mrp"
                                           class="form-control"
                                           value="{{ old('mrp', 0) }}"
                                           required>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- STOCK INFORMATION --}}
                <div class="variant-section variant-section-yellow">

                    <div class="variant-section-heading">
                        <div class="variant-section-icon">
                            <i class="fas fa-warehouse"></i>
                        </div>

                        <div>
                            <h6>Inventory & Stock Information</h6>
                            <p>Set opening stock and minimum stock alert</p>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>
                                    Opening Stock<span class="variant-required">*</span>
                                </label>

                                <input type="number"
                                       name="stock_quantity"
                                       class="form-control"
                                       min="0"
                                       value="{{ old('stock_quantity', 0) }}"
                                       required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>
                                    Minimum Stock Alert<span class="variant-required">*</span>
                                </label>

                                <input type="number"
                                       name="min_stock"
                                       class="form-control"
                                       min="0"
                                       value="{{ old('min_stock', 0) }}"
                                       required>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- STATUS --}}
                <div class="variant-section variant-section-green">

                    <div class="variant-section-heading">
                        <div class="variant-section-icon">
                            <i class="fas fa-toggle-on"></i>
                        </div>

                        <div>
                            <h6>Variant Status</h6>
                            <p>Choose whether this variant should be active</p>
                        </div>
                    </div>

                    <div class="variant-status-box">
                        <div class="custom-control custom-switch">

                            <input type="checkbox"
                                   class="custom-control-input"
                                   id="variantStatus"
                                   name="status"
                                   value="1"
                                   {{ old('status', '1') ? 'checked' : '' }}>

                            <label class="custom-control-label"
                                   for="variantStatus">
                                Active Variant
                            </label>

                        </div>
                    </div>

                </div>

            </div>

            {{-- FORM FOOTER --}}
            <div class="variant-form-footer">

                <div class="variant-footer-note">
                    <i class="fas fa-info-circle mr-1"></i>
                    Fields marked with * are required
                </div>

                <div class="variant-footer-actions">

                    <a href="{{ route('products.variants.all') }}"
                       class="variant-btn variant-btn-back">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Cancel
                    </a>

                    <button type="submit"
                            class="variant-btn variant-btn-save">
                        <i class="fas fa-save mr-2"></i>
                        Save Variant
                    </button>

                </div>
            </div>

        </form>

    </div>
</div>

@endsection
