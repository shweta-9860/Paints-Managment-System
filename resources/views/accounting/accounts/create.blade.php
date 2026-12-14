@extends('layouts.app')

@section('title', 'Add Financial Account')
@section('page_title', 'Add Financial Account')
@section('page_subtitle', 'Create a new Cash, Bank or UPI account')

@section('content')

<style>
.account-form-page {
    --af-ink: #13112b;
    --af-muted: #5c647d;
    --af-cyan: #06b6d4;
    --af-violet: #7c3aed;
    --af-magenta: #ec4899;
    --af-cobalt: #2563eb;
    --af-border: #dde4ff;
    color: var(--af-ink);
    padding: 14px 5px 30px;
    font-family: 'DM Sans', 'Manrope', sans-serif;
}

.account-form-page * {
    box-sizing: border-box;
}

/* ================================
   BACK BUTTON
================================ */

.account-form-page .back-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 40px;
    border-radius: 12px;
    padding: 9px 16px;
    font-size: 12px;
    font-weight: 800;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    color: var(--af-ink) !important;
    border: 1px solid var(--af-border);
    text-decoration: none !important;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    transition: all 0.22s ease;
}

.account-form-page .back-btn:hover {
    background: #eef2ff;
    color: var(--af-violet) !important;
    border-color: #c7d2fe;
    transform: translateY(-1px);
}

/* ================================
   MAIN FORM CARD
================================ */

.account-form-page .form-card {
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    overflow: hidden;
    transition: box-shadow 0.24s ease;
}

.account-form-page .form-card:hover {
    box-shadow:
        0 20px 38px -12px rgba(30, 27, 75, 0.18),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
}

/* ================================
   FORM HEADER (3D TACTILE STUDIO)
================================ */

.account-form-page .form-header {
    padding: 27px 30px;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border-bottom: 1px solid rgba(255, 255, 255, 0.14);
    color: #fff;
    position: relative;
    overflow: hidden;
}

.account-form-page .form-header:before {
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

.account-form-page .form-header:after {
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

.account-form-page .hero-eyebrow {
    color: #e0f7fa;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
    margin-bottom: 7px;
    text-transform: uppercase;
}

.account-form-page .header-icon {
    width: 48px;
    height: 48px;
    min-width: 48px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.35);
    box-shadow:
        0 10px 20px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    color: #fff;
    font-size: 19px;
    position: relative;
    z-index: 2;
}

.account-form-page .form-header-content {
    position: relative;
    z-index: 2;
}

.account-form-page .form-header h5 {
    font-family: 'Manrope', sans-serif;
    font-size: 22px;
    font-weight: 800;
    margin: 0 0 5px;
    color: #fff;
    letter-spacing: -0.3px;
}

.account-form-page .form-header small {
    color: #cbd5e1;
    font-size: 12.5px;
    font-weight: 500;
}

/* ================================
   FORM BODY
================================ */

.account-form-page .form-body {
    padding: 26px;
}

/* ================================
   SECTION TITLES
================================ */

.account-form-page .section-label {
    font-family: 'Manrope', sans-serif;
    font-size: 14.5px;
    font-weight: 800;
    color: var(--af-ink);
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.account-form-page .section-label i {
    width: 34px;
    height: 34px;
    border-radius: 11px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-shadow:
        0 8px 16px -6px rgba(124, 58, 237, 0.48),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    font-size: 13px;
}

/* ================================
   LABELS AND INPUTS
================================ */

.account-form-page label {
    display: block;
    font-size: 11.5px;
    font-weight: 800;
    color: var(--af-ink);
    margin-bottom: 7px;
}

.account-form-page .required {
    color: var(--af-magenta);
    font-weight: 800;
}

.account-form-page .form-control {
    height: 43px;
    border-radius: 12px;
    border: 1px solid var(--af-border);
    background: #fff;
    font-size: 12.5px;
    font-weight: 600;
    color: var(--af-ink);
    padding: 10px 13px;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: all 0.2s ease;
}

.account-form-page .form-control:hover {
    border-color: #c7d2fe;
}

.account-form-page .form-control:focus {
    background: #fff;
    border-color: var(--af-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    outline: none;
}

.account-form-page .form-control::placeholder {
    color: #94a3b8;
    font-weight: 500;
}

.account-form-page select.form-control {
    cursor: pointer;
}

.account-form-page textarea.form-control {
    height: auto;
    min-height: 105px;
    resize: vertical;
}

.account-form-page .form-control.is-invalid {
    border-color: var(--af-magenta);
    box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.12);
}

.account-form-page .type-hint {
    color: var(--af-muted);
    font-size: 11px;
    font-weight: 500;
    margin-top: 6px;
}

.account-form-page .text-danger {
    color: var(--af-magenta) !important;
    font-size: 11px;
    font-weight: 700;
}

/* ================================
   ACCOUNT DETAILS BOX
================================ */

.account-form-page .account-detail-box {
    background: linear-gradient(145deg, #ffffff, #f8faff);
    border: 1px solid var(--af-border);
    border-left: 4px solid var(--af-violet);
    border-radius: 18px;
    padding: 20px 22px;
    margin-bottom: 24px;
    box-shadow: 0 8px 20px -10px rgba(30, 27, 75, 0.09);
}

.account-form-page .detail-heading {
    font-family: 'Manrope', sans-serif;
    font-size: 13px;
    font-weight: 800;
    color: var(--af-ink);
    margin-bottom: 16px;
}

.account-form-page .detail-heading i {
    color: var(--af-violet);
}

.account-form-page .detail-field[hidden] {
    display: none !important;
}

/* ================================
   INFORMATION BOXES
================================ */

.account-form-page .info-box {
    background: #f5f7ff;
    border: 1px solid #ddd6fe;
    border-radius: 13px;
    padding: 13px 16px;
    color: var(--af-ink);
    font-size: 12px;
    font-weight: 500;
    line-height: 1.65;
}

.account-form-page .info-box i {
    color: var(--af-violet);
}

.account-form-page .opening-info {
    background: linear-gradient(145deg, #ffffff, #f8faff);
    border: 1px solid var(--af-border);
    border-left: 4px solid var(--af-cyan);
    border-radius: 14px;
    padding: 13px 16px;
    color: var(--af-muted);
    font-size: 11.5px;
    font-weight: 500;
    line-height: 1.6;
}

.account-form-page .opening-info i {
    color: var(--af-violet);
}

/* ================================
   VALIDATION ALERT
================================ */

.account-form-page .alert-danger {
    border-radius: 14px;
    border: 1px solid #fbcfe8;
    border-left: 4px solid var(--af-magenta);
    background: #fce7f3;
    color: #be185d;
    font-size: 12.5px;
    font-weight: 600;
    box-shadow: 0 8px 20px -12px rgba(190, 24, 93, 0.25);
}

.account-form-page .alert-danger ul {
    padding-left: 20px;
}

/* ================================
   FORM FOOTER
================================ */

.account-form-page .form-footer {
    padding: 18px 26px;
    border-top: 1px solid var(--af-border);
    background: linear-gradient(110deg, #ffffff, #f8faff);
    gap: 10px;
}

.account-form-page .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    border-radius: 13px;
    font-size: 12px;
    font-weight: 800;
    padding: 10px 20px;
    text-decoration: none !important;
    transition: all 0.22s ease;
    cursor: pointer;
}

/* Save Button */

.account-form-page .btn-primary {
    color: #fff !important;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%) !important;
    border: 1px solid rgba(255, 255, 255, 0.28) !important;
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45) !important;
}

.account-form-page .btn-primary:hover {
    color: #fff !important;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6) !important;
}

/* Cancel Button */

.account-form-page .cancel-btn {
    background: linear-gradient(145deg, #ffffff, #f8faff) !important;
    border: 1px solid var(--af-border) !important;
    color: var(--af-ink) !important;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
}

.account-form-page .cancel-btn:hover {
    background: #eef2ff !important;
    color: var(--af-violet) !important;
    border-color: #c7d2fe !important;
    transform: translateY(-1px);
}

/* ================================
   RESPONSIVE
================================ */

@media(max-width:767px) {

    .account-form-page {
        padding: 10px 0 25px;
    }

    .account-form-page .form-card {
        border-radius: 20px;
    }

    .account-form-page .form-body {
        padding: 18px 16px;
    }

    .account-form-page .form-header {
        padding: 21px 18px;
    }

    .account-form-page .form-footer {
        padding: 16px;
        flex-direction: column-reverse !important;
        align-items: stretch !important;
    }

    .account-form-page .account-detail-box {
        padding: 16px;
        border-radius: 16px;
    }

    .account-form-page .form-header h5 {
        font-size: 19px;
    }

    .account-form-page .header-icon {
        width: 44px;
        height: 44px;
        min-width: 44px;
        border-radius: 13px;
        font-size: 17px;
    }

    .account-form-page .form-footer .btn {
        width: 100%;
        margin: 0 !important;
    }
}
</style>

<div class="account-form-page">

    {{-- Back Button --}}
    <div class="mb-3">
        <a href="{{ route('accounting.accounts.index') }}"
           class="btn back-btn">
            <i class="fas fa-arrow-left mr-2"></i>
            Back to Accounts
        </a>
    </div>

    <div class="form-card">

        {{-- Header --}}
        <div class="form-header d-flex align-items-center">

            <div class="header-icon mr-3">
                <i class="fas fa-university"></i>
            </div>

            <div class="form-header-content">
                <div class="hero-eyebrow">
                    <i class="fas fa-landmark mr-1"></i>
                    FINANCE &amp; ACCOUNTING STUDIO
                </div>
                <h5>Create Financial Account</h5>
                <small>
                    Add and manage your Cash, Bank and UPI accounts
                </small>
            </div>

        </div>

        <form action="{{ route('accounting.accounts.store') }}" method="POST">
            @csrf

            <div class="form-body">

                {{-- Validation Errors --}}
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

                {{-- Basic Information --}}
                <div class="section-label">
                    <i class="fas fa-info-circle"></i>
                    Basic Account Information
                </div>

                <div class="row">

                    <div class="col-md-6 mb-4">
                        <label>
                            Account Name <span class="required">*</span>
                        </label>

                        <input type="text"
                               name="account_name"
                               class="form-control @error('account_name') is-invalid @enderror"
                               placeholder="e.g. Main Cash Account"
                               value="{{ old('account_name') }}"
                               required>

                        @error('account_name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-4">
                        <label>
                            Account Type <span class="required">*</span>
                        </label>

                        <select name="account_type"
                                id="account_type"
                                class="form-control @error('account_type') is-invalid @enderror"
                                required>

                            <option value="">Select Account Type</option>

                            <option value="cash" {{ old('account_type') == 'cash' ? 'selected' : '' }}>
                                Cash
                            </option>

                            <option value="bank" {{ old('account_type') == 'bank' ? 'selected' : '' }}>
                                Bank
                            </option>

                            <option value="upi" {{ old('account_type') == 'upi' ? 'selected' : '' }}>
                                UPI
                            </option>

                        </select>

                        <div class="type-hint">
                            <i class="fas fa-lightbulb mr-1"></i>
                            Select an account type to display its details.
                        </div>

                        @error('account_type')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                {{-- Account Details --}}
                <div class="section-label mt-2">
                    <i class="fas fa-address-card"></i>
                    Account Details
                </div>

                <div class="account-detail-box">

                    <div class="detail-heading">
                        <i class="fas fa-list-alt mr-1"></i>
                        Account-specific Information
                    </div>

                    <div class="row">

                        {{-- Bank Name --}}
                        <div class="col-md-6 mb-3 detail-field"
                             id="bank_name_field"
                             hidden>

                            <label>Bank Name</label>

                            <input type="text"
                                   name="bank_name"
                                   id="bank_name"
                                   class="form-control"
                                   placeholder="Enter bank name"
                                   value="{{ old('bank_name') }}">
                        </div>

                        {{-- Account Number --}}
                        <div class="col-md-6 mb-3 detail-field"
                             id="account_number_field"
                             hidden>

                            <label>Account Number</label>

                            <input type="text"
                                   name="account_number"
                                   id="account_number"
                                   class="form-control"
                                   placeholder="Enter account number"
                                   value="{{ old('account_number') }}">
                        </div>

                        {{-- UPI ID --}}
                        <div class="col-md-6 mb-3 detail-field"
                             id="upi_id_field"
                             hidden>

                            <label>UPI ID</label>

                            <input type="text"
                                   name="upi_id"
                                   id="upi_id"
                                   class="form-control"
                                   placeholder="example@upi"
                                   value="{{ old('upi_id') }}">
                        </div>

                        {{-- Cash Information --}}
                        <div class="col-12 detail-field"
                             id="cash_info_field"
                             hidden>

                            <div class="info-box">
                                <i class="fas fa-wallet mr-2"></i>
                                <strong>Cash Account:</strong>
                                Cash account does not require additional bank or UPI details.
                            </div>
                        </div>

                        {{-- Default Information --}}
                        <div class="col-12 detail-field"
                             id="default_info_field">

                            <div class="info-box">
                                <i class="fas fa-info-circle mr-2"></i>
                                Select Cash, Bank or UPI above to view the account-specific details.
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Opening Balance --}}
                <div class="section-label mt-2">
                    <i class="fas fa-coins"></i>
                    Opening Balance
                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>
                            Opening Balance (₹) <span class="required">*</span>
                        </label>

                        <input type="number"
                               name="opening_balance"
                               class="form-control @error('opening_balance') is-invalid @enderror"
                               min="0"
                               step="0.01"
                               placeholder="0.00"
                               value="{{ old('opening_balance', '0.00') }}"
                               required>

                        @error('opening_balance')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <div class="opening-info mb-4">
                    <i class="fas fa-lightbulb mr-2"></i>
                    Opening balance is the initial amount available in this account.
                </div>

                {{-- Additional Information --}}
                <div class="section-label mt-2">
                    <i class="fas fa-sticky-note"></i>
                    Additional Information
                </div>

                <div class="form-group mb-0">
                    <label>Notes</label>

                    <textarea name="notes"
                              class="form-control"
                              rows="3"
                              placeholder="Enter additional account details...">{{ old('notes') }}</textarea>
                </div>

            </div>

            {{-- Footer --}}
            <div class="form-footer d-flex justify-content-end flex-wrap">

                <a href="{{ route('accounting.accounts.index') }}"
                   class="btn cancel-btn mr-2 mb-1">
                    <i class="fas fa-times mr-1"></i>
                    Cancel
                </a>

                <button type="submit"
                        class="btn btn-primary mb-1">
                    <i class="fas fa-save mr-1"></i>
                    Save Account
                </button>

            </div>

        </form>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const accountType = document.getElementById('account_type');

    const bankName = document.getElementById('bank_name_field');
    const accountNumber = document.getElementById('account_number_field');
    const upiId = document.getElementById('upi_id_field');
    const cashInfo = document.getElementById('cash_info_field');
    const defaultInfo = document.getElementById('default_info_field');

    function updateAccountFields() {

        const type = accountType.value;

        bankName.hidden = true;
        accountNumber.hidden = true;
        upiId.hidden = true;
        cashInfo.hidden = true;
        defaultInfo.hidden = true;

        if (type === 'bank') {

            bankName.hidden = false;
            accountNumber.hidden = false;

        } else if (type === 'upi') {

            upiId.hidden = false;

        } else if (type === 'cash') {

            cashInfo.hidden = false;

        } else {

            defaultInfo.hidden = false;

        }
    }

    accountType.addEventListener('change', updateAccountFields);

    updateAccountFields();

});
</script>

@endsection