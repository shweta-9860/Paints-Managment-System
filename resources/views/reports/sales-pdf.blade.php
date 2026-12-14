
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales Report</title>

    <style>

@page {
    size: A4 portrait;
    margin: 12mm;
}

html, body {
    width: 210mm;
    min-height: 297mm;
    margin: 0;
    padding: 0;
}

body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 10px;
    color: #263650;
    box-sizing: border-box;
}

* {
    box-sizing: border-box;
}

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #263650;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #4269dc;
            padding-bottom: 12px;
        }

        .header h2 {
            margin: 0 0 6px;
            color: #243b80;
        }

        .summary {
            width: 100%;
            margin-bottom: 18px;
        }

        .summary td {
            padding: 9px;
            background: #f2f5fc;
            border: 1px solid #dce3f0;
            text-align: center;
        }

        .summary strong {
            display: block;
            font-size: 13px;
            margin-top: 5px;
        }

        table.report {
            width: 100%;
            border-collapse: collapse;
        }

        table.report th {
            background: #243b80;
            color: white;
            padding: 9px 6px;
            border: 1px solid #243b80;
        }

        table.report td {
            padding: 8px 6px;
            border: 1px solid #dce3f0;
        }

        .text-right {
            text-align: right;
        }

        .footer {
            margin-top: 18px;
            text-align: right;
            color: #718096;
            font-size: 9px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>SALES REPORT</h2>
        <div>ZapPaintPro Business Report</div>
        <p>
            Period: {{ $fromDate }} to {{ $toDate }}
        </p>
    </div>

    <table class="summary">
        <tr>
            <td>
                Total Sales
                <strong>Rs. {{ number_format($totalSales, 2) }}</strong>
            </td>
            <td>
                Amount Received
                <strong>Rs. {{ number_format($totalReceived, 2) }}</strong>
            </td>
            <td>
                Pending Amount
                <strong>Rs. {{ number_format($totalPending, 2) }}</strong>
            </td>
            <td>
                Total Bills
                <strong>{{ $totalBills }}</strong>
            </td>
            <td>
                Total GST
                <strong>Rs. {{ number_format($totalGST, 2) }}</strong>
            </td>
        </tr>
    </table>

    <table class="report">
        <thead>
            <tr>
                <th>Sr.</th>
                <th>Invoice Number</th>
                <th>Date</th>
                <th>Customer</th>
                <th>Subtotal</th>
                <th>GST</th>
                <th>Grand Total</th>
                <th>Received</th>
                <th>Pending</th>
            </tr>
        </thead>

        <tbody>
            @forelse($bills as $bill)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $bill->invoice_number ?? 'N/A' }}</td>
                    <td>
                        {{ $bill->bill_date
                            ? \Carbon\Carbon::parse($bill->bill_date)->format('d-m-Y')
                            : 'N/A' }}
                    </td>
                    <td>{{ $bill->customer->name ?? 'Walk-in Customer' }}</td>
                    <td class="text-right">
                        {{ number_format($bill->subtotal ?? 0, 2) }}
                    </td>
                    <td class="text-right">
                        {{ number_format($bill->tax_total ?? 0, 2) }}
                    </td>
                    <td class="text-right">
                        {{ number_format($bill->grand_total ?? 0, 2) }}
                    </td>
                    <td class="text-right">
                        {{ number_format($bill->paid_amount ?? 0, 2) }}
                    </td>
                    <td class="text-right">
                        {{ number_format($bill->balance_due ?? 0, 2) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align:center;">
                        No sales records found for selected dates.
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
