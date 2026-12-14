@extends('layouts.app')

@section('title', 'Edit Supplier')
@section('page_title', 'Edit Supplier')
@section('page_subtitle', 'Update supplier contact, GST and payment information')

@section('content')

<div class="container-fluid py-4 supplier-edit-page">

<style>
.supplier-edit-page .se-page {
    --se-ink: #13112b;
    --se-muted: #5c647d;
    --se-cyan: #06b6d4;
    --se-violet: #7c3aed;
    --se-magenta: #ec4899;
    --se-emerald: #10b981;
    --se-cobalt: #2563eb;
    --se-border: #dde4ff;
    color: var(--se-ink);
    font-family: 'DM Sans', 'Manrope', sans-serif;
}

.supplier-edit-page * {
    box-sizing: border-box;
}

/* 3D TACTILE STUDIO HERO */
.supplier-edit-page .se-hero {
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    border-radius: 24px;
    padding: 28px 30px;
    color: #fff;
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
}

.supplier-edit-page .se-hero:before {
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

.supplier-edit-page .se-hero:after {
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

.supplier-edit-page .se-hero-content {
    position: relative;
    z-index: 2;
}

.supplier-edit-page .se-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #e0f7fa;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
    margin-bottom: 10px;
}

.supplier-edit-page .se-title {
    font-family: 'Manrope', sans-serif;
    font-size: 25px;
    font-weight: 800;
    letter-spacing: -0.35px;
    color: #fff;
    margin: 0;
}

.supplier-edit-page .se-subtitle {
    color: #cbd5e1;
    font-size: 12.5px;
    margin: 8px 0 14px;
}

.supplier-edit-page .se-hero-code {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 14px;
    border-radius: 10px;
    background: linear-gradient(145deg, rgba(6, 182, 212, 0.24), rgba(124, 58, 237, 0.28));
    border: 1px solid rgba(255, 255, 255, 0.24);
    color: #fff;
    font-size: 11.5px;
    font-weight: 800;
    box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.25);
}

/* BUTTONS */
.supplier-edit-page .se-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 18px;
    min-height: 43px;
    border-radius: 13px;
    font-weight: 800;
    font-size: 12.5px;
    border: 1px solid transparent;
    text-decoration: none !important;
    cursor: pointer;
    transition: all 0.22s ease;
}

.supplier-edit-page .se-btn-primary {
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    border-color: rgba(255, 255, 255, 0.28);
    color: #fff !important;
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
}

.supplier-edit-page .se-btn-primary:hover {
    color: #fff !important;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.supplier-edit-page .se-btn-secondary {
    background: linear-gradient(145deg, #ffffff, #f8faff);
    color: var(--se-ink) !important;
    border-color: var(--se-border);
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
}

.supplier-edit-page .se-btn-secondary:hover {
    background: #eef2ff;
    color: var(--se-violet) !important;
    border-color: #c7d2fe;
    transform: translateY(-1px);
}

.supplier-edit-page .se-btn:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
}

/* FORM CARD */
.supplier-edit-page .se-card {
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    overflow: hidden;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    transition: box-shadow 0.24s ease;
}

.supplier-edit-page .se-card:hover {
    box-shadow:
        0 20px 38px -12px rgba(30, 27, 75, 0.18),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
}

.supplier-edit-page .se-header {
    padding: 21px 25px;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    border-bottom: 1px solid #e0e7ff;
}

.supplier-edit-page .se-header-title {
    font-family: 'Manrope', sans-serif;
    color: var(--se-ink);
    font-size: 16.5px;
    font-weight: 800;
    margin: 0 0 5px;
}

.supplier-edit-page .se-header-title i {
    color: var(--se-violet);
}

.supplier-edit-page .se-header-subtitle {
    color: var(--se-muted);
    font-size: 12px;
}

/* SECTIONS */
.supplier-edit-page .se-section {
    padding: 24px 25px;
    border-bottom: 1px solid #e0e7ff;
}

.supplier-edit-page .se-section:last-of-type {
    border-bottom: 0;
}

.supplier-edit-page .se-section-title {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
}

.supplier-edit-page .se-section-icon {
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

.supplier-edit-page .se-section-title h6 {
    font-family: 'Manrope', sans-serif;
    font-weight: 800;
    color: var(--se-ink);
    margin: 0;
    font-size: 14.5px;
}

.supplier-edit-page .se-section-title small {
    display: block;
    font-size: 11px;
    color: var(--se-muted);
    margin-top: 3px;
}

/* FORM FIELDS */
.supplier-edit-page .se-label {
    display: block;
    font-size: 11.5px;
    font-weight: 800;
    color: var(--se-ink);
    margin-bottom: 7px;
}

.supplier-edit-page .se-required {
    color: var(--se-magenta);
}

.supplier-edit-page .se-input {
    width: 100%;
    min-height: 43px;
    padding: 10px 13px;
    border: 1px solid var(--se-border);
    border-radius: 12px;
    background: #fff;
    outline: none;
    transition: all 0.2s ease;
    color: var(--se-ink);
    font-size: 12.5px;
    font-weight: 600;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
}

.supplier-edit-page .se-input:hover {
    border-color: #c7d2fe;
}

.supplier-edit-page .se-input:focus {
    border-color: var(--se-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
}

.supplier-edit-page .se-input.is-invalid {
    border-color: var(--se-magenta);
    box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.12);
}

.supplier-edit-page .se-input.is-invalid:focus {
    box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.16);
}

.supplier-edit-page textarea.se-input {
    min-height: 85px;
    resize: vertical;
}

.supplier-edit-page .se-error {
    font-size: 11px;
    color: #be185d;
    margin-top: 5px;
    font-weight: 700;
}

/* FOOTER */
.supplier-edit-page .se-footer {
    padding: 20px 25px;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    border-top: 1px solid #e0e7ff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.supplier-edit-page .se-footer-note {
    font-size: 12px;
    font-weight: 600;
    color: var(--se-muted);
}

.supplier-edit-page .se-footer-note i {
    color: var(--se-violet);
}

.supplier-edit-page .se-footer-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}

/* ALERT */
.supplier-edit-page .se-alert {
    border: 1px solid #fbcfe8;
    border-left: 4px solid var(--se-magenta);
    border-radius: 14px;
    background: #fce7f3;
    color: #be185d;
    box-shadow: 0 8px 20px -12px rgba(190, 24, 93, 0.25);
}

.supplier-edit-page .se-alert ul {
    padding-left: 20px;
}

/* RESPONSIVE */
@media(max-width: 767px) {
    .supplier-edit-page .se-hero {
        padding: 22px 18px;
        border-radius: 20px;
    }

    .supplier-edit-page .se-title {
        font-size: 22px;
    }

    .supplier-edit-page .se-card {
        border-radius: 20px;
    }

    .supplier-edit-page .se-section {
        padding: 20px 16px;
    }

    .supplier-edit-page .se-header,
    .supplier-edit-page .se-footer {
        padding: 18px 16px;
    }

    .supplier-edit-page .se-footer {
        align-items: stretch;
    }

    .supplier-edit-page .se-footer-actions {
        width: 100%;
    }

    .supplier-edit-page .se-footer-actions .se-btn {
        flex: 1;
    }
}
</style>

<div class="se-page">

    {{-- HERO --}}
    <div class="se-hero mb-4">

        <div class="se-hero-content d-flex justify-content-between align-items-center flex-wrap">

            <div>
                <div class="se-eyebrow">
                    <i class="fas fa-truck"></i>
                    PURCHASES & PROCUREMENT
                </div>

                <h2 class="se-title">
                    <i class="fas fa-edit mr-2"></i>
                    Edit Supplier
                </h2>

                <p class="se-subtitle">
                    Update supplier contact, GST and payment information.
                </p>

                <span class="se-hero-code">
                    <i class="fas fa-barcode"></i>
                    {{ $supplier->supplier_code }}
                </span>
            </div>

            <div class="mt-3 mt-md-0">
                <a href="{{ route('suppliers.index') }}" class="se-btn se-btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Back to Suppliers
                </a>
            </div>

        </div>
    </div>

    {{-- ERRORS --}}
    @if($errors->any())
        <div class="alert alert-danger se-alert mb-4">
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

    {{-- FORM --}}
    <form action="{{ route('suppliers.update', $supplier->id) }}"
          method="POST"
          class="se-card">

        @csrf
        @method('PUT')

        {{-- FORM HEADER --}}
        <div class="se-header">
            <h5 class="se-header-title">
                <i class="fas fa-pen-to-square mr-2"></i>
                Supplier Information
            </h5>

            <div class="se-header-subtitle">
                Update the required information and save your changes.
            </div>
        </div>

        {{-- BASIC DETAILS --}}
        <div class="se-section">

            <div class="se-section-title">
                <div class="se-section-icon">
                    <i class="fas fa-building"></i>
                </div>

                <div>
                    <h6>Basic Details</h6>
                    <small>Supplier name, code and account status</small>
                </div>
            </div>

            <div class="row">

                <div class="col-md-4 mb-3">
                    <label class="se-label">
                        Supplier Code <span class="se-required">*</span>
                    </label>

                    <input name="supplier_code"
                           value="{{ old('supplier_code', $supplier->supplier_code) }}"
                           class="se-input @error('supplier_code') is-invalid @enderror"
                           required
                           maxlength="50">

                    @error('supplier_code')
                        <div class="se-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-8 mb-3">
                    <label class="se-label">
                        Supplier Name <span class="se-required">*</span>
                    </label>

                    <input name="supplier_name"
                           value="{{ old('supplier_name', $supplier->supplier_name) }}"
                           class="se-input @error('supplier_name') is-invalid @enderror"
                           required
                           maxlength="255">

                    @error('supplier_name')
                        <div class="se-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="se-label">Contact Person</label>

                    <input name="contact_person"
                           value="{{ old('contact_person', $supplier->contact_person) }}"
                           class="se-input">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="se-label">Supplier Status *</label>

                    <select name="is_active" class="se-input" required>
                        <option value="1" {{ old('is_active', $supplier->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0" {{ old('is_active', $supplier->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>

            </div>
        </div>

        {{-- CONTACT DETAILS --}}
        <div class="se-section">

            <div class="se-section-title">
                <div class="se-section-icon">
                    <i class="fas fa-address-card"></i>
                </div>

                <div>
                    <h6>Contact Details</h6>
                    <small>Phone numbers and email address</small>
                </div>
            </div>

            <div class="row">

                <div class="col-md-4 mb-3">
                    <label class="se-label">Mobile Number</label>

                    <input name="phone"
                           value="{{ old('phone', $supplier->phone) }}"
                           class="se-input"
                           maxlength="20">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="se-label">Alternate Phone</label>

                    <input name="alternate_phone"
                           value="{{ old('alternate_phone', $supplier->alternate_phone) }}"
                           class="se-input"
                           maxlength="20">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="se-label">Email Address</label>

                    <input type="email"
                           name="email"
                           value="{{ old('email', $supplier->email) }}"
                           class="se-input @error('email') is-invalid @enderror">

                    @error('email')
                        <div class="se-error">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        {{-- GST & ADDRESS --}}
        <div class="se-section">

            <div class="se-section-title">
                <div class="se-section-icon">
                    <i class="fas fa-file-invoice"></i>
                </div>

                <div>
                    <h6>Tax & Address</h6>
                    <small>GST, PAN and supplier address information</small>
                </div>
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="se-label">GSTIN</label>

                    <input name="gstin"
                           value="{{ old('gstin', $supplier->gstin) }}"
                           class="se-input text-uppercase @error('gstin') is-invalid @enderror"
                           maxlength="15">

                    @error('gstin')
                        <div class="se-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="se-label">PAN</label>

                    <input name="pan"
                           value="{{ old('pan', $supplier->pan) }}"
                           class="se-input text-uppercase @error('pan') is-invalid @enderror"
                           maxlength="10">

                    @error('pan')
                        <div class="se-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 mb-3">
                    <label class="se-label">Address</label>

                    <textarea name="address"
                              rows="2"
                              class="se-input">{{ old('address', $supplier->address) }}</textarea>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="se-label">City</label>

                    <input name="city"
                           value="{{ old('city', $supplier->city) }}"
                           class="se-input">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="se-label">State</label>

                    <input name="state"
                           value="{{ old('state', $supplier->state) }}"
                           class="se-input">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="se-label">Pincode</label>

                    <input name="pincode"
                           value="{{ old('pincode', $supplier->pincode) }}"
                           class="se-input"
                           maxlength="10">
                </div>

            </div>
        </div>

        {{-- PAYMENT & OPENING BALANCE --}}
        <div class="se-section">

            <div class="se-section-title">
                <div class="se-section-icon">
                    <i class="fas fa-wallet"></i>
                </div>

                <div>
                    <h6>Payment & Opening Balance</h6>
                    <small>Payment terms and initial supplier balance</small>
                </div>
            </div>

            <div class="row">

                <div class="col-md-4 mb-3">
                    <label class="se-label">
                        Payment Terms (Days) *
                    </label>

                    <input type="number"
                           name="payment_terms_days"
                           value="{{ old('payment_terms_days', $supplier->payment_terms_days) }}"
                           class="se-input @error('payment_terms_days') is-invalid @enderror"
                           min="0"
                           max="365"
                           required>

                    @error('payment_terms_days')
                        <div class="se-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="se-label">
                        Opening Balance *
                    </label>

                    <input type="number"
                           step="0.01"
                           min="0"
                           name="opening_balance"
                           value="{{ old('opening_balance', $supplier->opening_balance) }}"
                           class="se-input @error('opening_balance') is-invalid @enderror"
                           required>

                    @error('opening_balance')
                        <div class="se-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="se-label">
                        Balance Type *
                    </label>

                    <select name="opening_balance_type" class="se-input" required>

                        <option value="payable"
                            {{ old('opening_balance_type', $supplier->opening_balance_type) == 'payable' ? 'selected' : '' }}>
                            Payable (We owe supplier)
                        </option>

                        <option value="advance"
                            {{ old('opening_balance_type', $supplier->opening_balance_type) == 'advance' ? 'selected' : '' }}>
                            Advance (Supplier owes us)
                        </option>

                    </select>
                </div>

                <div class="col-12 mb-2">
                    <label class="se-label">Notes</label>

                    <textarea name="notes"
                              rows="2"
                              class="se-input">{{ old('notes', $supplier->notes) }}</textarea>
                </div>

            </div>
        </div>

        {{-- FOOTER --}}
        <div class="se-footer">

            <div class="se-footer-note">
                <i class="fas fa-info-circle mr-1"></i>
                Review all details before updating.
            </div>

            <div class="se-footer-actions">

                <a href="{{ route('suppliers.index') }}" class="se-btn se-btn-secondary">
                    <i class="fas fa-times"></i>
                    Cancel
                </a>

                <button type="submit" class="se-btn se-btn-primary">
                    <i class="fas fa-save"></i>
                    Save Changes
                </button>

            </div>

        </div>

    </form>

</div>
</div>

@endsection