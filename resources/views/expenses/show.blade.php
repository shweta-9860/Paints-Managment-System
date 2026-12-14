@extends('layouts.app')

@section('title', 'Expense Details')
@section('page_title', 'Expense Details')
@section('page_subtitle', 'View complete expense transaction information')

@section('content')

<style>
.expense-detail-page {
    --ed-ink: #13112b;
    --ed-muted: #5c647d;
    --ed-cyan: #06b6d4;
    --ed-violet: #7c3aed;
    --ed-magenta: #ec4899;
    --ed-emerald: #10b981;
    --ed-cobalt: #2563eb;
    --ed-border: #dde4ff;
    padding: 14px 5px 30px;
    color: var(--ed-ink);
    font-family: 'DM Sans', 'Manrope', sans-serif;
}

.expense-detail-page * {
    box-sizing: border-box;
}

/* =========================
   3D TACTILE STUDIO HERO
========================= */
.expense-detail-page .detail-hero {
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

.expense-detail-page .detail-hero:before {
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

.expense-detail-page .detail-hero:after {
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

.expense-detail-page .hero-content {
    position: relative;
    z-index: 2;
}

.expense-detail-page .hero-eyebrow {
    color: #e0f7fa;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
    margin-bottom: 8px;
    text-transform: uppercase;
}

.expense-detail-page .hero-icon {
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

.expense-detail-page .detail-hero h4 {
    font-family: 'Manrope', sans-serif;
    color: #fff;
    font-size: 24px;
    font-weight: 800;
    margin: 0 0 6px;
    letter-spacing: -0.35px;
}

.expense-detail-page .detail-hero p {
    color: #cbd5e1;
    font-size: 12.5px;
    margin: 0;
}

/* =========================
   BUTTONS
========================= */
.expense-detail-page .detail-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    padding: 10px 18px;
    border-radius: 13px;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none !important;
    margin-left: 8px;
    transition: all 0.22s ease;
}

.expense-detail-page .btn-primary-detail {
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    color: #fff !important;
    border: 1px solid rgba(255, 255, 255, 0.28);
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
}

.expense-detail-page .btn-primary-detail:hover {
    color: #fff !important;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.expense-detail-page .btn-light-detail {
    background: linear-gradient(145deg, #ffffff, #f8faff);
    color: var(--ed-ink) !important;
    border: 1px solid var(--ed-border);
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
}

.expense-detail-page .btn-light-detail:hover {
    background: #eef2ff;
    color: var(--ed-violet) !important;
    border-color: #c7d2fe;
    transform: translateY(-1px);
}

/* =========================
   MAIN DETAIL CARD
========================= */
.expense-detail-page .detail-card {
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    overflow: hidden;
    transition: box-shadow 0.24s ease;
}

.expense-detail-page .detail-card:hover {
    box-shadow:
        0 20px 38px -12px rgba(30, 27, 75, 0.18),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
}

.expense-detail-page .detail-header {
    padding: 20px 24px;
    background: linear-gradient(110deg, #ffffff, #f8faff);
    border-bottom: 1px solid var(--ed-border);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.expense-detail-page .detail-header h5 {
    font-family: 'Manrope', sans-serif;
    color: var(--ed-ink);
    font-size: 16px;
    font-weight: 800;
    margin: 0 0 4px;
}

.expense-detail-page .detail-header p {
    color: var(--ed-muted);
    font-size: 11.5px;
    font-weight: 500;
    margin: 0;
}

.expense-detail-page .record-pill {
    display: inline-flex;
    align-items: center;
    background: #f5f7ff;
    color: var(--ed-violet);
    border: 1px solid #ddd6fe;
    border-radius: 10px;
    padding: 7px 12px;
    font-size: 11px;
    font-weight: 800;
}

.expense-detail-page .detail-body {
    padding: 24px;
}

/* =========================
   AMOUNT CARD
========================= */
.expense-detail-page .amount-card {
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    color: #fff;
    padding: 24px 26px;
    border-radius: 22px;
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow:
        0 18px 34px -12px rgba(19, 17, 43, 0.30),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    margin-bottom: 24px;
}

.expense-detail-page .amount-card:before {
    content: "";
    position: absolute;
    width: 210px;
    height: 210px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(6, 182, 212, 0.25), transparent 70%);
    right: 85px;
    top: -105px;
    pointer-events: none;
}

.expense-detail-page .amount-card:after {
    content: "";
    position: absolute;
    width: 170px;
    height: 170px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(236, 72, 153, 0.22), transparent 70%);
    right: -30px;
    bottom: -85px;
    pointer-events: none;
}

.expense-detail-page .amount-content {
    position: relative;
    z-index: 2;
}

.expense-detail-page .amount-label {
    font-size: 10.5px;
    color: #cbd5e1;
    font-weight: 800;
    letter-spacing: 0.75px;
    text-transform: uppercase;
}

.expense-detail-page .amount-value {
    font-family: 'Manrope', sans-serif;
    font-size: 32px;
    font-weight: 800;
    color: #fff;
    margin-top: 5px;
    letter-spacing: -0.6px;
}

.expense-detail-page .amount-date {
    color: #e0f7fa;
    font-size: 12px;
    font-weight: 600;
    margin-top: 9px;
}

.expense-detail-page .amount-tag {
    display: inline-flex;
    align-items: center;
    background: #d1fae5;
    border: 1px solid #a7f3d0;
    color: #065f46;
    border-radius: 20px;
    padding: 6px 12px;
    font-size: 10.5px;
    font-weight: 800;
}

/* =========================
   SECTION TITLES
========================= */
.expense-detail-page .detail-section-title {
    display: flex;
    align-items: center;
    font-family: 'Manrope', sans-serif;
    font-size: 14.5px;
    font-weight: 800;
    color: var(--ed-ink);
    margin: 22px 0 16px;
}

.expense-detail-page .section-icon {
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
   DETAIL ITEMS
========================= */
.expense-detail-page .detail-item {
    position: relative;
    padding: 16px;
    border: 1px solid var(--ed-border);
    border-radius: 16px;
    height: 100%;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    box-shadow: 0 8px 20px -10px rgba(30, 27, 75, 0.08);
    transition: all 0.22s ease;
}

.expense-detail-page .detail-item:hover {
    transform: translateY(-3px);
    border-color: #c7d2fe;
    box-shadow: 0 14px 26px -10px rgba(30, 27, 75, 0.14);
}

.expense-detail-page .detail-item .detail-label {
    color: var(--ed-muted);
    font-size: 10.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    margin-bottom: 7px;
}

.expense-detail-page .detail-item .detail-value {
    font-family: 'Manrope', sans-serif;
    color: var(--ed-ink);
    font-size: 13px;
    font-weight: 800;
    overflow-wrap: anywhere;
}

.expense-detail-page .detail-item .detail-value i {
    color: var(--ed-violet);
    margin-right: 6px;
}

/* =========================
   ATTACHMENT
========================= */
.expense-detail-page .attachment-box {
    padding: 18px;
    border: 1px dashed #c7d2fe;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    border-radius: 16px;
    box-shadow: 0 8px 20px -10px rgba(30, 27, 75, 0.08);
}

.expense-detail-page .attachment-icon {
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

.expense-detail-page .attachment-title {
    font-family: 'Manrope', sans-serif;
    color: var(--ed-ink);
    font-size: 13px;
    font-weight: 800;
}

.expense-detail-page .attachment-description {
    color: var(--ed-muted);
    font-size: 11.5px;
    font-weight: 500;
    margin-top: 3px;
}

.expense-detail-page .uploaded-pill {
    display: inline-flex;
    align-items: center;
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #a7f3d0;
    border-radius: 20px;
    padding: 5px 11px;
    font-size: 10.5px;
    font-weight: 800;
}

/* =========================
   NOTES
========================= */
.expense-detail-page .notes-box {
    padding: 17px 19px;
    background: linear-gradient(145deg, #ffffff 0%, #fef3c7 100%);
    border: 1px solid #fde68a;
    border-left: 4px solid #f59e0b;
    border-radius: 16px;
    color: var(--ed-ink);
    font-size: 12.5px;
    font-weight: 500;
    line-height: 1.75;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
    box-shadow: 0 8px 20px -12px rgba(245, 158, 11, 0.22);
}

/* =========================
   RESPONSIVE
========================= */
@media(max-width: 767px) {
    .expense-detail-page {
        padding: 10px 0 25px;
    }

    .expense-detail-page .detail-hero {
        padding: 21px 18px;
        border-radius: 20px;
    }

    .expense-detail-page .detail-hero h4 {
        font-size: 20px;
    }

    .expense-detail-page .hero-icon {
        width: 44px;
        height: 44px;
        min-width: 44px;
        border-radius: 13px;
        font-size: 17px;
    }

    .expense-detail-page .detail-card {
        border-radius: 20px;
    }

    .expense-detail-page .detail-header {
        padding: 18px 16px;
    }

    .expense-detail-page .detail-body {
        padding: 18px 16px;
    }

    .expense-detail-page .detail-header .detail-actions {
        width: 100%;
        display: flex;
        flex-wrap: wrap;
    }

    .expense-detail-page .detail-actions .detail-btn {
        margin: 6px 6px 0 0;
    }

    .expense-detail-page .amount-card {
        padding: 20px 18px;
        border-radius: 18px;
    }

    .expense-detail-page .amount-value {
        font-size: 27px;
    }
}
</style>

<div class="expense-detail-page">

    {{-- 3D TACTILE STUDIO HERO --}}
    <div class="detail-hero">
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
                    <h4>Expense Details</h4>
                    <p>View complete expense transaction information</p>
                </div>
            </div>

            <div class="detail-actions mt-2 mt-md-0">

                <a href="{{ route('expenses.index') }}"
                   class="detail-btn btn-light-detail">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Back
                </a>

                <a href="{{ route('expenses.edit', $expense) }}"
                   class="detail-btn btn-primary-detail">
                    <i class="fas fa-edit mr-1"></i>
                    Edit Expense
                </a>

            </div>

        </div>
    </div>

    {{-- EXPENSE INFORMATION --}}
    <div class="detail-card">

        <div class="detail-header">

            <div>
                <h5>
                    <i class="fas fa-receipt mr-2" style="color:var(--ed-violet);"></i>
                    Expense Information
                </h5>
                <p>Expense ID: #{{ $expense->id }}</p>
            </div>

            <span class="record-pill">
                <i class="fas fa-file-invoice mr-1"></i>
                Expense Record
            </span>

        </div>

        <div class="detail-body">

            {{-- TOTAL AMOUNT --}}
            <div class="amount-card">
                <div class="amount-content d-flex justify-content-between align-items-center flex-wrap">

                    <div>
                        <div class="amount-label">TOTAL EXPENSE AMOUNT</div>

                        <div class="amount-value">
                            ₹{{ number_format((float) $expense->amount, 2) }}
                        </div>

                        <div class="amount-date">
                            <i class="fas fa-calendar-alt mr-1"></i>
                            {{ $expense->expense_date?->format('d M Y') ?? '—' }}
                        </div>
                    </div>

                    <div class="mt-3 mt-md-0">
                        <span class="amount-tag">
                            <i class="fas fa-check-circle mr-2"></i>
                            Recorded Expense
                        </span>
                    </div>

                </div>
            </div>

            {{-- BASIC DETAILS --}}
            <div class="detail-section-title">
                <span class="section-icon">
                    <i class="fas fa-info-circle"></i>
                </span>
                Basic Details
            </div>

            <div class="row">

                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="detail-item">
                        <div class="detail-label">Expense Title</div>
                        <div class="detail-value">
                            {{ $expense->title }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="detail-item">
                        <div class="detail-label">Category</div>
                        <div class="detail-value">
                            <i class="fas fa-folder"></i>
                            {{ $expense->category?->name ?? '—' }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="detail-item">
                        <div class="detail-label">Payment Mode</div>
                        <div class="detail-value">
                            <i class="fas fa-wallet"></i>
                            {{ $paymentModes[$expense->payment_mode] ?? ucfirst(str_replace('_', ' ', $expense->payment_mode)) }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="detail-item">
                        <div class="detail-label">Payment Reference</div>
                        <div class="detail-value">
                            {{ $expense->payment_reference ?: 'Not provided' }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="detail-item">
                        <div class="detail-label">Created By</div>
                        <div class="detail-value">
                            <i class="fas fa-user"></i>
                            {{ $expense->createdBy?->name ?? '—' }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="detail-item">
                        <div class="detail-label">Created On</div>
                        <div class="detail-value">
                            <i class="fas fa-clock"></i>
                            {{ $expense->created_at?->format('d M Y, h:i A') ?? '—' }}
                        </div>
                    </div>
                </div>

            </div>

            {{-- ATTACHMENT --}}
            <div class="detail-section-title">
                <span class="section-icon">
                    <i class="fas fa-paperclip"></i>
                </span>
                Attachment
            </div>

            <div class="attachment-box">

                @if ($expense->attachment)

                    <div class="d-flex align-items-center flex-wrap">
                        <div class="attachment-icon mr-3">
                            <i class="fas fa-file-alt"></i>
                        </div>

                        <div>
                            <div class="attachment-title">
                                Attachment Available
                            </div>
                            <div class="attachment-description">
                                A document or image is saved for this expense.
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <span class="uploaded-pill">
                            <i class="fas fa-check-circle mr-1"></i>
                            Uploaded
                        </span>

                        <small class="text-muted ml-2">
                            Secure download/view will be enabled in the next step.
                        </small>
                    </div>

                @else

                    <div class="d-flex align-items-center">
                        <div class="attachment-icon mr-3">
                            <i class="fas fa-file-excel"></i>
                        </div>

                        <div>
                            <div class="attachment-title">
                                No Attachment Available
                            </div>
                            <div class="attachment-description">
                                No document or image has been uploaded for this expense.
                            </div>
                        </div>
                    </div>

                @endif

            </div>

            {{-- NOTES --}}
            <div class="detail-section-title">
                <span class="section-icon">
                    <i class="fas fa-align-left"></i>
                </span>
                Notes
            </div>

            <div class="notes-box">
                {{ $expense->notes ?: 'No additional notes available.' }}
            </div>

        </div>
    </div>

</div>

@endsection