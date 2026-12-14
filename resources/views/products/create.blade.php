@extends('layouts.app')

@section('title', 'Add Product')
@section('page_title', 'Add Product')
@section('page_subtitle', 'Create a new paint product in inventory')

@push('styles')
<style>
/* =========================================================
   ZAPPAINTPRO - ADD PRODUCT
   3D Tactile Studio Theme (Cyan + Violet + Magenta)
========================================================= */

:root {
    --prod-create-ink: #13112b;
    --prod-create-muted: #5c647d;
    --prod-create-cyan: #06b6d4;
    --prod-create-violet: #7c3aed;
    --prod-create-magenta: #ec4899;
    --prod-create-emerald: #10b981;
    --prod-create-cobalt: #2563eb;
}

.product-create-page {
    padding-bottom: 28px;
    color: var(--prod-create-ink);
    font-family: 'DM Sans', 'Inter', sans-serif;
    animation: productPageEnter .45s ease;
}

@keyframes productPageEnter {
    from { opacity: 0; transform: translateY(12px); }
    to { opacity: 1; transform: translateY(0); }
}

.product-create-page * {
    box-sizing: border-box;
}

/* ================= 3D STUDIO HERO HEADER ================= */

.product-create-header {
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

.product-create-header::before {
    content: "";
    position: absolute;
    width: 240px;
    height: 240px;
    top: -115px;
    right: 90px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
    pointer-events: none;
}

.product-create-header::after {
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

.product-create-header-content {
    position: relative;
    z-index: 2;
}

.product-create-heading {
    display: flex;
    align-items: center;
    margin: 0 0 6px;
    color: #ffffff;
    font-family: 'Manrope', sans-serif;
    font-size: 24px;
    font-weight: 800;
    letter-spacing: -0.4px;
}

.product-create-heading i {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 50px;
    height: 50px;
    margin-right: 14px;
    border-radius: 17px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.35);
    color: #ffffff;
    font-size: 19px;
    box-shadow:
        0 12px 22px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.product-create-subtitle {
    margin: 0;
    color: #cbd5e1;
    font-size: 12px;
}

/* ================= BACK BUTTON ================= */

.product-back-btn {
    position: relative;
    z-index: 2;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 11px 18px;
    border-radius: 13px;
    border: 1px solid rgba(255, 255, 255, 0.24);
    background: rgba(255, 255, 255, 0.12);
    color: #ffffff !important;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none !important;
    box-shadow:
        0 8px 18px -6px rgba(0, 0, 0, 0.25),
        inset 0 1px 0 rgba(255, 255, 255, 0.25);
    transition: all 0.22s ease;
}

.product-back-btn:hover {
    color: var(--prod-create-ink) !important;
    background: #ffffff;
    border-color: #ffffff;
    transform: translateY(-2px);
}

/* ================= VALIDATION ================= */

.product-create-page .alert {
    border: none;
    border-radius: 14px;
    font-size: 12px;
    box-shadow: 0 8px 20px -8px rgba(190, 24, 93, 0.22);
}

.product-create-page .alert-danger {
    color: #be185d;
    background: #fce7f3;
}

/* ================= 3D MAIN FORM CARD ================= */

.product-form-card {
    overflow: hidden;
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
}

/* ================= FORM HEADER ================= */

.product-form-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 22px 25px;
    background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
    border-bottom: 1px solid #e0e7ff;
}

.product-form-header h5 {
    margin: 0 0 4px;
    color: var(--prod-create-ink);
    font-family: 'Manrope', sans-serif;
    font-size: 16px;
    font-weight: 800;
}

.product-form-header p {
    margin: 0;
    color: var(--prod-create-muted);
    font-size: 11px;
}

.product-form-header-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 48px;
    height: 48px;
    border-radius: 15px;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #ffffff;
    font-size: 19px;
    box-shadow:
        0 8px 18px -6px rgba(124, 58, 237, 0.48),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

/* ================= FORM BODY ================= */

.product-form-body {
    padding: 25px;
}

/* ================= 3D TACTILE CLAY SECTION CARDS ================= */

.product-section {
    position: relative;
    padding: 23px;
    margin-bottom: 22px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 20px;
    background: linear-gradient(145deg, #ffffff 0%, #f5f7ff 100%);
    box-shadow:
        0 12px 26px -10px rgba(30, 27, 75, 0.12),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.9);
    transition: all 0.25s ease;
}

.product-section:hover {
    transform: translateY(-2px);
    box-shadow:
        0 18px 32px -10px rgba(30, 27, 75, 0.17),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.95);
}

/* Section Heading */

.product-section-heading {
    display: flex;
    align-items: center;
    margin-bottom: 22px;
    padding-bottom: 16px;
    border-bottom: 1px solid #e0e7ff;
}

.product-section-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 45px;
    height: 45px;
    margin-right: 13px;
    border-radius: 14px;
    background: linear-gradient(145deg, #06b6d4, #2563eb);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #ffffff;
    font-size: 16px;
    box-shadow: 0 8px 18px -6px rgba(6, 182, 212, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.product-section-icon.pricing-icon {
    background: linear-gradient(145deg, #7c3aed, #ec4899);
    box-shadow: 0 8px 18px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.product-section-icon.stock-icon {
    background: linear-gradient(145deg, #10b981, #06b6d4);
    box-shadow: 0 8px 18px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.product-section-heading h6 {
    margin: 0;
    color: var(--prod-create-ink);
    font-family: 'Manrope', sans-serif;
    font-size: 14.5px;
    font-weight: 800;
}

.product-section-heading small {
    display: block;
    margin-top: 3px;
    color: var(--prod-create-muted);
    font-size: 10.5px;
}

/* ================= FORM FIELDS ================= */

.product-create-page .form-label {
    display: block;
    margin-bottom: 8px;
    color: var(--prod-create-ink);
    font-size: 11.5px;
    font-weight: 800;
}

.product-required {
    margin-left: 3px;
    color: var(--prod-create-magenta);
}

.product-create-page .form-control {
    width: 100%;
    height: 45px;
    padding: 10px 13px;
    border: 1px solid #dde4ff;
    border-radius: 12px;
    background: #ffffff;
    color: var(--prod-create-ink);
    font-size: 12px;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: all 0.22s ease;
}

.product-create-page .form-control:hover {
    border-color: #c7d2fe;
}

.product-create-page .form-control:focus {
    border-color: var(--prod-create-violet);
    outline: none;
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
}

.product-create-page .form-control::placeholder {
    color: #94a3b8;
    font-size: 11px;
}

/* Select Fields */

.product-create-page select.form-control {
    cursor: pointer;
    padding-right: 28px;
}

/* ================= INPUT GROUP FIX ================= */

.product-create-page .input-group {
    display: flex;
    flex-wrap: nowrap;
    align-items: stretch;
    width: 100%;
    min-width: 0;
    border-radius: 12px;
    box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.08);
}

.product-create-page .input-group-prepend {
    display: flex;
    flex: 0 0 auto;
    margin-right: 0;
}

.product-create-page .input-group-text {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    min-width: 44px;
    height: 45px;
    padding: 8px 12px;
    border: 1px solid #dde4ff;
    border-radius: 12px 0 0 12px;
    background: linear-gradient(135deg, #eef2ff, #ede9fe);
    color: var(--prod-create-violet);
    font-size: 13px;
    font-weight: 800;
}

.product-create-page .input-group .form-control {
    position: relative;
    flex: 1 1 auto;
    width: 1%;
    min-width: 0;
    height: 45px;
    margin-left: 0;
    border-radius: 0 12px 12px 0;
    box-shadow: none;
}

.product-create-page .input-group .form-control:focus {
    z-index: 3;
}

.product-create-page .input-group:focus-within {
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.12);
}

.product-create-page .input-group:focus-within .input-group-text {
    border-color: var(--prod-create-violet);
}

/* Field spacing */

.product-field {
    margin-bottom: 19px;
}

.product-field:last-child {
    margin-bottom: 0;
}

/* ================= INFO BOX ================= */

.product-info-box {
    display: flex;
    align-items: flex-start;
    padding: 14px 16px;
    border: 1px solid #c7d2fe;
    border-radius: 13px;
    background: linear-gradient(135deg, #ecfeff, #ede9fe);
    color: var(--prod-create-muted);
    font-size: 11px;
    line-height: 1.65;
}

.product-info-box > i {
    margin-right: 11px;
    margin-top: 2px;
    color: var(--prod-create-violet);
    font-size: 16px;
}

.product-info-box strong {
    color: var(--prod-create-ink);
    font-weight: 800;
}

/* ================= FORM FOOTER ================= */

.product-form-footer {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    flex-wrap: wrap;
    padding: 19px 25px;
    border-top: 1px solid #e0e7ff;
    background: #f8faff;
}

/* Cancel Button */

.product-btn-light {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-right: 11px;
    padding: 11px 19px;
    border: 1px solid #dde4ff;
    border-radius: 13px;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    color: var(--prod-create-ink);
    font-size: 11.5px;
    font-weight: 800;
    text-decoration: none !important;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    transition: all 0.22s ease;
}

.product-btn-light:hover {
    color: var(--prod-create-violet);
    background: #eef2ff;
    border-color: #c7d2fe;
    transform: translateY(-2px);
}

/* 3D Save Button */

.product-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 11px 22px;
    border: 1px solid rgba(255, 255, 255, 0.28);
    border-radius: 13px;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    color: #ffffff;
    font-size: 11.5px;
    font-weight: 800;
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
        inset 0 -2px 4px rgba(30, 27, 75, 0.25);
    transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1);
    cursor: pointer;
}

.product-btn-primary:hover {
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.product-btn-primary:active {
    transform: translateY(0);
}

/* ================= RESPONSIVE ================= */

@media(max-width:767px) {
    .product-create-header {
        padding: 21px;
    }

    .product-create-heading {
        font-size: 20px;
    }

    .product-create-header-content {
        display: block !important;
    }

    .product-back-btn {
        margin-top: 17px;
    }

    .product-form-header {
        padding: 18px;
    }

    .product-form-body {
        padding: 15px;
    }

    .product-section {
        padding: 17px;
        margin-bottom: 17px;
    }

    .product-section-heading {
        margin-bottom: 18px;
    }

    .product-form-footer {
        padding: 17px;
    }
}

@media(max-width:480px) {
    .product-create-heading {
        font-size: 18px;
    }

    .product-create-heading i {
        width: 40px;
        height: 40px;
        font-size: 16px;
    }

    .product-form-footer {
        display: block;
    }

    .product-btn-light,
    .product-btn-primary {
        width: 100%;
        margin: 0 0 12px;
        text-align: center;
    }

    .product-btn-primary {
        margin-bottom: 0;
    }
}
</style>
@endpush

@section('content')

<div class="product-create-page">

    {{-- ================= 3D STUDIO HERO HEADER ================= --}}
    <div class="product-create-header">

        <div class="product-create-header-content d-flex flex-wrap justify-content-between align-items-center">

            <div>
                <h2 class="product-create-heading">
                    <i class="fa-solid fa-box-open"></i>
                    Add New Product
                </h2>

                <p class="product-create-subtitle">
                    Manage paint product details, pricing and inventory
                </p>
            </div>

            <a href="{{ route('products.index') }}" class="product-back-btn">
                <i class="fa-solid fa-arrow-left mr-2"></i>
                Back to Products
            </a>

        </div>

    </div>

    {{-- ================= VALIDATION ERRORS ================= --}}
    @if($errors->any())
        <div class="alert alert-danger mb-4">

            <strong>
                <i class="fa-solid fa-circle-exclamation mr-2"></i>
                Please fix the following errors:
            </strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    {{-- ================= MAIN FORM CARD ================= --}}
    <div class="product-form-card">

        {{-- FORM HEADER --}}
        <div class="product-form-header">

            <div>
                <h5>
                    <i class="fa-solid fa-clipboard-list mr-2" style="color: var(--prod-create-violet);"></i>
                    Product Information
                </h5>

                <p>Enter all required product details below</p>
            </div>

            <div class="product-form-header-icon">
                <i class="fa-solid fa-paint-roller"></i>
            </div>

        </div>

        <form action="{{ route('products.store') }}" method="POST">
            @csrf

            <div class="product-form-body">

                {{-- ================= BASIC INFORMATION ================= --}}
                <div class="product-section">

                    <div class="product-section-heading">

                        <div class="product-section-icon">
                            <i class="fa-solid fa-box"></i>
                        </div>

                        <div>
                            <h6>Basic Product Details</h6>
                            <small>Product identification and classification</small>
                        </div>

                    </div>

                    <div class="row">

                        {{-- PRODUCT NAME --}}
                        <div class="col-md-6 product-field">
                            <label class="form-label">
                                Product Name<span class="product-required">*</span>
                            </label>

                            <input type="text"
                                   name="product_name"
                                   class="form-control"
                                   value="{{ old('product_name') }}"
                                   placeholder="e.g. Premium Interior Emulsion"
                                   required>
                        </div>

                        {{-- SKU --}}
                        <div class="col-md-6 product-field">
                            <label class="form-label">
                                SKU / Product Code<span class="product-required">*</span>
                            </label>

                            <input type="text"
                                   name="sku"
                                   class="form-control"
                                   value="{{ old('sku') }}"
                                   placeholder="e.g. PAINT-001"
                                   required>
                        </div>

                        {{-- BRAND --}}
                        <div class="col-md-6 product-field">
                            <label class="form-label">
                                Brand<span class="product-required">*</span>
                            </label>

                            <select name="brand" class="form-control" required>
                                <option value="">Choose Brand</option>

                                @foreach($brands as $brand)
                                    <option value="{{ $brand->brand_name }}"
                                        {{ old('brand') == $brand->brand_name ? 'selected' : '' }}>
                                        {{ $brand->brand_name }}
                                    </option>
                                @endforeach
                            </select>

                            @if($brands->isEmpty())
                                <small class="text-danger d-block mt-2">
                                    No active brands available. Add a brand first.
                                </small>
                            @endif
                        </div>

                        {{-- CATEGORY --}}
                        <div class="col-md-6 product-field">
                            <label class="form-label">
                                Category<span class="product-required">*</span>
                            </label>

                            <select name="category" class="form-control" required>
                                <option value="">Choose Category</option>

                                @foreach($categories as $category)
                                    <option value="{{ $category->category_name }}"
                                        {{ old('category') == $category->category_name ? 'selected' : '' }}>
                                        {{ $category->category_name }}
                                    </option>
                                @endforeach
                            </select>

                            @if($categories->isEmpty())
                                <small class="text-danger d-block mt-2">
                                    No active categories available. Add a category first.
                                </small>
                            @endif
                        </div>

                        {{-- UNIT --}}
                        <div class="col-md-6 product-field">
                            <label class="form-label">
                                Unit<span class="product-required">*</span>
                            </label>

                            <select name="unit" class="form-control" required>
                                @foreach(['Piece','Litre','ML','KG','Gram','Pack','Box','Bucket','Bag'] as $unit)
                                    <option value="{{ $unit }}"
                                        {{ old('unit','Litre') == $unit ? 'selected' : '' }}>
                                        {{ $unit }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>

                </div>

                {{-- ================= PRICING INFORMATION ================= --}}
                <div class="product-section">

                    <div class="product-section-heading">

                        <div class="product-section-icon pricing-icon">
                            <i class="fa-solid fa-indian-rupee-sign"></i>
                        </div>

                        <div>
                            <h6>Pricing Information</h6>
                            <small>MRP, GST, purchase and selling price details</small>
                        </div>

                    </div>

                    <div class="row">

                        {{-- MRP --}}
                        <div class="col-md-6 product-field">
                            <label class="form-label">
                                MRP<span class="product-required">*</span>
                            </label>

                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">₹</span>
                                </div>

                                <input type="number"
                                       name="mrp"
                                       class="form-control"
                                       value="{{ old('mrp',0) }}"
                                       min="0"
                                       step="0.01"
                                       placeholder="Enter MRP"
                                       required>
                            </div>
                        </div>

                        {{-- GST RATE --}}
                        <div class="col-md-6 product-field">
                            <label class="form-label">
                                GST Rate (%)<span class="product-required">*</span>
                            </label>

                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                        <i class="fa-solid fa-percent"></i>
                                    </span>
                                </div>

                                <input type="number"
                                       name="gst_rate"
                                       class="form-control"
                                       value="{{ old('gst_rate',18) }}"
                                       min="0"
                                       max="100"
                                       step="0.01"
                                       placeholder="Enter GST Rate"
                                       required>
                            </div>
                        </div>

                        {{-- PURCHASE PRICE --}}
                        <div class="col-md-6 product-field">
                            <label class="form-label">
                                Purchase Price<span class="product-required">*</span>
                            </label>

                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">₹</span>
                                </div>

                                <input type="number"
                                       name="purchase_price"
                                       class="form-control"
                                       value="{{ old('purchase_price',0) }}"
                                       min="0"
                                       step="0.01"
                                       placeholder="0.00"
                                       required>
                            </div>
                        </div>

                        {{-- SELLING PRICE --}}
                        <div class="col-md-6 product-field">
                            <label class="form-label">
                                Selling Price<span class="product-required">*</span>
                            </label>

                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">₹</span>
                                </div>

                                <input type="number"
                                       name="selling_price"
                                       class="form-control"
                                       value="{{ old('selling_price',0) }}"
                                       min="0"
                                       step="0.01"
                                       placeholder="0.00"
                                       required>
                            </div>
                        </div>

                    </div>

                </div>

                {{-- ================= INVENTORY & STOCK ================= --}}
                <div class="product-section">

                    <div class="product-section-heading">

                        <div class="product-section-icon stock-icon">
                            <i class="fa-solid fa-warehouse"></i>
                        </div>

                        <div>
                            <h6>Inventory & Stock</h6>
                            <small>Opening inventory and stock alert settings</small>
                        </div>

                    </div>

                    <div class="row">

                        {{-- OPENING STOCK --}}
                        <div class="col-md-6 product-field">
                            <label class="form-label">
                                Opening Stock<span class="product-required">*</span>
                            </label>

                            <input type="number"
                                   name="stock_quantity"
                                   class="form-control"
                                   value="{{ old('stock_quantity',0) }}"
                                   min="0"
                                   step="0.01"
                                   placeholder="Enter opening stock"
                                   required>
                        </div>

                        {{-- MINIMUM STOCK --}}
                        <div class="col-md-6 product-field">
                            <label class="form-label">
                                Minimum Stock Alert<span class="product-required">*</span>
                            </label>

                            <input type="number"
                                   name="min_stock"
                                   class="form-control"
                                   value="{{ old('min_stock',5) }}"
                                   min="0"
                                   step="0.01"
                                   placeholder="Enter minimum stock"
                                   required>
                        </div>

                    </div>

                    {{-- STOCK INFO --}}
                    <div class="product-info-box mt-2">

                        <i class="fa-solid fa-circle-info"></i>

                        <div>
                            <strong>Stock Alert Information</strong><br>
                            By setting a minimum stock level, the product can be identified as Low Stock when the stock runs low.
                        </div>

                    </div>

                </div>

            </div>

            {{-- ================= FORM FOOTER ================= --}}
            <div class="product-form-footer">

                <a href="{{ route('products.index') }}" class="product-btn-light">
                    <i class="fa-solid fa-xmark mr-2"></i>
                    Cancel
                </a>

                <button type="submit" class="product-btn-primary">
                    <i class="fa-solid fa-floppy-disk mr-2"></i>
                    Save Product
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
