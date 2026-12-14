@extends('layouts.app')

@section('title', 'Payment Invoice Allocation')
@section('page_title', 'Payment Invoice Allocation')
@section('page_subtitle', 'Allocate supplier payments against purchase invoices')

@section('content')

<style>
    .allocation-page {
        --pa-ink: #13112b;
        --pa-muted: #5c647d;
        --pa-cyan: #06b6d4;
        --pa-violet: #7c3aed;
        --pa-magenta: #ec4899;
        --pa-emerald: #10b981;
        --pa-cobalt: #2563eb;
        --pa-border: #dde4ff;

        min-height: 100vh;
        padding: 20px 10px 30px;
        color: var(--pa-ink);
        font-family: 'DM Sans', 'Manrope', sans-serif;
    }

    .allocation-page * {
        box-sizing: border-box;
    }

    /* 3D TACTILE STUDIO HERO HEADER */
    .allocation-page .allocation-hero {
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

    .allocation-page .allocation-hero:before {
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

    .allocation-page .allocation-hero:after {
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

    .allocation-page .allocation-hero-content {
        position: relative;
        z-index: 2;
    }

    .allocation-page .allocation-eyebrow {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
        color: #e0f7fa;
        margin-bottom: 8px;
    }

    .allocation-page .allocation-title {
        font-family: 'Manrope', sans-serif;
        display: flex;
        align-items: center;
        color: #fff;
        font-weight: 800;
        font-size: 24px;
        letter-spacing: -0.35px;
        margin-bottom: 8px;
    }

    .allocation-page .allocation-title-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        margin-right: 14px;
        border-radius: 14px;
        color: #fff;
        font-size: 17px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.35);
        box-shadow:
            0 10px 20px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .allocation-page .allocation-subtitle {
        color: #cbd5e1;
        font-size: 12.5px;
        margin: 0;
        padding-left: 58px;
    }

    /* BACK BUTTON */
    .allocation-page .allocation-back-btn {
        position: relative;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 18px;
        min-height: 42px;
        border-radius: 13px;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid var(--pa-border);
        color: var(--pa-ink) !important;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none !important;
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
        transition: all 0.22s ease;
    }

    .allocation-page .allocation-back-btn:hover {
        background: #eef2ff;
        color: var(--pa-violet) !important;
        border-color: #c7d2fe;
        transform: translateY(-1px);
    }

    /* ALERTS */
    .allocation-page .alert {
        border-radius: 14px;
        box-shadow: 0 8px 20px -12px rgba(190, 24, 93, 0.25);
        font-size: 12.5px;
        font-weight: 600;
    }

    .allocation-page .alert-danger {
        background: #fce7f3;
        color: #be185d;
        border: 1px solid #fbcfe8;
        border-left: 4px solid var(--pa-magenta);
    }

    /* 3D TACTILE CLAY SUMMARY CARDS */
    .allocation-page .allocation-stat {
        position: relative;
        overflow: hidden;
        min-height: 122px;
        padding: 20px 21px;
        border-radius: 22px;
        border: 1px solid rgba(255, 255, 255, 0.92);
        transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
        box-shadow:
            0 16px 32px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
            inset 0 -3px 6px rgba(148, 163, 184, 0.14);
        isolation: isolate;
    }

    .allocation-page .allocation-stat:hover {
        transform: translateY(-6px) scale(1.01);
        box-shadow:
            0 24px 40px -12px rgba(30, 27, 75, 0.20),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
            inset 0 -3px 6px rgba(148, 163, 184, 0.16);
    }

    .allocation-page .allocation-stat:after {
        content: "";
        position: absolute;
        z-index: -1;
        width: 100px;
        height: 100px;
        right: -30px;
        bottom: -34px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.36);
        pointer-events: none;
    }

    .allocation-page .allocation-stat-content {
        position: relative;
        z-index: 2;
        padding-right: 50px;
    }

    .allocation-page .allocation-stat-label {
        display: block;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.65px;
        text-transform: uppercase;
        margin-bottom: 8px;
        color: var(--pa-muted);
    }

    .allocation-page .allocation-stat h4 {
        font-family: 'Manrope', sans-serif;
        font-size: 20px;
        font-weight: 800;
        margin: 0;
        color: var(--pa-ink);
        word-break: break-word;
    }

    .allocation-page .allocation-stat-icon {
        position: absolute;
        z-index: 2;
        right: 18px;
        top: 50%;
        transform: translateY(-50%);
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        border-radius: 14px;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.45);
        font-size: 15px;
    }

    .allocation-page .stat-blue {
        background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
    }

    .allocation-page .stat-teal {
        background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
    }

    .allocation-page .stat-orange {
        background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
    }

    .allocation-page .stat-purple {
        background: linear-gradient(145deg, #ffffff 0%, #e0e7ff 100%);
    }

    .allocation-page .stat-red {
        background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
    }

    .allocation-page .stat-blue .allocation-stat-icon {
        background: linear-gradient(145deg, #06b6d4, #2563eb);
        box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .allocation-page .stat-teal .allocation-stat-icon {
        background: linear-gradient(145deg, #7c3aed, #6d28d9);
        box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .allocation-page .stat-orange .allocation-stat-icon {
        background: linear-gradient(145deg, #10b981, #059669);
        box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .allocation-page .stat-purple .allocation-stat-icon {
        background: linear-gradient(145deg, #2563eb, #7c3aed);
        box-shadow: 0 10px 20px -6px rgba(37, 99, 235, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .allocation-page .stat-red .allocation-stat-icon {
        background: linear-gradient(145deg, #ec4899, #be185d);
        box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .allocation-page .allocation-stat .text-success {
        color: #059669 !important;
    }

    .allocation-page .allocation-stat .text-primary {
        color: var(--pa-cobalt) !important;
    }

    .allocation-page .allocation-stat .text-danger {
        color: #be185d !important;
    }

    /* MAIN CARD */
    .allocation-page .allocation-card {
        background: rgba(255, 255, 255, 0.94);
        border-radius: 24px;
        padding: 26px;
        border: 1px solid rgba(255, 255, 255, 0.92);
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        margin-bottom: 22px;
        transition: box-shadow 0.24s ease;
    }

    .allocation-page .allocation-card:hover {
        box-shadow:
            0 20px 38px -12px rgba(30, 27, 75, 0.18),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
    }

    .allocation-page .allocation-section-title {
        font-family: 'Manrope', sans-serif;
        display: flex;
        align-items: center;
        color: var(--pa-ink);
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 20px;
    }

    .allocation-page .allocation-section-title i {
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

    /* TABLE */
    .allocation-page .allocation-table-wrapper {
        border: 1px solid var(--pa-border);
        border-radius: 14px;
        overflow: hidden;
    }

    .allocation-page .invoice-table {
        margin-bottom: 0;
        min-width: 850px;
        background: #fff;
        border-collapse: separate;
        border-spacing: 0;
    }

    .allocation-page .invoice-table thead th {
        background: #f5f7ff;
        color: var(--pa-muted);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.65px;
        border: none;
        border-bottom: 1px solid var(--pa-border);
        padding: 14px 13px;
        vertical-align: middle;
        white-space: nowrap;
    }

    .allocation-page .invoice-table td {
        vertical-align: middle;
        font-size: 12px;
        color: var(--pa-muted);
        padding: 14px 13px;
        border: none;
        border-bottom: 1px solid #eef2ff;
        background: #ffffff;
    }

    .allocation-page .invoice-table tbody tr {
        transition: background 0.18s ease;
    }

    .allocation-page .invoice-table tbody tr:hover td {
        background: #f8faff;
    }

    .allocation-page .invoice-table tbody tr:last-child td {
        border-bottom: none;
    }

    .allocation-page .invoice-number {
        display: inline-block;
        color: var(--pa-violet);
        font-weight: 800;
        font-size: 10.5px;
        background: #f5f7ff;
        border: 1px solid #ddd6fe;
        border-radius: 9px;
        padding: 5px 10px;
        white-space: nowrap;
    }

    .allocation-page .invoice-outstanding {
        color: #be185d !important;
        font-weight: 800;
    }

    .allocation-page .allocation-input {
        max-width: 150px;
        min-width: 115px;
        min-height: 40px;
        font-size: 12.5px;
        font-weight: 700;
        color: var(--pa-ink);
        border: 1px solid var(--pa-border);
        border-radius: 11px;
        background: #fff;
        padding: 8px 11px;
        transition: all 0.2s ease;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    }

    .allocation-page .allocation-input:hover {
        border-color: #c7d2fe;
    }

    .allocation-page .allocation-input:focus {
        border-color: var(--pa-violet);
        outline: none;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    }

    /* FOOTER INFO */
    .allocation-page .allocation-info {
        display: flex;
        align-items: flex-start;
        color: var(--pa-muted);
        font-size: 12px;
        font-weight: 500;
        line-height: 1.6;
        max-width: 520px;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid var(--pa-border);
        border-left: 4px solid var(--pa-violet);
        border-radius: 13px;
        padding: 12px 15px;
    }

    .allocation-page .allocation-info i {
        color: var(--pa-violet);
        margin-right: 10px;
        margin-top: 2px;
        font-size: 14px;
    }

    /* SAVE BUTTON */
    .allocation-page .btn-save-allocation {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 13px;
        padding: 11px 22px;
        min-height: 43px;
        font-size: 12.5px;
        font-weight: 800;
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
        transition: all 0.22s ease;
        cursor: pointer;
    }

    .allocation-page .btn-save-allocation:hover {
        color: #fff;
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    /* EMPTY STATE */
    .allocation-page .allocation-empty {
        padding: 42px 15px !important;
        color: var(--pa-muted) !important;
        background: #ffffff !important;
    }

    .allocation-page .allocation-empty i {
        width: 66px;
        height: 66px;
        line-height: 66px;
        border-radius: 20px;
        display: block;
        margin: 0 auto 14px;
        font-size: 25px;
        color: #ffffff;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        box-shadow: 0 12px 22px -8px rgba(124, 58, 237, 0.45);
    }

    /* RESPONSIVE */
    @media(max-width: 768px) {
        .allocation-page {
            padding: 14px 5px;
        }

        .allocation-page .allocation-hero {
            padding: 21px 18px;
            border-radius: 20px;
        }

        .allocation-page .allocation-title {
            font-size: 20px;
        }

        .allocation-page .allocation-subtitle {
            padding-left: 0;
            margin-top: 6px;
        }

        .allocation-page .allocation-header-actions {
            width: 100%;
            margin-top: 16px;
        }

        .allocation-page .allocation-back-btn {
            width: 100%;
        }

        .allocation-page .allocation-card {
            padding: 19px 15px;
            border-radius: 20px;
        }

        .allocation-page .allocation-stat {
            min-height: 112px;
            padding: 18px;
        }

        .allocation-page .allocation-stat h4 {
            font-size: 18px;
        }

        .allocation-page .allocation-footer {
            align-items: stretch !important;
            flex-direction: column;
            gap: 15px;
        }

        .allocation-page .allocation-info {
            max-width: 100%;
        }

        .allocation-page .btn-save-allocation {
            width: 100%;
        }
    }

    @media(max-width: 480px) {
        .allocation-page .allocation-card {
            padding: 15px 13px;
        }

        .allocation-page .allocation-title-icon {
            width: 40px;
            height: 40px;
        }

        .allocation-page .allocation-title {
            font-size: 18.5px;
        }
    }
</style>

<div class="container-fluid allocation-page">

    {{-- HEADER --}}
    <div class="allocation-hero">
        <div class="d-flex justify-content-between align-items-center flex-wrap allocation-hero-content">

            <div>
                <div class="allocation-eyebrow">
                    PURCHASES & PROCUREMENT / INVOICE ALLOCATION
                </div>

                <h3 class="allocation-title">
                    <span class="allocation-title-icon">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </span>
                    Payment Invoice Allocation
                </h3>

                <p class="allocation-subtitle">
                    Allocate supplier payment against purchase invoices.
                </p>
            </div>

            <div class="allocation-header-actions">
                <a href="{{ route('supplier-payments.index') }}"
                   class="allocation-back-btn">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Payment History
                </a>
            </div>

        </div>
    </div>

    {{-- ALERTS --}}
   
    @if($errors->any())
        <div class="alert alert-danger">
            <div class="d-flex align-items-start">
                <i class="fas fa-exclamation-circle mr-2 mt-1"></i>
                <div>
                    <strong>Please correct the following:</strong>
                    <ul class="mb-0 mt-2 pl-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- PAYMENT DETAILS --}}
    <div class="row mb-3">

        {{-- PAYMENT NUMBER --}}
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="allocation-stat stat-blue">
                <div class="allocation-stat-content">
                    <span class="allocation-stat-label">Payment Number</span>
                    <h4>{{ $payment->payment_number }}</h4>
                </div>
                <div class="allocation-stat-icon">
                    <i class="fas fa-receipt"></i>
                </div>
            </div>
        </div>

        {{-- SUPPLIER --}}
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="allocation-stat stat-teal">
                <div class="allocation-stat-content">
                    <span class="allocation-stat-label">Supplier</span>
                    <h4>{{ $payment->supplier->supplier_name }}</h4>
                </div>
                <div class="allocation-stat-icon">
                    <i class="fas fa-building"></i>
                </div>
            </div>
        </div>

        {{-- PAYMENT AMOUNT --}}
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="allocation-stat stat-orange">
                <div class="allocation-stat-content">
                    <span class="allocation-stat-label">Payment Amount</span>
                    <h4 class="text-success">
                        ₹{{ number_format($payment->amount, 2) }}
                    </h4>
                </div>
                <div class="allocation-stat-icon">
                    <i class="fas fa-wallet"></i>
                </div>
            </div>
        </div>

        {{-- ALREADY ALLOCATED --}}
        <div class="col-lg-6 col-md-6 mb-3">
            <div class="allocation-stat stat-purple">
                <div class="allocation-stat-content">
                    <span class="allocation-stat-label">Already Allocated</span>
                    <h4 class="text-primary">
                        ₹{{ number_format($paymentAllocated, 2) }}
                    </h4>
                </div>
                <div class="allocation-stat-icon">
                    <i class="fas fa-check-double"></i>
                </div>
            </div>
        </div>

        {{-- AVAILABLE PAYMENT --}}
        <div class="col-lg-6 col-md-6 mb-3">
            <div class="allocation-stat stat-red">
                <div class="allocation-stat-content">
                    <span class="allocation-stat-label">Available Payment</span>
                    <h4 class="text-danger">
                        ₹{{ number_format($availableAmount, 2) }}
                    </h4>
                </div>
                <div class="allocation-stat-icon">
                    <i class="fas fa-coins"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- INVOICE ALLOCATION --}}
    <div class="allocation-card">

        <div class="allocation-section-title">
            <i class="fas fa-file-invoice"></i>
            Supplier Purchase Invoices
        </div>

        <form method="POST"
              action="{{ route('supplier-payments.allocate.store', $payment->id) }}">

            @csrf

            <div class="table-responsive allocation-table-wrapper">
                <table class="table table-bordered invoice-table">

                    <thead>
                        <tr>
                            <th>Invoice No</th>
                            <th>Invoice Date</th>
                            <th>Total Amount</th>
                            <th>Already Allocated</th>
                            <th>Outstanding</th>
                            <th>Current Payment Allocation</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($invoices as $invoice)

                            <tr>
                                <td>
                                    <span class="invoice-number">
                                        {{ $invoice->invoice_number }}
                                    </span>
                                </td>

                                <td style="color:var(--pa-ink);font-weight:700;">
                                    {{ $invoice->invoice_date->format('d M Y') }}
                                </td>

                                <td style="color:var(--pa-ink);font-weight:700;">
                                    ₹{{ number_format($invoice->total_amount, 2) }}
                                </td>

                                <td class="text-primary font-weight-bold">
                                    ₹{{ number_format($invoice->allocated_amount, 2) }}
                                </td>

                                <td class="invoice-outstanding">
                                    ₹{{ number_format($invoice->outstanding_amount, 2) }}
                                </td>

                                <td>
                                    <input type="number"
                                           name="allocations[{{ $invoice->id }}]"
                                           class="form-control allocation-input"
                                           min="0"
                                           max="{{ $invoice->outstanding_amount }}"
                                           step="0.01"
                                           value="{{ $invoice->payment_allocated }}"
                                           placeholder="0.00">
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center allocation-empty">
                                    <i class="fas fa-file-invoice"></i>
                                    <strong style="color:var(--pa-ink);">No Purchase Invoices Found</strong>
                                    <div class="small mt-1">
                                        No purchase invoices found for this supplier.
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- FORM FOOTER --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap mt-4 allocation-footer">

                <div class="allocation-info">
                    <i class="fas fa-info-circle"></i>
                    <span>
                        Enter the amount to allocate against each invoice.
                        Ensure the total allocation does not exceed the available payment.
                    </span>
                </div>

                <button type="submit" class="btn-save-allocation">
                    <i class="fas fa-save mr-2"></i>
                    Save Allocation
                </button>

            </div>

        </form>

    </div>

</div>

@endsection