<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Receipt</title>

    <style>
        * {
            box-sizing: border-box;
        }

        @page {
            size: A4 portrait;
            margin: 0;
        }

        body {
            margin: 0;
            padding: 20px;
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #13112b;
            background: #eef2ff;
        }

        .receipt {
            position: relative;
            width: 210mm;
            min-height: 297mm;
            max-width: 100%;
            margin: 0 auto;
            padding: 17mm 16mm;
            overflow: hidden;
            background: #ffffff;
            border: 1px solid #dde4ff;
            border-radius: 22px;
            box-shadow:
                0 20px 38px -12px rgba(30, 27, 75, 0.16),
                0 6px 14px rgba(19, 17, 43, 0.06),
                inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
        }

        .receipt:before {
            content: "";
            position: absolute;
            width: 210px;
            height: 210px;
            top: -110px;
            right: -65px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.14), transparent 72%);
            pointer-events: none;
        }

        .receipt:after {
            content: "";
            position: absolute;
            width: 170px;
            height: 170px;
            bottom: -85px;
            left: -55px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(124, 58, 237, 0.13), transparent 72%);
            pointer-events: none;
        }

        .header {
            position: relative;
            z-index: 2;
            text-align: center;
            margin-bottom: 24px;
            padding: 25px 18px;
            color: #ffffff;
            border-radius: 20px;
            background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
            border: 1px solid rgba(255, 255, 255, 0.16);
            box-shadow:
                0 16px 30px -10px rgba(19, 17, 43, 0.32),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
        }

        .header-kicker {
            display: block;
            margin-bottom: 6px;
            color: #e0f7fa;
            font-size: 9px;
            font-weight: bold;
            letter-spacing: 1.5px;
        }

        .header h1 {
            margin: 0 0 8px;
            color: #ffffff;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 1.2px;
        }

        .header p {
            margin: 0;
            color: #cbd5e1;
            font-size: 11px;
            letter-spacing: 0.4px;
        }

        .receipt-tag {
            display: inline-block;
            margin-top: 13px;
            padding: 6px 16px;
            color: #ffffff;
            background: linear-gradient(135deg, #06b6d4, #7c3aed);
            border: 1px solid rgba(255, 255, 255, 0.35);
            border-radius: 30px;
            font-size: 9px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .section-title {
            position: relative;
            z-index: 2;
            margin: 0 0 12px;
            padding-bottom: 9px;
            color: #13112b;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.8px;
            border-bottom: 1px solid #dde4ff;
        }

        .info {
            position: relative;
            z-index: 2;
            width: 100%;
            margin-bottom: 18px;
            border-collapse: separate;
            border-spacing: 0 6px;
        }

        .info td {
            padding: 10px 13px;
            background: #f8faff;
            border-top: 1px solid #e6ecff;
            border-bottom: 1px solid #e6ecff;
        }

        .info td:first-child {
            width: 42%;
            color: #5c647d;
            font-weight: bold;
            border-left: 3px solid #7c3aed;
            border-radius: 10px 0 0 10px;
        }

        .info td:last-child {
            color: #13112b;
            font-weight: bold;
            border-right: 1px solid #e6ecff;
            border-radius: 0 10px 10px 0;
        }

        .amount {
            position: relative;
            z-index: 2;
            margin: 22px 0;
            padding: 20px 16px;
            text-align: center;
            color: #13112b;
            font-size: 27px;
            font-weight: 800;
            border: 1px solid rgba(255, 255, 255, 0.92);
            border-radius: 20px;
            background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
            box-shadow:
                0 14px 26px -10px rgba(30, 27, 75, 0.14),
                inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
        }

        .amount-label {
            display: block;
            margin-bottom: 8px;
            color: #5c647d;
            font-size: 9.5px;
            font-weight: bold;
            letter-spacing: 1.2px;
        }

        .details-card {
            position: relative;
            z-index: 2;
            margin-top: 18px;
            padding: 17px 18px;
            background: #ffffff;
            border: 1px solid #dde4ff;
            border-radius: 18px;
            box-shadow:
                0 10px 22px -10px rgba(30, 27, 75, 0.10),
                inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
        }

        .details-card p {
            margin: 8px 0;
            line-height: 1.7;
            color: #5c647d;
        }

        .details-card strong {
            color: #13112b;
        }

        .footer {
            position: relative;
            z-index: 2;
            margin-top: 28px;
            padding: 18px 10px 5px;
            text-align: center;
            border-top: 1px dashed #c7d2fe;
        }

        .footer .thank-you {
            margin: 0 0 8px;
            color: #7c3aed;
            font-size: 15px;
            font-weight: bold;
        }

        .footer p {
            margin: 5px 0;
            color: #5c647d;
            font-size: 10px;
        }

        .print-actions {
            max-width: 210mm;
            margin: 20px auto;
            text-align: center;
        }

        .print-btn {
            display: inline-block;
            padding: 12px 26px;
            color: #ffffff;
            font-size: 12px;
            font-weight: bold;
            border: 1px solid rgba(255, 255, 255, 0.28);
            border-radius: 13px;
            cursor: pointer;
            background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
            box-shadow:
                0 10px 20px -6px rgba(37, 99, 235, 0.45),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
        }

        .print-btn:hover {
            background: linear-gradient(135deg, #0891b2 0%, #1d4ed8 55%, #6d28d9 100%);
        }

        @media screen and (max-width: 800px) {
            body {
                padding: 10px;
            }

            .receipt {
                width: 100%;
                min-height: auto;
                padding: 22px 16px;
                border-radius: 18px;
            }

            .header h1 {
                font-size: 20px;
            }

            .amount {
                font-size: 23px;
            }

            .info td {
                padding: 9px;
                font-size: 11px;
            }
        }

        @media print {
            html,
            body {
                width: 210mm;
                height: 297mm;
                margin: 0 !important;
                padding: 0 !important;
                background: #ffffff !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .receipt {
                width: 210mm;
                height: 297mm;
                min-height: 297mm;
                max-width: none;
                margin: 0;
                padding: 17mm 16mm;
                border: none;
                border-radius: 0;
                box-shadow: none;
                overflow: hidden;
                page-break-after: avoid;
                page-break-inside: avoid;
            }

            .print-actions {
                display: none !important;
            }

            .header,
            .amount,
            .info td,
            .details-card {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>

<body>

<div class="receipt">

    <div class="header">
        <span class="header-kicker">CUSTOMER MANAGEMENT / PAYMENT RECEIPT</span>
        <h1>PAYMENT RECEIPT</h1>
        <p>Customer Payment Acknowledgement</p>
        <span class="receipt-tag">PAYMENT CONFIRMATION</span>
    </div>

    <h3 class="section-title">PAYMENT INFORMATION</h3>

    <table class="info">
        <tr>
            <td><strong>Receipt No:</strong></td>
            <td>{{ $payment->receipt_number }}</td>
        </tr>

        <tr>
            <td><strong>Payment Date:</strong></td>
            <td>{{ $payment->payment_date->format('d-m-Y') }}</td>
        </tr>

        <tr>
            <td><strong>Customer:</strong></td>
            <td>{{ $payment->customer->name }}</td>
        </tr>

        <tr>
            <td><strong>Customer Code:</strong></td>
            <td>{{ $payment->customer->customer_code }}</td>
        </tr>

        <tr>
            <td><strong>Phone:</strong></td>
            <td>{{ $payment->customer->phone }}</td>
        </tr>

        <tr>
            <td><strong>Payment Method:</strong></td>
            <td>{{ strtoupper($payment->payment_method) }}</td>
        </tr>

        <tr>
            <td><strong>Transaction Reference:</strong></td>
            <td>{{ $payment->transaction_reference ?? 'N/A' }}</td>
        </tr>
    </table>

    <div class="amount">
        <span class="amount-label">TOTAL AMOUNT RECEIVED</span>
        ₹ {{ number_format($payment->amount, 2) }}
    </div>

    <div class="details-card">
        <p>
            <strong>Amount Received:</strong>
            ₹ {{ number_format($payment->amount, 2) }}
        </p>

        <p>
            <strong>Notes:</strong>
            {{ $payment->notes ?? 'N/A' }}
        </p>
    </div>

    <div class="footer">
        <p class="thank-you">Thank you for your payment!</p>
        <p>We appreciate your business.</p>
        <p>This is a computer-generated receipt.</p>
    </div>

</div>

<div class="print-actions">
    <button type="button" class="print-btn" onclick="window.print()">
        Print Payment Receipt
    </button>
</div>

</body>
</html>