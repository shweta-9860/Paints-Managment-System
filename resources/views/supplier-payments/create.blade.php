@extends('layouts.app')

@section('title', 'Supplier Payment')
@section('page_title', 'Supplier Payment')
@section('page_subtitle', 'Record and manage supplier payments')

@section('content')

<style>
    .payment-page {
        --sp-ink: #13112b;
        --sp-muted: #5c647d;
        --sp-cyan: #06b6d4;
        --sp-violet: #7c3aed;
        --sp-magenta: #ec4899;
        --sp-emerald: #10b981;
        --sp-cobalt: #2563eb;
        --sp-border: #dde4ff;

        color: var(--sp-ink);
        font-family: 'DM Sans', 'Manrope', sans-serif;
        padding: 20px 10px 30px;
        min-height: 100vh;
    }

    .payment-page * {
        box-sizing: border-box;
    }

    /* 3D TACTILE STUDIO HERO HEADER */
    .payment-page .payment-header-card {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 24px;
        padding: 27px 30px;
        margin-bottom: 24px;
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    }

    .payment-page .payment-header-card:before {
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

    .payment-page .payment-header-card:after {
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

    .payment-page .payment-header-content {
        position: relative;
        z-index: 2;
    }

    .payment-page .payment-eyebrow {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
        color: #e0f7fa;
        margin-bottom: 8px;
    }

    .payment-page .payment-header {
        font-family: 'Manrope', sans-serif;
        display: flex;
        align-items: center;
        color: #fff;
        font-weight: 800;
        font-size: 24px;
        letter-spacing: -0.35px;
        margin-bottom: 8px;
    }

    .payment-page .payment-subtitle {
        color: #cbd5e1;
        font-size: 12.5px;
        margin: 0;
        padding-left: 58px;
    }

    .payment-page .payment-title-icon {
        display: inline-flex;
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        color: #fff;
        font-size: 17px;
        border: 1px solid rgba(255, 255, 255, 0.35);
        border-radius: 14px;
        margin-right: 14px;
        box-shadow:
            0 10px 20px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    /* BACK BUTTON */
    .payment-page .payment-back-btn {
        position: relative;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid var(--sp-border);
        color: var(--sp-ink) !important;
        border-radius: 13px;
        padding: 10px 18px;
        min-height: 42px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none !important;
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
        transition: all 0.22s ease;
    }

    .payment-page .payment-back-btn:hover {
        background: #eef2ff;
        color: var(--sp-violet) !important;
        border-color: #c7d2fe;
        transform: translateY(-1px);
    }

    /* VALIDATION ALERT */
    .payment-page .alert {
        border-radius: 14px;
        box-shadow: 0 8px 20px -12px rgba(190, 24, 93, 0.25);
        font-size: 12.5px;
        font-weight: 600;
    }

    .payment-page .alert-danger {
        background: #fce7f3;
        color: #be185d;
        border: 1px solid #fbcfe8;
        border-left: 4px solid var(--sp-magenta);
    }

    /* MAIN FORM CARD */
    .payment-page .payment-card {
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        padding: 28px;
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        transition: box-shadow 0.24s ease;
    }

    .payment-page .payment-card:hover {
        box-shadow:
            0 20px 38px -12px rgba(30, 27, 75, 0.18),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
    }

    .payment-page .payment-section-title {
        font-family: 'Manrope', sans-serif;
        display: flex;
        align-items: center;
        color: var(--sp-ink);
        font-weight: 800;
        font-size: 16px;
        margin-bottom: 20px;
    }

    .payment-page .payment-section-title i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        margin-right: 12px;
        border-radius: 12px;
        color: #ffffff;
        font-size: 14px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        box-shadow:
            0 8px 16px -6px rgba(124, 58, 237, 0.48),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    /* INFORMATION BOX */
    .payment-page .payment-info-box {
        display: flex;
        align-items: flex-start;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid var(--sp-border);
        border-left: 4px solid var(--sp-violet);
        border-radius: 14px;
        padding: 15px 18px;
        color: var(--sp-muted);
        font-size: 12px;
        font-weight: 500;
        line-height: 1.6;
        margin-bottom: 25px;
        box-shadow: 0 6px 16px -10px rgba(30, 27, 75, 0.10);
    }

    .payment-page .payment-info-box i {
        color: var(--sp-violet);
        margin-right: 11px;
        margin-top: 2px;
        font-size: 15px;
    }

    /* FORM FIELDS */
    .payment-page .payment-field {
        margin-bottom: 21px;
    }

    .payment-page .payment-card label {
        display: block;
        font-weight: 800;
        color: var(--sp-ink);
        font-size: 11.5px;
        margin-bottom: 7px;
    }

    .payment-page .payment-field .required {
        color: var(--sp-magenta);
        font-weight: 800;
    }

    .payment-page .payment-card .form-control {
        width: 100%;
        min-height: 43px;
        border-radius: 12px;
        border: 1px solid var(--sp-border);
        background: #fff;
        padding: 10px 13px;
        color: var(--sp-ink);
        font-size: 12.5px;
        font-weight: 600;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
        transition: all 0.2s ease;
    }

    .payment-page .payment-card .form-control:hover {
        border-color: #c7d2fe;
    }

    .payment-page .payment-card .form-control:focus {
        border-color: var(--sp-violet);
        background: #fff;
        outline: none;
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    }

    .payment-page .payment-card .form-control::placeholder {
        color: #94a3b8;
        font-weight: 500;
    }

    .payment-page .payment-card select.form-control {
        cursor: pointer;
    }

    .payment-page .payment-card textarea.form-control {
        min-height: 100px;
        resize: vertical;
    }

    .payment-page .payment-hint {
        font-size: 10.5px;
        font-weight: 500;
        color: var(--sp-muted);
        margin-top: 6px;
    }

    .payment-page .payment-field .text-danger {
        display: block;
        color: #be185d !important;
        font-size: 11px;
        margin-top: 6px;
        font-weight: 700;
    }

    /* DIVIDER */
    .payment-page .payment-divider {
        border-top: 1px solid #e0e7ff;
        margin: 8px 0 22px;
    }

    /* ACTION BUTTONS */
    .payment-page .payment-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        padding: 11px 22px;
        min-height: 43px;
        font-size: 12.5px;
        font-weight: 800;
        border: 1px solid transparent;
        transition: all 0.22s ease;
        text-decoration: none !important;
        cursor: pointer;
    }

    .payment-page .payment-btn-primary {
        color: #fff !important;
        border-color: rgba(255, 255, 255, 0.28);
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    }

    .payment-page .payment-btn-primary:hover {
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .payment-page .payment-btn-secondary {
        color: var(--sp-ink) !important;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid var(--sp-border);
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    }

    .payment-page .payment-btn-secondary:hover {
        color: var(--sp-violet) !important;
        background: #eef2ff;
        border-color: #c7d2fe;
        transform: translateY(-1px);
    }

    /* RESPONSIVE */
    @media(max-width: 768px) {
        .payment-page {
            padding: 14px 5px;
        }

        .payment-page .payment-header-card {
            padding: 21px 18px;
            border-radius: 20px;
        }

        .payment-page .payment-card {
            padding: 20px 16px;
            border-radius: 20px;
        }

        .payment-page .payment-header {
            font-size: 20px;
        }

        .payment-page .payment-subtitle {
            padding-left: 0;
            margin-top: 6px;
        }

        .payment-page .payment-header-actions {
            width: 100%;
            margin-top: 16px;
        }

        .payment-page .payment-back-btn {
            width: 100%;
        }

        .payment-page .payment-btn {
            padding: 11px 17px;
        }
    }

    @media(max-width: 480px) {
        .payment-page .payment-card {
            padding: 17px 14px;
        }

        .payment-page .payment-actions {
            flex-direction: column-reverse;
        }

        .payment-page .payment-actions .payment-btn {
            width: 100%;
        }
    }
</style>

<div class="container-fluid payment-page">

    {{-- HEADER --}}
    <div class="payment-header-card">
        <div class="d-flex justify-content-between align-items-center flex-wrap payment-header-content">

            <div>
                <div class="payment-eyebrow">
                    PURCHASES & PROCUREMENT / RECORD PAYMENT
                </div>

                <h3 class="payment-header">
                    <span class="payment-title-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </span>
                    Supplier Payment
                </h3>

                <p class="payment-subtitle">
                    Record and manage payments made to suppliers.
                </p>
            </div>

            <div class="payment-header-actions">
                <a href="{{ route('supplier-payments.index') }}"
                   class="payment-back-btn">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Payment History
                </a>
            </div>

        </div>
    </div>

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <div class="d-flex align-items-start">
                <i class="fas fa-exclamation-circle mr-2 mt-1"></i>
                <div>
                    <strong>Please check the form.</strong>
                    <div class="small mt-1">
                        Correct the highlighted errors before saving the payment.
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- PAYMENT FORM --}}
    <div class="payment-card">

        <div class="payment-section-title">
            <i class="fas fa-file-invoice-dollar"></i>
            Payment Information
        </div>

        <div class="payment-info-box">
            <i class="fas fa-info-circle"></i>
            <div>
                Enter supplier details, payment method and amount to record the transaction.
                Please verify the payment information before submitting.
            </div>
        </div>

        <form method="POST" action="{{ route('supplier-payments.store') }}">
            @csrf

            <div class="row">

                {{-- SUPPLIER --}}
                <div class="col-md-6 payment-field">
                    <label>
                        Supplier <span class="required">*</span>
                    </label>

                    <select name="supplier_id"
                            class="form-control"
                            required>
                        <option value="">Select Supplier</option>

                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}"
                                {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->supplier_code }} -
                                {{ $supplier->supplier_name }}
                            </option>
                        @endforeach
                    </select>

                    @error('supplier_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- PAYMENT DATE --}}
                <div class="col-md-6 payment-field">
                    <label>
                        Payment Date <span class="required">*</span>
                    </label>

                    <input type="date"
                           name="payment_date"
                           class="form-control"
                           value="{{ old('payment_date', date('Y-m-d')) }}"
                           required>

                    @error('payment_date')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- PAYMENT MODE --}}
                <div class="col-md-6 payment-field">
                    <label>
                        Payment Mode <span class="required">*</span>
                    </label>

                    <select name="payment_mode"
                            class="form-control"
                            required>
                        <option value="">Select Mode</option>

                        <option value="cash" {{ old('payment_mode') == 'cash' ? 'selected' : '' }}>
                            Cash
                        </option>

                        <option value="bank" {{ old('payment_mode') == 'bank' ? 'selected' : '' }}>
                            Bank
                        </option>

                        <option value="upi" {{ old('payment_mode') == 'upi' ? 'selected' : '' }}>
                            UPI
                        </option>

                        <option value="cheque" {{ old('payment_mode') == 'cheque' ? 'selected' : '' }}>
                            Cheque
                        </option>
                    </select>

                    @error('payment_mode')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- REFERENCE NUMBER --}}
                <div class="col-md-6 payment-field">
                    <label>Reference Number</label>

                    <input type="text"
                           name="reference_no"
                           class="form-control"
                           value="{{ old('reference_no') }}"
                           placeholder="UPI / Cheque / Bank Reference">

                    <div class="payment-hint">
                        <i class="fas fa-info-circle mr-1"></i>
                        Optional transaction or cheque reference.
                    </div>
                </div>

                {{-- AMOUNT --}}
                <div class="col-md-6 payment-field">
                    <label>
                        Amount (₹) <span class="required">*</span>
                    </label>

                    <input type="number"
                           name="amount"
                           class="form-control"
                           step="0.01"
                           min="0.01"
                           value="{{ old('amount') }}"
                           placeholder="Enter payment amount"
                           required>

                    @error('amount')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- NOTES --}}
                <div class="col-md-12 payment-field">
                    <label>Notes</label>

                    <textarea name="notes"
                              class="form-control"
                              rows="3"
                              placeholder="Payment remarks">{{ old('notes') }}</textarea>

                    <div class="payment-hint">
                        Add any additional remarks related to this payment.
                    </div>
                </div>

            </div>

            <div class="payment-divider"></div>

            {{-- FORM ACTIONS --}}
            <div class="d-flex justify-content-end flex-wrap payment-actions"
                 style="gap:12px">

                <a href="{{ route('supplier-payments.index') }}"
                   class="btn payment-btn payment-btn-secondary">
                    <i class="fas fa-times mr-2"></i>
                    Cancel
                </a>

                <button type="submit"
                        class="btn payment-btn payment-btn-primary">
                    <i class="fas fa-save mr-2"></i>
                    Save Payment
                </button>

            </div>

        </form>

    </div>

</div>

@endsection