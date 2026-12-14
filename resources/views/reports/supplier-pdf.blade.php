
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Supplier Report</title>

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

        .footer {
            text-align: right;
            font-size: 8px;
            margin-top: 15px;
        }
    </style>
</head>

<body>

<div class="header">
    <h2>SUPPLIER REPORT</h2>
    <p>Supplier Ledger and Payment Summary</p>
</div>

<div class="period">
    Report Period:
    {{ \Carbon\Carbon::parse($fromDate)->format('d-m-Y') }}
    to
    {{ \Carbon\Carbon::parse($toDate)->format('d-m-Y') }}
</div>

<table>
    <tr>
        <th>Total Suppliers</th>
        <th>Total Period Debit</th>
        <th>Total Period Credit</th>
        <th>Total Payments</th>
    </tr>
    <tr>
        <td>{{ $totalSuppliers }}</td>
        <td>₹{{ number_format($totalDebit, 2) }}</td>
        <td>₹{{ number_format($totalCredit, 2) }}</td>
        <td>₹{{ number_format($totalPayments, 2) }}</td>
    </tr>
</table>

<h3>Supplier Details</h3>

<table>
    <thead>
        <tr>
            <th>Code</th>
            <th>Supplier Name</th>
            <th>Contact Person</th>
            <th>Phone</th>
            <th>GSTIN</th>
            <th>Opening Balance</th>
            <th>Period Debit</th>
            <th>Period Credit</th>
            <th>Period Payments</th>
            <th>Period Net</th>
        </tr>
    </thead>

    <tbody>
        @forelse($suppliers as $supplier)

            @php
                $debit = (float) $supplier->ledgerEntries->sum('debit');
                $credit = (float) $supplier->ledgerEntries->sum('credit');
                $payments = (float) $supplier->payments->sum('amount');
            @endphp

            <tr>
                <td>{{ $supplier->supplier_code ?? 'N/A' }}</td>
                <td>{{ $supplier->supplier_name }}</td>
                <td>{{ $supplier->contact_person ?? 'N/A' }}</td>
                <td>{{ $supplier->phone ?? 'N/A' }}</td>
                <td>{{ $supplier->gstin ?? 'N/A' }}</td>
                <td>₹{{ number_format((float) $supplier->opening_balance, 2) }}</td>
                <td>₹{{ number_format($debit, 2) }}</td>
                <td>₹{{ number_format($credit, 2) }}</td>
                <td>₹{{ number_format($payments, 2) }}</td>
                <td>₹{{ number_format($credit - $debit, 2) }}</td>
            </tr>

        @empty
            <tr>
                <td colspan="10">No supplier records found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="footer">
    Generated on: {{ now()->format('d-m-Y h:i A') }}
</div>

</body>
</html>
