
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <title>Purchase Report</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px 25px 45px 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #344054;
            margin: 0;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h1 {
            color: #29477f;
            font-size: 19px;
            margin: 0 0 8px;
            font-weight: bold;
        }

        .subtitle {
            font-size: 11px;
            margin-bottom: 8px;
        }

        .period {
            font-size: 10px;
            color: #667085;
        }

        .line {
            border-top: 2px solid #4569b2;
            margin: 20px 0 25px;
        }

        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        .summary td {
            background: #f0f3fa;
            border: 1px solid #dce2ed;
            text-align: center;
            padding: 12px 5px;
            width: 33.33%;
        }

        .summary-label {
            font-size: 10px;
            margin-bottom: 7px;
            color: #475467;
        }

        .summary-value {
            font-size: 15px;
            font-weight: bold;
            color: #293b60;
        }

        .section-title {
            font-size: 13px;
            font-weight: bold;
            color: #29477f;
            margin-bottom: 12px;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
        }

        .report-table th {
            background: #29417f;
            color: #ffffff;
            padding: 10px 6px;
            font-size: 9px;
            text-align: left;
            border: 1px solid #29417f;
        }

        .report-table td {
            padding: 11px 6px;
            border: 1px solid #dce2ed;
            font-size: 9px;
        }

        .report-table tr:nth-child(even) {
            background: #f7f8fc;
        }

        .right {
            text-align: right;
        }

        .center {
            text-align: center;
        }

        .total-row {
            background: #eef2fa;
            font-weight: bold;
        }

        .footer {
            position: fixed;
            bottom: -25px;
            left: 0;
            right: 0;
            text-align: right;
            color: #98a2b3;
            font-size: 9px;
        }

        .page-number:after {
            content: counter(page);
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>PURCHASE REPORT</h1>

        <div class="subtitle">
            ZapPaintPro Business Report
        </div>

        <div class="period">
            Period: {{ $fromDate }} to {{ $toDate }}
        </div>
    </div>

    <div class="line"></div>

    <table class="summary">
        <tr>
            <td>
                <div class="summary-label">Total Purchases</div>
                <div class="summary-value">
                    Rs. {{ number_format($totalPurchases, 2) }}
                </div>
            </td>

            <td>
                <div class="summary-label">Total Invoices</div>
                <div class="summary-value">
                    {{ $totalInvoices }}
                </div>
            </td>

            <td>
                <div class="summary-label">Average Purchase Value</div>
                <div class="summary-value">
                    Rs. {{ number_format(
                        $totalInvoices > 0
                            ? $totalPurchases / $totalInvoices
                            : 0,
                        2
                    ) }}
                </div>
            </td>
        </tr>
    </table>

    <div class="section-title">
        Purchase Invoice Details
    </div>

    <table class="report-table">

        <thead>
            <tr>
                <th class="center">Sr.</th>
                <th>Invoice Number</th>
                <th>Date</th>
                <th>Supplier</th>
                <th class="right">Subtotal</th>
                <th class="right">Discount</th>
                <th class="right">Tax Amount</th>
                <th class="right">Grand Total</th>
                <th>Due Date</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

            @forelse($invoices as $index => $invoice)

                <tr>
                    <td class="center">
                        {{ $index + 1 }}
                    </td>

                    <td>
                        {{ $invoice->invoice_number }}
                    </td>

                    <td>
                        {{ $invoice->invoice_date
                            ? \Carbon\Carbon::parse($invoice->invoice_date)->format('d-m-Y')
                            : 'N/A' }}
                    </td>

                    <td>
                        {{ $invoice->supplier->supplier_name ?? 'N/A' }}
                    </td>

                    <td class="right">
                        {{ number_format($invoice->subtotal ?? 0, 2) }}
                    </td>

                    <td class="right">
                        {{ number_format($invoice->discount ?? 0, 2) }}
                    </td>

                    <td class="right">
                        {{ number_format($invoice->tax_amount ?? 0, 2) }}
                    </td>

                    <td class="right">
                        <strong>
                            {{ number_format($invoice->total_amount ?? 0, 2) }}
                        </strong>
                    </td>

                    <td>
                        {{ $invoice->due_date
                            ? \Carbon\Carbon::parse($invoice->due_date)->format('d-m-Y')
                            : 'N/A' }}
                    </td>

                    <td>
                        {{ ucfirst($invoice->status ?? 'N/A') }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="10" class="center">
                        No purchase records found for this period.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <div class="footer">
        Generated on:
        {{ now()->format('d-m-Y h:i A') }}
        &nbsp; | &nbsp;
        Page <span class="page-number"></span>
    </div>

</body>
</html>