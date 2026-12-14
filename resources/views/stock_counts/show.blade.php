@extends('layouts.app')

@section('title', 'Stock Count Details')
@section('page_title', 'Stock Count Details')
@section('page_subtitle', 'Physical stock verification and inventory reconciliation')

@section('content')
<div class="container-fluid py-4 sc-page">

<style>
:root {
    --sc-ink: #13112b;
    --sc-muted: #5c647d;
    --sc-cyan: #06b6d4;
    --sc-violet: #7c3aed;
    --sc-magenta: #ec4899;
    --sc-emerald: #10b981;
    --sc-cobalt: #2563eb;
}

.sc-page {
    color: var(--sc-ink);
    font-family: 'DM Sans', 'Manrope', sans-serif;
    padding-bottom: 30px;
}

/* Page Header */
.sc-topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 22px;
}

.sc-title {
    font-family: 'Manrope', sans-serif;
    font-size: 25px;
    font-weight: 800;
    color: var(--sc-ink);
    letter-spacing: -0.5px;
    margin-bottom: 5px;
}

.sc-subtitle {
    color: var(--sc-muted);
    font-size: 13px;
    margin: 0;
}

.sc-back-btn {
    background: linear-gradient(145deg, #ffffff, #f8faff);
    border: 1px solid #dde4ff;
    color: var(--sc-ink);
    border-radius: 13px;
    padding: 10px 18px;
    font-size: 12.5px;
    font-weight: 800;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    transition: all 0.22s ease;
}

.sc-back-btn:hover {
    color: var(--sc-violet);
    background: #eef2ff;
    border-color: #c7d2fe;
    transform: translateY(-2px);
    text-decoration: none;
}

/* Main Cards */
.sc-card {
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    overflow: hidden;
    margin-bottom: 22px;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
}

/* =========================
   3D STUDIO HERO BANNER
========================= */
.sc-hero {
    position: relative;
    overflow: hidden;
    padding: 28px 30px;
    color: #ffffff;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border-bottom: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
}

.sc-hero:before {
    content: "";
    position: absolute;
    width: 240px;
    height: 240px;
    border-radius: 50%;
    right: 115px;
    top: -120px;
    background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
    pointer-events: none;
}

.sc-hero:after {
    content: "";
    position: absolute;
    width: 200px;
    height: 200px;
    border-radius: 50%;
    right: -35px;
    bottom: -100px;
    background: radial-gradient(circle, rgba(236, 72, 153, 0.25), transparent 70%);
    pointer-events: none;
}

.sc-hero-content {
    position: relative;
    z-index: 2;
}

.sc-count-number {
    font-family: 'Manrope', sans-serif;
    font-size: 24px;
    font-weight: 800;
    letter-spacing: -0.3px;
    margin-bottom: 8px;
    word-break: break-word;
}

.sc-date {
    font-size: 13px;
    color: #cbd5e1;
}

.sc-hero-label {
    display: inline-block;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.85px;
    text-transform: uppercase;
    color: #e0f7fa;
    background: linear-gradient(145deg, rgba(6, 182, 212, 0.22), rgba(124, 58, 237, 0.28));
    border: 1px solid rgba(255, 255, 255, 0.24);
    padding: 7px 13px;
    border-radius: 30px;
    margin-bottom: 13px;
}

/* Status */
.sc-status {
    padding: 9px 16px;
    border-radius: 50px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.65px;
    display: inline-flex;
    align-items: center;
    white-space: nowrap;
}

.sc-pending {
    background: #fef3c7;
    color: #b45309;
}

.sc-approved {
    background: #d1fae5;
    color: #047857;
}

.sc-rejected {
    background: #fce7f3;
    color: #be185d;
}

/* =========================
   3D TACTILE CLAY SUMMARY CARDS
========================= */
.sc-summary-wrap {
    padding: 23px;
    background: #f8faff;
}

.sc-summary-box {
    height: 100%;
    min-height: 126px;
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 20px;
    padding: 19px 20px;
    box-shadow:
        0 14px 28px -12px rgba(30, 27, 75, 0.13),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
        inset 0 -3px 6px rgba(148, 163, 184, 0.12);
    transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
    isolation: isolate;
}

.sc-summary-box:hover {
    transform: translateY(-5px) scale(1.01);
    box-shadow:
        0 20px 34px -12px rgba(30, 27, 75, 0.18),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
        inset 0 -3px 6px rgba(148, 163, 184, 0.15);
}

.sc-summary-box:after {
    content: "";
    position: absolute;
    z-index: -1;
    width: 105px;
    height: 105px;
    right: -30px;
    bottom: -36px;
    background: rgba(255, 255, 255, 0.38);
    border-radius: 50%;
    pointer-events: none;
}

.sc-summary-orange {
    background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
}

.sc-summary-orange .sc-summary-icon {
    background: linear-gradient(145deg, #06b6d4, #2563eb);
    box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.sc-summary-blue {
    background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
}

.sc-summary-blue .sc-summary-icon {
    background: linear-gradient(145deg, #7c3aed, #ec4899);
    box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.50), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.sc-summary-green {
    background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
}

.sc-summary-green .sc-summary-icon {
    background: linear-gradient(145deg, #10b981, #059669);
    box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.50), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.sc-summary-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
    z-index: 1;
}

.sc-summary-label {
    font-size: 11px;
    color: var(--sc-muted);
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.65px;
    display: block;
    margin-bottom: 10px;
}

.sc-summary-icon {
    width: 44px;
    height: 44px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-size: 17px;
    border: 1px solid rgba(255, 255, 255, 0.45);
    flex-shrink: 0;
}

.sc-summary-value {
    font-family: 'Manrope', sans-serif;
    font-size: 25px;
    font-weight: 800;
    margin: 5px 0 0;
    color: var(--sc-ink);
    line-height: 1.2;
    position: relative;
    z-index: 1;
    word-break: break-word;
}

.sc-summary-value.small-value {
    font-size: 16px;
}

.sc-summary-note {
    color: var(--sc-muted);
    font-size: 11px;
    font-weight: 600;
    margin-top: 6px;
    position: relative;
    z-index: 1;
}

/* Notes */
.sc-notes {
    background: linear-gradient(135deg, #f5f7ff 0%, #ede9fe 100%);
    border: 1px solid #ddd6fe;
    border-radius: 15px;
    padding: 15px 18px;
    font-size: 12.5px;
    color: var(--sc-ink);
    box-shadow: 0 6px 14px -6px rgba(124, 58, 237, 0.14);
}

.sc-notes strong {
    color: var(--sc-violet);
}

/* Section Header */
.sc-section-header {
    padding: 22px 25px;
    border-bottom: 1px solid #e0e7ff;
    background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.sc-section-heading {
    display: flex;
    align-items: center;
}

.sc-section-icon {
    width: 45px;
    height: 45px;
    flex-shrink: 0;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    color: #ffffff;
    font-size: 18px;
    margin-right: 13px;
}

.sc-section-title {
    font-family: 'Manrope', sans-serif;
    font-weight: 800;
    font-size: 17px;
    color: var(--sc-ink);
    margin: 0 0 4px;
}

.sc-section-subtitle {
    color: var(--sc-muted);
    font-size: 12px;
    margin: 0;
}

.sc-editable-badge,
.sc-readonly-badge {
    border-radius: 30px;
    padding: 8px 14px;
    font-size: 11px;
    font-weight: 800;
}

.sc-editable-badge {
    background: #d1fae5;
    color: #047857;
}

.sc-readonly-badge {
    background: #ede9fe;
    color: var(--sc-violet);
}

/* Table */
.sc-table {
    margin: 0;
    min-width: 850px;
}

.sc-table thead th {
    background: #f5f7ff;
    color: var(--sc-muted);
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 0.65px;
    font-weight: 800;
    padding: 16px 19px;
    border-bottom: 1px solid #dde4ff;
    white-space: nowrap;
}

.sc-table tbody td {
    padding: 16px 19px;
    vertical-align: middle;
    border-bottom: 1px solid #eef2ff;
    background: #ffffff;
    font-size: 12.5px;
    color: var(--sc-muted);
}

.sc-table tbody tr:last-child td {
    border-bottom: 0;
}

.sc-table tbody tr:hover td {
    background: #f8faff;
}

.sc-product-name {
    font-weight: 800;
    font-size: 13px;
    color: var(--sc-ink);
    margin-bottom: 4px;
}

.sc-product-meta {
    font-size: 10.5px;
    color: var(--sc-muted);
}

.sc-system-qty {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #f5f7ff;
    border: 1px solid #ddd6fe;
    color: var(--sc-violet);
    font-weight: 800;
    padding: 8px 13px;
    border-radius: 10px;
    min-width: 75px;
}

.sc-qty-input {
    width: 135px;
    border: 1px solid #dde4ff;
    background: #ffffff;
    border-radius: 11px;
    padding: 10px 12px;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--sc-ink);
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: all 0.2s ease;
}

.sc-qty-input:focus,
.sc-note-input:focus {
    border-color: var(--sc-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    outline: none;
}

.sc-note-input {
    min-width: 145px;
    border: 1px solid #dde4ff;
    background: #ffffff;
    border-radius: 11px;
    padding: 10px 12px;
    font-size: 12px;
    color: var(--sc-ink);
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: all 0.2s ease;
}

.sc-variance {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 85px;
    padding: 8px 12px;
    border-radius: 10px;
    font-weight: 800;
    font-size: 12px;
}

.sc-positive {
    background: #d1fae5;
    color: #047857;
}

.sc-negative {
    background: #fce7f3;
    color: #be185d;
}

.sc-zero {
    background: #eef2ff;
    color: var(--sc-muted);
}

/* Footer */
.sc-form-footer {
    background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
    border-top: 1px solid #e0e7ff;
    padding: 19px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.sc-footer-info {
    font-size: 12px;
    color: var(--sc-muted);
    font-weight: 600;
}

.sc-btn {
    border-radius: 13px;
    padding: 11px 20px;
    font-size: 12.5px;
    font-weight: 800;
    border: none;
    cursor: pointer;
    transition: all 0.22s ease;
}

.sc-btn:hover {
    transform: translateY(-2px);
}

.sc-btn-save {
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    border: 1px solid rgba(255, 255, 255, 0.28);
    color: #ffffff;
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
        inset 0 -2px 4px rgba(30, 27, 75, 0.25);
}

.sc-btn-save:hover {
    color: #ffffff;
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.sc-btn-approve {
    background: linear-gradient(135deg, #10b981, #059669);
    border: 1px solid rgba(255, 255, 255, 0.28);
    color: #ffffff;
    box-shadow:
        0 10px 20px -6px rgba(16, 185, 129, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
}

.sc-btn-approve:hover {
    color: #ffffff;
    box-shadow:
        0 14px 26px -6px rgba(16, 185, 129, 0.60),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.sc-btn-reject {
    background: linear-gradient(145deg, #ffffff, #fff5f8);
    color: #be185d;
    border: 1px solid #fbcfe8;
    box-shadow: 0 5px 12px -4px rgba(236, 72, 153, 0.16);
}

.sc-btn-reject:hover {
    background: #fce7f3;
    color: #9d174d;
    border-color: #f9a8d4;
}

.sc-action-wrap {
    display: flex;
    justify-content: flex-end;
    flex-wrap: wrap;
    margin-top: 20px;
}

.sc-action-wrap form {
    margin-left: 10px;
}

.sc-empty {
    padding: 45px 20px;
    text-align: center;
    color: var(--sc-muted);
}

.sc-empty i {
    font-size: 28px;
    margin-bottom: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 64px;
    height: 64px;
    border-radius: 20px;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    color: #ffffff;
    box-shadow: 0 12px 24px -8px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

/* Alerts */
.sc-page .alert {
    border-radius: 15px;
    border: 0;
    background: #fce7f3;
    color: #be185d;
    box-shadow: 0 6px 16px -6px rgba(236, 72, 153, 0.25);
    font-size: 12.5px;
}

@media(max-width:767px) {
    .sc-topbar {
        align-items: flex-start;
    }

    .sc-title {
        font-size: 21px;
    }

    .sc-hero {
        padding: 22px;
    }

    .sc-count-number {
        font-size: 19px;
    }

    .sc-summary-wrap {
        padding: 15px;
    }

    .sc-section-header {
        padding: 18px;
    }

    .sc-form-footer {
        padding: 17px;
    }

    .sc-form-footer .sc-btn {
        width: 100%;
        margin-top: 8px;
    }

    .sc-action-wrap {
        display: block;
    }

    .sc-action-wrap form {
        margin: 10px 0 0;
    }

    .sc-action-wrap button {
        width: 100%;
    }
}
</style>

{{-- Page Header --}}
<div class="sc-topbar">
    <div>
        <h3 class="sc-title">
            <i class="fas fa-clipboard-check mr-2" style="color:var(--sc-violet);"></i>
            Stock Count Details
        </h3>
        <p class="sc-subtitle">
            Physical stock verification and inventory reconciliation.
        </p>
    </div>

    <a href="{{ route('stock-counts.index') }}" class="btn sc-back-btn">
        <i class="fas fa-arrow-left mr-2"></i>
        Back to Stock Counts
    </a>
</div>

{{-- Alerts --}}
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="fas fa-exclamation-circle mr-2"></i>
        {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <strong>
            <i class="fas fa-exclamation-triangle mr-2"></i>
            Please correct the following:
        </strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Stock Count Summary --}}
<div class="sc-card">

    <div class="sc-hero">
        <div class="sc-hero-content d-flex justify-content-between align-items-center flex-wrap">

            <div>
                <div class="sc-hero-label">
                    <i class="fas fa-clipboard-check mr-1"></i>
                    Physical Verification Record
                </div>

                <div class="sc-count-number">
                    {{ $stockCount->count_number }}
                </div>

                <div class="sc-date">
                    <i class="far fa-calendar-alt mr-2"></i>
                    {{ $stockCount->count_date?->format('d M Y') ?? 'N/A' }}
                </div>
            </div>

            <div class="mt-2">
                <span class="sc-status
                    {{ $stockCount->status === 'approved' ? 'sc-approved' :
                       ($stockCount->status === 'rejected' ? 'sc-rejected' : 'sc-pending') }}">

                    @if($stockCount->status === 'approved')
                        <i class="fas fa-check-circle mr-2"></i>
                    @elseif($stockCount->status === 'rejected')
                        <i class="fas fa-times-circle mr-2"></i>
                    @else
                        <i class="fas fa-clock mr-2"></i>
                    @endif

                    {{ strtoupper($stockCount->status) }}
                </span>
            </div>

        </div>
    </div>

    <div class="sc-summary-wrap">
        <div class="row">

            <div class="col-md-4 mb-3 mb-md-0">
                <div class="sc-summary-box sc-summary-orange">
                    <div class="sc-summary-top">
                        <span class="sc-summary-label">Total Items</span>
                        <div class="sc-summary-icon">
                            <i class="fas fa-boxes"></i>
                        </div>
                    </div>
                    <h4 class="sc-summary-value">
                        {{ $stockCount->items->count() }}
                    </h4>
                    <div class="sc-summary-note">
                        Products included in this count
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3 mb-md-0">
                <div class="sc-summary-box sc-summary-blue">
                    <div class="sc-summary-top">
                        <span class="sc-summary-label">Count Created By</span>
                        <div class="sc-summary-icon">
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                    <h6 class="sc-summary-value small-value">
                        {{ $stockCount->creator?->name ?? 'N/A' }}
                    </h6>
                    <div class="sc-summary-note">
                        Stock count creator
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="sc-summary-box sc-summary-green">
                    <div class="sc-summary-top">
                        <span class="sc-summary-label">Approved By</span>
                        <div class="sc-summary-icon">
                            <i class="fas fa-user-check"></i>
                        </div>
                    </div>
                    <h6 class="sc-summary-value small-value">
                        {{ $stockCount->approver?->name ?? 'Not Approved' }}
                    </h6>
                    <div class="sc-summary-note">
                        Stock count approval details
                    </div>
                </div>
            </div>

        </div>

        @if($stockCount->notes)
            <div class="sc-notes mt-3">
                <strong>
                    <i class="fas fa-sticky-note mr-2"></i>
                    Notes:
                </strong>
                {{ $stockCount->notes }}
            </div>
        @endif
    </div>
</div>

{{-- Physical Quantity Table --}}
<div class="sc-card">

    <div class="sc-section-header">

        <div class="sc-section-heading">
            <div class="sc-section-icon">
                <i class="fas fa-calculator"></i>
            </div>

            <div>
                <h5 class="sc-section-title">Physical Quantity Entry</h5>
                <p class="sc-section-subtitle">
                    Enter actual counted quantity and review stock variance.
                </p>
            </div>
        </div>

        @if($stockCount->status === 'pending')
            <span class="sc-editable-badge">
                <i class="fas fa-edit mr-1"></i>
                Editable
            </span>
        @else
            <span class="sc-readonly-badge">
                <i class="fas fa-lock mr-1"></i>
                Read Only
            </span>
        @endif

    </div>

    <div class="card-body p-0">

        @if($stockCount->status === 'pending')

            <form action="{{ route('stock-counts.physical.update',$stockCount->id) }}"
                  method="POST">
                @csrf

                <div class="table-responsive">
                    <table class="table sc-table">

                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>System Qty</th>
                                <th>Physical Qty</th>
                                <th>Variance</th>
                                <th>Notes</th>
                            </tr>
                        </thead>

                        <tbody>
                        @forelse($stockCount->items as $item)
                            <tr>
                                <td>
                                    <div class="sc-product-name">
                                        {{ $item->inventory?->product?->product_name ?? 'Unknown Product' }}
                                    </div>
                                    <div class="sc-product-meta">
                                        Inventory #{{ $item->inventory_id }}
                                    </div>
                                </td>

                                <td>
                                    <span class="sc-system-qty">
                                        {{ number_format((float)$item->system_quantity,3) }}
                                    </span>
                                </td>

                                <td>
                                    <input type="number"
                                           step="0.001"
                                           min="0"
                                           class="form-control sc-qty-input physical-input"
                                           name="items[{{ $item->id }}][physical_quantity]"
                                           value="{{ old('items.'.$item->id.'.physical_quantity', $item->physical_quantity) }}"
                                           data-system="{{ $item->system_quantity }}"
                                           required>
                                </td>

                                <td>
                                    <span class="sc-variance sc-zero variance-display">
                                        {{ $item->physical_quantity !== null
                                            ? number_format((float)$item->variance,3)
                                            : '—' }}
                                    </span>
                                </td>

                                <td>
                                    <input type="text"
                                           class="form-control sc-note-input"
                                           name="items[{{ $item->id }}][notes]"
                                           value="{{ old('items.'.$item->id.'.notes',$item->notes) }}"
                                           placeholder="Optional note">
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="sc-empty">
                                        <i class="fas fa-box-open"></i>
                                        <h6 class="font-weight-bold text-dark">No Inventory Items</h6>
                                        <p class="mb-0">
                                            No inventory items are available in this stock count.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>

                    </table>
                </div>

                @if($stockCount->items->count())
                    <div class="sc-form-footer">

                        <div class="sc-footer-info">
                            <i class="fas fa-info-circle mr-1" style="color:var(--sc-violet);"></i>
                            Variance = Physical Quantity − System Quantity
                        </div>

                        <button type="submit" class="btn sc-btn sc-btn-save">
                            <i class="fas fa-save mr-2"></i>
                            Save Physical Count
                        </button>

                    </div>
                @endif
            </form>

        @else

            <div class="table-responsive">
                <table class="table sc-table">

                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>System Qty</th>
                            <th>Physical Qty</th>
                            <th>Variance</th>
                            <th>Notes</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($stockCount->items as $item)
                        <tr>
                            <td>
                                <div class="sc-product-name">
                                    {{ $item->inventory?->product?->product_name ?? 'Unknown Product' }}
                                </div>
                                <div class="sc-product-meta">
                                    Inventory #{{ $item->inventory_id }}
                                </div>
                            </td>

                            <td>
                                <span class="sc-system-qty">
                                    {{ number_format((float)$item->system_quantity,3) }}
                                </span>
                            </td>

                            <td class="font-weight-bold" style="color:var(--sc-ink);">
                                {{ $item->physical_quantity !== null
                                    ? number_format((float)$item->physical_quantity,3)
                                    : '—' }}
                            </td>

                            <td>
                                <span class="sc-variance
                                    {{ $item->variance > 0 ? 'sc-positive' :
                                       ($item->variance < 0 ? 'sc-negative' : 'sc-zero') }}">
                                    {{ $item->variance !== null
                                        ? number_format((float)$item->variance,3)
                                        : '—' }}
                                </span>
                            </td>

                            <td class="text-muted small">
                                {{ $item->notes ?? '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="sc-empty">
                                    <i class="fas fa-box-open"></i>
                                    <h6 class="font-weight-bold text-dark">No Inventory Items</h6>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>

                </table>
            </div>

        @endif
    </div>
</div>

{{-- Approve / Reject --}}
@if($stockCount->status === 'pending')

    <div class="sc-action-wrap">

        <form action="{{ route('stock-counts.reject',$stockCount->id) }}"
              method="POST"
              onsubmit="return confirm('Reject this stock count?')">
            @csrf

            <button type="submit" class="btn sc-btn sc-btn-reject">
                <i class="fas fa-times mr-2"></i>
                Reject
            </button>
        </form>

        <form action="{{ route('stock-counts.approve',$stockCount->id) }}"
              method="POST"
              onsubmit="return confirm('Approve stock count and update inventory?')">
            @csrf

            <button type="submit" class="btn sc-btn sc-btn-approve">
                <i class="fas fa-check-circle mr-2"></i>
                Approve & Update Stock
            </button>
        </form>

    </div>

@endif

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.physical-input').forEach(function(input) {

        function calculateVariance() {

            const physical = parseFloat(input.value);
            const system = parseFloat(input.dataset.system);
            const display = input.closest('tr').querySelector('.variance-display');

            if (input.value === '' || isNaN(physical)) {
                display.textContent = '—';
                display.className = 'sc-variance sc-zero variance-display';
                return;
            }

            const variance = physical - system;

            display.textContent = variance.toFixed(3);

            display.className = 'sc-variance variance-display ' +
                (variance > 0 ? 'sc-positive' :
                (variance < 0 ? 'sc-negative' : 'sc-zero'));
        }

        input.addEventListener('input', calculateVariance);
        calculateVariance();
    });

});
</script>
@endsection