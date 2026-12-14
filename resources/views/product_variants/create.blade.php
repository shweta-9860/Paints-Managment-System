@extends('layouts.app')

@section('title', 'Create Product Variant')
@section('page_title', 'Create Product Variant')
@section('page_subtitle', 'Add size, base, finish and shade variations')

@push('styles')
<style>
/* ==========================================
   ZAPPAINTPRO - PREMIUM VARIANT CREATE PAGE
   3D Tactile Studio Theme (Cyan + Violet + Magenta)
========================================== */

:root {
    --vc-ink: #13112b;
    --vc-muted: #5c647d;
    --vc-cyan: #06b6d4;
    --vc-violet: #7c3aed;
    --vc-magenta: #ec4899;
    --vc-emerald: #10b981;
    --vc-cobalt: #2563eb;
}

.variant-create-page {
    padding: 5px 0 35px;
    color: var(--vc-ink);
    font-family: 'DM Sans', 'Inter', sans-serif;
    animation: variantPageEnter .45s ease;
}

@keyframes variantPageEnter {
    from {
        opacity: 0;
        transform: translateY(14px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ==========================================
   3D STUDIO TOP HERO BANNER
========================================== */

.variant-hero {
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

.variant-hero::before {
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

.variant-hero::after {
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

.variant-hero-content {
    position: relative;
    z-index: 2;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}

.variant-hero-left {
    display: flex;
    align-items: center;
}

.variant-hero-icon {
    width: 56px;
    height: 56px;
    min-width: 56px;
    border-radius: 17px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 16px;
    color: #ffffff;
    font-size: 22px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.35);
    box-shadow:
        0 12px 22px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.variant-hero h2 {
    color: #ffffff;
    font-family: 'Manrope', sans-serif;
    font-size: 24px;
    font-weight: 800;
    letter-spacing: -0.4px;
    margin: 0 0 6px;
}

.variant-hero p {
    color: #cbd5e1;
    font-size: 12.5px;
    margin: 0;
}

.variant-back-btn {
    position: relative;
    z-index: 2;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 11px 18px;
    border-radius: 13px;
    color: #ffffff !important;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.24);
    font-size: 12px;
    font-weight: 700;
    text-decoration: none !important;
    box-shadow:
        0 8px 18px -6px rgba(0, 0, 0, 0.25),
        inset 0 1px 0 rgba(255, 255, 255, 0.25);
    transition: all 0.22s ease;
}

.variant-back-btn:hover {
    color: var(--vc-ink) !important;
    background: #ffffff;
    border-color: #ffffff;
    transform: translateY(-2px);
}

/* ==========================================
   3D MAIN FORM CARD
========================================== */

.variant-main-card {
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    overflow: hidden;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
}

.variant-main-card-header {
    padding: 22px 27px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
    border-bottom: 1px solid #e0e7ff;
}

.variant-main-card-header h5 {
    color: var(--vc-ink);
    font-family: 'Manrope', sans-serif;
    font-size: 16px;
    font-weight: 800;
    margin: 0 0 4px;
}

.variant-main-card-header p {
    color: var(--vc-muted);
    font-size: 11.5px;
    margin: 0;
}

.variant-header-icon {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 15px;
    color: #ffffff;
    font-size: 19px;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    box-shadow:
        0 8px 18px -6px rgba(124, 58, 237, 0.48),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.variant-form-body {
    padding: 27px;
}

/* ==========================================
   MAIN PRODUCT INFORMATION
========================================== */

.variant-product-info {
    display: flex;
    align-items: center;
    padding: 18px 20px;
    margin-bottom: 24px;
    border-radius: 18px;
    background: linear-gradient(125deg, #ffffff 0%, #e0f7fa 100%);
    border: 1px solid rgba(255, 255, 255, 0.92);
    box-shadow:
        0 12px 24px -10px rgba(30, 27, 75, 0.12),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.95);
}

.variant-product-info-icon {
    width: 46px;
    height: 46px;
    min-width: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    margin-right: 14px;
    color: #ffffff;
    background: linear-gradient(145deg, #06b6d4, #2563eb);
    border: 1px solid rgba(255, 255, 255, 0.45);
    box-shadow: 0 8px 18px -6px rgba(6, 182, 212, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    font-size: 18px;
}

.variant-product-info-label {
    color: var(--vc-muted);
    font-size: 10.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    margin-bottom: 3px;
}

.variant-product-info strong {
    color: var(--vc-ink);
    font-family: 'Manrope', sans-serif;
    font-size: 15px;
    font-weight: 800;
}

.variant-product-sku {
    display: inline-block;
    margin-left: 9px;
    padding: 4px 10px;
    border-radius: 9px;
    color: var(--vc-violet);
    background: #ede9fe;
    font-size: 11px;
    font-weight: 800;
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

.variant-section.basic {
    background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
}

.variant-section.attributes {
    background: linear-gradient(145deg, #ffffff 0%, #e0e7ff 100%);
}

.variant-section.barcode {
    background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
}

.variant-section.pricing {
    background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
}

.variant-section.stock {
    background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
}

.variant-section.status {
    background: linear-gradient(145deg, #ffffff 0%, #f5f7ff 100%);
}

/* SECTION HEADING */

.variant-section-heading {
    display: flex;
    align-items: center;
    margin-bottom: 22px;
}

.variant-section-icon {
    width: 45px;
    height: 45px;
    min-width: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 13px;
    border-radius: 14px;
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.45);
    font-size: 17px;
}

.basic .variant-section-icon {
    background: linear-gradient(145deg, #06b6d4, #2563eb);
    box-shadow: 0 8px 18px -6px rgba(6, 182, 212, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.attributes .variant-section-icon {
    background: linear-gradient(145deg, #2563eb, #7c3aed);
    box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.barcode .variant-section-icon {
    background: linear-gradient(145deg, #7c3aed, #ec4899);
    box-shadow: 0 8px 18px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.pricing .variant-section-icon {
    background: linear-gradient(145deg, #ec4899, #be185d);
    box-shadow: 0 8px 18px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.stock .variant-section-icon {
    background: linear-gradient(145deg, #10b981, #059669);
    box-shadow: 0 8px 18px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.status .variant-section-icon {
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    box-shadow: 0 8px 18px -6px rgba(124, 58, 237, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.variant-section-heading h6 {
    color: var(--vc-ink);
    font-family: 'Manrope', sans-serif;
    font-size: 14.5px;
    font-weight: 800;
    margin: 0 0 3px;
}

.variant-section-heading small {
    color: var(--vc-muted);
    font-size: 11px;
}

/* ==========================================
   FORM FIELDS
========================================== */

.variant-create-page .form-group {
    margin-bottom: 19px;
}

.variant-create-page .form-group label {
    display: block;
    color: var(--vc-ink);
    font-size: 12px;
    font-weight: 800;
    margin-bottom: 8px;
}

.variant-create-page .form-control {
    height: 47px;
    padding: 10px 14px;
    color: var(--vc-ink);
    background: #ffffff;
    border: 1px solid #dde4ff;
    border-radius: 12px;
    font-size: 12.5px;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: all 0.22s ease;
}

.variant-create-page .form-control:hover {
    border-color: #c7d2fe;
}

.variant-create-page .form-control:focus {
    border-color: var(--vc-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    outline: none;
}

.variant-create-page .form-control::placeholder {
    color: #94a3b8;
    font-size: 11.5px;
}

.variant-create-page select.form-control {
    cursor: pointer;
}

.variant-create-page .input-group {
    border-radius: 12px;
    box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.08);
}

.variant-create-page .input-group-prepend .input-group-text {
    min-width: 47px;
    justify-content: center;
    color: var(--vc-violet);
    background: linear-gradient(135deg, #eef2ff, #ede9fe);
    border: 1px solid #dde4ff;
    border-radius: 12px 0 0 12px;
    font-weight: 800;
}

.variant-create-page .input-group .form-control {
    border-radius: 0 12px 12px 0;
}

/* Required */

.variant-required {
    color: var(--vc-magenta);
    margin-left: 3px;
}

/* ==========================================
   STATUS SWITCH
========================================== */

.variant-status-box {
    padding: 16px 18px;
    border-radius: 14px;
    background: rgba(255, 255, 255, 0.88);
    border: 1px solid #dde4ff;
}

.variant-create-page .custom-control-label {
    color: var(--vc-ink);
    font-size: 13px;
    font-weight: 800;
    padding-top: 2px;
    cursor: pointer;
}

.variant-create-page .custom-control-input:checked ~ .custom-control-label::before {
    background-color: var(--vc-violet);
    border-color: var(--vc-violet);
}

/* ==========================================
   VALIDATION ALERT
========================================== */

.variant-create-page .alert-danger {
    border: none;
    border-radius: 14px;
    background: #fce7f3;
    color: #be185d;
    box-shadow: 0 8px 20px -8px rgba(190, 24, 93, 0.22);
    font-size: 12.5px;
}

/* ==========================================
   ACTION FOOTER
========================================== */

.variant-create-actions {
    display: flex;
    justify-content: flex-end;
    flex-wrap: wrap;
    padding-top: 22px;
    margin-top: 5px;
    border-top: 1px solid #e0e7ff;
}

.variant-create-actions .btn {
    min-height: 45px;
    padding: 11px 22px;
    margin-left: 10px;
    border-radius: 13px;
    font-size: 12.5px;
    font-weight: 800;
    transition: all 0.22s ease;
    cursor: pointer;
}

/* CANCEL BUTTON */

.variant-cancel-btn {
    color: var(--vc-ink) !important;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    border: 1px solid #dde4ff;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
}

.variant-cancel-btn:hover {
    color: var(--vc-violet) !important;
    background: #eef2ff;
    border-color: #c7d2fe;
    transform: translateY(-2px);
}

/* 3D SAVE BUTTON */

.variant-save-btn {
    color: #ffffff !important;
    border: 1px solid rgba(255, 255, 255, 0.28);
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
        inset 0 -2px 4px rgba(30, 27, 75, 0.25);
}

.variant-save-btn:hover {
    color: #ffffff !important;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.variant-save-btn:active {
    transform: translateY(1px);
}

/* ==========================================
   RESPONSIVE
========================================== */

@media(max-width:768px) {
    .variant-hero {
        padding: 21px;
    }

    .variant-hero h2 {
        font-size: 21px;
    }

    .variant-hero-content {
        align-items: flex-start;
    }

    .variant-back-btn {
        margin-top: 18px;
    }

    .variant-main-card-header {
        padding: 18px;
    }

    .variant-form-body {
        padding: 17px;
    }

    .variant-section {
        padding: 18px;
    }

    .variant-create-actions {
        flex-direction: column-reverse;
    }

    .variant-create-actions .btn {
        width: 100%;
        margin: 6px 0 0;
    }
}

@media(max-width:480px) {
    .variant-hero-icon {
        width: 47px;
        height: 47px;
        min-width: 47px;
        font-size: 19px;
        margin-right: 11px;
    }

    .variant-hero h2 {
        font-size: 18px;
    }

    .variant-product-info {
        align-items: flex-start;
    }

    .variant-product-sku {
        display: table;
        margin: 7px 0 0;
    }
}
</style>
@endpush

@section('content')

<div class="variant-create-page">

    {{-- 3D STUDIO TOP BANNER --}}
    <div class="variant-hero">
        <div class="variant-hero-content">

            <div class="variant-hero-left">
                <div class="variant-hero-icon">
                    <i class="fas fa-layer-group"></i>
                </div>

                <div>
                    <h2>Create Product Variant</h2>
                    <p>Add size, base, finish and shade variations to your product</p>
                </div>
            </div>

            <a href="{{ route('products.variants.index', $product) }}"
               class="variant-back-btn">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Variants
            </a>

        </div>
    </div>

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="alert alert-danger mb-4">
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
    @endif

    {{-- MAIN FORM CARD --}}
    <div class="variant-main-card">

        <div class="variant-main-card-header">
            <div>
                <h5>
                    <i class="fas fa-clipboard-list mr-2" style="color: var(--vc-violet);"></i>
                    Variant Configuration
                </h5>
                <p>Enter the specifications, pricing and inventory details</p>
            </div>

            <div class="variant-header-icon">
                <i class="fas fa-paint-roller"></i>
            </div>
        </div>

        <form action="{{ route('products.variants.store', $product) }}"
              method="POST">

            @csrf

            <div class="variant-form-body">

                {{-- MAIN PRODUCT INFORMATION --}}
                <div class="variant-product-info">

                    <div class="variant-product-info-icon">
                        <i class="fas fa-box"></i>
                    </div>

                    <div>
                        <div class="variant-product-info-label">
                            Main Product
                        </div>

                        <strong>{{ $product->product_name }}</strong>

                        <span class="variant-product-sku">
                            SKU: {{ $product->sku }}
                        </span>
                    </div>

                </div>

                {{-- BASIC INFORMATION --}}
                <div class="variant-section basic">

                    <div class="variant-section-heading">
                        <div class="variant-section-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>

                        <div>
                            <h6>Basic Variant Information</h6>
                            <small>Variant name and unique identification code</small>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>
                                    Variant Name<span class="variant-required">*</span>
                                </label>

                                <input type="text"
                                       name="variant_name"
                                       class="form-control"
                                       placeholder="e.g. Royale 4 Litre White"
                                       value="{{ old('variant_name') }}"
                                       required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>
                                    Variant SKU<span class="variant-required">*</span>
                                </label>

                                <input type="text"
                                       name="sku"
                                       class="form-control"
                                       placeholder="e.g. ROY-4L-WHT"
                                       value="{{ old('sku') }}"
                                       required>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- VARIANT ATTRIBUTES --}}
                <div class="variant-section attributes">

                    <div class="variant-section-heading">
                        <div class="variant-section-icon">
                            <i class="fas fa-palette"></i>
                        </div>

                        <div>
                            <h6>Variant Attributes</h6>
                            <small>Configure product size, base, finish and shade</small>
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
                                       placeholder="e.g. Ivory"
                                       value="{{ old('shade') }}">
                            </div>
                        </div>

                    </div>
                </div>

                {{-- BARCODE INFORMATION --}}
                <div class="variant-section barcode">

                    <div class="variant-section-heading">
                        <div class="variant-section-icon">
                            <i class="fas fa-barcode"></i>
                        </div>

                        <div>
                            <h6>Barcode Information</h6>
                            <small>Enter the barcode for this product variant</small>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <label>Barcode</label>

                                <input type="text"
                                       name="barcode"
                                       class="form-control"
                                       placeholder="Enter barcode (optional)"
                                       value="{{ old('barcode') }}">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PRICING INFORMATION --}}
                <div class="variant-section pricing">

                    <div class="variant-section-heading">
                        <div class="variant-section-icon">
                            <i class="fas fa-rupee-sign"></i>
                        </div>

                        <div>
                            <h6>Pricing Information</h6>
                            <small>Set purchase price, selling price and MRP</small>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>
                                    Purchase Price<span class="variant-required">*</span>
                                </label>

                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">₹</span>
                                    </div>

                                    <input type="number"
                                           name="purchase_price"
                                           class="form-control"
                                           step="0.01"
                                           min="0"
                                           value="{{ old('purchase_price', 0) }}"
                                           required>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>
                                    Selling Price<span class="variant-required">*</span>
                                </label>

                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">₹</span>
                                    </div>

                                    <input type="number"
                                           name="selling_price"
                                           class="form-control"
                                           step="0.01"
                                           min="0"
                                           value="{{ old('selling_price', 0) }}"
                                           required>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>
                                    MRP<span class="variant-required">*</span>
                                </label>

                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">₹</span>
                                    </div>

                                    <input type="number"
                                           name="mrp"
                                           class="form-control"
                                           step="0.01"
                                           min="0"
                                           value="{{ old('mrp', 0) }}"
                                           required>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- INVENTORY INFORMATION --}}
                <div class="variant-section stock">

                    <div class="variant-section-heading">
                        <div class="variant-section-icon">
                            <i class="fas fa-warehouse"></i>
                        </div>

                        <div>
                            <h6>Inventory Information</h6>
                            <small>Opening stock and minimum stock alert settings</small>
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
                                       value="{{ old('min_stock', 5) }}"
                                       required>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- VARIANT STATUS --}}
                <div class="variant-section status">

                    <div class="variant-section-heading">
                        <div class="variant-section-icon">
                            <i class="fas fa-toggle-on"></i>
                        </div>

                        <div>
                            <h6>Variant Status</h6>
                            <small>Control whether this variant is available for use</small>
                        </div>
                    </div>

                    <div class="variant-status-box">
                        <div class="custom-control custom-switch">

                            <input type="checkbox"
                                   class="custom-control-input"
                                   id="status"
                                   name="status"
                                   value="1"
                                   {{ old('status', '1') ? 'checked' : '' }}>

                            <label class="custom-control-label" for="status">
                                Active Variant
                            </label>

                        </div>
                    </div>
                </div>

                {{-- FORM ACTIONS --}}
                <div class="variant-create-actions">

                    <a href="{{ route('products.variants.index', $product) }}"
                       class="btn variant-cancel-btn">
                        <i class="fas fa-times mr-2"></i>
                        Cancel
                    </a>

                    <button type="submit" class="btn variant-save-btn">
                        <i class="fas fa-save mr-2"></i>
                        Save Variant
                    </button>

                </div>

            </div>
        </form>
    </div>

</div>

@endsection