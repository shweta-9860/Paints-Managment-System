
@extends('layouts.app')

@section('title', 'Add Supplier')
@section('page_title', 'Add Supplier')
@section('page_subtitle', 'Create a new supplier profile with contact and billing details')

@section('content')

<div class="container-fluid py-4 supplier-create-page">

<style>
.supplier-create-page {
    --sf-ink: #13112b;
    --sf-muted: #5c647d;
    --sf-cyan: #06b6d4;
    --sf-violet: #7c3aed;
    --sf-magenta: #ec4899;
    --sf-emerald: #10b981;
    --sf-cobalt: #2563eb;
    --sf-border: #dde4ff;
    color: var(--sf-ink);
    font-family: 'DM Sans', 'Manrope', sans-serif;
}

.supplier-create-page * {
    box-sizing: border-box;
}

/* HERO */
.supplier-create-page .sf-hero {
    position: relative;
    overflow: hidden;
    padding: 28px 30px;
    border-radius: 24px;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255,255,255,.14);
    box-shadow: 0 20px 38px -12px rgba(19,17,43,.34),
                inset 0 1.5px 1px rgba(255,255,255,.22);
    color: #fff;
}

.supplier-create-page .sf-hero:before {
    content: "";
    position: absolute;
    width: 240px;
    height: 240px;
    right: 115px;
    top: -120px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(6,182,212,.28), transparent 70%);
    pointer-events: none;
}

.supplier-create-page .sf-hero:after {
    content: "";
    position: absolute;
    width: 200px;
    height: 200px;
    right: -35px;
    bottom: -100px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(236,72,153,.25), transparent 70%);
    pointer-events: none;
}

.supplier-create-page .sf-hero-content {
    position: relative;
    z-index: 2;
}

.supplier-create-page .sf-breadcrumb {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #e0f7fa;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
    margin-bottom: 10px;
}

.supplier-create-page .sf-hero h2 {
    font-family: 'Manrope', sans-serif;
    font-size: 25px;
    font-weight: 800;
    letter-spacing: -.35px;
    margin: 0 0 8px;
    color: #fff;
}

.supplier-create-page .sf-hero p {
    color: #cbd5e1;
    margin: 0;
    font-size: 12.5px;
}

.supplier-create-page .sf-hero-icon {
    width: 44px;
    height: 44px;
    display: inline-grid;
    place-items: center;
    border-radius: 14px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255,255,255,.35);
    color: #fff;
    font-size: 17px;
    margin-right: 10px;
    box-shadow: 0 10px 20px -6px rgba(124,58,237,.55),
                inset 0 1.5px 1px rgba(255,255,255,.65);
}

/* BUTTONS */
.supplier-create-page .sf-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 18px;
    min-height: 43px;
    border-radius: 13px;
    border: 1px solid transparent;
    font-size: 12.5px;
    font-weight: 800;
    text-decoration: none !important;
    cursor: pointer;
    transition: all .22s ease;
}

.supplier-create-page .sf-btn-secondary {
    background: linear-gradient(145deg, #fff, #f8faff);
    color: var(--sf-ink) !important;
    border-color: var(--sf-border);
    box-shadow: 0 5px 12px -4px rgba(30,27,75,.10);
}

.supplier-create-page .sf-btn-secondary:hover {
    background: #eef2ff;
    color: var(--sf-violet) !important;
    border-color: #c7d2fe;
    transform: translateY(-1px);
}

.supplier-create-page .sf-btn-primary {
    color: #fff !important;
    border-color: rgba(255,255,255,.28);
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    box-shadow: 0 10px 20px -6px rgba(37,99,235,.50),
                inset 0 1.5px 1px rgba(255,255,255,.45);
}

.supplier-create-page .sf-btn-primary:hover {
    color: #fff !important;
    transform: translateY(-2px);
    box-shadow: 0 14px 26px -6px rgba(124,58,237,.62),
                inset 0 1.5px 1px rgba(255,255,255,.6);
}

.supplier-create-page .sf-btn:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(124,58,237,.14);
}

.supplier-create-page .sf-btn:disabled {
    opacity: .65;
    cursor: not-allowed;
}

/* MAIN CARD */
.supplier-create-page .sf-main-card {
    background: rgba(255,255,255,.94);
    border: 1px solid rgba(255,255,255,.92);
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 16px 34px -12px rgba(30,27,75,.14),
                inset 0 2px 1.5px rgba(255,255,255,.9);
    transition: box-shadow .24s ease;
}

.supplier-create-page .sf-main-card:hover {
    box-shadow: 0 20px 38px -12px rgba(30,27,75,.18),
                inset 0 2px 1.5px rgba(255,255,255,.95);
}

.supplier-create-page .sf-card-header {
    padding: 21px 25px;
    background: linear-gradient(145deg, #fff, #f8faff);
    border-bottom: 1px solid #e0e7ff;
}

.supplier-create-page .sf-card-header h5 {
    font-family: 'Manrope', sans-serif;
    font-weight: 800;
    margin: 0 0 5px;
    font-size: 16.5px;
    color: var(--sf-ink);
}

.supplier-create-page .sf-card-header h5 i {
    color: var(--sf-violet);
}

.supplier-create-page .sf-card-header p {
    color: var(--sf-muted);
    font-size: 12px;
    margin: 0;
}

/* SECTIONS */
.supplier-create-page .sf-section {
    padding: 24px 25px;
    border-bottom: 1px solid #e0e7ff;
}

.supplier-create-page .sf-section:last-of-type {
    border-bottom: 0;
}

.supplier-create-page .sf-section-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
}

.supplier-create-page .sf-section-icon {
    width: 40px;
    height: 40px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 13px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255,255,255,.45);
    color: #fff;
    font-size: 15px;
    box-shadow: 0 8px 16px -6px rgba(124,58,237,.48),
                inset 0 1.5px 1px rgba(255,255,255,.65);
}

.supplier-create-page .sf-section-heading h6 {
    font-family: 'Manrope', sans-serif;
    font-size: 14.5px;
    font-weight: 800;
    margin: 0;
    color: var(--sf-ink);
}

.supplier-create-page .sf-section-heading small {
    display: block;
    color: var(--sf-muted);
    font-size: 11px;
    margin-top: 3px;
}

/* FORM FIELDS */
.supplier-create-page .sf-label {
    display: block;
    color: var(--sf-ink);
    font-size: 11.5px;
    font-weight: 800;
    margin-bottom: 7px;
}

.supplier-create-page .sf-required {
    color: var(--sf-magenta);
}

.supplier-create-page .sf-input {
    width: 100%;
    min-height: 43px;
    padding: 10px 13px;
    border: 1px solid var(--sf-border);
    border-radius: 12px;
    outline: none;
    background: #fff;
    color: var(--sf-ink);
    font-size: 12.5px;
    font-weight: 600;
    transition: all .2s ease;
    box-shadow: inset 0 2px 4px rgba(30,27,75,.03);
}

.supplier-create-page .sf-input:hover {
    border-color: #c7d2fe;
}

.supplier-create-page .sf-input:focus {
    border-color: var(--sf-violet);
    background: #fff;
    box-shadow: 0 0 0 3px rgba(124,58,237,.14);
}

.supplier-create-page .sf-input.is-invalid {
    border-color: var(--sf-magenta);
    box-shadow: 0 0 0 3px rgba(236,72,153,.12);
}

.supplier-create-page .sf-input.is-invalid:focus {
    box-shadow: 0 0 0 3px rgba(236,72,153,.16);
}

.supplier-create-page .sf-input::placeholder {
    color: #94a3b8;
    font-weight: 500;
}

.supplier-create-page .sf-input option {
    color: var(--sf-ink);
}

.supplier-create-page textarea.sf-input {
    min-height: 85px;
    resize: vertical;
}

.supplier-create-page .sf-help {
    font-size: 10.5px;
    font-weight: 500;
    color: var(--sf-muted);
    margin-top: 6px;
}

.supplier-create-page .sf-field-error {
    font-size: 11px;
    color: #be185d;
    margin-top: 6px;
    font-weight: 700;
}

/* FOOTER */
.supplier-create-page .sf-footer {
    padding: 20px 25px;
    background: linear-gradient(145deg, #fff, #f8faff);
    border-top: 1px solid #e0e7ff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.supplier-create-page .sf-footer-note {
    color: var(--sf-muted);
    font-size: 12px;
    font-weight: 600;
}

.supplier-create-page .sf-footer-note i {
    color: var(--sf-violet);
}

.supplier-create-page .sf-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

/* ALERT */
.supplier-create-page .sf-alert {
    border: 1px solid #fbcfe8;
    border-left: 4px solid var(--sf-magenta);
    border-radius: 14px;
    background: #fce7f3;
    color: #be185d;
    box-shadow: 0 8px 20px -12px rgba(190,24,93,.25);
}

.supplier-create-page .sf-alert ul {
    padding-left: 20px;
}

/* RESPONSIVE */
@media(max-width: 767px) {
    .supplier-create-page .sf-hero {
        padding: 22px 18px;
        border-radius: 20px;
    }

    .supplier-create-page .sf-hero h2 {
        font-size: 22px;
    }

    .supplier-create-page .sf-main-card {
        border-radius: 20px;
    }

    .supplier-create-page .sf-section {
        padding: 20px 16px;
    }

    .supplier-create-page .sf-card-header,
    .supplier-create-page .sf-footer {
        padding: 18px 16px;
    }

    .supplier-create-page .sf-footer {
        align-items: stretch;
    }

    .supplier-create-page .sf-actions {
        width: 100%;
    }

    .supplier-create-page .sf-actions .sf-btn {
        flex: 1;
    }
}
</style>

{{-- HERO --}}
<div class="sf-hero mb-4">
    <div class="sf-hero-content">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <div class="sf-breadcrumb">
                    <i class="fas fa-truck"></i>
                    PURCHASES & PROCUREMENT
                </div>

                <h2>
                    <span class="sf-hero-icon">
                        <i class="fas fa-user-plus"></i>
                    </span>
                    Add Supplier
                </h2>

                <p>
                    Create a new supplier profile with contact and billing details.
                </p>
            </div>

            <div class="mt-3 mt-md-0">
                <a href="{{ route('suppliers.index') }}" class="sf-btn sf-btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Back to Suppliers
                </a>
            </div>
        </div>
    </div>
</div>

{{-- VALIDATION --}}
@if($errors->any())
    <div class="alert alert-danger sf-alert mb-4">
        <div class="font-weight-bold mb-2">
            <i class="fas fa-exclamation-circle mr-2"></i>
            Please correct the following errors:
        </div>

        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- MAIN FORM --}}
<form action="{{ route('suppliers.store') }}"
      method="POST"
      class="sf-main-card">

    @csrf

    {{-- FORM HEADER --}}
    <div class="sf-card-header">
        <h5>
            <i class="fas fa-file-circle-plus mr-2"></i>
            Supplier Information
        </h5>

        <p>Complete all required fields to register a supplier.</p>
    </div>

    {{-- BASIC DETAILS --}}
    <div class="sf-section">
        <div class="sf-section-heading">
            <div class="sf-section-icon">
                <i class="fas fa-building"></i>
            </div>

            <div>
                <h6>Basic Details</h6>
                <small>Supplier identity and status</small>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="sf-label">
                    Supplier Code <span class="sf-required">*</span>
                </label>

                <input type="text"
                       name="supplier_code"
                       value="{{ old('supplier_code') }}"
                       class="sf-input @error('supplier_code') is-invalid @enderror"
                       required
                       maxlength="50"
                       placeholder="SUP-001">

                @error('supplier_code')
                    <div class="sf-field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-8 mb-3">
                <label class="sf-label">
                    Supplier Name <span class="sf-required">*</span>
                </label>

                <input type="text"
                       name="supplier_name"
                       value="{{ old('supplier_name') }}"
                       class="sf-input @error('supplier_name') is-invalid @enderror"
                       required
                       maxlength="255"
                       placeholder="Enter supplier / company name">

                @error('supplier_name')
                    <div class="sf-field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="sf-label">Contact Person</label>

                <input type="text"
                       name="contact_person"
                       value="{{ old('contact_person') }}"
                       class="sf-input"
                       placeholder="Contact person name">
            </div>

            <div class="col-md-6 mb-3">
                <label class="sf-label">
                    Supplier Status <span class="sf-required">*</span>
                </label>

                <select name="is_active" class="sf-input" required>
                    <option value="1" {{ old('is_active','1') == '1' ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>
                        Inactive
                    </option>
                </select>
            </div>
        </div>
    </div>

    {{-- CONTACT DETAILS --}}
    <div class="sf-section">
        <div class="sf-section-heading">
            <div class="sf-section-icon">
                <i class="fas fa-address-card"></i>
            </div>

            <div>
                <h6>Contact Details</h6>
                <small>Phone and communication information</small>
            </div>
        </div>

        <div class="row">
            {{-- MOBILE NUMBER --}}
            <div class="col-md-4 mb-3">
                <label class="sf-label">Mobile Number</label>

                <input type="tel"
                       name="phone"
                       value="{{ old('phone') }}"
                       class="sf-input @error('phone') is-invalid @enderror"
                       maxlength="10"
                       minlength="10"
                       pattern="[6-9][0-9]{9}"
                       inputmode="numeric"
                       placeholder="Enter 10 digit mobile number">

                <div class="sf-help">
                    Enter a valid 10-digit Indian mobile number.
                </div>

                @error('phone')
                    <div class="sf-field-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- ALTERNATE PHONE --}}
            <div class="col-md-4 mb-3">
                <label class="sf-label">Alternate Phone</label>

                <input type="tel"
                       name="alternate_phone"
                       value="{{ old('alternate_phone') }}"
                       class="sf-input @error('alternate_phone') is-invalid @enderror"
                       maxlength="10"
                       minlength="10"
                       pattern="[6-9][0-9]{9}"
                       inputmode="numeric"
                       placeholder="Enter alternate number">

                <div class="sf-help">
                    Enter a valid 10-digit Indian mobile number.
                </div>

                @error('alternate_phone')
                    <div class="sf-field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="sf-label">Email Address</label>

                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       class="sf-input @error('email') is-invalid @enderror"
                       placeholder="supplier@example.com">

                @error('email')
                    <div class="sf-field-error">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    {{-- TAX & ADDRESS --}}
    <div class="sf-section">
        <div class="sf-section-heading">
            <div class="sf-section-icon">
                <i class="fas fa-file-invoice"></i>
            </div>

            <div>
                <h6>Tax & Address</h6>
                <small>GST details and supplier location</small>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="sf-label">GSTIN</label>

                <input type="text"
                       name="gstin"
                       value="{{ old('gstin') }}"
                       class="sf-input text-uppercase @error('gstin') is-invalid @enderror"
                       maxlength="15"
                       placeholder="15 character GSTIN">

                <div class="sf-help">
                    GSTIN must contain exactly 15 characters when entered.
                </div>

                @error('gstin')
                    <div class="sf-field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="sf-label">PAN</label>

                <input type="text"
                       name="pan"
                       value="{{ old('pan') }}"
                       class="sf-input text-uppercase @error('pan') is-invalid @enderror"
                       maxlength="10"
                       placeholder="10 character PAN">

                @error('pan')
                    <div class="sf-field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 mb-3">
                <label class="sf-label">Address</label>

                <textarea name="address"
                          rows="2"
                          class="sf-input"
                          placeholder="Street, building, area">{{ old('address') }}</textarea>
            </div>

            <div class="col-md-4 mb-3">
                <label class="sf-label">City</label>

                <input type="text"
                       name="city"
                       value="{{ old('city') }}"
                       class="sf-input"
                       placeholder="City">
            </div>

            <div class="col-md-4 mb-3">
                <label class="sf-label">State</label>

                <input type="text"
                       name="state"
                       value="{{ old('state') }}"
                       class="sf-input"
                       placeholder="State">
            </div>

            <div class="col-md-4 mb-3">
                <label class="sf-label">Pincode</label>

                <input type="text"
                       name="pincode"
                       value="{{ old('pincode') }}"
                       class="sf-input"
                       maxlength="10"
                       placeholder="Pincode">
            </div>
        </div>
    </div>

    {{-- PAYMENT --}}
    <div class="sf-section">
        <div class="sf-section-heading">
            <div class="sf-section-icon">
                <i class="fas fa-wallet"></i>
            </div>

            <div>
                <h6>Payment & Opening Balance</h6>
                <small>Credit terms and starting balance</small>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="sf-label">
                    Payment Terms (Days) <span class="sf-required">*</span>
                </label>

                <input type="number"
                       name="payment_terms_days"
                       value="{{ old('payment_terms_days',0) }}"
                       class="sf-input @error('payment_terms_days') is-invalid @enderror"
                       min="0"
                       max="365"
                       required>

                <div class="sf-help">
                    Credit period allowed by supplier.
                </div>

                @error('payment_terms_days')
                    <div class="sf-field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="sf-label">
                    Opening Balance <span class="sf-required">*</span>
                </label>

                <input type="number"
                       step="0.01"
                       min="0"
                       name="opening_balance"
                       value="{{ old('opening_balance',0) }}"
                       class="sf-input @error('opening_balance') is-invalid @enderror"
                       required>

                @error('opening_balance')
                    <div class="sf-field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="sf-label">
                    Balance Type <span class="sf-required">*</span>
                </label>

                <select name="opening_balance_type"
                        class="sf-input @error('opening_balance_type') is-invalid @enderror"
                        required>

                    <option value="payable"
                        {{ old('opening_balance_type','payable') == 'payable' ? 'selected' : '' }}>
                        Payable (We owe supplier)
                    </option>

                    <option value="advance"
                        {{ old('opening_balance_type') == 'advance' ? 'selected' : '' }}>
                        Advance (Supplier owes us)
                    </option>
                </select>

                @error('opening_balance_type')
                    <div class="sf-field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 mb-2">
                <label class="sf-label">Notes</label>

                <textarea name="notes"
                          rows="2"
                          class="sf-input"
                          placeholder="Additional notes">{{ old('notes') }}</textarea>
            </div>
        </div>
    </div>

    {{-- FOOTER --}}
    <div class="sf-footer">
        <div class="sf-footer-note">
            <i class="fas fa-info-circle mr-1"></i>
            Fields marked <span class="sf-required">*</span> are required.
        </div>

        <div class="sf-actions">
            <button type="reset" class="sf-btn sf-btn-secondary">
                <i class="fas fa-rotate-left"></i>
                Reset
            </button>

            <a href="{{ route('suppliers.index') }}"
               class="sf-btn sf-btn-secondary">
                <i class="fas fa-times"></i>
                Cancel
            </a>

            <button type="submit" class="sf-btn sf-btn-primary">
                <i class="fas fa-save"></i>
                Save Supplier
            </button>
        </div>
    </div>

</form>

</div>

@endsection
