@extends(!empty($isPdf)
    ? 'layouts.quotation-pdf'
    : (!empty($isPublicShare) ? 'layouts.public' : 'layouts.app'))

@section('title', 'Quotation Details')
@section('page_title', 'Quotation Details')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | Quotation Share Configuration
    |--------------------------------------------------------------------------
    */

    $isPublicShare = $isPublicShare ?? false;
    $isPdf = $isPdf ?? false;

    $customerName = $quotation->customer?->name ?? 'Customer';

    $customerPhone = preg_replace(
        '/\D+/',
        '',
        (string) ($quotation->customer?->phone ?? '')
    );

    // Add India country code for 10-digit mobile numbers
    if (strlen($customerPhone) === 10) {
        $customerPhone = '91' . $customerPhone;
    } elseif (
        strlen($customerPhone) === 11 &&
        str_starts_with($customerPhone, '0')
    ) {
        $customerPhone = '91' . substr($customerPhone, 1);
    }

    $quotationShareUrl = $quotationUrl ?? '';

    $whatsappMessage = "Dear {$customerName},\n\n"
        . "Greetings from ZapPaintPro!\n\n"
        . "Please find your quotation attached.\n\n"
        . "Quotation No: {$quotation->quotation_number}\n"
        . "Quotation Date: " . ($quotation->quotation_date?->format('d-m-Y') ?? '-') . "\n"
        . "Valid Until: " . ($quotation->valid_until?->format('d-m-Y') ?? '-') . "\n"
        . "Grand Total: Rs. " . number_format((float) $quotation->grand_total, 2) . "\n\n"
        . ($quotationShareUrl
            ? "View Online:\n{$quotationShareUrl}\n\n"
            : '')
        . "Thank you for choosing ZapPaintPro!";
@endphp

<style>
    :root {
        --qs-ink: #13112b;
        --qs-muted: #5c647d;
        --qs-cyan: #06b6d4;
        --qs-violet: #7c3aed;
        --qs-magenta: #ec4899;
        --qs-emerald: #10b981;
        --qs-cobalt: #2563eb;
    }

    body {
        background: #eef2ff;
    }

    .quotation-page {
        padding: 20px 15px 35px;
        color: var(--qs-ink);
        font-family: 'DM Sans', 'Inter', sans-serif;
    }

    .quotation-actions {
        max-width: 900px;
        margin: 0 auto 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .quotation-actions .btn {
        border-radius: 12px;
        padding: 9px 17px;
        font-size: 12.5px;
        font-weight: 800;
        transition: all 0.22s ease;
    }

    .btn-quotation {
        background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.28);
        box-shadow:
            0 10px 20px -6px rgba(37, 99, 235, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
            inset 0 -2px 4px rgba(30, 27, 75, 0.25);
    }

    .btn-quotation:hover {
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow:
            0 14px 26px -6px rgba(124, 58, 237, 0.62),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .btn-whatsapp {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.28);
        box-shadow:
            0 10px 20px -6px rgba(16, 185, 129, 0.45),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
    }

    .btn-whatsapp:hover {
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow:
            0 14px 24px -6px rgba(16, 185, 129, 0.58),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    }

    .btn-back {
        background: linear-gradient(145deg, #ffffff, #f8faff);
        border: 1px solid #dde4ff;
        color: var(--qs-ink);
        box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
    }

    .btn-back:hover {
        background: #eef2ff;
        color: var(--qs-violet);
        border-color: #c7d2fe;
        transform: translateY(-2px);
    }

    .quotation-paper {
        width: 100%;
        max-width: 900px;
        min-height: 1050px;
        margin: 0 auto;
        padding: 42px 48px;
        background: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.95);
        border-radius: 22px;
        box-shadow:
            0 22px 48px -14px rgba(30, 27, 75, 0.16),
            inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        position: relative;
    }

    .document-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        padding-bottom: 22px;
        border-bottom: 3px solid var(--qs-violet);
    }

    .brand-area {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .brand-logo {
        width: 56px;
        height: 56px;
        border-radius: 17px;
        background: linear-gradient(145deg, #06b6d4, #7c3aed);
        border: 1px solid rgba(255, 255, 255, 0.45);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        box-shadow:
            0 12px 22px -6px rgba(124, 58, 237, 0.50),
            inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    }

    .brand-name {
        font-family: 'Manrope', sans-serif;
        font-size: 25px;
        font-weight: 800;
        color: var(--qs-ink);
        letter-spacing: -0.5px;
        line-height: 1.2;
    }

    .brand-tagline {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        color: var(--qs-muted);
        margin-top: 4px;
    }

    .document-title {
        text-align: right;
    }

    .document-title h1 {
        background: linear-gradient(135deg, #13112b, #7c3aed);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-family: 'Manrope', sans-serif;
        font-size: 29px;
        font-weight: 800;
        letter-spacing: 1.8px;
        margin: 0;
    }

    .document-title .document-number {
        color: var(--qs-violet);
        font-size: 12px;
        font-weight: 800;
        margin-top: 7px;
    }

    .document-title .document-label {
        color: var(--qs-muted);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.2px;
        margin-top: 3px;
    }

    .shop-details {
        padding: 11px 0 17px;
        border-bottom: 1px solid #e0e7ff;
        font-size: 11px;
        color: var(--qs-muted);
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 7px;
    }

    .shop-details strong {
        color: var(--qs-ink);
    }

    .details-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
        margin: 25px 0;
    }

    .detail-heading {
        color: var(--qs-violet);
        font-size: 10px;
        font-weight: 900;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        padding-bottom: 9px;
        border-bottom: 1px solid #e0e7ff;
        margin-bottom: 12px;
    }

    .customer-name {
        color: var(--qs-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .detail-text {
        color: var(--qs-muted);
        font-size: 12px;
        line-height: 1.8;
    }

    .quotation-meta {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px 15px;
    }

    .meta-item {
        padding: 9px 12px;
        background: #f8faff;
        border: 1px solid #e0e7ff;
        border-left: 3.5px solid var(--qs-violet);
        border-radius: 10px;
    }

    .meta-label {
        color: var(--qs-muted);
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        margin-bottom: 4px;
    }

    .meta-value {
        color: var(--qs-ink);
        font-size: 12px;
        font-weight: 800;
    }

    .status-label {
        display: inline-block;
        padding: 4px 10px;
        background: #eef2ff;
        color: var(--qs-muted);
        border-radius: 20px;
        font-size: 9.5px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .status-label.sent {
        background: #e0f2fe;
        color: #0369a1;
    }

    .status-label.accepted {
        background: #d1fae5;
        color: #047857;
    }

    .status-label.expired {
        background: #fce7f3;
        color: #be185d;
    }

    .items-heading {
        color: var(--qs-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 13px;
        font-weight: 800;
        margin: 25px 0 10px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .quotation-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 0;
    }

    .quotation-table thead th {
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 100%);
        color: #ffffff;
        font-size: 10px;
        font-weight: 800;
        padding: 12px 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: 1px solid #1e1b4b;
        white-space: nowrap;
    }

    .quotation-table tbody td {
        border: 1px solid #e0e7ff;
        padding: 12px 8px;
        font-size: 11.5px;
        color: var(--qs-muted);
        vertical-align: middle;
    }

    .quotation-table tbody tr:nth-child(even) {
        background: #f8faff;
    }

    .product-name {
        font-size: 11.5px;
        font-weight: 800;
        color: var(--qs-ink);
    }

    .text-right {
        text-align: right;
    }

    .text-center {
        text-align: center;
    }

    .bottom-grid {
        display: grid;
        grid-template-columns: 1fr 315px;
        gap: 25px;
        margin-top: 25px;
        align-items: start;
    }

    .terms-heading {
        color: var(--qs-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 9px;
    }

    .terms-content {
        color: var(--qs-muted);
        font-size: 10.5px;
        line-height: 1.8;
        white-space: pre-line;
    }

    .notes-area {
        margin-top: 20px;
    }

    .summary-box {
        border: 1px solid #dde4ff;
        border-radius: 16px;
        padding: 16px;
        background: linear-gradient(145deg, #ffffff 0%, #f5f7ff 100%);
        box-shadow: 0 10px 24px -10px rgba(30, 27, 75, 0.12);
    }

    .summary-heading {
        color: var(--qs-ink);
        font-family: 'Manrope', sans-serif;
        font-size: 12px;
        font-weight: 800;
        padding-bottom: 10px;
        margin-bottom: 5px;
        border-bottom: 1px solid #e0e7ff;
        text-transform: uppercase;
    }

    .summary-line {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding: 7px 0;
        font-size: 11.5px;
        color: var(--qs-muted);
    }

    .summary-line strong {
        color: var(--qs-ink);
        font-weight: 800;
        white-space: nowrap;
    }

    .summary-grand {
        margin-top: 10px;
        padding: 13px 14px;
        background: linear-gradient(135deg, #13112b 0%, #1e1b4b 60%, #241f5e 100%);
        color: #ffffff;
        border-radius: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        font-size: 12px;
        font-weight: 800;
        box-shadow: 0 10px 20px -8px rgba(19, 17, 43, 0.35);
    }

    .summary-grand strong {
        color: #67e8f9;
        font-family: 'Manrope', sans-serif;
        font-size: 17px;
        white-space: nowrap;
    }

    .amount-note {
        margin-top: 20px;
        padding: 11px 14px;
        background: #f8faff;
        border: 1px solid #e0e7ff;
        border-left: 3.5px solid var(--qs-cyan);
        border-radius: 10px;
        color: var(--qs-muted);
        font-size: 10.5px;
        line-height: 1.65;
    }

    .amount-note strong {
        color: var(--qs-ink);
    }

    .signature-area {
        display: flex;
        justify-content: flex-end;
        margin-top: 55px;
    }

    .signature-box {
        width: 195px;
        text-align: center;
        color: var(--qs-muted);
        font-size: 10.5px;
        font-weight: 700;
    }

    .signature-line {
        border-top: 1px solid #cbd5e1;
        margin-bottom: 8px;
    }

    .document-footer {
        margin-top: 30px;
        padding-top: 12px;
        border-top: 1px solid #e0e7ff;
        text-align: center;
        color: var(--qs-muted);
        font-size: 9.5px;
        line-height: 1.7;
    }

    .document-footer strong {
        color: var(--qs-ink);
    }

    @media(max-width:767px) {
        .quotation-page {
            padding: 12px 8px 25px;
        }

        .quotation-actions {
            align-items: stretch;
        }

        .quotation-actions > div {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
        }

        .quotation-actions .btn {
            font-size: 12px;
            padding: 8px 11px;
        }

        .quotation-paper {
            padding: 20px 14px;
            min-height: auto;
            border-radius: 16px;
        }

        .document-header {
            flex-direction: column;
        }

        .document-title {
            text-align: left;
        }

        .details-grid,
        .bottom-grid {
            grid-template-columns: 1fr;
        }

        .quotation-meta {
            grid-template-columns: 1fr 1fr;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .quotation-table {
            min-width: 650px;
        }

        .brand-name {
            font-size: 21px;
        }

        .document-title h1 {
            font-size: 25px;
        }
    }

    @page {
        size: A4 portrait;
        margin: 10mm;
    }

    @media print {
        html, body {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #fff !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .main-sidebar,
        .main-header,
        .main-footer,
        .content-header,
        .control-sidebar,
        .no-print,
        .navbar,
        .sidebar {
            display: none !important;
        }

        .content-wrapper,
        .wrapper,
        .content,
        .container-fluid {
            width: 100% !important;
            min-height: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #fff !important;
            box-shadow: none !important;
        }

        .quotation-page {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .quotation-paper {
            width: 100% !important;
            max-width: none !important;
            min-height: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            border-radius: 0 !important;
            box-shadow: none !important;
        }

        .document-header {
            padding-bottom: 15px !important;
        }

        .brand-logo {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .details-grid {
            margin: 18px 0 !important;
        }

        .quotation-table thead {
            display: table-header-group !important;
        }

        .quotation-table tr {
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }

        .quotation-table thead th {
            background: #13112b !important;
            color: #fff !important;
        }

        .quotation-table tbody tr:nth-child(even) {
            background: #f8faff !important;
        }

        .summary-grand {
            background: #13112b !important;
            color: #fff !important;
        }

        .summary-grand strong {
            color: #fff !important;
        }

        .bottom-grid {
            grid-template-columns: 1fr 290px !important;
            gap: 18px !important;
        }

        .quotation-table,
        .summary-box,
        .terms-area,
        .signature-area {
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }

        a {
            color: inherit !important;
            text-decoration: none !important;
        }
    }
</style>

<div class="quotation-page">

    {{-- Screen Actions --}}
    @if(!$isPdf)
    <div class="quotation-actions no-print">

        @if(!$isPublicShare)
            <a href="{{ route('quotations.index') }}" class="btn btn-back">
                <i class="fas fa-arrow-left mr-1"></i>
                Back to Quotations
            </a>
        @else
            <div class="btn btn-back" style="cursor:default;">
                <i class="fas fa-file-invoice mr-1"></i>
                Customer Quotation
            </div>
        @endif

        <div>

            {{-- Internal User Actions --}}
            @if(!$isPublicShare)

                @if($quotation->status !== 'accepted' && !$quotation->pos_bill_id)
                    <a href="{{ route('quotations.edit', $quotation->id) }}"
                       class="btn btn-back mr-1">
                        <i class="fas fa-edit mr-1"></i>
                        Edit
                    </a>
                @endif

                @if($customerPhone)
                    <button type="button"
                            id="shareQuotationWhatsapp"
                            class="btn btn-whatsapp mr-1"
                            data-pdf-url="{{ route('quotations.whatsapp-pdf', $quotation->id) }}"
                            data-message="{{ $whatsappMessage }}"
                            data-phone="{{ $customerPhone }}"
                            data-file-name="{{ 'Quotation-' . $quotation->quotation_number . '.pdf' }}">
                        <i class="fab fa-whatsapp mr-1"></i>
                        Send WhatsApp
                    </button>
                @else
                    <button type="button"
                            class="btn btn-secondary mr-1"
                            disabled
                            title="Customer mobile number is not available">
                        <i class="fab fa-whatsapp mr-1"></i>
                        No Mobile Number
                    </button>
                @endif

            @endif

            {{-- Print Available for Both Internal and Public View --}}
            <button type="button"
                    onclick="window.print()"
                    class="btn btn-quotation">
                <i class="fas fa-print mr-1"></i>
                Print Quotation
            </button>

        </div>
    </div>
    @endif

    {{-- Quotation Paper --}}
    <div class="quotation-paper">

        {{-- Document Header --}}
        <div class="document-header">

            <div class="brand-area">
                <div class="brand-logo">
                    <i class="fas fa-paint-roller"></i>
                </div>

                <div>
                    <div class="brand-name">ZapPaintPro</div>
                    <div class="brand-tagline">
                        PAINTS · COLOURS · FINISHES
                    </div>
                </div>
            </div>

            <div class="document-title">
                <h1>QUOTATION</h1>

                <div class="document-number">
                    {{ $quotation->quotation_number }}
                </div>

                <div class="document-label">
                    PRICE ESTIMATE
                </div>
            </div>

        </div>

        {{-- Shop Details --}}
        <div class="shop-details">
            <div>
                <strong>Paint Shop Management</strong>
            </div>

            <div>
                <i class="fas fa-calendar-alt mr-1"></i>
                Generated: {{ now()->format('d M Y') }}
            </div>
        </div>

        {{-- Customer and Quotation Details --}}
        <div class="details-grid">

            <div>
                <div class="detail-heading">
                    <i class="fas fa-user mr-1"></i>
                    Quotation Prepared For
                </div>

                <div class="customer-name">
                    {{ $quotation->customer?->name ?? 'Walk-in Customer' }}
                </div>

                <div class="detail-text">

                    @if($quotation->customer?->phone)
                        <div>
                            <i class="fas fa-phone mr-1"></i>
                            {{ $quotation->customer->phone }}
                        </div>
                    @endif

                    @if($quotation->customer?->email)
                        <div>
                            <i class="fas fa-envelope mr-1"></i>
                            {{ $quotation->customer->email }}
                        </div>
                    @endif

                    @if($quotation->customer?->address)
                        <div>
                            <i class="fas fa-map-marker-alt mr-1"></i>
                            {{ $quotation->customer->address }}
                        </div>
                    @endif

                    @if(!$quotation->customer)
                        <div>Customer details not provided.</div>
                    @endif

                </div>
            </div>

            <div>
                <div class="detail-heading">
                    <i class="fas fa-file-invoice mr-1"></i>
                    Quotation Details
                </div>

                <div class="quotation-meta">

                    <div class="meta-item">
                        <div class="meta-label">Quotation Number</div>
                        <div class="meta-value">
                            {{ $quotation->quotation_number }}
                        </div>
                    </div>

                    <div class="meta-item">
                        <div class="meta-label">Quotation Date</div>
                        <div class="meta-value">
                            {{ $quotation->quotation_date?->format('d M Y') ?? '-' }}
                        </div>
                    </div>

                    <div class="meta-item">
                        <div class="meta-label">Valid Until</div>
                        <div class="meta-value">
                            {{ $quotation->valid_until?->format('d M Y') ?? '-' }}
                        </div>
                    </div>

                    <div class="meta-item">
                        <div class="meta-label">Status</div>
                        <div class="meta-value">
                            <span class="status-label {{ $quotation->status }}">
                                {{ ucfirst($quotation->status) }}
                            </span>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        {{-- Product Details --}}
        <div class="items-heading">
            <i class="fas fa-shopping-basket mr-1"></i>
            Product &amp; Price Details
        </div>

        <div class="table-responsive">
            <table class="quotation-table">

                <thead>
                    <tr>
                        <th width="35">#</th>
                        <th>Product Description</th>
                        <th>SKU</th>
                        <th class="text-right">Qty</th>
                        <th>Unit</th>
                        <th class="text-right">Rate (₹)</th>
                        <th class="text-right">Discount (₹)</th>
                        <th class="text-right">GST</th>
                        <th class="text-right">Total (₹)</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($quotation->items as $item)

                        <tr>
                            <td class="text-center">
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                <div class="product-name">
                                    {{ $item->product_name }}
                                </div>
                            </td>

                            <td>{{ $item->sku ?? '-' }}</td>

                            <td class="text-right">
                                {{ number_format((float)$item->quantity, 3) }}
                            </td>

                            <td>{{ $item->unit ?? '-' }}</td>

                            <td class="text-right">
                                {{ number_format((float)$item->rate, 2) }}
                            </td>

                            <td class="text-right">
                                {{ number_format((float)$item->discount_amount, 2) }}
                            </td>

                            <td class="text-right">
                                {{ number_format((float)$item->gst_rate, 2) }}%
                            </td>

                            <td class="text-right">
                                <strong>
                                    {{ number_format((float)$item->total_amount, 2) }}
                                </strong>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="text-center">
                                No quotation items found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        {{-- Terms and Price Summary --}}
        <div class="bottom-grid">

            <div class="terms-area">

                @if($quotation->terms_conditions)
                    <div>
                        <div class="terms-heading">
                            <i class="fas fa-file-alt mr-1"></i>
                            Terms &amp; Conditions
                        </div>

                        <div class="terms-content">{{ $quotation->terms_conditions }}</div>
                    </div>
                @endif

                @if($quotation->notes)
                    <div class="notes-area">
                        <div class="terms-heading">
                            <i class="fas fa-sticky-note mr-1"></i>
                            Additional Notes
                        </div>

                        <div class="terms-content">{{ $quotation->notes }}</div>
                    </div>
                @endif

                <div class="amount-note">
                    <strong>Note:</strong>
                    This quotation is valid until the date mentioned above.
                    Final order will be confirmed after customer approval.
                </div>

            </div>

            {{-- Price Summary --}}
            <div class="summary-box">

                <div class="summary-heading">
                    <i class="fas fa-calculator mr-1"></i>
                    Price Summary
                </div>

                <div class="summary-line">
                    <span>Subtotal</span>
                    <strong>
                        ₹{{ number_format((float)$quotation->subtotal, 2) }}
                    </strong>
                </div>

                <div class="summary-line">
                    <span>Bill Discount</span>
                    <strong>
                        ₹{{ number_format((float)$quotation->discount_amount, 2) }}
                    </strong>
                </div>

                <div class="summary-line">
                    <span>Taxable Amount</span>
                    <strong>
                        ₹{{ number_format((float)$quotation->taxable_amount, 2) }}
                    </strong>
                </div>

                @if((float)$quotation->cgst_amount > 0)
                    <div class="summary-line">
                        <span>CGST</span>
                        <strong>
                            ₹{{ number_format((float)$quotation->cgst_amount, 2) }}
                        </strong>
                    </div>
                @endif

                @if((float)$quotation->sgst_amount > 0)
                    <div class="summary-line">
                        <span>SGST</span>
                        <strong>
                            ₹{{ number_format((float)$quotation->sgst_amount, 2) }}
                        </strong>
                    </div>
                @endif

                @if((float)$quotation->igst_amount > 0)
                    <div class="summary-line">
                        <span>IGST</span>
                        <strong>
                            ₹{{ number_format((float)$quotation->igst_amount, 2) }}
                        </strong>
                    </div>
                @endif

                <div class="summary-grand">
                    <span>GRAND TOTAL</span>
                    <strong>
                        ₹{{ number_format((float)$quotation->grand_total, 2) }}
                    </strong>
                </div>

            </div>

        </div>

        {{-- Authorized Signature --}}
        <div class="signature-area">
            <div class="signature-box">
                <div class="signature-line"></div>

                Authorized Signature

                <div style="font-size:9px;color:#91a0ae;margin-top:4px;">
                    For ZapPaintPro
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="document-footer">
            <strong>Thank You for Your Business!</strong>
            <br>
            This is a computer-generated quotation.
            Please contact the shop for any clarification.
        </div>

    </div>
</div>

@if(!$isPdf && !$isPublicShare)
<script>
document.addEventListener('DOMContentLoaded', function () {

    const shareButton = document.getElementById('shareQuotationWhatsapp');

    if (!shareButton) {
        return;
    }

    const pdfUrl = shareButton.dataset.pdfUrl;
    const message = shareButton.dataset.message;
    const customerPhone = shareButton.dataset.phone;
    const fileName = shareButton.dataset.fileName || 'Quotation.pdf';

    let quotationBlob = null;
    let pdfReady = false;
    let pdfError = false;

    const originalButtonHtml = shareButton.innerHTML;

    /*
    |--------------------------------------------------------------------------
    | Prepare PDF in Background
    |--------------------------------------------------------------------------
    */

    shareButton.disabled = true;

    shareButton.innerHTML =
        '<i class="fas fa-spinner fa-spin mr-1"></i> Preparing PDF...';

    fetch(pdfUrl, {
        method: 'GET',
        credentials: 'same-origin',
        headers: {
            'Accept': 'application/pdf'
        }
    })
    .then(function (response) {

        if (!response.ok) {
            throw new Error('Unable to generate quotation PDF.');
        }

        return response.blob();
    })
    .then(function (blob) {

        if (!blob.type.includes('pdf')) {
            throw new Error('Invalid PDF response.');
        }

        quotationBlob = blob;
        pdfReady = true;

        shareButton.disabled = false;
        shareButton.innerHTML = originalButtonHtml;

    })
    .catch(function (error) {

        console.error('Quotation PDF Error:', error);

        pdfError = true;
        shareButton.disabled = false;

        shareButton.innerHTML =
            '<i class="fas fa-exclamation-triangle mr-1"></i> Retry PDF';

    });

    /*
    |--------------------------------------------------------------------------
    | Open WhatsApp and Download PDF
    |--------------------------------------------------------------------------
    */

    shareButton.addEventListener('click', function () {

        if (pdfError || !pdfReady || !quotationBlob) {

            alert(
                'Quotation PDF is not ready. Please refresh the page and try again.'
            );

            return;
        }

        /*
         * wa.me attempts to open the WhatsApp app when available.
         * Otherwise, it redirects to WhatsApp Web.
         */
        const whatsappUrl =
            'https://wa.me/' +
            encodeURIComponent(customerPhone) +
            '?text=' +
            encodeURIComponent(message);

        /*
         * Open WhatsApp directly from the click event.
         * This avoids the Windows Share popup.
         */
        const whatsappWindow = window.open(
            whatsappUrl,
            '_blank'
        );

        /*
         * Download the quotation PDF.
         */
        const downloadUrl = URL.createObjectURL(quotationBlob);

        const downloadLink = document.createElement('a');

        downloadLink.href = downloadUrl;
        downloadLink.download = fileName;

        document.body.appendChild(downloadLink);

        downloadLink.click();

        downloadLink.remove();

        setTimeout(function () {
            URL.revokeObjectURL(downloadUrl);
        }, 10000);

        /*
         * Inform the user if the browser blocks the WhatsApp popup.
         */
        if (!whatsappWindow) {

            alert(
                'Quotation PDF downloaded. Please allow popups for this website and click Send WhatsApp again.'
            );

            return;
        }

        /*
         * PDF is downloaded. User must attach it in WhatsApp.
         */
        alert(
            'Quotation PDF downloaded successfully. WhatsApp is opening. Please attach the downloaded PDF and send it to the customer.'
        );

    });

});
</script>
@endif

@endsection
