@extends('layouts.app')

@section('title', 'Opening Stock')
@section('page_title', 'Opening Stock Entry')
@section('page_subtitle', 'Record initial product and variant stock')

@section('content')

@push('styles')
<style>
    :root {
        --op-ink: #13112b;
        --op-muted: #5c647d;
        --op-cyan: #06b6d4;
        --op-violet: #7c3aed;
        --op-magenta: #ec4899;
        --op-emerald: #10b981;
        --op-cobalt: #2563eb;
    }

    .opening-page {
        padding: 10px 5px 30px;
        color: var(--op-ink);
        font-family: 'DM Sans', 'Manrope', sans-serif;
    }

    /* =========================
       3D STUDIO HERO BANNER
    ========================= */
    .opening-hero {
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

    .opening-hero::before {
        content: '';
        position: absolute;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        right: 115px;
        top: -120px;
        background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
        pointer-events: none;
    }

    .opening-hero::after {
        content: '';
        position: absolute;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        right: -35px;
        bottom: -100px;
        background: radial-gradient(circle, rgba(236, 72, 153, 0.25), transparent 70%);
        pointer-events: none;
    }

    .opening-hero h3 {
        position: relative;
        z-index: 2;
        font-family: 'Manrope', sans-serif;
        font-size: 23px;
        font-weight: 800;
        letter-spacing: -0.4px;
        margin: 0 0 7px;
        color: #ffffff;
    }

    .opening-hero p {
        position: relative;
        z-index: 2;
        margin: 0;
        font-size: 13px;
        color: #cbd5e1;
    }

    .opening-hero-icon {
        position: absolute;
        right: 35px;
        top: 50%;
        transform: translateY(-50%);
        width: 78px;
        height: 78px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 22px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.35);
        font-size: 32px;
        color: #ffffff;
        box-shadow:
            0 12px 22px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        z-index: 2;
    }

    /* =========================
       MAIN FORM CARD
    ========================= */
    .opening-card {
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        overflow: hidden;
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    }

    .opening-card-header {
        padding: 21px 26px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #e0e7ff;
        background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
    }

    .opening-card-header h5 {
        color: var(--op-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 17px;
        font-weight: 800;
        margin: 0;
    }

    .opening-card-header small {
        display: block;
        margin-top: 4px;
        color: var(--op-muted);
        font-size: 12px;
    }

    .opening-header-icon {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.45);
        box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        font-size: 18px;
        flex-shrink: 0;
    }

    .opening-body {
        padding: 27px;
    }

    /* =========================
       3D TACTILE CLAY SECTIONS
    ========================= */
    .opening-section-box {
        padding: 20px 22px;
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.92);
        box-shadow:
            0 12px 26px -12px rgba(30, 27, 75, 0.12),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
            inset 0 -3px 6px rgba(148, 163, 184, 0.12);
    }

    .opening-section-product {
        background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
    }

    .opening-section-stock {
        background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
    }

    .opening-section-notes {
        background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
    }

    .opening-section-title {
        display: flex;
        align-items: center;
        margin-bottom: 19px;
        color: var(--op-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 14px;
        font-weight: 800;
    }

    .opening-section-title i {
        width: 34px;
        height: 34px;
        border-radius: 11px;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.45);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
        font-size: 14px;
    }

    .opening-section-product .opening-section-title i {
        background: linear-gradient(145deg, #06b6d4, #2563eb);
        box-shadow: 0 8px 16px -5px rgba(6, 182, 212, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .opening-section-stock .opening-section-title i {
        background: linear-gradient(145deg, #7c3aed, #ec4899);
        box-shadow: 0 8px 16px -5px rgba(124, 58, 237, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .opening-section-notes .opening-section-title i {
        background: linear-gradient(145deg, #10b981, #059669);
        box-shadow: 0 8px 16px -5px rgba(16, 185, 129, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    /* FORM FIELDS */
    .opening-body label {
        display: block;
        color: var(--op-ink);
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .opening-body label .required {
        color: #ec4899;
    }

    .opening-body .form-control {
        height: 45px;
        border-radius: 12px;
        border: 1px solid #dde4ff;
        background-color: #ffffff;
        color: var(--op-ink);
        font-size: 12.5px;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
        transition: all 0.2s ease;
    }

    .opening-body textarea.form-control {
        height: auto;
        min-height: 95px;
        padding-top: 12px;
    }

    .opening-body .form-control:hover {
        border-color: #c7d2fe;
    }

    .opening-body .form-control:focus {
        border-color: var(--op-violet);
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    }

    .opening-body .form-control::placeholder {
        color: #94a3b8;
    }

    .opening-body select.form-control {
        cursor: pointer;
    }

    /* INFORMATION BOX */
    .opening-info {
        display: flex;
        align-items: flex-start;
        padding: 15px 18px;
        border-radius: 15px;
        background: linear-gradient(135deg, #f5f7ff 0%, #ede9fe 100%);
        border: 1px solid #ddd6fe;
        color: var(--op-ink);
        font-size: 12px;
        line-height: 1.7;
        box-shadow: 0 6px 14px -6px rgba(124, 58, 237, 0.14);
    }

    .opening-info i {
        font-size: 17px;
        margin: 2px 11px 0 0;
        color: var(--op-violet);
    }

    /* QUANTITY */
    .quantity-wrapper {
        position: relative;
    }

    .quantity-wrapper .form-control {
        padding-right: 75px;
    }

    .quantity-unit {
        position: absolute;
        right: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--op-violet);
        font-weight: 800;
        font-size: 11px;
        pointer-events: none;
        max-width: 65px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .opening-divider {
        height: 1px;
        background: #e0e7ff;
        margin: 24px 0;
    }

    /* FOOTER */
    .opening-footer {
        padding: 19px 27px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
        border-top: 1px solid #e0e7ff;
    }

    .opening-footer-note {
        color: var(--op-muted);
        font-size: 11px;
        font-weight: 600;
    }

    .opening-footer-note i {
        color: var(--op-violet);
    }

    .opening-footer .btn {
        border-radius: 13px;
        padding: 10px 20px;
        font-size: 12px;
        font-weight: 800;
        transition: all 0.22s ease;
    }

    /* SAVE BUTTON */
    .btn-opening-save {
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.28);
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
            inset 0 -2px 4px rgba(30, 27, 75, 0.25);
    }

    .btn-opening-save:hover {
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    /* CANCEL BUTTON */
    .btn-opening-cancel {
        background: linear-gradient(145deg, #ffffff, #f8faff);
        color: var(--op-ink);
        border: 1px solid #dde4ff;
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    }

    .btn-opening-cancel:hover {
        background: #eef2ff;
        color: var(--op-violet);
        border-color: #c7d2fe;
        transform: translateY(-2px);
    }

    /* VALIDATION */
    .opening-error {
        border: none;
        border-radius: 15px;
        background: #fce7f3;
        color: #be185d;
        font-size: 12.5px;
        box-shadow: 0 6px 16px -6px rgba(236, 72, 153, 0.25);
    }

    .opening-body .text-danger {
        font-size: 11px;
        font-weight: 700;
        color: #be185d !important;
        display: inline-block;
        margin-top: 5px;
    }

    @media(max-width: 767px) {
        .opening-page {
            padding-left: 0;
            padding-right: 0;
        }

        .opening-hero {
            padding: 22px 20px;
        }

        .opening-hero h3 {
            font-size: 19px;
        }

        .opening-hero-icon {
            width: 53px;
            height: 53px;
            right: 17px;
            font-size: 22px;
            border-radius: 16px;
        }

        .opening-card-header {
            padding: 17px;
        }

        .opening-body {
            padding: 20px 17px;
        }

        .opening-section-box {
            padding: 16px;
        }

        .opening-footer {
            padding: 17px;
            flex-direction: column;
            align-items: stretch;
        }

        .opening-footer-note {
            margin-bottom: 15px;
        }

        .opening-footer-actions {
            display: flex;
            width: 100%;
        }

        .opening-footer-actions .btn {
            flex: 1;
        }
    }
</style>
@endpush

<div class="container-fluid opening-page">

    {{-- HERO HEADER --}}
    <div class="opening-hero">
        <div class="pr-5">
            <h3>
                <i class="fas fa-boxes-stacked mr-2"></i>
                Opening Stock Management
            </h3>
            <p>Add initial stock for products and their variants with quantity and cost details.</p>
        </div>

        <div class="opening-hero-icon">
            <i class="fas fa-boxes-stacked"></i>
        </div>
    </div>

    {{-- MAIN FORM CARD --}}
    <div class="opening-card">

        <div class="opening-card-header">
            <div>
                <h5>Opening Stock Entry</h5>
                <small>Enter the product details and initial inventory quantity</small>
            </div>

            <div class="opening-header-icon">
                <i class="fas fa-box-open"></i>
            </div>
        </div>

        <form action="{{ route('inventory.opening.store') }}" method="POST">
            @csrf

            <div class="opening-body">

                {{-- VALIDATION ERRORS --}}
                @if($errors->any())
                    <div class="alert opening-error mb-4">
                        <strong>
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            Please correct the following errors:
                        </strong>

                        <ul class="mb-0 mt-2 pl-4">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- PRODUCT DETAILS --}}
                <div class="opening-section-box opening-section-product">
                    <div class="opening-section-title">
                        <i class="fas fa-cube"></i>
                        Product Information
                    </div>

                    <div class="row">

                        <div class="col-md-6 form-group">
                            <label>
                                Product <span class="required">*</span>
                            </label>

                            <select name="product_id"
                                    id="product_id"
                                    class="form-control"
                                    required>

                                <option value="">Select Product</option>

                                @foreach($products as $product)
                                    <option value="{{ $product->id }}"
                                        data-unit="{{ $product->unit }}"
                                        {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                        {{ $product->product_name }} ({{ $product->sku }})
                                    </option>
                                @endforeach

                            </select>

                            @error('product_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6 form-group mb-md-0">
                            <label>Product Variant</label>

                            <select name="product_variant_id"
                                    id="product_variant_id"
                                    class="form-control">

                                <option value="">Product-level Stock (No Variant)</option>

                                @foreach($products as $product)
                                    @foreach($product->variants as $variant)
                                        <option
                                            value="{{ $variant->id }}"
                                            data-product-id="{{ $product->id }}"
                                            {{ old('product_variant_id') == $variant->id ? 'selected' : '' }}>
                                            {{ $variant->variant_name }}
                                            | {{ $variant->size }}
                                            | {{ $variant->sku }}
                                        </option>
                                    @endforeach
                                @endforeach

                            </select>

                            <small class="text-muted d-block mt-1">
                                Select a variant if stock belongs to a specific variant.
                            </small>

                            @error('product_variant_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="opening-info my-4">
                    <i class="fas fa-info-circle"></i>
                    <div>
                        <strong>Stock Entry Information</strong><br>
                        Select a product first. Only its available variants will appear.
                        Products without variants can use product-level stock.
                    </div>
                </div>

                {{-- STOCK DETAILS --}}
                <div class="opening-section-box opening-section-stock mb-4">
                    <div class="opening-section-title">
                        <i class="fas fa-warehouse"></i>
                        Stock & Cost Details
                    </div>

                    <div class="row">

                        <div class="col-md-4 form-group mb-md-0">
                            <label>
                                Opening Quantity <span class="required">*</span>
                            </label>

                            <div class="quantity-wrapper">
                                <input type="number"
                                       name="opening_stock"
                                       class="form-control"
                                       step="0.001"
                                       min="0.001"
                                       value="{{ old('opening_stock') }}"
                                       placeholder="Enter quantity"
                                       required>

                                <span class="quantity-unit" id="quantityUnit">Unit</span>
                            </div>

                            @error('opening_stock')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-4 form-group mb-md-0">
                            <label>Minimum Stock</label>

                            <div class="quantity-wrapper">
                                <input type="number"
                                       name="minimum_stock"
                                       class="form-control"
                                       step="0.001"
                                       min="0"
                                       value="{{ old('minimum_stock', 0) }}"
                                       placeholder="Enter minimum">

                                <span class="quantity-unit" id="minimumUnit">Unit</span>
                            </div>

                            @error('minimum_stock')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-4 form-group mb-0">
                            <label>
                                Unit Cost (₹) <span class="required">*</span>
                            </label>

                            <input type="number"
                                   name="unit_cost"
                                   class="form-control"
                                   step="0.01"
                                   min="0"
                                   value="{{ old('unit_cost', 0) }}"
                                   placeholder="Enter unit cost"
                                   required>

                            @error('unit_cost')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- NOTES --}}
                <div class="opening-section-box opening-section-notes">
                    <div class="opening-section-title">
                        <i class="fas fa-clipboard-list"></i>
                        Additional Information
                    </div>

                    <div class="form-group mb-0">
                        <label>Notes / Remarks</label>

                        <textarea name="notes"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Enter opening stock remarks (optional)">{{ old('notes') }}</textarea>

                        @error('notes')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

            </div>

            {{-- FOOTER --}}
            <div class="opening-footer">

                <div class="opening-footer-note">
                    <i class="fas fa-shield-alt mr-1"></i>
                    Please verify stock quantity before saving.
                </div>

                <div class="opening-footer-actions">
                    <a href="{{ route('inventory.index') }}"
                       class="btn btn-opening-cancel mr-2">
                        <i class="fas fa-times mr-1"></i>
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-opening-save">
                        <i class="fas fa-save mr-1"></i>
                        Save Opening Stock
                    </button>
                </div>

            </div>

        </form>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const productSelect = document.getElementById('product_id');
    const variantSelect = document.getElementById('product_variant_id');
    const quantityUnit = document.getElementById('quantityUnit');
    const minimumUnit = document.getElementById('minimumUnit');

    const allVariantOptions = Array.from(
        variantSelect.querySelectorAll('option[data-product-id]')
    );

    function filterVariants() {

        const selectedProduct = productSelect.value;
        const previousVariant = variantSelect.value;

        allVariantOptions.forEach(function (option) {

            const belongsToSelectedProduct =
                option.dataset.productId === selectedProduct;

            option.hidden = !belongsToSelectedProduct;
            option.disabled = !belongsToSelectedProduct;
        });

        const selectedOption = allVariantOptions.find(function (option) {
            return option.value === previousVariant &&
                   option.dataset.productId === selectedProduct;
        });

        if (!selectedOption) {
            variantSelect.value = '';
        }

        updateUnit();
    }

    function updateUnit() {

        const selectedOption =
            productSelect.options[productSelect.selectedIndex];

        const unit = selectedOption ? selectedOption.dataset.unit : '';
        const displayUnit = unit ? unit : 'Unit';

        quantityUnit.textContent = displayUnit;
        minimumUnit.textContent = displayUnit;
    }

    productSelect.addEventListener('change', filterVariants);

    // Restore selected product and variant after validation errors.
    filterVariants();

});
</script>

@endsection