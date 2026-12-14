@extends('layouts.app')

@section('title', 'Add Customer Product Price')
@section('page_title', 'Add Product Special Price')
@section('page_subtitle', 'Configure customer-specific product pricing')

@section('content')

<style>
    .pricing-page {
        --cpa-ink: #13112b;
        --cpa-muted: #5c647d;
        --cpa-cyan: #06b6d4;
        --cpa-violet: #7c3aed;
        --cpa-magenta: #ec4899;
        --cpa-emerald: #10b981;
        --cpa-cobalt: #2563eb;
        --cpa-border: #dde4ff;

        color: var(--cpa-ink);
        font-family: 'DM Sans', 'Manrope', sans-serif;
        padding: 10px 0 28px;
    }

    .pricing-page * {
        box-sizing: border-box;
    }

    /* 3D TACTILE STUDIO HERO */
    .pricing-page .pricing-hero {
        position: relative;
        overflow: hidden;
        padding: 25px 28px;
        border-radius: 24px;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
        color: #fff;
    }

    .pricing-page .pricing-hero:before {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        right: 115px;
        top: -120px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
        pointer-events: none;
    }

    .pricing-page .pricing-hero:after {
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

    .pricing-page .hero-content {
        position: relative;
        z-index: 2;
    }

    .pricing-page .hero-kicker {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
        color: #e0f7fa;
        margin-bottom: 5px;
    }

    .pricing-page .hero-icon {
        width: 56px;
        height: 56px;
        border-radius: 17px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 21px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.35);
        box-shadow:
            0 12px 24px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        margin-right: 16px;
        flex-shrink: 0;
    }

    .pricing-page .hero-title {
        font-family: 'Manrope', sans-serif;
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.35px;
        margin-bottom: 5px;
        color: #fff;
    }

    .pricing-page .hero-subtitle {
        font-size: 12.5px;
        color: #cbd5e1;
        margin-bottom: 0;
    }

    /* MAIN CARD */
    .pricing-page .pricing-card {
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        overflow: hidden;
        background: rgba(255, 255, 255, 0.94);
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        transition: box-shadow 0.24s ease;
    }

    .pricing-page .pricing-card:hover {
        box-shadow:
            0 20px 38px -12px rgba(30, 27, 75, 0.18),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
    }

    .pricing-page .pricing-header {
        position: relative;
        overflow: hidden;
        padding: 22px 26px;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border-bottom: 1px solid #e0e7ff;
    }

    .pricing-page .pricing-header-content {
        position: relative;
        z-index: 2;
    }

    .pricing-page .pricing-header-icon {
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        color: #ffffff;
        border-radius: 14px;
        font-size: 17px;
        box-shadow:
            0 8px 16px -6px rgba(124, 58, 237, 0.48),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .pricing-page .pricing-header h4 {
        font-family: 'Manrope', sans-serif;
        color: var(--cpa-ink);
        font-size: 17px;
        font-weight: 800;
    }

    .pricing-page .pricing-header p {
        color: var(--cpa-muted);
        font-size: 12px;
        margin-bottom: 0;
    }

    .pricing-page .pricing-section {
        padding: 26px;
    }

    /* 3D TACTILE CLAY CUSTOMER INFO */
    .pricing-page .customer-banner {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        padding: 18px 22px;
        background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 20px;
        margin-bottom: 24px;
        box-shadow:
            0 12px 24px -10px rgba(30, 27, 75, 0.12),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
        isolation: isolate;
    }

    .pricing-page .customer-banner:after {
        content: "";
        position: absolute;
        z-index: -1;
        width: 105px;
        height: 105px;
        right: -28px;
        bottom: -36px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.42);
        pointer-events: none;
    }

    .pricing-page .customer-icon {
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 14px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 14px;
        box-shadow:
            0 8px 16px -6px rgba(124, 58, 237, 0.48),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .pricing-page .customer-info-label {
        font-size: 11px;
        color: var(--cpa-muted);
        font-weight: 600;
    }

    .pricing-page .customer-info-name {
        font-family: 'Manrope', sans-serif;
        color: var(--cpa-ink);
        font-size: 15px;
        font-weight: 800;
    }

    .pricing-page .customer-id-badge {
        background: #ffffff;
        color: var(--cpa-violet);
        border: 1px solid #ddd6fe;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 800;
        padding: 8px 13px;
        box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.08);
    }

    /* FORM FIELDS */
    .pricing-page .pricing-field {
        margin-bottom: 22px;
    }

    .pricing-page .pricing-label {
        font-weight: 800;
        color: var(--cpa-ink);
        margin-bottom: 8px;
        font-size: 11.5px;
        display: block;
    }

    .pricing-page .pricing-label i {
        color: var(--cpa-violet) !important;
    }

    .pricing-page .pricing-label .required {
        color: var(--cpa-magenta);
    }

    .pricing-page .pricing-input {
        height: 45px;
        border-radius: 12px;
        border: 1px solid var(--cpa-border);
        padding: 10px 14px;
        background: #ffffff;
        color: var(--cpa-ink);
        font-size: 12.5px;
        font-weight: 600;
        transition: all 0.2s ease;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    }

    .pricing-page .pricing-input:hover {
        border-color: #c7d2fe;
    }

    .pricing-page .pricing-input:focus {
        background: #fff;
        border-color: var(--cpa-violet);
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
        outline: none;
    }

    .pricing-page .pricing-input::placeholder {
        color: #94a3b8;
        font-size: 11.5px;
        font-weight: 500;
    }

    .pricing-page select.pricing-input {
        cursor: pointer;
    }

    .pricing-page .field-hint {
        font-size: 10.5px;
        font-weight: 500;
        color: var(--cpa-muted);
        margin-top: 6px;
    }

    /* STATUS */
    .pricing-page .status-box {
        background: linear-gradient(145deg, #f8faff, #eef2ff);
        border: 1px solid var(--cpa-border);
        border-radius: 16px;
        padding: 16px 18px;
        min-height: 105px;
        box-shadow: inset 0 2px 3px rgba(255, 255, 255, 0.95);
    }

    .pricing-page .status-badge {
        display: inline-flex;
        align-items: center;
        background: #d1fae5;
        color: #065f46;
        padding: 5px 11px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
        margin-left: 7px;
    }

    .pricing-page .custom-control-input:checked ~ .custom-control-label::before {
        background-color: var(--cpa-violet);
        border-color: var(--cpa-violet);
    }

    .pricing-page .custom-control-input:focus ~ .custom-control-label::before {
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.16);
    }

    /* INFORMATION */
    .pricing-page .pricing-info {
        background: linear-gradient(145deg, #f5f7ff, #e0f7fa);
        border: 1px solid #c7d2fe;
        color: var(--cpa-ink);
        border-radius: 16px;
        padding: 15px 18px;
        font-size: 12px;
        font-weight: 500;
        box-shadow: inset 0 2px 3px rgba(255, 255, 255, 0.9);
    }

    .pricing-page .pricing-info i {
        color: var(--cpa-violet);
    }

    /* FOOTER */
    .pricing-page .pricing-footer {
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border-top: 1px solid #e0e7ff;
        padding: 19px 26px;
    }

    .pricing-page .btn-pricing {
        border-radius: 13px;
        padding: 10px 22px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none !important;
        transition: all 0.22s ease;
    }

    .pricing-page .btn-save-pricing {
        color: #fff !important;
        border: 1px solid rgba(255, 255, 255, 0.28);
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    }

    .pricing-page .btn-save-pricing:hover {
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .pricing-page .btn-cancel-pricing {
        color: var(--cpa-ink) !important;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid var(--cpa-border);
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    }

    .pricing-page .btn-cancel-pricing:hover {
        color: var(--cpa-violet) !important;
        background: #eef2ff;
        border-color: #c7d2fe;
        transform: translateY(-1px);
    }

    @media(max-width: 767px) {
        .pricing-page .pricing-hero {
            padding: 20px;
            border-radius: 20px;
        }

        .pricing-page .hero-title {
            font-size: 18px;
        }

        .pricing-page .pricing-card {
            border-radius: 20px;
        }

        .pricing-page .pricing-section {
            padding: 20px;
        }

        .pricing-page .pricing-header {
            padding: 20px;
        }

        .pricing-page .pricing-footer {
            padding: 18px 20px;
        }

        .pricing-page .pricing-footer .btn {
            width: 100%;
            margin: 5px 0 !important;
        }

        .pricing-page .customer-banner {
            padding: 15px;
            border-radius: 16px;
        }
    }
</style>

<div class="container-fluid pricing-page">

    {{-- 3D TACTILE STUDIO HERO --}}
    <div class="pricing-hero mb-4">
        <div class="hero-content d-flex align-items-center">

            <div class="hero-icon">
                <i class="fas fa-tags"></i>
            </div>

            <div>
                <div class="hero-kicker">
                    CUSTOMER MANAGEMENT / SPECIAL PRICING
                </div>
                <h4 class="hero-title">Add Customer Product Price</h4>
                <p class="hero-subtitle">
                    Configure exclusive product prices and customer-specific discounts
                </p>
            </div>

        </div>
    </div>

    <div class="pricing-card">

        {{-- HEADER --}}
        <div class="pricing-header">
            <div class="pricing-header-content d-flex align-items-center">

                <div class="pricing-header-icon mr-3">
                    <i class="fas fa-tag"></i>
                </div>

                <div>
                    <h4 class="mb-1">
                        Customer Special Pricing
                    </h4>

                    <p>
                        Configure exclusive product prices and discounts
                    </p>
                </div>

            </div>
        </div>

        <form action="{{ route('customers.pricing.store', $customer->id) }}"
              method="POST">

            @csrf

            <div class="pricing-section">

                {{-- CUSTOMER INFO --}}
                <div class="customer-banner">

                    <div class="customer-icon">
                        <i class="fas fa-user"></i>
                    </div>

                    <div>
                        <div class="customer-info-label">
                            Pricing configured for customer
                        </div>

                        <div class="customer-info-name">
                            {{ $customer->name }}
                        </div>
                    </div>

                    <div class="ml-auto d-none d-sm-block">
                        <span class="customer-id-badge">
                            <i class="fas fa-id-card mr-1"></i>
                            Customer ID: {{ $customer->id }}
                        </span>
                    </div>

                </div>

                {{-- ERRORS --}}
                @if($errors->any())
                    <div class="alert alert-danger rounded-lg">
                        <strong>
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            Please correct the following:
                        </strong>

                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- FORM --}}
                <div class="row">

                    {{-- PRODUCT --}}
                    <div class="col-md-6 pricing-field">
                        <label class="pricing-label">
                            <i class="fas fa-box mr-1"></i>
                            Select Product
                            <span class="required">*</span>
                        </label>

                        <select name="product_id"
                                class="form-control pricing-input"
                                required>

                            <option value="">-- Select Product --</option>

                            @foreach($products as $product)
                                <option value="{{ $product->id }}"
                                    {{ old('product_id') == $product->id ? 'selected' : '' }}>

                                    {{ $product->product_name }}
                                    (SKU: {{ $product->sku }})
                                </option>
                            @endforeach

                        </select>

                        <div class="field-hint">
                            Choose the product for which special pricing applies.
                        </div>
                    </div>

                    {{-- CUSTOM PRICE --}}
                    <div class="col-md-6 pricing-field">
                        <label class="pricing-label">
                            <i class="fas fa-rupee-sign mr-1"></i>
                            Special Selling Price (₹)
                            <span class="required">*</span>
                        </label>

                        <input type="number"
                               name="custom_price"
                               class="form-control pricing-input"
                               min="0"
                               step="0.01"
                               value="{{ old('custom_price') }}"
                               placeholder="Enter special selling price"
                               required>

                        <div class="field-hint">
                            Customer-specific product selling price.
                        </div>
                    </div>

                    {{-- DISCOUNT --}}
                    <div class="col-md-6 pricing-field">
                        <label class="pricing-label">
                            <i class="fas fa-percent mr-1"></i>
                            Additional Discount (%)
                        </label>

                        <input type="number"
                               name="discount_percentage"
                               class="form-control pricing-input"
                               min="0"
                               max="100"
                               step="0.01"
                               value="{{ old('discount_percentage', 0) }}">

                        <div class="field-hint">
                            Optional additional discount from special price.
                        </div>
                    </div>

                    {{-- VALID FROM --}}
                    <div class="col-md-6 pricing-field">
                        <label class="pricing-label">
                            <i class="fas fa-calendar-check mr-1"></i>
                            Valid From
                        </label>

                        <input type="date"
                               name="valid_from"
                               class="form-control pricing-input"
                               value="{{ old('valid_from') }}">

                        <div class="field-hint">
                            Leave empty if pricing starts immediately.
                        </div>
                    </div>

                    {{-- VALID UNTIL --}}
                    <div class="col-md-6 pricing-field">
                        <label class="pricing-label">
                            <i class="fas fa-calendar-times mr-1"></i>
                            Valid Until
                        </label>

                        <input type="date"
                               name="valid_until"
                               class="form-control pricing-input"
                               value="{{ old('valid_until') }}">

                        <div class="field-hint">
                            Optional expiry date for special pricing.
                        </div>
                    </div>

                    {{-- STATUS --}}
                    <div class="col-md-6 pricing-field">
                        <label class="pricing-label">
                            <i class="fas fa-toggle-on mr-1"></i>
                            Pricing Status
                        </label>

                        <div class="status-box">

                            <div class="custom-control custom-switch">

                                <input type="hidden" name="status" value="0">

                                <input type="checkbox"
                                       class="custom-control-input"
                                       id="status"
                                       name="status"
                                       value="1"
                                       {{ old('status', '1') == '1' ? 'checked' : '' }}>

                                <label class="custom-control-label font-weight-bold"
                                       for="status">

                                    Active

                                    <span class="status-badge">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Enabled
                                    </span>

                                </label>
                            </div>

                            <div class="field-hint mt-3">
                                Enable or disable this customer special price.
                            </div>

                        </div>
                    </div>

                </div>

                {{-- INFO --}}
                <div class="pricing-info mt-2">
                    <i class="fas fa-info-circle mr-1"></i>

                    <strong>Note:</strong>
                    This special price will be saved for the selected customer
                    and product. Billing/POS integration will apply it during sales.
                </div>

            </div>

            {{-- FOOTER --}}
            <div class="pricing-footer d-flex justify-content-between align-items-center flex-wrap">

                <a href="{{ route('customers.pricing.index', $customer->id) }}"
                   class="btn btn-pricing btn-cancel-pricing">

                    <i class="fas fa-arrow-left mr-1"></i>
                    Cancel
                </a>

                <button type="submit"
                        class="btn btn-pricing btn-save-pricing">

                    <i class="fas fa-save mr-2"></i>
                    Save Special Price
                </button>

            </div>

        </form>

    </div>

</div>

@endsection