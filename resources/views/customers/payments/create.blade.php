@extends('layouts.app')

@section('title', 'Collect Customer Payment')
@section('page_title', 'Collect Customer Payment')
@section('page_subtitle', 'Record customer payment and generate receipt')

@section('content')

<style>
.payment-page {
    --cpay-ink: #13112b;
    --cpay-muted: #5c647d;
    --cpay-cyan: #06b6d4;
    --cpay-violet: #7c3aed;
    --cpay-magenta: #ec4899;
    --cpay-emerald: #10b981;
    --cpay-cobalt: #2563eb;
    --cpay-border: #dde4ff;

    color: var(--cpay-ink);
    font-family: 'DM Sans', 'Manrope', sans-serif;
    max-width: 1100px;
    margin: auto;
    padding-bottom: 28px;
}

.payment-page * {
    box-sizing: border-box;
}

/* 3D TACTILE STUDIO HERO BANNER */
.payment-page .payment-hero {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    min-height: 148px;
    padding: 27px 30px;
    margin-bottom: 24px;
    overflow: hidden;
    border-radius: 24px;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
}

.payment-page .payment-hero:before {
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

.payment-page .payment-hero:after {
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

.payment-page .payment-hero-content {
    position: relative;
    z-index: 2;
}

.payment-page .payment-hero-kicker {
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
    color: #e0f7fa;
    margin-bottom: 6px;
}

.payment-page .payment-hero h2 {
    font-family: 'Manrope', sans-serif;
    margin: 0 0 8px;
    color: #ffffff;
    font-size: 23px;
    font-weight: 800;
    letter-spacing: -0.35px;
}

.payment-page .payment-hero p {
    margin: 0;
    color: #cbd5e1;
    font-size: 12.5px;
    letter-spacing: 0.2px;
}

.payment-page .payment-hero-icon {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 68px;
    height: 68px;
    color: #ffffff;
    font-size: 25px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.35);
    border-radius: 20px;
    box-shadow:
        0 12px 24px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

/* MAIN CARD */
.payment-page .payment-card {
    position: relative;
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    padding: 26px 28px;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    overflow: hidden;
    transition: box-shadow 0.24s ease;
}

.payment-page .payment-card:hover {
    box-shadow:
        0 20px 38px -12px rgba(30, 27, 75, 0.18),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
}

/* 3D TACTILE CLAY CUSTOMER INFORMATION */
.payment-page .payment-customer {
    position: relative;
    padding: 20px 24px;
    margin-bottom: 26px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 20px;
    background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
    box-shadow:
        0 12px 24px -10px rgba(30, 27, 75, 0.12),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
    overflow: hidden;
    isolation: isolate;
}

.payment-page .payment-customer:after {
    content: "";
    position: absolute;
    z-index: -1;
    width: 110px;
    height: 110px;
    right: -28px;
    bottom: -36px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.42);
    pointer-events: none;
}

.payment-page .payment-customer h4 {
    font-family: 'Manrope', sans-serif;
    margin: 0 0 11px;
    font-weight: 800;
    color: var(--cpay-ink);
    font-size: 18px;
}

.payment-page .payment-customer h4 i {
    color: var(--cpay-violet);
}

.payment-page .customer-detail {
    display: inline-block;
    margin: 4px 22px 0 0;
    color: var(--cpay-muted);
    font-size: 12px;
    font-weight: 600;
}

.payment-page .customer-detail strong {
    color: var(--cpay-ink);
    font-weight: 800;
}

/* SECTION HEADING */
.payment-page .payment-section-title {
    font-family: 'Manrope', sans-serif;
    display: flex;
    align-items: center;
    margin-bottom: 22px;
    padding-bottom: 14px;
    color: var(--cpay-ink);
    font-size: 15px;
    font-weight: 800;
    border-bottom: 1px solid #e0e7ff;
    letter-spacing: -0.1px;
}

.payment-page .payment-section-title i {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    margin-right: 12px;
    color: #ffffff;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    border-radius: 13px;
    font-size: 14px;
    box-shadow:
        0 8px 16px -6px rgba(124, 58, 237, 0.48),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

/* FORM */
.payment-page .payment-label {
    display: block;
    margin-bottom: 7px;
    color: var(--cpay-ink);
    font-size: 11.5px;
    font-weight: 800;
}

.payment-page .payment-input {
    width: 100%;
    min-height: 43px;
    padding: 10px 13px;
    color: var(--cpay-ink);
    background: #ffffff;
    border: 1px solid var(--cpay-border);
    border-radius: 12px;
    font-size: 12.5px;
    font-weight: 600;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: all 0.2s ease;
}

.payment-page .payment-input:hover {
    border-color: #c7d2fe;
}

.payment-page .payment-input:focus {
    color: var(--cpay-ink);
    background: #ffffff;
    border-color: var(--cpay-violet);
    outline: none;
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
}

.payment-page .payment-input::placeholder {
    color: #94a3b8;
    font-size: 11.5px;
    font-weight: 500;
}

.payment-page textarea.payment-input {
    min-height: 95px;
    resize: vertical;
}

/* AMOUNT FIELD */
.payment-page .amount-input-wrapper {
    position: relative;
}

.payment-page .amount-input-wrapper .currency-symbol {
    position: absolute;
    top: 50%;
    left: 14px;
    transform: translateY(-50%);
    color: var(--cpay-violet);
    font-weight: 800;
    font-size: 13px;
    z-index: 2;
}

.payment-page .amount-input-wrapper input {
    padding-left: 32px;
}

/* ERROR */
.payment-page .payment-error {
    border: 1px solid #fbcfe8;
    border-left: 4px solid var(--cpay-magenta);
    border-radius: 14px;
    background: #fce7f3;
    color: #be185d;
    padding: 15px 18px;
    margin-bottom: 20px;
    box-shadow: 0 8px 20px -12px rgba(190, 24, 93, 0.25);
    font-size: 12.5px;
}

.payment-page .payment-error strong {
    color: #be185d;
    font-weight: 800;
}

.payment-page .payment-error ul {
    padding-left: 20px;
    color: #be185d;
}

/* FORM FOOTER */
.payment-page .payment-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 10px;
    padding-top: 22px;
    border-top: 1px solid #e0e7ff;
}

/* PRIMARY BUTTON */
.payment-page .payment-submit {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 11px 24px;
    color: #ffffff;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    border: 1px solid rgba(255, 255, 255, 0.28);
    border-radius: 13px;
    font-size: 12.5px;
    font-weight: 800;
    cursor: pointer;
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
        inset 0 -2px 4px rgba(30, 27, 75, 0.25);
    transition: all 0.22s ease;
}

.payment-page .payment-submit:hover {
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.payment-page .payment-submit:active {
    transform: translateY(1px);
}

/* BACK BUTTON */
.payment-page .payment-cancel {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 11px 21px;
    color: var(--cpay-ink) !important;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    border: 1px solid var(--cpay-border);
    border-radius: 13px;
    font-size: 12.5px;
    font-weight: 800;
    text-decoration: none !important;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    transition: all 0.2s ease;
}

.payment-page .payment-cancel:hover {
    color: var(--cpay-violet) !important;
    background: #eef2ff;
    border-color: #c7d2fe;
    transform: translateY(-1px);
}

/* RESPONSIVE */
@media (max-width: 767px) {
    .payment-page {
        padding: 0 5px 22px;
    }

    .payment-page .payment-hero {
        min-height: 124px;
        padding: 21px 19px;
        border-radius: 20px;
    }

    .payment-page .payment-hero h2 {
        font-size: 19px;
    }

    .payment-page .payment-hero p {
        max-width: 225px;
        line-height: 1.6;
    }

    .payment-page .payment-hero-icon {
        width: 56px;
        height: 56px;
        font-size: 21px;
        border-radius: 16px;
    }

    .payment-page .payment-card {
        padding: 19px 16px;
        border-radius: 20px;
    }

    .payment-page .payment-customer {
        padding: 18px;
        border-radius: 16px;
    }

    .payment-page .payment-customer h4 {
        font-size: 17px;
    }

    .payment-page .customer-detail {
        display: block;
        margin: 7px 0 0;
    }

    .payment-page .payment-actions {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .payment-page .payment-submit,
    .payment-page .payment-cancel {
        width: 100%;
    }
}
</style>

<div class="payment-page">

    {{-- 3D TACTILE STUDIO HERO BANNER --}}
    <div class="payment-hero">

        <div class="payment-hero-content">
            <div class="payment-hero-kicker">
                CUSTOMER MANAGEMENT / PAYMENT COLLECTION
            </div>

            <h2>
                <i class="fas fa-money-check-alt mr-2"></i>
                Collect Customer Payment
            </h2>

            <p>
                Record customer payment and generate receipt
            </p>
        </div>

        <div class="payment-hero-icon">
            <i class="fas fa-wallet"></i>
        </div>

    </div>

    <div class="payment-card">

        {{-- CUSTOMER INFORMATION --}}
        <div class="payment-customer">

            <h4>
                <i class="fas fa-user-circle mr-2"></i>
                {{ $customer->name }}
            </h4>

            <div class="customer-detail">
                <strong>Customer Code:</strong>
                {{ $customer->customer_code ?? 'N/A' }}
            </div>

            <div class="customer-detail">
                <strong>Phone:</strong>
                {{ $customer->phone ?? 'N/A' }}
            </div>

        </div>

        {{-- ERRORS --}}
        @if($errors->any())
            <div class="alert alert-danger payment-error">
                <strong>
                    <i class="fas fa-exclamation-circle mr-1"></i>
                    Please correct the following:
                </strong>

                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- PAYMENT FORM --}}
        <form action="{{ route('customers.payments.store', $customer->id) }}"
              method="POST">

            @csrf

            <div class="payment-section-title">
                <i class="fas fa-money-check-alt"></i>
                Payment Details
            </div>

            <div class="row">

                {{-- PAYMENT DATE --}}
                <div class="col-md-6 mb-4">

                    <label class="payment-label">
                        Payment Date *
                    </label>

                    <input type="date"
                           name="payment_date"
                           class="form-control payment-input"
                           value="{{ old('payment_date', date('Y-m-d')) }}"
                           required>

                </div>

                {{-- PAYMENT METHOD --}}
                <div class="col-md-6 mb-4">

                    <label class="payment-label">
                        Payment Method *
                    </label>

                    <select name="payment_method"
                            class="form-control payment-input"
                            required>

                        <option value="">Select Method</option>

                        <option value="cash"
                            {{ old('payment_method') == 'cash' ? 'selected' : '' }}>
                            Cash
                        </option>

                        <option value="upi"
                            {{ old('payment_method') == 'upi' ? 'selected' : '' }}>
                            UPI
                        </option>

                        <option value="bank"
                            {{ old('payment_method') == 'bank' ? 'selected' : '' }}>
                            Bank Transfer
                        </option>

                        <option value="card"
                            {{ old('payment_method') == 'card' ? 'selected' : '' }}>
                            Card
                        </option>

                        <option value="cheque"
                            {{ old('payment_method') == 'cheque' ? 'selected' : '' }}>
                            Cheque
                        </option>

                    </select>

                </div>

                {{-- AMOUNT --}}
                <div class="col-md-6 mb-4">

                    <label class="payment-label">
                        Payment Amount (₹) *
                    </label>

                    <div class="amount-input-wrapper">

                        <span class="currency-symbol">₹</span>

                        <input type="number"
                               name="amount"
                               class="form-control payment-input"
                               min="0.01"
                               step="0.01"
                               value="{{ old('amount') }}"
                               placeholder="Enter amount"
                               required>

                    </div>

                </div>

                {{-- TRANSACTION REFERENCE --}}
                <div class="col-md-6 mb-4">

                    <label class="payment-label">
                        Transaction Reference
                    </label>

                    <input type="text"
                           name="transaction_reference"
                           class="form-control payment-input"
                           value="{{ old('transaction_reference') }}"
                           placeholder="UPI ID / Cheque No. / Bank Ref.">

                </div>

                {{-- NOTES --}}
                <div class="col-md-12 mb-4">

                    <label class="payment-label">
                        Notes
                    </label>

                    <textarea name="notes"
                              class="form-control payment-input"
                              rows="3"
                              placeholder="Payment remarks">{{ old('notes') }}</textarea>

                </div>

            </div>

            {{-- ACTIONS --}}
            <div class="payment-actions">

                <a href="{{ route('customers.ledger', $customer->id) }}"
                   class="btn payment-cancel">

                    <i class="fas fa-arrow-left mr-1"></i>
                    Back to Ledger

                </a>

                <button type="submit" class="payment-submit">

                    <i class="fas fa-check-circle mr-1"></i>
                    Collect Payment

                </button>

            </div>

        </form>

    </div>

</div>

@endsection