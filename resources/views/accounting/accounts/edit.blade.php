@extends('layouts.app')

@section('title', 'Edit Financial Account')
@section('page_title', 'Edit Financial Account')
@section('page_subtitle', 'Update your financial account details')

@section('content')

<style>
.account-edit-page {
    --ae-ink: #13112b;
    --ae-muted: #5c647d;
    --ae-cyan: #06b6d4;
    --ae-violet: #7c3aed;
    --ae-magenta: #ec4899;
    --ae-cobalt: #2563eb;
    --ae-border: #dde4ff;
    color: var(--ae-ink);
    padding: 14px 5px 30px;
    font-family: 'DM Sans', 'Manrope', sans-serif;
}

.account-edit-page * {
    box-sizing: border-box;
}

/* Back Button */
.account-edit-page .back-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 40px;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    border: 1px solid var(--ae-border);
    color: var(--ae-ink) !important;
    padding: 9px 16px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none !important;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    transition: all 0.22s ease;
}

.account-edit-page .back-btn:hover {
    background: #eef2ff;
    color: var(--ae-violet) !important;
    border-color: #c7d2fe;
    transform: translateY(-1px);
}

/* Form Card */
.account-edit-page .form-card {
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    overflow: hidden;
    transition: box-shadow 0.24s ease;
}

.account-edit-page .form-card:hover {
    box-shadow:
        0 20px 38px -12px rgba(30, 27, 75, 0.18),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
}

/* 3D Tactile Studio Header */
.account-edit-page .form-header {
    padding: 27px 30px;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border-bottom: 1px solid rgba(255, 255, 255, 0.14);
    color: #fff;
    position: relative;
    overflow: hidden;
}

.account-edit-page .form-header:before {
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

.account-edit-page .form-header:after {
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

.account-edit-page .hero-eyebrow {
    color: #e0f7fa;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
    margin-bottom: 7px;
    text-transform: uppercase;
}

.account-edit-page .header-content {
    position: relative;
    z-index: 2;
}

.account-edit-page .header-icon {
    width: 48px;
    height: 48px;
    min-width: 48px;
    border-radius: 15px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.35);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
    box-shadow:
        0 10px 20px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    position: relative;
    z-index: 2;
}

.account-edit-page .form-header h5 {
    font-family: 'Manrope', sans-serif;
    font-size: 22px;
    font-weight: 800;
    color: #fff;
    margin: 0 0 5px;
    letter-spacing: -0.3px;
}

.account-edit-page .form-header small {
    font-size: 12.5px;
    font-weight: 500;
    color: #cbd5e1;
}

/* Form Body */
.account-edit-page .form-body {
    padding: 26px;
}

.account-edit-page .section-label {
    display: flex;
    align-items: center;
    font-family: 'Manrope', sans-serif;
    font-size: 14.5px;
    font-weight: 800;
    color: var(--ae-ink);
    margin-bottom: 18px;
    padding-bottom: 11px;
    border-bottom: 1px solid var(--ae-border);
}

.account-edit-page .section-icon {
    width: 34px;
    height: 34px;
    border-radius: 11px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-right: 10px;
    font-size: 13px;
    box-shadow:
        0 8px 16px -6px rgba(124, 58, 237, 0.48),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

/* Labels */
.account-edit-page label {
    display: block;
    font-size: 11.5px;
    font-weight: 800;
    color: var(--ae-ink);
    margin-bottom: 7px;
}

.account-edit-page .required {
    color: var(--ae-magenta);
    font-weight: 800;
}

/* Inputs */
.account-edit-page .form-control {
    height: 43px;
    border-radius: 12px;
    border: 1px solid var(--ae-border);
    background: #fff;
    color: var(--ae-ink);
    font-size: 12.5px;
    font-weight: 600;
    padding: 10px 13px;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: all 0.2s ease;
}

.account-edit-page .form-control:hover {
    border-color: #c7d2fe;
}

.account-edit-page .form-control:focus {
    border-color: var(--ae-violet);
    background: #fff;
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    outline: none;
}

.account-edit-page .form-control::placeholder {
    color: #94a3b8;
    font-weight: 500;
}

.account-edit-page select.form-control {
    cursor: pointer;
}

.account-edit-page textarea.form-control {
    height: auto;
    min-height: 105px;
    resize: vertical;
}

.account-edit-page .form-group {
    margin-bottom: 18px;
}

.account-edit-page .form-text {
    font-size: 11px;
    font-weight: 500;
    color: var(--ae-muted);
    margin-top: 6px;
}

/* Account Info Box */
.account-edit-page .info-box {
    display: flex;
    align-items: flex-start;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    border: 1px solid var(--ae-border);
    border-left: 4px solid var(--ae-violet);
    border-radius: 14px;
    padding: 14px 16px;
    color: var(--ae-muted);
    font-size: 12px;
    font-weight: 500;
    line-height: 1.65;
    box-shadow: 0 8px 20px -10px rgba(30, 27, 75, 0.08);
}

.account-edit-page .info-box strong {
    color: var(--ae-ink);
    font-weight: 800;
}

.account-edit-page .info-box i {
    color: var(--ae-violet);
    font-size: 15px;
    margin-right: 10px;
    margin-top: 2px;
}

/* Validation */
.account-edit-page .alert-danger {
    border-radius: 14px;
    border: 1px solid #fbcfe8;
    border-left: 4px solid var(--ae-magenta);
    background: #fce7f3;
    color: #be185d;
    font-size: 12.5px;
    font-weight: 600;
    box-shadow: 0 8px 20px -12px rgba(190, 24, 93, 0.25);
}

.account-edit-page .alert-danger ul {
    padding-left: 20px;
}

/* Footer */
.account-edit-page .form-footer {
    padding: 18px 26px;
    border-top: 1px solid var(--ae-border);
    background: linear-gradient(110deg, #ffffff, #f8faff);
    gap: 10px;
}

.account-edit-page .cancel-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    border: 1px solid var(--ae-border);
    color: var(--ae-ink) !important;
    border-radius: 13px;
    padding: 10px 20px;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none !important;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    transition: all 0.22s ease;
}

.account-edit-page .cancel-btn:hover {
    background: #eef2ff;
    color: var(--ae-violet) !important;
    border-color: #c7d2fe;
    transform: translateY(-1px);
}

.account-edit-page .update-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    border: 1px solid rgba(255, 255, 255, 0.28);
    color: #fff !important;
    border-radius: 13px;
    padding: 10px 22px;
    font-size: 12px;
    font-weight: 800;
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    transition: all 0.22s ease;
    cursor: pointer;
}

.account-edit-page .update-btn:hover {
    color: #fff !important;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

/* Responsive */
@media(max-width:767px) {
    .account-edit-page {
        padding: 10px 0 25px;
    }

    .account-edit-page .form-card {
        border-radius: 20px;
    }

    .account-edit-page .form-body {
        padding: 18px 16px;
    }

    .account-edit-page .form-header {
        padding: 21px 18px;
    }

    .account-edit-page .header-icon {
        width: 44px;
        height: 44px;
        min-width: 44px;
        border-radius: 13px;
        font-size: 17px;
    }

    .account-edit-page .form-footer {
        padding: 16px;
        flex-direction: column-reverse !important;
        align-items: stretch !important;
    }

    .account-edit-page .form-footer .cancel-btn,
    .account-edit-page .form-footer .update-btn {
        width: 100%;
        margin: 0 !important;
    }

    .account-edit-page .form-header h5 {
        font-size: 19px;
    }
}
</style>

<div class="account-edit-page">

    {{-- Back Button --}}
    <div class="mb-3">
        <a href="{{ route('accounting.accounts.index') }}"
           class="btn back-btn">
            <i class="fas fa-arrow-left mr-1"></i>
            Back to Accounts
        </a>
    </div>

    {{-- Main Form Card --}}
    <div class="form-card">

        {{-- Header --}}
        <div class="form-header d-flex align-items-center">

            <div class="header-icon mr-3">
                <i class="fas fa-edit"></i>
            </div>

            <div class="header-content">
                <div class="hero-eyebrow">
                    <i class="fas fa-landmark mr-1"></i>
                    FINANCE &amp; ACCOUNTING STUDIO
                </div>
                <h5>Edit Financial Account</h5>
                <small>
                    Update account details for
                    <strong>{{ $account->account_name }}</strong>
                </small>
            </div>

        </div>

        <form action="{{ route('accounting.accounts.update', $account->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="form-body">

                {{-- Validation Errors --}}
                @if($errors->any())
                    <div class="alert alert-danger">

                        <div class="font-weight-bold mb-2">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            Please correct the following errors:
                        </div>

                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>
                @endif

                {{-- Basic Account Information --}}
                <div class="section-label">
                    <span class="section-icon">
                        <i class="fas fa-info-circle"></i>
                    </span>
                    Basic Account Information
                </div>

                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">

                            <label>
                                Account Name
                                <span class="required">*</span>
                            </label>

                            <input type="text"
                                   name="account_name"
                                   class="form-control"
                                   value="{{ old('account_name', $account->account_name) }}"
                                   placeholder="Enter account name"
                                   required>

                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">

                            <label>
                                Account Type
                                <span class="required">*</span>
                            </label>

                            <select name="account_type"
                                    id="account_type"
                                    class="form-control"
                                    required>

                                <option value="cash" {{ old('account_type', $account->account_type) == 'cash' ? 'selected' : '' }}>
                                    Cash
                                </option>

                                <option value="bank" {{ old('account_type', $account->account_type) == 'bank' ? 'selected' : '' }}>
                                    Bank
                                </option>

                                <option value="upi" {{ old('account_type', $account->account_type) == 'upi' ? 'selected' : '' }}>
                                    UPI
                                </option>

                            </select>

                        </div>
                    </div>

                </div>

                {{-- Account Details --}}
                <div class="section-label mt-3">
                    <span class="section-icon">
                        <i class="fas fa-address-card"></i>
                    </span>
                    Account Details
                </div>

                <div class="row">

                    {{-- Bank Name --}}
                    <div class="col-md-6" id="bank_name_field">
                        <div class="form-group">

                            <label>Bank Name</label>

                            <input type="text"
                                   name="bank_name"
                                   class="form-control"
                                   value="{{ old('bank_name', $account->bank_name) }}"
                                   placeholder="Enter bank name">

                        </div>
                    </div>

                    {{-- Account Number --}}
                    <div class="col-md-6" id="account_number_field">
                        <div class="form-group">

                            <label>Account Number</label>

                            <input type="text"
                                   name="account_number"
                                   class="form-control"
                                   value="{{ old('account_number', $account->account_number) }}"
                                   placeholder="Enter account number">

                        </div>
                    </div>

                    {{-- UPI ID --}}
                    <div class="col-md-6" id="upi_id_field">
                        <div class="form-group">

                            <label>UPI ID</label>

                            <input type="text"
                                   name="upi_id"
                                   class="form-control"
                                   value="{{ old('upi_id', $account->upi_id) }}"
                                   placeholder="example@upi">

                        </div>
                    </div>

                </div>

                {{-- Opening Balance --}}
                <div class="section-label mt-3">
                    <span class="section-icon">
                        <i class="fas fa-coins"></i>
                    </span>
                    Opening Balance
                </div>

                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">

                            <label>
                                Opening Balance (₹)
                                <span class="required">*</span>
                            </label>

                            <input type="number"
                                   name="opening_balance"
                                   class="form-control"
                                   min="0"
                                   step="0.01"
                                   value="{{ old('opening_balance', $account->opening_balance) }}"
                                   placeholder="Enter opening balance"
                                   required>

                        </div>
                    </div>

                </div>

                {{-- Balance Information --}}
                <div class="info-box mb-4">
                    <i class="fas fa-info-circle"></i>

                    <div>
                        <strong>Important Balance Information</strong><br>
                        Current balance is maintained separately from the opening balance.
                        Updating the opening balance here does not automatically change the current balance.
                    </div>
                </div>

                {{-- Additional Information --}}
                <div class="section-label mt-3">
                    <span class="section-icon">
                        <i class="fas fa-sticky-note"></i>
                    </span>
                    Additional Information
                </div>

                <div class="form-group mb-0">

                    <label>Notes</label>

                    <textarea name="notes"
                              class="form-control"
                              rows="3"
                              placeholder="Enter additional account details...">{{ old('notes', $account->notes) }}</textarea>

                    <small class="form-text">
                        Add any additional information related to this financial account.
                    </small>

                </div>

            </div>

            {{-- Form Footer --}}
            <div class="form-footer d-flex justify-content-end flex-wrap">

                <a href="{{ route('accounting.accounts.index') }}"
                   class="btn cancel-btn mr-2 mb-2 mb-sm-0">
                    <i class="fas fa-times mr-1"></i>
                    Cancel
                </a>

                <button type="submit" class="btn update-btn">
                    <i class="fas fa-save mr-1"></i>
                    Update Account
                </button>

            </div>

        </form>

    </div>

</div>

{{-- Dynamic Account Type Fields --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const accountType = document.getElementById('account_type');

    const bankName = document.getElementById('bank_name_field');
    const accountNumber = document.getElementById('account_number_field');
    const upiId = document.getElementById('upi_id_field');

    function updateAccountFields() {

        const type = accountType.value;

        bankName.style.display = type === 'bank' ? '' : 'none';

        accountNumber.style.display = type === 'bank' ? '' : 'none';

        upiId.style.display = type === 'upi' ? '' : 'none';
    }

    accountType.addEventListener('change', updateAccountFields);

    updateAccountFields();

});
</script>

@endsection