@extends('layouts.app')

@section('title', 'Customer Management')
@section('page_title', 'Customer Management')
@section('page_subtitle', 'Manage customers, credit limits and customer information')

@push('styles')
<style>
.customer-page {
    --cm-ink: #13112b;
    --cm-muted: #5c647d;
    --cm-cyan: #06b6d4;
    --cm-violet: #7c3aed;
    --cm-magenta: #ec4899;
    --cm-emerald: #10b981;
    --cm-cobalt: #2563eb;
    --cm-border: #dde4ff;

    color: var(--cm-ink);
    font-family: 'DM Sans', 'Manrope', sans-serif;
    padding: 8px 5px 30px;
}

.customer-page * {
    box-sizing: border-box;
}

/* 3D TACTILE STUDIO HERO */
.customer-page .customer-hero {
    position: relative;
    overflow: hidden;
    padding: 26px 28px;
    margin-bottom: 23px;
    border-radius: 24px;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    color: #fff;
}

.customer-page .customer-hero:before {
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

.customer-page .customer-hero:after {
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

.customer-page .customer-hero-content {
    position: relative;
    z-index: 2;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.customer-page .customer-hero-title {
    font-family: 'Manrope', sans-serif;
    font-size: 22px;
    font-weight: 800;
    letter-spacing: -0.35px;
    margin: 0 0 5px;
    color: #fff;
}

.customer-page .customer-hero-subtitle {
    font-size: 12.5px;
    color: #cbd5e1;
    margin: 0;
}

.customer-page .customer-hero-icon {
    width: 54px;
    height: 54px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 17px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.35);
    box-shadow:
        0 12px 24px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    font-size: 20px;
    color: #fff;
}

/* BUTTONS */
.customer-page .btn-studio {
    color: #fff !important;
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    border: 1px solid rgba(255, 255, 255, 0.28);
    border-radius: 13px;
    padding: 10px 18px;
    font-size: 12.5px;
    font-weight: 800;
    text-decoration: none !important;
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
        inset 0 -2px 4px rgba(30, 27, 75, 0.25);
    transition: all 0.22s ease;
}

.customer-page .btn-studio:hover {
    color: #fff !important;
    transform: translateY(-2px);
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.customer-page .btn-studio-outline {
    color: var(--cm-ink) !important;
    background: linear-gradient(145deg, #ffffff, #f8faff);
    border: 1px solid var(--cm-border);
    border-radius: 13px;
    padding: 10px 17px;
    font-size: 12.5px;
    font-weight: 800;
    text-decoration: none !important;
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    transition: all 0.2s ease;
}

.customer-page .btn-studio-outline:hover {
    color: var(--cm-violet) !important;
    background: #eef2ff;
    border-color: #c7d2fe;
    transform: translateY(-1px);
}

/* 3D TACTILE CLAY KPI CARDS */
.customer-page .customer-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 24px;
}

.customer-page .customer-stat {
    position: relative;
    min-height: 136px;
    padding: 20px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 22px;
    overflow: hidden;
    display: flex;
    align-items: center;
    gap: 16px;
    box-shadow:
        0 16px 32px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
        inset 0 -3px 6px rgba(148, 163, 184, 0.14);
    transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
    isolation: isolate;
}

.customer-page .customer-stat:after {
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

.customer-page .customer-stat:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow:
        0 24px 40px -12px rgba(30, 27, 75, 0.20),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
        inset 0 -3px 6px rgba(148, 163, 184, 0.16);
}

.customer-page .customer-stat.blue {
    background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
}

.customer-page .customer-stat.green {
    background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
}

.customer-page .customer-stat.red {
    background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
}

.customer-page .customer-stat-icon {
    position: relative;
    z-index: 2;
    width: 48px;
    height: 48px;
    flex-shrink: 0;
    border: 1px solid rgba(255, 255, 255, 0.45);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    color: #ffffff;
}

.customer-page .customer-stat-icon.blue {
    background: linear-gradient(145deg, #06b6d4, #2563eb);
    box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.55), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.customer-page .customer-stat-icon.green {
    background: linear-gradient(145deg, #10b981, #059669);
    box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.customer-page .customer-stat-icon.red {
    background: linear-gradient(145deg, #ec4899, #be185d);
    box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.customer-page .customer-stat-info {
    position: relative;
    z-index: 2;
}

.customer-page .customer-stat h3 {
    font-family: 'Manrope', sans-serif;
    font-size: 27px;
    font-weight: 800;
    letter-spacing: -0.4px;
    margin: 0;
    color: var(--cm-ink);
}

.customer-page .customer-stat p {
    margin: 4px 0 0;
    color: var(--cm-muted);
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: 0.7px;
    text-transform: uppercase;
}

/* MAIN CARD */
.customer-page .customer-card {
    background: rgba(255, 255, 255, 0.94);
    border-radius: 24px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    overflow: hidden;
    transition: box-shadow 0.24s ease;
}

.customer-page .customer-card:hover {
    box-shadow:
        0 20px 38px -12px rgba(30, 27, 75, 0.18),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
}

.customer-page .customer-card-header {
    padding: 20px 24px;
    border-bottom: 1px solid #e0e7ff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
}

.customer-page .customer-card-title-wrap {
    display: flex;
    align-items: center;
    gap: 12px;
}

.customer-page .customer-card-icon {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 13px;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.45);
    box-shadow: 0 8px 16px -6px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.customer-page .customer-card-header h4 {
    margin: 0 0 3px;
    font-family: 'Manrope', sans-serif;
    font-size: 15.5px;
    font-weight: 800;
    color: var(--cm-ink);
}

.customer-page .customer-card-header small {
    color: var(--cm-muted);
    font-size: 11px;
}

/* FILTERS */
.customer-page .customer-filters {
    padding: 18px 24px;
    background: #f8faff;
    border-bottom: 1px solid #e0e7ff;
}

.customer-page .customer-filters form {
    display: flex;
    gap: 11px;
    flex-wrap: wrap;
    align-items: center;
}

.customer-page .customer-filters .form-control,
.customer-page .customer-filters .form-select {
    border-radius: 12px;
    min-height: 42px;
    border: 1px solid var(--cm-border);
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    color: var(--cm-ink);
    font-size: 12.5px;
    font-weight: 600;
    background-color: #fff;
    transition: all 0.2s ease;
}

.customer-page .customer-filters .form-control:focus,
.customer-page .customer-filters .form-select:focus {
    border-color: var(--cm-violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    outline: none;
}

.customer-page .customer-search {
    flex: 1;
    min-width: 220px;
}

/* TABLE */
.customer-page .customer-table {
    margin: 0;
    white-space: nowrap;
    border-collapse: separate;
    border-spacing: 0;
}

.customer-page .customer-table thead th {
    background: #f5f7ff;
    color: var(--cm-muted);
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.65px;
    padding: 15px 16px;
    border-top: 0;
    border-bottom: 1px solid var(--cm-border);
    vertical-align: middle;
}

.customer-page .customer-table tbody td {
    padding: 14px 16px;
    vertical-align: middle;
    border-color: #eef2ff;
    color: var(--cm-muted);
    font-size: 12px;
    background: #ffffff;
}

.customer-page .customer-table tbody tr {
    transition: background 0.18s ease;
}

.customer-page .customer-table tbody tr:hover td {
    background: #f8faff;
}

.customer-page .customer-name {
    color: var(--cm-ink);
    font-weight: 800;
    font-size: 12.5px;
}

.customer-page .customer-code {
    color: var(--cm-muted);
    font-size: 10.5px;
    margin-top: 3px;
}

.customer-page .customer-type {
    display: inline-block;
    background: #f5f7ff;
    color: var(--cm-violet);
    border: 1px solid #ddd6fe;
    padding: 5px 11px;
    border-radius: 9px;
    font-size: 10px;
    font-weight: 800;
}

.customer-page .customer-status {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 800;
}

.customer-page .customer-status.active {
    color: #047857;
    background: #d1fae5;
    border: 1px solid #a7f3d0;
}

.customer-page .customer-status.inactive {
    color: #be185d;
    background: #fce7f3;
    border: 1px solid #fbcfe8;
}

/* ACTION BUTTONS */
.customer-page .customer-action {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    border: 1px solid var(--cm-border);
    background: linear-gradient(145deg, #ffffff, #f8faff);
    color: var(--cm-ink);
    text-decoration: none !important;
    margin-right: 4px;
    box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.10);
    transition: all 0.2s ease;
    vertical-align: middle;
}

.customer-page .customer-action:hover {
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border-color: transparent;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 8px 16px -5px rgba(124, 58, 237, 0.45);
}

.customer-page .customer-action.delete-action {
    color: #be185d;
}

.customer-page .customer-action.delete-action:hover {
    background: linear-gradient(135deg, #ec4899, #be185d);
    border-color: transparent;
    color: #fff;
    box-shadow: 0 8px 16px -5px rgba(236, 72, 153, 0.45);
}

.customer-page .customer-action.ledger-action {
    color: #047857;
}

.customer-page .customer-action.ledger-action:hover {
    background: linear-gradient(135deg, #10b981, #059669);
    border-color: transparent;
    color: #fff;
    box-shadow: 0 8px 16px -5px rgba(16, 185, 129, 0.45);
}

/* FOOTER */
.customer-page .customer-footer {
    padding: 16px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    border-top: 1px solid #e0e7ff;
    background: #f8faff;
}

.customer-page .customer-footer small {
    color: var(--cm-muted);
    font-size: 11px;
    font-weight: 600;
}

.customer-page .customer-footer .pagination {
    margin: 0;
    gap: 4px;
}

.customer-page .customer-footer .page-link {
    color: var(--cm-ink);
    background: #ffffff;
    border: 1px solid var(--cm-border);
    border-radius: 10px;
    font-size: 11.5px;
    font-weight: 700;
}

.customer-page .customer-footer .page-item.active .page-link {
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border-color: transparent;
    color: #fff;
}

.customer-page .customer-footer .page-link:hover {
    background: #eef2ff;
    color: var(--cm-violet);
}

/* EMPTY STATE */
.customer-page .customer-empty {
    padding: 52px 20px;
    text-align: center;
    color: var(--cm-muted);
}

.customer-page .customer-empty i {
    display: inline-flex;
    width: 72px;
    height: 72px;
    align-items: center;
    justify-content: center;
    border-radius: 22px;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    color: #ffffff;
    font-size: 27px;
    margin-bottom: 15px;
    box-shadow:
        0 12px 24px -8px rgba(124, 58, 237, 0.45),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.customer-page .customer-empty h5 {
    font-family: 'Manrope', sans-serif;
    color: var(--cm-ink);
    font-weight: 800;
    font-size: 15.5px;
}

.customer-page .customer-empty p {
    font-size: 12px;
    margin-bottom: 18px;
}

@media(max-width: 768px) {
    .customer-page .customer-stats {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .customer-page .customer-hero {
        padding: 21px;
        border-radius: 20px;
    }

    .customer-page .customer-card {
        border-radius: 20px;
    }

    .customer-page .customer-card-header {
        padding: 17px;
    }

    .customer-page .customer-filters {
        padding: 15px;
    }

    .customer-page .customer-footer {
        padding: 15px;
    }
}

@media(max-width: 576px) {
    .customer-page .customer-hero-content {
        align-items: flex-start;
    }

    .customer-page .customer-filters form {
        display: block;
    }

    .customer-page .customer-filters form > * {
        width: 100%;
        margin-bottom: 9px;
    }

    .customer-page .customer-search {
        min-width: 100%;
    }

    .customer-page .customer-filters .btn {
        margin-right: 5px;
        width: auto;
    }

    .customer-page .customer-footer {
        align-items: flex-start;
    }
}
</style>
@endpush

@section('content')
<div class="customer-page">

    {{-- HERO --}}
    <div class="customer-hero">
        <div class="customer-hero-content">
            <div class="d-flex align-items-center">
                <div class="customer-hero-icon mr-3">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <div style="font-size:10px;font-weight:800;letter-spacing:1.2px;color:#e0f7fa;margin-bottom:5px;">
                        CUSTOMER MANAGEMENT / DIRECTORY
                    </div>
                    <h3 class="customer-hero-title">Customer Management</h3>
                    <p class="customer-hero-subtitle">
                        Manage customer profiles, credit limits and account information
                    </p>
                </div>
            </div>

            <a href="{{ route('customers.create') }}" class="btn-studio">
                <i class="fas fa-plus mr-1"></i> Add Customer
            </a>
        </div>
    </div>

    {{-- FLASH MESSAGE --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" style="border-radius:14px;">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- STATISTICS --}}
    <div class="customer-stats">

        <div class="customer-stat blue">
            <div class="customer-stat-icon blue">
                <i class="fas fa-users"></i>
            </div>
            <div class="customer-stat-info">
                <h3>{{ $totalCustomers }}</h3>
                <p>Total Customers</p>
            </div>
        </div>

        <div class="customer-stat green">
            <div class="customer-stat-icon green">
                <i class="fas fa-user-check"></i>
            </div>
            <div class="customer-stat-info">
                <h3>{{ $activeCustomers }}</h3>
                <p>Active Customers</p>
            </div>
        </div>

        <div class="customer-stat red">
            <div class="customer-stat-icon red">
                <i class="fas fa-user-times"></i>
            </div>
            <div class="customer-stat-info">
                <h3>{{ $inactiveCustomers }}</h3>
                <p>Inactive Customers</p>
            </div>
        </div>

    </div>

    {{-- CUSTOMER TABLE CARD --}}
    <div class="customer-card">

        <div class="customer-card-header">
            <div class="customer-card-title-wrap">
                <div class="customer-card-icon">
                    <i class="fas fa-address-book"></i>
                </div>
                <div>
                    <h4>Customer Directory</h4>
                    <small>View and manage registered customers</small>
                </div>
            </div>

            <a href="{{ route('customers.create') }}" class="btn-studio">
                <i class="fas fa-plus mr-1"></i> Add Customer
            </a>
        </div>

        {{-- SEARCH AND FILTER --}}
        <div class="customer-filters">
            <form method="GET" action="{{ route('customers.index') }}">

                <div class="customer-search">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search name, code, phone or GSTIN..."
                           value="{{ request('search') }}">
                </div>

                <select name="customer_type" class="form-control form-select">
                    <option value="">All Customer Types</option>
                    <option value="Retail" {{ request('customer_type') == 'Retail' ? 'selected' : '' }}>Retail</option>
                    <option value="Contractor" {{ request('customer_type') == 'Contractor' ? 'selected' : '' }}>Contractor</option>
                    <option value="Dealer" {{ request('customer_type') == 'Dealer' ? 'selected' : '' }}>Dealer</option>
                </select>

                <select name="status" class="form-control form-select">
                    <option value="">All Status</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
                </select>

                <button type="submit" class="btn-studio">
                    <i class="fas fa-search mr-1"></i> Search
                </button>

                <a href="{{ route('customers.index') }}" class="btn-studio-outline">
                    <i class="fas fa-redo mr-1"></i> Reset
                </a>
            </form>
        </div>

        {{-- TABLE --}}
        <div class="table-responsive">
            <table class="table customer-table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Type</th>
                        <th>Contact</th>
                        <th>GSTIN</th>
                        <th>Location</th>
                        <th>Credit Limit</th>
                        <th>Opening Balance</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($customers as $customer)
                    <tr>
                        <td>
                            <div class="customer-name">{{ $customer->name }}</div>
                            <div class="customer-code">
                                {{ $customer->customer_code ?? 'Code not assigned' }}
                            </div>
                        </td>

                        <td>
                            <span class="customer-type">{{ $customer->customer_type }}</span>
                        </td>

                        <td>
                            <div>{{ $customer->phone ?? '-' }}</div>
                            <small class="text-muted">{{ $customer->email ?? '' }}</small>
                        </td>

                        <td>{{ $customer->gstin ?? '-' }}</td>

                        <td>
                            {{ $customer->city ?? '-' }}
                            @if($customer->state)
                                <small class="text-muted">, {{ $customer->state }}</small>
                            @endif
                        </td>

                        <td>₹{{ number_format((float)$customer->credit_limit, 2) }}</td>

                        <td>₹{{ number_format((float)$customer->opening_balance, 2) }}</td>

                        <td>
                            @if($customer->status)
                                <span class="customer-status active">Active</span>
                            @else
                                <span class="customer-status inactive">Inactive</span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('customers.show', $customer->id) }}"
                               class="customer-action" title="View">
                                <i class="fas fa-eye"></i>
                            </a>

                            <a href="{{ route('customers.edit', $customer->id) }}"
                               class="customer-action" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>

                            <form action="{{ route('customers.destroy', $customer->id) }}"
                                  method="POST" style="display:inline;"
                                  onsubmit="return confirm('Are you sure you want to delete this customer?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="customer-action delete-action"
                                        title="Delete"
                                        style="cursor:pointer;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>

                            <a href="{{ route('customers.ledger', $customer->id) }}"
                               class="customer-action ledger-action"
                               title="Customer Ledger">
                                <i class="fas fa-book"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9">
                            <div class="customer-empty">
                                <i class="fas fa-users"></i>
                                <h5>No Customers Found</h5>
                                <p>Start by registering your first customer.</p>
                                <a href="{{ route('customers.create') }}" class="btn-studio">
                                    <i class="fas fa-plus mr-1"></i> Add Customer
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="customer-footer">
            <small>
                Showing {{ $customers->firstItem() ?? 0 }}–{{ $customers->lastItem() ?? 0 }}
                of {{ $customers->total() }} customers
            </small>

            {{ $customers->links() }}
        </div>

    </div>
</div>
@endsection