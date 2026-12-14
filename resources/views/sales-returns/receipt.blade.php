@php
    $return = $salesReturn;
    $shop = auth()->user()->shop ?? null;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Return Receipt - {{ $return->return_number }}</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --sr-ink: #13112b;
            --sr-muted: #5c647d;
            --sr-cyan: #06b6d4;
            --sr-violet: #7c3aed;
            --sr-magenta: #ec4899;
            --sr-emerald: #10b981;
            --sr-cobalt: #2563eb;
            --sr-border: #dde4ff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: #eef2ff;
            font-family: 'DM Sans', 'Manrope', Arial, sans-serif;
            color: var(--sr-ink);
            font-size: 12px;
            line-height: 1.4;
        }

        .action-buttons {
            max-width: 850px;
            margin: 18px auto 12px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-studio {
            background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.28);
            border-radius: 12px;
            padding: 8px 17px;
            font-weight: 800;
            box-shadow:
                0 10px 20px -6px rgba(37, 99, 235, 0.45),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
            transition: all 0.2s ease;
        }

        .btn-studio:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 14px 24px -6px rgba(124, 58, 237, 0.58);
        }

        .btn-outline-studio {
            background: linear-gradient(145deg, #ffffff, #f8faff);
            color: var(--sr-ink);
            border: 1px solid var(--sr-border);
            border-radius: 12px;
            padding: 8px 17px;
            font-weight: 800;
            box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.10);
            transition: all 0.2s ease;
        }

        .btn-outline-studio:hover {
            background: #f5f7ff;
            color: var(--sr-violet);
            border-color: #c7d2fe;
        }

        .receipt-wrapper {
            width: 210mm;
            min-height: 297mm;
            margin: 15px auto 30px;
            padding: 12mm;
            background: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.92);
            border-radius: 24px;
            box-shadow:
                0 20px 38px -12px rgba(30, 27, 75, 0.16),
                inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
        }

        .receipt-header {
            position: relative;
            overflow: hidden;
            padding: 18px 20px;
            margin-bottom: 16px;
            border-radius: 18px;
            color: #ffffff;
            background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
            border: 1px solid rgba(255, 255, 255, 0.14);
            box-shadow: 0 14px 28px -10px rgba(19, 17, 43, 0.28);
        }

        .receipt-header > * {
            position: relative;
            z-index: 2;
        }

        .shop-name {
            font-family: 'Manrope', sans-serif;
            color: #ffffff;
            font-size: 21px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 6px;
        }

        .shop-meta {
            color: #cbd5e1;
            font-size: 10px;
            line-height: 1.55;
        }

        .receipt-title {
            font-family: 'Manrope', sans-serif;
            color: #e0f7fa;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .receipt-subtitle {
            color: #cbd5e1;
            font-size: 10px;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            margin-top: 7px;
            border-radius: 30px;
            background: #d1fae5;
            color: #047857;
            border: 1px solid #a7f3d0;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 0.6px;
        }

        .details-section {
            margin-bottom: 14px;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .section-heading {
            font-family: 'Manrope', sans-serif;
            color: var(--sr-ink);
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.65px;
            text-transform: uppercase;
            padding-bottom: 6px;
            margin-bottom: 9px;
            border-bottom: 1px solid var(--sr-border);
        }

        .section-heading i {
            color: var(--sr-violet);
            margin-right: 5px;
        }

        .detail-box {
            height: 100%;
            padding: 12px 14px;
            background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
            border: 1px solid rgba(255, 255, 255, 0.92);
            border-radius: 16px;
            box-shadow:
                0 10px 22px -10px rgba(30, 27, 75, 0.12),
                inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
        }

        .details-section > div:nth-child(even) .detail-box {
            background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
        }

        .detail-row {
            margin-bottom: 8px;
        }

        .detail-row:last-child {
            margin-bottom: 0;
        }

        .detail-label {
            color: var(--sr-muted);
            font-size: 9px;
            font-weight: 800;
            margin-bottom: 2px;
            text-transform: uppercase;
            letter-spacing: 0.45px;
        }

        .detail-value {
            color: var(--sr-ink);
            font-size: 11px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .table {
            width: 100%;
            margin-bottom: 0;
            color: var(--sr-ink);
            font-size: 10px;
            vertical-align: middle;
            border-color: var(--sr-border);
        }

        .table thead th {
            background: #f5f7ff;
            color: var(--sr-muted);
            font-size: 9px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
            border-color: var(--sr-border);
            padding: 7px 6px;
        }

        .table td {
            padding: 6.5px 6px;
            color: var(--sr-muted);
            border-color: #eef2ff;
        }

        .table tbody tr:nth-child(even) {
            background: #f8faff;
        }

        .product-name {
            font-weight: 800;
            color: var(--sr-ink);
        }

        .amount {
            white-space: nowrap;
            font-weight: 800;
            color: var(--sr-ink);
        }

        .reason-box {
            padding: 10px 13px;
            background: #f8faff;
            border: 1px solid var(--sr-border);
            border-left: 4px solid var(--sr-violet);
            border-radius: 12px;
            color: var(--sr-ink);
            font-size: 10.5px;
            font-weight: 500;
        }

        .bottom-section {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-top: 13px;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .payment-section {
            flex: 1;
            min-width: 0;
        }

        .total-section {
            width: 268px;
            flex-shrink: 0;
            padding: 14px 15px;
            background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
            border: 1px solid rgba(255, 255, 255, 0.92);
            border-radius: 18px;
            box-shadow:
                0 12px 24px -10px rgba(30, 27, 75, 0.14),
                inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-bottom: 7px;
            color: var(--sr-muted);
            font-size: 10px;
            font-weight: 600;
        }

        .total-row strong {
            color: var(--sr-ink);
            font-weight: 800;
            white-space: nowrap;
        }

        .total-divider {
            border: 0;
            border-top: 1px dashed #c7d2fe;
            margin: 8px 0;
        }

        .grand-total-row {
            padding: 8px 0;
            border-top: 1px solid #c7d2fe;
            border-bottom: 1px solid #c7d2fe;
        }

        .grand-total-label {
            font-family: 'Manrope', sans-serif;
            color: var(--sr-ink);
            font-size: 11px;
            font-weight: 800;
        }

        .grand-total {
            font-family: 'Manrope', sans-serif;
            color: var(--sr-violet);
            font-size: 18px;
            font-weight: 800;
            white-space: nowrap;
        }

        .refund-value {
            color: #047857 !important;
        }

        .footer-note {
            margin-top: 16px;
            padding-top: 11px;
            border-top: 1px dashed var(--sr-border);
            text-align: center;
            color: var(--sr-muted);
            font-size: 9px;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .footer-note .thank-you {
            font-family: 'Manrope', sans-serif;
            color: var(--sr-ink);
            font-size: 11px;
            font-weight: 800;
        }

        .empty-cell {
            color: var(--sr-muted);
            text-align: center;
            padding: 12px !important;
        }

        @page {
            size: A4 portrait;
            margin: 8mm;
        }

        @media print {
            html, body {
                width: 194mm;
                height: auto;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
                font-size: 9px;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .action-buttons {
                display: none !important;
            }

            .receipt-wrapper {
                width: 194mm !important;
                min-height: 0 !important;
                margin: 0 !important;
                padding: 3mm !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                page-break-after: avoid !important;
                break-after: avoid !important;
            }

            .receipt-header {
                padding: 10px 12px;
                margin-bottom: 9px;
                border-radius: 10px;
            }

            .shop-name {
                font-size: 18px;
            }

            .receipt-title {
                font-size: 18px;
            }

            .shop-meta {
                font-size: 9px;
            }

            .details-section {
                margin-bottom: 9px;
            }

            .section-heading {
                margin-bottom: 6px;
                padding-bottom: 4px;
                font-size: 9px;
            }

            .detail-box {
                padding: 7px 9px;
                border-radius: 10px;
            }

            .detail-row {
                margin-bottom: 5px;
            }

            .detail-label {
                font-size: 8px;
            }

            .detail-value {
                font-size: 9px;
            }

            .table {
                font-size: 8px;
            }

            .table thead th {
                font-size: 8px;
                padding: 5px 4px;
            }

            .table td {
                padding: 4px;
            }

            .reason-box {
                padding: 6px 9px;
                font-size: 9px;
            }

            .bottom-section {
                gap: 9px;
                margin-top: 9px;
            }

            .total-section {
                width: 245px;
                padding: 9px 11px;
                border-radius: 12px;
            }

            .total-row {
                margin-bottom: 5px;
                font-size: 9px;
            }

            .grand-total {
                font-size: 16px;
            }

            .footer-note {
                margin-top: 10px;
                padding-top: 7px;
                font-size: 8px;
            }

            .footer-note .thank-you {
                font-size: 9px;
            }

            thead {
                display: table-header-group;
            }

            tr, .detail-box, .total-section {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
        }

        @media screen and (max-width: 700px) {
            .receipt-wrapper {
                width: 100%;
                min-height: 0;
                margin: 8px auto;
                padding: 15px;
                border-radius: 0;
            }

            .action-buttons {
                margin: 10px;
            }

            .bottom-section {
                flex-direction: column;
            }

            .total-section {
                width: 100%;
            }

            .receipt-title {
                font-size: 17px;
            }

            .shop-name {
                font-size: 18px;
            }
        }
    </style>
</head>

<body>

<div class="action-buttons">
    <a href="{{ route('sales-returns.show', $return->id) }}"
       class="btn btn-outline-studio btn-sm">
        <i class="fas fa-arrow-left mr-1"></i> Back
    </a>

    <button onclick="window.print()" class="btn btn-studio btn-sm">
        <i class="fas fa-print mr-1"></i> Print Receipt
    </button>
</div>

<div class="receipt-wrapper">

    {{-- HEADER --}}
    <div class="receipt-header row align-items-center">
        <div class="col-7">
            <div class="shop-name">
                {{ $shop->shop_name ?? config('app.name') }}
            </div>

            @if($shop)
                <div class="shop-meta">
                    @if(!empty($shop->address))
                        <div><i class="fas fa-location-dot mr-1"></i>{{ $shop->address }}</div>
                    @endif

                    @if(!empty($shop->phone))
                        <div><i class="fas fa-phone mr-1"></i>Phone: {{ $shop->phone }}</div>
                    @endif

                    @if(!empty($shop->gst_number))
                        <div><i class="fas fa-file-invoice mr-1"></i>GSTIN: {{ $shop->gst_number }}</div>
                    @endif
                </div>
            @endif
        </div>

        <div class="col-5 text-end">
            <div class="receipt-title">SALES RETURN</div>
            <div class="receipt-subtitle">Return Receipt</div>

            <span class="status-badge">
                {{ strtoupper($return->status) }}
            </span>
        </div>
    </div>

    {{-- RETURN AND INVOICE DETAILS --}}
    <div class="row details-section">
        <div class="col-6">
            <div class="detail-box">
                <div class="section-heading">
                    <i class="fas fa-rotate-left"></i> Return Details
                </div>

                <div class="detail-row">
                    <div class="detail-label">Return Number</div>
                    <div class="detail-value">{{ $return->return_number }}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Return Date</div>
                    <div class="detail-value">
                        {{ $return->return_date
                            ? \Carbon\Carbon::parse($return->return_date)->format('d M Y')
                            : '-' }}
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Return Type</div>
                    <div class="detail-value">
                        {{ ucfirst($return->return_type) }} Return
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6">
            <div class="detail-box">
                <div class="section-heading">
                    <i class="fas fa-file-invoice"></i> Original Invoice
                </div>

                <div class="detail-row">
                    <div class="detail-label">Invoice Number</div>
                    <div class="detail-value">
                        {{ $return->bill->invoice_number ?? '-' }}
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Customer Name</div>
                    <div class="detail-value">
                        {{ $return->customer->name ?? 'Walk-in Customer' }}
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Customer Phone</div>
                    <div class="detail-value">
                        {{ $return->customer->phone ?? '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- PRODUCTS --}}
    <div class="details-section">
        <div class="section-heading">
            <i class="fas fa-box-open"></i> Returned Products
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th width="27%">Product</th>
                    <th width="16%">Variant</th>
                    <th class="text-end">Qty</th>
                    <th class="text-end">Rate</th>
                    <th class="text-end">GST</th>
                    <th class="text-end">Amount</th>
                </tr>
            </thead>

            <tbody>
                @forelse($return->items as $index => $item)
                    @php
                        $taxAmount =
                            (float) $item->cgst_amount +
                            (float) $item->sgst_amount +
                            (float) $item->igst_amount;
                    @endphp

                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            <span class="product-name">{{ $item->product_name }}</span>
                        </td>

                        <td>{{ $item->variant_name ?: '-' }}</td>

                        <td class="text-end">
                            {{ number_format((float)$item->return_quantity, 3) }}
                        </td>

                        <td class="text-end amount">
                            ₹{{ number_format((float)$item->unit_price, 2) }}
                        </td>

                        <td class="text-end amount">
                            ₹{{ number_format($taxAmount, 2) }}
                        </td>

                        <td class="text-end amount">
                            ₹{{ number_format((float)$item->total_amount, 2) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-cell">
                            No return items found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- RETURN REASON --}}
    <div class="details-section">
        <div class="section-heading">
            <i class="fas fa-comment-dots"></i> Return Reason
        </div>

        <div class="reason-box">
            {{ $return->return_reason ?: '-' }}
        </div>
    </div>

    {{-- TOTALS AND PAYMENT DETAILS --}}
    <div class="bottom-section">

        {{-- PAYMENT DETAILS --}}
        <div class="payment-section">
            <div class="section-heading">
                <i class="fas fa-money-bill-transfer"></i> Refund / Adjustment Details
            </div>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Payment Type</th>
                        <th>Transaction Reference</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($return->payments as $payment)
                        <tr>
                            <td>
                                {{ ucwords(str_replace('_', ' ', $payment->payment_type)) }}
                            </td>

                            <td>
                                {{ $payment->transaction_reference ?: '-' }}
                            </td>

                            <td class="text-end amount">
                                ₹{{ number_format((float)$payment->amount, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty-cell">
                                No payment records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- FINANCIAL SUMMARY --}}
        <div class="total-section">
            <div class="section-heading">
                <i class="fas fa-calculator"></i> Financial Summary
            </div>

            <div class="total-row">
                <span>Subtotal</span>
                <strong>₹{{ number_format((float)$return->subtotal, 2) }}</strong>
            </div>

            <div class="total-row">
                <span>CGST</span>
                <strong>₹{{ number_format((float)$return->cgst_amount, 2) }}</strong>
            </div>

            <div class="total-row">
                <span>SGST</span>
                <strong>₹{{ number_format((float)$return->sgst_amount, 2) }}</strong>
            </div>

            <div class="total-row">
                <span>IGST</span>
                <strong>₹{{ number_format((float)$return->igst_amount, 2) }}</strong>
            </div>

            <hr class="total-divider">

            <div class="total-row grand-total-row">
                <span class="grand-total-label">Total Return</span>
                <span class="grand-total">
                    ₹{{ number_format((float)$return->total_amount, 2) }}
                </span>
            </div>

            <div class="total-row mt-2">
                <span>Refund Amount</span>
                <strong class="refund-value">
                    ₹{{ number_format((float)$return->refund_amount, 2) }}
                </strong>
            </div>

            <div class="total-row mb-0">
                <span>Adjusted Amount</span>
                <strong>
                    ₹{{ number_format((float)$return->adjusted_amount, 2) }}
                </strong>
            </div>
        </div>
    </div>

    {{-- FOOTER --}}
    <div class="footer-note">
        <div class="thank-you">Thank you for your business!</div>
        <div>This is a computer-generated sales return receipt.</div>
        <div>Generated on {{ now()->format('d M Y, h:i A') }}</div>
    </div>

</div>

</body>
</html>