@extends('layouts.app')

@section('title', 'Edit Expense')
@section('page_title', 'Edit Expense')
@section('page_subtitle', 'Update expense details and payment information')

@section('content')

<style>
.expense-page {
    --exp-ink: #13112b;
    --exp-muted: #5c647d;
    --exp-cyan: #06b6d4;
    --exp-violet: #7c3aed;
    --exp-magenta: #ec4899;
    --exp-cobalt: #2563eb;
    --exp-border: #dde4ff;
    padding: 14px 5px 30px;
    color: var(--exp-ink);
    font-family: 'DM Sans', 'Manrope', sans-serif;
}

.expense-page * {
    box-sizing: border-box;
}

/* =========================
   3D TACTILE STUDIO HERO
========================= */
.expense-page .expense-hero {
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

.expense-page .expense-hero:before {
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

.expense-page .expense-hero:after {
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

.expense-page .hero-content {
    position: relative;
    z-index: 2;
}

.expense-page .hero-eyebrow {
    color: #e0f7fa;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
    margin-bottom: 8px;
    text-transform: uppercase;
}

.expense-page .hero-icon {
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

.expense-page .expense-hero h4 {
    font-family: 'Manrope', sans-serif;
    color: #fff;
    font-size: 24px;
    font-weight: 800;
    margin: 0 0 6px;
    letter-spacing: -0.35px;
}

.expense-page .expense-hero p {
    color: #cbd5e1;
    font-size: 12.5px;
    margin: 0;
}

/* =========================
   BUTTONS
========================= */
.expense-page .btn-expense-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    color: #fff !important;
    border: 1px solid rgba(255, 255, 255, 0.28);
    border-radius: 13px;
    padding: 10px 20px;
    font-size: 12px;
    font-weight: 800;
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    transition: all 0.22s ease;
    cursor: pointer;
}

.expense-page .btn-expense-primary:hover {
    color: #fff !important;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.expense-page .btn-expense-light {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    color: var(--exp-ink) !important;
    border: 1px solid var(--exp-border);
    border-radius: 13px;
    padding: 10px 18px;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none !important;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    transition: all 0.22s ease;
}

.expense-page .btn-expense-light:hover {
    background: #eef2ff;
    color: var(--exp-violet) !important;
    border-color: #c7d2fe;
    transform: translateY(-1px);
}

/* =========================
   MAIN FORM CARD
========================= */
.expense-page .expense-card {
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    overflow: hidden;
    transition: box-shadow 0.24s ease;
}

.expense-page .expense-card:hover {
    box-shadow:
        0 20px 38px -12px rgba(30, 27, 75, 0.18),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
}

.expense-page .expense-card-header {
    padding: 20px 24px;
    border-bottom: 1px solid var(--exp-border);
    background: linear-gradient(110deg, #ffffff, #f8faff);
}

.expense-page .expense-card-header h5 {
    font-family: 'Manrope', sans-serif;
    color: var(--exp-ink);
    font-size: 16px;
    font-weight: 800;
    margin: 0 0 4px;
}

.expense-page .expense-card-header p {
    color: var(--exp-muted);
    margin: 0;
    font-size: 11.5px;
    font-weight: 500;
}

.expense-page .expense-card-body {
    padding: 24px;
}

/* =========================
   SECTION HEADINGS
========================= */
.expense-page .expense-section-title {
    display: flex;
    align-items: center;
    font-family: 'Manrope', sans-serif;
    font-size: 14.5px;
    font-weight: 800;
    color: var(--exp-ink);
    margin: 8px 0 18px;
}

.expense-page .section-icon {
    width: 34px;
    height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #fff;
    margin-right: 10px;
    font-size: 13px;
    box-shadow:
        0 8px 16px -6px rgba(124, 58, 237, 0.48),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

/* =========================
   FORM FIELDS
========================= */
.expense-page .expense-label {
    display: block;
    font-size: 11.5px;
    font-weight: 800;
    color: var(--exp-ink);
    margin-bottom: 7px;
}

.expense-page .expense-control {
    display: block;
    width: 100%;
    min-height: 43px;
    border: 1px solid var(--exp-border);
    border-radius: 12px;
    padding: 10px 13px;
    color: var(--exp-ink);
    background: #fff;
    outline: none;
    font-size: 12.5px;
    font-weight: 600;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: all 0.2s ease;
}

.expense-page .expense-control:hover {
    border-color: #c7d2fe;
}

.expense-page .expense-control:focus {
    border-color: var(--exp-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
}

.expense-page .expense-control::placeholder {
    color: #94a3b8;
    font-weight: 500;
}

.expense-page textarea.expense-control {
    min-height: 108px;
    resize: vertical;
    line-height: 1.6;
}

.expense-page input[type="file"].expense-control {
    padding: 8px 11px;
    background: #f8faff;
}

.expense-page .expense-help {
    font-size: 11px;
    font-weight: 500;
    color: var(--exp-muted);
    margin-top: 6px;
    line-height: 1.6;
}

/* =========================
   CURRENT ATTACHMENT
========================= */
.expense-page .current-attachment {
    background: linear-gradient(145deg, #ffffff, #f8faff);
    border: 1px solid var(--exp-border);
    border-left: 4px solid var(--exp-violet);
    border-radius: 16px;
    padding: 17px;
    box-shadow: 0 8px 20px -10px rgba(30, 27, 75, 0.10);
}

.expense-page .attachment-icon {
    width: 44px;
    height: 44px;
    min-width: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 13px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #fff;
    font-size: 17px;
    box-shadow: 0 8px 16px -6px rgba(124, 58, 237, 0.45);
}

.expense-page .attachment-title {
    font-family: 'Manrope', sans-serif;
    font-size: 12.5px;
    color: var(--exp-ink);
    font-weight: 800;
}

.expense-page .attachment-description {
    font-size: 11px;
    font-weight: 500;
    color: var(--exp-muted);
    margin-top: 3px;
}

/* =========================
   REMOVE ATTACHMENT CHECKBOX
========================= */
.expense-page .custom-control-input:checked ~ .custom-control-label::before {
    background-color: #be185d;
    border-color: #be185d;
}

.expense-page .custom-control-label {
    font-size: 12px;
    font-weight: 700;
    color: #be185d !important;
    cursor: pointer;
}

.expense-page .attachment-empty {
    padding: 14px 16px;
    border-radius: 14px;
    background: #f8faff;
    border: 1px solid var(--exp-border);
    color: var(--exp-muted);
    font-size: 12px;
    font-weight: 600;
}

/* =========================
   FORM ACTIONS
========================= */
.expense-page .expense-actions {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    border-top: 1px solid var(--exp-border);
    padding-top: 22px;
    margin-top: 24px;
}

/* =========================
   VALIDATION ALERT
========================= */
.expense-page .alert {
    border-radius: 14px;
    font-size: 12.5px;
    font-weight: 600;
}

.expense-page .alert-danger {
    background: #fce7f3;
    color: #be185d;
    border: 1px solid #fbcfe8;
    border-left: 4px solid var(--exp-magenta);
    box-shadow: 0 8px 20px -12px rgba(190, 24, 93, 0.25);
}

.expense-page .alert ul {
    padding-left: 20px;
}

/* =========================
   RESPONSIVE
========================= */
@media(max-width: 767px) {
    .expense-page {
        padding: 10px 0 25px;
    }

    .expense-page .expense-hero {
        padding: 21px 18px;
        border-radius: 20px;
    }

    .expense-page .expense-hero h4 {
        font-size: 20px;
    }

    .expense-page .hero-icon {
        width: 44px;
        height: 44px;
        min-width: 44px;
        border-radius: 13px;
        font-size: 17px;
    }

    .expense-page .expense-card {
        border-radius: 20px;
    }

    .expense-page .expense-card-body {
        padding: 18px 16px;
    }

    .expense-page .expense-card-header {
        padding: 18px 16px;
    }

    .expense-page .expense-actions {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .expense-page .expense-actions > * {
        width: 100%;
        text-align: center;
    }

    .expense-page .current-attachment {
        padding: 14px;
    }
}
</style>

<div class="expense-page">

    {{-- 3D TACTILE STUDIO HERO --}}
    <div class="expense-hero">
        <div class="hero-content d-flex justify-content-between align-items-center flex-wrap">

            <div class="d-flex align-items-center">
                <div class="hero-icon mr-3">
                    <i class="fas fa-edit"></i>
                </div>

                <div>
                    <div class="hero-eyebrow">
                        <i class="fas fa-wallet mr-1"></i>
                        FINANCE &amp; EXPENSE STUDIO
                    </div>
                    <h4>Edit Expense</h4>
                    <p>Update expense details and payment information</p>
                </div>
            </div>

            <div class="mt-2 mt-md-0">
                <a href="{{ route('expenses.index') }}" class="btn-expense-light">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Expenses
                </a>
            </div>

        </div>
    </div>

    {{-- MAIN FORM CARD --}}
    <div class="expense-card">

        <div class="expense-card-header">
            <h5>
                <i class="fas fa-file-invoice-dollar mr-2" style="color:var(--exp-violet);"></i>
                Update Expense Information
            </h5>
            <p>Edit the expense information below and save your changes.</p>
        </div>

        <div class="expense-card-body">

            {{-- VALIDATION ERRORS --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        Please correct the following errors:
                    </strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('expenses.update', $expense) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- EXPENSE INFORMATION --}}
                <div class="expense-section-title">
                    <span class="section-icon">
                        <i class="fas fa-receipt"></i>
                    </span>
                    Expense Information
                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="expense-label">Expense Title *</label>
                        <input type="text"
                               name="title"
                               class="expense-control"
                               value="{{ old('title', $expense->title) }}"
                               placeholder="e.g. Shop Electricity Bill"
                               maxlength="150"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="expense-label">Expense Category *</label>
                        <select name="expense_category_id"
                                class="expense-control"
                                required>
                            <option value="">Select Category</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ (string) old('expense_category_id', $expense->expense_category_id) === (string) $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="expense-label">Amount (₹) *</label>
                        <input type="number"
                               name="amount"
                               class="expense-control"
                               value="{{ old('amount', $expense->amount) }}"
                               placeholder="Enter amount"
                               min="0.01"
                               step="0.01"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="expense-label">Expense Date *</label>
                        <input type="date"
                               name="expense_date"
                               class="expense-control"
                               value="{{ old('expense_date', optional($expense->expense_date)->format('Y-m-d')) }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="expense-label">Payment Mode *</label>
                        <select name="payment_mode"
                                class="expense-control"
                                required>
                            <option value="">Select Payment Mode</option>

                            @foreach ($paymentModes as $key => $mode)
                                <option value="{{ $key }}"
                                    {{ old('payment_mode', $expense->payment_mode) === $key ? 'selected' : '' }}>
                                    {{ $mode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="expense-label">Payment Reference</label>
                        <input type="text"
                               name="payment_reference"
                               class="expense-control"
                               value="{{ old('payment_reference', $expense->payment_reference) }}"
                               placeholder="Transaction ID / Cheque Number"
                               maxlength="100">
                    </div>

                </div>

                {{-- ATTACHMENT --}}
                <div class="expense-section-title mt-4">
                    <span class="section-icon">
                        <i class="fas fa-paperclip"></i>
                    </span>
                    Attachment
                </div>

                <div class="row">
                    <div class="col-12 mb-3">

                        @if ($expense->attachment)

                            <div class="current-attachment mb-3">

                                <div class="d-flex align-items-center">
                                    <div class="attachment-icon mr-3">
                                        <i class="fas fa-file-alt"></i>
                                    </div>

                                    <div>
                                        <div class="attachment-title">
                                            Existing Attachment
                                        </div>
                                        <div class="attachment-description">
                                            A file is currently attached to this expense.
                                        </div>
                                    </div>
                                </div>

                                <div class="custom-control custom-checkbox mt-3">
                                    <input type="checkbox"
                                           class="custom-control-input"
                                           id="remove_attachment"
                                           name="remove_attachment"
                                           value="1"
                                           {{ old('remove_attachment') ? 'checked' : '' }}>

                                    <label class="custom-control-label"
                                           for="remove_attachment">
                                        Remove existing attachment
                                    </label>
                                </div>

                            </div>

                        @else

                            <div class="attachment-empty mb-3">
                                <i class="fas fa-info-circle mr-2" style="color:var(--exp-violet);"></i>
                                No attachment currently uploaded.
                            </div>

                        @endif

                        <label class="expense-label">Upload New Attachment</label>

                        <input type="file"
                               name="attachment"
                               class="expense-control"
                               accept=".jpg,.jpeg,.png,.webp,.pdf">

                        <div class="expense-help">
                            <i class="fas fa-info-circle mr-1"></i>
                            Allowed formats: JPG, JPEG, PNG, WEBP, PDF. Maximum size: 5 MB.
                            Uploading a new file replaces the existing attachment.
                        </div>

                    </div>
                </div>

                {{-- ADDITIONAL INFORMATION --}}
                <div class="expense-section-title mt-4">
                    <span class="section-icon">
                        <i class="fas fa-align-left"></i>
                    </span>
                    Additional Information
                </div>

                <div class="row">
                    <div class="col-12 mb-3">
                        <label class="expense-label">Notes</label>

                        <textarea name="notes"
                                  class="expense-control"
                                  placeholder="Enter additional details..."
                                  maxlength="2000">{{ old('notes', $expense->notes) }}</textarea>

                        <div class="expense-help">
                            Add any additional information related to this expense.
                        </div>
                    </div>
                </div>

                {{-- ACTION BUTTONS --}}
                <div class="expense-actions">

                    <a href="{{ route('expenses.index') }}"
                       class="btn-expense-light">
                        <i class="fas fa-times mr-1"></i>
                        Cancel
                    </a>

                    <button type="submit" class="btn-expense-primary">
                        <i class="fas fa-save mr-1"></i>
                        Update Expense
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection