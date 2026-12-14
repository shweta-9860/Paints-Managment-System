@extends('layouts.app')

@section('title', 'Edit Product Batch')
@section('page_title', 'Edit Product Batch')
@section('page_subtitle', 'Update batch information and inventory details')

@push('styles')
<style>
/* =========================================
   ZAPPAINTPRO - EDIT PRODUCT BATCH
   3D Tactile Studio Theme (Cyan + Violet + Magenta)
========================================= */

:root {
    --be-ink: #13112b;
    --be-muted: #5c647d;
    --be-cyan: #06b6d4;
    --be-violet: #7c3aed;
    --be-magenta: #ec4899;
    --be-emerald: #10b981;
    --be-cobalt: #2563eb;
}

.batch-form-page {
    padding: 5px 0 35px;
    color: var(--be-ink);
    font-family: 'DM Sans', 'Inter', sans-serif;
    animation: batchPageEnter .4s ease;
}

@keyframes batchPageEnter {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* =========================================
   3D STUDIO TOP BANNER
========================================= */

.batch-hero-banner {
    position: relative;
    overflow: hidden;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 22px;
    padding: 27px 30px;
    margin-bottom: 25px;
    border-radius: 24px;
    color: #ffffff;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
}

.batch-hero-banner:before {
    content: "";
    position: absolute;
    width: 240px;
    height: 240px;
    right: 95px;
    top: -120px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
    pointer-events: none;
}

.batch-hero-banner:after {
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

.batch-hero-content {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    gap: 17px;
}

.batch-hero-icon {
    width: 56px;
    height: 56px;
    min-width: 56px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 17px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.35);
    color: #ffffff;
    font-size: 22px;
    box-shadow:
        0 12px 22px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.batch-hero-text h2 {
    margin: 0 0 6px;
    color: #ffffff;
    font-family: 'Manrope', sans-serif;
    font-size: 24px;
    font-weight: 800;
    letter-spacing: -0.4px;
}

.batch-hero-text p {
    margin: 0;
    color: #cbd5e1;
    font-size: 12.5px;
}

.batch-hero-tag {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    margin-top: 12px;
    padding: 6px 12px;
    border-radius: 20px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.20);
    color: #67e8f9;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.9px;
    text-transform: uppercase;
}

.batch-back-btn {
    position: relative;
    z-index: 2;
    min-height: 43px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 0 18px;
    border-radius: 13px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.24);
    color: #ffffff !important;
    text-decoration: none !important;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
    box-shadow:
        0 8px 18px -6px rgba(0, 0, 0, 0.25),
        inset 0 1px 0 rgba(255, 255, 255, 0.25);
    transition: all 0.22s ease;
}

.batch-back-btn:hover {
    background: #ffffff;
    color: var(--be-ink) !important;
    border-color: #ffffff;
    transform: translateY(-2px);
}

/* =========================================
   ALERTS
========================================= */

.batch-form-alert {
    padding: 16px 20px;
    margin-bottom: 22px;
    border-radius: 14px;
    background: #fce7f3;
    color: #be185d;
    font-size: 12.5px;
    box-shadow: 0 8px 20px -8px rgba(190, 24, 93, 0.22);
}

.batch-form-alert strong {
    font-weight: 800;
}

.batch-form-alert ul {
    padding-left: 22px;
}

.batch-form-alert li {
    margin-top: 4px;
}

/* =========================================
   3D TACTILE CLAY FORM CARDS
========================================= */

.batch-form-card {
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 20px;
    padding: 26px;
    margin-bottom: 22px;
    box-shadow:
        0 12px 26px -10px rgba(30, 27, 75, 0.12),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.9);
    transition: all 0.25s ease;
}

.batch-form-card:hover {
    box-shadow:
        0 18px 32px -10px rgba(30, 27, 75, 0.17),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.95);
    transform: translateY(-2px);
}

.batch-form-card.batch-information {
    background: linear-gradient(145deg, #ffffff 0%, #e0e7ff 100%);
}

.batch-form-card.batch-inventory {
    background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
}

/* CARD HEADING */

.batch-form-card-heading {
    display: flex;
    align-items: center;
    gap: 14px;
    padding-bottom: 20px;
    margin-bottom: 23px;
    border-bottom: 1px solid #e0e7ff;
}

.batch-form-card-icon {
    width: 46px;
    height: 46px;
    min-width: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    background: linear-gradient(145deg, #2563eb, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #ffffff;
    font-size: 18px;
    box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.batch-inventory .batch-form-card-icon {
    background: linear-gradient(145deg, #ec4899, #be185d);
    box-shadow: 0 8px 18px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.batch-form-card-heading h4 {
    margin: 0 0 4px;
    color: var(--be-ink);
    font-family: 'Manrope', sans-serif;
    font-size: 15.5px;
    font-weight: 800;
}

.batch-form-card-heading p {
    margin: 0;
    color: var(--be-muted);
    font-size: 11.5px;
}

/* =========================================
   FORM GRID
========================================= */

.batch-form-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
}

.batch-field {
    min-width: 0;
    margin: 0;
}

.batch-field label {
    display: block;
    margin-bottom: 8px;
    color: var(--be-ink);
    font-size: 12px;
    font-weight: 800;
}

.batch-field label span {
    color: var(--be-magenta);
}

.batch-field input,
.batch-field select {
    display: block;
    width: 100%;
    height: 46px;
    padding: 0 14px;
    border: 1px solid #dde4ff;
    border-radius: 12px;
    background: #ffffff;
    color: var(--be-ink);
    font-size: 12.5px;
    outline: none;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: all 0.22s ease;
    box-sizing: border-box;
}

.batch-field select {
    cursor: pointer;
}

.batch-field input:hover,
.batch-field select:hover {
    border-color: #c7d2fe;
}

.batch-field input::placeholder {
    color: #94a3b8;
}

.batch-field input:focus,
.batch-field select:focus {
    border-color: var(--be-violet);
    background: #ffffff;
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    outline: none;
}

/* =========================================
   3D STATUS CARD
========================================= */

.batch-form-status {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 21px 25px;
    margin-bottom: 22px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 20px;
    background: linear-gradient(125deg, #ffffff 0%, #d1fae5 100%);
    box-shadow:
        0 12px 26px -10px rgba(30, 27, 75, 0.12),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.95);
}

.batch-form-status-icon {
    width: 46px;
    height: 46px;
    min-width: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    background: linear-gradient(145deg, #10b981, #059669);
    border: 1px solid rgba(255, 255, 255, 0.45);
    box-shadow: 0 8px 18px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    color: #ffffff;
    font-size: 19px;
}

.batch-form-status-info {
    flex: 1;
    min-width: 0;
}

.batch-form-status-info strong {
    display: block;
    margin-bottom: 4px;
    color: var(--be-ink);
    font-family: 'Manrope', sans-serif;
    font-size: 14.5px;
    font-weight: 800;
}

.batch-form-status-info p {
    margin: 0;
    color: var(--be-muted);
    font-size: 12px;
}

/* CUSTOM TOGGLE */

.batch-toggle {
    position: relative;
    display: inline-block;
    width: 49px;
    height: 27px;
    margin: 0;
    flex-shrink: 0;
    cursor: pointer;
}

.batch-toggle input {
    position: absolute;
    width: 1px;
    height: 1px;
    opacity: 0;
}

.batch-toggle span {
    position: absolute;
    inset: 0;
    border-radius: 30px;
    background: #cbd5e1;
    cursor: pointer;
    transition: .25s ease;
}

.batch-toggle span:before {
    content: "";
    position: absolute;
    top: 3px;
    left: 3px;
    width: 21px;
    height: 21px;
    border-radius: 50%;
    background: #ffffff;
    box-shadow: 0 2px 5px rgba(0, 0, 0, .15);
    transition: .25s ease;
}

.batch-toggle input:checked + span {
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
}

.batch-toggle input:checked + span:before {
    transform: translateX(22px);
}

.batch-toggle input:focus-visible + span {
    outline: 3px solid rgba(124, 58, 237, .24);
}

/* =========================================
   3D ACTION BUTTONS
========================================= */

.batch-form-actions {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 25px;
}

.batch-cancel-btn,
.batch-submit-btn {
    min-width: 138px;
    min-height: 46px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 0 22px;
    border-radius: 13px;
    font-size: 12.5px;
    font-weight: 800;
    text-decoration: none !important;
    transition: all 0.22s ease;
}

.batch-cancel-btn {
    background: linear-gradient(145deg, #ffffff, #f8faff);
    border: 1px solid #dde4ff;
    color: var(--be-ink) !important;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
}

.batch-cancel-btn:hover {
    background: #eef2ff;
    color: var(--be-violet) !important;
    border-color: #c7d2fe;
    transform: translateY(-2px);
}

.batch-submit-btn {
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.28);
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    cursor: pointer;
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
        inset 0 -2px 4px rgba(30, 27, 75, 0.25);
}

.batch-submit-btn:hover {
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.batch-submit-btn:active {
    transform: translateY(1px);
}

.batch-submit-btn:focus,
.batch-cancel-btn:focus,
.batch-back-btn:focus {
    outline: none;
}

/* =========================================
   RESPONSIVE
========================================= */

@media(max-width: 991px) {
    .batch-form-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 576px) {
    .batch-hero-banner {
        align-items: flex-start;
        flex-direction: column;
        padding: 21px;
        border-radius: 17px;
    }

    .batch-hero-content {
        gap: 11px;
    }

    .batch-hero-icon {
        width: 46px;
        height: 46px;
        min-width: 46px;
        border-radius: 14px;
        font-size: 19px;
    }

    .batch-hero-text h2 {
        font-size: 19px;
    }

    .batch-hero-text p {
        font-size: 12px;
    }

    .batch-back-btn {
        width: 100%;
    }

    .batch-form-card {
        padding: 18px;
        border-radius: 16px;
    }

    .batch-form-grid {
        grid-template-columns: 1fr;
        gap: 17px;
    }

    .batch-form-card-heading {
        gap: 11px;
        margin-bottom: 19px;
        padding-bottom: 16px;
    }

    .batch-form-card-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
    }

    .batch-form-status {
        padding: 17px;
        gap: 11px;
    }

    .batch-form-status-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
    }

    .batch-form-actions {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .batch-cancel-btn,
    .batch-submit-btn {
        width: 100%;
    }
}
</style>
@endpush

@section('content')

<div class="batch-form-page">

    {{-- 3D STUDIO HERO BANNER --}}
    <div class="batch-hero-banner">

        <div class="batch-hero-content">

            <div class="batch-hero-icon">
                <i class="fas fa-layer-group"></i>
            </div>

            <div class="batch-hero-text">
                <h2>Edit Product Batch</h2>
                <p>Update batch details, stock and expiry information</p>

                <div class="batch-hero-tag">
                    <i class="fas fa-edit"></i>
                    Batch Management
                </div>
            </div>

        </div>

        <a href="{{ route('product-batches.index') }}" class="batch-back-btn">
            <i class="fas fa-arrow-left"></i>
            Back to Batches
        </a>

    </div>

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="batch-form-alert">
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

    {{-- EDIT FORM --}}
    <form action="{{ route('product-batches.update', $batch->id) }}" method="POST">

        @csrf
        @method('PUT')

        {{-- BATCH INFORMATION --}}
        <div class="batch-form-card batch-information">

            <div class="batch-form-card-heading">

                <div class="batch-form-card-icon">
                    <i class="fas fa-layer-group"></i>
                </div>

                <div>
                    <h4>Batch Information</h4>
                    <p>Product and batch identification details</p>
                </div>

            </div>

            <div class="batch-form-grid">

                <div class="batch-field">
                    <label>
                        Product <span>*</span>
                    </label>

                    <select name="product_id" id="batchProduct" required>
                        <option value="">Select Product</option>

                        @foreach($products as $product)
                            <option value="{{ $product->id }}"
                                {{ old('product_id', $batch->product_id) == $product->id ? 'selected' : '' }}>
                                {{ $product->product_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="batch-field">
                    <label>Product Variant</label>

                    <select name="variant_id" id="batchVariant">
                        <option value="">No Variant / General Stock</option>

                        @foreach($variants as $variant)
                            <option value="{{ $variant->id }}"
                                data-product="{{ $variant->product_id }}"
                                {{ old('variant_id', $batch->variant_id) == $variant->id ? 'selected' : '' }}>
                                {{ $variant->variant_name }} ({{ $variant->sku }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="batch-field">
                    <label>
                        Batch / Lot Number <span>*</span>
                    </label>

                    <input type="text"
                           name="batch_number"
                           value="{{ old('batch_number', $batch->batch_number) }}"
                           placeholder="Enter batch number"
                           required>
                </div>

                <div class="batch-field">
                    <label>Manufacturing Date</label>

                    <input type="date"
                           name="manufacture_date"
                           value="{{ old('manufacture_date', $batch->manufacture_date?->format('Y-m-d')) }}">
                </div>

                <div class="batch-field">
                    <label>Expiry Date</label>

                    <input type="date"
                           name="expiry_date"
                           value="{{ old('expiry_date', $batch->expiry_date?->format('Y-m-d')) }}">
                </div>

            </div>
        </div>

        {{-- INVENTORY & PURCHASE --}}
        <div class="batch-form-card batch-inventory">

            <div class="batch-form-card-heading">

                <div class="batch-form-card-icon">
                    <i class="fas fa-cubes"></i>
                </div>

                <div>
                    <h4>Inventory & Purchase</h4>
                    <p>Update received quantity and available inventory</p>
                </div>

            </div>

            <div class="batch-form-grid">

                <div class="batch-field">
                    <label>
                        Purchase Quantity <span>*</span>
                    </label>

                    <input type="number"
                           step="0.001"
                           min="0.001"
                           name="purchase_quantity"
                           value="{{ old('purchase_quantity', $batch->purchase_quantity) }}"
                           placeholder="0.000"
                           required>
                </div>

                <div class="batch-field">
                    <label>
                        Available Quantity <span>*</span>
                    </label>

                    <input type="number"
                           step="0.001"
                           min="0"
                           name="available_quantity"
                           value="{{ old('available_quantity', $batch->available_quantity) }}"
                           placeholder="0.000"
                           required>
                </div>

                <div class="batch-field">
                    <label>
                        Purchase Price (₹) <span>*</span>
                    </label>

                    <input type="number"
                           step="0.01"
                           min="0"
                           name="purchase_price"
                           value="{{ old('purchase_price', $batch->purchase_price) }}"
                           placeholder="0.00"
                           required>
                </div>

                <div class="batch-field">
                    <label>Supplier ID</label>

                    <input type="number"
                           name="supplier_id"
                           value="{{ old('supplier_id', $batch->supplier_id) }}"
                           placeholder="Optional supplier ID">
                </div>

            </div>
        </div>

        {{-- BATCH STATUS --}}
        <div class="batch-form-status">

            <div class="batch-form-status-icon">
                <i class="fas fa-toggle-on"></i>
            </div>

            <div class="batch-form-status-info">
                <strong>Batch Status</strong>
                <p>Enable or disable this batch for inventory operations</p>
            </div>

            <label class="batch-toggle">
                <input type="checkbox"
                       name="status"
                       value="1"
                       {{ old('status', $batch->status) ? 'checked' : '' }}>

                <span></span>
            </label>

        </div>

        {{-- FORM ACTIONS --}}
        <div class="batch-form-actions">

            <a href="{{ route('product-batches.index') }}"
               class="batch-cancel-btn">
                <i class="fas fa-times"></i>
                Cancel
            </a>

            <button type="submit" class="batch-submit-btn">
                <i class="fas fa-save"></i>
                Update Batch
            </button>

        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const productSelect = document.getElementById('batchProduct');
    const variantSelect = document.getElementById('batchVariant');

    if (!productSelect || !variantSelect) {
        return;
    }

    function filterVariants() {

        const productId = productSelect.value;

        Array.from(variantSelect.options).forEach(function (option) {

            if (!option.value) {
                return;
            }

            const belongs = option.dataset.product === productId;

            option.hidden = productId !== '' && !belongs;

            if (!belongs && option.selected) {
                variantSelect.value = '';
            }
        });
    }

    productSelect.addEventListener('change', filterVariants);

    // Apply filtering when page loads.
    filterVariants();

});
</script>
@endpush
