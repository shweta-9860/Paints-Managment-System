@extends('layouts.app')

@section('title', 'Edit Customer Product Price')
@section('page_title', 'Edit Product Special Price')
@section('page_subtitle', 'Update customer-specific product pricing')

@section('content')

<style>
    .pricing-page {
        --cpe-ink: #13112b;
        --cpe-muted: #5c647d;
        --cpe-cyan: #06b6d4;
        --cpe-violet: #7c3aed;
        --cpe-magenta: #ec4899;
        --cpe-emerald: #10b981;
        --cpe-cobalt: #2563eb;
        --cpe-border: #dde4ff;

        color: var(--cpe-ink);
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

    /* CARD HEADER */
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

    .pricing-page .pricing-icon {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 17px;
        margin-right: 14px;
        box-shadow:
            0 8px 16px -6px rgba(124, 58, 237, 0.48),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        flex-shrink: 0;
    }

    .pricing-page .pricing-header h4 {
        font-family: 'Manrope', sans-serif;
        color: var(--cpe-ink);
        font-size: 17px;
        font-weight: 800;
    }

    .pricing-page .pricing-header p {
        color: var(--cpe-muted);
        font-size: 12px;
        margin-bottom: 0;
    }

    /* BODY */
    .pricing-page .pricing-body {
        padding: 26px;
    }

    /* 3D TACTILE CLAY CUSTOMER BANNER */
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
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 14px;
        box-shadow:
            0 8px 16px -6px rgba(124, 58, 237, 0.48),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .pricing-page .customer-label {
        color: var(--cpe-muted);
        font-size: 11px;
        font-weight: 600;
    }

    .pricing-page .customer-name {
        font-family: 'Manrope', sans-serif;
        color: var(--cpe-ink);
        font-size: 15px;
        font-weight: 800;
    }

    /* FORM */
    .pricing-page .pricing-field {
        margin-bottom: 22px;
    }

    .pricing-page .pricing-label {
        font-weight: 800;
        font-size: 11.5px;
        color: var(--cpe-ink);
        margin-bottom: 8px;
        display: block;
    }

    .pricing-page .pricing-label i {
        color: var(--cpe-violet) !important;
    }

    .pricing-page .pricing-input {
        height: 45px;
        border-radius: 12px;
        border: 1px solid var(--cpe-border);
        background: #ffffff;
        color: var(--cpe-ink);
        padding: 10px 14px;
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
        border-color: var(--cpe-violet);
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
        outline: none;
    }

    .pricing-page select.pricing-input {
        cursor: pointer;
    }

    .pricing-page .field-hint {
        font-size: 10.5px;
        font-weight: 500;
        color: var(--cpe-muted);
        margin-top: 6px;
    }

    /* STATUS */
    .pricing-page .status-box {
        padding: 16px 18px;
        border: 1px solid var(--cpe-border);
        background: linear-gradient(145deg, #f8faff, #eef2ff);
        border-radius: 16px;
        min-height: 105px;
        box-shadow: inset 0 2px 3px rgba(255, 255, 255, 0.95);
    }

    .pricing-page .custom-control-input:checked ~ .custom-control-label::before {
        background-color: var(--cpe-violet);
        border-color: var(--cpe-violet);
    }

    .pricing-page .custom-control-input:focus ~ .custom-control-label::before {
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.16);
    }

    /* FOOTER */
    .pricing-page .pricing-footer {
        padding: 19px 26px;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border-top: 1px solid #e0e7ff;
    }

    .pricing-page .btn-pricing {
        padding: 10px 22px;
        border-radius: 13px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none !important;
        transition: all 0.22s ease;
    }

    .pricing-page .btn-update {
        color: #fff !important;
        border: 1px solid rgba(255, 255, 255, 0.28);
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    }

    .pricing-page .btn-update:hover {
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .pricing-page .btn-cancel {
        color: var(--cpe-ink) !important;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid var(--cpe-border);
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    }

    .pricing-page .btn-cancel:hover {
        color: var(--cpe-violet) !important;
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

        .pricing-page .pricing-header {
            padding: 20px;
        }

        .pricing-page .pricing-body {
            padding: 20px;
        }

        .pricing-page .pricing-footer {
            padding: 18px 20px;
        }

        .pricing-page .pricing-footer .btn {
            width: 100%;
            margin: 5px 0;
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
                <i class="fas fa-edit"></i>
            </div>

            <div>
                <div class="hero-kicker">
                    CUSTOMER MANAGEMENT / SPECIAL PRICING
                </div>
                <h4 class="hero-title">Edit Customer Product Price</h4>
                <p class="hero-subtitle">
                    Update customer-specific product price and discount settings
                </p>
            </div>

        </div>
    </div>

    <div class="pricing-card">

        {{-- HEADER --}}
        <div class="pricing-header">
            <div class="pricing-header-content d-flex align-items-center">

                <div class="pricing-icon">
                    <i class="fas fa-tags"></i>
                </div>

                <div>
                    <h4 class="mb-1">
                        Edit Special Pricing
                    </h4>

                    <p>
                        Update customer-specific product price
                    </p>
                </div>

            </div>
        </div>

        <form action="{{ route('customers.pricing.update', [$customer->id, $price->id]) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="pricing-body">

                {{-- CUSTOMER --}}
                <div class="customer-banner">

                    <div class="customer-icon">
                        <i class="fas fa-user"></i>
                    </div>

                    <div>
                        <div class="customer-label">
                            Customer
                        </div>

                        <div class="customer-name">
                            {{ $customer->name }}
                        </div>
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

                {{-- FORM FIELDS --}}
                <div class="row">

                    {{-- PRODUCT --}}
                    <div class="col-md-6 pricing-field">
                        <label class="pricing-label">
                            <i class="fas fa-box mr-1"></i>
                            Product <span class="text-danger">*</span>
                        </label>

                        <select name="product_id"
                                class="form-control pricing-input"
                                required>

                            <option value="">Select Product</option>

                            @foreach($products as $product)
                                <option value="{{ $product->id }}"
                                    {{ old('product_id', $price->product_id) == $product->id ? 'selected' : '' }}>

                                    {{ $product->product_name }}
                                    (SKU: {{ $product->sku }})
                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- PRICE --}}
                    <div class="col-md-6 pricing-field">
                        <label class="pricing-label">
                            <i class="fas fa-rupee-sign mr-1"></i>
                            Special Selling Price (₹)
                            <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="custom_price"
                               class="form-control pricing-input"
                               min="0"
                               step="0.01"
                               value="{{ old('custom_price', $price->custom_price) }}"
                               required>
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
                               value="{{ old('discount_percentage', $price->discount_percentage) }}">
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
                               value="{{ old('valid_from', $price->valid_from ? \Carbon\Carbon::parse($price->valid_from)->format('Y-m-d') : '') }}">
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
                               value="{{ old('valid_until', $price->valid_until ? \Carbon\Carbon::parse($price->valid_until)->format('Y-m-d') : '') }}">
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
                                       {{ old('status', $price->status) ? 'checked' : '' }}>

                                <label class="custom-control-label font-weight-bold"
                                       for="status">
                                    Active
                                </label>

                            </div>

                            <div class="field-hint mt-3">
                                Enable or disable this special pricing.
                            </div>

                        </div>
                    </div>

                </div>

            </div>

            {{-- FOOTER --}}
            <div class="pricing-footer d-flex justify-content-between align-items-center flex-wrap">

                <a href="{{ route('customers.pricing.index', $customer->id) }}"
                   class="btn btn-pricing btn-cancel">

                    <i class="fas fa-arrow-left mr-1"></i>
                    Cancel
                </a>

                <button type="submit"
                        class="btn btn-pricing btn-update">

                    <i class="fas fa-save mr-2"></i>
                    Update Special Price
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
