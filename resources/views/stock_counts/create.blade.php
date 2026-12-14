@extends('layouts.app')

@section('title', 'Create Stock Count')
@section('page_title', 'Create Stock Count')
@section('page_subtitle', 'Select inventory items for physical verification')

@section('content')

<div class="container-fluid py-4 stock-create-page">

<style>
    :root {
        --scc-ink: #13112b;
        --scc-muted: #5c647d;
        --scc-cyan: #06b6d4;
        --scc-violet: #7c3aed;
        --scc-magenta: #ec4899;
        --scc-emerald: #10b981;
        --scc-cobalt: #2563eb;
    }

    .stock-create-page {
        color: var(--scc-ink);
        font-family: 'DM Sans', 'Manrope', sans-serif;
        padding-bottom: 30px;
    }

    /* =========================
       3D STUDIO PAGE HEADER
    ========================= */
    .sc-page-header {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 24px;
        padding: 27px 30px;
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    }

    .sc-page-header:before {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        top: -120px;
        right: 115px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
        pointer-events: none;
    }

    .sc-page-header:after {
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

    .sc-header-content {
        position: relative;
        z-index: 2;
    }

    .sc-header-icon {
        width: 58px;
        height: 58px;
        flex: 0 0 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 18px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        color: #ffffff;
        font-size: 23px;
        border: 1px solid rgba(255, 255, 255, 0.35);
        box-shadow:
            0 12px 22px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .sc-page-title {
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        font-size: 24px;
        letter-spacing: -0.4px;
        color: #ffffff;
        margin-bottom: 6px;
    }

    .sc-page-subtitle {
        color: #cbd5e1;
        font-size: 13px;
        margin: 0;
    }

    /* BUTTONS */
    .sc-btn {
        border-radius: 13px;
        padding: 11px 20px;
        font-size: 12.5px;
        font-weight: 800;
        transition: all 0.22s ease;
    }

    .sc-btn:hover {
        transform: translateY(-2px);
    }

    .sc-btn-primary {
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.28);
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
            inset 0 -2px 4px rgba(30, 27, 75, 0.25);
    }

    .sc-btn-primary:hover,
    .sc-btn-primary:focus {
        color: #ffffff;
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .sc-btn-light {
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.24);
        box-shadow: 0 8px 18px -6px rgba(0, 0, 0, 0.25);
    }

    .sc-btn-light:hover {
        background: #ffffff;
        color: var(--scc-ink);
        border-color: #ffffff;
        text-decoration: none;
    }

    .sc-btn-cancel {
        background: linear-gradient(145deg, #ffffff, #f8faff);
        color: var(--scc-ink);
        border: 1px solid #dde4ff !important;
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    }

    .sc-btn-cancel:hover {
        background: #eef2ff;
        color: var(--scc-violet);
        border-color: #c7d2fe !important;
        text-decoration: none;
    }

    /* MAIN CARD */
    .sc-main-card {
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        overflow: hidden;
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    }

    .sc-card-header {
        padding: 22px 26px;
        background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
        border-bottom: 1px solid #e0e7ff;
    }

    .sc-card-heading {
        font-family: 'Manrope', sans-serif;
        color: var(--scc-ink);
        font-size: 16.5px;
        font-weight: 800;
    }

    .sc-card-heading i {
        color: var(--scc-violet);
    }

    .sc-card-body {
        padding: 27px;
    }

    .sc-label {
        display: block;
        font-size: 12px;
        font-weight: 800;
        color: var(--scc-ink);
        margin-bottom: 8px;
    }

    .sc-input {
        border-radius: 12px;
        padding: 11px 15px;
        border: 1px solid #dde4ff;
        background: #ffffff;
        transition: all 0.2s ease;
        width: 100%;
        height: auto;
        font-size: 12.5px;
        color: var(--scc-ink);
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    }

    .sc-input:hover {
        border-color: #c7d2fe;
    }

    .sc-input:focus {
        border-color: var(--scc-violet);
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
        outline: none;
    }

    /* =========================
       3D TACTILE PRODUCT SECTION
    ========================= */
    .sc-product-section {
        background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 22px;
        padding: 21px;
        box-shadow:
            0 12px 26px -12px rgba(30, 27, 75, 0.12),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
            inset 0 -3px 6px rgba(148, 163, 184, 0.12);
    }

    .sc-section-title {
        font-family: 'Manrope', sans-serif;
        color: var(--scc-ink);
        font-size: 15px;
        font-weight: 800;
    }

    .sc-section-title i {
        color: var(--scc-violet);
    }

    .sc-section-subtitle {
        color: var(--scc-muted);
        font-size: 12px;
    }

    .sc-product-box {
        max-height: 390px;
        overflow-y: auto;
        overflow-x: hidden;
        border: 1px solid #dde4ff;
        border-radius: 17px;
        background: #ffffff;
        box-shadow: 0 8px 20px -10px rgba(30, 27, 75, 0.10);
    }

    .sc-product-box::-webkit-scrollbar {
        width: 7px;
    }

    .sc-product-box::-webkit-scrollbar-thumb {
        background: #c7d2fe;
        border-radius: 10px;
    }

    .sc-product-box::-webkit-scrollbar-track {
        background: #f5f7ff;
    }

    .sc-product-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px 18px;
        border-bottom: 1px solid #eef2ff;
        cursor: pointer;
        margin: 0;
        min-width: 0;
        transition: background 0.18s ease;
    }

    .sc-product-row:last-child {
        border-bottom: none;
    }

    .sc-product-row:hover {
        background: #f8faff;
    }

    .sc-product-left {
        display: flex;
        align-items: center;
        flex: 1 1 auto;
        min-width: 0;
    }

    .sc-checkbox-wrap {
        width: 27px;
        height: 27px;
        flex: 0 0 27px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 13px;
    }

    .sc-check {
        width: 19px !important;
        height: 19px !important;
        min-width: 19px;
        max-width: 19px;
        flex: 0 0 19px;
        margin: 0 !important;
        padding: 0 !important;
        position: relative;
        cursor: pointer;
        accent-color: #7c3aed;
        box-shadow: none !important;
        border-radius: 5px;
    }

    .sc-check:focus {
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.16) !important;
    }

    .sc-product-info {
        min-width: 0;
        flex: 1;
    }

    .sc-product-name {
        font-size: 13.5px;
        font-weight: 800;
        color: var(--scc-ink);
        margin-bottom: 4px;
        overflow-wrap: anywhere;
    }

    .sc-product-meta {
        font-size: 11px;
        color: var(--scc-muted);
    }

    .sc-system-stock {
        flex: 0 0 auto;
        background: #f5f7ff;
        color: var(--scc-violet);
        border: 1px solid #ddd6fe;
        border-radius: 10px;
        padding: 8px 12px;
        font-size: 11.5px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* SELECTED COUNT */
    .sc-selected-box {
        background: linear-gradient(135deg, #f5f7ff 0%, #ede9fe 100%);
        border: 1px solid #ddd6fe;
        color: var(--scc-violet);
        padding: 11px 16px;
        border-radius: 13px;
        font-size: 12.5px;
        font-weight: 800;
        box-shadow: 0 6px 14px -6px rgba(124, 58, 237, 0.14);
    }

    .sc-selected-number {
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        font-size: 17px;
        margin-left: 4px;
    }

    /* SELECT ALL / CLEAR BUTTONS */
    .sc-select-btn {
        border-radius: 50px;
        font-size: 11px;
        font-weight: 800;
        transition: all 0.2s ease;
    }

    .sc-select-btn-primary {
        color: var(--scc-violet);
        border-color: #c7d2fe;
        background: #ffffff;
    }

    .sc-select-btn-primary:hover {
        color: #ffffff;
        border-color: transparent;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
    }

    .sc-select-btn-clear {
        color: var(--scc-muted);
        border-color: #dde4ff;
        background: #ffffff;
    }

    .sc-select-btn-clear:hover {
        color: var(--scc-ink);
        border-color: #c7d2fe;
        background: #eef2ff;
    }

    /* EMPTY STATE */
    .sc-empty {
        padding: 45px 20px;
        text-align: center;
        color: var(--scc-muted);
    }

    .sc-empty-icon {
        width: 68px;
        height: 68px;
        margin: 0 auto 14px;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.45);
        border-radius: 22px;
        box-shadow: 0 12px 24px -8px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
    }

    /* FORM FOOTER */
    .sc-form-footer {
        border-top: 1px solid #e0e7ff;
        margin-top: 25px;
        padding-top: 22px;
    }

    /* ALERT */
    .sc-alert {
        border-radius: 15px;
        border: none;
        background: #fce7f3;
        color: #be185d;
        box-shadow: 0 6px 16px -6px rgba(236, 72, 153, 0.25);
        font-size: 12.5px;
    }

    /* RESPONSIVE */
    @media(max-width:768px) {
        .stock-create-page {
            padding-left: 10px;
            padding-right: 10px;
        }

        .sc-page-header {
            padding: 20px;
            border-radius: 20px;
        }

        .sc-page-title {
            font-size: 20px;
        }

        .sc-card-body {
            padding: 18px;
        }

        .sc-card-header {
            padding: 19px;
        }

        .sc-product-section {
            padding: 14px;
        }

        .sc-product-row {
            padding: 13px 11px;
        }

        .sc-system-stock {
            padding: 7px 9px;
            font-size: 11px;
        }
    }

    @media(max-width:480px) {
        .sc-header-icon {
            width: 48px;
            height: 48px;
            flex-basis: 48px;
            font-size: 20px;
        }

        .sc-product-row {
            align-items: flex-start;
        }

        .sc-system-stock {
            white-space: normal;
            text-align: center;
            max-width: 90px;
        }

        .sc-checkbox-wrap {
            width: 23px;
            flex-basis: 23px;
            margin-right: 8px;
        }

        .sc-page-header .sc-header-content {
            align-items: flex-start !important;
        }
    }
</style>

{{-- PAGE HEADER --}}
<div class="sc-page-header mb-4">
    <div class="sc-header-content d-flex justify-content-between align-items-center flex-wrap">

        <div class="d-flex align-items-center mb-2 mb-md-0">
            <div class="sc-header-icon mr-3">
                <i class="fas fa-clipboard-check"></i>
            </div>

            <div>
                <h3 class="sc-page-title">Create Stock Count</h3>
                <p class="sc-page-subtitle">
                    Select inventory items for physical verification.
                </p>
            </div>
        </div>

        <a href="{{ route('stock-counts.index') }}"
           class="btn sc-btn sc-btn-light">
            <i class="fas fa-arrow-left mr-2"></i>
            Back
        </a>

    </div>
</div>

{{-- VALIDATION --}}
@if($errors->any())
    <div class="alert alert-danger sc-alert mb-4">
        <strong><i class="fas fa-exclamation-circle mr-1"></i> Please correct the following:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- MAIN FORM CARD --}}
<div class="sc-main-card">

    <div class="sc-card-header">
        <h5 class="sc-card-heading mb-1">
            <i class="fas fa-boxes mr-2"></i>
            Physical Inventory Verification
        </h5>
        <small class="text-muted">
            Choose products and create a new verification session.
        </small>
    </div>

    <div class="sc-card-body">

        <form action="{{ route('stock-counts.store') }}" method="POST">
            @csrf

            {{-- DATE & NOTES --}}
            <div class="row mb-4">

                <div class="col-md-6 mb-3 mb-md-0">
                    <label class="sc-label">Stock Count Date *</label>
                    <input type="date"
                           name="count_date"
                           class="form-control sc-input"
                           value="{{ old('count_date', date('Y-m-d')) }}"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="sc-label">Notes</label>
                    <input type="text"
                           name="notes"
                           class="form-control sc-input"
                           value="{{ old('notes') }}"
                           placeholder="Optional verification notes">
                </div>

            </div>

            {{-- PRODUCT SECTION --}}
            <div class="sc-product-section">

                <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">

                    <div class="mb-2 mb-md-0">
                        <h6 class="sc-section-title mb-1">
                            <i class="fas fa-list-check mr-2"></i>
                            Select Inventory Items
                        </h6>
                        <small class="sc-section-subtitle">
                            Select one or multiple products.
                        </small>
                    </div>

                    <div class="d-flex flex-wrap">
                        <button type="button"
                                id="selectAll"
                                class="btn btn-sm btn-outline-primary sc-select-btn sc-select-btn-primary px-3 mr-2 mb-1">
                            <i class="fas fa-check-double mr-1"></i>
                            Select All
                        </button>

                        <button type="button"
                                id="clearAll"
                                class="btn btn-sm sc-select-btn sc-select-btn-clear px-3 mb-1">
                            <i class="fas fa-times mr-1"></i>
                            Clear
                        </button>
                    </div>

                </div>

                {{-- SEARCH --}}
                <div class="position-relative mb-3">
                    <i class="fas fa-search position-absolute"
                       style="left:15px;top:14px;color:var(--scc-violet);"></i>

                    <input type="text"
                           id="productSearch"
                           class="form-control sc-input"
                           style="padding-left:42px;"
                           placeholder="Search product / variant / batch...">
                </div>

                {{-- INVENTORY LIST --}}
                <div class="sc-product-box">

                    @forelse($inventory as $item)

                        <label class="sc-product-row inventory-row">

                            <div class="sc-product-left">

                                <div class="sc-checkbox-wrap">
                                    <input type="checkbox"
                                           class="sc-check inventory-check"
                                           name="inventory_ids[]"
                                           value="{{ $item->id }}"
                                           {{ in_array($item->id, old('inventory_ids', [])) ? 'checked' : '' }}>
                                </div>

                                <div class="sc-product-info">
                                    <div class="sc-product-name">
                                        {{ $item->product?->product_name ?? 'Unknown Product' }}
                                    </div>

                                    <div class="sc-product-meta">
                                        <i class="fas fa-barcode mr-1"></i>
                                        Inventory ID: {{ $item->id }}
                                    </div>
                                </div>

                            </div>

                            <span class="sc-system-stock">
                                <i class="fas fa-cubes mr-1"></i>
                                System: {{ number_format((float)$item->quantity, 3) }}
                            </span>

                        </label>

                    @empty

                        <div class="sc-empty">
                            <div class="sc-empty-icon">
                                <i class="fas fa-box-open"></i>
                            </div>
                            <h6 class="font-weight-bold" style="color:var(--scc-ink);">No Inventory Items</h6>
                            <p class="mb-0">No inventory items available.</p>
                        </div>

                    @endforelse

                </div>

                {{-- SELECTED COUNT --}}
                <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">

                    <div class="sc-selected-box mb-2 mb-md-0">
                        <i class="fas fa-check-circle mr-2"></i>
                        Selected Items:
                        <span id="selectedCount" class="sc-selected-number">0</span>
                    </div>

                    <small class="text-muted">
                        <i class="fas fa-info-circle mr-1"></i>
                        Select products to continue.
                    </small>

                </div>

            </div>

            {{-- FORM FOOTER --}}
            <div class="sc-form-footer d-flex justify-content-end flex-wrap">

                <a href="{{ route('stock-counts.index') }}"
                   class="btn sc-btn sc-btn-cancel mr-2 mb-2">
                    Cancel
                </a>

                <button type="submit"
                        class="btn sc-btn sc-btn-primary mb-2">
                    <i class="fas fa-check-circle mr-2"></i>
                    Create Stock Count
                </button>

            </div>

        </form>

    </div>
</div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const checkboxes = document.querySelectorAll('.inventory-check');
    const selectedCount = document.getElementById('selectedCount');
    const searchInput = document.getElementById('productSearch');
    const rows = document.querySelectorAll('.inventory-row');

    function updateCount() {
        const count = document.querySelectorAll('.inventory-check:checked').length;
        selectedCount.textContent = count;
    }

    // Checkbox selection
    checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', updateCount);
    });

    // Select visible products only
    document.getElementById('selectAll').addEventListener('click', function () {
        rows.forEach(function (row) {
            if (row.style.display !== 'none') {
                const checkbox = row.querySelector('.inventory-check');

                if (checkbox) {
                    checkbox.checked = true;
                }
            }
        });

        updateCount();
    });

    // Clear all selections
    document.getElementById('clearAll').addEventListener('click', function () {
        checkboxes.forEach(function (checkbox) {
            checkbox.checked = false;
        });

        updateCount();
    });

    // Product search
    searchInput.addEventListener('input', function () {
        const search = this.value.toLowerCase().trim();

        rows.forEach(function (row) {
            const name = row.querySelector('.sc-product-name').textContent.toLowerCase();
            const meta = row.querySelector('.sc-product-meta').textContent.toLowerCase();

            row.style.display = (name.includes(search) || meta.includes(search))
                ? 'flex'
                : 'none';
        });
    });

    // Initial selected count
    updateCount();
});
</script>

@endsection