@extends('layouts.app')

@section('title', 'Edit Product')
@section('page_title', 'Edit Product')
@section('page_subtitle', 'Update paint product details')

@push('styles')
<style>
/* =========================================
   ZAPPAINTPRO - EDIT PRODUCT
   3D Tactile Studio Theme (Cyan + Violet + Magenta)
========================================= */

:root {
    --prod-edit-ink: #13112b;
    --prod-edit-muted: #5c647d;
    --prod-edit-cyan: #06b6d4;
    --prod-edit-violet: #7c3aed;
    --prod-edit-magenta: #ec4899;
    --prod-edit-emerald: #10b981;
    --prod-edit-cobalt: #2563eb;
}

.product-edit-page {
    color: var(--prod-edit-ink);
    min-height: calc(100vh - 100px);
    padding: 5px 0 30px;
    font-family: 'DM Sans', 'Inter', sans-serif;
    animation: productEditFade .45s ease;
}

@keyframes productEditFade {
    from { opacity: 0; transform: translateY(12px); }
    to { opacity: 1; transform: translateY(0); }
}

/* 3D STUDIO HERO */

.product-edit-hero {
    position: relative;
    overflow: hidden;
    padding: 27px 30px;
    margin-bottom: 25px;
    border-radius: 24px;
    color: #ffffff;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
}

.product-edit-hero::before {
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

.product-edit-hero::after {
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

.product-edit-hero-content {
    position: relative;
    z-index: 2;
}

.product-edit-title {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    font-family: 'Manrope', sans-serif;
    font-size: 24px;
    font-weight: 800;
    letter-spacing: -0.4px;
    margin: 0 0 6px;
    color: #ffffff;
}

.product-edit-title-icon {
    width: 50px;
    height: 50px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-right: 14px;
    border-radius: 17px;
    color: #ffffff;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.35);
    box-shadow:
        0 12px 22px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    font-size: 19px;
}

.product-edit-subtitle {
    margin: 0;
    color: #cbd5e1;
    font-size: 12px;
}

/* HERO BACK BUTTON */

.product-edit-back {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 11px 18px;
    border-radius: 13px;
    background: rgba(255, 255, 255, 0.12);
    color: #ffffff !important;
    border: 1px solid rgba(255, 255, 255, 0.24);
    text-decoration: none !important;
    font-size: 12px;
    font-weight: 700;
    box-shadow:
        0 8px 18px -6px rgba(0, 0, 0, 0.25),
        inset 0 1px 0 rgba(255, 255, 255, 0.25);
    transition: 0.22s ease;
}

.product-edit-back:hover {
    color: var(--prod-edit-ink) !important;
    background: #ffffff;
    border-color: #ffffff;
    transform: translateY(-2px);
}

/* 3D MAIN FORM CARD */

.product-edit-card {
    overflow: hidden;
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
}

/* FORM CARD HEADER */

.product-edit-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    padding: 22px 27px;
    background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
    border-bottom: 1px solid #e0e7ff;
}

.product-edit-card-heading {
    display: flex;
    align-items: center;
}

.product-edit-card-icon {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-right: 14px;
    border-radius: 15px;
    color: #ffffff;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    box-shadow:
        0 8px 18px -6px rgba(124, 58, 237, 0.48),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    font-size: 19px;
}

.product-edit-card-header h5 {
    margin: 0;
    color: var(--prod-edit-ink);
    font-family: 'Manrope', sans-serif;
    font-size: 16px;
    font-weight: 800;
}

.product-edit-card-header p {
    margin: 4px 0 0;
    color: var(--prod-edit-muted);
    font-size: 11.5px;
}

/* FORM BODY */

.product-edit-body {
    padding: 27px;
}

/* 3D TACTILE CLAY SECTION CARDS */

.product-edit-section {
    position: relative;
    overflow: hidden;
    padding: 23px 24px;
    margin-bottom: 22px;
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    box-shadow:
        0 12px 26px -10px rgba(30, 27, 75, 0.12),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.9);
    transition: 0.25s ease;
}

.product-edit-section:hover {
    transform: translateY(-2px);
    box-shadow:
        0 18px 32px -10px rgba(30, 27, 75, 0.17),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.95);
}

.section-basic {
    background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
}

.section-tax {
    background: linear-gradient(145deg, #ffffff 0%, #e0e7ff 100%);
}

.section-pricing {
    background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
}

.section-stock {
    background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
}

/* SECTION HEADING */

.product-section-heading {
    display: flex;
    align-items: center;
    margin-bottom: 22px;
}

.product-section-icon {
    width: 46px;
    height: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-right: 13px;
    border-radius: 15px;
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.45);
    font-size: 17px;
}

.section-basic .product-section-icon {
    background: linear-gradient(145deg, #06b6d4, #2563eb);
    box-shadow: 0 8px 18px -6px rgba(6, 182, 212, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.section-tax .product-section-icon {
    background: linear-gradient(145deg, #2563eb, #7c3aed);
    box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.section-pricing .product-section-icon {
    background: linear-gradient(145deg, #7c3aed, #ec4899);
    box-shadow: 0 8px 18px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.section-stock .product-section-icon {
    background: linear-gradient(145deg, #ec4899, #be185d);
    box-shadow: 0 8px 18px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.product-section-heading h6 {
    margin: 0;
    color: var(--prod-edit-ink);
    font-family: 'Manrope', sans-serif;
    font-size: 15px;
    font-weight: 800;
}

.product-section-heading small {
    display: block;
    margin-top: 3px;
    color: var(--prod-edit-muted);
    font-size: 11px;
}

/* FORM GRID */

.product-edit-fields {
    margin-left: -8px;
    margin-right: -8px;
}

.product-edit-fields > [class*="col-"] {
    padding-left: 8px;
    padding-right: 8px;
    margin-bottom: 17px;
}

/* LABELS */

.product-edit-page .form-label {
    display: block;
    margin-bottom: 8px;
    color: var(--prod-edit-ink);
    font-size: 12px;
    font-weight: 800;
}

.product-required {
    color: var(--prod-edit-magenta);
    margin-left: 3px;
}

/* INPUTS */

.product-edit-page .form-control,
.product-edit-page .form-select {
    width: 100%;
    min-height: 47px;
    padding: 11px 14px;
    border: 1px solid #dde4ff;
    border-radius: 12px;
    background-color: #ffffff;
    color: var(--prod-edit-ink);
    font-size: 12px;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: 0.22s ease;
}

.product-edit-page .form-control:hover,
.product-edit-page .form-select:hover {
    border-color: #c7d2fe;
}

.product-edit-page .form-control:focus,
.product-edit-page .form-select:focus {
    border-color: var(--prod-edit-violet);
    outline: none;
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
}

.product-edit-page .form-control::placeholder {
    color: #94a3b8;
    font-size: 11px;
}

.product-edit-page .form-control:disabled {
    background: #eef2ff;
    cursor: not-allowed;
}

/* BOOTSTRAP 4 INPUT GROUP FIX */

.product-edit-page .input-group {
    display: flex !important;
    flex-wrap: nowrap !important;
    align-items: stretch;
    width: 100%;
    border-radius: 12px;
    box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.08);
}

.product-edit-page .input-group-prepend {
    display: flex;
    flex: 0 0 auto;
}

.product-edit-page .input-group-text {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 46px;
    height: 47px;
    padding: 0 13px;
    border: 1px solid #dde4ff;
    border-right: 0;
    border-radius: 12px 0 0 12px;
    background: linear-gradient(135deg, #eef2ff, #ede9fe);
    color: var(--prod-edit-violet);
    font-size: 14px;
    font-weight: 800;
}

.product-edit-page .input-group > .form-control {
    position: relative;
    flex: 1 1 auto;
    width: 1%;
    min-width: 0;
    height: 47px;
    border-radius: 0 12px 12px 0;
    box-shadow: none;
}

.product-edit-page .input-group > .form-control:focus {
    z-index: 2;
}

/* INFO BOX */

.product-edit-info {
    display: flex;
    align-items: flex-start;
    padding: 15px 17px;
    border: 1px solid #c7d2fe;
    border-radius: 14px;
    background: rgba(255, 255, 255, 0.85);
    color: var(--prod-edit-ink);
    font-size: 11.5px;
    line-height: 1.65;
}

.product-edit-info i {
    margin-right: 11px;
    margin-top: 2px;
    color: var(--prod-edit-violet);
    font-size: 16px;
}

/* VALIDATION */

.product-edit-page .alert {
    border: none;
    border-radius: 14px;
    box-shadow: 0 8px 20px -8px rgba(190, 24, 93, 0.22);
    font-size: 12px;
}

.product-edit-page .alert ul {
    padding-left: 20px;
}

/* FOOTER */

.product-edit-footer {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    flex-wrap: wrap;
    padding: 20px 27px;
    border-top: 1px solid #e0e7ff;
    background: #f8faff;
}

.product-edit-footer .btn {
    min-height: 44px;
    margin-left: 10px;
    padding: 11px 22px;
    border-radius: 13px;
    font-size: 12px;
    font-weight: 800;
    transition: 0.22s ease;
    cursor: pointer;
}

/* CANCEL */

.product-edit-cancel {
    border: 1px solid #dde4ff;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    color: var(--prod-edit-ink);
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
}

.product-edit-cancel:hover {
    color: var(--prod-edit-violet);
    background: #eef2ff;
    border-color: #c7d2fe;
    transform: translateY(-2px);
}

/* 3D UPDATE BUTTON */

.product-edit-update {
    border: 1px solid rgba(255, 255, 255, 0.28);
    color: #ffffff;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
        inset 0 -2px 4px rgba(30, 27, 75, 0.25);
}

.product-edit-update:hover {
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.product-edit-update:active {
    transform: translateY(1px);
}

/* RESPONSIVE */

@media (max-width: 768px) {
    .product-edit-page {
        padding-top: 0;
    }

    .product-edit-hero {
        padding: 21px;
    }

    .product-edit-title {
        font-size: 21px;
    }

    .product-edit-card-header {
        padding: 19px;
    }

    .product-edit-body {
        padding: 16px;
    }

    .product-edit-section {
        padding: 18px;
        margin-bottom: 18px;
    }

    .product-edit-footer {
        padding: 17px;
    }

    .product-edit-footer .btn {
        flex: 1 1 100%;
        margin: 5px 0;
    }
}

@media (max-width: 480px) {
    .product-edit-title-icon {
        width: 42px;
        height: 42px;
        font-size: 16px;
    }

    .product-edit-back {
        width: 100%;
        margin-top: 15px;
    }
}
</style>
@endpush

@section('content')

<div class="product-edit-page">

    {{-- 3D STUDIO PAGE HERO --}}
    <div class="product-edit-hero">
        <div class="product-edit-hero-content d-flex flex-wrap justify-content-between align-items-center">

            <div>
                <h2 class="product-edit-title">
                    <span class="product-edit-title-icon">
                        <i class="fas fa-box-open"></i>
                    </span>
                    Edit Product
                </h2>

                <p class="product-edit-subtitle">
                    Update product information, tax, pricing and inventory details
                </p>
            </div>

            <a href="{{ route('products.index') }}" class="product-edit-back">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Products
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
    <div class="product-edit-card">

        <div class="product-edit-card-header">

            <div class="product-edit-card-heading">
                <div class="product-edit-card-icon">
                    <i class="fas fa-clipboard-list"></i>
                </div>

                <div>
                    <h5>Product Information</h5>
                    <p>Update all product details carefully</p>
                </div>
            </div>

            <span class="badge px-3 py-2"
                  style="color: var(--prod-edit-violet); background: #ede9fe; border-radius: 20px; font-size: 11px; font-weight: 800;">
                <i class="fas fa-edit mr-1"></i> Editing Product
            </span>

        </div>

        <form action="{{ route('products.update', $product->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="product-edit-body">

                {{-- BASIC PRODUCT DETAILS --}}
                <div class="product-edit-section section-basic">

                    <div class="product-section-heading">
                        <div class="product-section-icon">
                            <i class="fas fa-box"></i>
                        </div>

                        <div>
                            <h6>Basic Product Details</h6>
                            <small>Product identification and classification</small>
                        </div>
                    </div>

                    <div class="row product-edit-fields">

                        <div class="col-md-6">
                            <label class="form-label">
                                Product Name <span class="product-required">*</span>
                            </label>

                            <input type="text"
                                   name="product_name"
                                   class="form-control"
                                   value="{{ old('product_name', $product->product_name) }}"
                                   placeholder="Enter product name"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                SKU / Product Code <span class="product-required">*</span>
                            </label>

                            <input type="text"
                                   name="sku"
                                   class="form-control"
                                   value="{{ old('sku', $product->sku) }}"
                                   placeholder="Enter SKU"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Brand</label>

                            <select name="brand" class="form-control">
                                <option value="">Select Brand</option>

                                @foreach($brands as $brand)
                                    <option value="{{ $brand->brand_name }}"
                                        {{ old('brand', $product->brand) == $brand->brand_name ? 'selected' : '' }}>
                                        {{ $brand->brand_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Category</label>

                            <select name="category" class="form-control">
                                <option value="">Select Category</option>

                                @foreach($categories as $category)
                                    <option value="{{ $category->category_name }}"
                                        {{ old('category', $product->category) == $category->category_name ? 'selected' : '' }}>
                                        {{ $category->category_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>
                </div>

                {{-- TAX INFORMATION --}}
                <div class="product-edit-section section-tax">

                    <div class="product-section-heading">
                        <div class="product-section-icon">
                            <i class="fas fa-file-invoice"></i>
                        </div>

                        <div>
                            <h6>Tax Information</h6>
                            <small>HSN code, GST rate and maximum retail price</small>
                        </div>
                    </div>

                    <div class="row product-edit-fields">

                        <div class="col-md-4">
                            <label class="form-label">HSN Code</label>

                            <input type="text"
                                   name="hsn_code"
                                   class="form-control"
                                   value="{{ old('hsn_code', $product->hsn_code) }}"
                                   placeholder="Enter HSN code">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">
                                GST Rate (%) <span class="product-required">*</span>
                            </label>

                            <select name="gst_rate" class="form-control" required>
                                <option value="">Select GST</option>

                                @foreach([0, 5, 12, 18, 28] as $rate)
                                    <option value="{{ $rate }}"
                                        {{ (string)old('gst_rate', $product->gst_rate) === (string)$rate ? 'selected' : '' }}>
                                        {{ $rate }}%
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">
                                MRP (₹) <span class="product-required">*</span>
                            </label>

                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">₹</span>
                                </div>

                                <input type="number"
                                       name="mrp"
                                       class="form-control"
                                       value="{{ old('mrp', $product->mrp) }}"
                                       min="0"
                                       step="0.01"
                                       placeholder="Enter MRP"
                                       required>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- PRICING INFORMATION --}}
                <div class="product-edit-section section-pricing">

                    <div class="product-section-heading">
                        <div class="product-section-icon">
                            <i class="fas fa-indian-rupee-sign"></i>
                        </div>

                        <div>
                            <h6>Pricing Information</h6>
                            <small>Product unit, purchase price and selling price</small>
                        </div>
                    </div>

                    <div class="row product-edit-fields">

                        <div class="col-md-4">
                            <label class="form-label">
                                Unit <span class="product-required">*</span>
                            </label>

                            <select name="unit" class="form-control" required>
                                @foreach(['Piece', 'Litre', 'Kg', 'Box', 'Pack', 'Set', 'Bottle'] as $unit)
                                    <option value="{{ $unit }}"
                                        {{ old('unit', $product->unit) == $unit ? 'selected' : '' }}>
                                        {{ $unit }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">
                                Purchase Price (₹) <span class="product-required">*</span>
                            </label>

                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">₹</span>
                                </div>

                                <input type="number"
                                       name="purchase_price"
                                       class="form-control"
                                       value="{{ old('purchase_price', $product->purchase_price) }}"
                                       min="0"
                                       step="0.01"
                                       placeholder="Enter purchase price"
                                       required>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">
                                Selling Price (₹) <span class="product-required">*</span>
                            </label>

                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">₹</span>
                                </div>

                                <input type="number"
                                       name="selling_price"
                                       class="form-control"
                                       value="{{ old('selling_price', $product->selling_price) }}"
                                       min="0"
                                       step="0.01"
                                       placeholder="Enter selling price"
                                       required>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- INVENTORY & STOCK --}}
                <div class="product-edit-section section-stock">

                    <div class="product-section-heading">
                        <div class="product-section-icon">
                            <i class="fas fa-warehouse"></i>
                        </div>

                        <div>
                            <h6>Inventory & Stock</h6>
                            <small>Current stock quantity and minimum stock alert</small>
                        </div>
                    </div>

                    <div class="row product-edit-fields">

                        <div class="col-md-6">
                            <label class="form-label">
                                Stock Quantity <span class="product-required">*</span>
                            </label>

                            <input type="number"
                                   name="stock_quantity"
                                   class="form-control"
                                   value="{{ old('stock_quantity', $product->stock_quantity) }}"
                                   min="0"
                                   step="0.01"
                                   placeholder="Enter stock quantity"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                Minimum Stock Alert <span class="product-required">*</span>
                            </label>

                            <input type="number"
                                   name="min_stock"
                                   class="form-control"
                                   value="{{ old('min_stock', $product->min_stock) }}"
                                   min="0"
                                   step="0.01"
                                   placeholder="Enter minimum stock"
                                   required>
                        </div>

                    </div>

                    <div class="product-edit-info">
                        <i class="fas fa-circle-info"></i>

                        <div>
                            <strong>Stock Alert Information</strong><br>
                            By setting a minimum stock level, the product can be identified as Low Stock when the stock runs low.
                        </div>
                    </div>

                </div>

            </div>

            {{-- FORM FOOTER --}}
            <div class="product-edit-footer">

                <a href="{{ route('products.index') }}"
                   class="btn product-edit-cancel">
                    <i class="fas fa-times mr-2"></i>
                    Cancel
                </a>

                <button type="submit" class="btn product-edit-update">
                    <i class="fas fa-save mr-2"></i>
                    Update Product
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
