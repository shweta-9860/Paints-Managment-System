@extends('layouts.app')

@section('content')

<style>
    :root {
        --qp-ink: #13112b;
        --qp-muted: #5c647d;
        --qp-cyan: #06b6d4;
        --qp-violet: #7c3aed;
        --qp-magenta: #ec4899;
        --qp-emerald: #10b981;
        --qp-cobalt: #2563eb;
    }

    .quotation-page {
        font-family: 'DM Sans', 'Inter', sans-serif;
        color: var(--qp-ink);
        padding-bottom: 30px;
    }

    /* 3D STUDIO HERO BANNER */
    .quotation-banner {
        position: relative;
        overflow: hidden;
        padding: 28px 30px;
        border-radius: 24px;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        color: #ffffff;
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    }

    .quotation-banner:before {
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

    .quotation-banner:after {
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

    .quotation-banner-content {
        position: relative;
        z-index: 2;
    }

    .quotation-icon {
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

    .quotation-banner h3 {
        font-family: 'Manrope', sans-serif;
        font-size: 23px;
        font-weight: 800;
        letter-spacing: -0.4px;
        color: #ffffff;
    }

    .btn-quotation-primary {
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 13px;
        padding: 11px 19px;
        font-size: 12.5px;
        font-weight: 800;
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
            inset 0 -2px 4px rgba(30, 27, 75, 0.25);
        transition: all 0.22s ease;
    }

    .btn-quotation-primary:hover {
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    /* 3D TACTILE CLAY KPI CARDS */
    .quotation-stat {
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 22px;
        min-height: 132px;
        box-shadow:
            0 16px 32px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
            inset 0 -3px 6px rgba(148, 163, 184, 0.14);
        transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
        isolation: isolate;
    }

    .quotation-stat:hover {
        transform: translateY(-6px) scale(1.01);
        box-shadow:
            0 24px 40px -12px rgba(30, 27, 75, 0.20),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
            inset 0 -3px 6px rgba(148, 163, 184, 0.16);
    }

    .quotation-stat:after {
        content: "";
        position: absolute;
        width: 110px;
        height: 110px;
        border-radius: 50%;
        right: -30px;
        bottom: -36px;
        background: rgba(255, 255, 255, 0.36);
        z-index: -1;
    }

    .stat-blue   { background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%); }
    .stat-purple { background: linear-gradient(145deg, #ffffff 0%, #e0e7ff 100%); }
    .stat-green  { background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%); }
    .stat-red    { background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%); }
    .stat-orange { background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%); }

    .stat-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.45);
        font-size: 16px;
    }

    .stat-blue .stat-icon   { background: linear-gradient(145deg, #06b6d4, #2563eb); box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.55), inset 0 1.5px 1px rgba(255, 255, 255, 0.65); }
    .stat-purple .stat-icon { background: linear-gradient(145deg, #2563eb, #7c3aed); box-shadow: 0 10px 20px -6px rgba(37, 99, 235, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65); }
    .stat-green .stat-icon  { background: linear-gradient(145deg, #10b981, #059669); box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65); }
    .stat-red .stat-icon    { background: linear-gradient(145deg, #ec4899, #be185d); box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65); }

    .stat-content {
        position: relative;
        z-index: 2;
    }

    .stat-value {
        font-family: 'Manrope', sans-serif;
        font-size: 26px;
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -0.5px;
        color: var(--qp-ink);
    }

    .stat-label {
        font-size: 10px;
        font-weight: 800;
        color: var(--qp-muted);
        text-transform: uppercase;
        letter-spacing: 0.65px;
    }

    /* MAIN PANEL */
    .quotation-panel {
        background: rgba(255, 255, 255, 0.94);
        border-radius: 24px;
        border: 1px solid rgba(255, 255, 255, 0.92);
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        overflow: hidden;
    }

    .quotation-panel-header {
        padding: 20px 24px;
        border-bottom: 1px solid #e0e7ff;
        background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
    }

    .quotation-panel-title {
        color: var(--qp-ink);
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        font-size: 16.5px;
        margin: 0;
    }

    .quotation-panel-title i {
        color: var(--qp-violet);
    }

    .quotation-filter {
        height: 43px;
        border: 1px solid #dde4ff;
        border-radius: 12px;
        background: #ffffff;
        color: var(--qp-ink);
        font-size: 12.5px;
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03) !important;
        transition: all 0.2s ease;
    }

    .quotation-filter:focus {
        border-color: var(--qp-violet);
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14) !important;
    }

    /* TABLE */
    .quotation-table {
        margin-bottom: 0;
    }

    .quotation-table thead th {
        background: #f5f7ff;
        color: var(--qp-muted);
        border: 0;
        border-bottom: 1px solid #dde4ff;
        padding: 15px 13px;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        white-space: nowrap;
        letter-spacing: 0.65px;
    }

    .quotation-table tbody td {
        padding: 14px 13px;
        vertical-align: middle;
        border-top: 1px solid #eef2ff;
        color: var(--qp-muted);
        font-size: 12.5px;
    }

    .quotation-table tbody tr {
        transition: background 0.2s ease;
    }

    .quotation-table tbody tr:hover {
        background: #f8faff;
    }

    .quotation-number {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 9px;
        background: #ede9fe;
        color: var(--qp-violet);
        font-size: 11.5px;
        font-weight: 800;
    }

    .quotation-customer {
        font-weight: 700;
        color: var(--qp-ink);
    }

    .quotation-amount {
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        color: var(--qp-ink);
        white-space: nowrap;
    }

    .quotation-status {
        display: inline-flex;
        align-items: center;
        border-radius: 30px;
        padding: 6px 11px;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .status-draft    { background: #eef2ff; color: var(--qp-muted); }
    .status-sent     { background: #e0f2fe; color: #0369a1; }
    .status-accepted { background: #d1fae5; color: #047857; }
    .status-expired  { background: #fce7f3; color: #be185d; }

    .quotation-action {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        border: 1px solid transparent;
        margin: 0 2px;
        text-decoration: none !important;
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.14);
        transition: all 0.2s ease;
    }

    .action-view   { background: #f3e8ff; border-color: #ddd6fe; color: #7c3aed; }
    .action-edit   { background: #eff6ff; border-color: #bfdbfe; color: #2563eb; }
    .action-delete { background: #fdf2f8; border-color: #fbcfe8; color: #be185d; }

    .action-view:hover   { background: linear-gradient(135deg, #7c3aed, #ec4899); border-color: transparent; color: #ffffff; transform: translateY(-2px); }
    .action-edit:hover   { background: linear-gradient(135deg, #06b6d4, #2563eb); border-color: transparent; color: #ffffff; transform: translateY(-2px); }
    .action-delete:hover { background: linear-gradient(135deg, #ec4899, #be185d); border-color: transparent; color: #ffffff; transform: translateY(-2px); }

    .quotation-empty {
        padding: 55px 15px;
        text-align: center;
        color: var(--qp-muted);
    }

    .quotation-empty-badge {
        width: 72px;
        height: 72px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 14px;
        border-radius: 22px;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        color: #ffffff;
        font-size: 28px;
        box-shadow: 0 12px 24px -8px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .pagination {
        margin-bottom: 0;
    }

    .pagination .page-link {
        border-radius: 10px;
        margin: 0 2px;
        border: 1px solid #dde4ff;
        color: var(--qp-ink);
        font-size: 11.5px;
        font-weight: 700;
        transition: 0.2s ease;
    }

    .pagination .page-link:hover {
        background: #eef2ff;
        color: var(--qp-violet);
        border-color: #c7d2fe;
    }

    .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border-color: transparent;
        color: #ffffff;
        box-shadow: 0 6px 14px -4px rgba(124, 58, 237, 0.45);
    }

    @media(max-width:767px) {
        .quotation-banner {
            padding: 22px 19px;
        }

        .quotation-banner-actions {
            margin-top: 18px;
        }

        .quotation-stat {
            min-height: 116px;
        }

        .quotation-panel-header {
            padding: 16px;
        }
    }
</style>

@php
    $totalCount = \App\Models\Quotation::count();
    $draftCount = \App\Models\Quotation::where('status', 'draft')->count();
    $sentCount = \App\Models\Quotation::where('status', 'sent')->count();
    $acceptedCount = \App\Models\Quotation::where('status', 'accepted')->count();
    $expiredCount = \App\Models\Quotation::where('status', 'expired')->count();
@endphp

<div class="container-fluid quotation-page">

    {{-- 3D STUDIO PAGE BANNER --}}
    <div class="quotation-banner mb-4">
        <div class="quotation-banner-content">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="d-flex align-items-center">
                        <div class="quotation-icon mr-3">
                            <i class="fas fa-file-invoice"></i>
                        </div>
                        <div>
                            <h3 class="font-weight-bold mb-1">Quotation Management</h3>
                            <p class="mb-0" style="color:#cbd5e1;font-size:12.5px;">
                                Create, manage and track your customer quotations
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 text-md-right quotation-banner-actions">
                    <a href="{{ route('quotations.create') }}" class="btn btn-quotation-primary">
                        <i class="fas fa-plus mr-2"></i> New Quotation
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- 3D TACTILE CLAY KPI CARDS --}}
    <div class="row mb-4">

        <div class="col-xl col-md-4 col-6 mb-3">
            <div class="quotation-stat stat-blue p-3">
                <div class="stat-content">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="stat-label">Total</span>
                        <div class="stat-icon"><i class="fas fa-file-alt"></i></div>
                    </div>
                    <div class="stat-value">{{ number_format($totalCount) }}</div>
                    <small class="text-muted">All quotations</small>
                </div>
            </div>
        </div>

        <div class="col-xl col-md-4 col-6 mb-3">
            <div class="quotation-stat stat-purple p-3">
                <div class="stat-content">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="stat-label">Draft</span>
                        <div class="stat-icon"><i class="fas fa-pencil-alt"></i></div>
                    </div>
                    <div class="stat-value">{{ number_format($draftCount) }}</div>
                    <small class="text-muted">Not yet sent</small>
                </div>
            </div>
        </div>

        <div class="col-xl col-md-4 col-6 mb-3">
            <div class="quotation-stat stat-blue p-3">
                <div class="stat-content">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="stat-label">Sent</span>
                        <div class="stat-icon"><i class="fas fa-paper-plane"></i></div>
                    </div>
                    <div class="stat-value">{{ number_format($sentCount) }}</div>
                    <small class="text-muted">Shared with customers</small>
                </div>
            </div>
        </div>

        <div class="col-xl col-md-4 col-6 mb-3">
            <div class="quotation-stat stat-green p-3">
                <div class="stat-content">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="stat-label">Accepted</span>
                        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                    </div>
                    <div class="stat-value">{{ number_format($acceptedCount) }}</div>
                    <small class="text-muted">Approved quotations</small>
                </div>
            </div>
        </div>

        <div class="col-xl col-md-4 col-6 mb-3">
            <div class="quotation-stat stat-red p-3">
                <div class="stat-content">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="stat-label">Expired</span>
                        <div class="stat-icon"><i class="fas fa-clock"></i></div>
                    </div>
                    <div class="stat-value">{{ number_format($expiredCount) }}</div>
                    <small class="text-muted">Validity completed</small>
                </div>
            </div>
        </div>

    </div>

    {{-- QUOTATION TABLE --}}
    <div class="quotation-panel">

        <div class="quotation-panel-header">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-2 mb-lg-0">
                    <h5 class="quotation-panel-title">
                        <i class="fas fa-list-ul mr-2"></i>
                        Quotation Directory
                    </h5>
                    <small class="text-muted">Manage all your quotation records</small>
                </div>

                <div class="col-lg-7">
                    <form method="GET" action="{{ route('quotations.index') }}">
                        <div class="row">
                            <div class="col-md-6 mb-2 mb-md-0">
                                <input type="text"
                                       name="search"
                                       class="form-control quotation-filter"
                                       placeholder="Search quotation / customer..."
                                       value="{{ request('search') }}">
                            </div>

                            <div class="col-md-4 col-8">
                                <select name="status" class="form-control quotation-filter">
                                    <option value="">All Status</option>
                                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>Sent</option>
                                    <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>Accepted</option>
                                    <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                                </select>
                            </div>

                            <div class="col-md-2 col-4">
                                <button type="submit" class="btn btn-quotation-primary btn-block" style="height:43px;padding:8px;">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table quotation-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Quotation No.</th>
                        <th>Customer</th>
                        <th>Quotation Date</th>
                        <th>Valid Until</th>
                        <th class="text-right">Grand Total</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($quotations as $quotation)
                        <tr>
                            <td>{{ $loop->iteration + ($quotations->currentPage() - 1) * $quotations->perPage() }}</td>

                            <td>
                                <span class="quotation-number">
                                    {{ $quotation->quotation_number }}
                                </span>
                            </td>

                            <td>
                                <span class="quotation-customer">
                                    {{ $quotation->customer->name ?? 'Walk-in Customer' }}
                                </span>
                            </td>

                            <td>{{ $quotation->quotation_date?->format('d M Y') }}</td>

                            <td>{{ $quotation->valid_until?->format('d M Y') }}</td>

                            <td class="text-right quotation-amount">
                                ₹{{ number_format((float)$quotation->grand_total, 2) }}
                            </td>

                            <td>
                                <span class="quotation-status status-{{ $quotation->status }}">
                                    {{ ucfirst($quotation->status) }}
                                </span>
                            </td>

                            <td class="text-center text-nowrap">
                                <a href="{{ route('quotations.show', $quotation->id) }}"
                                   class="quotation-action action-view"
                                   title="View">
                                    <i class="fas fa-eye"></i>
                                </a>

                                @if($quotation->status !== 'accepted' && !$quotation->pos_bill_id)
                                    <a href="{{ route('quotations.edit', $quotation->id) }}"
                                       class="quotation-action action-edit"
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('quotations.destroy', $quotation->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this quotation?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="quotation-action action-delete"
                                                title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="quotation-empty">
                                    <div class="quotation-empty-badge">
                                        <i class="fas fa-file-invoice"></i>
                                    </div>
                                    <h5 class="font-weight-bold" style="color: var(--qp-ink);">No Quotations Found</h5>
                                    <p class="mb-3">Start by creating your first quotation.</p>
                                    <a href="{{ route('quotations.create') }}" class="btn btn-quotation-primary">
                                        <i class="fas fa-plus mr-1"></i> Create Quotation
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($quotations->hasPages())
            <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap" style="background: #f8faff; border-color: #e0e7ff !important;">
                <small class="text-muted mb-2 mb-md-0">
                    Showing {{ $quotations->firstItem() }} to {{ $quotations->lastItem() }}
                    of {{ $quotations->total() }} quotations
                </small>

                {{ $quotations->links() }}
            </div>
        @endif

    </div>

</div>

@endsection