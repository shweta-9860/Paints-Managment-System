@extends('layouts.app')

@section('title', 'Add Contractor')
@section('page_title', 'Add Contractor')
@section('page_subtitle', 'Register a new contractor for your branch')

@section('content')

<div class="container-fluid py-3 contractor-page">

    <style>
        .contractor-page {
            --ct-ink: #13112b;
            --ct-muted: #5c647d;
            --ct-cyan: #06b6d4;
            --ct-violet: #7c3aed;
            --ct-magenta: #ec4899;
            --ct-emerald: #10b981;
            --ct-cobalt: #2563eb;
            --ct-border: #dde4ff;

            color: var(--ct-ink);
            font-family: 'DM Sans', 'Manrope', sans-serif;
            padding-bottom: 30px;
        }

        .contractor-page * {
            box-sizing: border-box;
        }

        /* 3D TACTILE STUDIO HERO */
        .contractor-page .contractor-hero {
            position: relative;
            overflow: hidden;
            padding: 27px 30px;
            border-radius: 24px;
            background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
            border: 1px solid rgba(255, 255, 255, 0.14);
            box-shadow:
                0 20px 38px -12px rgba(19, 17, 43, 0.34),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
            color: #fff;
            margin-bottom: 24px;
        }

        .contractor-page .contractor-hero:before {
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

        .contractor-page .contractor-hero:after {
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

        .contractor-page .contractor-hero-content {
            position: relative;
            z-index: 2;
        }

        .contractor-page .contractor-eyebrow {
            display: inline-block;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.2px;
            color: #e0f7fa;
            margin-bottom: 8px;
        }

        .contractor-page .contractor-hero h3 {
            font-family: 'Manrope', sans-serif;
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 5px;
            color: #fff;
            letter-spacing: -0.35px;
        }

        .contractor-page .contractor-hero p {
            margin: 0;
            color: #cbd5e1;
            font-size: 12.5px;
        }

        .contractor-page .contractor-hero-icon {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(145deg, #06b6d4, #7c3aed);
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #fff;
            font-size: 17px;
            box-shadow:
                0 10px 20px -6px rgba(124, 58, 237, 0.55),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        }

        /* BUTTONS */
        .contractor-page .btn-contractor-primary {
            color: #fff !important;
            background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
            border: 1px solid rgba(255, 255, 255, 0.28);
            border-radius: 13px;
            padding: 10px 20px;
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 800;
            box-shadow:
                0 10px 20px -6px rgba(37, 99, 235, 0.50),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
            transition: all 0.22s ease;
            cursor: pointer;
            text-decoration: none !important;
        }

        .contractor-page .btn-contractor-primary:hover {
            color: #fff !important;
            transform: translateY(-2px);
            box-shadow:
                0 14px 26px -6px rgba(124, 58, 237, 0.62),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
        }

        .contractor-page .btn-contractor-secondary {
            color: var(--ct-ink) !important;
            background: linear-gradient(145deg, #ffffff, #f8faff);
            border: 1px solid var(--ct-border);
            border-radius: 13px;
            padding: 10px 18px;
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 800;
            box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
            transition: all 0.22s ease;
            text-decoration: none !important;
        }

        .contractor-page .btn-contractor-secondary:hover {
            color: var(--ct-violet) !important;
            background: #eef2ff;
            border-color: #c7d2fe;
            transform: translateY(-1px);
        }

        /* FORM CARDS */
        .contractor-page .contractor-form-card {
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid rgba(255, 255, 255, 0.92);
            border-radius: 24px;
            overflow: hidden;
            box-shadow:
                0 16px 34px -12px rgba(30, 27, 75, 0.14),
                inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
            transition: box-shadow 0.24s ease;
        }

        .contractor-page .contractor-form-card:hover {
            box-shadow:
                0 20px 38px -12px rgba(30, 27, 75, 0.18),
                inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
        }

        .contractor-page .contractor-form-card .card-header {
            background: linear-gradient(110deg, #ffffff, #f8faff);
            border-bottom: 1px solid var(--ct-border) !important;
            padding: 18px 24px;
        }

        .contractor-page .contractor-section-heading {
            font-family: 'Manrope', sans-serif;
            display: flex;
            align-items: center;
            font-size: 16px;
            font-weight: 800;
            color: var(--ct-ink);
            margin: 0;
        }

        .contractor-page .contractor-section-icon {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            background: linear-gradient(145deg, #06b6d4, #7c3aed);
            border: 1px solid rgba(255, 255, 255, 0.45);
            color: #ffffff;
            font-size: 14px;
            box-shadow:
                0 8px 16px -6px rgba(124, 58, 237, 0.48),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        }

        .contractor-page .contractor-form-card .card-body {
            padding: 24px;
        }

        .contractor-page .contractor-form-card label {
            display: block;
            font-size: 11.5px;
            font-weight: 800;
            color: var(--ct-ink);
            margin-bottom: 7px;
        }

        .contractor-page .contractor-form-card .form-control {
            height: 43px;
            border: 1px solid var(--ct-border);
            border-radius: 12px;
            color: var(--ct-ink);
            font-size: 12.5px;
            font-weight: 600;
            background: #fff;
            box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
            transition: all 0.2s ease;
        }

        .contractor-page .contractor-form-card textarea.form-control {
            height: auto;
            min-height: 85px;
            padding-top: 10px;
            resize: vertical;
        }

        .contractor-page .contractor-form-card .form-control::placeholder {
            color: #94a3b8;
            font-weight: 500;
        }

        .contractor-page .contractor-form-card .form-control:hover {
            border-color: #c7d2fe;
        }

        .contractor-page .contractor-form-card .form-control:focus {
            border-color: var(--ct-violet);
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
            outline: none;
        }

        .contractor-page .contractor-form-card .form-group {
            margin-bottom: 20px;
        }

        .contractor-page .contractor-form-card .text-danger {
            color: #be185d !important;
            font-size: 11px;
            font-weight: 700;
            display: block;
            margin-top: 5px;
        }

        .contractor-page .contractor-required {
            color: var(--ct-magenta);
            font-weight: 800;
        }

        /* INFO STRIP */
        .contractor-page .contractor-info-strip {
            display: flex;
            align-items: flex-start;
            padding: 14px 16px;
            border-radius: 14px;
            background: linear-gradient(145deg, #ffffff, #f8faff);
            border: 1px solid var(--ct-border);
            border-left: 4px solid var(--ct-violet);
            color: var(--ct-muted);
            font-size: 12px;
            font-weight: 500;
            line-height: 1.6;
        }

        .contractor-page .contractor-info-strip i {
            color: var(--ct-violet);
            margin-right: 10px;
            margin-top: 2px;
            font-size: 14px;
        }

        /* ALERT */
        .contractor-page .alert {
            border-radius: 14px;
            background: #fce7f3;
            color: #be185d;
            border: 1px solid #fbcfe8;
            border-left: 4px solid var(--ct-magenta);
            box-shadow: 0 8px 20px -12px rgba(190, 24, 93, 0.25);
            font-size: 12.5px;
            font-weight: 600;
        }

        /* FOOTER ACTIONS */
        .contractor-page .contractor-form-actions {
            padding: 18px 22px;
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid rgba(255, 255, 255, 0.92);
            border-radius: 20px;
            box-shadow:
                0 14px 28px -12px rgba(30, 27, 75, 0.14),
                inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        }

        @media(max-width: 767px) {
            .contractor-page .contractor-hero {
                padding: 21px 18px;
                border-radius: 20px;
            }

            .contractor-page .contractor-hero h3 {
                font-size: 20px;
            }

            .contractor-page .contractor-form-card {
                border-radius: 20px;
            }

            .contractor-page .contractor-form-card .card-body {
                padding: 18px 16px;
            }

            .contractor-page .contractor-form-card .card-header {
                padding: 15px 18px;
            }

            .contractor-page .contractor-form-actions {
                padding: 15px;
                border-radius: 18px;
            }

            .contractor-page .contractor-form-actions .btn {
                width: 100%;
                margin-bottom: 8px;
            }

            .contractor-page .contractor-form-actions .mr-2 {
                margin-right: 0 !important;
            }
        }
    </style>

    <!-- PAGE HERO -->
    <div class="contractor-hero">
        <div class="contractor-hero-content d-flex justify-content-between align-items-center flex-wrap">

            <div class="d-flex align-items-center">
                <div class="contractor-hero-icon mr-3">
                    <i class="fas fa-user-plus"></i>
                </div>

                <div>
                    <span class="contractor-eyebrow">BUSINESS MANAGEMENT</span>
                    <h3>Add Contractor</h3>
                    <p>Register a new contractor and configure commission details</p>
                </div>
            </div>

            <a href="{{ route('contractors.index') }}"
               class="btn btn-contractor-secondary mt-3 mt-md-0">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to List
            </a>

        </div>
    </div>

    <!-- VALIDATION ERRORS -->
    @if($errors->any())
        <div class="alert alert-danger mb-4">
            <div class="font-weight-bold">
                <i class="fas fa-exclamation-circle mr-2"></i>
                Please correct the following errors:
            </div>

            <ul class="mb-0 mt-2 pl-4">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('contractors.store') }}" method="POST">
        @csrf

        <!-- CONTRACTOR INFORMATION -->
        <div class="card contractor-form-card mb-4">

            <div class="card-header">
                <h5 class="contractor-section-heading">
                    <span class="contractor-section-icon">
                        <i class="fas fa-id-card"></i>
                    </span>
                    Contractor Information
                </h5>
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-4 form-group">
                        <label>
                            Contractor Code <span class="contractor-required">*</span>
                        </label>

                        <input type="text"
                               name="contractor_code"
                               class="form-control"
                               value="{{ old('contractor_code') }}"
                               placeholder="Example: CON-001"
                               required>

                        @error('contractor_code')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-4 form-group">
                        <label>
                            Contractor Name <span class="contractor-required">*</span>
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name') }}"
                               placeholder="Enter contractor name"
                               required>

                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-4 form-group">
                        <label>Contact Person</label>

                        <input type="text"
                               name="contact_person"
                               class="form-control"
                               value="{{ old('contact_person') }}"
                               placeholder="Enter contact person">
                    </div>

                    <div class="col-md-4 form-group">
                        <label>Mobile Number</label>

                        <input type="text"
                               name="phone"
                               class="form-control"
                               value="{{ old('phone') }}"
                               maxlength="20"
                               placeholder="Enter mobile number">
                    </div>

                    <div class="col-md-4 form-group">
                        <label>Alternate Number</label>

                        <input type="text"
                               name="alternate_phone"
                               class="form-control"
                               value="{{ old('alternate_phone') }}"
                               maxlength="20"
                               placeholder="Alternate mobile number">
                    </div>

                    <div class="col-md-4 form-group">
                        <label>Email Address</label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email') }}"
                               placeholder="example@email.com">
                    </div>

                    <div class="col-md-6 form-group">
                        <label>GSTIN</label>

                        <input type="text"
                               name="gstin"
                               class="form-control text-uppercase"
                               value="{{ old('gstin') }}"
                               maxlength="15"
                               placeholder="Enter GSTIN">
                    </div>

                    <div class="col-md-6 form-group">
                        <label>PAN Number</label>

                        <input type="text"
                               name="pan"
                               class="form-control text-uppercase"
                               value="{{ old('pan') }}"
                               maxlength="10"
                               placeholder="Enter PAN">
                    </div>

                </div>
            </div>
        </div>

        <!-- ADDRESS DETAILS -->
        <div class="card contractor-form-card mb-4">

            <div class="card-header">
                <h5 class="contractor-section-heading">
                    <span class="contractor-section-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </span>
                    Address Details
                </h5>
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-12 form-group">
                        <label>Address</label>

                        <textarea name="address"
                                  class="form-control"
                                  rows="2"
                                  placeholder="Enter full address">{{ old('address') }}</textarea>
                    </div>

                    <div class="col-md-4 form-group">
                        <label>City</label>

                        <input type="text"
                               name="city"
                               class="form-control"
                               value="{{ old('city') }}"
                               placeholder="City">
                    </div>

                    <div class="col-md-4 form-group">
                        <label>State</label>

                        <input type="text"
                               name="state"
                               class="form-control"
                               value="{{ old('state') }}"
                               placeholder="State">
                    </div>

                    <div class="col-md-4 form-group">
                        <label>Pincode</label>

                        <input type="text"
                               name="pincode"
                               class="form-control"
                               value="{{ old('pincode') }}"
                               maxlength="10"
                               placeholder="Pincode">
                    </div>

                </div>
            </div>
        </div>

        <!-- COMMISSION CONFIGURATION -->
        <div class="card contractor-form-card mb-4">

            <div class="card-header">
                <h5 class="contractor-section-heading">
                    <span class="contractor-section-icon">
                        <i class="fas fa-percentage"></i>
                    </span>
                    Commission Configuration
                </h5>
            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-4 form-group">
                        <label>
                            Commission Type <span class="contractor-required">*</span>
                        </label>

                        <select name="commission_type"
                                id="commission_type"
                                class="form-control"
                                required>

                            <option value="percentage"
                                {{ old('commission_type', 'percentage') === 'percentage' ? 'selected' : '' }}>
                                Percentage (%)
                            </option>

                            <option value="fixed"
                                {{ old('commission_type') === 'fixed' ? 'selected' : '' }}>
                                Fixed Amount (₹)
                            </option>

                        </select>
                    </div>

                    <div class="col-md-4 form-group">
                        <label id="commission_rate_label">
                            Commission Rate (%) <span class="contractor-required">*</span>
                        </label>

                        <input type="number"
                               name="commission_rate"
                               id="commission_rate"
                               class="form-control"
                               value="{{ old('commission_rate', 0) }}"
                               min="0"
                               step="0.01"
                               required>

                        @error('commission_rate')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-4 form-group">
                        <label>Account Status</label>

                        <select name="is_active" class="form-control">
                            <option value="1"
                                {{ old('is_active', '1') == '1' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0"
                                {{ old('is_active') === '0' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <div class="col-md-12 form-group mb-3">
                        <label>Notes</label>

                        <textarea name="notes"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Additional information...">{{ old('notes') }}</textarea>
                    </div>

                    <div class="col-md-12">
                        <div class="contractor-info-strip">
                            <i class="fas fa-info-circle"></i>
                            <span>
                                Select Percentage for commission based on a percentage rate,
                                or Fixed Amount for a predefined commission amount.
                            </span>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- FORM ACTIONS -->
        <div class="contractor-form-actions d-flex justify-content-end align-items-center flex-wrap mb-4">

            <a href="{{ route('contractors.index') }}"
               class="btn btn-contractor-secondary mr-2">
                <i class="fas fa-times mr-1"></i>
                Cancel
            </a>

            <button type="submit" class="btn btn-contractor-primary">
                <i class="fas fa-save mr-2"></i>
                Save Contractor
            </button>

        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const type = document.getElementById('commission_type');
    const label = document.getElementById('commission_rate_label');

    function updateCommissionLabel() {
        if (!type || !label) {
            return;
        }

        label.innerHTML = type.value === 'percentage'
            ? 'Commission Rate (%) <span class="contractor-required">*</span>'
            : 'Commission Amount (₹) <span class="contractor-required">*</span>';
    }

    if (type) {
        type.addEventListener('change', updateCommissionLabel);
        updateCommissionLabel();
    }

});
</script>

@endsection
