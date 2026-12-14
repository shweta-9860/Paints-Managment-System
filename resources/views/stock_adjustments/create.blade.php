@extends('layouts.app')

@section('title', 'Create Stock Adjustment')
@section('page_title', 'Create Stock Adjustment')
@section('page_subtitle', 'Manage inventory stock corrections and adjustments')

@push('styles')
<style>
    :root {
        --sac-ink: #13112b;
        --sac-muted: #5c647d;
        --sac-cyan: #06b6d4;
        --sac-violet: #7c3aed;
        --sac-magenta: #ec4899;
        --sac-emerald: #10b981;
        --sac-cobalt: #2563eb;
    }

    .sa-create-page {
        padding: 10px 5px 30px;
        color: var(--sac-ink);
        font-family: 'DM Sans', 'Manrope', sans-serif;
    }

    /* =========================
       3D STUDIO HERO BANNER
    ========================= */
    .sa-create-hero {
        position: relative;
        overflow: hidden;
        padding: 27px 30px;
        margin-bottom: 24px;
        border-radius: 24px;
        color: #ffffff;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    }

    .sa-create-hero::before {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        right: 105px;
        top: -120px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
        pointer-events: none;
    }

    .sa-create-hero::after {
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

    .sa-create-hero > div:first-child {
        position: relative;
        z-index: 2;
    }

    .sa-create-hero h3 {
        margin: 0 0 7px;
        color: #ffffff;
        font-family: 'Manrope', sans-serif;
        font-size: 23px;
        font-weight: 800;
        letter-spacing: -0.4px;
    }

    .sa-create-hero p {
        margin: 0;
        color: #cbd5e1;
        font-size: 13px;
    }

    .sa-create-hero-icon {
        position: absolute;
        top: 50%;
        right: 30px;
        width: 68px;
        height: 68px;
        display: flex;
        align-items: center;
        justify-content: center;
        transform: translateY(-50%);
        border: 1px solid rgba(255, 255, 255, 0.35);
        border-radius: 20px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        color: #ffffff;
        font-size: 26px;
        box-shadow:
            0 12px 22px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        z-index: 2;
    }

    /* Back Button */
    .sa-back-btn {
        display: inline-flex;
        align-items: center;
        padding: 10px 18px;
        margin-top: 15px;
        border: 1px solid rgba(255, 255, 255, 0.24);
        border-radius: 13px;
        color: #ffffff;
        background: rgba(255, 255, 255, 0.12);
        font-size: 12px;
        font-weight: 800;
        box-shadow: 0 8px 18px -6px rgba(0, 0, 0, 0.25);
        transition: all 0.22s ease;
    }

    .sa-back-btn:hover {
        color: var(--sac-ink);
        background: #ffffff;
        border-color: #ffffff;
        text-decoration: none;
        transform: translateY(-2px);
    }

    /* Main Form Card */
    .sa-form-card {
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        background: rgba(255, 255, 255, 0.94);
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    }

    .sa-card-header {
        display: flex;
        align-items: center;
        padding: 22px 26px;
        border-bottom: 1px solid #e0e7ff;
        background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
    }

    .sa-card-header-icon {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 13px;
        border: 1px solid rgba(255, 255, 255, 0.45);
        border-radius: 14px;
        color: #ffffff;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        font-size: 18px;
        flex-shrink: 0;
    }

    .sa-card-header h5 {
        margin: 0;
        color: var(--sac-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 16px;
        font-weight: 800;
    }

    .sa-card-header p {
        margin: 4px 0 0;
        color: var(--sac-muted);
        font-size: 11.5px;
    }

    .sa-card-body {
        padding: 28px;
    }

    /* =========================
       3D TACTILE CLAY SECTIONS
    ========================= */
    .sa-section-box {
        padding: 20px 22px;
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.92);
        box-shadow:
            0 12px 26px -12px rgba(30, 27, 75, 0.12),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
            inset 0 -3px 6px rgba(148, 163, 184, 0.12);
        margin-bottom: 22px;
    }

    .sa-section-inventory {
        background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
    }

    .sa-section-adjustment {
        background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
    }

    .sa-section-reason {
        background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
    }

    .sa-section-heading {
        display: flex;
        align-items: center;
        margin-bottom: 19px;
        color: var(--sac-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 13.5px;
        font-weight: 800;
    }

    .sa-section-heading i {
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
        border-radius: 11px;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.45);
        font-size: 14px;
    }

    .sa-section-inventory .sa-section-heading i {
        background: linear-gradient(145deg, #06b6d4, #2563eb);
        box-shadow: 0 8px 16px -5px rgba(6, 182, 212, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .sa-section-adjustment .sa-section-heading i {
        background: linear-gradient(145deg, #7c3aed, #ec4899);
        box-shadow: 0 8px 16px -5px rgba(124, 58, 237, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .sa-section-reason .sa-section-heading i {
        background: linear-gradient(145deg, #10b981, #059669);
        box-shadow: 0 8px 16px -5px rgba(16, 185, 129, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .sa-divider {
        margin: 4px 0 22px;
        border-top: 1px solid #e0e7ff;
    }

    /* Form Fields */
    .sa-form-group {
        width: 100%;
        margin-bottom: 20px;
    }

    .sa-form-group:last-child {
        margin-bottom: 0;
    }

    .sa-form-group label {
        display: block;
        width: 100%;
        margin-bottom: 8px;
        color: var(--sac-ink);
        font-size: 12px;
        font-weight: 800;
    }

    .sa-form-group label .required {
        color: #ec4899;
    }

    .sa-form-card .form-control {
        display: block;
        width: 100%;
        min-height: 46px;
        padding: 11px 14px;
        border: 1px solid #dde4ff;
        border-radius: 12px;
        color: var(--sac-ink);
        background-color: #ffffff;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
        font-size: 12.5px;
        transition: all 0.2s ease;
    }

    .sa-form-card select.form-control {
        height: 46px;
    }

    .sa-form-card textarea.form-control {
        min-height: 110px;
        resize: vertical;
    }

    .sa-form-card .form-control:hover {
        border-color: #c7d2fe;
    }

    .sa-form-card .form-control:focus {
        border-color: var(--sac-violet);
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    }

    .sa-form-card .form-control[readonly] {
        color: var(--sac-violet);
        background: #f5f7ff;
        font-weight: 800;
    }

    .sa-form-card .form-control.is-invalid {
        border-color: #ec4899;
    }

    .sa-field-help {
        display: block;
        margin-top: 6px;
        color: var(--sac-muted);
        font-size: 10.5px;
    }

    /* Current Stock Card */
    .sa-stock-box {
        position: relative;
        overflow: hidden;
        padding: 20px 22px;
        margin-bottom: 22px;
        border: 1px solid #ddd6fe;
        border-radius: 18px;
        background: linear-gradient(135deg, #f5f7ff 0%, #ede9fe 100%);
        box-shadow: 0 8px 20px -8px rgba(124, 58, 237, 0.18);
    }

    .sa-stock-box:after {
        content: "";
        position: absolute;
        top: -45px;
        right: -30px;
        width: 125px;
        height: 125px;
        background: rgba(255, 255, 255, 0.45);
        border-radius: 50%;
        pointer-events: none;
    }

    .sa-stock-heading {
        display: flex;
        align-items: center;
        color: var(--sac-violet);
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.55px;
    }

    .sa-stock-heading i {
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
        border: 1px solid rgba(255, 255, 255, 0.55);
        border-radius: 11px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        color: #ffffff;
        box-shadow: 0 6px 14px -5px rgba(124, 58, 237, 0.45);
        font-size: 14px;
    }

    .sa-stock-value {
        position: relative;
        z-index: 1;
        margin-top: 13px;
        color: var(--sac-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 21px;
        font-weight: 800;
    }

    .sa-stock-help {
        position: relative;
        z-index: 1;
        margin-top: 6px;
        color: var(--sac-muted);
        font-size: 11px;
        font-weight: 600;
    }

    /* Cost Preview */
    .sa-cost-preview {
        border-color: #ddd6fe !important;
        background: #f5f7ff !important;
        color: var(--sac-violet) !important;
        font-weight: 800 !important;
    }

    /* Submit Button */
    .sa-submit-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 46px;
        padding: 11px 22px;
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 13px;
        color: #ffffff;
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
            inset 0 -2px 4px rgba(30, 27, 75, 0.25);
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.22s ease;
    }

    .sa-submit-btn:hover {
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .sa-submit-btn:focus {
        color: #ffffff;
        outline: none;
    }

    /* Cancel Button */
    .sa-cancel-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 46px;
        padding: 11px 22px;
        border: 1px solid #dde4ff;
        border-radius: 13px;
        color: var(--sac-ink);
        background: linear-gradient(145deg, #ffffff, #f8faff);
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
        font-size: 12px;
        font-weight: 800;
        transition: all 0.22s ease;
    }

    .sa-cancel-btn:hover {
        color: var(--sac-violet);
        border-color: #c7d2fe;
        background: #eef2ff;
        text-decoration: none;
        transform: translateY(-2px);
    }

    .sa-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
    }

    .sa-actions .btn + .btn {
        margin-left: 10px;
    }

    /* Error Alert */
    .sa-error-alert {
        border: none;
        border-radius: 15px;
        color: #be185d;
        background: #fce7f3;
        box-shadow: 0 6px 16px -6px rgba(236, 72, 153, 0.25);
        font-size: 12.5px;
    }

    @media(max-width: 767px) {
        .sa-create-page {
            padding-left: 0;
            padding-right: 0;
        }

        .sa-create-hero {
            padding: 21px 18px;
        }

        .sa-create-hero h3 {
            font-size: 19px;
        }

        .sa-create-hero-icon {
            right: 16px;
            width: 49px;
            height: 49px;
            border-radius: 14px;
            font-size: 20px;
        }

        .sa-back-btn {
            margin-top: 16px;
        }

        .sa-card-header {
            padding: 18px;
        }

        .sa-card-body {
            padding: 19px;
        }

        .sa-section-box {
            padding: 16px;
        }

        .sa-stock-box {
            padding: 17px;
        }

        .sa-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .sa-actions .btn {
            width: 100%;
        }

        .sa-actions .btn + .btn {
            margin: 0 0 10px;
        }
    }
</style>
@endpush

@section('content')

<div class="container-fluid sa-create-page">

    {{-- 3D Studio Hero --}}
    <div class="sa-create-hero">

        <div class="pr-5">
            <h3>Create Stock Adjustment</h3>
            <p>Record inventory corrections and manage stock quantity changes.</p>

            <a href="{{ route('stock-adjustments.index') }}"
               class="sa-back-btn">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Adjustments
            </a>
        </div>

        <div class="sa-create-hero-icon">
            <i class="fas fa-sliders-h"></i>
        </div>

    </div>

    {{-- Error Messages --}}
    @if($errors->any())
        <div class="alert sa-error-alert alert-dismissible fade show">

            <strong>
                <i class="fas fa-exclamation-circle mr-2"></i>
                Please correct the following errors:
            </strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>

        </div>
    @endif

    {{-- Form Card --}}
    <div class="row justify-content-center">

        <div class="col-12 col-xl-10 col-lg-11">

            <div class="sa-form-card">

                {{-- Card Header --}}
                <div class="sa-card-header">

                    <div class="sa-card-header-icon">
                        <i class="fas fa-edit"></i>
                    </div>

                    <div>
                        <h5>Adjustment Details</h5>
                        <p>Stock quantity will be updated only after approval.</p>
                    </div>

                </div>

                {{-- Card Body --}}
                <div class="sa-card-body">

                    <form action="{{ route('stock-adjustments.store') }}"
                          method="POST">

                        @csrf

                        {{-- Inventory Section --}}
                        <div class="sa-section-box sa-section-inventory">
                            <div class="sa-section-heading">
                                <i class="fas fa-boxes"></i>
                                Inventory Information
                            </div>

                            {{-- Product --}}
                            <div class="sa-form-group">

                                <label for="inventory_id">
                                    Select Product / Inventory
                                    <span class="required">*</span>
                                </label>

                                <select name="inventory_id"
                                        id="inventory_id"
                                        class="form-control @error('inventory_id') is-invalid @enderror"
                                        required>

                                    <option value="">-- Select Product --</option>

                                    @foreach($inventories as $inventory)

                                        <option value="{{ $inventory->id }}"
                                                data-stock="{{ $inventory->quantity }}"
                                                data-cost="{{ $inventory->average_cost }}"
                                                {{ old('inventory_id') == $inventory->id ? 'selected' : '' }}>

                                            {{ $inventory->product?->product_name ?? 'N/A' }}
                                            | Stock: {{ number_format((float)$inventory->quantity, 3) }}
                                            | Inventory #{{ $inventory->id }}

                                        </option>

                                    @endforeach

                                </select>

                                @error('inventory_id')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror

                                <small class="sa-field-help">
                                    Select the inventory item for which stock needs correction.
                                </small>

                            </div>
                        </div>

                        {{-- Adjustment Section --}}
                        <div class="sa-section-box sa-section-adjustment">
                            <div class="sa-section-heading">
                                <i class="fas fa-exchange-alt"></i>
                                Adjustment Information
                            </div>

                            {{-- Type + Quantity --}}
                            <div class="row">

                                <div class="col-md-6">

                                    <div class="sa-form-group">

                                        <label for="adjustment_type">
                                            Adjustment Type
                                            <span class="required">*</span>
                                        </label>

                                        <select name="adjustment_type"
                                                id="adjustment_type"
                                                class="form-control"
                                                required>

                                            <option value="increase"
                                                {{ old('adjustment_type', 'increase') == 'increase' ? 'selected' : '' }}>
                                                Increase Stock (+)
                                            </option>

                                            <option value="decrease"
                                                {{ old('adjustment_type') == 'decrease' ? 'selected' : '' }}>
                                                Decrease Stock (-)
                                            </option>

                                        </select>

                                    </div>

                                </div>

                                <div class="col-md-6">

                                    <div class="sa-form-group">

                                        <label for="quantity">
                                            Adjustment Quantity
                                            <span class="required">*</span>
                                        </label>

                                        <input type="number"
                                               name="quantity"
                                               id="quantity"
                                               class="form-control @error('quantity') is-invalid @enderror"
                                               step="0.001"
                                               min="0.001"
                                               value="{{ old('quantity') }}"
                                               placeholder="Enter adjustment quantity"
                                               required>

                                        @error('quantity')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror

                                    </div>

                                </div>

                            </div>

                            {{-- Cost Section --}}
                            <div class="row">

                                <div class="col-md-6">

                                    <div class="sa-form-group">

                                        <label for="unit_cost">
                                            Unit Cost (₹)
                                            <span class="required">*</span>
                                        </label>

                                        <input type="number"
                                               name="unit_cost"
                                               id="unit_cost"
                                               class="form-control @error('unit_cost') is-invalid @enderror"
                                               step="0.01"
                                               min="0"
                                               value="{{ old('unit_cost', 0) }}"
                                               placeholder="Enter unit cost"
                                               required>

                                        @error('unit_cost')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror

                                    </div>

                                </div>

                                <div class="col-md-6">

                                    <div class="sa-form-group">

                                        <label for="total_cost_preview">
                                            Total Adjustment Cost (₹)
                                        </label>

                                        <input type="text"
                                               id="total_cost_preview"
                                               class="form-control sa-cost-preview"
                                               value="0.00"
                                               readonly>

                                        <small class="sa-field-help">
                                            Automatically calculated quantity × unit cost.
                                        </small>

                                    </div>

                                </div>

                            </div>
                        </div>

                        {{-- Current Stock Card --}}
                        <div class="sa-stock-box">

                            <div class="sa-stock-heading">
                                <i class="fas fa-boxes"></i>
                                Current Inventory Stock
                            </div>

                            <div class="sa-stock-value" id="current_stock">
                                Select a product to view stock
                            </div>

                            <div class="sa-stock-help">
                                <i class="fas fa-info-circle mr-1"></i>
                                Decrease quantity cannot exceed available stock.
                            </div>

                        </div>

                        {{-- Reason Section --}}
                        <div class="sa-section-box sa-section-reason">
                            <div class="sa-section-heading">
                                <i class="fas fa-clipboard-list"></i>
                                Reason & Additional Details
                            </div>

                            {{-- Reason --}}
                            <div class="sa-form-group">

                                <label for="reason">
                                    Adjustment Reason
                                    <span class="required">*</span>
                                </label>

                                <select name="reason"
                                        id="reason"
                                        class="form-control @error('reason') is-invalid @enderror"
                                        required>

                                    <option value="">-- Select Reason --</option>

                                    @foreach([
                                        'Physical Stock Correction',
                                        'Damaged Stock',
                                        'Expired Stock',
                                        'Stock Found',
                                        'Stock Loss',
                                        'Other'
                                    ] as $reason)

                                        <option value="{{ $reason }}"
                                            {{ old('reason') == $reason ? 'selected' : '' }}>
                                            {{ $reason }}
                                        </option>

                                    @endforeach

                                </select>

                                @error('reason')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror

                            </div>

                            {{-- Notes --}}
                            <div class="sa-form-group">

                                <label for="notes">
                                    Additional Notes
                                </label>

                                <textarea name="notes"
                                          id="notes"
                                          class="form-control @error('notes') is-invalid @enderror"
                                          rows="4"
                                          placeholder="Enter additional details (optional)">{{ old('notes') }}</textarea>

                                @error('notes')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror

                            </div>
                        </div>

                        <div class="sa-divider"></div>

                        {{-- Action Buttons --}}
                        <div class="sa-actions">

                            <a href="{{ route('stock-adjustments.index') }}"
                               class="btn sa-cancel-btn">

                                <i class="fas fa-times mr-2"></i>
                                Cancel

                            </a>

                            <button type="submit"
                                    class="btn sa-submit-btn">

                                <i class="fas fa-paper-plane mr-2"></i>
                                Submit Adjustment

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

{{-- Cost and Stock Preview Script --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const inventory = document.getElementById('inventory_id');
    const quantity = document.getElementById('quantity');
    const unitCost = document.getElementById('unit_cost');
    const totalCost = document.getElementById('total_cost_preview');
    const currentStock = document.getElementById('current_stock');

    function updatePreview() {

        const qty = parseFloat(quantity.value) || 0;
        const cost = parseFloat(unitCost.value) || 0;

        totalCost.value = (qty * cost).toFixed(2);
    }

    function updateStock() {

        const option = inventory.options[inventory.selectedIndex];

        if (!option || !option.value) {
            currentStock.textContent = 'Select a product to view stock';
            return;
        }

        const stock = parseFloat(option.dataset.stock) || 0;

        currentStock.textContent = stock.toFixed(3) + ' units available';
    }

    function updateUnitCost() {

        const option = inventory.options[inventory.selectedIndex];

        if (!option || !option.value) {
            return;
        }

        const cost = parseFloat(option.dataset.cost) || 0;

        unitCost.value = cost.toFixed(2);

        updatePreview();
    }

    inventory.addEventListener('change', function () {
        updateStock();
        updateUnitCost();
    });

    quantity.addEventListener('input', updatePreview);

    unitCost.addEventListener('input', updatePreview);

    // Initial values
    updateStock();
    updatePreview();

});
</script>

@endsection