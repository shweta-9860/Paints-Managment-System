@extends('layouts.app')

@section('title', 'Supplier Outstanding Report')
@section('page_title', 'Supplier Outstanding Report')
@section('page_subtitle', 'Supplier-wise payable and advance balances')

@section('content')

<style>
    .outstanding-page {
        --so-ink: #13112b;
        --so-muted: #5c647d;
        --so-cyan: #06b6d4;
        --so-violet: #7c3aed;
        --so-magenta: #ec4899;
        --so-emerald: #10b981;
        --so-cobalt: #2563eb;
        --so-border: #dde4ff;

        padding: 20px 10px 30px;
        color: var(--so-ink);
        font-family: 'DM Sans', 'Manrope', sans-serif;
    }

    .outstanding-page * {
        box-sizing: border-box;
    }

    /* 3D TACTILE STUDIO HERO */
    .outstanding-page .out-header {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 24px;
        padding: 27px 30px;
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
        margin-bottom: 24px;
    }

    .outstanding-page .out-header:before {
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

    .outstanding-page .out-header:after {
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

    .outstanding-page .out-header-content {
        position: relative;
        z-index: 2;
    }

    .outstanding-page .out-eyebrow {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
        color: #e0f7fa;
        margin-bottom: 8px;
    }

    .outstanding-page .out-title {
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        color: #fff;
        font-size: 24px;
        letter-spacing: -0.35px;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
    }

    .outstanding-page .out-subtitle {
        color: #cbd5e1;
        font-size: 12.5px;
        margin-bottom: 0;
        padding-left: 58px;
    }

    .outstanding-page .out-title-icon {
        display: inline-flex;
        flex-shrink: 0;
        width: 44px;
        height: 44px;
        align-items: center;
        justify-content: center;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, 0.35);
        border-radius: 14px;
        box-shadow:
            0 10px 20px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        margin-right: 14px;
        font-size: 17px;
    }

    /* BUTTONS */
    .outstanding-page .out-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        padding: 10px 18px;
        min-height: 42px;
        font-size: 12px;
        font-weight: 800;
        transition: all 0.22s ease;
        text-decoration: none !important;
        cursor: pointer;
    }

    .outstanding-page .out-btn-primary {
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        border: 1px solid rgba(255, 255, 255, 0.28);
        color: #fff !important;
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    }

    .outstanding-page .out-btn-primary:hover {
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .outstanding-page .out-btn-light {
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid var(--so-border);
        color: var(--so-ink) !important;
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    }

    .outstanding-page .out-btn-light:hover {
        background: #eef2ff;
        border-color: #c7d2fe;
        color: var(--so-violet) !important;
        transform: translateY(-1px);
    }

    /* MAIN CARDS */
    .outstanding-page .out-card {
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        padding: 24px;
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        margin-bottom: 22px;
        transition: box-shadow 0.24s ease;
    }

    .outstanding-page .out-card:hover {
        box-shadow:
            0 20px 38px -12px rgba(30, 27, 75, 0.18),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
    }

    /* 3D TACTILE CLAY KPI CARDS */
    .outstanding-page .out-stat {
        position: relative;
        overflow: hidden;
        border-radius: 22px;
        padding: 23px;
        height: 100%;
        min-height: 150px;
        border: 1px solid rgba(255, 255, 255, 0.92);
        box-shadow:
            0 16px 32px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
            inset 0 -3px 6px rgba(148, 163, 184, 0.14);
        transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
        isolation: isolate;
    }

    .outstanding-page .out-stat:after {
        content: "";
        position: absolute;
        z-index: -1;
        width: 110px;
        height: 110px;
        border-radius: 50%;
        right: -30px;
        bottom: -34px;
        background: rgba(255, 255, 255, 0.36);
        pointer-events: none;
    }

    .outstanding-page .out-stat:hover {
        transform: translateY(-6px) scale(1.01);
        box-shadow:
            0 24px 40px -12px rgba(30, 27, 75, 0.20),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
            inset 0 -3px 6px rgba(148, 163, 184, 0.16);
    }

    .outstanding-page .out-stat.payable {
        background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
    }

    .outstanding-page .out-stat.advance {
        background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
    }

    .outstanding-page .out-stat-content {
        position: relative;
        z-index: 2;
    }

    .outstanding-page .out-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .outstanding-page .out-stat small {
        color: var(--so-muted);
        font-weight: 800;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 0.65px;
    }

    .outstanding-page .out-stat h3 {
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        margin-top: 14px;
        margin-bottom: 5px;
        font-size: 28px;
        letter-spacing: -0.4px;
    }

    .outstanding-page .out-stat.payable h3 {
        color: #be185d;
    }

    .outstanding-page .out-stat.advance h3 {
        color: #065f46;
    }

    .outstanding-page .out-stat-icon {
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        font-size: 16px;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.45);
    }

    .outstanding-page .payable .out-stat-icon {
        background: linear-gradient(145deg, #ec4899, #be185d);
        box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .outstanding-page .advance .out-stat-icon {
        background: linear-gradient(145deg, #10b981, #059669);
        box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .outstanding-page .out-stat-note {
        color: var(--so-muted);
        font-size: 11px;
        font-weight: 600;
    }

    /* SECTION TITLE */
    .outstanding-page .out-section-title {
        font-family: 'Manrope', sans-serif;
        color: var(--so-ink);
        font-size: 15.5px;
        font-weight: 800;
        margin-bottom: 18px;
    }

    .outstanding-page .out-section-title i {
        color: var(--so-violet);
    }

    /* FORM */
    .outstanding-page .form-control {
        min-height: 43px;
        border-radius: 12px;
        border: 1px solid var(--so-border);
        padding: 10px 14px;
        font-size: 12.5px;
        font-weight: 600;
        background: #fff;
        color: var(--so-ink);
        box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
        transition: all 0.2s ease;
    }

    .outstanding-page .form-control:hover {
        border-color: #c7d2fe;
    }

    .outstanding-page .form-control:focus {
        border-color: var(--so-violet);
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
        outline: none;
    }

    .outstanding-page .form-control::placeholder {
        color: #94a3b8;
        font-weight: 500;
    }

    /* TABLE */
    .outstanding-page .out-table-wrapper {
        border: 1px solid var(--so-border);
        border-radius: 14px;
        overflow: hidden;
    }

    .outstanding-page .out-table {
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .outstanding-page .out-table thead th {
        background: #f5f7ff;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.65px;
        color: var(--so-muted);
        padding: 14px 13px;
        white-space: nowrap;
        border: none;
        border-bottom: 1px solid var(--so-border);
    }

    .outstanding-page .out-table tbody tr {
        transition: background 0.18s ease;
    }

    .outstanding-page .out-table tbody tr:hover td {
        background: #f8faff;
    }

    .outstanding-page .out-table tbody td {
        vertical-align: middle;
        font-size: 12px;
        padding: 14px 13px;
        color: var(--so-muted);
        background: #ffffff;
        border-bottom: 1px solid #eef2ff;
    }

    .outstanding-page .out-table tbody tr:last-child td {
        border-bottom: none;
    }

    .outstanding-page .out-code {
        display: inline-block;
        background: #f5f7ff;
        color: var(--so-violet);
        padding: 5px 10px;
        border-radius: 9px;
        font-size: 10px;
        font-weight: 800;
        border: 1px solid #ddd6fe;
    }

    .outstanding-page .out-supplier-name {
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        color: var(--so-ink);
        font-size: 13px;
    }

    .outstanding-page .out-phone {
        color: var(--so-muted);
        font-size: 11px;
        margin-top: 4px;
    }

    .outstanding-page .out-amount {
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        white-space: nowrap;
    }

    .outstanding-page .out-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 11px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .outstanding-page .out-badge-payable {
        background: #fce7f3;
        color: #be185d;
    }

    .outstanding-page .out-badge-advance {
        background: #d1fae5;
        color: #065f46;
    }

    .outstanding-page .out-badge-settled {
        background: #f1f5f9;
        color: #475569;
    }

    /* LEDGER ACTION */
    .outstanding-page .out-ledger-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        border-radius: 10px;
        background: #d1fae5;
        border: 1px solid #a7f3d0;
        color: #059669 !important;
        box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.12);
        transition: all 0.2s ease;
        text-decoration: none !important;
    }

    .outstanding-page .out-ledger-btn:hover {
        background: #059669;
        color: #fff !important;
        transform: translateY(-2px);
    }

    .outstanding-page .out-empty {
        padding: 48px 20px !important;
        text-align: center;
        color: var(--so-muted) !important;
        font-size: 12.5px !important;
    }

    .outstanding-page .out-empty i {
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

    .outstanding-page .text-success {
        color: #059669 !important;
    }

    .outstanding-page .text-danger {
        color: #be185d !important;
    }

    @media(max-width: 768px) {
        .outstanding-page {
            padding: 14px 5px;
        }

        .outstanding-page .out-header,
        .outstanding-page .out-card {
            padding: 18px 15px;
            border-radius: 20px;
        }

        .outstanding-page .out-title {
            font-size: 20px;
        }

        .outstanding-page .out-subtitle {
            padding-left: 0;
            margin-top: 8px;
        }

        .outstanding-page .out-stat {
            padding: 20px;
            min-height: 138px;
        }

        .outstanding-page .out-stat h3 {
            font-size: 24px;
        }
    }

    @media(max-width: 480px) {
        .outstanding-page .out-header .out-btn {
            width: 100%;
            text-align: center;
        }

        .outstanding-page .out-stat h3 {
            font-size: 22px;
        }
    }
</style>

<div class="outstanding-page">

    {{-- HEADER --}}
    <div class="out-header">

        <div class="out-header-content">
            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <div>
                    <div class="out-eyebrow">
                        PURCHASES & PROCUREMENT / OUTSTANDING REPORT
                    </div>

                    <h3 class="out-title">
                        <span class="out-title-icon">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </span>
                        Supplier Outstanding Report
                    </h3>

                    <p class="out-subtitle">
                        Supplier-wise payable and advance balances
                    </p>
                </div>

                <a href="{{ route('suppliers.index') }}"
                   class="btn out-btn out-btn-light mt-3 mt-md-0">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Suppliers
                </a>

            </div>
        </div>

    </div>

    {{-- SUMMARY CARDS --}}
    <div class="row mb-3">

        <div class="col-md-6 mb-3">
            <div class="out-stat payable">

                <div class="out-stat-content">

                    <div class="out-stat-top">
                        <small>Total Payable</small>

                        <div class="out-stat-icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>

                    <h3>
                        ₹{{ number_format($totalPayable, 2) }}
                    </h3>

                    <div class="out-stat-note">
                        Outstanding supplier payments
                    </div>

                </div>

            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="out-stat advance">

                <div class="out-stat-content">

                    <div class="out-stat-top">
                        <small>Total Advance</small>

                        <div class="out-stat-icon">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                    </div>

                    <h3>
                        ₹{{ number_format($totalAdvance, 2) }}
                    </h3>

                    <div class="out-stat-note">
                        Advance balance with suppliers
                    </div>

                </div>

            </div>
        </div>

    </div>

    {{-- SEARCH --}}
    <div class="out-card">

        <div class="out-section-title">
            <i class="fas fa-search mr-2"></i>
            Search Suppliers
        </div>

        <form method="GET" class="row align-items-center">

            <div class="col-md-9 mb-3">
                <input type="text"
                       name="search"
                       class="form-control"
                       value="{{ request('search') }}"
                       placeholder="Search supplier name or code...">
            </div>

            <div class="col-md-3 mb-3 d-flex flex-wrap" style="gap:10px">

                <button type="submit" class="btn out-btn out-btn-primary">
                    <i class="fas fa-search mr-1"></i>
                    Search
                </button>

                <a href="{{ route('suppliers.outstanding') }}"
                   class="btn out-btn out-btn-light">
                    <i class="fas fa-redo mr-1"></i>
                    Reset
                </a>

            </div>

        </form>
    </div>

    {{-- SUPPLIER TABLE --}}
    <div class="out-card">

        <div class="out-section-title">
            <i class="fas fa-list-alt mr-2"></i>
            Supplier Outstanding Details
        </div>

        <div class="out-table-wrapper">
            <div class="table-responsive">

                <table class="table out-table table-hover">

                    <thead>
                        <tr>
                            <th>Supplier Code</th>
                            <th>Supplier Name</th>
                            <th class="text-right">Debit</th>
                            <th class="text-right">Credit</th>
                            <th class="text-right">Outstanding</th>
                            <th>Balance Type</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($suppliers as $supplier)

                        <tr>

                            <td>
                                <span class="out-code">
                                    {{ $supplier->supplier_code }}
                                </span>
                            </td>

                            <td>
                                <div class="out-supplier-name">
                                    {{ $supplier->supplier_name }}
                                </div>

                                <div class="out-phone">
                                    <i class="fas fa-phone-alt mr-1"></i>
                                    {{ $supplier->phone }}
                                </div>
                            </td>

                            <td class="text-right" style="color:var(--so-ink);">
                                <span class="out-amount">
                                    ₹{{ number_format($supplier->total_debit, 2) }}
                                </span>
                            </td>

                            <td class="text-right text-success">
                                <span class="out-amount">
                                    ₹{{ number_format($supplier->total_credit, 2) }}
                                </span>
                            </td>

                            <td class="text-right">
                                <span class="out-amount {{ $supplier->outstanding > 0 ? 'text-danger' : ($supplier->outstanding < 0 ? 'text-success' : 'text-secondary') }}">
                                    ₹{{ number_format(abs($supplier->outstanding), 2) }}
                                </span>
                            </td>

                            <td>
                                @if($supplier->outstanding > 0)

                                    <span class="out-badge out-badge-payable">
                                        <i class="fas fa-arrow-up mr-1"></i>
                                        Payable
                                    </span>

                                @elseif($supplier->outstanding < 0)

                                    <span class="out-badge out-badge-advance">
                                        <i class="fas fa-arrow-down mr-1"></i>
                                        Advance
                                    </span>

                                @else

                                    <span class="out-badge out-badge-settled">
                                        <i class="fas fa-check mr-1"></i>
                                        Settled
                                    </span>

                                @endif
                            </td>

                            <td class="text-center">
                                <a href="{{ route('suppliers.ledger', $supplier->id) }}"
                                   class="out-ledger-btn"
                                   title="View Supplier Ledger">
                                    <i class="fas fa-book"></i>
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="out-empty">
                                <i class="fas fa-file-invoice"></i>
                                No supplier records found.
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>
        </div>

    </div>

</div>

@endsection