
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales Return Report</title>

    <style>
        @page {
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #222;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .period {
            text-align: center;
            color: #666;
            margin-bottom: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 6px;
        }

        th {
            background: #eeeeee;
            font-weight: bold;
        }

        .summary td {
            font-size: 10px;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .footer {
            text-align: right;
            color: #777;
            font-size: 8px;
            margin-top: 15px;
        }
    </style>
</head>

<body>

    <h2>Sales Return Report</h2>

    <div class="period">
        Period:
        {{ \Carbon\Carbon::parse($fromDate)->format('d-m-Y') }}
        to
        {{ \Carbon\Carbon::parse($toDate)->format('d-m-Y') }}
    </div>

    <table class="summary">
        <tr>
            <td>Total Returns</td>
            <td class="text-right">
                ₹{{ number_format($totalReturns, 2) }}
            </td>

            <td>Total Refunds</td>
            <td class="text-right">
                ₹{{ number_format($totalRefunds, 2) }}
            </td>
        </tr>

        <tr>
            <td>Adjusted Amount</td>
            <td class="text-right">
                ₹{{ number_format($totalAdjusted, 2) }}
            </td>

            <td>Return Entries</td>
            <td class="text-right">
                {{ number_format($totalReturnCount) }}
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Sr.</th>
                <th>Return No.</th>
                <th>Date</th>
                <th>Invoice</th>
                <th>Customer</th>
                <th>Type</th>
                <th>Subtotal</th>
                <th>CGST</th>
                <th>SGST</th>
                <th>IGST</th>
                <th>Total</th>
                <th>Refund</th>
                <th>Adjusted</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($returnRecords as $index => $return)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $return->return_number ?? 'N/A' }}</td>

                    <td>
                        {{ $return->return_date
                            ? \Carbon\Carbon::parse($return->return_date)->format('d-m-Y')
                            : 'N/A' }}
                    </td>

                    <td>{{ $return->bill->invoice_number ?? 'N/A' }}</td>
                    <td>{{ $return->customer->name ?? 'Walk-in Customer' }}</td>

                    <td>
                        {{ ucfirst(str_replace('_', ' ', $return->return_type ?? 'N/A')) }}
                    </td>

                    <td class="text-right">
                        {{ number_format((float) $return->subtotal, 2) }}
                    </td>

                    <td class="text-right">
                        {{ number_format((float) $return->cgst_amount, 2) }}
                    </td>

                    <td class="text-right">
                        {{ number_format((float) $return->sgst_amount, 2) }}
                    </td>

                    <td class="text-right">
                        {{ number_format((float) $return->igst_amount, 2) }}
                    </td>

                    <td class="text-right">
                        {{ number_format((float) $return->total_amount, 2) }}
                    </td>

                    <td class="text-right">
                        {{ number_format((float) $return->refund_amount, 2) }}
                    </td>

                    <td class="text-right">
                        {{ number_format((float) $return->adjusted_amount, 2) }}
                    </td>

                    <td>{{ ucfirst($return->status ?? 'N/A') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="14" style="text-align:center;">
                        No sales return records found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Generated on: {{ now()->format('d-m-Y h:i A') }}
    </div>

</body>
</html>
