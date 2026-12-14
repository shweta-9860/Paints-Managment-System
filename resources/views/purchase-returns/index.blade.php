@extends('layouts.app')

@section('title', 'Purchase Returns')
@section('page_title', 'Purchase Returns')
@section('page_subtitle', 'Track returned purchases, debit notes and supplier stock adjustments')

@section('content')

<style>
/* =========================================
   ZAPPAINTPRO - PURCHASE RETURNS
   3D TACTILE STUDIO THEME
========================================= */

.purchase-return-page {
    --pr-ink: #13112b;
    --pr-muted: #5c647d;
    --pr-cyan: #06b6d4;
    --pr-violet: #7c3aed;
    --pr-magenta: #ec4899;
    --pr-emerald: #10b981;
    --pr-cobalt: #2563eb;
    color: var(--pr-ink);
    font-family: 'DM Sans', 'Manrope', sans-serif;
    padding-top: 10px;
    padding-bottom: 30px;
}

/* 3D STUDIO HERO */

.pr-hero {
    position: relative;
    overflow: hidden;
    border-radius: 24px;
    padding: 28px 30px;
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.14);
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
}

.pr-hero::before {
    content: "";
    position: absolute;
    width: 240px;
    height: 240px;
    right: 115px;
    top: -120px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
    pointer-events: none;
}

.pr-hero::after {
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

.pr-hero > .d-flex {
    position: relative;
    z-index: 2;
}

.pr-hero h3 {
    font-family: 'Manrope', sans-serif;
    font-weight: 800;
    font-size: 26px;
    letter-spacing: -0.4px;
    margin-bottom: 8px;
}

.pr-hero p {
    color: #cbd5e1;
    font-size: 13px;
}

.pr-primary-btn {
    position: relative;
    z-index: 2;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    color: #fff !important;
    border: 1px solid rgba(255, 255, 255, 0.28);
    padding: 11px 19px;
    border-radius: 13px;
    font-size: 12.5px;
    font-weight: 800;
    text-decoration: none !important;
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
        inset 0 -2px 4px rgba(30, 27, 75, 0.25);
    transition: all 0.22s ease;
}

.pr-primary-btn:hover {
    color: #fff !important;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.pr-primary-btn:active {
    transform: translateY(1px);
}

/* =========================================
   3D TACTILE CLAY KPI CARDS
========================================= */

.pr-stat {
    position: relative;
    min-height: 146px;
    padding: 20px;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 22px;
    box-shadow:
        0 16px 32px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
        inset 0 -3px 6px rgba(148, 163, 184, 0.14);
    transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
    isolation: isolate;
}

.pr-stat::after {
    content: "";
    position: absolute;
    z-index: -1;
    width: 105px;
    height: 105px;
    right: -30px;
    bottom: -34px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.36);
    pointer-events: none;
}

.pr-stat:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow:
        0 24px 40px -12px rgba(30, 27, 75, 0.20),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
        inset 0 -3px 6px rgba(148, 163, 184, 0.16);
}

.pr-stat .stat-label {
    position: relative;
    z-index: 2;
    color: var(--pr-muted);
    font-size: 10.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.7px;
}

.pr-stat h3 {
    position: relative;
    z-index: 2;
    font-family: 'Manrope', sans-serif;
    font-size: 27px;
    font-weight: 800;
    margin: 14px 0 0;
    color: var(--pr-ink);
    letter-spacing: -0.4px;
}

.pr-stat .stat-icon {
    position: absolute;
    z-index: 2;
    right: 18px;
    top: 20px;
    width: 46px;
    height: 46px;
    border: 1px solid rgba(255, 255, 255, 0.45);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    color: #ffffff;
}

/* Tactile Clay KPI Card Variants */

.pr-stat.teal {
    background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
}

.pr-stat.teal .stat-icon {
    background: linear-gradient(145deg, #10b981, #059669);
    box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.pr-stat.blue {
    background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
}

.pr-stat.blue .stat-icon {
    background: linear-gradient(145deg, #06b6d4, #2563eb);
    box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.55), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.pr-stat.orange {
    background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
}

.pr-stat.orange .stat-icon {
    background: linear-gradient(145deg, #ec4899, #be185d);
    box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.pr-stat.purple {
    background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
}

.pr-stat.purple .stat-icon {
    background: linear-gradient(145deg, #7c3aed, #ec4899);
    box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

/* PANEL */

.pr-panel {
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 24px;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    overflow: hidden;
}

.pr-panel-header {
    padding: 20px 24px;
    border-bottom: 1px solid #e0e7ff;
    background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
}

.pr-panel-header h5 {
    font-family: 'Manrope', sans-serif;
    font-weight: 800;
    color: var(--pr-ink);
    margin: 0;
    font-size: 16px;
}

.pr-panel-header small {
    display: inline-block;
    margin-top: 5px;
    color: var(--pr-muted);
    font-size: 12px;
}

.pr-record-count {
    background: #f5f7ff;
    color: var(--pr-violet);
    border: 1px solid #ddd6fe;
    padding: 7px 14px;
    border-radius: 30px;
    font-size: 11.5px;
    font-weight: 800;
}

/* FILTER AREA */

.pr-filter-area {
    padding: 18px 24px;
    background: #f8faff;
    border-bottom: 1px solid #e0e7ff;
}

.pr-filter-area .form-control {
    height: 44px;
    border: 1px solid #dde4ff;
    border-radius: 12px;
    font-size: 12.5px;
    font-weight: 600;
    color: var(--pr-ink);
    background: #ffffff;
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    transition: all 0.2s ease;
}

.pr-filter-area .form-control:hover {
    border-color: #c7d2fe;
}

.pr-filter-area .form-control:focus {
    border-color: var(--pr-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    outline: none;
}

.pr-filter-area .input-group-text {
    color: var(--pr-violet);
    background: #ffffff;
    border-color: #dde4ff !important;
}

/* TABLE */

.pr-table {
    margin: 0;
}

.pr-table thead th {
    background: #f5f7ff;
    color: var(--pr-muted);
    border-top: 0;
    border-bottom: 1px solid #dde4ff;
    padding: 15px 13px;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 0.65px;
    font-weight: 800;
    white-space: nowrap;
}

.pr-table tbody td {
    padding: 15px 13px;
    border-color: #eef2ff;
    vertical-align: middle;
    font-size: 12.5px;
    color: var(--pr-muted);
    background: #ffffff;
}

.pr-table tbody tr {
    transition: background 0.18s ease;
}

.pr-table tbody tr:hover td {
    background: #f8faff;
}

.debit-note {
    display: inline-block;
    color: var(--pr-violet);
    font-weight: 800;
    background: #f5f7ff;
    border: 1px solid #ddd6fe;
    padding: 6px 10px;
    border-radius: 9px;
    white-space: nowrap;
}

.invoice-ref {
    font-weight: 700;
    color: var(--pr-ink);
}

.supplier-name {
    font-weight: 700;
    color: var(--pr-ink);
}

.amount-value {
    font-weight: 800;
    color: var(--pr-ink);
    white-space: nowrap;
}

/* STATUS */

.pr-status {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 30px;
    font-size: 10.5px;
    font-weight: 800;
    text-transform: capitalize;
    letter-spacing: 0.3px;
}

.pr-status.completed {
    background: #d1fae5;
    color: #047857;
}

.pr-status.pending {
    background: #fef3c7;
    color: #b45309;
}

.pr-status.cancelled {
    background: #fce7f3;
    color: #be185d;
}

/* VIEW BUTTON */

.pr-view-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border-radius: 10px;
    padding: 7px 13px;
    font-size: 11px;
    font-weight: 800;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    border: 1px solid #dde4ff;
    color: var(--pr-ink);
    text-decoration: none !important;
    box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.10);
    transition: all 0.2s ease;
}

.pr-view-btn:hover {
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border-color: transparent;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 8px 16px -5px rgba(124, 58, 237, 0.45);
}

/* EMPTY STATE */

.pr-empty {
    padding: 55px 15px !important;
    text-align: center;
    color: var(--pr-muted);
}

.pr-empty i {
    display: block;
    font-size: 42px;
    color: var(--pr-violet);
    opacity: 0.55;
    margin-bottom: 15px;
}

.pr-empty h5 {
    font-family: 'Manrope', sans-serif;
    color: var(--pr-ink);
    font-weight: 800;
}

/* PAGINATION */

.pr-pagination {
    padding: 17px 24px;
    border-top: 1px solid #e0e7ff;
    background: #f8faff;
}

.pr-pagination small {
    color: var(--pr-muted);
    font-size: 12px;
}

.pr-pagination .pagination {
    margin-bottom: 0;
    gap: 4px;
}

.pr-pagination .page-link {
    color: var(--pr-ink);
    background: #ffffff;
    border-color: #dde4ff;
    border-radius: 10px;
    margin: 0 2px;
    font-size: 12px;
    font-weight: 700;
    box-shadow: 0 3px 8px -4px rgba(30, 27, 75, 0.08);
    transition: all 0.2s ease;
}

.pr-pagination .page-item.active .page-link {
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border-color: transparent;
    color: #fff;
    box-shadow: 0 6px 14px -4px rgba(124, 58, 237, 0.45);
}

.pr-pagination .page-link:hover {
    background: #eef2ff;
    border-color: #c7d2fe;
    color: var(--pr-violet);
}

/* SUCCESS ALERT */

.purchase-return-page .alert-success {
    background: #d1fae5;
    color: #047857;
    border: 1px solid #a7f3d0 !important;
    border-left: 4px solid var(--pr-emerald) !important;
    border-radius: 14px;
}

/* RESPONSIVE */

@media(max-width:1200px) {
    .pr-stat h3 {
        font-size: 25px;
    }
}

@media(max-width:767px) {

    .purchase-return-page {
        padding-top: 5px;
    }

    .pr-hero {
        padding: 22px;
        border-radius: 20px;
    }

    .pr-hero h3 {
        font-size: 22px;
    }

    .pr-stat {
        min-height: 126px;
        border-radius: 18px;
    }

    .pr-panel {
        border-radius: 20px;
    }

    .pr-panel-header {
        padding: 17px;
    }

    .pr-filter-area {
        padding: 15px;
    }

    .pr-pagination {
        padding: 15px;
    }
}
</style>

<div class="container-fluid purchase-return-page">

    {{-- HEADER --}}
    <div class="pr-hero mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <div class="small mb-2" style="font-weight:800;letter-spacing:1px;color:#e0f7fa;">
                    PURCHASE MANAGEMENT / SUPPLIER RETURNS
                </div>

                <h3 class="mb-2">
                    <i class="fas fa-undo-alt mr-2"></i>
                    Purchase Returns
                </h3>

                <p class="mb-0">
                    Track returned purchases, debit notes and supplier stock adjustments.
                </p>
            </div>

            <a href="{{ route('purchase-returns.create') }}"
               class="btn pr-primary-btn mt-3 mt-md-0">
                <i class="fas fa-plus"></i>
                Create New Return
            </a>
        </div>
    </div>

    {{-- KPI CARDS --}}
    <div class="row mb-4">

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="pr-stat teal">
                <div class="stat-label">Total Returns</div>
                <h3>{{ $purchaseReturns->total() }}</h3>
                <div class="stat-icon">
                    <i class="fas fa-undo-alt"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="pr-stat blue">
                <div class="stat-label">Showing Records</div>
                <h3>{{ $purchaseReturns->count() }}</h3>
                <div class="stat-icon">
                    <i class="fas fa-list-alt"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="pr-stat orange">
                <div class="stat-label">Current Page</div>
                <h3>{{ $purchaseReturns->currentPage() }}</h3>
                <div class="stat-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="pr-stat purple">
                <div class="stat-label">Total Pages</div>
                <h3>{{ $purchaseReturns->lastPage() }}</h3>
                <div class="stat-icon">
                    <i class="fas fa-copy"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- RETURN RECORDS --}}
    <div class="pr-panel">

        <div class="pr-panel-header d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h5>
                    <i class="fas fa-file-invoice mr-2" style="color:var(--pr-violet);"></i>
                    Return Records
                </h5>
                <small>Purchase return debit note history</small>
            </div>

            <span class="pr-record-count mt-2 mt-md-0">
                {{ $purchaseReturns->total() }} Records
            </span>
        </div>

        {{-- SEARCH AND FILTER --}}
        <div class="pr-filter-area">
            <div class="row">

                <div class="col-md-8 mb-2 mb-md-0">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"
                                  style="border-radius:12px 0 0 12px;">
                                <i class="fas fa-search"></i>
                            </span>
                        </div>

                        <input type="text"
                               id="returnSearch"
                               class="form-control"
                               placeholder="Search debit note, invoice, supplier or creator..."
                               style="border-radius:0 12px 12px 0;">
                    </div>
                </div>

                <div class="col-md-4">
                    <select id="statusFilter" class="form-control">
                        <option value="">All Statuses</option>
                        <option value="completed">Completed</option>
                        <option value="pending">Pending</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>

            </div>
        </div>

        {{-- TABLE --}}
        <div class="table-responsive">
            <table class="table table-hover pr-table" id="purchaseReturnTable">

                <thead>
                    <tr>
                        <th>Debit Note</th>
                        <th>Return Date</th>
                        <th>Original Invoice</th>
                        <th>Supplier</th>
                        <th class="text-right">Return Amount</th>
                        <th>Status</th>
                        <th>Created By</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($purchaseReturns as $return)
                        <tr>
                            <td>
                                <span class="debit-note">
                                    {{ $return->debit_note_number }}
                                </span>
                            </td>

                            <td>
                                <i class="far fa-calendar-alt text-muted mr-1"></i>
                                {{ $return->return_date?->format('d-m-Y') }}
                            </td>

                            <td>
                                <span class="invoice-ref">
                                    {{ $return->purchaseInvoice->invoice_number ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="supplier-name">
                                    {{ $return->supplier->supplier_name
                                        ?? $return->supplier->name
                                        ?? '-' }}
                                </span>
                            </td>

                            <td class="text-right">
                                <span class="amount-value">
                                    ₹{{ number_format($return->total_amount, 2) }}
                                </span>
                            </td>

                            <td>
                                <span class="pr-status {{ strtolower($return->status) }}">
                                    {{ ucfirst($return->status) }}
                                </span>
                            </td>

                            <td>{{ $return->creator->name ?? '-' }}</td>

                            <td class="text-center">
                                <a href="{{ route('purchase-returns.show', $return->id) }}"
                                   class="btn pr-view-btn">
                                    <i class="fas fa-eye"></i>
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="pr-empty">
                                <i class="fas fa-file-invoice"></i>

                                <h5 class="font-weight-bold">
                                    No Purchase Returns Yet
                                </h5>

                                <p class="mb-3">
                                    Your purchase return records will appear here.
                                </p>

                                <a href="{{ route('purchase-returns.create') }}"
                                   class="btn pr-primary-btn">
                                    <i class="fas fa-plus"></i>
                                    Create First Return
                                </a>
                            </td>
                        </tr>
                    @endforelse

                    <tr id="noSearchResults" style="display:none;">
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="fas fa-search mr-1"></i>
                            No matching purchase returns found.
                        </td>
                    </tr>
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="pr-pagination d-flex justify-content-between align-items-center flex-wrap">

            <small class="mb-2 mb-md-0">
                Showing {{ $purchaseReturns->firstItem() ?? 0 }}
                to {{ $purchaseReturns->lastItem() ?? 0 }}
                of {{ $purchaseReturns->total() }} records
            </small>

            <div>
                {{ $purchaseReturns->links() }}
            </div>

        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('returnSearch');
    const statusFilter = document.getElementById('statusFilter');
    const table = document.getElementById('purchaseReturnTable');
    const noResults = document.getElementById('noSearchResults');

    if (!table || !searchInput || !statusFilter || !noResults) return;

    function filterReturns() {

        const search = (searchInput.value || '').toLowerCase().trim();
        const status = (statusFilter.value || '').toLowerCase();

        const rows = table.querySelectorAll('tbody tr:not(#noSearchResults)');
        let visibleCount = 0;

        rows.forEach(function (row) {

            if (row.cells.length < 8) return;

            const rowText = row.textContent.toLowerCase();
            const rowStatus = row.cells[5].textContent.toLowerCase().trim();

            const matchesSearch = rowText.includes(search);
            const matchesStatus = !status || rowStatus === status;

            const visible = matchesSearch && matchesStatus;

            row.style.display = visible ? '' : 'none';

            if (visible) {
                visibleCount++;
            }
        });

        noResults.style.display =
            visibleCount === 0 && rows.length > 0 ? '' : 'none';
    }

    searchInput.addEventListener('input', filterReturns);
    statusFilter.addEventListener('change', filterReturns);

});
</script>

@endsection