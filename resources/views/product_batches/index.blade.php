@extends('layouts.app')

@section('title', 'Product Batches')
@section('page_title', 'Product Batch Management')
@section('page_subtitle', 'Manage batch numbers, stock and expiry dates')

@section('content')

<div class="batch-page">

    {{-- 3D STUDIO PAGE BANNER --}}
    <div class="batch-hero">
        <div class="batch-hero-content">
            <div class="batch-hero-icon">
                <i class="fas fa-layer-group"></i>
            </div>

            <div>
                <span class="batch-hero-label">INVENTORY MANAGEMENT</span>
                <h2>Batch Inventory Overview</h2>
                <p>Track product batches, available stock and expiry information in one place.</p>
            </div>
        </div>

        <div class="batch-hero-action">
            <a href="{{ route('product-batches.create') }}" class="batch-add-btn">
                <i class="fas fa-plus"></i>
                Add New Batch
            </a>
        </div>

        <div class="batch-hero-decoration batch-decoration-one"></div>
        <div class="batch-hero-decoration batch-decoration-two"></div>
    </div>

    {{-- ALERTS --}}
    @if(session('success'))
        <div class="batch-alert batch-success">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="batch-alert batch-danger">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- 3D TACTILE CLAY SUMMARY CARDS --}}
    <div class="batch-summary">

        {{-- TOTAL BATCHES --}}
        <div class="batch-summary-card batch-card-orange">
            <div class="batch-summary-top">
                <span class="batch-summary-label">TOTAL BATCHES</span>
                <div class="batch-summary-icon">
                    <i class="fas fa-boxes"></i>
                </div>
            </div>

            <h3>{{ $totalBatches }}</h3>
            <p>All registered product batches</p>
            <div class="batch-card-decoration"></div>
        </div>

        {{-- ACTIVE BATCHES --}}
        <div class="batch-summary-card batch-card-green">
            <div class="batch-summary-top">
                <span class="batch-summary-label">ACTIVE BATCHES</span>
                <div class="batch-summary-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>

            <h3>{{ $activeBatches }}</h3>
            <p>All active batches in this branch</p>
            <div class="batch-card-decoration"></div>
        </div>

        {{-- EXPIRING / EXPIRED --}}
        <div class="batch-summary-card batch-card-pink">
            <div class="batch-summary-top">
                <span class="batch-summary-label">EXPIRING / EXPIRED</span>
                <div class="batch-summary-icon">
                    <i class="fas fa-hourglass-half"></i>
                </div>
            </div>

            <h3>{{ $expiringBatches + $expiredBatches }}</h3>

            <p>
                {{ $expiringBatches }} expiring within 30 days
                &bull;
                {{ $expiredBatches }} expired
            </p>

            <div class="batch-card-decoration"></div>
        </div>

    </div>

    {{-- BATCH TABLE CARD --}}
    <div class="batch-main-card">

        {{-- TABLE HEADER --}}
        <div class="batch-toolbar">

            <div class="batch-toolbar-heading">
                <div class="batch-toolbar-icon">
                    <i class="fas fa-list-ul"></i>
                </div>

                <div>
                    <h4>Batch Records</h4>
                    <p>View and manage all product batch details</p>
                </div>
            </div>

            <div class="batch-search">
                <i class="fas fa-search"></i>
                <input
                    type="text"
                    id="batchSearch"
                    placeholder="Search batch, product, SKU..."
                    autocomplete="off"
                >
            </div>

        </div>

        {{-- TABLE --}}
        <div class="batch-table-wrapper">

            <table class="batch-table" id="batchTable">

                <thead>
                    <tr>
                        <th>Batch Number</th>
                        <th>Product</th>
                        <th>Variant</th>
                        <th>Manufacturing</th>
                        <th>Expiry</th>
                        <th>Available Stock</th>
                        <th>Purchase Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($batches as $batch)

                        @php
                            $productName = $batch->product->product_name ?? 'N/A';
                            $skuCode = $batch->variant->sku ?? ($batch->product->sku ?? '');
                            $barcodePayload = trim((string) ($batch->barcode ?? ($batch->batch_number ?: $skuCode)));
                            $sellingPrice = (float) ($batch->variant->selling_price ?? ($batch->product->selling_price ?? $batch->purchase_price ?? 0));
                            $mrpPrice = (float) ($batch->variant->mrp ?? ($batch->product->mrp ?? $sellingPrice));
                        @endphp

                        <tr>

                            {{-- BATCH NUMBER --}}
                            <td>
                                <span class="batch-number">
                                    <i class="fas fa-hashtag"></i>
                                    {{ $batch->batch_number }}
                                </span>
                            </td>

                            {{-- PRODUCT --}}
                            <td>
                                <div class="batch-product">
                                    <div class="batch-product-icon">
                                        <i class="fas fa-paint-roller"></i>
                                    </div>

                                    <strong>
                                        {{ $productName }}
                                    </strong>
                                </div>
                            </td>

                            {{-- VARIANT --}}
                            <td>
                                <span class="batch-variant">
                                    {{ $batch->variant->variant_name ?? '—' }}
                                </span>
                            </td>

                            {{-- MANUFACTURING DATE --}}
                            <td>
                                <span class="batch-date">
                                    <i class="far fa-calendar-alt"></i>
                                    {{ $batch->manufacture_date?->format('d M Y') ?? '—' }}
                                </span>
                            </td>

                            {{-- EXPIRY DATE --}}
                            <td>
                                @php
                                    $expiry = $batch->expiry_date;

                                    $isExpired = $expiry &&
                                        $expiry->lt(now()->startOfDay());

                                    $isExpiring = $expiry &&
                                        !$isExpired &&
                                        $expiry->lte(now()->addDays(30));
                                @endphp

                                @if($expiry)

                                    <span class="batch-expiry {{ $isExpired ? 'expired' : ($isExpiring ? 'expiring' : 'normal') }}">

                                        <i class="fas {{ $isExpired ? 'fa-times-circle' : ($isExpiring ? 'fa-exclamation-triangle' : 'fa-calendar-check') }}"></i>

                                        {{ $expiry->format('d M Y') }}

                                        @if($isExpired)
                                            (Expired)
                                        @elseif($isExpiring)
                                            (Expiring Soon)
                                        @endif

                                    </span>

                                @else
                                    <span class="batch-muted">No Expiry Date</span>
                                @endif
                            </td>

                            {{-- AVAILABLE STOCK --}}
                            <td>
                                <span class="batch-stock">
                                    {{ number_format((float) $batch->available_quantity, 3) }}
                                </span>
                            </td>

                            {{-- PURCHASE PRICE --}}
                            <td>
                                <span class="batch-price">
                                    ₹{{ number_format((float) $batch->purchase_price, 2) }}
                                </span>
                            </td>

                            {{-- STATUS --}}
                            <td>
                                <span class="batch-status {{ $batch->status ? 'active' : 'inactive' }}">
                                    <span class="status-dot"></span>
                                    {{ $batch->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            {{-- ACTIONS --}}
                            <td>
                                <div class="batch-actions">

                                    <button type="button"
                                            class="batch-action barcode js-open-barcode-modal"
                                            title="Print Barcode"
                                            data-batch="{{ $batch->batch_number }}"
                                            data-code="{{ $barcodePayload }}"
                                            data-product="{{ $productName }}"
                                            data-variant="{{ $batch->variant->variant_name ?? 'Standard' }}"
                                            data-sku="{{ $skuCode }}"
                                            data-mfg="{{ $batch->manufacture_date?->format('d M Y') ?? '—' }}"
                                            data-expiry="{{ $batch->expiry_date?->format('d M Y') ?? 'No Expiry' }}"
                                            data-price="{{ number_format($sellingPrice, 2) }}"
                                            data-mrp="{{ number_format($mrpPrice, 2) }}">
                                        <i class="fas fa-barcode"></i>
                                    </button>

                                    <a href="{{ route('product-batches.edit', $batch->id) }}"
                                       class="batch-action edit"
                                       title="Edit Batch">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('product-batches.destroy', $batch->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this batch?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="batch-action delete"
                                                title="Delete Batch">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9">
                                <div class="batch-empty">

                                    <div class="batch-empty-icon">
                                        <i class="fas fa-box-open"></i>
                                    </div>

                                    <h4>No Product Batches Found</h4>

                                    <p>
                                        No batch records are available yet.
                                        Create your first batch to start tracking inventory.
                                    </p>

                                    <a href="{{ route('product-batches.create') }}"
                                       class="batch-add-btn">
                                        <i class="fas fa-plus"></i>
                                        Create First Batch
                                    </a>

                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- TABLE FOOTER --}}
        @if($batches->total() > 0)

            <div class="batch-footer">

                <div class="batch-footer-info">
                    <i class="fas fa-database"></i>

                    Showing
                    <strong>{{ $batches->firstItem() ?? 0 }}</strong>
                    to
                    <strong>{{ $batches->lastItem() ?? 0 }}</strong>
                    of
                    <strong>{{ $batches->total() }}</strong>
                    batches
                </div>

                <div class="batch-pagination">
                    {{ $batches->links() }}
                </div>

            </div>

        @endif

    </div>

</div>

{{-- BARCODE PRINT MODAL --}}
<div class="modal fade" id="batchBarcodeModal" tabindex="-1" role="dialog" aria-labelledby="batchBarcodeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content batch-barcode-modal-content">

            <div class="modal-header batch-barcode-modal-header">
                <div>
                    <h5 class="modal-title font-weight-bold mb-0" id="batchBarcodeModalLabel">
                        <i class="fas fa-barcode mr-2"></i>Print Batch Barcode
                    </h5>
                    <small class="text-muted">Preview barcode label & choose copy count</small>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body p-4">

                <div class="row mb-3">
                    <div class="col-sm-6 mb-2 mb-sm-0">
                        <label class="small font-weight-bold mb-1">Barcode / Batch Value</label>
                        <input type="text" id="barcodeValueInput" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-6">
                        <label class="small font-weight-bold mb-1">Number of Labels</label>
                        <select id="barcodeCopiesSelect" class="form-control form-control-sm">
                            <option value="1" selected>1 Label</option>
                            <option value="2">2 Labels</option>
                            <option value="4">4 Labels</option>
                            <option value="6">6 Labels</option>
                            <option value="10">10 Labels</option>
                            <option value="12">12 Labels</option>
                        </select>
                    </div>
                </div>

                <div class="batch-label-preview-box">
                    <div class="batch-label-top">
                        <strong id="previewProductName">Product Name</strong>
                        <span id="previewBatchBadge">BATCH</span>
                    </div>
                    <div class="batch-label-meta">
                        <span id="previewVariantText">Variant: —</span>
                        <span id="previewExpiryText">Exp: —</span>
                    </div>
                    <div id="barcodeSvgContainer" class="batch-barcode-svg-wrap"></div>
                    <div class="batch-label-bottom">
                        <span id="previewSkuText">SKU: —</span>
                        <strong id="previewPriceText">₹0.00</strong>
                    </div>
                </div>

            </div>

            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-light border font-weight-bold btn-sm" data-dismiss="modal">
                    Close
                </button>
                <button type="button" id="triggerBarcodePrintBtn" class="btn batch-print-confirm-btn btn-sm">
                    <i class="fas fa-print mr-1"></i>Print Barcode
                </button>
            </div>

        </div>
    </div>
</div>

@endsection

{{-- PAGE STYLES --}}
@push('styles')
<style>
:root {
    --bp-ink: #13112b;
    --bp-muted: #5c647d;
    --bp-cyan: #06b6d4;
    --bp-violet: #7c3aed;
    --bp-magenta: #ec4899;
    --bp-emerald: #10b981;
    --bp-cobalt: #2563eb;
}

.batch-page {
    padding-bottom: 30px;
    color: var(--bp-ink);
    font-family: 'DM Sans', 'Manrope', sans-serif;
}

.batch-hero {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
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

.batch-hero-label {
    display: block;
    margin-bottom: 6px;
    color: #67e8f9;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.3px;
}

.batch-hero h2 {
    color: #ffffff;
    font-family: 'Manrope', sans-serif;
    font-size: 24px;
    font-weight: 800;
    letter-spacing: -0.4px;
    margin: 0 0 6px;
}

.batch-hero p {
    color: #cbd5e1;
    font-size: 12px;
    margin: 0;
}

.batch-hero-action {
    position: relative;
    z-index: 2;
}

.batch-add-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-height: 44px;
    padding: 0 19px;
    border-radius: 14px;
    background: linear-gradient(145deg, #ffffff, #f5f7ff);
    color: var(--bp-ink) !important;
    font-size: 12.5px;
    font-weight: 800;
    text-decoration: none !important;
    border: 1px solid rgba(255, 255, 255, 0.92);
    box-shadow:
        0 10px 20px -6px rgba(0, 0, 0, 0.28),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.95);
    transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1);
}

.batch-add-btn:hover {
    background: #ffffff;
    color: var(--bp-violet) !important;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(6, 182, 212, 0.45),
        inset 0 1.5px 1px rgba(255, 255, 255, 1);
}

.batch-hero-decoration {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
}

.batch-decoration-one {
    width: 240px;
    height: 240px;
    right: 90px;
    top: -115px;
    background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
}

.batch-decoration-two {
    width: 200px;
    height: 200px;
    right: -35px;
    bottom: -100px;
    background: radial-gradient(circle, rgba(236, 72, 153, 0.25), transparent 70%);
}

.batch-alert {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 14px 18px;
    border-radius: 14px;
    margin-bottom: 18px;
    font-size: 12.5px;
    font-weight: 700;
}

.batch-success {
    background: #d1fae5;
    color: #047857;
    box-shadow: 0 8px 20px -8px rgba(16, 185, 129, 0.22);
}

.batch-danger {
    background: #fce7f3;
    color: #be185d;
    box-shadow: 0 8px 20px -8px rgba(190, 24, 93, 0.22);
}

.batch-summary {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 24px;
}

.batch-summary-card {
    position: relative;
    overflow: hidden;
    min-height: 150px;
    padding: 20px 21px;
    border-radius: 22px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    box-shadow:
        0 16px 32px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
        inset 0 -3px 6px rgba(148, 163, 184, 0.14);
    transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
    isolation: isolate;
}

.batch-summary-card:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow:
        0 24px 40px -12px rgba(30, 27, 75, 0.20),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
        inset 0 -3px 6px rgba(148, 163, 184, 0.16);
}

.batch-card-orange {
    background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
}

.batch-card-green {
    background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
}

.batch-card-pink {
    background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
}

.batch-summary-top {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.batch-summary-label {
    color: var(--bp-muted);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.65px;
}

.batch-summary-icon {
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 15px;
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.45);
    font-size: 17px;
}

.batch-card-orange .batch-summary-icon {
    background: linear-gradient(145deg, #06b6d4, #2563eb);
    box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.55), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.batch-card-green .batch-summary-icon {
    background: linear-gradient(145deg, #10b981, #059669);
    box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.batch-card-pink .batch-summary-icon {
    background: linear-gradient(145deg, #ec4899, #be185d);
    box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.batch-summary-card h3 {
    position: relative;
    z-index: 2;
    color: var(--bp-ink);
    font-family: 'Manrope', sans-serif;
    font-size: 27px;
    font-weight: 800;
    letter-spacing: -0.5px;
    margin: 10px 0 4px;
    line-height: 1.15;
}

.batch-summary-card p {
    position: relative;
    z-index: 2;
    color: var(--bp-muted);
    font-size: 10.5px;
    margin: 0;
}

.batch-card-decoration {
    position: absolute;
    right: -28px;
    bottom: -34px;
    width: 115px;
    height: 115px;
    background: rgba(255, 255, 255, 0.36);
    border-radius: 50%;
    z-index: -1;
}

.batch-main-card {
    overflow: hidden;
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
}

.batch-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 17px;
    padding: 21px 24px;
    background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
    border-bottom: 1px solid #e0e7ff;
}

.batch-toolbar-heading {
    display: flex;
    align-items: center;
    gap: 12px;
}

.batch-toolbar-icon {
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #ffffff;
    font-size: 17px;
    box-shadow: 0 8px 18px -6px rgba(124, 58, 237, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.batch-toolbar-heading h4 {
    color: var(--bp-ink);
    font-family: 'Manrope', sans-serif;
    font-size: 16px;
    font-weight: 800;
    margin: 0 0 4px;
}

.batch-toolbar-heading p {
    color: var(--bp-muted);
    font-size: 11px;
    margin: 0;
}

.batch-search {
    position: relative;
    width: 300px;
    max-width: 100%;
}

.batch-search i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--bp-violet);
    font-size: 13px;
}

.batch-search input {
    width: 100%;
    height: 43px;
    padding: 0 14px 0 39px;
    border: 1px solid #dde4ff;
    border-radius: 12px;
    outline: none;
    background: #ffffff;
    color: var(--bp-ink);
    font-size: 12px;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: 0.22s;
}

.batch-search input:focus {
    background: #ffffff;
    border-color: var(--bp-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
}

.batch-search input::placeholder { color: #94a3b8; }

.batch-table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.batch-table {
    width: 100%;
    min-width: 1120px;
    border-collapse: separate;
    border-spacing: 0;
}

.batch-table thead th {
    padding: 15px;
    background: #f5f7ff;
    color: var(--bp-muted);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.65px;
    text-transform: uppercase;
    white-space: nowrap;
    border-bottom: 1px solid #dde4ff;
}

.batch-table tbody td {
    padding: 15px;
    color: var(--bp-muted);
    font-size: 12px;
    vertical-align: middle;
    white-space: nowrap;
    border-bottom: 1px solid #eef2ff;
}

.batch-table tbody tr:last-child td { border-bottom: 0; }
.batch-table tbody tr { transition: background 0.2s ease; }
.batch-table tbody tr:hover { background: #f8faff; }

.batch-number {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 7px 11px;
    border-radius: 9px;
    background: #ede9fe;
    color: var(--bp-violet);
    font-size: 11px;
    font-weight: 800;
}

.batch-product {
    display: flex;
    align-items: center;
    gap: 9px;
}

.batch-product-icon {
    width: 34px;
    height: 34px;
    min-width: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: linear-gradient(135deg, #e0f2fe, #ede9fe);
    color: var(--bp-violet);
    font-size: 13px;
}

.batch-product strong {
    color: var(--bp-ink);
    font-size: 12px;
    font-weight: 700;
}

.batch-variant { color: var(--bp-muted); font-size: 12px; }
.batch-date { color: var(--bp-muted); font-size: 11px; }
.batch-date i { color: var(--bp-violet); margin-right: 5px; }

.batch-expiry {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
    font-weight: 800;
}

.batch-expiry.normal { color: #047857; }
.batch-expiry.expiring { color: #b45309; }
.batch-expiry.expired { color: #be185d; }
.batch-muted { color: #94a3b8; }

.batch-stock {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 9px;
    background: #d1fae5;
    color: #047857;
    font-weight: 800;
    font-size: 11px;
}

.batch-price {
    color: var(--bp-ink);
    font-weight: 800;
    font-size: 12px;
}

.batch-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 11px;
    border-radius: 999px;
    font-size: 10px;
    font-weight: 800;
}

.batch-status .status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
}

.batch-status.active {
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
    color: #047857;
}

.batch-status.active .status-dot { background: #059669; }

.batch-status.inactive {
    background: #eef2ff;
    color: var(--bp-muted);
}

.batch-status.inactive .status-dot { background: #94a3b8; }

.batch-actions {
    display: flex;
    align-items: center;
    gap: 7px;
}

.batch-actions form { margin: 0; }

.batch-action {
    width: 35px;
    height: 35px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid transparent;
    border-radius: 10px;
    text-decoration: none !important;
    cursor: pointer;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.14);
    transition: 0.2s ease;
}

.batch-action.barcode {
    background: #f3e8ff;
    border-color: #ddd6fe;
    color: #7c3aed;
}

.batch-action.barcode:hover {
    background: linear-gradient(135deg, #7c3aed, #ec4899);
    border-color: transparent;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 8px 16px -4px rgba(124, 58, 237, 0.35);
}

.batch-action.edit {
    background: #eff6ff;
    border-color: #bfdbfe;
    color: #2563eb;
}

.batch-action.edit:hover {
    background: linear-gradient(135deg, #06b6d4, #2563eb);
    border-color: transparent;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 8px 16px -4px rgba(37, 99, 235, 0.35);
}

.batch-action.delete {
    background: #fdf2f8;
    border-color: #fbcfe8;
    color: #be185d;
}

.batch-action.delete:hover {
    background: linear-gradient(135deg, #ec4899, #be185d);
    border-color: transparent;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 8px 16px -4px rgba(236, 72, 153, 0.35);
}

/* BARCODE MODAL STYLING */
.batch-barcode-modal-content {
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 22px;
    overflow: hidden;
    box-shadow: 0 22px 44px -12px rgba(19, 17, 43, 0.28);
}

.batch-barcode-modal-header {
    background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
    border-bottom: 1px solid #e0e7ff;
    color: var(--bp-ink);
}

.batch-label-preview-box {
    border: 1.5px dashed #c7d2fe;
    border-radius: 16px;
    padding: 16px;
    background: linear-gradient(145deg, #ffffff 0%, #f8faff 100%);
}

.batch-label-top,
.batch-label-meta,
.batch-label-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    font-size: 11px;
}

.batch-label-top {
    margin-bottom: 4px;
    color: var(--bp-ink);
    font-size: 12.5px;
}

#previewBatchBadge {
    padding: 3px 8px;
    border-radius: 7px;
    background: #ede9fe;
    color: var(--bp-violet);
    font-size: 10px;
    font-weight: 800;
}

.batch-label-meta {
    color: var(--bp-muted);
    margin-bottom: 10px;
}

.batch-barcode-svg-wrap {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 10px;
    text-align: center;
    margin-bottom: 10px;
    min-height: 82px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.batch-label-bottom {
    color: var(--bp-ink);
    font-weight: 700;
}

.batch-print-confirm-btn {
    color: #ffffff !important;
    border: none;
    border-radius: 10px;
    padding: 7px 16px;
    font-weight: 800;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    box-shadow: 0 8px 16px -6px rgba(124, 58, 237, 0.5);
}

.batch-empty {
    text-align: center;
    padding: 55px 20px;
}

.batch-empty-icon {
    width: 75px;
    height: 75px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 17px;
    border-radius: 22px;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    color: #ffffff;
    font-size: 29px;
    box-shadow: 0 12px 24px -8px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.batch-empty h4 {
    color: var(--bp-ink);
    font-size: 17px;
    font-weight: 800;
    margin-bottom: 8px;
}

.batch-empty p {
    color: var(--bp-muted);
    font-size: 12px;
    margin-bottom: 20px;
}

.batch-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;
    padding: 17px 23px;
    background: #f8faff;
    border-top: 1px solid #e0e7ff;
}

.batch-footer-info {
    color: var(--bp-muted);
    font-size: 11px;
}

.batch-footer-info i {
    margin-right: 5px;
    color: var(--bp-violet);
}

.batch-footer-info strong { color: var(--bp-ink); }
.batch-pagination nav { margin: 0; }
.batch-pagination .pagination { margin: 0; }

.batch-pagination .page-link {
    border-radius: 10px;
    margin: 0 2px;
    border: 1px solid #dde4ff;
    color: var(--bp-ink);
    font-size: 11px;
    font-weight: 700;
    transition: 0.2s ease;
}

.batch-pagination .page-link:hover {
    background: #eef2ff;
    color: var(--bp-violet);
    border-color: #c7d2fe;
}

.batch-pagination .page-item.active .page-link {
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border-color: transparent;
    color: #ffffff;
    box-shadow: 0 6px 14px -4px rgba(124, 58, 237, 0.45);
}

.batch-pagination .page-item.disabled .page-link {
    color: #94a3b8;
    background: #f8fafb;
    border-color: #e8edf1;
}

@media(max-width: 991px) {
    .batch-summary {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .batch-hero { align-items: flex-start; }
}

@media(max-width: 768px) {
    .batch-hero {
        flex-direction: column;
        align-items: stretch;
        padding: 22px;
    }

    .batch-hero-action .batch-add-btn { width: 100%; }

    .batch-summary {
        grid-template-columns: 1fr;
        gap: 13px;
    }

    .batch-toolbar {
        align-items: stretch;
        padding: 18px;
    }

    .batch-search { width: 100%; }

    .batch-footer {
        align-items: flex-start;
        flex-direction: column;
        padding: 17px;
    }
}

@media(max-width: 480px) {
    .batch-hero-content {
        align-items: flex-start;
        gap: 12px;
    }

    .batch-hero-icon {
        width: 46px;
        height: 46px;
        min-width: 46px;
        font-size: 19px;
        border-radius: 13px;
    }

    .batch-hero h2 { font-size: 18px; }

    .batch-hero p {
        font-size: 11px;
        line-height: 1.6;
    }

    .batch-hero-label { font-size: 9px; }

    .batch-summary-card {
        min-height: 135px;
        padding: 17px;
    }

    .batch-toolbar-heading h4 { font-size: 14px; }
    .batch-toolbar-heading p { font-size: 10px; }
}
</style>
@endpush

{{-- SEARCH & BARCODE PRINT SCRIPT --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const search = document.getElementById('batchSearch');
    const table = document.getElementById('batchTable');

    if (search && table) {
        search.addEventListener('input', function () {
            const term = this.value.toLowerCase().trim();
            const rows = table.querySelectorAll('tbody tr');

            rows.forEach(function (row) {
                if (row.querySelector('.batch-empty')) {
                    row.style.display = '';
                    return;
                }

                const rowText = row.innerText.toLowerCase();
                row.style.display = rowText.includes(term) ? '' : 'none';
            });
        });
    }

    const codeInput = document.getElementById('barcodeValueInput');
    const copiesSelect = document.getElementById('barcodeCopiesSelect');
    const svgContainer = document.getElementById('barcodeSvgContainer');
    const printBtn = document.getElementById('triggerBarcodePrintBtn');

    let currentMeta = {
        batch: '',
        product: 'Product',
        variant: 'Standard',
        sku: '',
        expiry: 'No Expiry',
        price: '0.00'
    };

    function buildBarcodeSvg(value) {
        const cleanVal = (value || 'BATCH-001').trim();
        let x = 14;
        let bars = '';
        const height = 44;

        // Start guard pattern
        bars += `<rect x="${x}" y="6" width="2" height="${height}" fill="#13112b"/>`;
        x += 4;
        bars += `<rect x="${x}" y="6" width="1.5" height="${height}" fill="#13112b"/>`;
        x += 4;

        for (let i = 0; i < cleanVal.length; i++) {
            const code = cleanVal.charCodeAt(i);
            const pattern = [
                ((code >> 0) & 1) ? 3 : 1.5,
                ((code >> 1) & 1) ? 2.5 : 1,
                ((code >> 2) & 1) ? 3 : 1.5,
                ((code >> 3) & 1) ? 2 : 1
            ];

            for (let p = 0; p < pattern.length; p++) {
                const w = pattern[p];
                if (p % 2 === 0) {
                    bars += `<rect x="${x}" y="6" width="${w}" height="${height}" fill="#13112b"/>`;
                }
                x += w + 1.5;
            }
            x += 2;
        }

        // Stop guard pattern
        bars += `<rect x="${x}" y="6" width="2" height="${height}" fill="#13112b"/>`;
        x += 4;
        bars += `<rect x="${x}" y="6" width="1.5" height="${height}" fill="#13112b"/>`;
        x += 14;

        const totalWidth = Math.max(220, Math.ceil(x));

        return `
            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="66" viewBox="0 0 ${totalWidth} 66" role="img" aria-label="Barcode ${escapeHtml(cleanVal)}">
                ${bars}
                <text x="${totalWidth / 2}" y="61" text-anchor="middle" font-family="monospace, sans-serif" font-size="11" font-weight="700" fill="#13112b">${escapeHtml(cleanVal)}</text>
            </svg>
        `;
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function refreshBarcodePreview() {
        if (!codeInput || !svgContainer) return;
        const val = codeInput.value.trim() || currentMeta.batch || 'BATCH-001';
        document.getElementById('previewProductName').textContent = currentMeta.product;
        document.getElementById('previewBatchBadge').textContent = 'BATCH: ' + (currentMeta.batch || val);
        document.getElementById('previewVariantText').textContent = 'Variant: ' + currentMeta.variant;
        document.getElementById('previewExpiryText').textContent = 'Exp: ' + currentMeta.expiry;
        document.getElementById('previewSkuText').textContent = currentMeta.sku ? ('SKU: ' + currentMeta.sku) : ('Code: ' + val);
        document.getElementById('previewPriceText').textContent = '₹' + currentMeta.price;
        svgContainer.innerHTML = buildBarcodeSvg(val);
    }

    document.querySelectorAll('.js-open-barcode-modal').forEach(function (btn) {
        btn.addEventListener('click', function () {
            currentMeta = {
                batch: this.getAttribute('data-batch') || '',
                product: this.getAttribute('data-product') || 'Product',
                variant: this.getAttribute('data-variant') || 'Standard',
                sku: this.getAttribute('data-sku') || '',
                expiry: this.getAttribute('data-expiry') || 'No Expiry',
                price: this.getAttribute('data-price') || '0.00'
            };

            const initialCode = this.getAttribute('data-code') || currentMeta.batch || 'BATCH-001';
            if (codeInput) codeInput.value = initialCode;
            if (copiesSelect) copiesSelect.value = '1';
            refreshBarcodePreview();

            if (window.jQuery && typeof window.jQuery('#batchBarcodeModal').modal === 'function') {
                window.jQuery('#batchBarcodeModal').modal('show');
            }
        });
    });

    if (codeInput) {
        codeInput.addEventListener('input', refreshBarcodePreview);
    }

    if (printBtn) {
        printBtn.addEventListener('click', function () {
            const val = (codeInput && codeInput.value.trim()) ? codeInput.value.trim() : (currentMeta.batch || 'BATCH-001');
            const copies = copiesSelect ? Math.max(1, parseInt(copiesSelect.value, 10) || 1) : 1;
            const barcodeSvg = buildBarcodeSvg(val);

            let labelsHtml = '';
            for (let i = 0; i < copies; i++) {
                labelsHtml += `
                    <div class="label-item">
                        <div class="row-top">
                            <span class="prod">${escapeHtml(currentMeta.product)}</span>
                            <span class="batch">Batch: ${escapeHtml(currentMeta.batch || val)}</span>
                        </div>
                        <div class="row-sub">
                            <span>${escapeHtml(currentMeta.variant)}</span>
                            <span>Exp: ${escapeHtml(currentMeta.expiry)}</span>
                        </div>
                        <div class="barcode-box">${barcodeSvg}</div>
                        <div class="row-foot">
                            <span>${escapeHtml(currentMeta.sku ? ('SKU: ' + currentMeta.sku) : val)}</span>
                            <strong>₹${escapeHtml(currentMeta.price)}</strong>
                        </div>
                    </div>
                `;
            }

            const printWin = window.open('', '_blank', 'width=820,height=640');
            if (!printWin) {
                alert('Please allow pop-ups in your browser to print barcode labels.');
                return;
            }

            printWin.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Barcode Labels - ${escapeHtml(currentMeta.batch || val)}</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 16px; color: #111; }
                        .grid { display: flex; flex-wrap: wrap; gap: 12px; }
                        .label-item {
                            width: 245px;
                            border: 1px dashed #666;
                            border-radius: 8px;
                            padding: 9px 11px;
                            box-sizing: border-box;
                            page-break-inside: avoid;
                        }
                        .row-top, .row-sub, .row-foot {
                            display: flex;
                            justify-content: space-between;
                            align-items: center;
                            font-size: 10px;
                            gap: 6px;
                        }
                        .row-top { font-weight: 700; font-size: 11px; margin-bottom: 2px; }
                        .prod { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 145px; }
                        .row-sub { color: #444; margin-bottom: 5px; }
                        .barcode-box { text-align: center; }
                        .row-foot { font-weight: 700; margin-top: 3px; }
                        @media print {
                            body { margin: 6px; }
                            .no-print { display: none; }
                        }
                    </style>
                </head>
                <body>
                    <div class="grid">${labelsHtml}</div>
                    <script>
                        window.onload = function() {
                            setTimeout(function() {
                                window.print();
                            }, 150);
                        };
                    <\/script>
                </body>
                </html>
            `);
            printWin.document.close();
        });
    }

});
</script>
@endpush