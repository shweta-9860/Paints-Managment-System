@extends('layouts.app')

@section('title', 'Add Paint Finish')

@section('page_title', 'Add Paint Finish')

@section('page_subtitle', 'Create and manage paint finish types')

@section('content')

<style>
    .finish-create-page {
        --fc-ink: #13112b;
        --fc-muted: #5c647d;
        --fc-cyan: #06b6d4;
        --fc-violet: #7c3aed;
        --fc-magenta: #ec4899;
        --fc-emerald: #10b981;
        --fc-cobalt: #2563eb;
        --fc-border: #dde4ff;

        padding: 14px 5px 30px;
        color: var(--fc-ink);
        font-family: 'DM Sans', 'Manrope', sans-serif;
    }

    .finish-create-page * {
        box-sizing: border-box;
    }

    /* 3D TACTILE STUDIO HERO */
    .finish-create-page .finish-create-hero {
        position: relative;
        overflow: hidden;
        padding: 27px 30px;
        border-radius: 24px;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
        margin-bottom: 24px;
    }

    .finish-create-page .finish-create-hero:after {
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

    .finish-create-page .finish-create-hero:before {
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

    .finish-create-page .finish-create-hero-content {
        position: relative;
        z-index: 2;
    }

    .finish-create-page .finish-create-eyebrow {
        color: #e0f7fa;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
        margin-bottom: 8px;
        text-transform: uppercase;
    }

    .finish-create-page .finish-create-hero h3 {
        font-family: 'Manrope', sans-serif;
        font-size: 24px;
        font-weight: 800;
        color: #fff;
        margin-bottom: 6px;
        letter-spacing: -0.35px;
    }

    .finish-create-page .finish-create-hero p {
        margin: 0;
        color: #cbd5e1;
        font-size: 12.5px;
    }

    .finish-create-page .finish-create-hero-icon {
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        color: #fff;
        font-size: 17px;
        margin-right: 14px;
        border: 1px solid rgba(255, 255, 255, 0.35);
        box-shadow:
            0 10px 20px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    /* BACK BUTTON */
    .finish-create-page .finish-create-back-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        color: var(--fc-ink) !important;
        border: 1px solid var(--fc-border);
        border-radius: 13px;
        padding: 10px 18px;
        min-height: 42px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none !important;
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
        transition: all 0.22s ease;
    }

    .finish-create-page .finish-create-back-btn:hover {
        background: #eef2ff;
        color: var(--fc-violet) !important;
        border-color: #c7d2fe;
        transform: translateY(-1px);
    }

    /* MAIN CARD */
    .finish-create-page .finish-create-card {
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        overflow: hidden;
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        transition: box-shadow 0.24s ease;
    }

    .finish-create-page .finish-create-card:hover {
        box-shadow:
            0 20px 38px -12px rgba(30, 27, 75, 0.18),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
    }

    .finish-create-page .finish-create-header {
        background: linear-gradient(110deg, #ffffff, #f8faff);
        border-bottom: 1px solid var(--fc-border);
        padding: 20px 26px;
        display: flex;
        align-items: center;
    }

    .finish-create-page .finish-create-header-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        color: #ffffff;
        font-size: 15px;
        margin-right: 13px;
        box-shadow:
            0 8px 16px -6px rgba(124, 58, 237, 0.48),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .finish-create-page .finish-create-header h4 {
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        color: var(--fc-ink);
        margin: 0 0 3px;
        font-size: 16px;
    }

    .finish-create-page .finish-create-header p {
        margin: 0;
        color: var(--fc-muted);
        font-size: 11.5px;
        font-weight: 500;
    }

    .finish-create-page .finish-create-body {
        padding: 24px 26px;
    }

    /* FORM SECTIONS */
    .finish-create-page .finish-create-section {
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid var(--fc-border);
        border-radius: 18px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 8px 20px -10px rgba(30, 27, 75, 0.08);
    }

    .finish-create-page .finish-create-section-title {
        font-family: 'Manrope', sans-serif;
        font-size: 14.5px;
        font-weight: 800;
        color: var(--fc-ink);
        margin-bottom: 18px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--fc-border);
        display: flex;
        align-items: center;
    }

    .finish-create-page .finish-create-section-title i {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        color: #ffffff;
        margin-right: 10px;
        font-size: 12.5px;
        box-shadow: 0 6px 14px -5px rgba(124, 58, 237, 0.45);
    }

    .finish-create-page .finish-create-body label {
        font-weight: 800;
        color: var(--fc-ink);
        margin-bottom: 7px;
        font-size: 11.5px;
        display: block;
    }

    .finish-create-page .finish-create-body .form-control {
        height: 43px;
        border: 1px solid var(--fc-border);
        border-radius: 12px;
        padding: 10px 14px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--fc-ink);
        background: #fff;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
        transition: all 0.2s ease;
    }

    .finish-create-page .finish-create-body textarea.form-control {
        height: auto;
        min-height: 105px;
        resize: vertical;
    }

    .finish-create-page .finish-create-body .form-control:hover {
        border-color: #c7d2fe;
    }

    .finish-create-page .finish-create-body .form-control:focus {
        border-color: var(--fc-violet);
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
        outline: none;
    }

    .finish-create-page .finish-create-body .form-control::placeholder {
        color: #94a3b8;
        font-weight: 500;
    }

    .finish-create-page .finish-field {
        margin-bottom: 5px;
    }

    .finish-create-page .finish-help {
        color: var(--fc-muted);
        font-size: 11px;
        font-weight: 500;
        margin-top: 6px;
        display: block;
    }

    /* STATUS BOX */
    .finish-create-page .finish-status-box {
        background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
        border: 1px solid #a7f3d0;
        border-radius: 14px;
        padding: 16px 18px;
        box-shadow: 0 8px 18px -10px rgba(16, 185, 129, 0.28);
    }

    .finish-create-page .finish-status-box .custom-control-label {
        color: #065f46;
        font-size: 12.5px;
        font-weight: 800;
        cursor: pointer;
    }

    .finish-create-page .finish-status-box .custom-control-input:checked ~ .custom-control-label::before {
        background-color: #059669;
        border-color: #059669;
    }

    .finish-create-page .finish-status-box .finish-help {
        margin-left: 36px;
        color: var(--fc-muted);
    }

    /* FOOTER */
    .finish-create-page .finish-create-footer {
        padding: 18px 26px;
        background: linear-gradient(110deg, #ffffff, #f8faff);
        border-top: 1px solid var(--fc-border);
        display: flex;
        justify-content: flex-end;
        gap: 11px;
        flex-wrap: wrap;
    }

    .finish-create-page .finish-btn {
        border-radius: 13px;
        padding: 10px 20px;
        min-height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 12px;
        text-decoration: none !important;
        transition: all 0.22s ease;
    }

    .finish-create-page .finish-btn-primary {
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        color: #fff !important;
        border: 1px solid rgba(255, 255, 255, 0.28);
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    }

    .finish-create-page .finish-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .finish-create-page .finish-btn-secondary {
        background: linear-gradient(145deg, #ffffff, #f8faff);
        color: var(--fc-ink) !important;
        border: 1px solid var(--fc-border);
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    }

    .finish-create-page .finish-btn-secondary:hover {
        background: #eef2ff;
        color: var(--fc-violet) !important;
        border-color: #c7d2fe;
        transform: translateY(-1px);
    }

    /* ALERT */
    .finish-create-page .alert {
        border-radius: 14px;
        background: #fce7f3;
        color: #be185d;
        border: 1px solid #fbcfe8;
        border-left: 4px solid var(--fc-magenta);
        box-shadow: 0 8px 20px -12px rgba(190, 24, 93, 0.25);
        font-size: 12.5px;
        font-weight: 600;
    }

    @media(max-width:767px) {
        .finish-create-page {
            padding: 10px 0 25px;
        }

        .finish-create-page .finish-create-hero {
            padding: 21px 18px;
            border-radius: 20px;
        }

        .finish-create-page .finish-create-hero h3 {
            font-size: 20px;
        }

        .finish-create-page .finish-create-hero .finish-create-back-btn {
            margin-top: 16px;
            width: 100%;
        }

        .finish-create-page .finish-create-card {
            border-radius: 20px;
        }

        .finish-create-page .finish-create-body {
            padding: 18px 16px;
        }

        .finish-create-page .finish-create-header,
        .finish-create-page .finish-create-footer {
            padding: 16px 18px;
        }

        .finish-create-page .finish-create-section {
            padding: 16px;
            border-radius: 16px;
        }

        .finish-create-page .finish-create-footer {
            justify-content: stretch;
        }

        .finish-create-page .finish-create-footer .btn {
            flex: 1 1 100%;
        }
    }
</style>

<div class="finish-create-page">

    <!-- HERO BANNER -->
    <div class="finish-create-hero">
        <div class="row align-items-center finish-create-hero-content">

            <div class="col-md-8">
                <div class="d-flex align-items-center">
                    <div class="finish-create-hero-icon">
                        <i class="fas fa-layer-group"></i>
                    </div>

                    <div>
                        <div class="finish-create-eyebrow">
                            <i class="fas fa-layer-group mr-1"></i>
                            BUSINESS MANAGEMENT
                        </div>
                        <h3>Add Paint Finish</h3>
                        <p>Create a new paint finish type and configure its availability.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 text-md-right">
                <a href="{{ route('paint-finishes.index') }}"
                   class="btn finish-create-back-btn">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Paint Finishes
                </a>
            </div>

        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-9 col-lg-10">

            <div class="finish-create-card">

                <!-- CARD HEADER -->
                <div class="finish-create-header">
                    <div class="finish-create-header-icon">
                        <i class="fas fa-plus"></i>
                    </div>

                    <div>
                        <h4>Create New Paint Finish</h4>
                        <p>Enter the details below to add a new paint finish.</p>
                    </div>
                </div>

                <form action="{{ route('paint-finishes.store') }}" method="POST">
                    @csrf

                    <div class="finish-create-body">

                        <!-- VALIDATION ERRORS -->
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <strong>
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    Please correct the following errors:
                                </strong>

                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- BASIC INFORMATION -->
                        <div class="finish-create-section">

                            <div class="finish-create-section-title">
                                <i class="fas fa-info-circle"></i>
                                Basic Information
                            </div>

                            <div class="row">

                                <div class="col-md-6">
                                    <div class="finish-field">
                                        <label>
                                            Finish Name
                                            <span class="text-danger">*</span>
                                        </label>

                                        <input type="text"
                                               name="finish_name"
                                               class="form-control"
                                               value="{{ old('finish_name') }}"
                                               placeholder="Example: Matte, Glossy, Satin"
                                               maxlength="100"
                                               required>

                                        <div class="finish-help">
                                            Enter the paint finish name.
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="finish-field">
                                        <label>Finish Code</label>

                                        <input type="text"
                                               name="finish_code"
                                               class="form-control"
                                               value="{{ old('finish_code') }}"
                                               placeholder="Example: MAT-001"
                                               maxlength="30">

                                        <div class="finish-help">
                                            Enter a unique identification code.
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- DESCRIPTION -->
                        <div class="finish-create-section">

                            <div class="finish-create-section-title">
                                <i class="fas fa-align-left"></i>
                                Finish Description
                            </div>

                            <div class="finish-field">
                                <label>Description</label>

                                <textarea name="description"
                                          class="form-control"
                                          rows="4"
                                          placeholder="Enter paint finish description...">{{ old('description') }}</textarea>

                                <div class="finish-help">
                                    Optional details about this finish type.
                                </div>
                            </div>

                        </div>

                        <!-- STATUS -->
                        <div class="finish-create-section mb-0">

                            <div class="finish-create-section-title">
                                <i class="fas fa-toggle-on"></i>
                                Finish Availability
                            </div>

                            <div class="finish-status-box">

                                <div class="custom-control custom-switch">
                                    <input type="checkbox"
                                           class="custom-control-input"
                                           id="is_active"
                                           name="is_active"
                                           value="1"
                                           {{ old('is_active', '1') ? 'checked' : '' }}>

                                    <label class="custom-control-label" for="is_active">
                                        Active Status
                                    </label>
                                </div>

                                <div class="finish-help">
                                    Enable this option to make the finish active.
                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- FORM FOOTER -->
                    <div class="finish-create-footer">

                        <a href="{{ route('paint-finishes.index') }}"
                           class="btn finish-btn finish-btn-secondary">
                            <i class="fas fa-times mr-1"></i>
                            Cancel
                        </a>

                        <button type="submit"
                                class="btn finish-btn finish-btn-primary">
                            <i class="fas fa-save mr-1"></i>
                            Save Paint Finish
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>

</div>

@endsection