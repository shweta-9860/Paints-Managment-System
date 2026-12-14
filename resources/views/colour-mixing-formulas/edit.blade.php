@extends('layouts.app')

@section('title', 'Edit Colour Mixing Formula')
@section('page_title', 'Edit Colour Mixing Formula')
@section('page_subtitle', 'Update shade-wise paint mixing recipe')

@section('content')

@php
    $savedTinters = $colourMixingFormula->items->map(function ($item) {
        return [
            'product_id' => $item->tinter_product_id,
            'variant_id' => $item->tinter_variant_id,
            'quantity' => $item->quantity,
            'unit' => $item->unit,
        ];
    })->toArray();

    $oldTinters = old('tinters', count($savedTinters) ? $savedTinters : [
        ['product_id' => '', 'variant_id' => '', 'quantity' => '', 'unit' => 'ml']
    ]);
@endphp

<style>
/* =========================================
   EDIT COLOUR MIXING FORMULA
   3D TACTILE STUDIO THEME
========================================= */

.cmf-edit {
    --cmf-ink: #13112b;
    --cmf-muted: #5c647d;
    --cmf-cyan: #06b6d4;
    --cmf-violet: #7c3aed;
    --cmf-magenta: #ec4899;
    --cmf-emerald: #10b981;
    --cmf-cobalt: #2563eb;
    --cmf-border: #dde4ff;

    width: 100%;
    min-height: 100vh;
    padding: 14px 5px 30px;
    color: var(--cmf-ink);
    font-family: 'DM Sans', 'Manrope', sans-serif;
}

.cmf-edit * {
    box-sizing: border-box;
}

/* 3D TACTILE STUDIO HERO BANNER */

.cmf-edit-banner {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 27px 30px;
    margin-bottom: 24px;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.14);
    border-radius: 24px;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
}

.cmf-edit-banner::before {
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

.cmf-edit-banner::after {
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

.cmf-edit-banner-content {
    position: relative;
    z-index: 2;
}

.cmf-edit-eyebrow {
    color: #e0f7fa;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
    margin-bottom: 8px;
    text-transform: uppercase;
}

.cmf-edit-banner h3 {
    font-family: 'Manrope', sans-serif;
    margin: 0 0 6px;
    color: #fff;
    font-size: 24px;
    font-weight: 800;
    letter-spacing: -0.35px;
}

.cmf-edit-banner h3 i {
    margin-right: 9px;
    color: #67e8f9;
}

.cmf-edit-banner p {
    margin: 0;
    color: #cbd5e1;
    font-size: 12.5px;
}

.cmf-edit-icon {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 48px;
    height: 48px;
    border: 1px solid rgba(255, 255, 255, 0.35);
    border-radius: 15px;
    color: #fff;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    font-size: 19px;
    box-shadow:
        0 10px 20px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

/* FORM CARDS */

.cmf-edit-card {
    position: relative;
    padding: 24px;
    margin-bottom: 22px;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    background: rgba(255, 255, 255, 0.94);
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    transition: box-shadow 0.24s ease;
}

.cmf-edit-card:hover {
    box-shadow:
        0 20px 38px -12px rgba(30, 27, 75, 0.18),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
}

.cmf-edit-heading {
    display: flex;
    align-items: center;
    gap: 13px;
    padding-bottom: 16px;
    margin-bottom: 20px;
    border-bottom: 1px solid var(--cmf-border);
}

.cmf-edit-heading-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    flex-shrink: 0;
    border: 1px solid rgba(255, 255, 255, 0.45);
    border-radius: 13px;
    color: #ffffff;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    font-size: 15px;
    box-shadow:
        0 8px 16px -6px rgba(124, 58, 237, 0.48),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.cmf-edit-heading h5 {
    font-family: 'Manrope', sans-serif;
    margin: 0 0 3px;
    color: var(--cmf-ink);
    font-size: 16px;
    font-weight: 800;
}

.cmf-edit-heading small {
    color: var(--cmf-muted);
    font-size: 11.5px;
    font-weight: 500;
}

/* FORM CONTROLS */

.cmf-edit .form-label {
    display: block;
    margin-bottom: 7px;
    color: var(--cmf-ink);
    font-size: 11.5px;
    font-weight: 800;
}

.cmf-edit .form-control,
.cmf-edit .form-select {
    width: 100%;
    min-height: 43px;
    padding: 10px 13px;
    border: 1px solid var(--cmf-border);
    border-radius: 12px;
    background-color: #ffffff;
    color: var(--cmf-ink);
    font-size: 12.5px;
    font-weight: 600;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: all 0.2s ease;
}

.cmf-edit .form-control:hover,
.cmf-edit .form-select:hover {
    border-color: #c7d2fe;
    background-color: #fff;
}

.cmf-edit .form-control:focus,
.cmf-edit .form-select:focus {
    border-color: var(--cmf-violet);
    background-color: #fff;
    outline: none;
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
}

.cmf-edit .form-control::placeholder {
    color: #94a3b8;
    font-weight: 500;
}

.cmf-edit textarea.form-control {
    min-height: 102px;
    resize: vertical;
}

.cmf-required {
    color: var(--cmf-magenta);
    font-weight: 800;
}

.cmf-edit .form-text {
    margin-top: 6px;
    color: var(--cmf-muted);
    font-size: 11px;
    font-weight: 500;
}

/* SHADE PREVIEW */

.cmf-shade-preview {
    display: flex;
    align-items: center;
    gap: 13px;
    min-height: 68px;
    padding: 11px 14px;
    margin-top: 12px;
    border: 1px dashed #c7d2fe;
    border-radius: 14px;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    box-shadow: 0 6px 16px -8px rgba(30, 27, 75, 0.08);
}

.cmf-shade-swatch {
    width: 42px;
    height: 42px;
    flex-shrink: 0;
    border: 2px solid #ffffff;
    border-radius: 12px;
    background: #fff;
    box-shadow:
        0 0 0 1px var(--cmf-border),
        0 4px 10px -3px rgba(30, 27, 75, 0.18);
}

.cmf-shade-name {
    font-family: 'Manrope', sans-serif;
    color: var(--cmf-ink);
    font-size: 13.5px;
    font-weight: 800;
}

.cmf-shade-code {
    margin-top: 2px;
    color: var(--cmf-muted);
    font-size: 11.5px;
    font-weight: 600;
}

/* TINTER INGREDIENTS */

.cmf-tinter-row {
    position: relative;
    padding: 18px;
    margin-bottom: 14px;
    border: 1px solid var(--cmf-border);
    border-radius: 18px;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    box-shadow: 0 8px 20px -10px rgba(30, 27, 75, 0.08);
    transition: all 0.2s ease;
}

.cmf-tinter-row:hover {
    border-color: #c7d2fe;
    box-shadow: 0 12px 24px -10px rgba(30, 27, 75, 0.12);
}

.cmf-tinter-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eef2ff;
}

.cmf-tinter-title {
    display: flex;
    align-items: center;
    gap: 9px;
    color: var(--cmf-ink);
    font-size: 12.5px;
    font-weight: 800;
}

.cmf-tinter-number {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border: 1px solid #ddd6fe;
    border-radius: 9px;
    color: var(--cmf-violet);
    background: #f5f7ff;
    font-size: 11.5px;
    font-weight: 800;
}

.cmf-add-tinter {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 10px 16px;
    min-height: 40px;
    border: 1px dashed #a5b4fc;
    border-radius: 12px;
    color: var(--cmf-violet);
    background: #f5f7ff;
    font-size: 12px;
    font-weight: 800;
    transition: all 0.2s ease;
    cursor: pointer;
}

.cmf-add-tinter:hover {
    color: #fff;
    border-color: transparent;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    box-shadow: 0 8px 18px -6px rgba(124, 58, 237, 0.45);
}

.cmf-remove-tinter {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border: 1px solid #fbcfe8;
    border-radius: 10px;
    color: #be185d;
    background: #fce7f3;
    transition: all 0.2s ease;
    cursor: pointer;
}

.cmf-remove-tinter:hover:not(:disabled) {
    color: #fff;
    border-color: #be185d;
    background: #be185d;
    transform: translateY(-1px);
}

.cmf-remove-tinter:disabled {
    opacity: 0.35;
    cursor: not-allowed;
}

/* STATUS SWITCH (OVERLAP FIXED) */

.cmf-status-box {
    display: flex;
    align-items: center;
    min-height: 48px;
    padding: 12px 15px;
    border: 1px solid #a7f3d0;
    border-radius: 14px;
    background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
    box-shadow: 0 6px 14px -8px rgba(16, 185, 129, 0.25);
}

.cmf-status-toggle {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    margin: 0;
    padding: 0;
    color: #065f46;
    font-size: 12.5px;
    font-weight: 800;
    cursor: pointer;
    user-select: none;
}

.cmf-status-toggle input[type="checkbox"] {
    position: relative;
    appearance: none;
    -webkit-appearance: none;
    width: 44px;
    min-width: 44px;
    height: 24px;
    margin: 0;
    border-radius: 999px;
    background: #cbd5e1;
    border: 1px solid rgba(19, 17, 43, 0.12);
    cursor: pointer;
    transition: background-color 0.2s ease;
    flex-shrink: 0;
}

.cmf-status-toggle input[type="checkbox"]::after {
    content: "";
    position: absolute;
    top: 2px;
    left: 2px;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #ffffff;
    box-shadow: 0 2px 5px rgba(19, 17, 43, 0.22);
    transition: transform 0.2s ease;
}

.cmf-status-toggle input[type="checkbox"]:checked {
    background: #059669;
    border-color: #059669;
}

.cmf-status-toggle input[type="checkbox"]:checked::after {
    transform: translateX(20px);
}

.cmf-status-toggle span {
    line-height: 1.3;
    white-space: nowrap;
}

/* INFORMATION NOTE */

.cmf-field-note {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    padding: 13px 15px;
    margin-top: 16px;
    border: 1px solid var(--cmf-border);
    border-left: 4px solid var(--cmf-violet);
    border-radius: 14px;
    color: var(--cmf-muted);
    background: linear-gradient(145deg, #ffffff, #f8faff);
    font-size: 11.5px;
    font-weight: 500;
    line-height: 1.6;
}

.cmf-field-note i {
    color: var(--cmf-violet);
}

/* ACTION BUTTONS */

.cmf-edit-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
    padding: 4px 0 20px;
}

.cmf-edit-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 44px;
    padding: 11px 22px;
    border-radius: 13px;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none !important;
    transition: all 0.22s ease;
    cursor: pointer;
}

.cmf-edit-cancel {
    border: 1px solid var(--cmf-border);
    color: var(--cmf-ink) !important;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
}

.cmf-edit-cancel:hover {
    color: var(--cmf-violet) !important;
    border-color: #c7d2fe;
    background: #eef2ff;
    transform: translateY(-1px);
}

.cmf-edit-update {
    border: 1px solid rgba(255, 255, 255, 0.28);
    color: #fff !important;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
}

.cmf-edit-update:hover {
    color: #fff !important;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.cmf-edit-btn:active {
    transform: translateY(1px);
}

/* VALIDATION ERRORS */

.cmf-edit-error {
    padding: 15px 18px;
    margin-bottom: 20px;
    border: 1px solid #fbcfe8;
    border-left: 4px solid var(--cmf-magenta);
    border-radius: 14px;
    background: #fce7f3;
    color: #be185d;
    font-size: 12.5px;
    font-weight: 600;
    box-shadow: 0 8px 20px -12px rgba(190, 24, 93, 0.25);
}

.cmf-edit-error ul {
    padding-left: 20px;
    margin: 8px 0 0;
}

/* RESPONSIVE */

@media(max-width: 768px) {
    .cmf-edit {
        padding: 10px 0 25px;
    }

    .cmf-edit-banner {
        padding: 21px 18px;
        border-radius: 20px;
    }

    .cmf-edit-banner h3 {
        font-size: 20px;
    }

    .cmf-edit-icon {
        width: 44px;
        height: 44px;
        border-radius: 13px;
        font-size: 17px;
    }

    .cmf-edit-card {
        padding: 18px 16px;
        border-radius: 20px;
    }

    .cmf-tinter-row {
        padding: 14px;
        border-radius: 16px;
    }

    .cmf-edit-actions {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .cmf-edit-btn {
        width: 100%;
    }
}
</style>

<div class="cmf-edit">

    {{-- HEADER --}}
    <div class="cmf-edit-banner">
        <div class="cmf-edit-banner-content">
            <div class="cmf-edit-eyebrow">
                <i class="fas fa-flask mr-1"></i>
                TINTING &amp; FORMULA STUDIO
            </div>
            <h3>
                <i class="fas fa-edit"></i>
                Edit Mixing Formula
            </h3>
            <p>Update the shade, base paint and tinter quantities of this formula.</p>
        </div>

        <div class="cmf-edit-icon">
            <i class="fas fa-palette"></i>
        </div>
    </div>

    {{-- ERRORS --}}
    @if($errors->any())
        <div class="cmf-edit-error">
            <strong>
                <i class="fas fa-exclamation-circle mr-2"></i>
                Please correct the following errors:
            </strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('colour-mixing-formulas.update', $colourMixingFormula->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        {{-- FORMULA INFORMATION --}}
        <div class="cmf-edit-card">

            <div class="cmf-edit-heading">
                <div class="cmf-edit-heading-icon">
                    <i class="fas fa-file-alt"></i>
                </div>

                <div>
                    <h5>Formula Information</h5>
                    <small>Update formula identification and shade details</small>
                </div>
            </div>

            <div class="row">

                <div class="col-md-4 mb-3">
                    <label class="form-label">
                        Formula Code <span class="cmf-required">*</span>
                    </label>

                    <input type="text"
                           name="formula_code"
                           class="form-control"
                           value="{{ old('formula_code', $colourMixingFormula->formula_code) }}"
                           placeholder="Example: MF-MIG-001"
                           required>
                </div>

                <div class="col-md-8 mb-3">
                    <label class="form-label">
                        Colour Shade <span class="cmf-required">*</span>
                    </label>

                    <select name="colour_shade_id"
                            id="shadeSelect"
                            class="form-control"
                            required>

                        <option value="">Select Colour Shade</option>

                        @foreach($shades as $shade)
                            <option value="{{ $shade->id }}"
                                    data-color="{{ $shade->hex_color ?: '#FFFFFF' }}"
                                    data-name="{{ $shade->shade_name }}"
                                    data-code="{{ $shade->shade_code }}"
                                    {{ old('colour_shade_id', $colourMixingFormula->colour_shade_id) == $shade->id ? 'selected' : '' }}>

                                {{ $shade->shade_name }} ({{ $shade->shade_code }})

                            </option>
                        @endforeach

                    </select>

                    <div class="cmf-shade-preview">
                        <div class="cmf-shade-swatch" id="shadeSwatch"></div>

                        <div>
                            <div class="cmf-shade-name" id="shadePreviewName">
                                No shade selected
                            </div>

                            <div class="cmf-shade-code" id="shadePreviewCode">
                                Select a shade to preview
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- BASE PAINT CONFIGURATION --}}
        <div class="cmf-edit-card">

            <div class="cmf-edit-heading">
                <div class="cmf-edit-heading-icon">
                    <i class="fas fa-fill-drip"></i>
                </div>

                <div>
                    <h5>Base Paint Configuration</h5>
                    <small>Update base product and pack quantity</small>
                </div>
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Base Paint Product <span class="cmf-required">*</span>
                    </label>

                    <select name="base_product_id"
                            id="baseProduct"
                            class="form-control"
                            required>

                        <option value="">Select Base Product</option>

                        @foreach($products as $product)
                            <option value="{{ $product->id }}"
                                {{ old('base_product_id', $colourMixingFormula->base_product_id) == $product->id ? 'selected' : '' }}>

                                {{ $product->product_name }} ({{ $product->sku }})

                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Base Product Variant / Size</label>

                    <select name="base_product_variant_id"
                            id="baseVariant"
                            class="form-control">

                        <option value="">Select Variant (Optional)</option>

                        @foreach($variants as $variant)
                            <option value="{{ $variant->id }}"
                                    data-product-id="{{ $variant->product_id }}"
                                    data-size="{{ $variant->size }}"
                                    {{ old('base_product_variant_id', $colourMixingFormula->base_product_variant_id) == $variant->id ? 'selected' : '' }}>

                                {{ $variant->variant_name }} - {{ $variant->size }}

                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">
                        Formula Pack Size <span class="cmf-required">*</span>
                    </label>

                    <input type="text"
                           name="pack_size"
                           id="packSize"
                           class="form-control"
                           value="{{ old('pack_size', $colourMixingFormula->pack_size) }}"
                           placeholder="Example: 1 Litre"
                           required>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">
                        Base Quantity <span class="cmf-required">*</span>
                    </label>

                    <input type="number"
                           name="base_quantity"
                           class="form-control"
                           min="0.001"
                           step="0.001"
                           value="{{ old('base_quantity', $colourMixingFormula->base_quantity) }}"
                           placeholder="Example: 1000"
                           required>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">
                        Base Unit <span class="cmf-required">*</span>
                    </label>

                    <select name="base_unit" class="form-control" required>
                        <option value="ml" {{ old('base_unit', $colourMixingFormula->base_unit) == 'ml' ? 'selected' : '' }}>Millilitre (ml)</option>
                        <option value="L" {{ old('base_unit', $colourMixingFormula->base_unit) == 'L' ? 'selected' : '' }}>Litre (L)</option>
                        <option value="gm" {{ old('base_unit', $colourMixingFormula->base_unit) == 'gm' ? 'selected' : '' }}>Gram (gm)</option>
                        <option value="kg" {{ old('base_unit', $colourMixingFormula->base_unit) == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                    </select>
                </div>

            </div>

            <div class="cmf-field-note">
                <i class="fas fa-info-circle mt-1"></i>
                <span>
                    Base quantity represents the amount of base paint used to prepare
                    the selected formula pack size. Keep the quantity and unit consistent.
                </span>
            </div>

        </div>

        {{-- TINTER INGREDIENTS --}}
        <div class="cmf-edit-card">

            <div class="cmf-edit-heading">
                <div class="cmf-edit-heading-icon">
                    <i class="fas fa-vial"></i>
                </div>

                <div>
                    <h5>Tinter Ingredients</h5>
                    <small>Update existing colourants or add new ingredients</small>
                </div>
            </div>

            <div id="tinterContainer">

                @foreach($oldTinters as $index => $tinter)

                    <div class="cmf-tinter-row">

                        <div class="cmf-tinter-top">
                            <div class="cmf-tinter-title">
                                <span class="cmf-tinter-number">{{ $loop->iteration }}</span>
                                Tinter Ingredient
                            </div>

                            <button type="button"
                                    class="cmf-remove-tinter"
                                    onclick="removeTinter(this)"
                                    title="Remove Tinter"
                                    {{ count($oldTinters) === 1 ? 'disabled' : '' }}>

                                <i class="fas fa-trash"></i>
                            </button>
                        </div>

                        <div class="row">

                            <div class="col-lg-4 col-md-6 mb-3">
                                <label class="form-label">
                                    Tinter Product <span class="cmf-required">*</span>
                                </label>

                                <select name="tinters[{{ $index }}][product_id]"
                                        class="form-control tinter-product"
                                        required>

                                    <option value="">Select Tinter Product</option>

                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}"
                                            {{ ($tinter['product_id'] ?? '') == $product->id ? 'selected' : '' }}>

                                            {{ $product->product_name }} ({{ $product->sku }})

                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            <div class="col-lg-3 col-md-6 mb-3">
                                <label class="form-label">Tinter Variant</label>

                                <select name="tinters[{{ $index }}][variant_id]"
                                        class="form-control tinter-variant">

                                    <option value="">Select Variant (Optional)</option>

                                    @foreach($variants as $variant)
                                        <option value="{{ $variant->id }}"
                                                data-product-id="{{ $variant->product_id }}"
                                                {{ ($tinter['variant_id'] ?? '') == $variant->id ? 'selected' : '' }}>

                                            {{ $variant->variant_name }} - {{ $variant->size }}

                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            <div class="col-lg-2 col-md-6 mb-3">
                                <label class="form-label">
                                    Quantity <span class="cmf-required">*</span>
                                </label>

                                <input type="number"
                                       name="tinters[{{ $index }}][quantity]"
                                       class="form-control"
                                       min="0.001"
                                       step="0.001"
                                       value="{{ $tinter['quantity'] ?? '' }}"
                                       placeholder="0.000"
                                       required>
                            </div>

                            <div class="col-lg-2 col-md-6 mb-3">
                                <label class="form-label">
                                    Unit <span class="cmf-required">*</span>
                                </label>

                                <select name="tinters[{{ $index }}][unit]"
                                        class="form-control"
                                        required>

                                    <option value="ml" {{ ($tinter['unit'] ?? 'ml') == 'ml' ? 'selected' : '' }}>ml</option>
                                    <option value="L" {{ ($tinter['unit'] ?? '') == 'L' ? 'selected' : '' }}>L</option>
                                    <option value="gm" {{ ($tinter['unit'] ?? '') == 'gm' ? 'selected' : '' }}>gm</option>
                                    <option value="kg" {{ ($tinter['unit'] ?? '') == 'kg' ? 'selected' : '' }}>kg</option>

                                </select>
                            </div>

                            <div class="col-lg-1 col-md-12 mb-3 text-center">
                                <span class="text-muted small">Item</span>
                            </div>

                        </div>
                    </div>

                @endforeach

            </div>

            <button type="button" class="cmf-add-tinter" id="addTinter">
                <i class="fas fa-plus"></i>
                Add Another Tinter
            </button>

            <div class="cmf-field-note">
                <i class="fas fa-info-circle mt-1"></i>
                <span>
                    Changes to tinter ingredients will replace the previous ingredient
                    list when you update this formula.
                </span>
            </div>

        </div>

        {{-- ADDITIONAL INFORMATION --}}
        <div class="cmf-edit-card">

            <div class="cmf-edit-heading">
                <div class="cmf-edit-heading-icon">
                    <i class="fas fa-info-circle"></i>
                </div>

                <div>
                    <h5>Additional Information</h5>
                    <small>Update formula notes and status</small>
                </div>
            </div>

            <div class="row">

                <div class="col-md-8 mb-3">
                    <label class="form-label">Description / Notes</label>

                    <textarea name="description"
                              class="form-control"
                              placeholder="Enter mixing instructions or additional details...">{{ old('description', $colourMixingFormula->description) }}</textarea>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Formula Status</label>

                    <div class="cmf-status-box">
                        <label class="cmf-status-toggle" for="isActive">
                            <input type="checkbox"
                                   name="is_active"
                                   value="1"
                                   id="isActive"
                                   {{ old('is_active', $colourMixingFormula->is_active) ? 'checked' : '' }}>
                            <span>Active Formula</span>
                        </label>
                    </div>

                    <small class="text-muted d-block mt-2">
                        Enable this formula to make it available for tinting jobs.
                    </small>
                </div>

            </div>

        </div>

        {{-- ACTION BUTTONS --}}
        <div class="cmf-edit-actions">

            <a href="{{ route('colour-mixing-formulas.index') }}"
               class="cmf-edit-btn cmf-edit-cancel">

                <i class="fas fa-times"></i>
                Cancel

            </a>

            <button type="submit" class="cmf-edit-btn cmf-edit-update">

                <i class="fas fa-save"></i>
                Update Formula

            </button>

        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* SHADE PREVIEW */

    const shadeSelect = document.getElementById('shadeSelect');
    const shadeSwatch = document.getElementById('shadeSwatch');
    const shadeName = document.getElementById('shadePreviewName');
    const shadeCode = document.getElementById('shadePreviewCode');

    function updateShadePreview() {

        const option = shadeSelect.options[shadeSelect.selectedIndex];

        if (!option || !option.value) {
            shadeSwatch.style.backgroundColor = '#ffffff';
            shadeName.textContent = 'No shade selected';
            shadeCode.textContent = 'Select a shade to preview';
            return;
        }

        shadeSwatch.style.backgroundColor = option.dataset.color || '#ffffff';
        shadeName.textContent = option.dataset.name || '';
        shadeCode.textContent = option.dataset.code || '';
    }

    shadeSelect.addEventListener('change', updateShadePreview);
    updateShadePreview();


    /* VARIANT FILTERING */

    function filterVariants(select, productId) {

        Array.from(select.options).forEach(option => {

            if (!option.value) {
                option.hidden = false;
                option.disabled = false;
                return;
            }

            const matches = option.dataset.productId === String(productId);

            option.hidden = !matches;
            option.disabled = !matches;
        });

        const selected = select.options[select.selectedIndex];

        if (selected && selected.value && selected.disabled) {
            select.value = '';
        }
    }


    /* BASE PRODUCT AND VARIANT */

    const baseProduct = document.getElementById('baseProduct');
    const baseVariant = document.getElementById('baseVariant');
    const packSize = document.getElementById('packSize');

    baseProduct.addEventListener('change', function () {
        filterVariants(baseVariant, this.value);
    });

    baseVariant.addEventListener('change', function () {

        const selected = this.options[this.selectedIndex];

        if (selected && selected.dataset.size) {
            packSize.value = selected.dataset.size;
        }
    });

    filterVariants(baseVariant, baseProduct.value);


    /* TINTER VARIANTS */

    const container = document.getElementById('tinterContainer');
    const addButton = document.getElementById('addTinter');

    let tinterIndex = {{ count($oldTinters) }};

    function updateTinterVariant(row) {

        const productSelect = row.querySelector('.tinter-product');
        const variantSelect = row.querySelector('.tinter-variant');

        filterVariants(variantSelect, productSelect.value);
    }

    container.querySelectorAll('.cmf-tinter-row').forEach(row => {
        updateTinterVariant(row);
    });

    container.addEventListener('change', function (event) {

        if (event.target.classList.contains('tinter-product')) {
            updateTinterVariant(event.target.closest('.cmf-tinter-row'));
        }
    });


    /* ADD NEW TINTER */

    addButton.addEventListener('click', function () {

        const firstRow = container.querySelector('.cmf-tinter-row');
        const newRow = firstRow.cloneNode(true);

        newRow.querySelectorAll('input, select').forEach(field => {

            field.name = field.name.replace(
                /tinters\[\d+\]/,
                'tinters[' + tinterIndex + ']'
            );

            if (field.tagName === 'SELECT') {
                field.selectedIndex = 0;
            } else {
                field.value = '';
            }
        });

        newRow.querySelectorAll('option').forEach(option => {
            option.hidden = false;
            option.disabled = false;
        });

        container.appendChild(newRow);

        tinterIndex++;

        updateTinterNumbers();
        updateRemoveButtons();
    });


    /* REMOVE TINTER */

    window.removeTinter = function (button) {

        const rows = container.querySelectorAll('.cmf-tinter-row');

        if (rows.length <= 1) {
            return;
        }

        button.closest('.cmf-tinter-row').remove();

        updateTinterNumbers();
        updateRemoveButtons();
    };


    /* UPDATE ROW NUMBERS */

    function updateTinterNumbers() {

        container.querySelectorAll('.cmf-tinter-row').forEach((row, index) => {
            row.querySelector('.cmf-tinter-number').textContent = index + 1;
        });
    }


    /* REMOVE BUTTON STATE */

    function updateRemoveButtons() {

        const rows = container.querySelectorAll('.cmf-tinter-row');

        rows.forEach(row => {
            row.querySelector('.cmf-remove-tinter').disabled = rows.length === 1;
        });
    }

    updateTinterNumbers();
    updateRemoveButtons();

});
</script>

@endsection
