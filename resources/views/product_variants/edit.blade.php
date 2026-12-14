@extends('layouts.app')

@section('title', 'Edit Product Variant')
@section('page_title', 'Edit Product Variant')
@section('page_subtitle', 'Update product variant details')

@push('styles')
<style>
/* =========================================
   ZAPPAINTPRO - EDIT PRODUCT VARIANT
   3D Tactile Studio Theme (Cyan + Violet + Magenta)
========================================= */

:root {
    --ve-ink: #13112b;
    --ve-muted: #5c647d;
    --ve-cyan: #06b6d4;
    --ve-violet: #7c3aed;
    --ve-magenta: #ec4899;
    --ve-emerald: #10b981;
    --ve-cobalt: #2563eb;
}

.variant-edit-page {
    padding: 5px 0 35px;
    color: var(--ve-ink);
    font-family: 'DM Sans', 'Inter', sans-serif;
    animation: variantEditEnter .45s ease;
}

@keyframes variantEditEnter {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* =========================================
   TOP BANNER - 3D TACTILE STUDIO
========================================= */

.variant-edit-banner {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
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

.variant-edit-banner::before {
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

.variant-edit-banner::after {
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

.variant-banner-content,
.variant-banner-action {
    position: relative;
    z-index: 2;
}

.variant-banner-content {
    display: flex;
    align-items: center;
    gap: 17px;
    min-width: 0;
}

.variant-banner-icon {
    width: 56px;
    height: 56px;
    min-width: 56px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 17px;
    color: #ffffff;
    font-size: 22px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.35);
    box-shadow:
        0 12px 22px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.variant-banner-content h2 {
    color: #ffffff;
    font-family: 'Manrope', sans-serif;
    font-size: 24px;
    font-weight: 800;
    letter-spacing: -0.4px;
    margin: 0 0 6px;
}

.variant-banner-content p {
    color: #cbd5e1;
    font-size: 12.5px;
    margin: 0;
}

/* BANNER BACK BUTTON */

.variant-banner-back {
    min-height: 43px;
    padding: 0 18px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    border-radius: 13px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.24);
    color: #ffffff !important;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none !important;
    box-shadow:
        0 8px 18px -6px rgba(0, 0, 0, 0.25),
        inset 0 1px 0 rgba(255, 255, 255, 0.25);
    transition: all 0.22s ease;
}

.variant-banner-back:hover {
    background: #ffffff;
    color: var(--ve-ink) !important;
    border-color: #ffffff;
    transform: translateY(-2px);
}

/* =========================================
   3D PRODUCT INFORMATION CARD
========================================= */

.variant-product-card {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
    padding: 21px 24px;
    margin-bottom: 22px;
    border-radius: 20px;
    background: linear-gradient(125deg, #ffffff 0%, #e0f7fa 100%);
    border: 1px solid rgba(255, 255, 255, 0.92);
    box-shadow:
        0 12px 26px -10px rgba(30, 27, 75, 0.12),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.95);
}

.variant-product-icon {
    width: 52px;
    height: 52px;
    min-width: 52px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 16px;
    color: #ffffff;
    font-size: 20px;
    background: linear-gradient(145deg, #06b6d4, #2563eb);
    border: 1px solid rgba(255, 255, 255, 0.45);
    box-shadow: 0 8px 18px -6px rgba(6, 182, 212, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.variant-product-details {
    flex: 1 1 220px;
    min-width: 0;
}

.variant-info-label {
    display: block;
    color: var(--ve-muted);
    font-size: 10.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.65px;
    margin-bottom: 4px;
}

.variant-product-details h4 {
    color: var(--ve-ink);
    font-family: 'Manrope', sans-serif;
    font-weight: 800;
    font-size: 17px;
    margin: 0 0 4px;
    overflow-wrap: anywhere;
}

.variant-product-details p {
    color: var(--ve-muted);
    font-size: 12px;
    margin: 0;
}

.variant-product-status {
    margin-left: auto;
}

.variant-status-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 14px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
}

.variant-status-pill.active {
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
    color: #047857;
}

.variant-status-pill.inactive {
    background: #eef2ff;
    color: var(--ve-muted);
}

/* =========================================
   ALERTS
========================================= */

.variant-edit-page .alert {
    border: none;
    border-radius: 14px;
    padding: 15px 19px;
    margin-bottom: 20px;
    font-size: 12.5px;
}

.variant-edit-page .alert-danger {
    background: #fce7f3;
    color: #be185d;
    box-shadow: 0 8px 20px -8px rgba(190, 24, 93, 0.22);
}

.variant-edit-page .alert-success {
    background: #d1fae5;
    color: #047857;
}

/* =========================================
   3D TACTILE CLAY FORM SECTION CARDS
========================================= */

.variant-form-card {
    border-radius: 20px;
    padding: 25px;
    margin-bottom: 22px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    box-shadow:
        0 12px 26px -10px rgba(30, 27, 75, 0.12),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.9);
    transition: box-shadow 0.25s ease, transform 0.25s ease;
}

.variant-form-card:hover {
    box-shadow:
        0 18px 32px -10px rgba(30, 27, 75, 0.17),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.95);
    transform: translateY(-2px);
}

.variant-form-card.basic-card {
    background: linear-gradient(145deg, #ffffff 0%, #e0e7ff 100%);
}

.variant-form-card.pricing-card {
    background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
}

.variant-form-card.inventory-card {
    background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
}

.variant-card-heading {
    display: flex;
    align-items: center;
    gap: 14px;
    padding-bottom: 18px;
    margin-bottom: 22px;
    border-bottom: 1px solid #e0e7ff;
}

.variant-card-icon {
    width: 46px;
    height: 46px;
    min-width: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    font-size: 18px;
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.45);
    background: linear-gradient(145deg, #2563eb, #7c3aed);
    box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.pricing-card .variant-card-icon {
    background: linear-gradient(145deg, #7c3aed, #ec4899);
    box-shadow: 0 8px 18px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.inventory-card .variant-card-icon {
    background: linear-gradient(145deg, #ec4899, #be185d);
    box-shadow: 0 8px 18px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.variant-card-heading h4 {
    font-family: 'Manrope', sans-serif;
    font-size: 15.5px;
    font-weight: 800;
    color: var(--ve-ink);
    margin: 0 0 4px;
}

.variant-card-heading p {
    font-size: 11.5px;
    color: var(--ve-muted);
    margin: 0;
}

/* =========================================
   FORM FIELDS
========================================= */

.variant-form-group {
    margin-bottom: 19px;
}

.variant-form-group:last-child {
    margin-bottom: 0;
}

.variant-form-group label {
    display: block;
    color: var(--ve-ink);
    font-size: 12px;
    font-weight: 800;
    margin-bottom: 8px;
}

.variant-required {
    color: var(--ve-magenta);
}

.variant-input {
    width: 100%;
    height: 46px;
    padding: 10px 14px;
    border-radius: 12px !important;
    border: 1px solid #dde4ff !important;
    background: #ffffff !important;
    color: var(--ve-ink);
    font-size: 12.5px;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: all 0.22s ease;
}

.variant-input:hover {
    border-color: #c7d2fe !important;
}

.variant-input:focus {
    border-color: var(--ve-violet) !important;
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14) !important;
    outline: none;
}

.variant-input::placeholder {
    color: #94a3b8;
}

/* =========================================
   3D STATUS CARD
========================================= */

.variant-status-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
    background: linear-gradient(125deg, #ffffff 0%, #d1fae5 100%);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 20px;
    padding: 21px 25px;
    margin-bottom: 22px;
    box-shadow:
        0 12px 26px -10px rgba(30, 27, 75, 0.12),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.95);
}

.variant-status-info {
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
}

.variant-status-icon {
    width: 46px;
    height: 46px;
    min-width: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    background: linear-gradient(145deg, #10b981, #059669);
    border: 1px solid rgba(255, 255, 255, 0.45);
    box-shadow: 0 8px 18px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    color: #ffffff;
    font-size: 19px;
}

.variant-status-info h4 {
    color: var(--ve-ink);
    font-family: 'Manrope', sans-serif;
    font-weight: 800;
    font-size: 15px;
    margin: 0 0 4px;
}

.variant-status-info p {
    color: var(--ve-muted);
    font-size: 12px;
    margin: 0;
}

/* CUSTOM SWITCH */

.variant-switch {
    display: inline-flex;
    align-items: center;
    gap: 11px;
    cursor: pointer;
    user-select: none;
    margin: 0;
}

.variant-switch input {
    position: absolute;
    opacity: 0;
    width: 1px;
    height: 1px;
}

.variant-switch-slider {
    position: relative;
    width: 49px;
    height: 27px;
    min-width: 49px;
    border-radius: 30px;
    background: #cbd5e1;
    transition: 0.25s;
}

.variant-switch-slider::before {
    content: "";
    position: absolute;
    top: 3px;
    left: 3px;
    width: 21px;
    height: 21px;
    border-radius: 50%;
    background: #ffffff;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15);
    transition: 0.25s;
}

.variant-switch input:checked + .variant-switch-slider {
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
}

.variant-switch input:checked + .variant-switch-slider::before {
    transform: translateX(22px);
}

.variant-switch input:focus-visible + .variant-switch-slider {
    outline: 3px solid rgba(124, 58, 237, 0.24);
}

.variant-switch-text {
    font-size: 13px;
    font-weight: 800;
    color: var(--ve-ink);
}

/* =========================================
   ACTION BUTTONS - 3D TACTILE STUDIO
========================================= */

.variant-edit-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    margin-top: 24px;
}

.variant-cancel-btn,
.variant-update-btn {
    min-height: 46px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0 22px;
    margin-left: 11px;
    border-radius: 13px;
    font-size: 12.5px;
    font-weight: 800;
    text-decoration: none !important;
    transition: all 0.22s ease;
}

/* CANCEL BUTTON */

.variant-cancel-btn {
    background: linear-gradient(145deg, #ffffff, #f8faff);
    color: var(--ve-ink);
    border: 1px solid #dde4ff;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
}

.variant-cancel-btn:hover {
    background: #eef2ff;
    color: var(--ve-violet);
    border-color: #c7d2fe;
    transform: translateY(-2px);
}

/* 3D UPDATE BUTTON */

.variant-update-btn {
    color: #ffffff;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    border: 1px solid rgba(255, 255, 255, 0.28);
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
        inset 0 -2px 4px rgba(30, 27, 75, 0.25);
    cursor: pointer;
}

.variant-update-btn:hover {
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.variant-update-btn:active {
    transform: translateY(1px);
}

.variant-update-btn:focus,
.variant-cancel-btn:focus,
.variant-banner-back:focus {
    outline: none;
}

/* =========================================
   RESPONSIVE
========================================= */

@media(max-width:767px) {
    .variant-edit-banner {
        padding: 21px;
        align-items: flex-start;
    }

    .variant-banner-content h2 {
        font-size: 20px;
    }

    .variant-banner-icon {
        width: 47px;
        height: 47px;
        min-width: 47px;
        font-size: 19px;
    }

    .variant-banner-action {
        width: 100%;
    }

    .variant-banner-back {
        width: 100%;
    }

    .variant-product-card {
        padding: 17px;
        gap: 12px;
    }

    .variant-product-details {
        flex-basis: calc(100% - 70px);
    }

    .variant-product-status {
        width: 100%;
        margin-left: 0;
    }

    .variant-form-card {
        padding: 18px;
        border-radius: 18px;
    }

    .variant-status-card {
        padding: 18px;
        align-items: flex-start;
        flex-direction: column;
    }

    .variant-edit-actions {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .variant-cancel-btn,
    .variant-update-btn {
        width: 100%;
        margin: 5px 0;
    }
}
</style>
@endpush

@section('content')
<div class="variant-edit-page">

    {{-- 3D STUDIO PAGE BANNER --}}
    <div class="variant-edit-banner">

        <div class="variant-banner-content">
            <div class="variant-banner-icon">
                <i class="fas fa-layer-group"></i>
            </div>

            <div>
                <h2>Edit Product Variant</h2>
                <p>Update variant information, pricing and inventory details.</p>
            </div>
        </div>

        <div class="variant-banner-action">
            <a href="{{ route('products.variants.all') }}"
               class="variant-banner-back">
                <i class="fas fa-arrow-left"></i>
                Back to Variants
            </a>
        </div>

    </div>

    {{-- PARENT PRODUCT INFORMATION --}}
    <div class="variant-product-card">

        <div class="variant-product-icon">
            <i class="fas fa-paint-roller"></i>
        </div>

        <div class="variant-product-details">
            <span class="variant-info-label">Parent Product</span>
            <h4>{{ $product->product_name ?? 'Product' }}</h4>
            <p>Product ID: #{{ $product->id }}</p>
        </div>

        <div class="variant-product-status">
            @if($variant->status)
                <span class="variant-status-pill active">
                    <i class="fas fa-check-circle"></i>
                    Active Variant
                </span>
            @else
                <span class="variant-status-pill inactive">
                    <i class="fas fa-minus-circle"></i>
                    Inactive Variant
                </span>
            @endif
        </div>

    </div>

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>
                <i class="fas fa-exclamation-circle mr-1"></i>
                Please fix these errors:
            </strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- EDIT FORM --}}
    <form action="{{ route('products.variants.update', [$product->id, $variant->id]) }}"
          method="POST">

        @csrf
        @method('PUT')

        {{-- VARIANT INFORMATION --}}
        <div class="variant-form-card basic-card">

            <div class="variant-card-heading">
                <div class="variant-card-icon">
                    <i class="fas fa-layer-group"></i>
                </div>

                <div>
                    <h4>Variant Information</h4>
                    <p>Basic details of this product variant</p>
                </div>
            </div>

            <div class="row">

                <div class="col-md-4">
                    <div class="variant-form-group">
                        <label>
                            Variant Name <span class="variant-required">*</span>
                        </label>

                        <input type="text"
                               name="variant_name"
                               class="form-control variant-input"
                               value="{{ old('variant_name', $variant->variant_name) }}"
                               placeholder="Example: White 1 Litre"
                               required>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="variant-form-group">
                        <label>
                            SKU <span class="variant-required">*</span>
                        </label>

                        <input type="text"
                               name="sku"
                               class="form-control variant-input"
                               value="{{ old('sku', $variant->sku) }}"
                               placeholder="Unique SKU"
                               required>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="variant-form-group">
                        <label>Barcode</label>

                        <input type="text"
                               name="barcode"
                               class="form-control variant-input"
                               value="{{ old('barcode', $variant->barcode) }}"
                               placeholder="Enter barcode">
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="variant-form-group">
                        <label>Size</label>

                        <input type="text"
                               name="size"
                               class="form-control variant-input"
                               value="{{ old('size', $variant->size) }}"
                               placeholder="1 Litre / 4 Litre">
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="variant-form-group">
                        <label>Base</label>

                        <input type="text"
                               name="base"
                               class="form-control variant-input"
                               value="{{ old('base', $variant->base) }}"
                               placeholder="White Base">
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="variant-form-group">
                        <label>Finish</label>

                        <input type="text"
                               name="finish"
                               class="form-control variant-input"
                               value="{{ old('finish', $variant->finish) }}"
                               placeholder="Matte / Gloss">
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="variant-form-group">
                        <label>Shade</label>

                        <input type="text"
                               name="shade"
                               class="form-control variant-input"
                               value="{{ old('shade', $variant->shade) }}"
                               placeholder="Pearl White">
                    </div>
                </div>

            </div>
        </div>

        {{-- PRICING INFORMATION --}}
        <div class="variant-form-card pricing-card">

            <div class="variant-card-heading">
                <div class="variant-card-icon">
                    <i class="fas fa-rupee-sign"></i>
                </div>

                <div>
                    <h4>Pricing Information</h4>
                    <p>Update purchase price, selling price and MRP</p>
                </div>
            </div>

            <div class="row">

                <div class="col-md-4">
                    <div class="variant-form-group">
                        <label>
                            Purchase Price (₹) <span class="variant-required">*</span>
                        </label>

                        <input type="number"
                               name="purchase_price"
                               class="form-control variant-input"
                               value="{{ old('purchase_price', $variant->purchase_price) }}"
                               min="0"
                               step="0.01"
                               required>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="variant-form-group">
                        <label>
                            Selling Price (₹) <span class="variant-required">*</span>
                        </label>

                        <input type="number"
                               name="selling_price"
                               class="form-control variant-input"
                               value="{{ old('selling_price', $variant->selling_price) }}"
                               min="0"
                               step="0.01"
                               required>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="variant-form-group">
                        <label>
                            MRP (₹) <span class="variant-required">*</span>
                        </label>

                        <input type="number"
                               name="mrp"
                               class="form-control variant-input"
                               value="{{ old('mrp', $variant->mrp) }}"
                               min="0"
                               step="0.01"
                               required>
                    </div>
                </div>

            </div>
        </div>

        {{-- INVENTORY INFORMATION --}}
        <div class="variant-form-card inventory-card">

            <div class="variant-card-heading">
                <div class="variant-card-icon">
                    <i class="fas fa-boxes"></i>
                </div>

                <div>
                    <h4>Inventory Information</h4>
                    <p>Manage available stock and low stock alert level</p>
                </div>
            </div>

            <div class="row">

                <div class="col-md-6">
                    <div class="variant-form-group">
                        <label>
                            Stock Quantity <span class="variant-required">*</span>
                        </label>

                        <input type="number"
                               name="stock_quantity"
                               class="form-control variant-input"
                               value="{{ old('stock_quantity', $variant->stock_quantity) }}"
                               min="0"
                               required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="variant-form-group">
                        <label>
                            Minimum Stock Level <span class="variant-required">*</span>
                        </label>

                        <input type="number"
                               name="min_stock"
                               class="form-control variant-input"
                               value="{{ old('min_stock', $variant->min_stock) }}"
                               min="0"
                               required>
                    </div>
                </div>

            </div>
        </div>

        {{-- VARIANT STATUS --}}
        <div class="variant-status-card">

            <div class="variant-status-info">
                <div class="variant-status-icon">
                    <i class="fas fa-toggle-on"></i>
                </div>

                <div>
                    <h4>Variant Status</h4>
                    <p>Enable or disable this product variant</p>
                </div>
            </div>

            <label class="variant-switch">
                <input type="checkbox"
                       name="status"
                       value="1"
                       {{ old('status', $variant->status ? '1' : '0') == '1' ? 'checked' : '' }}>

                <span class="variant-switch-slider"></span>
                <span class="variant-switch-text">Active</span>
            </label>

        </div>

        {{-- ACTION BUTTONS --}}
        <div class="variant-edit-actions">

            <a href="{{ route('products.variants.all') }}"
               class="variant-cancel-btn">
                <i class="fas fa-times mr-1"></i>
                Cancel
            </a>

            <button type="submit" class="variant-update-btn">
                <i class="fas fa-save mr-1"></i>
                Update Variant
            </button>

        </div>

    </form>

</div>
@endsection
