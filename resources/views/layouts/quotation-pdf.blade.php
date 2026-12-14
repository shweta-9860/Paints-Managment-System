<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quotation {{ $quotation->quotation_number }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 10px;
            color: #13112b;
            background: #ffffff;
        }

        .pdf-header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2px solid #082F52;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }

        .brand-title {
            font-size: 18px;
            font-weight: bold;
            color: #082F52;
            margin: 0;
        }

        .brand-sub {
            font-size: 8px;
            letter-spacing: 1px;
            color: #5c647d;
            margin-top: 2px;
        }

        .doc-title {
            font-size: 20px;
            font-weight: bold;
            color: #082F52;
            text-align: right;
            margin: 0;
        }

        .doc-meta-right {
            text-align: right;
            font-size: 9px;
            color: #075B83;
            font-weight: bold;
            margin-top: 3px;
        }

        .shop-strip {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5px;
            color: #5c647d;
            border-bottom: 1px solid #dbe4ee;
            margin-bottom: 12px;
        }

        .shop-strip td {
            padding: 4px 0 6px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .info-table td {
            vertical-align: top;
            width: 50%;
            padding-right: 10px;
        }

        .info-table td:last-child {
            padding-right: 0;
            padding-left: 10px;
        }

        .section-title {
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            color: #075B83;
            border-bottom: 1px solid #dbe4ee;
            padding-bottom: 4px;
            margin-bottom: 6px;
        }

        .customer-name {
            font-size: 12px;
            font-weight: bold;
            color: #13112b;
            margin-bottom: 3px;
        }

        .meta-grid {
            width: 100%;
            border-collapse: collapse;
        }

        .meta-grid td {
            width: 50%;
            padding: 5px 7px !important;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
        }

        .meta-lbl {
            font-size: 7.5px;
            text-transform: uppercase;
            color: #64748b;
            font-weight: bold;
        }

        .meta-val {
            font-size: 9.5px;
            font-weight: bold;
            color: #13112b;
            margin-top: 2px;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
            margin-bottom: 14px;
        }

        .items-table th {
            background: #082F52;
            color: #ffffff;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            padding: 6px 5px;
            border: 1px solid #082F52;
            white-space: nowrap;
        }

        .items-table td {
            padding: 6px 5px;
            border: 1px solid #e2e8f0;
            font-size: 8.5px;
            color: #1e293b;
            vertical-align: middle;
        }

        .items-table tr:nth-child(even) td {
            background: #f8fafc;
        }

        .text-right { text-align: right; }
        .text-center { text-align: center; }

        .bottom-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        .bottom-table > tbody > tr > td {
            vertical-align: top;
        }

        .terms-col {
            width: 58%;
            padding-right: 12px;
        }

        .summary-col {
            width: 42%;
        }

        .summary-box {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
        }

        .summary-box th {
            background: #eef2ff;
            color: #13112b;
            font-size: 9px;
            text-align: left;
            padding: 6px 8px;
            border-bottom: 1px solid #cbd5e1;
        }

        .summary-box td {
            padding: 5px 8px;
            font-size: 9px;
            border-bottom: 1px solid #e2e8f0;
        }

        .grand-row td {
            background: #082F52 !important;
            color: #ffffff !important;
            font-size: 10.5px;
            font-weight: bold;
            padding: 7px 8px;
            border: none !important;
        }

        .note-box {
            margin-top: 8px;
            padding: 6px 8px;
            background: #f1f5f9;
            border-left: 3px solid #075B83;
            font-size: 8px;
            color: #475569;
        }

        .sig-table {
            width: 100%;
            margin-top: 26px;
        }

        .sig-line {
            width: 160px;
            border-top: 1px solid #64748b;
            margin-left: auto;
            padding-top: 4px;
            text-align: center;
            font-size: 8.5px;
            color: #475569;
        }

        .pdf-footer {
            margin-top: 14px;
            padding-top: 8px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 8px;
            color: #64748b;
        }
    </style>
</head>
<body>

    <table class="pdf-header-table">
        <tr>
            <td>
                <div class="brand-title">ZapPaintPro</div>
                <div class="brand-sub">PAINTS &middot; COLOURS &middot; FINISHES</div>
            </td>
            <td>
                <div class="doc-title">QUOTATION</div>
                <div class="doc-meta-right">{{ $quotation->quotation_number }}</div>
            </td>
        </tr>
    </table>

    <table class="shop-strip">
        <tr>
            <td><strong>Paint Shop Management</strong></td>
            <td class="text-right">Generated: {{ now()->format('d M Y') }}</td>
        </tr>
    </table>

    <table class="info-table">
        <tr>
            <td>
                <div class="section-title">Quotation Prepared For</div>
                <div class="customer-name">{{ $quotation->customer?->name ?? 'Walk-in Customer' }}</div>
                @if($quotation->customer?->phone)
                    <div>{{ $quotation->customer->phone }}</div>
                @endif
                @if($quotation->customer?->email)
                    <div>{{ $quotation->customer->email }}</div>
                @endif
                @if($quotation->customer?->address)
                    <div>{{ $quotation->customer->address }}</div>
                @endif
            </td>
            <td>
                <div class="section-title">Quotation Details</div>
                <table class="meta-grid">
                    <tr>
                        <td>
                            <div class="meta-lbl">Quotation No.</div>
                            <div class="meta-val">{{ $quotation->quotation_number }}</div>
                        </td>
                        <td>
                            <div class="meta-lbl">Quotation Date</div>
                            <div class="meta-val">{{ $quotation->quotation_date?->format('d M Y') ?? '-' }}</div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="meta-lbl">Valid Until</div>
                            <div class="meta-val">{{ $quotation->valid_until?->format('d M Y') ?? '-' }}</div>
                        </td>
                        <td>
                            <div class="meta-lbl">Status</div>
                            <div class="meta-val">{{ strtoupper($quotation->status) }}</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="section-title">Product &amp; Price Details</div>
    <table class="items-table">
        <thead>
            <tr>
                <th width="26">#</th>
                <th>Product Description</th>
                <th>SKU</th>
                <th class="text-right">Qty</th>
                <th>Unit</th>
                <th class="text-right">Rate</th>
                <th class="text-right">Disc.</th>
                <th class="text-right">GST</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($quotation->items as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td><strong>{{ $item->product_name }}</strong></td>
                    <td>{{ $item->sku ?? '-' }}</td>
                    <td class="text-right">{{ number_format((float) $item->quantity, 3) }}</td>
                    <td>{{ $item->unit ?? '-' }}</td>
                    <td class="text-right">{{ number_format((float) $item->rate, 2) }}</td>
                    <td class="text-right">{{ number_format((float) $item->discount_amount, 2) }}</td>
                    <td class="text-right">{{ number_format((float) $item->gst_rate, 2) }}%</td>
                    <td class="text-right"><strong>{{ number_format((float) $item->total_amount, 2) }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">No quotation items found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="bottom-table">
        <tr>
            <td class="terms-col">
                @if($quotation->terms_conditions)
                    <div class="section-title">Terms &amp; Conditions</div>
                    <div style="white-space: pre-line; margin-bottom: 8px;">{{ $quotation->terms_conditions }}</div>
                @endif

                @if($quotation->notes)
                    <div class="section-title">Additional Notes</div>
                    <div style="white-space: pre-line; margin-bottom: 8px;">{{ $quotation->notes }}</div>
                @endif

                <div class="note-box">
                    <strong>Note:</strong> This quotation is valid until the date mentioned above. Final order will be confirmed after customer approval.
                </div>
            </td>
            <td class="summary-col">
                <table class="summary-box">
                    <tr>
                        <th colspan="2">Price Summary</th>
                    </tr>
                    <tr>
                        <td>Subtotal</td>
                        <td class="text-right"><strong>{{ number_format((float) $quotation->subtotal, 2) }}</strong></td>
                    </tr>
                    <tr>
                        <td>Bill Discount</td>
                        <td class="text-right"><strong>{{ number_format((float) $quotation->discount_amount, 2) }}</strong></td>
                    </tr>
                    <tr>
                        <td>Taxable Amount</td>
                        <td class="text-right"><strong>{{ number_format((float) $quotation->taxable_amount, 2) }}</strong></td>
                    </tr>
                    @if((float) $quotation->cgst_amount > 0)
                        <tr>
                            <td>CGST</td>
                            <td class="text-right"><strong>{{ number_format((float) $quotation->cgst_amount, 2) }}</strong></td>
                        </tr>
                    @endif
                    @if((float) $quotation->sgst_amount > 0)
                        <tr>
                            <td>SGST</td>
                            <td class="text-right"><strong>{{ number_format((float) $quotation->sgst_amount, 2) }}</strong></td>
                        </tr>
                    @endif
                    @if((float) $quotation->igst_amount > 0)
                        <tr>
                            <td>IGST</td>
                            <td class="text-right"><strong>{{ number_format((float) $quotation->igst_amount, 2) }}</strong></td>
                        </tr>
                    @endif
                    <tr class="grand-row">
                        <td>GRAND TOTAL</td>
                        <td class="text-right">Rs. {{ number_format((float) $quotation->grand_total, 2) }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="sig-table">
        <tr>
            <td>
                <div class="sig-line">
                    Authorized Signature<br>
                    <span style="font-size:7.5px;color:#94a3b8;">For ZapPaintPro</span>
                </div>
            </td>
        </tr>
    </table>

    <div class="pdf-footer">
        <strong>Thank You for Your Business!</strong><br>
        This is a computer-generated quotation. Please contact the shop for any clarification.
    </div>

</body>
</html>