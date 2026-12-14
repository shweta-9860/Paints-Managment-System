@extends('layouts.app')

@section('title', 'Daily Cashbook')
@section('page_title', 'Daily Cashbook')
@section('page_subtitle', 'Monitor your daily financial transactions')

@section('content')

<style>
#cashbookPage {
    --cb-ink: #13112b;
    --cb-muted: #5c647d;
    --cb-cyan: #06b6d4;
    --cb-violet: #7c3aed;
    --cb-magenta: #ec4899;
    --cb-emerald: #10b981;
    --cb-amber: #f59e0b;
    --cb-cobalt: #2563eb;
    --cb-border: #dde4ff;
    color: var(--cb-ink);
    padding: 14px 5px 35px;
    font-family: 'DM Sans', 'Manrope', sans-serif;
}

#cashbookPage * {
    box-sizing: border-box;
}

/* =====================================
   HERO BANNER - 3D TACTILE STUDIO
===================================== */
#cashbookPage .cb-hero {
    position: relative;
    overflow: hidden;
    padding: 27px 30px;
    margin-bottom: 24px;
    border-radius: 24px;
    color: #fff;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
}

#cashbookPage .cb-hero:before {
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

#cashbookPage .cb-hero:after {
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

#cashbookPage .cb-hero-content {
    position: relative;
    z-index: 2;
}

#cashbookPage .cb-eyebrow {
    color: #e0f7fa;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
    margin-bottom: 8px;
    text-transform: uppercase;
}

#cashbookPage .cb-hero-icon {
    width: 48px;
    height: 48px;
    flex-shrink: 0;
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

#cashbookPage .cb-hero h4 {
    font-family: 'Manrope', sans-serif;
    color: #fff;
    font-size: 24px;
    font-weight: 800;
    margin: 0 0 6px;
    letter-spacing: -0.35px;
}

#cashbookPage .cb-hero p {
    color: #cbd5e1;
    font-size: 12.5px;
    margin: 0;
}

#cashbookPage .cb-hero-date {
    display: inline-flex;
    align-items: center;
    min-height: 40px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.22);
    border-radius: 12px;
    color: #fff;
    padding: 8px 14px;
    font-size: 11.5px;
    font-weight: 800;
}

#cashbookPage .cb-hero-back {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 40px;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    color: var(--cb-ink) !important;
    border: 1px solid var(--cb-border);
    border-radius: 12px;
    padding: 8px 16px;
    font-size: 11.5px;
    font-weight: 800;
    text-decoration: none !important;
    transition: all 0.22s ease;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.12);
}

#cashbookPage .cb-hero-back:hover {
    background: #eef2ff;
    color: var(--cb-violet) !important;
    border-color: #c7d2fe;
    transform: translateY(-1px);
}

/* =====================================
   3D TACTILE CLAY SUMMARY CARDS
===================================== */
#cashbookPage .cb-summary {
    position: relative;
    overflow: hidden;
    min-height: 142px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 22px;
    padding: 20px 21px;
    margin-bottom: 6px;
    box-shadow:
        0 16px 32px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
        inset 0 -3px 6px rgba(148, 163, 184, 0.14);
    transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
    isolation: isolate;
}

#cashbookPage .cb-summary:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow:
        0 24px 40px -12px rgba(30, 27, 75, 0.20),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
        inset 0 -3px 6px rgba(148, 163, 184, 0.16);
}

#cashbookPage .cb-summary.opening {
    background: linear-gradient(145deg, #ffffff 0%, #dbeafe 100%);
}

#cashbookPage .cb-summary.income {
    background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
}

#cashbookPage .cb-summary.expense {
    background: linear-gradient(145deg, #ffffff 0%, #fef3c7 100%);
}

#cashbookPage .cb-summary.closing {
    background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
}

#cashbookPage .cb-summary-content {
    position: relative;
    z-index: 2;
}

#cashbookPage .cb-summary-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
}

#cashbookPage .cb-icon {
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 16px;
    border: 1px solid rgba(255, 255, 255, 0.45);
}

#cashbookPage .cb-summary.opening .cb-icon {
    background: linear-gradient(145deg, #2563eb, #1d4ed8);
    box-shadow: 0 10px 20px -6px rgba(37, 99, 235, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

#cashbookPage .cb-summary.income .cb-icon {
    background: linear-gradient(145deg, #10b981, #059669);
    box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

#cashbookPage .cb-summary.expense .cb-icon {
    background: linear-gradient(145deg, #f59e0b, #d97706);
    box-shadow: 0 10px 20px -6px rgba(245, 158, 11, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

#cashbookPage .cb-summary.closing .cb-icon {
    background: linear-gradient(145deg, #7c3aed, #6d28d9);
    box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

#cashbookPage .cb-label {
    color: var(--cb-muted);
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.65px;
    margin-bottom: 8px;
}

#cashbookPage .cb-amount {
    font-family: 'Manrope', sans-serif;
    color: var(--cb-ink);
    font-size: 23px;
    font-weight: 800;
    line-height: 1.2;
    letter-spacing: -0.5px;
    word-break: break-word;
}

/* =====================================
   COMMON WHITE 3D CARDS
===================================== */
#cashbookPage .cb-card {
    position: relative;
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    padding: 24px;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    transition: box-shadow 0.24s ease;
}

#cashbookPage .cb-card:hover {
    box-shadow:
        0 20px 38px -12px rgba(30, 27, 75, 0.18),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
}

#cashbookPage .cb-filter-card {
    background: linear-gradient(145deg, #ffffff, #f8faff);
}

/* =====================================
   SECTION HEADINGS
===================================== */
#cashbookPage .cb-section-title {
    font-family: 'Manrope', sans-serif;
    font-size: 16px;
    font-weight: 800;
    margin: 0;
    color: var(--cb-ink);
}

#cashbookPage .cb-muted {
    color: var(--cb-muted);
    font-size: 11.5px;
    font-weight: 500;
    margin-top: 3px;
}

#cashbookPage .cb-heading-icon {
    width: 40px;
    height: 40px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 13px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #fff;
    font-size: 15px;
    box-shadow:
        0 8px 16px -6px rgba(124, 58, 237, 0.48),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

/* =====================================
   FORM CONTROLS
===================================== */
#cashbookPage .form-control,
#cashbookPage .custom-select {
    min-height: 42px;
    border-radius: 12px;
    border: 1px solid var(--cb-border);
    background: #fff;
    color: var(--cb-ink);
    font-size: 12px;
    font-weight: 600;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: all 0.2s ease;
}

#cashbookPage .form-control:hover,
#cashbookPage .custom-select:hover {
    border-color: #c7d2fe;
}

#cashbookPage .form-control:focus,
#cashbookPage .custom-select:focus {
    border-color: var(--cb-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    outline: none;
}

#cashbookPage .form-control::placeholder {
    color: #94a3b8;
    font-weight: 500;
}

#cashbookPage label {
    display: block;
    font-size: 11px;
    font-weight: 800;
    color: var(--cb-ink);
    margin-bottom: 7px;
}

#cashbookPage .text-danger {
    color: var(--cb-magenta) !important;
    font-size: 11px;
    font-weight: 800;
}

/* =====================================
   3D TACTILE STUDIO BUTTONS
===================================== */
#cashbookPage .cb-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(255, 255, 255, 0.28);
    border-radius: 13px;
    min-height: 42px;
    padding: 10px 18px;
    font-size: 12px;
    font-weight: 800;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    color: #fff !important;
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    transition: all 0.22s ease;
    cursor: pointer;
}

#cashbookPage .cb-btn:hover {
    color: #fff !important;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

#cashbookPage .cb-btn:active {
    transform: translateY(1px);
}

#cashbookPage .cb-btn-light {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    border-radius: 13px;
    border: 1px solid var(--cb-border);
    padding: 10px 18px;
    font-size: 12px;
    font-weight: 800;
    color: var(--cb-ink) !important;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    text-decoration: none !important;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    transition: all 0.22s ease;
    cursor: pointer;
}

#cashbookPage .cb-btn-light:hover {
    background: #eef2ff;
    color: var(--cb-violet) !important;
    border-color: #c7d2fe;
    transform: translateY(-1px);
}

/* =====================================
   TABLE & SCROLLER
===================================== */
#cashbookPage .cb-table-wrap {
    border: 1px solid var(--cb-border);
    border-radius: 14px;
    max-height: 460px;
    overflow: auto;
    background: #fff;
    scrollbar-width: thin;
    scrollbar-color: #c7d2fe #f5f7ff;
}

#cashbookPage .cb-table-wrap::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

#cashbookPage .cb-table-wrap::-webkit-scrollbar-track {
    background: #f5f7ff;
    border-radius: 10px;
}

#cashbookPage .cb-table-wrap::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, #06b6d4, #7c3aed);
    border-radius: 10px;
}

#cashbookPage .cb-table-wrap::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(180deg, #7c3aed, #ec4899);
}

#cashbookPage .cb-table {
    width: 100%;
    margin-bottom: 0;
    min-width: 1050px;
    border-collapse: separate;
    border-spacing: 0;
}

#cashbookPage .cb-table thead th {
    position: sticky;
    top: 0;
    z-index: 3;
    background: #f5f7ff;
    color: var(--cb-muted);
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.65px;
    border-top: 0;
    border-bottom: 1px solid var(--cb-border);
    padding: 14px 14px;
    white-space: nowrap;
}

#cashbookPage .cb-table td {
    vertical-align: middle;
    font-size: 12px;
    font-weight: 600;
    padding: 14px 14px;
    color: var(--cb-muted);
    border-top: 1px solid #eef2ff;
}

#cashbookPage .cb-table tbody tr:first-child td {
    border-top: none;
}

#cashbookPage .cb-table tbody tr {
    transition: background 0.18s ease;
}

#cashbookPage .cb-table tbody tr:hover td {
    background: #f8faff;
}

#cashbookPage .cb-badge {
    display: inline-flex;
    align-items: center;
    padding: 5px 10px;
    border-radius: 9px;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
}

#cashbookPage .cb-credit {
    color: #065f46;
    background: #d1fae5;
    border: 1px solid #a7f3d0;
}

#cashbookPage .cb-debit {
    color: #be185d;
    background: #fce7f3;
    border: 1px solid #fbcfe8;
}

#cashbookPage .cb-record-badge {
    display: inline-flex;
    align-items: center;
    background: #f5f7ff;
    color: var(--cb-violet);
    border: 1px solid #ddd6fe;
    border-radius: 10px;
    padding: 6px 11px;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
}

/* =====================================
   EMPTY STATE
===================================== */
#cashbookPage .cb-empty {
    padding: 48px 15px;
    text-align: center;
    color: var(--cb-muted);
}

#cashbookPage .cb-empty-icon {
    width: 72px;
    height: 72px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 22px;
    margin: 0 auto 14px;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #fff;
    font-size: 26px;
    box-shadow:
        0 12px 24px -8px rgba(124, 58, 237, 0.45),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

#cashbookPage .cb-empty strong {
    font-family: 'Manrope', sans-serif;
    display: block;
    color: var(--cb-ink);
    font-size: 15px;
    font-weight: 800;
}

/* =====================================
   ALERTS
===================================== */
#cashbookPage .alert {
    border-radius: 14px;
    font-size: 12.5px;
    font-weight: 600;
}

#cashbookPage .alert-success {
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #a7f3d0;
    border-left: 4px solid var(--cb-emerald);
}

#cashbookPage .alert-danger {
    background: #fce7f3;
    color: #be185d;
    border: 1px solid #fbcfe8;
    border-left: 4px solid var(--cb-magenta);
    box-shadow: 0 8px 20px -12px rgba(190, 24, 93, 0.25);
}

#cashbookPage .alert-danger ul {
    padding-left: 20px;
}

/* =====================================
   RESPONSIVE
===================================== */
@media(max-width: 767px) {
    #cashbookPage {
        padding: 10px 0 25px;
    }

    #cashbookPage .cb-hero {
        padding: 21px 18px;
        border-radius: 20px;
    }

    #cashbookPage .cb-hero h4 {
        font-size: 20px;
    }

    #cashbookPage .cb-hero-icon {
        width: 44px;
        height: 44px;
        border-radius: 13px;
        font-size: 17px;
    }

    #cashbookPage .cb-hero-actions {
        margin-top: 16px;
        width: 100%;
    }

    #cashbookPage .cb-hero-back {
        flex: 1;
    }

    #cashbookPage .cb-summary {
        min-height: 132px;
        padding: 18px;
        border-radius: 20px;
    }

    #cashbookPage .cb-amount {
        font-size: 21px;
    }

    #cashbookPage .cb-card {
        padding: 18px 16px;
        border-radius: 20px;
    }

    #cashbookPage .cb-section-title {
        font-size: 15px;
    }

    #cashbookPage .cb-heading-icon {
        width: 38px;
        height: 38px;
        font-size: 14px;
    }
}
</style>

<div id="cashbookPage">

    {{-- PAGE HERO --}}
    <div class="cb-hero">
        <div class="cb-hero-content d-flex flex-wrap justify-content-between align-items-center">

            <div class="d-flex align-items-center">
                <div class="cb-hero-icon mr-3">
                    <i class="fas fa-book"></i>
                </div>

                <div>
                    <div class="cb-eyebrow">
                        <i class="fas fa-book mr-1"></i>
                        ACCOUNTING &amp; LEDGER STUDIO
                    </div>
                    <h4>Daily Cashbook</h4>
                    <p>Monitor your daily financial transactions</p>
                </div>
            </div>

            <div class="cb-hero-actions d-flex flex-wrap align-items-center">

                <a href="{{ route('accounting.dashboard') }}"
                   class="cb-hero-back mr-2 mb-2 mb-md-0">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Cashbook Dashboard
                </a>

                <span class="cb-hero-date">
                    <i class="far fa-calendar-alt mr-2"></i>
                    {{ \Carbon\Carbon::parse($date)->format('d M Y') }}
                </span>

            </div>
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

    {{-- SUMMARY CARDS --}}
    <div class="row mb-4">

        <div class="col-xl-3 col-md-6 mb-3 mb-xl-0">
            <div class="cb-summary opening">
                <div class="cb-summary-content">
                    <div class="cb-summary-top">
                        <div>
                            <div class="cb-label">Opening Balance</div>
                            <div class="cb-amount">
                                ₹{{ number_format($openingBalance, 2) }}
                            </div>
                        </div>

                        <div class="cb-icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3 mb-xl-0">
            <div class="cb-summary income">
                <div class="cb-summary-content">
                    <div class="cb-summary-top">
                        <div>
                            <div class="cb-label">Total Cash In</div>
                            <div class="cb-amount">
                                ₹{{ number_format($cashIn, 2) }}
                            </div>
                        </div>

                        <div class="cb-icon">
                            <i class="fas fa-arrow-down"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3 mb-md-0">
            <div class="cb-summary expense">
                <div class="cb-summary-content">
                    <div class="cb-summary-top">
                        <div>
                            <div class="cb-label">Total Cash Out</div>
                            <div class="cb-amount">
                                ₹{{ number_format($cashOut, 2) }}
                            </div>
                        </div>

                        <div class="cb-icon">
                            <i class="fas fa-arrow-up"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="cb-summary closing">
                <div class="cb-summary-content">
                    <div class="cb-summary-top">
                        <div>
                            <div class="cb-label">Closing Balance</div>
                            <div class="cb-amount">
                                ₹{{ number_format($closingBalance, 2) }}
                            </div>
                        </div>

                        <div class="cb-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- DATE FILTER --}}
    <div class="cb-card cb-filter-card mb-4">

        <div class="d-flex align-items-center mb-3">
            <div class="cb-heading-icon mr-3">
                <i class="fas fa-calendar-alt"></i>
            </div>

            <div>
                <h5 class="cb-section-title">Filter Cashbook</h5>
                <div class="cb-muted">Select a date to view transaction records</div>
            </div>
        </div>

        <form method="GET"
              action="{{ route('accounting.cashbook.index') }}"
              class="form-row align-items-end">

            <div class="col-md-4 mb-3 mb-md-0">
                <label>Select Transaction Date</label>

                <input type="date"
                       name="date"
                       class="form-control"
                       value="{{ $date }}">
            </div>

            <div class="col-md-3 mb-3 mb-md-0">
                <button type="submit" class="btn cb-btn btn-block">
                    <i class="fas fa-filter mr-1"></i>
                    Apply Filter
                </button>
            </div>

            <div class="col-md-3">
                <a href="{{ route('accounting.cashbook.index') }}"
                   class="btn cb-btn-light btn-block">
                    <i class="fas fa-redo mr-1"></i>
                    Today
                </a>
            </div>

        </form>
    </div>

    {{-- ADD TRANSACTION FORM --}}
    <div class="cb-card mb-4">

        <div class="d-flex align-items-center mb-4">
            <div class="cb-heading-icon mr-3">
                <i class="fas fa-plus-circle"></i>
            </div>

            <div>
                <h5 class="cb-section-title">Add Cashbook Transaction</h5>
                <div class="cb-muted">Record a new credit or debit entry</div>
            </div>
        </div>

        <form method="POST" action="{{ route('accounting.cashbook.store') }}">
            @csrf

            <div class="form-row">

                <div class="col-md-4 mb-3">
                    <label>
                        Transaction Date <span class="text-danger">*</span>
                    </label>

                    <input type="date"
                           name="entry_date"
                           class="form-control"
                           value="{{ old('entry_date', $date) }}"
                           required>
                </div>

                <div class="col-md-4 mb-3">
                    <label>
                        Entry Type <span class="text-danger">*</span>
                    </label>

                    <select name="entry_type" class="form-control" required>
                        <option value="">Select Entry Type</option>

                        <option value="credit"
                            {{ old('entry_type') == 'credit' ? 'selected' : '' }}>
                            Credit / Cash In
                        </option>

                        <option value="debit"
                            {{ old('entry_type') == 'debit' ? 'selected' : '' }}>
                            Debit / Cash Out
                        </option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label>
                        Transaction Category <span class="text-danger">*</span>
                    </label>

                    <select name="transaction_type" class="form-control" required>
                        <option value="">Select Category</option>

                        @foreach([
                            'opening_balance' => 'Opening Balance',
                            'sales' => 'Sales',
                            'expense' => 'Expense',
                            'purchase' => 'Purchase',
                            'customer_payment' => 'Customer Payment',
                            'supplier_payment' => 'Supplier Payment',
                            'deposit' => 'Bank Deposit',
                            'withdrawal' => 'Bank Withdrawal',
                            'transfer' => 'Account Transfer',
                            'adjustment' => 'Balance Adjustment',
                            'other' => 'Other'
                        ] as $value => $label)
                            <option value="{{ $value }}"
                                {{ old('transaction_type') == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Financial Account</label>

                    <select name="financial_account_id" class="form-control">
                        <option value="">Select Account (Optional)</option>

                        @foreach($accounts as $account)
                            <option value="{{ $account->id }}"
                                {{ old('financial_account_id') == $account->id ? 'selected' : '' }}>
                                {{ $account->account_name }}
                                ({{ strtoupper($account->account_type) }})
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label>
                        Amount (₹) <span class="text-danger">*</span>
                    </label>

                    <input type="number"
                           name="amount"
                           class="form-control"
                           min="0.01"
                           step="0.01"
                           placeholder="Enter amount"
                           value="{{ old('amount') }}"
                           required>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Payment Method</label>

                    <select name="payment_method" class="form-control">
                        <option value="">Select Payment Method</option>

                        <option value="cash"
                            {{ old('payment_method') == 'cash' ? 'selected' : '' }}>
                            Cash
                        </option>

                        <option value="upi"
                            {{ old('payment_method') == 'upi' ? 'selected' : '' }}>
                            UPI
                        </option>

                        <option value="card"
                            {{ old('payment_method') == 'card' ? 'selected' : '' }}>
                            Card
                        </option>

                        <option value="bank_transfer"
                            {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>
                            Bank Transfer
                        </option>

                        <option value="credit"
                            {{ old('payment_method') == 'credit' ? 'selected' : '' }}>
                            Credit
                        </option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Reference Number</label>

                    <input type="text"
                           name="reference_number"
                           class="form-control"
                           placeholder="Enter receipt / transaction number"
                           value="{{ old('reference_number') }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Description / Notes</label>

                    <input type="text"
                           name="description"
                           class="form-control"
                           placeholder="Enter transaction details"
                           value="{{ old('description') }}">
                </div>

            </div>

            <div class="d-flex justify-content-end flex-wrap mt-3">

                <button type="reset"
                        class="btn cb-btn-light mr-2 mb-2">
                    <i class="fas fa-undo mr-1"></i>
                    Reset
                </button>

                <button type="submit" class="btn cb-btn mb-2">
                    <i class="fas fa-save mr-1"></i>
                    Save Transaction
                </button>

            </div>

        </form>
    </div>

    {{-- TRANSACTION HISTORY --}}
    <div class="cb-card">

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

            <div class="d-flex align-items-center">
                <div class="cb-heading-icon mr-3">
                    <i class="fas fa-history"></i>
                </div>

                <div>
                    <h5 class="cb-section-title">Transaction History</h5>

                    <div class="cb-muted">
                        Transactions for
                        {{ \Carbon\Carbon::parse($date)->format('d M Y') }}
                    </div>
                </div>
            </div>

            <span class="cb-record-badge mt-2 mt-md-0">
                <i class="fas fa-list-ul mr-1"></i>
                {{ $entries->count() }} Records
            </span>

        </div>

        <div class="cb-table-wrap">
            <table class="table cb-table table-hover">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Account</th>
                        <th>Description</th>
                        <th>Payment Method</th>
                        <th>Reference</th>
                        <th>Credit</th>
                        <th>Debit</th>
                        <th>Added By</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($entries as $index => $entry)

                        <tr>
                            <td>
                                <span class="cb-record-badge">
                                    {{ $index + 1 }}
                                </span>
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($entry->entry_date)->format('d M Y') }}
                            </td>

                            <td>
                                <strong style="color:var(--cb-ink);">
                                    {{ ucwords(str_replace('_', ' ', $entry->transaction_type)) }}
                                </strong>
                            </td>

                            <td>
                                {{ $entry->financialAccount?->account_name ?? 'Not Linked' }}
                            </td>

                            <td>
                                {{ $entry->description ?: '—' }}
                            </td>

                            <td>
                                {{ $entry->payment_method
                                    ? ucwords(str_replace('_', ' ', $entry->payment_method))
                                    : '—' }}
                            </td>

                            <td>
                                {{ $entry->reference_number ?: '—' }}
                            </td>

                            <td>
                                @if($entry->entry_type === 'credit')
                                    <span class="cb-badge cb-credit">
                                        + ₹{{ number_format($entry->amount, 2) }}
                                    </span>
                                @else
                                    —
                                @endif
                            </td>

                            <td>
                                @if($entry->entry_type === 'debit')
                                    <span class="cb-badge cb-debit">
                                        - ₹{{ number_format($entry->amount, 2) }}
                                    </span>
                                @else
                                    —
                                @endif
                            </td>

                            <td>
                                {{ $entry->createdBy?->name ?? '—' }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="10">
                                <div class="cb-empty">

                                    <div class="cb-empty-icon">
                                        <i class="fas fa-receipt"></i>
                                    </div>

                                    <strong>No Transactions Found</strong>

                                    <div class="small mt-2">
                                        No cashbook entries are available for this date.
                                    </div>

                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

</div>

@endsection