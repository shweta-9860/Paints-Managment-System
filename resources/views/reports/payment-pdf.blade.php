
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payment Report</title>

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

        h3 {
            margin-top: 20px;
            margin-bottom: 8px;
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

        .summary th {
            background: #ddd;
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
    <h2>PAYMENT REPORT</h2>
    <p>POS, Customer and Supplier Payment Summary</p>
</div>

<div class="period">
    Report Period:
    {{ \Carbon\Carbon::parse($fromDate)->format('d-m-Y') }}
    to
    {{ \Carbon\Carbon::parse($toDate)->format('d-m-Y') }}
</div>

<table class="summary">
    <tr>
        <th>Total Payments</th>
        <th>POS Payments</th>
        <th>Customer Payments</th>
        <th>Supplier Payments</th>
    </tr>
    <tr>
        <td>₹{{ number_format($totalPayments, 2) }}</td>
        <td>₹{{ number_format($totalPOSPayments, 2) }}</td>
        <td>₹{{ number_format($totalCustomerPayments, 2) }}</td>
        <td>₹{{ number_format($totalSupplierPayments, 2) }}</td>
    </tr>
</table>

<h3>POS Payments</h3>

<table>
    <thead>
        <tr>
            <th>Date</th>
            <th>Invoice Number</th>
            <th>Customer</th>
            <th>Payment Method</th>
            <th>Reference</th>
            <th>Amount</th>
        </tr>
    </thead>
    <tbody>
        @forelse($posPayments as $payment)
            <tr>
                <td>{{ $payment->paid_at ? \Carbon\Carbon::parse($payment->paid_at)->format('d-m-Y h:i A') : 'N/A' }}</td>
                <td>{{ $payment->bill->invoice_number ?? 'N/A' }}</td>
                <td>{{ $payment->bill->customer->name ?? 'Walk-in Customer' }}</td>
                <td>{{ $payment->payment_method ?? 'N/A' }}</td>
                <td>{{ $payment->transaction_reference ?? 'N/A' }}</td>
                <td>₹{{ number_format((float) $payment->amount, 2) }}</td>
            </tr>
        @empty
            <tr><td colspan="6">No POS payments found.</td></tr>
        @endforelse
    </tbody>
</table>

<h3>Customer Payments</h3>

<table>
    <thead>
        <tr>
            <th>Date</th>
            <th>Receipt Number</th>
            <th>Customer</th>
            <th>Payment Method</th>
            <th>Reference</th>
            <th>Amount</th>
        </tr>
    </thead>
    <tbody>
        @forelse($customerPayments as $payment)
            <tr>
                <td>{{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('d-m-Y') : 'N/A' }}</td>
                <td>{{ $payment->receipt_number ?? 'N/A' }}</td>
                <td>{{ $payment->customer->name ?? 'N/A' }}</td>
                <td>{{ $payment->payment_method ?? 'N/A' }}</td>
                <td>{{ $payment->transaction_reference ?? 'N/A' }}</td>
                <td>₹{{ number_format((float) $payment->amount, 2) }}</td>
            </tr>
        @empty
            <tr><td colspan="6">No customer payments found.</td></tr>
        @endforelse
    </tbody>
</table>

<h3>Supplier Payments</h3>

<table>
    <thead>
        <tr>
            <th>Date</th>
            <th>Payment Number</th>
            <th>Supplier</th>
            <th>Payment Mode</th>
            <th>Reference</th>
            <th>Amount</th>
        </tr>
    </thead>
    <tbody>
        @forelse($supplierPayments as $payment)
            <tr>
                <td>{{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('d-m-Y') : 'N/A' }}</td>
                <td>{{ $payment->payment_number ?? 'N/A' }}</td>
                <td>{{ $payment->supplier->supplier_name ?? 'N/A' }}</td>
                <td>{{ $payment->payment_mode ?? 'N/A' }}</td>
                <td>{{ $payment->reference_no ?? 'N/A' }}</td>
                <td>₹{{ number_format((float) $payment->amount, 2) }}</td>
            </tr>
        @empty
            <tr><td colspan="6">No supplier payments found.</td></tr>
        @endforelse
    </tbody>
</table>

<div class="footer">
    Generated on: {{ now()->format('d-m-Y h:i A') }}
</div>

</body>
</html>
