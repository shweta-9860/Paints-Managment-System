@extends('layouts.app')

@section('title', 'Edit Category')
@section('page_title', 'Edit Category')
@section('page_subtitle', 'Update main category and all sub-categories')

@php
    $mainCategory = $category->parent_id ? $category->parent : $category;
    $existingSubCategories = $mainCategory->children;
    $oldSubCategories = old('sub_categories');

    $subCategoryCount = is_array($oldSubCategories)
        ? count($oldSubCategories)
        : $existingSubCategories->count();
@endphp

@push('styles')
<style>
    :root {
        --cat-ink: #13112b;
        --cat-muted: #5c647d;
        --cat-cyan: #06b6d4;
        --cat-violet: #7c3aed;
        --cat-magenta: #ec4899;
        --cat-emerald: #10b981;
        --cat-cobalt: #2563eb;
    }

    .category-edit-page {
        color: var(--cat-ink);
        padding-bottom: 30px;
        font-family: 'DM Sans', 'Inter', sans-serif;
        animation: categoryEditFade .4s ease;
    }

    @keyframes categoryEditFade {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* =====================================
       3D STUDIO HERO BANNER
    ===================================== */

    .category-edit-hero {
        position: relative;
        overflow: hidden;
        padding: 26px 30px;
        margin-bottom: 22px;
        border-radius: 24px;
        color: #ffffff;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    }

    .category-edit-hero::before {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        right: 90px;
        top: -120px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
        pointer-events: none;
    }

    .category-edit-hero::after {
        content: "";
        position: absolute;
        width: 210px;
        height: 210px;
        right: -35px;
        bottom: -105px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(236, 72, 153, 0.25), transparent 70%);
        pointer-events: none;
    }

    .edit-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
    }

    .edit-hero-icon {
        width: 56px;
        height: 56px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 16px;
        border-radius: 18px;
        color: #ffffff;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.35);
        font-size: 22px;
        box-shadow:
            0 12px 22px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .edit-hero-title {
        color: #ffffff;
        font-family: 'Manrope', sans-serif;
        font-size: 24px;
        font-weight: 800;
        margin: 0 0 5px;
        letter-spacing: -0.4px;
    }

    .edit-hero-subtitle {
        color: #cbd5e1;
        font-size: 12px;
        margin: 0;
    }

    .btn-back-category {
        position: relative;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        padding: 10px 17px;
        color: #ffffff !important;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.24);
        border-radius: 13px;
        font-size: 12px;
        font-weight: 700;
        box-shadow:
            0 8px 18px -6px rgba(0, 0, 0, 0.25),
            inset 0 1px 0 rgba(255, 255, 255, 0.25);
        transition: all 0.22s ease;
    }

    .btn-back-category:hover {
        color: var(--cat-ink) !important;
        background: #ffffff;
        border-color: #ffffff;
        transform: translateY(-2px);
    }

    /* =====================================
       3D MAIN EDIT CARD
    ===================================== */

    .edit-card {
        overflow: hidden;
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        margin-bottom: 22px;
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    }

    .edit-card-header {
        display: flex;
        align-items: center;
        padding: 21px 24px;
        background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
        border-bottom: 1px solid #e0e7ff;
    }

    .edit-header-icon {
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 14px;
        color: #ffffff;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        border-radius: 14px;
        font-size: 18px;
        box-shadow:
            0 8px 18px -6px rgba(124, 58, 237, 0.48),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .edit-card-header h4 {
        color: var(--cat-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 17px;
        font-weight: 800;
        margin: 0 0 4px;
    }

    .edit-card-header p {
        color: var(--cat-muted);
        font-size: 11.5px;
        margin: 0;
    }

    .edit-card-body {
        padding: 25px;
    }

    /* =====================================
       SECTION TITLE
    ===================================== */

    .edit-section-title {
        display: flex;
        align-items: center;
        margin-bottom: 18px;
    }

    .edit-section-icon {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        color: #ffffff;
        background: linear-gradient(135deg, #10b981, #06b6d4);
        border: 1px solid rgba(255, 255, 255, 0.45);
        border-radius: 13px;
        font-size: 16px;
        box-shadow: 0 7px 15px -5px rgba(6, 182, 212, 0.45), inset 0 1px 1px rgba(255, 255, 255, 0.55);
    }

    .edit-section-title h6 {
        color: var(--cat-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 14px;
        font-weight: 800;
        margin: 0 0 3px;
    }

    .edit-section-title small {
        color: var(--cat-muted);
        font-size: 10.5px;
    }

    /* =====================================
       3D MAIN CATEGORY FORM BOX
    ===================================== */

    .main-category-edit-box {
        position: relative;
        overflow: hidden;
        padding: 23px;
        background: linear-gradient(145deg, #ffffff 0%, #f0f9ff 55%, #eef2ff 100%);
        border: 1px solid #dde4ff;
        border-radius: 20px;
        box-shadow:
            0 12px 24px -10px rgba(30, 27, 75, 0.12),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.9);
    }

    .main-category-edit-box::after {
        content: "";
        position: absolute;
        width: 140px;
        height: 140px;
        right: -50px;
        top: -60px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(6, 182, 212, 0.16), transparent 70%);
        pointer-events: none;
    }

    .main-category-edit-box .row {
        position: relative;
        z-index: 1;
    }

    /* =====================================
       FORM CONTROLS
    ===================================== */

    .edit-card .form-group {
        margin-bottom: 18px;
    }

    .edit-card .form-label {
        display: block;
        color: var(--cat-ink);
        font-size: 11.5px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .edit-card .form-control {
        width: 100%;
        height: 43px;
        padding: 9px 13px;
        color: var(--cat-ink);
        background: #ffffff;
        border: 1px solid #dde4ff;
        border-radius: 12px;
        font-size: 12px;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
        transition: all 0.2s ease;
    }

    .edit-card .form-control::placeholder {
        color: #94a3b8;
        font-size: 11px;
    }

    .edit-card .form-control:focus {
        border-color: var(--cat-violet);
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
        outline: none;
    }

    .edit-card textarea.form-control {
        height: auto;
        min-height: 92px;
        resize: vertical;
    }

    .edit-card .is-invalid {
        border-color: #ec4899 !important;
        box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.14) !important;
    }

    .edit-card .invalid-feedback {
        font-size: 10.5px;
    }

    /* =====================================
       STATUS SWITCH - BOOTSTRAP 4
    ===================================== */

    .category-status-box {
        min-height: 43px;
        display: flex;
        align-items: center;
        padding: 8px 14px;
        background: #ffffff;
        border: 1px solid #dde4ff;
        border-radius: 12px;
        box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.08);
    }

    .category-status-box .custom-control {
        min-height: 20px;
        padding-left: 2.3rem;
    }

    .category-status-box .custom-control-label {
        color: var(--cat-ink);
        font-size: 11.5px;
        font-weight: 700;
        padding-top: 2px;
        cursor: pointer;
    }

    .category-status-box .custom-control-label::before {
        width: 1.9rem;
        height: 1rem;
        top: .15rem;
        left: -2.3rem;
        border: 0;
        border-radius: 20px;
        background: #cbd5e1;
        box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.12);
    }

    .category-status-box .custom-control-label::after {
        width: calc(1rem - 4px);
        height: calc(1rem - 4px);
        top: calc(.15rem + 2px);
        left: calc(-2.3rem + 2px);
        border-radius: 50%;
        background: #ffffff;
        transition: transform 0.15s ease;
    }

    .category-status-box .custom-control-input:checked ~ .custom-control-label::before {
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
    }

    .category-status-box .custom-control-input:checked ~ .custom-control-label::after {
        transform: translateX(.9rem);
    }

    /* =====================================
       3D SUB CATEGORY CARD
    ===================================== */

    .sub-category-row {
        position: relative;
        overflow: hidden;
        padding: 19px;
        margin-bottom: 14px;
        background: linear-gradient(145deg, #ffffff 0%, #f5f7ff 100%);
        border: 1px solid #dde4ff;
        border-radius: 18px;
        box-shadow:
            0 10px 22px -10px rgba(30, 27, 75, 0.12),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.9);
        transition: all 0.22s ease;
    }

    .sub-category-row:hover {
        border-color: #c7d2fe;
        box-shadow:
            0 16px 28px -10px rgba(124, 58, 237, 0.16),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.95);
        transform: translateY(-2px);
    }

    .sub-category-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 17px;
    }

    .sub-category-heading {
        display: flex;
        align-items: center;
    }

    .sub-number {
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
        color: #ffffff;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 11px;
        font-size: 11px;
        font-weight: 800;
        box-shadow: 0 6px 14px -4px rgba(124, 58, 237, 0.45);
    }

    .sub-category-heading strong {
        color: var(--cat-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 12.5px;
        font-weight: 800;
    }

    .remove-sub-btn {
        padding: 7px 12px;
        color: #be185d;
        background: #fdf2f8;
        border: 1px solid #fbcfe8;
        border-radius: 10px;
        font-size: 10.5px;
        font-weight: 700;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .remove-sub-btn:hover {
        color: #ffffff;
        background: linear-gradient(135deg, #ec4899, #be185d);
        border-color: transparent;
    }

    /* =====================================
       ADD SUB CATEGORY BUTTON
    ===================================== */

    .add-sub-btn {
        display: inline-flex;
        align-items: center;
        padding: 10px 17px;
        color: var(--cat-violet);
        background: #eef2ff;
        border: 1px dashed #818cf8;
        border-radius: 12px;
        font-size: 11.5px;
        font-weight: 800;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .add-sub-btn:hover {
        color: #ffffff;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border: 1px solid transparent;
        transform: translateY(-2px);
        box-shadow: 0 8px 18px -6px rgba(124, 58, 237, 0.45);
    }

    /* =====================================
       INFORMATION BOX
    ===================================== */

    .category-info-box {
        display: flex;
        align-items: flex-start;
        padding: 13px 16px;
        color: var(--cat-muted);
        background: linear-gradient(135deg, #ecfeff, #ede9fe);
        border: 1px solid #c7d2fe;
        border-radius: 13px;
        font-size: 11px;
        line-height: 1.6;
    }

    .category-info-box i {
        margin-right: 10px;
        margin-top: 2px;
        color: var(--cat-violet);
        font-size: 14px;
    }

    /* =====================================
       EMPTY STATE
    ===================================== */

    .sub-category-empty {
        padding: 32px 18px;
        text-align: center;
        background: #f8faff;
        border: 1px dashed #c7d2fe;
        border-radius: 16px;
    }

    .sub-category-empty i {
        display: block;
        margin-bottom: 12px;
        color: var(--cat-violet);
        font-size: 30px;
    }

    .sub-category-empty h6 {
        color: var(--cat-ink);
        font-size: 13.5px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .sub-category-empty p {
        color: var(--cat-muted);
        font-size: 11px;
        margin: 0;
    }

    /* =====================================
       3D ACTION BUTTONS
    ===================================== */

    .edit-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
    }

    .edit-save-btn {
        padding: 11px 22px;
        color: #ffffff;
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 13px;
        font-size: 11.5px;
        font-weight: 800;
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
            inset 0 -2px 4px rgba(30, 27, 75, 0.25);
        transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        cursor: pointer;
    }

    .edit-save-btn:hover {
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .edit-save-btn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none;
    }

    .edit-cancel-btn {
        padding: 11px 19px;
        color: var(--cat-ink);
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid #dde4ff;
        border-radius: 13px;
        font-size: 11.5px;
        font-weight: 800;
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
        transition: all 0.2s ease;
    }

    .edit-cancel-btn:hover {
        color: var(--cat-violet);
        background: #eef2ff;
        border-color: #c7d2fe;
    }

    /* =====================================
       VALIDATION ALERT
    ===================================== */

    .category-validation-alert {
        padding: 16px 18px;
        border: 0;
        border-radius: 14px;
        font-size: 12px;
        box-shadow: 0 8px 20px -8px rgba(190, 24, 93, 0.22);
    }

    .category-validation-alert ul {
        padding-left: 20px;
    }

    /* =====================================
       RESPONSIVE
    ===================================== */

    @media(max-width: 767px) {
        .category-edit-hero {
            padding: 22px 18px;
        }

        .edit-hero-title {
            font-size: 20px;
        }

        .edit-hero-subtitle {
            font-size: 10.5px;
        }

        .category-edit-hero .btn-back-category {
            margin-top: 16px;
        }

        .edit-card-body {
            padding: 17px;
        }

        .edit-card-header {
            padding: 17px;
        }

        .main-category-edit-box {
            padding: 16px;
        }

        .sub-category-row {
            padding: 14px;
        }

        .edit-actions {
            display: flex;
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .edit-actions .btn {
            width: 100%;
            margin: 0 0 9px !important;
        }
    }

    @media(max-width: 400px) {
        .edit-hero-icon {
            width: 44px;
            height: 44px;
            margin-right: 10px;
            font-size: 19px;
        }

        .edit-hero-title {
            font-size: 17px;
        }

        .remove-sub-btn {
            padding: 6px 8px;
            font-size: 9.5px;
        }
    }
</style>
@endpush


@section('content')

<div class="category-edit-page">

    {{-- =====================================
         3D STUDIO HERO BANNER
    ====================================== --}}

    <div class="category-edit-hero">

        <div class="row align-items-center">

            <div class="col-md-8">

                <div class="edit-hero-content">

                    <div class="edit-hero-icon">
                        <i class="fas fa-pen-to-square"></i>
                    </div>

                    <div>

                        <h2 class="edit-hero-title">
                            Edit Category
                        </h2>

                        <p class="edit-hero-subtitle">
                            Update main category and manage all sub-categories together.
                        </p>

                    </div>

                </div>

            </div>

            <div class="col-md-4 text-md-right">

                <a href="{{ route('categories.index') }}"
                   class="btn btn-back-category">

                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Categories

                </a>

            </div>

        </div>

    </div>


    {{-- =====================================
         VALIDATION ERRORS
    ====================================== --}}

    @if($errors->any())

        <div class="alert alert-danger category-validation-alert">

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


    <form action="{{ route('categories.update', $mainCategory->id) }}"
          method="POST"
          id="editCategoryForm">

        @csrf
        @method('PUT')

        {{-- Protect existing subcategories during update --}}
        <input type="hidden" name="sub_categories_submitted" value="1">

        {{-- =====================================
             MAIN CATEGORY CARD
        ====================================== --}}

        <div class="edit-card">

            <div class="edit-card-header">

                <div class="edit-header-icon">
                    <i class="fas fa-folder-tree"></i>
                </div>

                <div>

                    <h4>Edit Category Structure</h4>

                    <p>
                        Update main category details and status.
                    </p>

                </div>

            </div>


            <div class="edit-card-body">

                <div class="edit-section-title">

                    <div class="edit-section-icon">
                        <i class="fas fa-folder"></i>
                    </div>

                    <div>

                        <h6>Main Category Information</h6>

                        <small>
                            Update main category details
                        </small>

                    </div>

                </div>


                <div class="main-category-edit-box">

                    <div class="row">

                      {{-- MAIN CATEGORY NAME --}}

<div class="col-md-6">

    <div class="form-group">

        <label class="form-label">
            Main Category Name
            <span class="text-danger">*</span>
        </label>

        <input
            type="text"
            name="category_name"
            id="category_name"
            class="form-control @error('category_name') is-invalid @enderror"
            value="{{ old('category_name', $mainCategory->category_name) }}"
            placeholder="e.g. Interior Paints"
            required
        >

        @error('category_name')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

</div>

{{-- MAIN CATEGORY CODE --}}

<div class="col-md-6">

    <div class="form-group">

        <label class="form-label">
            Main Category Code
            <span class="text-danger">*</span>
        </label>

        <input
            type="text"
            name="category_code"
            class="form-control @error('category_code') is-invalid @enderror"
            value="{{ old('category_code', $mainCategory->category_code) }}"
            placeholder="e.g. INT-001"
            required
        >

        @error('category_code')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

</div>



                        {{-- DESCRIPTION --}}

                        <div class="col-12">

                            <div class="form-group">

                                <label class="form-label">
                                    Description
                                </label>

                                <textarea
                                    name="main_description"
                                    class="form-control"
                                    rows="3"
                                    placeholder="Enter main category description">{{ old('main_description', $mainCategory->description) }}</textarea>

                            </div>

                        </div>


                        {{-- IMAGE URL --}}

                        <div class="col-md-6">

                            <div class="form-group">

                                <label class="form-label">
                                    Image URL
                                </label>

                                <input
                                    type="url"
                                    name="main_image_url"
                                    class="form-control"
                                    value="{{ old('main_image_url', $mainCategory->image_url) }}"
                                    placeholder="https://example.com/image.jpg"
                                >

                            </div>

                        </div>


                        {{-- STATUS --}}

                        <div class="col-md-6">

                            <div class="form-group">

                                <label class="form-label">
                                    Category Status
                                </label>

                                <div class="category-status-box">

                                    <input
                                        type="hidden"
                                        name="main_is_active"
                                        value="0"
                                    >

                                    <div class="custom-control custom-switch">

                                        <input
                                            type="checkbox"
                                            class="custom-control-input"
                                            name="main_is_active"
                                            value="1"
                                            id="mainCategoryActive"
                                            {{ old('main_is_active', $mainCategory->is_active ? '1' : '0') == '1' ? 'checked' : '' }}
                                        >

                                        <label
                                            class="custom-control-label"
                                            for="mainCategoryActive">

                                            Active Main Category

                                        </label>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- =====================================
             SUB CATEGORY CARD
        ====================================== --}}

        <div class="edit-card">

            <div class="edit-card-header">

                <div class="edit-header-icon"
                     style="background: linear-gradient(135deg, #7c3aed, #ec4899); box-shadow: 0 8px 18px -6px rgba(124, 58, 237, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.6);">

                    <i class="fas fa-folder-open"></i>

                </div>

                <div>

                    <h4>Sub-Categories</h4>

                    <p>
                        Add, update or remove sub-categories.
                    </p>

                </div>

            </div>


            <div class="edit-card-body">

                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

                    <div class="edit-section-title mb-0">

                        <div class="edit-section-icon"
                             style="background: linear-gradient(135deg, #7c3aed, #2563eb); box-shadow: 0 7px 15px -5px rgba(124, 58, 237, 0.45), inset 0 1px 1px rgba(255, 255, 255, 0.55);">

                            <i class="fas fa-layer-group"></i>

                        </div>

                        <div>

                            <h6>Manage Sub-Categories</h6>

                            <small>
                                All sub-categories belong to this main category
                            </small>

                        </div>

                    </div>


                    <button
                        type="button"
                        class="add-sub-btn"
                        id="addSubCategoryBtn">

                        <i class="fas fa-plus mr-2"></i>
                        Add Sub-Category

                    </button>

                </div>


                {{-- SUB CATEGORY CONTAINER --}}

                <div id="subCategoryContainer">

                    @if(is_array($oldSubCategories))

                        {{-- OLD INPUT AFTER VALIDATION ERROR --}}

                        @foreach($oldSubCategories as $index => $sub)

                            <div class="sub-category-row">

                                <div class="sub-category-top">

                                    <div class="sub-category-heading">

                                        <span class="sub-number">
                                            {{ $loop->iteration }}
                                        </span>

                                        <strong>
                                            Sub-Category Information
                                        </strong>

                                    </div>

                                    <button
                                        type="button"
                                        class="remove-sub-btn">

                                        <i class="fas fa-trash-alt mr-1"></i>
                                        Remove

                                    </button>

                                </div>


                                <input
                                    type="hidden"
                                    name="sub_categories[{{ $index }}][id]"
                                    value="{{ $sub['id'] ?? '' }}"
                                >


                                <div class="row">

                                    <div class="col-md-6">

                                        <div class="form-group">

                                            <label class="form-label">
                                                Sub-Category Name
                                                <span class="text-danger">*</span>
                                            </label>

                                            <input
                                                type="text"
                                                name="sub_categories[{{ $index }}][category_name]"
                                                class="form-control"
                                                value="{{ $sub['category_name'] ?? '' }}"
                                                placeholder="Enter sub-category name"
                                                required
                                            >

                                        </div>

                                    </div>


                                    <div class="col-md-6">

                                        <div class="form-group mb-0">

                                            <label class="form-label">
                                                Sub-Category Code
                                                <span class="text-danger">*</span>
                                            </label>

                                            <input
                                                type="text"
                                                name="sub_categories[{{ $index }}][category_code]"
                                                class="form-control"
                                                value="{{ $sub['category_code'] ?? '' }}"
                                                placeholder="Enter sub-category code"
                                                required
                                            >

                                        </div>

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    @else

                        {{-- EXISTING DATABASE SUB-CATEGORIES --}}

                        @forelse($existingSubCategories as $index => $sub)

                            <div class="sub-category-row">

                                <div class="sub-category-top">

                                    <div class="sub-category-heading">

                                        <span class="sub-number">
                                            {{ $loop->iteration }}
                                        </span>

                                        <strong>
                                            Sub-Category Information
                                        </strong>

                                    </div>

                                    <button
                                        type="button"
                                        class="remove-sub-btn">

                                        <i class="fas fa-trash-alt mr-1"></i>
                                        Remove

                                    </button>

                                </div>


                                <input
                                    type="hidden"
                                    name="sub_categories[{{ $index }}][id]"
                                    value="{{ $sub->id }}"
                                >


                                <div class="row">

                                    <div class="col-md-6">

                                        <div class="form-group">

                                            <label class="form-label">
                                                Sub-Category Name
                                                <span class="text-danger">*</span>
                                            </label>

                                            <input
                                                type="text"
                                                name="sub_categories[{{ $index }}][category_name]"
                                                class="form-control"
                                                value="{{ $sub->category_name }}"
                                                placeholder="Enter sub-category name"
                                                required
                                            >

                                        </div>

                                    </div>


                                    <div class="col-md-6">

                                        <div class="form-group mb-0">

                                            <label class="form-label">
                                                Sub-Category Code
                                                <span class="text-danger">*</span>
                                            </label>

                                            <input
                                                type="text"
                                                name="sub_categories[{{ $index }}][category_code]"
                                                class="form-control"
                                                value="{{ $sub->category_code }}"
                                                placeholder="Enter sub-category code"
                                                required
                                            >

                                        </div>

                                    </div>

                                </div>

                            </div>

                        @empty

                            <div class="sub-category-empty" id="subCategoryEmpty">

                                <i class="fas fa-folder-open"></i>

                                <h6>No Sub-Categories Found</h6>

                                <p>
                                    Click Add Sub-Category to create your first sub-category.
                                </p>

                            </div>

                        @endforelse

                    @endif

                </div>


                {{-- ADD BUTTON --}}

                <button
                    type="button"
                    class="add-sub-btn mt-2"
                    id="addSubCategoryBottomBtn">

                    <i class="fas fa-plus mr-2"></i>
                    Add Another Sub-Category

                </button>


                {{-- INFORMATION --}}

                <div class="category-info-box mt-3">

                    <i class="fas fa-info-circle"></i>

                    <span>
                        Sub-categories removed from this form will be deleted when you save the changes.
                        Please verify the list before updating.
                    </span>

                </div>

            </div>

        </div>


        {{-- =====================================
             FORM ACTIONS
        ====================================== --}}

        <hr class="my-4" style="border-color:#e0e7ff;">

        <div class="edit-actions mb-4">

            <a href="{{ route('categories.index') }}"
               class="btn edit-cancel-btn mr-2">

                <i class="fas fa-arrow-left mr-1"></i>
                Cancel

            </a>

            <button
                type="submit"
                class="btn edit-save-btn"
                id="updateCategoryBtn">

                <i class="fas fa-save mr-2"></i>
                Update All Categories

            </button>

        </div>

    </form>

</div>

@endsection


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const container = document.getElementById('subCategoryContainer');

    const addButton = document.getElementById('addSubCategoryBtn');

    const addBottomButton = document.getElementById('addSubCategoryBottomBtn');

    const form = document.getElementById('editCategoryForm');

    const submitButton = document.getElementById('updateCategoryBtn');

    let rowIndex = {{ $subCategoryCount }};


    /*
     * UPDATE SUB CATEGORY NUMBERS
     */

    function updateNumbers() {

        const rows = container.querySelectorAll('.sub-category-row');

        rows.forEach(function (row, index) {

            const number = row.querySelector('.sub-number');

            if (number) {
                number.textContent = index + 1;
            }

        });

    }


    /*
     * CREATE NEW SUB CATEGORY
     */

    function createSubCategoryRow(index) {

        const row = document.createElement('div');

        row.className = 'sub-category-row';

        row.innerHTML = `

            <div class="sub-category-top">

                <div class="sub-category-heading">

                    <span class="sub-number"></span>

                    <strong>New Sub-Category</strong>

                </div>

                <button type="button" class="remove-sub-btn">

                    <i class="fas fa-trash-alt mr-1"></i>
                    Remove

                </button>

            </div>


            <input
                type="hidden"
                name="sub_categories[${index}][id]"
                value=""
            >


            <div class="row">

                <div class="col-md-6">

                    <div class="form-group">

                        <label class="form-label">
                            Sub-Category Name
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="sub_categories[${index}][category_name]"
                            class="form-control"
                            placeholder="Enter sub-category name"
                            required
                        >

                    </div>

                </div>


                <div class="col-md-6">

                    <div class="form-group mb-0">

                        <label class="form-label">
                            Sub-Category Code
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="sub_categories[${index}][category_code]"
                            class="form-control"
                            placeholder="Enter sub-category code"
                            required
                        >

                    </div>

                </div>

            </div>

        `;

        return row;

    }


    /*
     * ADD SUB CATEGORY
     */

    function addSubCategory() {

        const emptyState = document.getElementById('subCategoryEmpty');

        if (emptyState) {
            emptyState.remove();
        }

        const newRow = createSubCategoryRow(rowIndex++);

        container.appendChild(newRow);

        updateNumbers();

        const firstInput = newRow.querySelector('input[type="text"]');

        if (firstInput) {
            firstInput.focus();
        }

    }


    addButton.addEventListener('click', addSubCategory);

    addBottomButton.addEventListener('click', addSubCategory);


    /*
     * REMOVE SUB CATEGORY
     */

    container.addEventListener('click', function (event) {

        const removeButton = event.target.closest('.remove-sub-btn');

        if (!removeButton) {
            return;
        }

        const row = removeButton.closest('.sub-category-row');

        if (row) {
            row.remove();
        }

        updateNumbers();

    });


    /*
     * PREVENT MULTIPLE FORM SUBMISSIONS
     */

    form.addEventListener('submit', function (event) {

        if (!form.checkValidity()) {
            return;
        }

        submitButton.disabled = true;

        submitButton.innerHTML =
            '<i class="fas fa-spinner fa-spin mr-2"></i> Updating Categories...';

    });


    /*
     * INITIAL NUMBER UPDATE
     */

    updateNumbers();

});
</script>
@endpush
