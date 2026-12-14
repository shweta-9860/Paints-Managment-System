@extends('layouts.app')

@section('title', 'Add Expense | ZapPaintPro')
@section('page_title', 'Add New Expense')
@section('page_subtitle', 'Record a new shop expense')

@section('content')

<style>
.expense-form-page {
    --ef-ink: #13112b;
    --ef-muted: #5c647d;
    --ef-cyan: #06b6d4;
    --ef-violet: #7c3aed;
    --ef-magenta: #ec4899;
    --ef-cobalt: #2563eb;
    --ef-border: #dde4ff;
    padding: 14px 5px 30px;
    color: var(--ef-ink);
    font-family: 'DM Sans', 'Manrope', sans-serif;
}

.expense-form-page * {
    box-sizing: border-box;
}

/* 3D TACTILE STUDIO HERO */
.expense-form-page .expense-hero {
    position: relative;
    overflow: hidden;
    padding: 27px 30px;
    margin-bottom: 24px;
    border-radius: 24px;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
}

.expense-form-page .expense-hero:before {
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

.expense-form-page .expense-hero:after {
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

.expense-form-page .hero-content {
    position: relative;
    z-index: 2;
}

.expense-form-page .hero-eyebrow {
    color: #e0f7fa;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
    margin-bottom: 8px;
    text-transform: uppercase;
}

.expense-form-page .hero-icon {
    width: 48px;
    height: 48px;
    min-width: 48px;
    border-radius: 15px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.35);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 19px;
    box-shadow:
        0 10px 20px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.expense-form-page .expense-hero h4 {
    font-family: 'Manrope', sans-serif;
    color: #fff;
    font-size: 24px;
    font-weight: 800;
    margin: 0 0 6px;
    letter-spacing: -0.35px;
}

.expense-form-page .expense-hero p {
    color: #cbd5e1;
    font-size: 12.5px;
    margin: 0;
}

.expense-form-page .btn-hero-back {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    color: var(--ef-ink) !important;
    border: 1px solid var(--ef-border);
    border-radius: 13px;
    padding: 10px 18px;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none !important;
    transition: all 0.22s ease;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.12);
}

.expense-form-page .btn-hero-back:hover {
    background: #eef2ff;
    color: var(--ef-violet) !important;
    border-color: #c7d2fe;
    transform: translateY(-1px);
}

/* MAIN CARD */
.expense-form-page .form-card {
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    overflow: hidden;
    transition: box-shadow 0.24s ease;
}

.expense-form-page .form-card:hover {
    box-shadow:
        0 20px 38px -12px rgba(30, 27, 75, 0.18),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
}

.expense-form-page .form-heading {
    padding: 20px 24px;
    border-bottom: 1px solid var(--ef-border);
    background: linear-gradient(110deg, #ffffff, #f8faff);
}

.expense-form-page .heading-icon {
    width: 40px;
    height: 40px;
    min-width: 40px;
    border-radius: 13px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #fff;
    font-size: 15px;
    box-shadow:
        0 8px 16px -6px rgba(124, 58, 237, 0.48),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    margin-right: 12px;
}

.expense-form-page .form-heading h5 {
    font-family: 'Manrope', sans-serif;
    font-size: 16px;
    font-weight: 800;
    margin: 0 0 3px;
    color: var(--ef-ink);
}

.expense-form-page .form-heading small {
    font-size: 11.5px;
    font-weight: 500;
    color: var(--ef-muted);
}

.expense-form-page .form-body {
    padding: 24px;
}

/* SECTION LABEL */
.expense-form-page .section-label {
    display: flex;
    align-items: center;
    font-family: 'Manrope', sans-serif;
    font-size: 14.5px;
    font-weight: 800;
    color: var(--ef-ink);
    margin-bottom: 18px;
}

.expense-form-page .section-label i {
    width: 34px;
    height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    margin-right: 10px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #fff;
    font-size: 13px;
    box-shadow:
        0 8px 16px -6px rgba(124, 58, 237, 0.48),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

/* FORM CONTROLS */
.expense-form-page label {
    display: block;
    color: var(--ef-ink);
    font-size: 11.5px;
    font-weight: 800;
    margin-bottom: 7px;
}

.expense-form-page .required {
    color: var(--ef-magenta);
    font-weight: 800;
}

.expense-form-page .form-control {
    height: 43px;
    border: 1px solid var(--ef-border);
    border-radius: 12px;
    font-size: 12.5px;
    font-weight: 600;
    color: var(--ef-ink);
    background: #fff;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: all 0.2s ease;
}

.expense-form-page .form-control:hover {
    border-color: #c7d2fe;
}

.expense-form-page .form-control:focus {
    border-color: var(--ef-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    outline: none;
}

.expense-form-page .form-control::placeholder {
    color: #94a3b8;
    font-weight: 500;
}

.expense-form-page textarea.form-control {
    height: auto;
    min-height: 110px;
    padding-top: 11px;
    resize: vertical;
}

.expense-form-page .input-group-text {
    background: #f5f7ff;
    border: 1px solid var(--ef-border);
    border-right: 0;
    border-radius: 12px 0 0 12px;
    color: var(--ef-violet);
    font-weight: 800;
    font-size: 13px;
    padding: 0 15px;
}

.expense-form-page .input-group .form-control {
    border-radius: 0 12px 12px 0;
}

/* UPLOAD */
.expense-form-page .upload-box {
    border: 1.5px dashed #c7d2fe;
    border-radius: 16px;
    padding: 20px 18px;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    text-align: center;
    box-shadow: 0 8px 20px -10px rgba(30, 27, 75, 0.08);
    transition: all 0.22s ease;
}

.expense-form-page .upload-box:hover {
    border-color: var(--ef-violet);
    background: #f8faff;
    box-shadow: 0 12px 24px -10px rgba(30, 27, 75, 0.12);
}

.expense-form-page .upload-icon {
    width: 44px;
    height: 44px;
    margin: 0 auto 10px;
    border-radius: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #fff;
    font-size: 17px;
    box-shadow: 0 8px 16px -6px rgba(124, 58, 237, 0.45);
}

.expense-form-page .upload-box .form-control {
    background: #fff;
    height: auto;
    padding: 8px 10px;
}

/* BUTTONS */
.expense-form-page .btn-save {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 44px;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    border: 1px solid rgba(255, 255, 255, 0.28);
    border-radius: 13px;
    color: #fff !important;
    padding: 11px 22px;
    font-size: 12px;
    font-weight: 800;
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    transition: all 0.22s ease;
    cursor: pointer;
}

.expense-form-page .btn-save:hover {
    color: #fff !important;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.expense-form-page .btn-save:active {
    transform: translateY(1px);
}

.expense-form-page .btn-cancel {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 44px;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    color: var(--ef-ink) !important;
    border: 1px solid var(--ef-border);
    border-radius: 13px;
    padding: 11px 20px;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none !important;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    transition: all 0.22s ease;
}

.expense-form-page .btn-cancel:hover {
    background: #eef2ff;
    color: var(--ef-violet) !important;
    border-color: #c7d2fe;
    transform: translateY(-1px);
}

/* INFO PANEL */
.expense-form-page .form-note {
    background: linear-gradient(145deg, #ffffff, #f8faff);
    border: 1px solid var(--ef-border);
    border-left: 4px solid var(--ef-violet);
    border-radius: 14px;
    padding: 13px 15px;
    color: var(--ef-muted);
    font-size: 11.5px;
    font-weight: 500;
    line-height: 1.65;
}

.expense-form-page .form-note i {
    color: var(--ef-violet);
}

/* DIVIDER */
.expense-form-page hr {
    border-top: 1px solid var(--ef-border);
    margin-top: 22px;
    margin-bottom: 22px;
}

/* VALIDATION */
.expense-form-page .alert-danger {
    background: #fce7f3;
    color: #be185d;
    border: 1px solid #fbcfe8;
    border-left: 4px solid var(--ef-magenta);
    border-radius: 14px;
    box-shadow: 0 8px 20px -12px rgba(190, 24, 93, 0.25);
    font-size: 12.5px;
    font-weight: 600;
}

.expense-form-page .alert-danger ul {
    padding-left: 20px;
}

.expense-form-page .invalid-feedback,
.expense-form-page .text-danger {
    font-size: 11px;
    font-weight: 600;
}

/* RESPONSIVE */
@media(max-width: 767px) {
    .expense-form-page {
        padding: 10px 0 25px;
    }

    .expense-form-page .expense-hero {
        padding: 21px 18px;
        border-radius: 20px;
    }

    .expense-form-page .expense-hero h4 {
        font-size: 20px;
    }

    .expense-form-page .hero-icon {
        width: 44px;
        height: 44px;
        min-width: 44px;
        border-radius: 13px;
        font-size: 17px;
    }

    .expense-form-page .form-card {
        border-radius: 20px;
    }

    .expense-form-page .form-body {
        padding: 18px 16px;
    }

    .expense-form-page .form-heading {
        padding: 18px 16px;
    }

    .expense-form-page .btn-hero-back {
        margin-top: 15px;
        width: 100%;
    }
}
</style>

<div class="expense-form-page">

    {{-- 3D TACTILE STUDIO HERO BANNER --}}
    <div class="expense-hero">
        <div class="hero-content d-flex justify-content-between align-items-center flex-wrap">

            <div class="d-flex align-items-center">
                <div class="hero-icon mr-3">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>

                <div>
                    <div class="hero-eyebrow">
                        <i class="fas fa-wallet mr-1"></i>
                        FINANCE &amp; EXPENSE STUDIO
                    </div>
                    <h4>Add New Expense</h4>
                    <p>Record and manage your shop business expenses</p>
                </div>
            </div>

            <a href="{{ route('expenses.index') }}" class="btn-hero-back">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Expenses
            </a>

        </div>
    </div>

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="alert alert-danger mb-4">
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

    {{-- FORM CARD --}}
    <div class="form-card">

        <div class="form-heading d-flex align-items-center">
            <div class="heading-icon">
                <i class="fas fa-receipt"></i>
            </div>

            <div>
                <h5>New Expense Entry</h5>
                <small>Fields marked with * are mandatory</small>
            </div>
        </div>

        <form action="{{ route('expenses.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="form-body">

                {{-- BASIC INFORMATION --}}
                <div class="section-label">
                    <i class="fas fa-info-circle"></i>
                    Basic Information
                </div>

                <div class="row">

                    <div class="col-md-6 mb-4">
                        <label>
                            Expense Title <span class="required">*</span>
                        </label>

                        <input type="text"
                               name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}"
                               placeholder="e.g. Shop electricity bill"
                               maxlength="150"
                               required>

                        @error('title')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-4">
                        <label>
                            Expense Category <span class="required">*</span>
                        </label>

                        <select name="expense_category_id"
                                class="form-control @error('expense_category_id') is-invalid @enderror"
                                required>

                            <option value="">Select Category</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('expense_category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('expense_category_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-4">
                        <label>
                            Expense Amount <span class="required">*</span>
                        </label>

                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">₹</span>
                            </div>

                            <input type="number"
                                   name="amount"
                                   class="form-control @error('amount') is-invalid @enderror"
                                   value="{{ old('amount') }}"
                                   placeholder="0.00"
                                   min="0.01"
                                   max="999999999999.99"
                                   step="0.01"
                                   required>
                        </div>

                        @error('amount')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-4">
                        <label>
                            Expense Date <span class="required">*</span>
                        </label>

                        <input type="date"
                               name="expense_date"
                               class="form-control @error('expense_date') is-invalid @enderror"
                               value="{{ old('expense_date', now()->format('Y-m-d')) }}"
                               required>

                        @error('expense_date')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <hr>

                {{-- PAYMENT INFORMATION --}}
                <div class="section-label">
                    <i class="fas fa-credit-card"></i>
                    Payment Information
                </div>

                <div class="row">

                    <div class="col-md-6 mb-4">
                        <label>
                            Payment Mode <span class="required">*</span>
                        </label>

                        <select name="payment_mode"
                                class="form-control @error('payment_mode') is-invalid @enderror"
                                required>

                            <option value="">Select Payment Mode</option>

                            @foreach($paymentModes as $key => $label)
                                <option value="{{ $key }}"
                                    {{ old('payment_mode') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach

                        </select>

                        @error('payment_mode')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-4">
                        <label>Payment Reference</label>

                        <input type="text"
                               name="payment_reference"
                               class="form-control"
                               value="{{ old('payment_reference') }}"
                               placeholder="Transaction ID / Cheque Number"
                               maxlength="100">
                    </div>

                </div>

                <hr>

                {{-- ATTACHMENT AND NOTES --}}
                <div class="section-label">
                    <i class="fas fa-paperclip"></i>
                    Attachment &amp; Notes
                </div>

                <div class="row">

                    <div class="col-md-6 mb-4">
                        <label>Upload Receipt / Bill</label>

                        <div class="upload-box">

                            <div class="upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>

                            <strong class="d-block"
                                    style="font-size:12.5px;color:var(--ef-ink);">
                                Upload Expense Receipt
                            </strong>

                            <small class="text-muted d-block mt-1">
                                Select receipt or bill from your device
                            </small>

                            <input type="file"
                                   name="attachment"
                                   class="form-control mt-3 @error('attachment') is-invalid @enderror"
                                   accept=".jpg,.jpeg,.png,.webp,.pdf">

                            <small class="text-muted d-block mt-2">
                                JPG, PNG, WEBP or PDF. Maximum 5 MB.
                            </small>

                        </div>

                        @error('attachment')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-4">
                        <label>Additional Notes</label>

                        <textarea name="notes"
                                  class="form-control @error('notes') is-invalid @enderror"
                                  rows="5"
                                  maxlength="2000"
                                  placeholder="Enter any additional expense details...">{{ old('notes') }}</textarea>

                        @error('notes')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <div class="form-note mb-4">
                    <i class="fas fa-lightbulb mr-2"></i>
                    <strong>Tip:</strong>
                    Add the correct expense category, payment details and receipt
                    to maintain accurate shop expense records.
                </div>

                <hr class="my-3">

                {{-- ACTION BUTTONS --}}
                <div class="d-flex justify-content-end flex-wrap">

                    <a href="{{ route('expenses.index') }}"
                       class="btn-cancel mr-2 mb-2">
                        <i class="fas fa-times mr-1"></i>
                        Cancel
                    </a>

                    <button type="submit" class="btn-save mb-2">
                        <i class="fas fa-check-circle mr-2"></i>
                        Save Expense
                    </button>

                </div>

            </div>
        </form>

    </div>

</div>

@endsection