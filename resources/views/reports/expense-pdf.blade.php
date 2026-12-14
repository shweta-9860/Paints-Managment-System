
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Expense Report</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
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
            padding: 7px;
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
    <h2>EXPENSE REPORT</h2>
    <p>Expense and Payment Summary</p>
</div>

<div class="period">
    Report Period:
    {{ \Carbon\Carbon::parse($fromDate)->format('d-m-Y') }}
    to
    {{ \Carbon\Carbon::parse($toDate)->format('d-m-Y') }}
</div>

<table>
    <tr>
        <th>Total Expenses</th>
        <th>Total Entries</th>
        <th>Average Expense</th>
    </tr>

    <tr>
        <td>₹{{ number_format($totalExpenses, 2) }}</td>
        <td>{{ $totalEntries }}</td>
        <td>
            ₹{{ number_format($totalEntries > 0 ? $totalExpenses / $totalEntries : 0, 2) }}
        </td>
    </tr>
</table>

<h3>Expense Details</h3>

<table>
    <thead>
        <tr>
            <th>Date</th>
            <th>Expense Title</th>
            <th>Category</th>
            <th>Amount</th>
            <th>Payment Mode</th>
            <th>Reference</th>
            <th>Created By</th>
        </tr>
    </thead>

    <tbody>
        @forelse($expenses as $expense)

            <tr>
                <td>
                    {{ $expense->expense_date
                        ? \Carbon\Carbon::parse($expense->expense_date)->format('d-m-Y')
                        : 'N/A' }}
                </td>

                <td>{{ $expense->title }}</td>

                <td>{{ $expense->category->name ?? 'Uncategorized' }}</td>

                <td>₹{{ number_format((float) $expense->amount, 2) }}</td>

                <td>{{ ucfirst(str_replace('_', ' ', $expense->payment_mode ?? 'N/A')) }}</td>

                <td>{{ $expense->payment_reference ?? 'N/A' }}</td>

                <td>{{ $expense->createdBy->name ?? 'N/A' }}</td>
            </tr>

        @empty
            <tr>
                <td colspan="7">No expense records found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="footer">
    Generated on: {{ now()->format('d-m-Y h:i A') }}
</div>

</body>
</html>
