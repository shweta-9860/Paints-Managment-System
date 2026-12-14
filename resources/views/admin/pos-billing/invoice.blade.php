<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice - {{ $bill->invoice_number }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        :root {
            --ink: #13112b;
            --muted: #5c647d;
            --cyan: #06b6d4;
            --violet: #7c3aed;
            --magenta: #ec4899;
            --emerald: #10b981;
            --cobalt: #2563eb;
            --primary: #7c3aed;
            --primary-dark: #13112b;
            --primary-light: #f5f7ff;
            --primary-soft: #dde4ff;
            --text: #13112b;
            --border: #dde4ff;
            --green: #047857;
            --red: #be185d;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 25px 15px 38px;
            background: #f5f7ff;
            color: var(--ink);
            font-family: 'DM Sans', 'Manrope', "Segoe UI", Arial, sans-serif;
            font-size: 12px;
        }

        /* ACTION BUTTONS */

        .invoice-actions {
            max-width: 1050px;
            margin: 0 auto 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .preview-label {
            font-family: 'Manrope', sans-serif;
            font-size: 13px;
            font-weight: 800;
            color: var(--ink);
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-print {
            background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.28);
            padding: 10px 19px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 800;
            box-shadow:
                0 10px 20px -6px rgba(37, 99, 235, 0.50),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
                inset 0 -2px 4px rgba(30, 27, 75, 0.25);
            transition: all 0.22s ease;
        }

        .btn-print:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow:
                0 14px 26px -6px rgba(124, 58, 237, 0.62),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
        }

        .btn-back {
            background: linear-gradient(145deg, #ffffff, #f8faff);
            color: var(--ink);
            border: 1px solid #dde4ff;
            padding: 10px 17px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 800;
            box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
            transition: all 0.2s ease;
        }

        .btn-back:hover {
            color: var(--violet);
            background: #eef2ff;
            border-color: #c7d2fe;
            transform: translateY(-1px);
        }

        /* INVOICE PAPER */

        .invoice-paper {
            max-width: 1050px;
            margin: auto;
            background: rgba(255, 255, 255, 0.96);
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.92);
            box-shadow:
                0 20px 45px -12px rgba(19, 17, 43, 0.16),
                inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
        }

        /* HEADER */

        .invoice-header {
            padding: 25px 32px;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
            color: #fff;
            box-shadow: inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
        }

        .invoice-header::before {
            content: '';
            position: absolute;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            right: 115px;
            top: -120px;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
            pointer-events: none;
        }

        .invoice-header::after {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            right: -35px;
            bottom: -100px;
            background: radial-gradient(circle, rgba(236, 72, 153, 0.25), transparent 70%);
            pointer-events: none;
        }

        .invoice-header .row {
            position: relative;
            z-index: 2;
        }

        .brand-area {
            display: flex;
            align-items: center;
        }

        .brand-logo {
            height: 50px;
            width: 50px;
            flex-shrink: 0;
            border-radius: 15px;
            background: linear-gradient(145deg, #06b6d4, #7c3aed);
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 21px;
            margin-right: 13px;
            overflow: hidden;
            box-shadow:
                0 10px 20px -6px rgba(124, 58, 237, 0.55),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        }

        /* SHOP LOGO */

        .invoice-shop-logo {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 4px;
            border-radius: 12px;
            display: block;
            background: rgba(255, 255, 255, 0.92);
        }

        .brand-name {
            font-family: 'Manrope', sans-serif;
            color: #fff;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: 0.4px;
            line-height: 1.2;
        }

        .brand-caption {
            color: #cbd5e1;
            font-size: 9px;
            letter-spacing: 1.1px;
            font-weight: 700;
            margin-top: 4px;
            text-transform: uppercase;
        }

        .branch-name {
            margin-top: 11px;
            color: #e2e8f0;
            font-size: 10.5px;
            font-weight: 700;
        }

        .branch-name i {
            color: #22d3ee;
            margin-right: 5px;
        }

        .invoice-label {
            display: inline-block;
            color: #e0f7fa;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.2px;
            margin-bottom: 6px;
            padding: 5px 11px;
            border-radius: 30px;
            background: linear-gradient(145deg, rgba(6, 182, 212, 0.22), rgba(124, 58, 237, 0.28));
            border: 1px solid rgba(255, 255, 255, 0.22);
        }

        .invoice-number {
            font-family: 'Manrope', sans-serif;
            color: #fff;
            font-size: 20px;
            font-weight: 800;
            word-break: break-word;
        }

        .invoice-meta {
            margin-top: 6px;
            color: #cbd5e1;
            font-size: 9.5px;
            line-height: 1.8;
        }

        .invoice-meta i {
            color: #22d3ee;
            width: 15px;
        }

        /* CONTENT */

        .invoice-content {
            padding: 24px 32px;
            background: linear-gradient(145deg, #ffffff 0%, #f8faff 100%);
        }

        .invoice-title-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e0e7ff;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }

        .invoice-title {
            font-family: 'Manrope', sans-serif;
            color: var(--ink);
            font-size: 17px;
            font-weight: 800;
        }

        .invoice-subtitle {
            color: var(--muted);
            font-size: 10px;
            margin-top: 3px;
        }

        .completed-badge {
            padding: 6px 12px;
            background: #d1fae5;
            color: #047857;
            border-radius: 30px;
            font-size: 9.5px;
            font-weight: 800;
            border: 1px solid #a7f3d0;
            white-space: nowrap;
        }

        /* DETAILS CARDS */

        .details-card {
            background: linear-gradient(145deg, #ffffff 0%, #f5f7ff 100%);
            border: 1px solid rgba(255, 255, 255, 0.92);
            border-radius: 18px;
            padding: 15px;
            height: 100%;
            box-shadow:
                0 10px 22px -10px rgba(30, 27, 75, 0.11),
                inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
        }

        .section-heading {
            color: var(--violet);
            font-size: 9.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.75px;
            margin-bottom: 9px;
        }

        .section-heading i {
            margin-right: 5px;
        }

        .customer-name,
        .contractor-name {
            font-family: 'Manrope', sans-serif;
            font-size: 12.5px;
            font-weight: 800;
            color: var(--ink);
            margin-bottom: 5px;
            word-break: break-word;
        }

        .detail-line {
            color: var(--muted);
            font-size: 9.5px;
            line-height: 1.65;
            word-break: break-word;
        }

        .detail-line i {
            color: var(--violet);
            width: 14px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 7px;
            padding: 5.5px 0;
            border-bottom: 1px dashed #e0e7ff;
            font-size: 9.5px;
        }

        .detail-row:last-child {
            border-bottom: 0;
        }

        .detail-row span {
            color: var(--muted);
        }

        .detail-row strong {
            color: var(--ink);
            font-weight: 800;
            text-align: right;
            word-break: break-word;
        }

        .contractor-badge {
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border-radius: 8px;
            background: #f5f7ff;
            border: 1px solid #ddd6fe;
            color: var(--violet);
            font-size: 8.5px;
            font-weight: 800;
            margin-top: 6px;
        }

        .no-contractor {
            display: inline-flex;
            align-items: center;
            padding: 6px 10px;
            border-radius: 8px;
            background: #f1f5f9;
            color: var(--muted);
            font-size: 9px;
            font-weight: 700;
        }

        /* PRODUCT TABLE */

        .table-section {
            margin-top: 17px;
        }

        .table-title {
            font-family: 'Manrope', sans-serif;
            color: var(--ink);
            font-size: 13.5px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .table-title i {
            color: var(--violet);
            margin-right: 5px;
        }

        .table-wrapper {
            border: 1px solid #dde4ff;
            border-radius: 16px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 8px 20px -10px rgba(30, 27, 75, 0.08);
        }

        .invoice-table {
            width: 100%;
            min-width: 0;
            margin: 0;
            table-layout: auto;
        }

        .invoice-table thead th {
            background: #f5f7ff;
            color: var(--muted);
            border: none;
            padding: 10px 7px;
            font-size: 8.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
            border-bottom: 1px solid #dde4ff;
        }

        .invoice-table tbody td {
            padding: 9px 7px;
            border-top: 1px solid #eef2ff;
            font-size: 9.5px;
            color: var(--muted);
            vertical-align: middle;
            background: #ffffff;
        }

        .invoice-table tbody tr:hover td {
            background: #f8faff;
        }

        .product-name {
            color: var(--ink);
            font-weight: 800;
            font-size: 9.5px;
        }

        .product-sub {
            color: var(--muted);
            font-size: 8px;
            margin-top: 2px;
        }

        /* PAYMENT AND SUMMARY */

        .bottom-section {
            margin-top: 17px;
        }

        .payment-card {
            height: 100%;
            border: 1px solid rgba(255, 255, 255, 0.92);
            border-radius: 18px;
            padding: 15px;
            background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
            box-shadow:
                0 10px 22px -10px rgba(124, 58, 237, 0.12),
                inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
        }

        .payment-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 8px;
            padding: 7px 0;
            border-bottom: 1px dashed #ddd6fe;
            font-size: 9.5px;
        }

        .payment-row:last-child {
            border-bottom: 0;
        }

        .payment-row span {
            color: var(--muted);
            font-weight: 700;
        }

        .payment-row strong {
            color: var(--ink);
            font-weight: 800;
            white-space: nowrap;
        }

        .summary-card {
            padding: 15px;
            border: 1px solid rgba(255, 255, 255, 0.92);
            border-radius: 18px;
            background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
            height: 100%;
            box-shadow:
                0 10px 22px -10px rgba(30, 27, 75, 0.12),
                inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 5px 0;
            color: var(--muted);
            font-size: 9.5px;
            font-weight: 600;
        }

        .summary-row strong {
            color: var(--ink);
            font-weight: 800;
            white-space: nowrap;
        }

        .summary-divider {
            border-top: 1px dashed #c7d2fe;
            margin: 6px 0;
        }

        .grand-total {
            background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
            border-radius: 12px;
            padding: 11px 14px;
            margin: 9px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.28);
            box-shadow:
                0 10px 20px -6px rgba(37, 99, 235, 0.45),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
        }

        .grand-total span {
            font-size: 9.5px;
            font-weight: 800;
            letter-spacing: 0.6px;
        }

        .grand-total strong {
            font-family: 'Manrope', sans-serif;
            font-size: 16.5px;
            font-weight: 800;
            color: #fff;
            white-space: nowrap;
        }

        .balance-row span,
        .balance-row strong {
            color: var(--red);
            font-weight: 800;
        }

        .received-row strong {
            color: var(--green);
            font-weight: 800;
        }

        /* NOTES */

        .notes-card {
            margin-top: 14px;
            padding: 10px 13px;
            background: #fef3c7;
            border: 1px solid #fde68a;
            border-left: 4px solid #d97706;
            border-radius: 11px;
            color: #92400e;
            font-size: 9.5px;
            line-height: 1.5;
            word-break: break-word;
        }

        /* FOOTER */

        .invoice-footer {
            border-top: 1px solid #e0e7ff;
            margin-top: 18px;
            padding-top: 12px;
            text-align: center;
            color: var(--muted);
            font-size: 8.5px;
            line-height: 1.55;
        }

        .thank-you {
            font-family: 'Manrope', sans-serif;
            color: var(--violet);
            font-size: 13.5px;
            font-weight: 800;
            margin-bottom: 2px;
        }

        .footer-brand {
            color: var(--ink);
            font-weight: 800;
            letter-spacing: 1px;
            margin-top: 4px;
        }

        /* RESPONSIVE */

        @media(max-width: 767px) {
            body {
                padding: 10px 6px 25px;
            }

            .invoice-paper {
                border-radius: 18px;
            }

            .invoice-header {
                padding: 20px 16px;
            }

            .invoice-content {
                padding: 17px 13px;
            }

            .brand-name {
                font-size: 19px;
            }

            .invoice-number {
                font-size: 17px;
            }

            .invoice-header .text-right {
                text-align: left !important;
                margin-top: 15px;
            }

            .invoice-actions {
                padding: 0 5px;
            }

            .action-buttons {
                width: 100%;
            }

            .action-buttons button,
            .action-buttons a {
                flex: 1;
                padding: 9px 6px;
                font-size: 10px;
                text-align: center;
            }

            .details-card,
            .payment-card,
            .summary-card {
                padding: 12px;
                border-radius: 14px;
            }

            .invoice-title-row {
                align-items: flex-start;
                gap: 10px;
            }

            .invoice-table {
                min-width: 650px;
            }

            .table-wrapper {
                overflow-x: auto;
            }
        }

        /* SINGLE PAGE A4 PRINT */

        @page {
            size: A4 portrait;
            margin: 5mm;
        }

        @media print {

            html,
            body {
                width: 200mm !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
                color: #13112b !important;
                font-size: 8px !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            body {
                zoom: 0.88;
            }

            .no-print,
            .invoice-actions {
                display: none !important;
            }

            .invoice-paper {
                width: 100% !important;
                max-width: none !important;
                margin: 0 !important;
                border: none !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                overflow: visible !important;
            }

            .invoice-header {
                padding: 11px 17px !important;
                background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%) !important;
                border-bottom: 2px solid #7c3aed !important;
                print-color-adjust: exact !important;
                -webkit-print-color-adjust: exact !important;
            }

            .invoice-header::before,
            .invoice-header::after {
                display: none !important;
            }

            .brand-logo {
                width: 35px !important;
                height: 35px !important;
                font-size: 16px !important;
                border-radius: 8px !important;
                margin-right: 8px !important;
                box-shadow: none !important;
            }

            .invoice-shop-logo {
                width: 100% !important;
                height: 100% !important;
                object-fit: contain !important;
                padding: 3px !important;
            }

            .brand-name {
                font-size: 17px !important;
            }

            .brand-caption {
                font-size: 7px !important;
                margin-top: 2px !important;
            }

            .branch-name {
                margin-top: 5px !important;
                font-size: 8px !important;
            }

            .invoice-label {
                font-size: 7px !important;
                padding: 3px 7px !important;
                margin-bottom: 3px !important;
            }

            .invoice-number {
                font-size: 14px !important;
            }

            .invoice-meta {
                margin-top: 3px !important;
                font-size: 7px !important;
                line-height: 1.45 !important;
            }

            .invoice-content {
                padding: 10px 16px !important;
                background: #fff !important;
            }

            .invoice-title-row {
                margin-bottom: 7px !important;
                padding-bottom: 6px !important;
            }

            .invoice-title {
                font-size: 12px !important;
            }

            .invoice-subtitle {
                font-size: 7px !important;
                margin-top: 1px !important;
            }

            .completed-badge {
                padding: 3px 7px !important;
                font-size: 7px !important;
            }

            .invoice-content .row {
                margin-left: -5px !important;
                margin-right: -5px !important;
            }

            .invoice-content .row > [class*="col-"] {
                padding-left: 5px !important;
                padding-right: 5px !important;
            }

            .invoice-content .mb-3 {
                margin-bottom: 6px !important;
            }

            .details-card,
            .payment-card,
            .summary-card {
                padding: 7px !important;
                border-radius: 6px !important;
                box-shadow: none !important;
                break-inside: avoid !important;
                page-break-inside: avoid !important;
            }

            .section-heading {
                font-size: 7px !important;
                margin-bottom: 4px !important;
            }

            .customer-name,
            .contractor-name {
                font-size: 9px !important;
                margin-bottom: 3px !important;
            }

            .detail-line {
                font-size: 7px !important;
                line-height: 1.35 !important;
            }

            .detail-row {
                padding: 2px 0 !important;
                font-size: 7px !important;
            }

            .contractor-badge,
            .no-contractor {
                font-size: 7px !important;
                padding: 3px 5px !important;
                margin-top: 2px !important;
            }

            .table-section {
                margin-top: 8px !important;
            }

            .table-title {
                font-size: 10px !important;
                margin-bottom: 4px !important;
            }

            .table-wrapper {
                overflow: visible !important;
                border-radius: 4px !important;
                box-shadow: none !important;
            }

            .invoice-table {
                min-width: 0 !important;
                width: 100% !important;
                table-layout: auto !important;
                border-collapse: collapse !important;
            }

            .invoice-table thead {
                display: table-header-group !important;
            }

            .invoice-table tfoot {
                display: table-footer-group !important;
            }

            .invoice-table thead th {
                padding: 4px 3px !important;
                font-size: 6px !important;
                background: #f5f7ff !important;
                color: #13112b !important;
                border: 1px solid #dde4ff !important;
                white-space: nowrap !important;
            }

            .invoice-table tbody td {
                padding: 3px 3px !important;
                font-size: 7px !important;
                border: 1px solid #eef2ff !important;
                color: #5c647d !important;
                line-height: 1.2 !important;
            }

            .invoice-table tbody tr {
                break-inside: avoid !important;
                page-break-inside: avoid !important;
            }

            .product-name {
                font-size: 7px !important;
            }

            .product-sub {
                font-size: 6px !important;
                margin-top: 1px !important;
            }

            .bottom-section {
                margin-top: 7px !important;
            }

            .payment-row {
                padding: 3px 0 !important;
                font-size: 7px !important;
            }

            .summary-row {
                padding: 2px 0 !important;
                font-size: 7px !important;
            }

            .summary-divider {
                margin: 3px 0 !important;
            }

            .grand-total {
                padding: 6px 8px !important;
                margin: 5px 0 !important;
                border-radius: 6px !important;
                background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%) !important;
                box-shadow: none !important;
                break-inside: avoid !important;
                page-break-inside: avoid !important;
            }

            .grand-total span {
                font-size: 7px !important;
            }

            .grand-total strong {
                font-size: 12px !important;
            }

            .notes-card {
                margin-top: 6px !important;
                padding: 5px 8px !important;
                font-size: 7px !important;
                line-height: 1.3 !important;
                break-inside: avoid !important;
                page-break-inside: avoid !important;
            }

            .invoice-footer {
                margin-top: 8px !important;
                padding-top: 6px !important;
                font-size: 6px !important;
                line-height: 1.3 !important;
                break-inside: avoid !important;
                page-break-inside: avoid !important;
            }

            .thank-you {
                font-size: 10px !important;
                margin-bottom: 1px !important;
            }

            .footer-brand {
                margin-top: 2px !important;
            }

            .details-card,
            .payment-card,
            .summary-card,
            .notes-card,
            .grand-total,
            .invoice-header {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            a {
                text-decoration: none !important;
                color: inherit !important;
            }
        }
    </style>
</head>

<body>

@php
    $isGstBill = ($bill->billing_type ?? 'gst') === 'gst';
@endphp

<!-- ACTIONS -->
<div class="invoice-actions no-print">

    <div class="preview-label">
        <i class="fas fa-file-invoice mr-2" style="color:var(--violet);"></i>
        Invoice Preview
    </div>

    <div class="action-buttons">

        <button onclick="window.print()" class="btn btn-print">
            <i class="fas fa-print mr-2"></i>
            Print Invoice
        </button>

        <a href="{{ route('pos-billing.history') }}" class="btn btn-back">
            <i class="fas fa-arrow-left mr-2"></i>
            Back to History
        </a>

    </div>

</div>

<div class="invoice-paper">

    <!-- HEADER -->
    <div class="invoice-header">

        <div class="row align-items-center">

            <div class="col-md-7">

                <div class="brand-area">

                    <!-- SHOP LOGO FROM GENERAL SETTINGS -->
                    <div class="brand-logo">

                        @if(!empty($invoiceLogoUrl))
                            <img src="{{ $invoiceLogoUrl }}"
                                 alt="Shop Logo"
                                 class="invoice-shop-logo"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">

                            <i class="fas fa-paint-roller"
                               style="display:none;"></i>
                        @else
                            <i class="fas fa-paint-roller"></i>
                        @endif

                    </div>

                    <div>
                        <div class="brand-name">PAINT SHOP</div>
                        <div class="brand-caption">
                            Paint Shop Management System
                        </div>
                    </div>

                </div>

                @if($bill->branch)
                    <div class="branch-name">
                        <i class="fas fa-store"></i>
                        {{ $bill->branch->branch_name ?? $bill->branch->name ?? 'Branch' }}
                    </div>
                @endif

            </div>

            <div class="col-md-5 text-right">

                <div class="invoice-label">
                    {{ $isGstBill ? 'TAX INVOICE' : 'INVOICE' }}
                </div>

                <div class="invoice-number">
                    {{ $bill->invoice_number }}
                </div>

                <div class="invoice-meta">

                    <div>
                        <i class="far fa-calendar-alt"></i>
                        Date: {{ optional($bill->bill_date)->format('d M Y') }}
                    </div>

                    <div>
                        <i class="far fa-clock"></i>
                        Time: {{ optional($bill->completed_at)->format('h:i A') }}
                    </div>

                    <div>
                        <i class="far fa-calendar-check"></i>
                        Financial Year: {{ $bill->financial_year }}
                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- CONTENT -->
    <div class="invoice-content">

        <!-- TITLE -->
        <div class="invoice-title-row">

            <div>
                <div class="invoice-title">Invoice Details</div>
                <div class="invoice-subtitle">
                    Your purchase details and payment summary
                </div>
            </div>

            <div class="completed-badge">
                <i class="fas fa-check-circle mr-1"></i>
                COMPLETED
            </div>

        </div>

        <!-- CUSTOMER AND CONTRACTOR DETAILS -->
        <div class="row mb-2">

            <!-- CUSTOMER INFORMATION -->
            <div class="col-md-4 mb-2">

                <div class="details-card">

                    <div class="section-heading">
                        <i class="fas fa-user"></i>
                        Customer Information
                    </div>

                    <div class="customer-name">
                        {{ $bill->customer->name ?? 'Walk-in Customer' }}
                    </div>

                    @if($bill->customer)

                        @if($bill->customer->phone)
                            <div class="detail-line">
                                <i class="fas fa-phone"></i>
                                {{ $bill->customer->phone }}
                            </div>
                        @endif

                        @if($bill->customer->address)
                            <div class="detail-line">
                                <i class="fas fa-map-marker-alt"></i>
                                {{ $bill->customer->address }}
                            </div>
                        @endif

                    @endif

                </div>

            </div>

            <!-- CONTRACTOR INFORMATION -->
            <div class="col-md-4 mb-2">

                <div class="details-card">

                    <div class="section-heading">
                        <i class="fas fa-user-tie"></i>
                        Contractor Information
                    </div>

                    @if($bill->contractor)

                        <div class="contractor-name">
                            {{ $bill->contractor->name }}
                        </div>

                        @if($bill->contractor->contractor_code)
                            <div class="detail-line">
                                <i class="fas fa-id-badge"></i>
                                Code: {{ $bill->contractor->contractor_code }}
                            </div>
                        @endif

                        @if($bill->contractor->phone)
                            <div class="detail-line">
                                <i class="fas fa-phone"></i>
                                {{ $bill->contractor->phone }}
                            </div>
                        @endif

                        <div>
                            <span class="contractor-badge">
                                <i class="fas fa-check-circle mr-1"></i>
                                Linked to this sale
                            </span>
                        </div>

                    @else

                        <div class="no-contractor">
                            <i class="fas fa-user-slash mr-2"></i>
                            No Contractor Assigned
                        </div>

                    @endif

                </div>

            </div>

            <!-- INVOICE INFORMATION -->
            <div class="col-md-4 mb-2">

                <div class="details-card">

                    <div class="section-heading">
                        <i class="fas fa-file-alt"></i>
                        Invoice Information
                    </div>

                    <div class="detail-row">
                        <span>Invoice Number</span>
                        <strong>{{ $bill->invoice_number }}</strong>
                    </div>

                    <div class="detail-row">
                        <span>Payment Status</span>
                        <strong>
                            @if($bill->balance_due <= 0.01)
                                Paid
                            @elseif($bill->paid_amount > 0)
                                Partial
                            @else
                                Credit
                            @endif
                        </strong>
                    </div>

                    <div class="detail-row">
                        <span>Created By</span>
                        <strong>{{ $bill->completedBy->name ?? '-' }}</strong>
                    </div>

                    <div class="detail-row">
                        <span>Billing Type</span>
                        <strong>{{ $isGstBill ? 'GST Bill' : 'Non-GST Bill' }}</strong>
                    </div>

                    <div class="detail-row">
                        <span>Financial Year</span>
                        <strong>{{ $bill->financial_year }}</strong>
                    </div>

                </div>

            </div>

        </div>

        <!-- PRODUCT TABLE -->
        <div class="table-section">

            <div class="table-title">
                <i class="fas fa-box-open"></i>
                Purchased Products
            </div>

            <div class="table-wrapper">

                <table class="table invoice-table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product</th>

                            @if($isGstBill)
                                <th>HSN</th>
                            @endif

                            <th>Qty</th>
                            <th>Rate</th>
                            <th>Discount</th>

                            @if($isGstBill)
                                <th>GST %</th>
                                <th>Taxable</th>
                            @endif

                            <th class="text-right">Total</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($bill->items as $index => $item)

                            <tr>

                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <div class="product-name">
                                        {{ $item->product_name }}
                                    </div>

                                    @if($item->variant_name)
                                        <div class="product-sub">
                                            {{ $item->variant_name }}
                                        </div>
                                    @endif

                                    @if($item->sku)
                                        <div class="product-sub">
                                            SKU: {{ $item->sku }}
                                        </div>
                                    @endif
                                </td>

                                @if($isGstBill)
                                    <td>{{ $item->hsn_code ?? '-' }}</td>
                                @endif

                                <td>
                                    {{ number_format((float)$item->quantity, 3) }}
                                    {{ $item->unit }}
                                </td>

                                <td>
                                    {{ number_format($item->unit_price, 2) }}
                                </td>

                                <td>
                                    {{ number_format($item->discount_amount, 2) }}
                                </td>

                                @if($isGstBill)
                                    <td>
                                        {{ number_format($item->gst_rate, 2) }}%
                                    </td>

                                    <td>
                                        {{ number_format($item->taxable_amount, 2) }}
                                    </td>
                                @endif

                                <td class="text-right">
                                    <strong>
                                        {{ number_format($item->total_amount, 2) }}
                                    </strong>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

        <!-- PAYMENT AND SUMMARY -->
        <div class="row bottom-section">

            <div class="col-md-6 mb-2">

                <div class="payment-card">

                    <div class="section-heading">
                        <i class="fas fa-wallet"></i>
                        Payment Details
                    </div>

                    @forelse($bill->payments as $payment)

                        <div class="payment-row">

                            <div>
                                <strong>
                                    {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                                </strong>

                                @if($payment->transaction_reference)
                                    <div class="product-sub">
                                        Ref: {{ $payment->transaction_reference }}
                                    </div>
                                @endif
                            </div>

                            <strong>
                                ₹{{ number_format($payment->amount, 2) }}
                            </strong>

                        </div>

                    @empty

                        <div class="detail-line">
                            No payment received. Credit sale.
                        </div>

                    @endforelse

                    <div class="payment-row received-row">
                        <span>Total Received</span>
                        <strong>
                            ₹{{ number_format($bill->paid_amount, 2) }}
                        </strong>
                    </div>

                </div>

            </div>

            <div class="col-md-6 mb-2">

                <div class="summary-card">

                    <div class="section-heading">
                        <i class="fas fa-calculator"></i>
                        Invoice Summary
                    </div>

                    <div class="summary-row">
                        <span>Subtotal</span>
                        <strong>₹{{ number_format($bill->subtotal, 2) }}</strong>
                    </div>

                    <div class="summary-row">
                        <span>Line Discount</span>
                        <strong>₹{{ number_format($bill->line_discount_total, 2) }}</strong>
                    </div>

                    <div class="summary-row">
                        <span>Bill Discount</span>
                        <strong>₹{{ number_format($bill->bill_discount_amount, 2) }}</strong>
                    </div>

                    <div class="summary-row">
                        <span>Taxable Amount</span>
                        <strong>₹{{ number_format($bill->taxable_amount, 2) }}</strong>
                    </div>

                    @if($isGstBill)

                        <div class="summary-divider"></div>

                        <div class="summary-row">
                            <span>CGST</span>
                            <strong>₹{{ number_format($bill->cgst_amount, 2) }}</strong>
                        </div>

                        <div class="summary-row">
                            <span>SGST</span>
                            <strong>₹{{ number_format($bill->sgst_amount, 2) }}</strong>
                        </div>

                        <div class="summary-row">
                            <span>IGST</span>
                            <strong>₹{{ number_format($bill->igst_amount, 2) }}</strong>
                        </div>

                        <div class="summary-row">
                            <span>Total Tax</span>
                            <strong>₹{{ number_format($bill->tax_total, 2) }}</strong>
                        </div>

                    @endif

                    <div class="grand-total">
                        <span>GRAND TOTAL</span>
                        <strong>
                            ₹{{ number_format($bill->grand_total, 2) }}
                        </strong>
                    </div>

                    <div class="summary-row received-row">
                        <span>Amount Received</span>
                        <strong>
                            ₹{{ number_format($bill->paid_amount, 2) }}
                        </strong>
                    </div>

                    <div class="summary-row balance-row">
                        <span>Balance Due</span>
                        <strong>
                            ₹{{ number_format($bill->balance_due, 2) }}
                        </strong>
                    </div>

                </div>

            </div>

        </div>

        <!-- NOTES -->
        @if($bill->notes)

            <div class="notes-card">
                <strong>
                    <i class="fas fa-sticky-note mr-2"></i>
                    Notes:
                </strong>
                {{ $bill->notes }}
            </div>

        @endif

        <!-- FOOTER -->
        <div class="invoice-footer">

            <div class="thank-you">
                Thank You For Your Business!
            </div>

            We appreciate your trust and support.

            <div class="footer-brand">
                PAINT SHOP
            </div>

            <div>
                This is a computer-generated invoice.
            </div>

        </div>

    </div>

</div>

</body>
</html>