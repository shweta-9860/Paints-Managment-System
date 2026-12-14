@extends('layouts.app')

@section('title', 'Edit Customer')
@section('page_title', 'Edit Customer')
@section('page_subtitle', 'Update customer contact, GST and credit details')

@section('content')

<style>
    .customer-edit-page {
        --ce-ink: #13112b;
        --ce-muted: #5c647d;
        --ce-cyan: #06b6d4;
        --ce-violet: #7c3aed;
        --ce-magenta: #ec4899;
        --ce-emerald: #10b981;
        --ce-cobalt: #2563eb;
        --ce-border: #dde4ff;
        color: var(--ce-ink);
        font-family: 'DM Sans', 'Manrope', sans-serif;
        padding: 8px 5px 30px;
    }

    .customer-edit-page * {
        box-sizing: border-box;
    }

    /* 3D TACTILE STUDIO HERO */
    .customer-edit-page .customer-edit-hero {
        position: relative;
        overflow: hidden;
        padding: 25px 28px;
        margin-bottom: 22px;
        border-radius: 24px;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
        color: #fff;
    }

    .customer-edit-page .customer-edit-hero:before {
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

    .customer-edit-page .customer-edit-hero:after {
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

    .customer-edit-page .customer-edit-hero-content {
        position: relative;
        z-index: 2;
    }

    .customer-edit-page .customer-edit-hero h4 {
        font-family: 'Manrope', sans-serif;
        margin: 0 0 6px;
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.35px;
        color: #fff;
    }

    .customer-edit-page .customer-edit-hero p {
        margin: 0;
        color: #cbd5e1;
        font-size: 12.5px;
    }

    .customer-edit-page .customer-edit-hero-icon {
        width: 54px;
        height: 54px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 17px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.35);
        font-size: 20px;
        color: #fff;
        box-shadow:
            0 12px 24px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    /* FORM CARDS */
    .customer-edit-page .customer-edit-card {
        position: relative;
        background: rgba(255, 255, 255, 0.94);
        border-radius: 24px;
        padding: 23px 24px;
        margin-bottom: 20px;
        border: 1px solid rgba(255, 255, 255, 0.92);
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        transition: box-shadow 0.24s ease;
    }

    .customer-edit-page .customer-edit-card:hover {
        box-shadow:
            0 20px 38px -12px rgba(30, 27, 75, 0.18),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
    }

    .customer-edit-page .customer-edit-card-header {
        display: flex;
        align-items: center;
        margin-bottom: 22px;
        padding-bottom: 15px;
        border-bottom: 1px solid #e0e7ff;
    }

    .customer-edit-page .customer-edit-card-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 13px;
        border-radius: 13px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        color: #ffffff;
        font-size: 15px;
        box-shadow:
            0 8px 16px -6px rgba(124, 58, 237, 0.48),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .customer-edit-page .customer-edit-card-header h5 {
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        font-size: 15.5px;
        margin: 0 0 3px;
        color: var(--ce-ink);
    }

    .customer-edit-page .customer-edit-card-header small {
        color: var(--ce-muted);
        font-size: 11px;
    }

    /* FORM FIELDS */
    .customer-edit-page .customer-edit-card label {
        display: block;
        font-weight: 800;
        font-size: 11.5px;
        color: var(--ce-ink);
        margin-bottom: 7px;
    }

    .customer-edit-page .customer-edit-card .form-control {
        border-radius: 12px;
        min-height: 43px;
        border: 1px solid var(--ce-border);
        background: #ffffff;
        color: var(--ce-ink);
        font-size: 12.5px;
        font-weight: 600;
        padding: 9px 13px;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
        transition: all 0.2s ease;
    }

    .customer-edit-page .customer-edit-card textarea.form-control {
        min-height: 95px;
        resize: vertical;
    }

    .customer-edit-page .customer-edit-card .form-control:hover {
        border-color: #c7d2fe;
    }

    .customer-edit-page .customer-edit-card .form-control:focus {
        border-color: var(--ce-violet);
        background: #fff;
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
        outline: none;
    }

    .customer-edit-page .customer-edit-card .form-control[readonly] {
        background: #f5f7ff;
        color: var(--ce-muted);
        font-weight: 700;
        border-color: #e0e7ff;
        cursor: not-allowed;
    }

    .customer-edit-page .customer-edit-card .form-text,
    .customer-edit-page .customer-edit-card small.text-muted {
        display: block;
        margin-top: 6px;
        color: var(--ce-muted) !important;
        font-size: 10.5px;
        font-weight: 500;
    }

    .customer-edit-page .customer-edit-card .form-control::placeholder {
        color: #94a3b8;
        font-weight: 500;
    }

    /* 3D TACTILE CLAY DISCOUNT FIELD */
    .customer-edit-page .discount-field {
        padding: 18px;
        border-radius: 18px;
        background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
        border: 1px solid rgba(255, 255, 255, 0.92);
        box-shadow:
            0 12px 24px -10px rgba(30, 27, 75, 0.12),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
    }

    .customer-edit-page .discount-field label {
        color: var(--ce-violet);
    }

    /* VALIDATION */
    .customer-edit-page .customer-edit-alert {
        border-radius: 14px;
        border: 1px solid #fbcfe8;
        border-left: 4px solid var(--ce-magenta);
        background: #fce7f3;
        color: #be185d;
        padding: 15px 18px;
        box-shadow: 0 8px 20px -12px rgba(190, 24, 93, 0.25);
        font-size: 12.5px;
    }

    /* ACTIONS */
    .customer-edit-page .customer-edit-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .customer-edit-page .customer-edit-actions .btn {
        border-radius: 13px;
        padding: 10px 20px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none !important;
        transition: all 0.22s ease;
    }

    .customer-edit-page .btn-studio {
        color: #fff !important;
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        border: 1px solid rgba(255, 255, 255, 0.28);
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
            inset 0 -2px 4px rgba(30, 27, 75, 0.25);
    }

    .customer-edit-page .btn-studio:hover {
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .customer-edit-page .btn-studio-light {
        color: var(--ce-ink) !important;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid var(--ce-border);
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    }

    .customer-edit-page .btn-studio-light:hover {
        color: var(--ce-violet) !important;
        background: #eef2ff;
        border-color: #c7d2fe;
        transform: translateY(-1px);
    }

    .customer-edit-page .btn-view-customer {
        color: var(--ce-violet) !important;
        background: #f5f7ff;
        border: 1px solid #ddd6fe;
        box-shadow: 0 5px 12px -4px rgba(124, 58, 237, 0.14);
    }

    .customer-edit-page .btn-view-customer:hover {
        color: #fff !important;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border-color: transparent;
        transform: translateY(-2px);
    }

    @media(max-width: 767px) {
        .customer-edit-page .customer-edit-hero {
            padding: 20px;
            border-radius: 20px;
        }

        .customer-edit-page .customer-edit-hero h4 {
            font-size: 19px;
        }

        .customer-edit-page .customer-edit-card {
            padding: 18px 16px;
            border-radius: 20px;
        }

        .customer-edit-page .customer-edit-actions {
            justify-content: stretch;
        }

        .customer-edit-page .customer-edit-actions .btn {
            flex: 1 1 100%;
        }
    }
</style>

<div class="container-fluid customer-edit-page">

    {{-- PAGE HERO --}}
    <div class="customer-edit-hero">
        <div class="customer-edit-hero-content">
            <div class="d-flex align-items-center">
                <div class="customer-edit-hero-icon mr-3">
                    <i class="fas fa-user-edit"></i>
                </div>

                <div>
                    <div style="font-size:10px;font-weight:800;letter-spacing:1.2px;color:#e0f7fa;margin-bottom:5px;">
                        CUSTOMER MANAGEMENT / UPDATE PROFILE
                    </div>
                    <h4>Edit Customer Details</h4>
                    <p>Update customer information, GST details, address and account settings</p>
                </div>
            </div>
        </div>
    </div>

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="alert alert-danger customer-edit-alert">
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

    <form action="{{ route('customers.update', $customer->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- CUSTOMER INFORMATION --}}
        <div class="customer-edit-card">

            <div class="customer-edit-card-header">
                <div class="customer-edit-card-icon">
                    <i class="fas fa-user"></i>
                </div>

                <div>
                    <h5>Customer Information</h5>
                    <small>Basic contact and customer classification details</small>
                </div>
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label>Customer Name *</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $customer->name) }}"
                           placeholder="Enter customer name"
                           required>
                </div>

                <div class="col-md-3 mb-3">
                    <label>Customer Type *</label>
                    <select name="customer_type" class="form-control" required>
                        <option value="Retail" {{ old('customer_type', $customer->customer_type) == 'Retail' ? 'selected' : '' }}>Retail</option>
                        <option value="Contractor" {{ old('customer_type', $customer->customer_type) == 'Contractor' ? 'selected' : '' }}>Contractor</option>
                        <option value="Dealer" {{ old('customer_type', $customer->customer_type) == 'Dealer' ? 'selected' : '' }}>Dealer</option>
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="1" {{ old('status', $customer->status ? '1' : '0') == '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('status', $customer->status ? '1' : '0') == '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Phone Number *</label>
                    <input type="text"
                           name="phone"
                           class="form-control"
                           value="{{ old('phone', $customer->phone) }}"
                           maxlength="10"
                           placeholder="Enter phone number"
                           required>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Alternate Phone</label>
                    <input type="text"
                           name="alternate_phone"
                           class="form-control"
                           value="{{ old('alternate_phone', $customer->alternate_phone) }}"
                           placeholder="Enter alternate phone">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Email Address</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email', $customer->email) }}"
                           placeholder="Enter email address">
                </div>

            </div>
        </div>

        {{-- GST INFORMATION --}}
        <div class="customer-edit-card">

            <div class="customer-edit-card-header">
                <div class="customer-edit-card-icon">
                    <i class="fas fa-file-invoice"></i>
                </div>

                <div>
                    <h5>GST Information</h5>
                    <small>GST registration and customer identification details</small>
                </div>
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label>GSTIN</label>
                    <input type="text"
                           name="gstin"
                           class="form-control text-uppercase"
                           value="{{ old('gstin', $customer->gstin) }}"
                           maxlength="15"
                           placeholder="Enter GSTIN">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Customer Code</label>
                    <input type="text"
                           class="form-control"
                           value="{{ $customer->customer_code }}"
                           readonly>
                    <small class="text-muted">Customer code cannot be changed</small>
                </div>

            </div>
        </div>

        {{-- ADDRESS DETAILS --}}
        <div class="customer-edit-card">

            <div class="customer-edit-card-header">
                <div class="customer-edit-card-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>

                <div>
                    <h5>Address Details</h5>
                    <small>Customer billing and communication address</small>
                </div>
            </div>

            <div class="row">

                <div class="col-md-12 mb-3">
                    <label>Full Address</label>
                    <textarea name="address"
                              class="form-control"
                              placeholder="Enter complete address">{{ old('address', $customer->address) }}</textarea>
                </div>

                <div class="col-md-4 mb-3">
                    <label>City</label>
                    <input type="text"
                           name="city"
                           class="form-control"
                           value="{{ old('city', $customer->city) }}"
                           placeholder="Enter city">
                </div>

                <div class="col-md-4 mb-3">
                    <label>State</label>
                    <input type="text"
                           name="state"
                           class="form-control"
                           value="{{ old('state', $customer->state) }}"
                           placeholder="Enter state">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Pincode</label>
                    <input type="text"
                           name="pincode"
                           class="form-control"
                           value="{{ old('pincode', $customer->pincode) }}"
                           maxlength="10"
                           placeholder="Enter pincode">
                </div>

            </div>
        </div>

        {{-- CREDIT DETAILS --}}
        <div class="customer-edit-card">

            <div class="customer-edit-card-header">
                <div class="customer-edit-card-icon">
                    <i class="fas fa-wallet"></i>
                </div>

                <div>
                    <h5>Credit & Account Details</h5>
                    <small>Customer credit limit, opening balance and account notes</small>
                </div>
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label>Credit Limit (₹)</label>
                    <input type="number"
                           name="credit_limit"
                           class="form-control"
                           value="{{ old('credit_limit', $customer->credit_limit) }}"
                           min="0"
                           step="0.01"
                           placeholder="0.00">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Opening Balance (₹)</label>
                    <input type="number"
                           name="opening_balance"
                           class="form-control"
                           value="{{ old('opening_balance', $customer->opening_balance) }}"
                           step="0.01"
                           placeholder="0.00">
                </div>

                <div class="col-md-12 mb-3">
                    <label>Notes</label>
                    <textarea name="notes"
                              class="form-control"
                              placeholder="Enter additional customer notes">{{ old('notes', $customer->notes) }}</textarea>
                </div>

            </div>
        </div>

        {{-- DEFAULT DISCOUNT --}}
        <div class="customer-edit-card">

            <div class="customer-edit-card-header">
                <div class="customer-edit-card-icon">
                    <i class="fas fa-percent"></i>
                </div>

                <div>
                    <h5>Default Discount</h5>
                    <small>Set the default discount applicable to this customer</small>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-2">
                    <div class="discount-field">
                        <label for="discount_percentage">
                            Default Discount (%)
                        </label>

                        <input type="number"
                               name="discount_percentage"
                               id="discount_percentage"
                               class="form-control"
                               min="0"
                               max="100"
                               step="0.01"
                               value="{{ old('discount_percentage', $customer->discount_percentage ?? 0) }}"
                               placeholder="0.00">

                        <small class="text-muted">
                            Default discount applicable to this customer
                        </small>
                    </div>
                </div>
            </div>

        </div>

        {{-- ACTIONS --}}
        <div class="customer-edit-card">
            <div class="customer-edit-actions">

                <a href="{{ route('customers.index') }}"
                   class="btn btn-studio-light">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Back
                </a>

                <a href="{{ route('customers.show', $customer->id) }}"
                   class="btn btn-view-customer">
                    <i class="fas fa-eye mr-1"></i>
                    View Customer
                </a>

                <button type="submit" class="btn btn-studio">
                    <i class="fas fa-save mr-1"></i>
                    Update Customer
                </button>

            </div>
        </div>

    </form>

</div>

@endsection