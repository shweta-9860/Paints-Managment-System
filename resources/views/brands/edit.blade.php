@extends('layouts.app')

@section('title', 'Edit Brand')

@push('styles')
<style>
    /* =========================================================
       ZAPPAINTPRO - EDIT BRAND
       3D TACTILE STUDIO THEME (CYAN + VIOLET + MAGENTA)
    ========================================================= */

    .brand-page {
        color: #13112b;
        padding-bottom: 28px;
    }

    /* 3D STUDIO PAGE HEADER */
    .brand-page-header {
        position: relative;
        overflow: hidden;
        padding: 26px 30px;
        margin-bottom: 22px;
        color: #ffffff;
        border-radius: 24px;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    }

    .brand-page-header::before {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        right: 90px;
        top: -110px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
        pointer-events: none;
    }

    .brand-page-header::after {
        content: "";
        position: absolute;
        width: 200px;
        height: 200px;
        right: -35px;
        bottom: -100px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(236, 72, 153, 0.24), transparent 70%);
        pointer-events: none;
    }

    .brand-page-header > .d-flex {
        position: relative;
        z-index: 2;
    }

    .brand-header-icon {
        width: 52px;
        height: 52px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 17px;
        color: #ffffff;
        font-size: 20px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.35);
        box-shadow:
            0 12px 22px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .brand-page-header h2 {
        margin: 0;
        font-family: 'Manrope', sans-serif;
        font-size: 23px;
        font-weight: 800;
        letter-spacing: -0.4px;
    }

    .brand-page-header p {
        margin: 5px 0 0;
        color: #cbd5e1;
        font-size: 12px;
    }

    .brand-header-back {
        display: inline-flex;
        align-items: center;
        padding: 10px 17px;
        border: 1px solid rgba(255, 255, 255, 0.24);
        border-radius: 13px;
        color: #ffffff !important;
        background: rgba(255, 255, 255, 0.12);
        font-size: 12px;
        font-weight: 700;
        text-decoration: none !important;
        box-shadow:
            0 8px 18px -6px rgba(0, 0, 0, 0.25),
            inset 0 1px 0 rgba(255, 255, 255, 0.25);
        transition: all 0.22s ease;
    }

    .brand-header-back:hover {
        color: #13112b !important;
        background: #ffffff;
        border-color: #ffffff;
        transform: translateY(-2px);
    }

    /* 3D FORM CARD */
    .brand-form-card {
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        background: rgba(255, 255, 255, 0.94);
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    }

    .brand-form-heading {
        padding: 20px 26px;
        border-bottom: 1px solid #e0e7ff;
        background: linear-gradient(120deg, #ffffff 0%, #f5f7ff 100%);
    }

    .brand-form-heading h5 {
        margin: 0;
        color: #13112b;
        font-family: 'Manrope', sans-serif;
        font-size: 15.5px;
        font-weight: 800;
    }

    .brand-form-heading p {
        margin: 4px 0 0;
        color: #5c647d;
        font-size: 11.5px;
    }

    .brand-form-body {
        padding: 26px;
    }

    .brand-page .form-group {
        margin-bottom: 21px;
    }

    .brand-page label {
        margin-bottom: 8px;
        color: #13112b;
        font-size: 12px;
        font-weight: 700;
    }

    .required-mark {
        color: #ec4899;
    }

    /* INPUTS */
    .brand-page .form-control {
        min-height: 45px;
        border: 1px solid #dde4ff;
        border-radius: 13px;
        color: #13112b;
        background: #ffffff;
        font-size: 12.5px;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
        transition: all 0.2s ease;
    }

    .brand-page textarea.form-control {
        min-height: 114px;
        padding-top: 12px;
        resize: vertical;
    }

    .brand-page .form-control:focus {
        border-color: #7c3aed;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    }

    .brand-help {
        margin-top: 7px;
        color: #64748b;
        font-size: 11px;
        line-height: 1.5;
    }

    /* 3D LOGO PANEL */
    .brand-logo-panel {
        padding: 20px;
        border: 1px solid #e0e7ff;
        border-radius: 20px;
        background: linear-gradient(145deg, #f8faff, #eef2ff);
        box-shadow:
            0 10px 22px -10px rgba(30, 27, 75, 0.12),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.85);
    }

    .brand-logo-preview {
        display: flex;
        width: 114px;
        height: 114px;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        margin-bottom: 17px;
        border: 1px solid #dde4ff;
        border-radius: 20px;
        background: #ffffff;
        box-shadow:
            0 10px 22px -8px rgba(30, 27, 75, 0.18),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.9);
    }

    .brand-logo-preview img {
        width: 100%;
        height: 100%;
        padding: 8px;
        object-fit: contain;
    }

    .brand-logo-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        font-size: 32px;
    }

    /* 3D STATUS BOX */
    .brand-status-box {
        margin-top: 20px;
        padding: 17px 18px;
        border: 1px solid #ddd6fe;
        border-radius: 18px;
        background: linear-gradient(145deg, #f5f3ff, #eef2ff);
        box-shadow:
            0 8px 18px -10px rgba(124, 58, 237, 0.18),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.8);
    }

    .brand-status-box .custom-control-label {
        color: #13112b;
        font-size: 12.5px;
        font-weight: 800;
        cursor: pointer;
    }

    .brand-status-box .custom-control-input:checked ~ .custom-control-label::before {
        border-color: #7c3aed;
        background-color: #7c3aed;
        box-shadow: 0 4px 10px rgba(124, 58, 237, 0.35);
    }

    .brand-status-box .custom-control-input:focus ~ .custom-control-label::before {
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.18);
    }

    /* FORM FOOTER */
    .brand-form-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 26px;
        border-top: 1px solid #e0e7ff;
        background: #f8faff;
    }

    /* CANCEL BUTTON */
    .brand-btn-light {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 43px;
        padding: 10px 18px;
        border: 1px solid #dde4ff;
        border-radius: 13px;
        color: #13112b;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        font-size: 12px;
        font-weight: 700;
        text-decoration: none !important;
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
        transition: all 0.2s ease;
    }

    .brand-btn-light:hover {
        border-color: #c7d2fe;
        color: #7c3aed;
        background: #eef2ff;
        transform: translateY(-2px);
    }

    /* 3D UPDATE BUTTON */
    .brand-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 43px;
        padding: 10px 22px;
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 13px;
        color: #ffffff;
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
            inset 0 -2px 4px rgba(30, 27, 75, 0.25);
        font-size: 12px;
        font-weight: 800;
        transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        cursor: pointer;
    }

    .brand-btn-primary:hover {
        color: #ffffff;
        transform: translateY(-3px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .brand-btn-primary:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.22);
    }

    /* RESPONSIVE */
    @media (max-width: 767px) {
        .brand-page-header {
            padding: 22px 20px;
        }

        .brand-form-body {
            padding: 19px;
        }

        .brand-form-footer {
            padding: 16px 19px;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid brand-page">

    {{-- 3D STUDIO PAGE HEADER --}}
    <div class="brand-page-header">
        <div class="d-flex align-items-center justify-content-between flex-wrap">
            <div class="d-flex align-items-center">
                <div class="brand-header-icon mr-3">
                    <i class="fas fa-tags"></i>
                </div>
                <div>
                    <h2>Edit Brand</h2>
                    <p>Update brand details and maintain your brand catalogue.</p>
                </div>
            </div>

            <a href="{{ route('brands.index') }}"
               class="brand-header-back mt-3 mt-md-0">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Brands
            </a>
        </div>
    </div>

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="alert alert-danger shadow-sm" style="border-radius: 14px;">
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

    {{-- EDIT BRAND FORM --}}
    <div class="brand-form-card">

        <div class="brand-form-heading">
            <h5>
                <i class="fas fa-edit mr-2" style="color: #7c3aed;"></i>
                Brand Information
            </h5>
            <p>Update the details below and save your changes.</p>
        </div>

        <form action="{{ route('brands.update', $brand) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="brand-form-body">
                <div class="row">

                    {{-- BRAND DETAILS --}}
                    <div class="col-lg-7">

                        <div class="form-group">
                            <label for="brand_name">
                                Brand Name <span class="required-mark">*</span>
                            </label>

                            <input type="text"
                                   name="brand_name"
                                   id="brand_name"
                                   class="form-control"
                                   value="{{ old('brand_name', $brand->brand_name) }}"
                                   placeholder="Enter brand name"
                                   maxlength="100"
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="brand_code">Brand Code</label>

                            <input type="text"
                                   name="brand_code"
                                   id="brand_code"
                                   class="form-control"
                                   value="{{ old('brand_code', $brand->brand_code) }}"
                                   placeholder="Enter brand code"
                                   maxlength="30">

                            <div class="brand-help">
                                Enter a unique code for easy brand identification.
                            </div>
                        </div>

                        <div class="form-group mb-0">
                            <label for="description">Description</label>

                            <textarea name="description"
                                      id="description"
                                      class="form-control"
                                      placeholder="Enter brand description">{{ old('description', $brand->description) }}</textarea>
                        </div>

                    </div>

                    {{-- LOGO AND STATUS --}}
                    <div class="col-lg-5 mt-4 mt-lg-0">

                        <div class="brand-logo-panel">

                            <label>Current Brand Logo</label>

                            <div class="brand-logo-preview">
                                @if($brand->logo)
                                    <img src="{{ \Illuminate\Support\Str::startsWith($brand->logo, ['http://', 'https://']) ? $brand->logo : asset('storage/' . $brand->logo) }}"
                                         alt="{{ $brand->brand_name }}">
                                @else
                                    <div class="brand-logo-placeholder">
                                        <i class="fas fa-image"></i>
                                    </div>
                                @endif
                            </div>

                            <div class="form-group mb-0">
                                <label for="logo">Change Brand Logo</label>

                                <input type="file"
                                       name="logo"
                                       id="logo"
                                       class="form-control"
                                       accept="image/jpeg,image/png,image/webp">

                                <div class="brand-help">
                                    JPG, JPEG, PNG or WEBP. Maximum size 2MB.
                                    Leave empty to keep the current logo.
                                </div>
                            </div>

                        </div>

                        <div class="brand-status-box">

                            <div class="custom-control custom-checkbox">
                                <input type="checkbox"
                                       class="custom-control-input"
                                       id="is_active"
                                       name="is_active"
                                       value="1"
                                       {{ old('is_active', $brand->is_active) ? 'checked' : '' }}>

                                <label class="custom-control-label"
                                       for="is_active">
                                    Brand is Active
                                </label>
                            </div>

                            <div class="brand-help">
                                Inactive brands remain in the records and can
                                be activated again later.
                            </div>

                        </div>

                    </div>
                </div>
            </div>

            {{-- FORM FOOTER --}}
            <div class="brand-form-footer">

                <a href="{{ route('brands.index') }}"
                   class="brand-btn-light">
                    <i class="fas fa-times mr-2"></i>
                    Cancel
                </a>

                <button type="submit" class="brand-btn-primary">
                    <i class="fas fa-save mr-2"></i>
                    Update Brand
                </button>

            </div>

        </form>
    </div>
</div>
@endsection