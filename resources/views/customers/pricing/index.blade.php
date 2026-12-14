@extends('layouts.app')

@section('title', 'Customer Product Pricing')
@section('page_title', 'Customer Product Pricing')
@section('page_subtitle', 'Manage customer-specific product prices')

@section('content')

<style>
    .pricing-page {
        --cpp-ink: #13112b;
        --cpp-muted: #5c647d;
        --cpp-cyan: #06b6d4;
        --cpp-violet: #7c3aed;
        --cpp-magenta: #ec4899;
        --cpp-emerald: #10b981;
        --cpp-cobalt: #2563eb;
        --cpp-border: #dde4ff;

        color: var(--cpp-ink);
        font-family: 'DM Sans', 'Manrope', sans-serif;
        padding: 10px 0 28px;
    }

    .pricing-page * {
        box-sizing: border-box;
    }

    /* 3D TACTILE STUDIO HERO */
    .pricing-page .pricing-hero {
        position: relative;
        overflow: hidden;
        padding: 25px 28px;
        border-radius: 24px;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow:
            0 20px 38px -12px rgba(19, 17, 43, 0.34),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
        color: #fff;
    }

    .pricing-page .pricing-hero:before {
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

    .pricing-page .pricing-hero:after {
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

    .pricing-page .hero-content {
        position: relative;
        z-index: 2;
    }

    .pricing-page .hero-kicker {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
        color: #e0f7fa;
        margin-bottom: 5px;
    }

    .pricing-page .hero-icon {
        width: 56px;
        height: 56px;
        border-radius: 17px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 21px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.35);
        box-shadow:
            0 12px 24px -6px rgba(124, 58, 237, 0.55),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        margin-right: 16px;
        flex-shrink: 0;
    }

    .pricing-page .hero-title {
        font-family: 'Manrope', sans-serif;
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.35px;
        margin-bottom: 5px;
        color: #fff;
    }

    .pricing-page .hero-subtitle {
        font-size: 12.5px;
        color: #cbd5e1;
        margin-bottom: 0;
    }

    /* 3D TACTILE CLAY CUSTOMER HEADER */
    .pricing-page .customer-header {
        position: relative;
        overflow: hidden;
        background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 22px;
        padding: 22px 24px;
        box-shadow:
            0 16px 32px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
        isolation: isolate;
    }

    .pricing-page .customer-header:after {
        content: "";
        position: absolute;
        z-index: -1;
        width: 115px;
        height: 115px;
        right: -30px;
        bottom: -38px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.42);
        pointer-events: none;
    }

    .pricing-page .customer-avatar {
        width: 54px;
        height: 54px;
        flex-shrink: 0;
        border-radius: 17px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 20px;
        margin-right: 15px;
        box-shadow:
            0 10px 20px -6px rgba(124, 58, 237, 0.48),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .pricing-page .customer-name {
        font-family: 'Manrope', sans-serif;
        color: var(--cpp-ink);
        font-size: 19px;
        font-weight: 800;
    }

    .pricing-page .customer-code {
        color: var(--cpp-muted);
        font-size: 12px;
        font-weight: 600;
    }

    .pricing-page .customer-code strong {
        color: var(--cpp-ink);
        font-weight: 800;
    }

    /* BUTTONS */
    .pricing-page .btn-studio {
        color: #fff !important;
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 13px;
        padding: 10px 18px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none !important;
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
        transition: all 0.22s ease;
    }

    .pricing-page .btn-studio:hover {
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .pricing-page .btn-studio-light {
        color: var(--cpp-ink) !important;
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid var(--cpp-border);
        border-radius: 13px;
        padding: 10px 17px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none !important;
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
        transition: all 0.2s ease;
    }

    .pricing-page .btn-studio-light:hover {
        color: var(--cpp-violet) !important;
        background: #eef2ff;
        border-color: #c7d2fe;
        transform: translateY(-1px);
    }

    /* PRICING CARD */
    .pricing-page .pricing-card {
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        overflow: hidden;
        background: rgba(255, 255, 255, 0.94);
        box-shadow:
            0 16px 34px -12px rgba(30, 27, 75, 0.14),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        transition: box-shadow 0.24s ease;
    }

    .pricing-page .pricing-card:hover {
        box-shadow:
            0 20px 38px -12px rgba(30, 27, 75, 0.18),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
    }

    .pricing-page .pricing-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid #e0e7ff;
        background: linear-gradient(145deg, #ffffff, #f8faff);
    }

    .pricing-page .section-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        color: #ffffff;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        font-size: 15px;
        box-shadow:
            0 8px 16px -6px rgba(124, 58, 237, 0.48),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        margin-right: 13px;
    }

    .pricing-page .section-title {
        font-family: 'Manrope', sans-serif;
        color: var(--cpp-ink);
        font-size: 15.5px;
        font-weight: 800;
    }

    .pricing-page .pricing-table {
        margin-bottom: 0;
        min-width: 850px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .pricing-page .pricing-table thead th {
        background: #f5f7ff;
        color: var(--cpp-muted);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.65px;
        text-transform: uppercase;
        padding: 14px 15px;
        border-top: 1px solid var(--cpp-border);
        border-bottom: 1px solid var(--cpp-border);
        white-space: nowrap;
    }

    .pricing-page .pricing-table thead th:first-child {
        border-radius: 12px 0 0 0;
    }

    .pricing-page .pricing-table thead th:last-child {
        border-radius: 0 12px 0 0;
    }

    .pricing-page .pricing-table tbody td {
        padding: 15px 15px;
        vertical-align: middle;
        border-top: 1px solid #eef2ff;
        color: var(--cpp-muted);
        font-size: 12px;
        background: #ffffff;
    }

    .pricing-page .pricing-table tbody tr {
        transition: background 0.18s ease;
    }

    .pricing-page .pricing-table tbody tr:hover td {
        background: #f8faff;
    }

    .pricing-page .row-number {
        color: var(--cpp-violet);
        font-weight: 800;
        background: #f5f7ff;
        border: 1px solid #ddd6fe;
        padding: 5px 10px;
        border-radius: 9px;
        display: inline-block;
        font-size: 11px;
    }

    .pricing-page .product-name {
        font-family: 'Manrope', sans-serif;
        color: var(--cpp-ink);
        font-weight: 800;
        font-size: 13px;
    }

    .pricing-page .product-sku {
        font-size: 11px;
        color: var(--cpp-muted);
        margin-top: 4px;
    }

    .pricing-page .price-value {
        font-family: 'Manrope', sans-serif;
        color: var(--cpp-ink);
        font-weight: 800;
        white-space: nowrap;
        font-size: 13px;
    }

    .pricing-page .pricing-badge {
        padding: 5px 11px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
        display: inline-block;
        white-space: nowrap;
        letter-spacing: 0.25px;
    }

    .pricing-page .badge-active {
        background: #d1fae5;
        color: #065f46;
    }

    .pricing-page .badge-inactive {
        background: #fce7f3;
        color: #be185d;
    }

    .pricing-page .badge-expired {
        background: #fef3c7;
        color: #92400e;
    }

    .pricing-page .action-btn {
        border-radius: 10px;
        font-weight: 800;
        font-size: 11px;
        padding: 7px 10px;
        text-decoration: none !important;
        transition: all 0.2s ease;
    }

    .pricing-page .action-btn:hover {
        transform: translateY(-1px);
    }

    .pricing-page .action-edit {
        color: var(--cpp-ink);
        border: 1px solid var(--cpp-border);
        background: linear-gradient(145deg, #ffffff, #f8faff);
        box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.10);
    }

    .pricing-page .action-edit:hover {
        color: #fff;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border-color: transparent;
        box-shadow: 0 8px 16px -5px rgba(124, 58, 237, 0.45);
    }

    .pricing-page .action-delete {
        border-color: #fbcfe8;
        background: #fff5f8;
        color: #be185d;
    }

    .pricing-page .action-delete:hover {
        background: #be185d;
        border-color: #be185d;
        color: #fff;
    }

    .pricing-page .empty-state {
        padding: 52px 20px;
        text-align: center;
    }

    .pricing-page .empty-icon {
        width: 74px;
        height: 74px;
        border-radius: 22px;
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.45);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        font-size: 27px;
        box-shadow:
            0 12px 24px -8px rgba(124, 58, 237, 0.45),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .pricing-page .empty-state h5 {
        font-family: 'Manrope', sans-serif;
        color: var(--cpp-ink);
        font-weight: 800;
    }

    .pricing-page .empty-state p {
        font-size: 12px;
        color: var(--cpp-muted);
    }

    .pricing-page .pagination .page-link {
        color: var(--cpp-ink);
        background: #ffffff;
        border-color: var(--cpp-border);
        border-radius: 10px;
        margin: 0 3px;
        font-size: 11.5px;
        font-weight: 700;
    }

    .pricing-page .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #06b6d4, #7c3aed);
        border-color: transparent;
        color: #fff;
    }

    .pricing-page .pagination .page-link:hover {
        background: #eef2ff;
        color: var(--cpp-violet);
    }

    @media(max-width: 767px) {
        .pricing-page .pricing-hero {
            padding: 20px;
            border-radius: 20px;
        }

        .pricing-page .hero-title {
            font-size: 18px;
        }

        .pricing-page .customer-header {
            padding: 18px;
            border-radius: 20px;
        }

        .pricing-page .customer-actions {
            width: 100%;
            margin-top: 18px;
        }

        .pricing-page .customer-actions .btn {
            width: 100%;
            margin: 5px 0;
        }

        .pricing-page .pricing-card {
            border-radius: 20px;
        }

        .pricing-page .pricing-card-header {
            padding: 17px;
        }
    }
</style>

<div class="container-fluid pricing-page">

    {{-- 3D TACTILE STUDIO HERO --}}
    <div class="pricing-hero mb-4">
        <div class="hero-content d-flex align-items-center">
            <div class="hero-icon">
                <i class="fas fa-tags"></i>
            </div>

            <div>
                <div class="hero-kicker">
                    CUSTOMER MANAGEMENT / SPECIAL PRICING
                </div>
                <h4 class="hero-title">Customer Product Pricing</h4>
                <p class="hero-subtitle">
                    Manage special product prices and customer-specific discounts
                </p>
            </div>
        </div>
    </div>

    {{-- CUSTOMER HEADER --}}
    <div class="customer-header mb-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap">

            <div class="d-flex align-items-center">

                <div class="customer-avatar">
                    <i class="fas fa-user"></i>
                </div>

                <div>
                    <h4 class="customer-name mb-1">
                        {{ $customer->name }}
                    </h4>

                    <p class="customer-code mb-0">
                        Customer Code:
                        <strong>{{ $customer->customer_code }}</strong>
                    </p>
                </div>

            </div>

            <div class="customer-actions mt-2">

                <a href="{{ route('customers.show', $customer->id) }}"
                   class="btn btn-studio-light mr-2">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Customer Profile
                </a>

                <a href="{{ route('customers.pricing.create', $customer->id) }}"
                   class="btn btn-studio">
                    <i class="fas fa-plus mr-1"></i>
                    Add Product Price
                </a>

            </div>

        </div>

    </div>

    {{-- PRICING CARD --}}
    <div class="pricing-card">

        <div class="pricing-card-header d-flex align-items-center">

            <div class="section-icon">
                <i class="fas fa-tags"></i>
            </div>

            <div>
                <h5 class="section-title mb-1">
                    Special Product Prices
                </h5>

                <small style="color:var(--cpp-muted);">
                    Customer-specific product pricing details
                </small>
            </div>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table pricing-table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>Custom Price</th>
                            <th>Discount</th>
                            <th>Validity</th>
                            <th>Status</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($prices as $price)

                        @php
                            $today = \Carbon\Carbon::today();

                            $validFrom = $price->valid_from
                                ? \Carbon\Carbon::parse($price->valid_from)
                                : null;

                            $validUntil = $price->valid_until
                                ? \Carbon\Carbon::parse($price->valid_until)
                                : null;

                            $isExpired = $validUntil && $validUntil->lt($today);

                            $isNotStarted = $validFrom && $validFrom->gt($today);

                            $isActive = $price->status && !$isExpired && !$isNotStarted;
                        @endphp

                        <tr>

                            {{-- NUMBER --}}
                            <td>
                                <span class="row-number">
                                    {{ $prices->firstItem() + $loop->index }}
                                </span>
                            </td>

                            {{-- PRODUCT --}}
                            <td>
                                @if($price->product)

                                    <div class="product-name">
                                        {{ $price->product->product_name }}
                                    </div>

                                    <div class="product-sku">
                                        SKU: {{ $price->product->sku }}
                                    </div>

                                @else

                                    <div class="product-name text-danger">
                                        Product Deleted
                                    </div>

                                    <div class="product-sku">
                                        Product record unavailable
                                    </div>

                                @endif
                            </td>

                            {{-- PRICE --}}
                            <td>
                                <span class="price-value">
                                    ₹{{ number_format((float)$price->custom_price, 2) }}
                                </span>
                            </td>

                            {{-- DISCOUNT --}}
                            <td>
                                {{ number_format((float)$price->discount_percentage, 2) }}%
                            </td>

                            {{-- VALIDITY --}}
                            <td>
                                <small style="color:var(--cpp-muted);">

                                    {{ $validFrom ? $validFrom->format('d-m-Y') : 'Any Date' }}

                                    <br>

                                    <span style="color:#94a3b8;">to</span>

                                    <br>

                                    {{ $validUntil ? $validUntil->format('d-m-Y') : 'No Expiry' }}

                                </small>
                            </td>

                            {{-- STATUS --}}
                            <td>

                                @if($isActive)

                                    <span class="pricing-badge badge-active">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Active
                                    </span>

                                @elseif($isExpired)

                                    <span class="pricing-badge badge-expired">
                                        <i class="fas fa-clock mr-1"></i>
                                        Expired
                                    </span>

                                @else

                                    <span class="pricing-badge badge-inactive">
                                        <i class="fas fa-times-circle mr-1"></i>
                                        Inactive
                                    </span>

                                @endif

                            </td>

                            {{-- ACTIONS --}}
                            <td>

                                <div class="d-flex align-items-center">

                                    <a href="{{ route('customers.pricing.edit', [$customer->id, $price->id]) }}"
                                       class="btn btn-sm action-btn action-edit mr-2">
                                        <i class="fas fa-edit"></i>
                                        Edit
                                    </a>

                                    <form action="{{ route('customers.pricing.destroy', [$customer->id, $price->id]) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this special price?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger action-btn action-delete">
                                            <i class="fas fa-trash"></i>
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">

                                <div class="empty-state">

                                    <div class="empty-icon">
                                        <i class="fas fa-tags"></i>
                                    </div>

                                    <h5>
                                        No Special Product Prices
                                    </h5>

                                    <p class="mb-3">
                                        Add a special product price for this customer.
                                    </p>

                                    <a href="{{ route('customers.pricing.create', $customer->id) }}"
                                       class="btn btn-studio">
                                        <i class="fas fa-plus mr-1"></i>
                                        Add Product Price
                                    </a>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $prices->links() }}
            </div>

        </div>

    </div>

</div>

@endsection