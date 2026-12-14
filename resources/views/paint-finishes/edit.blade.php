@extends('layouts.app')

@section('title', 'Edit Paint Finish')
@section('page_title', 'Edit Paint Finish')
@section('page_subtitle', 'Update paint finish information')

@section('content')

<style>
    .finish-edit-page {
        --fe-ink: #13112b;
        --fe-muted: #5c647d;
        --fe-cyan: #06b6d4;
        --fe-violet: #7c3aed;
        --fe-magenta: #ec4899;
        --fe-emerald: #10b981;
        --fe-cobalt: #2563eb;
        --fe-border: #dde4ff;

        padding: 14px 5px 30px;
        color: var(--fe-ink);
        font-family: 'DM Sans', 'Manrope', sans-serif;
    }

    .finish-edit-page * {
        box-sizing: border-box;
    }

    /* 3D TACTILE STUDIO HERO */
    .finish-edit-page .finish-edit-hero {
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

    .finish-edit-page .finish-edit-hero:after {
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

    .finish-edit-page .finish-edit-hero:before {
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

    .finish-edit-page .finish-edit-hero-content {
        position: relative;
        z-index: 2;
    }

    .finish-edit-page .finish-edit-eyebrow {
        color: #e0f7fa;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
        margin-bottom: 8px;
        text-transform: uppercase;
    }

    .finish-edit-page .finish-edit-hero h3 {
        font-family: 'Manrope', sans-serif;
        font-size: 24px;
        font-weight: 800;
        color: #fff;
        margin-bottom: 6px;
        letter-spacing: -0.35px;
    }

    .finish-edit-page .finish-edit-hero p {
        margin: 0;
        color: #cbd5e1;
        font-size: 12.5px;
    }

    .finish-edit-page .finish-edit-hero-icon {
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

    /* HERO BACK BUTTON */
    .finish-edit-page .finish-back-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        color: var(--fe-ink) !important;
        border: 1px solid var(--fe-border);
        border-radius: 13px;
        padding: 10px 18px;
        min-height: 42px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none !important;
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
        transition: all 0.22s ease;
    }

    .finish-edit-page .finish-back-btn:hover {
        background: #eef2ff;
        color: var(--fe-violet) !important;
        border-color: #c7d2fe;
        transform: translateY(-1px);
    }

    /* MAIN FORM CARD */
    .finish-edit-page .finish-edit-card {
        background: rgba(255, 255, 255, 0.94);
        border-radius: 24px;
        border: 1px solid rgba(255, 255, 255, 0.92);
        overflow: hidden;
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        transition: box-shadow 0.24s ease;
    }

    .finish-edit-page .finish-edit-card:hover {
        box-shadow:
            0 20px 38px -12px rgba(30, 27, 75, 0.18),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
    }

    .finish-edit-page .finish-edit-header {
        background: linear-gradient(110deg, #ffffff, #f8faff);
        border-bottom: 1px solid var(--fe-border);
        padding: 20px 26px;
        display: flex;
        align-items: center;
    }

    .finish-edit-page .finish-edit-header-icon {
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

    .finish-edit-page .finish-edit-header h4 {
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        color: var(--fe-ink);
        margin-bottom: 3px;
        font-size: 16px;
    }

    .finish-edit-page .finish-edit-header p {
        margin: 0;
        color: var(--fe-muted);
        font-size: 11.5px;
        font-weight: 500;
    }

    .finish-edit-page .finish-edit-body {
        padding: 24px 26px;
    }

    /* FORM SECTION */
    .finish-edit-page .finish-edit-section {
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid var(--fe-border);
        border-radius: 18px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 8px 20px -10px rgba(30, 27, 75, 0.08);
    }

    .finish-edit-page .finish-edit-section-title {
        font-family: 'Manrope', sans-serif;
        font-size: 14.5px;
        font-weight: 800;
        color: var(--fe-ink);
        margin-bottom: 18px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--fe-border);
        display: flex;
        align-items: center;
    }

    .finish-edit-page .finish-edit-section-title i {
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

    .finish-edit-page .finish-edit-body label {
        font-weight: 800;
        color: var(--fe-ink);
        margin-bottom: 7px;
        font-size: 11.5px;
        display: block;
    }

    .finish-edit-page .finish-edit-body .form-control {
        height: 43px;
        border: 1px solid var(--fe-border);
        border-radius: 12px;
        padding: 10px 14px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--fe-ink);
        background: #fff;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
        transition: all 0.2s ease;
    }

    .finish-edit-page .finish-edit-body textarea.form-control {
        height: auto;
        min-height: 105px;
        resize: vertical;
    }

    .finish-edit-page .finish-edit-body .form-control:hover {
        border-color: #c7d2fe;
    }

    .finish-edit-page .finish-edit-body .form-control:focus {
        border-color: var(--fe-violet);
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
        outline: none;
    }

    .finish-edit-page .finish-edit-body .form-control::placeholder {
        color: #94a3b8;
        font-weight: 500;
    }

    .finish-edit-page .finish-edit-field {
        margin-bottom: 5px;
    }

    .finish-edit-page .finish-field-help {
        color: var(--fe-muted);
        font-size: 11px;
        font-weight: 500;
        margin-top: 6px;
        display: block;
    }

    /* STATUS BOX */
    .finish-edit-page .finish-edit-status {
        background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
        border: 1px solid #a7f3d0;
        border-radius: 14px;
        padding: 16px 18px;
        box-shadow: 0 8px 18px -10px rgba(16, 185, 129, 0.28);
    }

    .finish-edit-page .finish-edit-status .custom-control-label {
        color: #065f46;
        font-size: 12.5px;
        font-weight: 800;
        cursor: pointer;
    }

    .finish-edit-page .finish-edit-status .custom-control-input:checked ~ .custom-control-label::before {
        background-color: #059669;
        border-color: #059669;
    }

    .finish-edit-page .finish-edit-status small {
        display: block;
        color: var(--fe-muted);
        font-size: 11px;
        font-weight: 500;
        margin-top: 6px;
        margin-left: 36px;
    }

    /* FOOTER */
    .finish-edit-page .finish-edit-footer {
        padding: 18px 26px;
        background: linear-gradient(110deg, #ffffff, #f8faff);
        border-top: 1px solid var(--fe-border);
        display: flex;
        justify-content: flex-end;
        gap: 11px;
        flex-wrap: wrap;
    }

    .finish-edit-page .finish-edit-btn {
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

    .finish-edit-page .finish-edit-btn-primary {
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        color: #fff !important;
        border: 1px solid rgba(255, 255, 255, 0.28);
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    }

    .finish-edit-page .finish-edit-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .finish-edit-page .finish-edit-btn-secondary {
        background: linear-gradient(145deg, #ffffff, #f8faff);
        color: var(--fe-ink) !important;
        border: 1px solid var(--fe-border);
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    }

    .finish-edit-page .finish-edit-btn-secondary:hover {
        background: #eef2ff;
        color: var(--fe-violet) !important;
        border-color: #c7d2fe;
        transform: translateY(-1px);
    }

    /* ALERT */
    .finish-edit-page .alert {
        border-radius: 14px;
        background: #fce7f3;
        color: #be185d;
        border: 1px solid #fbcfe8;
        border-left: 4px solid var(--fe-magenta);
        box-shadow: 0 8px 20px -12px rgba(190, 24, 93, 0.25);
        font-size: 12.5px;
        font-weight: 600;
    }

    @media(max-width: 767px) {
        .finish-edit-page {
            padding: 10px 0 25px;
        }

        .finish-edit-page .finish-edit-hero {
            padding: 21px 18px;
            border-radius: 20px;
        }

        .finish-edit-page .finish-edit-hero h3 {
            font-size: 20px;
        }

        .finish-edit-page .finish-edit-hero .finish-back-btn {
            margin-top: 16px;
            width: 100%;
        }

        .finish-edit-page .finish-edit-card {
            border-radius: 20px;
        }

        .finish-edit-page .finish-edit-body {
            padding: 18px 16px;
        }

        .finish-edit-page .finish-edit-header,
        .finish-edit-page .finish-edit-footer {
            padding: 16px 18px;
        }

        .finish-edit-page .finish-edit-section {
            padding: 16px;
            border-radius: 16px;
        }

        .finish-edit-page .finish-edit-footer {
            justify-content: stretch;
        }

        .finish-edit-page .finish-edit-footer .btn {
            flex: 1 1 100%;
        }
    }
</style>

<div class="finish-edit-page">

    <!-- HERO BANNER -->
    <div class="finish-edit-hero">
        <div class="row align-items-center finish-edit-hero-content">

            <div class="col-md-8">
                <div class="d-flex align-items-center">
                    <div class="finish-edit-hero-icon">
                        <i class="fas fa-edit"></i>
                    </div>

                    <div>
                        <div class="finish-edit-eyebrow">
                            <i class="fas fa-layer-group mr-1"></i>
                            BUSINESS MANAGEMENT
                        </div>
                        <h3>Edit Paint Finish</h3>
                        <p>Update paint finish information and manage its status.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 text-md-right">
                <a href="{{ route('paint-finishes.index') }}"
                   class="btn finish-back-btn">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Paint Finishes
                </a>
            </div>

        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-9 col-lg-10">

            <div class="finish-edit-card">

                <!-- FORM HEADER -->
                <div class="finish-edit-header">
                    <div class="finish-edit-header-icon">
                        <i class="fas fa-layer-group"></i>
                    </div>

                    <div>
                        <h4>Paint Finish Information</h4>
                        <p>Update the details of {{ $paintFinish->finish_name }}.</p>
                    </div>
                </div>

                <form action="{{ route('paint-finishes.update', $paintFinish->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="finish-edit-body">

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
                        <div class="finish-edit-section">

                            <div class="finish-edit-section-title">
                                <i class="fas fa-info-circle"></i>
                                Basic Information
                            </div>

                            <div class="row">

                                <div class="col-md-6">
                                    <div class="finish-edit-field">
                                        <label>
                                            Finish Name
                                            <span class="text-danger">*</span>
                                        </label>

                                        <input type="text"
                                               name="finish_name"
                                               class="form-control"
                                               value="{{ old('finish_name', $paintFinish->finish_name) }}"
                                               maxlength="100"
                                               placeholder="Enter finish name"
                                               required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="finish-edit-field">
                                        <label>Finish Code</label>

                                        <input type="text"
                                               name="finish_code"
                                               class="form-control"
                                               value="{{ old('finish_code', $paintFinish->finish_code) }}"
                                               maxlength="30"
                                               placeholder="Enter finish code">

                                        <small class="finish-field-help">
                                            Optional unique code for identification.
                                        </small>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- DESCRIPTION -->
                        <div class="finish-edit-section">

                            <div class="finish-edit-section-title">
                                <i class="fas fa-align-left"></i>
                                Finish Description
                            </div>

                            <div class="finish-edit-field">
                                <label>Description</label>

                                <textarea name="description"
                                          class="form-control"
                                          rows="4"
                                          placeholder="Enter description">{{ old('description', $paintFinish->description) }}</textarea>

                                <small class="finish-field-help">
                                    Add details about the paint finish type.
                                </small>
                            </div>

                        </div>

                        <!-- STATUS -->
                        <div class="finish-edit-section mb-0">

                            <div class="finish-edit-section-title">
                                <i class="fas fa-toggle-on"></i>
                                Finish Availability
                            </div>

                            <div class="finish-edit-status">

                                <div class="custom-control custom-switch">

                                    <input type="checkbox"
                                           class="custom-control-input"
                                           id="is_active"
                                           name="is_active"
                                           value="1"
                                           {{ old('is_active', $paintFinish->is_active) ? 'checked' : '' }}>

                                    <label class="custom-control-label" for="is_active">
                                        Active Status
                                    </label>

                                </div>

                                <small>
                                    Enable or disable this paint finish.
                                </small>

                            </div>

                        </div>

                    </div>

                    <!-- FORM FOOTER -->
                    <div class="finish-edit-footer">

                        <a href="{{ route('paint-finishes.index') }}"
                           class="btn finish-edit-btn finish-edit-btn-secondary">
                            <i class="fas fa-times mr-1"></i>
                            Cancel
                        </a>

                        <button type="submit"
                                class="btn finish-edit-btn finish-edit-btn-primary">
                            <i class="fas fa-save mr-1"></i>
                            Update Paint Finish
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>

</div>

@endsection
