@extends('layouts.app')

@section('title', 'Add Customer')
@section('page_title', 'Add Customer')
@section('page_subtitle', 'Register a new customer with contact, GST and credit details')

@push('styles')
<style>
.customer-create-page {
    --cc-ink: #13112b;
    --cc-muted: #5c647d;
    --cc-cyan: #06b6d4;
    --cc-violet: #7c3aed;
    --cc-magenta: #ec4899;
    --cc-emerald: #10b981;
    --cc-cobalt: #2563eb;
    --cc-border: #dde4ff;

    color: var(--cc-ink);
    font-family: 'DM Sans', 'Manrope', sans-serif;
    padding: 8px 5px 30px;
}

.customer-create-page * {
    box-sizing: border-box;
}

/* 3D TACTILE STUDIO HERO */
.customer-create-page .customer-create-hero {
    position: relative;
    overflow: hidden;
    padding: 25px 28px;
    margin-bottom: 23px;
    border-radius: 24px;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    color: #fff;
}

.customer-create-page .customer-create-hero:before {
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

.customer-create-page .customer-create-hero:after {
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

.customer-create-page .customer-create-hero-content {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    gap: 16px;
}

.customer-create-page .customer-create-hero-icon {
    width: 54px;
    height: 54px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 17px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.35);
    box-shadow:
        0 12px 24px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    font-size: 20px;
    color: #fff;
}

.customer-create-page .customer-create-hero h3 {
    font-family: 'Manrope', sans-serif;
    font-size: 22px;
    font-weight: 800;
    letter-spacing: -0.35px;
    margin: 0 0 5px;
    color: #fff;
}

.customer-create-page .customer-create-hero p {
    margin: 0;
    font-size: 12.5px;
    color: #cbd5e1;
}

/* FORM CARDS */
.customer-create-page .customer-form-card {
    position: relative;
    background: rgba(255, 255, 255, 0.94);
    border-radius: 24px;
    padding: 23px 24px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    margin-bottom: 20px;
    transition: box-shadow 0.24s ease;
}

.customer-create-page .customer-form-card:hover {
    box-shadow:
        0 20px 38px -12px rgba(30, 27, 75, 0.18),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
}

.customer-create-page .customer-form-card-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-bottom: 15px;
    margin-bottom: 20px;
    border-bottom: 1px solid #e0e7ff;
}

.customer-create-page .customer-section-icon {
    width: 40px;
    height: 40px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 13px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #ffffff;
    font-size: 15px;
    box-shadow:
        0 8px 16px -6px rgba(124, 58, 237, 0.48),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.customer-create-page .customer-form-card h5 {
    font-family: 'Manrope', sans-serif;
    font-weight: 800;
    font-size: 15.5px;
    color: var(--cc-ink);
    margin: 0;
}

.customer-create-page .customer-form-card .section-subtitle {
    color: var(--cc-muted);
    font-size: 11px;
    margin-top: 3px;
}

/* FORM FIELDS */
.customer-create-page .customer-form-card label {
    display: block;
    font-weight: 800;
    font-size: 11.5px;
    color: var(--cc-ink);
    margin-bottom: 7px;
}

.customer-create-page .customer-form-card label .required {
    color: var(--cc-magenta);
}

.customer-create-page .customer-form-card .form-control {
    width: 100%;
    min-height: 43px;
    border-radius: 12px;
    border: 1px solid var(--cc-border);
    background: #fff;
    color: var(--cc-ink);
    font-size: 12.5px;
    font-weight: 600;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: all 0.2s ease;
}

.customer-create-page .customer-form-card .form-control::placeholder {
    color: #94a3b8;
    font-size: 11.5px;
    font-weight: 500;
}

.customer-create-page .customer-form-card .form-control:hover {
    border-color: #c7d2fe;
}

.customer-create-page .customer-form-card .form-control:focus {
    border-color: var(--cc-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    outline: none;
}

.customer-create-page .customer-form-card textarea.form-control {
    min-height: 92px;
    padding-top: 10px;
    resize: vertical;
}

.customer-create-page .customer-form-card select.form-control {
    cursor: pointer;
}

.customer-create-page .customer-form-card .form-text,
.customer-create-page .customer-form-card small {
    display: block;
    margin-top: 6px;
    color: var(--cc-muted);
    font-size: 10.5px;
    font-weight: 500;
}

.customer-create-page .customer-form-card .form-control:disabled {
    background: #f5f7ff;
    color: var(--cc-muted);
    font-weight: 700;
    border-color: #e0e7ff;
}

/* ACTIONS */
.customer-create-page .customer-form-actions {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 11px;
    flex-wrap: wrap;
}

.customer-create-page .customer-form-actions .btn {
    min-height: 42px;
    border-radius: 13px;
    padding: 10px 20px;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none !important;
    transition: all 0.22s ease;
}

.customer-create-page .btn-studio {
    color: #fff !important;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    border: 1px solid rgba(255, 255, 255, 0.28);
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
        inset 0 -2px 4px rgba(30, 27, 75, 0.25);
}

.customer-create-page .btn-studio:hover {
    color: #fff !important;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.customer-create-page .btn-studio-outline {
    color: var(--cc-ink) !important;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    border: 1px solid var(--cc-border);
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
}

.customer-create-page .btn-studio-outline:hover {
    background: #eef2ff;
    color: var(--cc-violet) !important;
    border-color: #c7d2fe;
    transform: translateY(-1px);
}

/* VALIDATION */
.customer-create-page .customer-error-alert {
    border: 1px solid #fbcfe8;
    border-left: 4px solid var(--cc-magenta);
    border-radius: 14px;
    background: #fce7f3;
    color: #be185d;
    padding: 15px 18px;
    margin-bottom: 18px;
    font-size: 12.5px;
}

.customer-create-page .customer-error-alert strong {
    font-weight: 800;
}

.customer-create-page .customer-error-alert ul {
    padding-left: 20px;
    margin-bottom: 0;
    margin-top: 7px;
}

.customer-create-page .customer-error-alert li {
    margin-bottom: 3px;
}

/* RESPONSIVE */
@media(max-width: 768px) {
    .customer-create-page .customer-create-hero {
        padding: 20px;
        border-radius: 20px;
    }

    .customer-create-page .customer-form-card {
        padding: 18px;
        border-radius: 20px;
    }

    .customer-create-page .customer-create-hero h3 {
        font-size: 19px;
    }
}

@media(max-width: 576px) {
    .customer-create-page .customer-form-actions {
        justify-content: stretch;
    }

    .customer-create-page .customer-form-actions .btn {
        flex: 1;
        min-width: 110px;
    }
}
</style>
@endpush

@section('content')

<div class="customer-create-page">

    {{-- HERO --}}
    <div class="customer-create-hero">
        <div class="customer-create-hero-content">
            <div class="customer-create-hero-icon">
                <i class="fas fa-user-plus"></i>
            </div>

            <div>
                <div style="font-size:10px;font-weight:800;letter-spacing:1.2px;color:#e0f7fa;margin-bottom:5px;">
                    CUSTOMER MANAGEMENT / NEW PROFILE
                </div>
                <h3>Add New Customer</h3>
                <p>Register customer profile, contact information, GST and credit details</p>
            </div>
        </div>
    </div>

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="customer-error-alert">
            <strong>
                <i class="fas fa-exclamation-circle mr-1"></i>
                Please correct the following errors:
            </strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('customers.store') }}" method="POST">
        @csrf

        {{-- CUSTOMER DETAILS --}}
        <div class="customer-form-card">

            <div class="customer-form-card-header">
                <div class="customer-section-icon">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <h5>Customer Information</h5>
                    <div class="section-subtitle">Basic customer profile and contact details</div>
                </div>
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label>Customer Name <span class="required">*</span></label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name') }}"
                           placeholder="Enter customer full name"
                           required>
                </div>

                <div class="col-md-3 mb-3">
                    <label>Customer Type <span class="required">*</span></label>
                    <select name="customer_type" class="form-control" required>
                        <option value="Retail" {{ old('customer_type','Retail') == 'Retail' ? 'selected' : '' }}>Retail</option>
                        <option value="Contractor" {{ old('customer_type') == 'Contractor' ? 'selected' : '' }}>Contractor</option>
                        <option value="Dealer" {{ old('customer_type') == 'Dealer' ? 'selected' : '' }}>Dealer</option>
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="1" {{ old('status','1') == '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Phone Number <span class="required">*</span></label>
                    <input type="text"
                           name="phone"
                           class="form-control"
                           value="{{ old('phone') }}"
                           placeholder="10 digit mobile number"
                           maxlength="10"
                           required>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Alternate Phone</label>
                    <input type="text"
                           name="alternate_phone"
                           class="form-control"
                           value="{{ old('alternate_phone') }}"
                           placeholder="Alternate contact">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Email Address</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           placeholder="customer@example.com">
                </div>

            </div>
        </div>

        {{-- GST DETAILS --}}
        <div class="customer-form-card">

            <div class="customer-form-card-header">
                <div class="customer-section-icon">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <div>
                    <h5>GST Information</h5>
                    <div class="section-subtitle">GST registration and customer identification details</div>
                </div>
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label>GSTIN</label>
                    <input type="text"
                           name="gstin"
                           class="form-control text-uppercase"
                           value="{{ old('gstin') }}"
                           maxlength="15"
                           placeholder="Enter 15 digit GSTIN">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Customer Code</label>
                    <input type="text"
                           class="form-control"
                           value="Auto Generated"
                           disabled>
                    <small>Automatically generated after registration.</small>
                </div>

            </div>
        </div>

        {{-- ADDRESS --}}
        <div class="customer-form-card">

            <div class="customer-form-card-header">
                <div class="customer-section-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div>
                    <h5>Address Details</h5>
                    <div class="section-subtitle">Customer billing and contact address</div>
                </div>
            </div>

            <div class="row">

                <div class="col-md-12 mb-3">
                    <label>Full Address</label>
                    <textarea name="address"
                              class="form-control"
                              placeholder="House number, street, area">{{ old('address') }}</textarea>
                </div>

                <div class="col-md-4 mb-3">
                    <label>City</label>
                    <input type="text"
                           name="city"
                           class="form-control"
                           value="{{ old('city') }}"
                           placeholder="City">
                </div>

                <div class="col-md-4 mb-3">
                    <label>State</label>
                    <input type="text"
                           name="state"
                           class="form-control"
                           value="{{ old('state','Maharashtra') }}">
                </div>

                <div class="col-md-4 mb-3">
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

        {{-- CREDIT DETAILS --}}
        <div class="customer-form-card">

            <div class="customer-form-card-header">
                <div class="customer-section-icon">
                    <i class="fas fa-wallet"></i>
                </div>
                <div>
                    <h5>Credit & Account Details</h5>
                    <div class="section-subtitle">Customer credit limit, opening balance and notes</div>
                </div>
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label>Credit Limit (₹)</label>
                    <input type="number"
                           name="credit_limit"
                           class="form-control"
                           value="{{ old('credit_limit',0) }}"
                           min="0"
                           step="0.01">
                    <small>Maximum outstanding amount allowed.</small>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Opening Balance (₹)</label>
                    <input type="number"
                           name="opening_balance"
                           class="form-control"
                           value="{{ old('opening_balance',0) }}"
                           step="0.01">
                    <small>Existing customer balance at setup.</small>
                </div>

                <div class="col-md-12 mb-3">
                    <label>Notes</label>
                    <textarea name="notes"
                              class="form-control"
                              placeholder="Additional customer notes">{{ old('notes') }}</textarea>
                </div>

            </div>
        </div>

        {{-- ACTIONS --}}
        <div class="customer-form-card">
            <div class="customer-form-actions">

                <a href="{{ route('customers.index') }}" class="btn btn-studio-outline">
                    <i class="fas fa-arrow-left mr-1"></i> Back
                </a>

                <button type="reset" class="btn btn-studio-outline">
                    <i class="fas fa-undo mr-1"></i> Reset
                </button>

                <button type="submit" class="btn btn-studio">
                    <i class="fas fa-save mr-1"></i> Save Customer
                </button>

            </div>
        </div>

    </form>

</div>

@endsection