
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Customer Report</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #222;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .period {
            text-align: center;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 6px;
            text-align: left;
        }

        th {
            background: #eee;
        }

        .total {
            font-weight: bold;
        }

        .footer {
            text-align: right;
            font-size: 8px;
            margin-top: 15px;
        }
    </style>
</head>

<body>

<div class="header">
    <h2>CUSTOMER REPORT</h2>
    <p>Customer Ledger and Payment Summary</p>
</div>

<div class="period">
    Report Period:
    {{ \Carbon\Carbon::parse($fromDate)->format('d-m-Y') }}
    to
    {{ \Carbon\Carbon::parse($toDate)->format('d-m-Y') }}
</div>

<table>
    <tr>
        <th>Total Customers</th>
        <th>Total Period Debit</th>
        <th>Total Period Credit</th>
        <th>Total Payments</th>
    </tr>
    <tr>
        <td>{{ $totalCustomers }}</td>
        <td>₹{{ number_format($totalDebit, 2) }}</td>
        <td>₹{{ number_format($totalCredit, 2) }}</td>
        <td>₹{{ number_format($totalPayments, 2) }}</td>
    </tr>
</table>

<h3>Customer Details</h3>

<table>
    <thead>
        <tr>
            <th>Code</th>
            <th>Customer Name</th>
            <th>Phone</th>
            <th>Opening Balance</th>
            <th>Period Debit</th>
            <th>Period Credit</th>
            <th>Period Payments</th>
            <th>Period Net</th>
            <th>Credit Limit</th>
        </tr>
    </thead>

    <tbody>
        @forelse($customers as $customer)

            @php
                $debit = (float) $customer->ledgerEntries->sum('debit');
                $credit = (float) $customer->ledgerEntries->sum('credit');
                $payments = (float) $customer->payments->sum('amount');
            @endphp

            <tr>
                <td>{{ $customer->customer_code ?? 'N/A' }}</td>
                <td>{{ $customer->name }}</td>
                <td>{{ $customer->phone ?? 'N/A' }}</td>
                <td>₹{{ number_format((float) $customer->opening_balance, 2) }}</td>
                <td>₹{{ number_format($debit, 2) }}</td>
                <td>₹{{ number_format($credit, 2) }}</td>
                <td>₹{{ number_format($payments, 2) }}</td>
                <td>₹{{ number_format($debit - $credit, 2) }}</td>
                <td>₹{{ number_format((float) $customer->credit_limit, 2) }}</td>
            </tr>

        @empty
            <tr>
                <td colspan="9">No customer records found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="footer">
    Generated on: {{ now()->format('d-m-Y h:i A') }}
</div>

</body>
</html>
