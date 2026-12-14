@extends('layouts.app')

@section('title', 'POS Billing')
@section('page_title', 'POS Billing')
@section('page_subtitle', 'Smart Point of Sale & Billing Management')

@section('content')
<style>

/* =========================================================
   ZAPPAINTPRO POS BILLING
   3D TACTILE STUDIO THEME
   Bootstrap 4 / AdminLTE Compatible
========================================================= */

.zp-pos {
    --ink: #13112b;
    --muted: #5c647d;
    --cyan: #06b6d4;
    --violet: #7c3aed;
    --magenta: #ec4899;
    --emerald: #10b981;
    --cobalt: #2563eb;
    --navy: #13112b;
    --navy-dark: #13112b;
    --navy-light: #241f5e;
    --blue: #2563eb;
    --blue-soft: #f5f7ff;
    --orange: #06b6d4;
    --line: #dde4ff;
    --canvas: #f8faff;
    color: var(--ink);
    font-family: 'DM Sans', 'Manrope', sans-serif;
    padding: 5px 0 26px;
}

.zp-pos * {
    box-sizing: border-box;
}

/* =========================
   3D STUDIO HERO BANNER
========================= */

.zp-pos .pos-hero {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 25px 28px;
    border-radius: 24px;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    color: #fff;
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    margin-bottom: 18px;
}

.zp-pos .pos-hero:before {
    content: "";
    position: absolute;
    width: 240px;
    height: 240px;
    border-radius: 50%;
    right: 115px;
    top: -120px;
    background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
    pointer-events: none;
}

.zp-pos .pos-hero:after {
    content: "";
    position: absolute;
    width: 200px;
    height: 200px;
    border-radius: 50%;
    right: -35px;
    bottom: -100px;
    background: radial-gradient(circle, rgba(236, 72, 153, 0.25), transparent 70%);
    pointer-events: none;
}

.zp-pos .hero-copy,
.zp-pos .hero-actions,
.zp-pos .history-actions {
    position: relative;
    z-index: 2;
}

.zp-pos .hero-kicker {
    display: inline-block;
    font-size: 10px;
    letter-spacing: 0.95px;
    font-weight: 800;
    color: #e0f7fa;
    background: linear-gradient(145deg, rgba(6, 182, 212, 0.22), rgba(124, 58, 237, 0.28));
    border: 1px solid rgba(255, 255, 255, 0.22);
    padding: 5px 11px;
    border-radius: 30px;
    text-transform: uppercase;
}

.zp-pos .pos-hero h2 {
    font-family: 'Manrope', sans-serif;
    font-size: 25px;
    font-weight: 800;
    letter-spacing: -0.4px;
    margin: 9px 0 4px;
    color: #fff;
}

.zp-pos .pos-hero p {
    font-size: 12.5px;
    color: #cbd5e1;
    margin: 0;
}

.zp-pos .hero-meta {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-top: 14px;
}

.zp-pos .hero-chip {
    font-size: 10.5px;
    font-weight: 700;
    padding: 6px 11px;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.11);
    border: 1px solid rgba(255, 255, 255, 0.18);
    color: #fff;
}

.zp-pos .history-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.zp-pos .history-actions .btn,
.zp-pos .hero-actions .btn {
    border-radius: 12px;
    font-size: 11px;
    font-weight: 800;
    padding: 10px 14px;
    transition: all 0.22s ease;
}

.zp-pos .history-actions .btn:hover,
.zp-pos .hero-actions .btn:hover {
    transform: translateY(-2px);
}

.zp-pos .btn-hero-white {
    background: linear-gradient(145deg, #ffffff, #f8faff);
    color: var(--ink);
    border: 1px solid rgba(255, 255, 255, 0.85);
    box-shadow: 0 8px 18px -6px rgba(0, 0, 0, 0.25);
}

.zp-pos .btn-hero-glass {
    background: rgba(255, 255, 255, 0.12);
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.25);
}

.zp-pos .history-actions .btn:not(.btn-hero-white):not(.btn-hero-glass) {
    background: linear-gradient(145deg, #ffffff, #f8faff);
    color: var(--ink);
    border: 1px solid rgba(255, 255, 255, 0.85);
    box-shadow: 0 8px 18px -6px rgba(0, 0, 0, 0.22);
}

/* =========================
   3D TACTILE GST MODE BAR
========================= */

.zp-pos .bill-type-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 14px 18px;
    background: linear-gradient(145deg, #ffffff 0%, #f5f7ff 100%);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 18px;
    margin-bottom: 18px;
    box-shadow:
        0 12px 26px -12px rgba(30, 27, 75, 0.12),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
}

.zp-pos .bill-type-label {
    font-family: 'Manrope', sans-serif;
    font-size: 12px;
    font-weight: 800;
    color: var(--ink);
}

.zp-pos .bill-type-options {
    display: flex;
    gap: 8px;
}

.zp-pos .tax-choice {
    border: 1px solid #dde4ff;
    border-radius: 11px;
    background: #ffffff;
    color: var(--muted);
    padding: 9px 16px;
    font-size: 11px;
    font-weight: 800;
    min-width: 120px;
    cursor: pointer;
    box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.08);
    transition: all 0.2s ease;
}

.zp-pos .tax-choice:hover {
    transform: translateY(-1px);
    color: var(--violet);
    border-color: #c7d2fe;
}

.zp-pos .tax-choice.active {
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    border-color: transparent;
    color: #fff;
    box-shadow:
        0 8px 18px -6px rgba(124, 58, 237, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
}

.zp-pos .tax-help {
    font-size: 11px;
    color: var(--muted);
}

/* =========================
   MAIN WORKSPACE & 3D PANELS
========================= */

.zp-pos .pos-workspace {
    display: grid;
    grid-template-columns:
        minmax(235px, .84fr)
        minmax(365px, 1.54fr)
        minmax(280px, .98fr);
    gap: 16px;
    align-items: stretch;
}

.zp-pos .pos-panel {
    background: rgba(255, 255, 255, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 22px;
    min-width: 0;
    overflow: hidden;
    box-shadow:
        0 16px 34px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
    display: flex;
    flex-direction: column;
}

.zp-pos .pos-panel-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 15px 17px;
    background: linear-gradient(125deg, #ffffff 0%, #f5f7ff 100%);
    border-bottom: 1px solid #e0e7ff;
}

.zp-pos .panel-title {
    font-family: 'Manrope', sans-serif;
    font-size: 13.5px;
    font-weight: 800;
    color: var(--ink);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.zp-pos .panel-title i {
    width: 34px;
    height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.45);
    box-shadow: 0 8px 16px -6px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
    color: #ffffff;
    border-radius: 11px;
    font-size: 13px;
}

.zp-pos .panel-caption {
    font-size: 9.5px;
    color: var(--muted);
    font-weight: 800;
    letter-spacing: 0.4px;
}

.zp-pos .pos-panel-body {
    padding: 16px;
    min-height: 0;
    flex: 1;
    background: linear-gradient(145deg, #ffffff 0%, #f8faff 100%);
}

.zp-pos .pos-label {
    display: block;
    font-size: 9.5px;
    font-weight: 800;
    letter-spacing: 0.65px;
    color: var(--muted);
    margin: 0 0 6px;
    text-transform: uppercase;
}

/* FORM ELEMENTS */

.zp-pos .form-control {
    height: 39px;
    border: 1px solid #dde4ff;
    border-radius: 11px;
    font-size: 11.5px;
    color: var(--ink);
    box-shadow: inset 0 2px 4px rgba(30, 27, 75, 0.03);
    background: #ffffff;
    transition: all 0.2s ease;
}

.zp-pos .form-control:hover {
    border-color: #c7d2fe;
}

.zp-pos .form-control:focus {
    border-color: var(--violet);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
    outline: none;
}

.zp-pos .form-control::placeholder {
    color: #94a3b8;
}

.zp-pos .field-wrap {
    margin-bottom: 13px;
}

.zp-pos .pos-customer-box {
    position: relative;
}

.zp-pos .customer-results {
    z-index: 1050;
    display: none;
    max-height: 230px;
    overflow: auto;
}

.zp-pos .list-group {
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid #dde4ff;
}

.zp-pos .list-group-item {
    font-size: 11px;
    padding: 10px 12px;
    border-color: #eef2ff;
    color: var(--ink);
}

.zp-pos .list-group-item:hover {
    background: #f5f7ff;
    color: var(--violet);
}

.zp-pos .selected-customer {
    padding: 9px 11px;
    background: linear-gradient(135deg, #f5f7ff 0%, #ede9fe 100%);
    border: 1px solid #ddd6fe;
    border-radius: 12px;
    font-size: 10.5px;
    color: var(--ink);
}

.zp-pos .btn-add-customer {
    border: 1px dashed #c7d2fe;
    background: linear-gradient(145deg, #ffffff, #f5f7ff);
    color: var(--violet);
    border-radius: 11px;
    font-size: 10.5px;
    font-weight: 800;
    padding: 9px;
    transition: all 0.2s ease;
}

.zp-pos .btn-add-customer:hover {
    background: #eef2ff;
    border-color: var(--violet);
    transform: translateY(-1px);
}

/* PRODUCT SEARCH */

.zp-pos .search-area {
    position: relative;
}

.zp-pos .search-area input {
    height: 44px;
    padding-left: 36px;
    padding-right: 72px;
    background: #ffffff;
}

.zp-pos .search-area .search-icon {
    position: absolute;
    left: 12px;
    top: 15px;
    color: var(--violet);
    font-size: 12px;
}

.zp-pos .search-shortcut {
    position: absolute;
    right: 9px;
    top: 11px;
    padding: 4px 8px;
    background: #f5f7ff;
    border: 1px solid #ddd6fe;
    color: var(--violet);
    border-radius: 7px;
    font-size: 8.5px;
    font-weight: 800;
}

.zp-pos .search-results {
    display: none;
    margin-top: 8px;
    max-height: 255px;
    overflow: auto;
    border: 1px solid #dde4ff;
    border-radius: 13px;
    background: #fff;
    box-shadow: 0 12px 24px -10px rgba(30, 27, 75, 0.14);
}

.zp-pos .search-result {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 10px 12px;
    border-bottom: 1px solid #eef2ff;
}

.zp-pos .search-result:last-child {
    border-bottom: 0;
}

.zp-pos .search-result:hover {
    background: #f8faff;
}

.zp-pos .result-name {
    font-size: 11px;
    font-weight: 800;
    color: var(--ink);
}

.zp-pos .result-meta,
.zp-pos .result-stock {
    font-size: 9.5px;
    color: var(--muted);
    margin-top: 3px;
}

.zp-pos .result-price {
    font-family: 'Manrope', sans-serif;
    font-size: 12.5px;
    font-weight: 800;
    color: var(--ink);
}

.zp-pos .search-result .btn-primary {
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    border: 0;
    border-radius: 8px;
    font-size: 9.5px;
    font-weight: 800;
}

.zp-pos .search-result .form-control {
    height: 30px;
    font-size: 10px;
}

.zp-pos .tool-pills {
    display: flex;
    gap: 7px;
    margin-top: 9px;
}

.zp-pos .tool-pills .btn {
    border: 1px solid #dde4ff;
    background: #ffffff;
    color: var(--ink);
    border-radius: 9px;
    font-size: 9.5px;
    font-weight: 800;
    padding: 7px 10px;
    box-shadow: 0 4px 10px -4px rgba(30, 27, 75, 0.08);
    transition: all 0.2s ease;
}

.zp-pos .tool-pills .btn:hover {
    background: #eef2ff;
    color: var(--violet);
    border-color: #c7d2fe;
}

/* CART TABLE */

.zp-pos .cart-panel {
    min-height: 560px;
}

.zp-pos .cart-panel .pos-panel-body {
    padding: 0;
    overflow: hidden;
    background: #ffffff;
}

.zp-pos .cart-panel .table-responsive {
    height: 100%;
    overflow: auto;
}

.zp-pos .cart-table {
    min-width: 600px;
    margin: 0;
}

.zp-pos .cart-table thead th {
    position: sticky;
    top: 0;
    z-index: 2;
    background: #f5f7ff;
    border: 0;
    border-bottom: 1px solid #dde4ff;
    color: var(--muted);
    padding: 13px 9px;
    font-size: 9px;
    letter-spacing: 0.65px;
    font-weight: 800;
    text-transform: uppercase;
    white-space: nowrap;
}

.zp-pos .cart-table td {
    padding: 11px 9px;
    border-top: 1px solid #eef2ff;
    vertical-align: middle;
    font-size: 10.5px;
    color: var(--muted);
    background: #ffffff;
}

.zp-pos .cart-table tbody tr:hover td {
    background: #f8faff;
}

.zp-pos .cart-name {
    font-size: 11px;
    font-weight: 800;
    color: var(--ink);
}

.zp-pos .cart-meta {
    font-size: 9px;
    color: var(--muted);
    margin-top: 3px;
}

.zp-pos .qty-control {
    display: flex;
    width: 84px;
    align-items: center;
    border: 1px solid #dde4ff;
    border-radius: 8px;
    overflow: hidden;
    background: #ffffff;
}

.zp-pos .qty-control button {
    width: 25px;
    height: 28px;
    border: 0;
    background: #f5f7ff;
    color: var(--violet);
    font-weight: 800;
    cursor: pointer;
}

.zp-pos .qty-control input {
    width: 34px;
    height: 28px;
    border: 0;
    text-align: center;
    font-size: 10.5px;
    font-weight: 800;
    color: var(--ink);
    outline: 0;
}

.zp-pos .discount-input {
    width: 64px;
    height: 30px;
    padding: 4px 6px;
    font-size: 10px;
    border-radius: 8px;
}

.zp-pos .remove-item,
.zp-pos .remove-payment {
    width: 29px;
    height: 29px;
    border: 1px solid #fbcfe8;
    border-radius: 8px;
    background: #fce7f3;
    color: #be185d;
    cursor: pointer;
    transition: all 0.18s ease;
}

.zp-pos .remove-item:hover,
.zp-pos .remove-payment:hover {
    background: #fbcfe8;
    color: #9d174d;
}

.zp-pos .empty-cart {
    text-align: center;
    padding: 75px 18px;
    color: var(--muted);
}

.zp-pos .empty-cart i {
    font-size: 28px;
    width: 68px;
    height: 68px;
    line-height: 68px;
    border-radius: 22px;
    background: linear-gradient(135deg, #06b6d4, #7c3aed);
    color: #ffffff;
    box-shadow: 0 12px 24px -8px rgba(124, 58, 237, 0.45), inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
    margin: 0 auto 14px;
}

.zp-pos .empty-cart h6 {
    font-family: 'Manrope', sans-serif;
    font-size: 13.5px;
    color: var(--ink);
    font-weight: 800;
    margin-bottom: 4px;
}

/* BILL SUMMARY */

.zp-pos .summary-block {
    padding: 15px;
    background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 18px;
    box-shadow:
        0 10px 22px -10px rgba(30, 27, 75, 0.12),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
}

.zp-pos .summary-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 7px 0;
    font-size: 11px;
    color: var(--muted);
    font-weight: 600;
}

.zp-pos .summary-row strong {
    color: var(--ink);
    font-size: 11.5px;
    font-weight: 800;
}

.zp-pos .pos-discount-controls {
    gap: 6px;
}

.zp-pos .pos-discount-controls .form-control {
    width: 66px;
    height: 31px;
    font-size: 10.5px;
    padding: 4px 7px;
    border-radius: 8px;
}

.zp-pos .grand-total {
    border-top: 1px dashed #c7d2fe;
    margin-top: 8px;
    padding-top: 12px;
    font-size: 12.5px;
    color: var(--ink);
    font-weight: 800;
}

.zp-pos .grand-total strong {
    font-family: 'Manrope', sans-serif;
    font-size: 22px;
    color: var(--ink);
    font-weight: 800;
}

/* PAYMENT */

.zp-pos .pos-payment-section {
    margin-top: 14px;
}

.zp-pos .payment-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 9px;
    gap: 6px;
}

.zp-pos .payment-row {
    padding: 11px 12px;
    border: 1px solid #dde4ff;
    background: #ffffff;
    border-radius: 14px;
    margin-bottom: 9px;
    box-shadow: 0 6px 14px -8px rgba(30, 27, 75, 0.08);
}

.zp-pos .payment-row-title {
    font-size: 10.5px;
    font-weight: 800;
    color: var(--ink);
}

.zp-pos .payment-row .form-control {
    height: 34px;
    font-size: 10.5px;
    border-radius: 9px;
}

.zp-pos .payment-summary {
    padding: 11px 14px;
    background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 15px;
    box-shadow:
        0 8px 18px -10px rgba(124, 58, 237, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
}

.zp-pos .payment-summary .summary-row {
    padding: 5px 0;
}

.zp-pos .balance-due {
    color: #be185d !important;
}

.zp-pos .credit-note {
    padding: 9px;
    background: #fef3c7;
    border: 1px solid #fde68a;
    border-radius: 10px;
    color: #b45309;
    font-size: 9.5px;
    line-height: 1.5;
}

.zp-pos .btn-add-payment {
    border: 1px solid #ddd6fe;
    background: linear-gradient(135deg, #f5f7ff 0%, #ede9fe 100%);
    color: var(--violet);
    border-radius: 8px;
    font-size: 9.5px;
    font-weight: 800;
    padding: 7px 10px;
    cursor: pointer;
}

.zp-pos .btn-credit {
    border: 1px solid #fde68a;
    background: #fef3c7;
    color: #b45309;
    border-radius: 8px;
    font-size: 9.5px;
    font-weight: 800;
    padding: 7px 10px;
    cursor: pointer;
}

.zp-pos .btn-hold {
    background: linear-gradient(145deg, #ffffff, #f8faff);
    border: 1px solid #dde4ff;
    color: var(--ink);
    box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
}

.zp-pos .btn-hold:hover {
    background: #eef2ff;
    color: var(--violet);
}

.zp-pos .btn-generate {
    background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
    border: 1px solid rgba(255, 255, 255, 0.28);
    color: #fff;
    box-shadow:
        0 10px 20px -6px rgba(37, 99, 235, 0.50),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.45),
        inset 0 -2px 4px rgba(30, 27, 75, 0.25);
}

.zp-pos .btn-generate:hover {
    color: #fff;
    box-shadow:
        0 14px 26px -6px rgba(124, 58, 237, 0.62),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
}

.zp-pos .pos-btn {
    border-radius: 12px;
    font-size: 11px;
    font-weight: 800;
    padding: 11px 12px;
    white-space: nowrap;
    cursor: pointer;
    transition: all 0.22s ease;
}

.zp-pos .pos-btn:hover:not(:disabled) {
    transform: translateY(-2px);
}

/* BOTTOM SHORTCUT BAR */

.zp-pos .pos-bottom-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-top: 16px;
    flex-wrap: wrap;
}

.zp-pos .shortcut-bar {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
    padding: 10px 15px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    border-radius: 14px;
    background: rgba(255, 255, 255, 0.94);
    box-shadow: 0 8px 20px -10px rgba(30, 27, 75, 0.12);
    color: var(--muted);
    font-size: 10px;
    font-weight: 600;
}

.zp-pos kbd {
    padding: 3px 7px;
    border-radius: 6px;
    background: #f5f7ff;
    border: 1px solid #ddd6fe;
    color: var(--violet);
    font-size: 9.5px;
    font-weight: 800;
}

.zp-pos button:disabled {
    opacity: .55;
    cursor: not-allowed;
}

/* RESPONSIVE */

@media(max-width:1199px) {
    .zp-pos .pos-workspace {
        grid-template-columns:
            minmax(220px,.8fr)
            minmax(340px,1.3fr);
    }

    .zp-pos .summary-panel {
        grid-column: 1 / -1;
    }

    .zp-pos .summary-panel .pos-panel-body {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .zp-pos .summary-panel .pos-payment-section {
        margin-top: 0;
    }
}

@media(max-width:767px) {
    .zp-pos .pos-hero {
        align-items: flex-start;
        padding: 20px;
        border-radius: 20px;
        flex-direction: column;
    }

    .zp-pos .pos-hero h2 {
        font-size: 20px;
    }

    .zp-pos .history-actions {
        width: 100%;
    }

    .zp-pos .history-actions .btn {
        flex: 1;
    }

    .zp-pos .bill-type-bar {
        align-items: flex-start;
        flex-direction: column;
    }

    .zp-pos .bill-type-options {
        width: 100%;
    }

    .zp-pos .tax-choice {
        flex: 1;
        min-width: 0;
        padding: 8px 5px;
    }

    .zp-pos .pos-workspace {
        display: flex;
        flex-direction: column;
    }

    .zp-pos .pos-panel {
        min-height: 0;
    }

    .zp-pos .cart-panel {
        min-height: 330px;
    }

    .zp-pos .cart-panel .table-responsive {
        max-height: 360px;
    }

    .zp-pos .summary-panel .pos-panel-body {
        display: block;
    }

    .zp-pos .summary-panel .pos-payment-section {
        margin-top: 12px;
    }

    .zp-pos .pos-bottom-bar {
        align-items: stretch;
    }

    .zp-pos .shortcut-bar {
        width: 100%;
        justify-content: space-between;
        gap: 8px;
    }

    .zp-pos .shortcut-bar span {
        font-size: 8.5px;
    }
}

@media(max-width:420px) {
    .zp-pos .history-actions .btn {
        font-size: 9px;
        padding: 8px 6px;
    }

    .zp-pos .pos-panel-body {
        padding: 12px;
    }

    .zp-pos .shortcut-bar {
        flex-direction: column;
    }
}
</style>

<div class="zp-pos">
    <div class="pos-hero">
        <div class="hero-copy">
            <div class="hero-kicker"><i class="fas fa-store mr-1"></i> ZapPaintPro • Point of Sale</div>
            <h2>New Sales Checkout</h2>
            <p>Build the customer order, review products and complete payment in one place.</p>
            <div class="hero-meta">
                <span class="hero-chip"><i class="far fa-calendar-alt mr-1"></i>{{ now()->format('d M Y') }}</span>
                <span class="hero-chip"><i class="fas fa-file-invoice mr-1"></i>Invoice Auto Generated</span>
                <span class="hero-chip"><i class="fas fa-code-branch mr-1"></i>Current Branch</span>
            </div>
        </div>

        <div class="history-actions">
            <button type="button" class="btn btn-hero-white" id="newBillBtn"><i class="fas fa-plus mr-1"></i> New Bill</button>
            <button type="button" class="btn btn-hero-glass" id="heldBillsBtn"><i class="fas fa-pause-circle mr-1"></i> Held Bills</button>
            <button type="button" class="btn pos-btn" id="printLastInvoiceBtn"><i class="fas fa-print mr-1"></i> Last Invoice</button>
            <button type="button" class="btn pos-btn" id="billingHistoryBtn"><i class="fas fa-history mr-1"></i> Billing History</button>
        </div>
    </div>

    <div class="bill-type-bar">
        <div>
            <div class="bill-type-label"><i class="fas fa-receipt mr-1" style="color:var(--violet);"></i> Choose invoice tax mode</div>
            <div class="tax-help mt-1" id="taxModeHelp">GST will be calculated using each selected product's GST rate.</div>
        </div>
        <div class="bill-type-options">
            <button type="button" class="tax-choice active" id="gstBillBtn" data-type="gst"><i class="fas fa-check-circle mr-1"></i> GST Bill</button>
            <button type="button" class="tax-choice" id="nonGstBillBtn" data-type="non_gst"><i class="far fa-circle mr-1"></i> Non-GST Bill</button>
            <select id="billingType" class="d-none" aria-label="Billing type"><option value="gst" selected>GST Bill</option><option value="non_gst">Non-GST Bill</option></select>
        </div>
    </div>

    <div class="pos-workspace">
        {{-- CUSTOMER AND PRODUCT SEARCH --}}
        <section class="pos-panel">
            <div class="pos-panel-head"><h6 class="panel-title"><i class="fas fa-user-circle"></i> Customer & Products</h6><span class="panel-caption">STEP 01</span></div>
            <div class="pos-panel-body">
                <div class="field-wrap pos-customer-box">
                    <label class="pos-label">Customer name / mobile</label>
                    <input type="text" id="posCustomerSearch" class="form-control" placeholder="Search customer..." autocomplete="off">
                    <input type="hidden" id="selectedCustomerId">
                    <div id="posCustomerResults" class="list-group position-absolute w-100 shadow customer-results"></div>
                    <div id="selectedCustomerInfo" class="selected-customer mt-2" style="display:none;"></div>
                </div>
                <div class="field-wrap pos-contractor-box">
                    <label class="pos-label"><i class="fas fa-user-tie mr-1"></i> Contractor / Referral</label>
                    <select id="selectedContractorId" class="form-control">
                        <option value="">No Contractor</option>
                        @foreach($contractors as $contractor)
                            <option value="{{ $contractor->id }}">{{ $contractor->name }}@if($contractor->contractor_code) ({{ $contractor->contractor_code }})@endif</option>
                        @endforeach
                    </select>
                </div>
                <button type="button" class="btn btn-add-customer btn-block" id="addNewCustomerBtn"><i class="fas fa-user-plus mr-1"></i> Add New Customer</button>
                <div class="mt-3 mb-2 d-flex align-items-center justify-content-between">
                    <label class="pos-label mb-0"><i class="fas fa-search mr-1"></i> Find a product</label>
                    <span class="panel-caption">SKU • Barcode • Shade</span>
                </div>
                <div class="search-area">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="posProductSearch" class="form-control" placeholder="Product name, SKU or barcode..." autocomplete="off">
                    <span class="search-shortcut">F2 SEARCH</span>
                </div>
                <div id="posSearchResults" class="search-results"></div>
                <div class="tool-pills">
                    <button type="button" class="btn" onclick="document.getElementById('posProductSearch').focus()"><i class="fas fa-barcode mr-1"></i> Barcode</button>
                    <button type="button" class="btn" onclick="document.getElementById('posProductSearch').focus()"><i class="fas fa-palette mr-1"></i> Colour Shade</button>
                </div>
            </div>
        </section>

        {{-- CART --}}
        <section class="pos-panel cart-panel">
            <div class="pos-panel-head">
                <h6 class="panel-title"><i class="fas fa-shopping-basket"></i> Order Basket <span class="badge" id="cartCount" style="background:linear-gradient(135deg,#10b981,#059669);color:#fff;border-radius:30px;padding:4px 9px;">0</span></h6>
                <button type="button" class="btn btn-sm" id="clearCartBtn" style="font-size:10px;font-weight:800;border-radius:9px;padding:6px 10px;background:#fce7f3;color:#be185d;border:1px solid #fbcfe8;"><i class="fas fa-trash-alt mr-1"></i> Clear basket</button>
            </div>
            <div class="pos-panel-body">
                <div class="table-responsive">
                    <table class="table cart-table">
                        <thead><tr><th>PRODUCT</th><th>QUANTITY</th><th>UNIT</th><th>RATE</th><th>DISC %</th><th class="gst-column">GST</th><th>LINE TOTAL</th><th></th></tr></thead>
                        <tbody id="cartBody"><tr><td colspan="8"><div class="empty-cart"><i class="fas fa-box-open d-block"></i><h6>Your basket is waiting</h6><small>Search for a paint or product and add it here.</small></div></td></tr></tbody>
                    </table>
                </div>
            </div>
        </section>

        {{-- BILL SUMMARY AND PAYMENT --}}
        <section class="pos-panel summary-panel">
            <div class="pos-panel-head"><h6 class="panel-title"><i class="fas fa-calculator"></i> Bill Total & Payment</h6><span class="panel-caption">STEP 02</span></div>
            <div class="pos-panel-body">
                <div>
                    <div class="summary-block">
                        <div class="summary-row"><span>Item Subtotal</span><strong id="subtotal">₹ 0.00</strong></div>
                        <div class="summary-row"><span>Bill Discount</span><div class="d-flex align-items-center pos-discount-controls"><input type="number" id="billDiscount" class="form-control" min="0" value="0" placeholder="0" aria-label="Bill discount"><select id="billDiscountType" class="form-control" aria-label="Discount type"><option value="flat">₹</option><option value="percent">%</option></select></div></div>
                        <div class="summary-row gst-summary-row"><span>GST Amount</span><strong id="taxTotal">₹ 0.00</strong></div>
                        <div class="summary-row grand-total"><span>Payable Total</span><strong id="grandTotal">₹ 0.00</strong></div>
                        <span id="lineDiscount" class="d-none">₹ 0.00</span><span id="cgst" class="d-none">₹ 0.00</span><span id="sgst" class="d-none">₹ 0.00</span><span id="igst" class="d-none">₹ 0.00</span>
                    </div>
                </div>
                <div class="pos-payment-section">
                    <div class="payment-heading"><div><label class="pos-label mb-0">Payment entries</label><small class="panel-caption">Cash, UPI, card or split payment</small></div><button type="button" class="btn-add-payment" id="addPaymentBtn"><i class="fas fa-plus mr-1"></i> Add method</button></div>
                    <div id="paymentRows"></div>
                    <div class="d-flex align-items-center justify-content-between mb-2"><button type="button" class="btn-credit" id="creditSaleBtn"><i class="fas fa-wallet mr-1"></i> Make Credit Sale</button><span class="panel-caption">Pay later</span></div>
                    <div class="payment-summary">
                        <div class="summary-row"><span>Amount Received</span><strong id="totalReceived">₹ 0.00</strong></div>
                        <div class="summary-row"><span>Balance Due</span><strong id="balanceDue" class="balance-due">₹ 0.00</strong></div>
                        <span id="paymentGrandTotal" class="d-none">₹ 0.00</span><span id="paymentStatusText" class="d-none">Unpaid</span>
                    </div>
                    <button type="button" id="holdBillBtn" class="btn btn-hold btn-block pos-btn mt-2"><i class="fas fa-pause-circle mr-1"></i> Save as Held Bill</button>
                    <button type="button" id="completeBillBtn" class="btn btn-generate btn-block pos-btn mt-2"><i class="fas fa-check-circle mr-1"></i> Complete & Generate Invoice</button>
                </div>
            </div>
        </section>
    </div>

    <div class="pos-bottom-bar">
        <div class="shortcut-bar"><span><kbd>F2</kbd> Search product</span><span><kbd>F4</kbd> Payment</span><span><kbd>F8</kbd> Hold bill</span><span><kbd>Esc</kbd> Close search</span></div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ==========================================
       ELEMENTS AND STATE
    ========================================== */

    const searchInput = document.getElementById('posProductSearch');
    const resultsBox = document.getElementById('posSearchResults');
    const cartBody = document.getElementById('cartBody');

    const billingTypeSelect = document.getElementById('billingType');

    function isGSTBill() {
        return billingTypeSelect.value === 'gst';
    }

    function syncBillingTypeUI() {
        const gstEnabled = isGSTBill();

        document.querySelectorAll('.gst-summary-row').forEach(row => {
            row.style.display = gstEnabled ? '' : 'none';
        });

        document.querySelectorAll('.gst-column').forEach(column => {
            column.style.display = gstEnabled ? '' : 'none';
        });

        const gstButton = document.getElementById('gstBillBtn');
        const nonGstButton = document.getElementById('nonGstBillBtn');
        const help = document.getElementById('taxModeHelp');

        gstButton.classList.toggle('active', gstEnabled);
        nonGstButton.classList.toggle('active', !gstEnabled);

        gstButton.innerHTML = gstEnabled
            ? '<i class="fas fa-check-circle mr-1"></i> GST Bill'
            : '<i class="far fa-circle mr-1"></i> GST Bill';

        nonGstButton.innerHTML = !gstEnabled
            ? '<i class="fas fa-check-circle mr-1"></i> Non-GST Bill'
            : '<i class="far fa-circle mr-1"></i> Non-GST Bill';

        help.innerHTML = gstEnabled
            ? '<i class="fas fa-info-circle mr-1" style="color:var(--violet);"></i> GST will be calculated using each selected product\'s GST rate.'
            : '<i class="fas fa-info-circle mr-1" style="color:var(--emerald);"></i> Non-GST bill selected. No GST will be charged or displayed.';
    }

    const customerSearchInput = document.getElementById('posCustomerSearch');
    const customerResults = document.getElementById('posCustomerResults');
    const selectedCustomerIdInput = document.getElementById('selectedCustomerId');
    const selectedCustomerInfo = document.getElementById('selectedCustomerInfo');

    const paymentRows = document.getElementById('paymentRows');

    let cart = [];
    let timer = null;
    let customerTimer = null;
    let currentPOSBillId = null;
    let lastCompletedInvoice = null;

    let payments = [
        { method: 'cash', amount: '', reference: '' }
    ];

    const money = value => '₹ ' + Number(value || 0).toFixed(2);
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    /* ==========================================
       API REQUEST
    ========================================== */

    async function posRequest(url, method = 'GET', data = null) {

        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        )?.getAttribute('content');

        if (!csrfToken) {
            throw new Error(
                'CSRF token not found. Please check layouts/app.blade.php'
            );
        }

        const options = {
            method: method,
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            }
        };

        if (data !== null) {
            options.body = JSON.stringify(data);
        }

        const response = await fetch(url, options);

        let result;

        try {
            result = await response.json();
        } catch (error) {
            throw new Error('Invalid server response.');
        }

        if (!response.ok) {
            const message = result.message ||
                Object.values(result.errors || {}).flat().join('\n') ||
                'Something went wrong.';

            throw new Error(message);
        }

        return result;
    }

    /* ==========================================
       CUSTOMER SEARCH
    ========================================== */

    customerSearchInput.addEventListener('input', function () {

        clearTimeout(customerTimer);

        const keyword = this.value.trim();

        selectedCustomerIdInput.value = '';
        selectedCustomerInfo.style.display = 'none';

        if (keyword.length < 2) {
            customerResults.style.display = 'none';
            return;
        }

        customerTimer = setTimeout(async () => {

            try {
                const result = await posRequest(
                    "{{ route('pos-billing.search-customers') }}?q=" +
                    encodeURIComponent(keyword)
                );

                customerResults.innerHTML = '';

                if (!result.customers || !result.customers.length) {
                    customerResults.innerHTML = `
                        <div class="list-group-item text-muted">
                            No customer found
                        </div>
                    `;
                } else {

                    result.customers.forEach(customer => {

                        const button = document.createElement('button');
                        button.type = 'button';
                        button.className = 'list-group-item list-group-item-action';

                        button.innerHTML = `
                            <strong>${escapeHtml(customer.name)}</strong>
                            <br>
                            <small>
                                ${escapeHtml(customer.phone || '-')}
                                | ${escapeHtml(customer.customer_code || '')}
                            </small>
                        `;

                        button.addEventListener('click', function () {

                            selectedCustomerIdInput.value = customer.id;
                            customerSearchInput.value = customer.name;

                            selectedCustomerInfo.innerHTML = `
                                <div class="alert alert-light border mb-0">
                                    <strong>${escapeHtml(customer.name)}</strong>
                                    <div class="small text-muted">
                                        Phone: ${escapeHtml(customer.phone || '-')}
                                    </div>
                                    <div class="small">
                                        Outstanding: ${money(customer.outstanding)}
                                    </div>
                                    <div class="small">
                                        Credit Limit: ${money(customer.credit_limit)}
                                    </div>
                                </div>
                            `;

                            selectedCustomerInfo.style.display = 'block';
                            customerResults.style.display = 'none';
                        });

                        customerResults.appendChild(button);
                    });
                }

                customerResults.style.display = 'block';

            } catch (error) {
                console.error('Customer search:', error);
                customerResults.innerHTML = `
                    <div class="list-group-item text-danger">
                        Unable to search customers
                    </div>
                `;
                customerResults.style.display = 'block';
            }

        }, 300);
    });

    /* ==========================================
       PRODUCT SEARCH
    ========================================== */

    function searchProducts(keyword) {

        clearTimeout(timer);

        if (keyword.length < 2) {
            resultsBox.style.display = 'none';
            resultsBox.innerHTML = '';
            return;
        }

        resultsBox.style.display = 'block';
        resultsBox.innerHTML =
            '<div class="p-3 text-muted">Searching products...</div>';

        timer = setTimeout(async () => {

            try {
                const result = await posRequest(
                    "{{ route('pos-billing.search-products') }}?q=" +
                    encodeURIComponent(keyword)
                );

                renderResults(result.products || []);

            } catch (error) {
                resultsBox.innerHTML = `
                    <div class="p-3 text-danger">
                        ${escapeHtml(error.message)}
                    </div>
                `;
            }

        }, 300);
    }

    function renderResults(products) {

        resultsBox.innerHTML = '';

        if (!products.length) {
            resultsBox.innerHTML = `
                <div class="p-3 text-muted text-center">
                    No products found
                </div>
            `;
            return;
        }

        products.forEach(product => {

            const row = document.createElement('div');
            row.className = 'search-result';

            const variants = product.variants || [];

            const variantSelect = variants.length
                ? `
                    <select class="form-control form-control-sm mt-2 variant-choice">
                        <option value="">Main Product</option>
                        ${variants.map((variant, index) => `
                            <option value="${index}">
                                ${escapeHtml(variant.variant_name)}
                                ${variant.size ? ' - ' + escapeHtml(variant.size) : ''}
                                ${variant.shade ? ' - ' + escapeHtml(variant.shade) : ''}
                            </option>
                        `).join('')}
                    </select>
                `
                : '';

            row.innerHTML = `
                <div style="min-width:0;flex:1">
                    <div class="result-name">${escapeHtml(product.product_name)}</div>
                    <div class="result-meta">
                        SKU: ${escapeHtml(product.sku || '-')}
                        | ${escapeHtml(product.brand || 'No Brand')}
                    </div>
                    ${variantSelect}
                </div>
                <div class="text-right">
                    <div class="result-price">${money(product.selling_price)}</div>
                    <div class="result-stock">
                        Stock: ${escapeHtml(product.stock_quantity)}
                        ${escapeHtml(product.unit)}
                    </div>
                    <button type="button" class="btn btn-sm btn-primary mt-2 add-product">
                        <i class="fas fa-plus"></i> Add
                    </button>
                </div>
            `;

            row.querySelector('.add-product').addEventListener('click', function () {

                const choice = row.querySelector('.variant-choice');

                const variant = choice && choice.value !== ''
                    ? variants[Number(choice.value)]
                    : null;

                addToCart(product, variant);

                searchInput.value = '';
                resultsBox.style.display = 'none';
                resultsBox.innerHTML = '';
                searchInput.focus();
            });

            resultsBox.appendChild(row);
        });
    }

    /* ==========================================
       ADD PRODUCT TO CART
    ========================================== */

    function addToCart(product, variant = null) {

        const id = variant
            ? 'variant-' + variant.id
            : 'product-' + product.id;

        const existing = cart.find(item => item.key === id);

        if (existing) {
            existing.qty++;
        } else {

            const source = variant || product;

            cart.push({
                key: id,
                productId: product.id,
                variantId: variant ? variant.id : null,
                name: product.product_name,
                variantName: variant ? variant.variant_name : '',
                shade: variant ? variant.shade : '',
                unit: product.unit || 'Piece',
                price: Number(source.selling_price || product.selling_price || 0),
                gst: Number(product.gst_rate || 0),
                stock: Number(source.stock_quantity || product.stock_quantity || 0),
                qty: 1,
                discount: 0
            });
        }

        renderCart();
    }

    /* ==========================================
       RENDER CART
    ========================================== */

    function renderCart() {

        cartBody.innerHTML = '';

        const gstEnabled = isGSTBill();

        if (!cart.length) {
            cartBody.innerHTML = `
                <tr>
                    <td colspan="${gstEnabled ? 8 : 7}">
                        <div class="empty-cart">
                            <i class="fas fa-shopping-basket d-block"></i>
                            <h6 class="font-weight-bold">Your cart is empty</h6>
                            <small>Search and add products to start billing.</small>
                        </div>
                    </td>
                </tr>
            `;
        }

        cart.forEach((item, index) => {

            const row = document.createElement('tr');

            row.innerHTML = `
                <td>
                    <div class="cart-name">${escapeHtml(item.name)}</div>
                    <div class="cart-meta">
                        ${escapeHtml(item.variantName)}
                        ${escapeHtml(item.shade)}
                    </div>
                </td>

                <td>
                    <div class="qty-control">
                        <button type="button" class="qty-minus">−</button>
                        <input type="number" class="qty-value"
                               min="0.01" step="0.01" value="${item.qty}">
                        <button type="button" class="qty-plus">+</button>
                    </div>
                </td>

                <td>${escapeHtml(item.unit)}</td>

                <td>${money(item.price)}</td>

                <td>
                    <input type="number" min="0" max="100" step="0.01"
                           class="form-control discount-input item-discount"
                           value="${item.discount}">
                </td>

                ${gstEnabled ? `<td class="gst-column">${item.gst}%</td>` : ''}

                <td class="font-weight-bold" style="color:var(--ink);">
                    ${money(item.qty * item.price * (1 - item.discount / 100))}
                </td>

                <td>
                    <button type="button" class="remove-item">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            `;

            row.querySelector('.qty-minus').onclick = () => {
                item.qty = Math.max(0.01, Number((item.qty - 1).toFixed(2)));
                renderCart();
            };

            row.querySelector('.qty-plus').onclick = () => {
                item.qty = Number((item.qty + 1).toFixed(2));
                renderCart();
            };

            row.querySelector('.qty-value').onchange = event => {
                item.qty = Math.max(0.01, Number(event.target.value) || 0.01);
                renderCart();
            };

            row.querySelector('.item-discount').onchange = event => {
                item.discount = Math.min(
                    100,
                    Math.max(0, Number(event.target.value) || 0)
                );
                renderCart();
            };

            row.querySelector('.remove-item').onclick = () => {
                cart.splice(index, 1);
                renderCart();
            };

            cartBody.appendChild(row);
        });

        document.getElementById('cartCount').textContent = cart.length;

        calculateTotals();
    }

    /* ==========================================
       PAYMENT ROWS
    ========================================== */

    function renderPaymentRows() {

        paymentRows.innerHTML = '';

        if (!payments.length) {
            paymentRows.innerHTML = `
                <div class="text-center text-muted border rounded p-3 mb-3">
                    <i class="fas fa-wallet fa-2x mb-2"></i>
                    <div class="font-weight-bold">Credit Sale</div>
                    <small>No payment received. Entire bill amount will be due.</small>
                </div>
            `;
        }

        payments.forEach((payment, index) => {

            const row = document.createElement('div');
            row.className = 'payment-row';

            row.innerHTML = `
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="payment-row-title">
                        <i class="fas fa-money-check-alt mr-1" style="color:var(--violet);"></i>
                        Payment ${index + 1}
                    </span>
                    <button type="button" class="remove-payment"
                            title="Remove payment">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="row">
                    <div class="col-6 mb-2">
                        <label class="pos-label">METHOD</label>
                        <select class="form-control payment-method">
                            <option value="cash" ${payment.method === 'cash' ? 'selected' : ''}>Cash</option>
                            <option value="upi" ${payment.method === 'upi' ? 'selected' : ''}>UPI</option>
                            <option value="card" ${payment.method === 'card' ? 'selected' : ''}>Card</option>
                            <option value="bank_transfer" ${payment.method === 'bank_transfer' ? 'selected' : ''}>Bank Transfer</option>
                        </select>
                    </div>

                    <div class="col-6 mb-2">
                        <label class="pos-label">AMOUNT (₹)</label>
                        <input type="number" min="0" step="0.01"
                               class="form-control payment-amount"
                               placeholder="Enter amount"
                               value="${escapeHtml(payment.amount)}">
                    </div>

                    <div class="col-12">
                        <label class="pos-label">TRANSACTION REFERENCE (OPTIONAL)</label>
                        <input type="text" maxlength="100"
                               class="form-control payment-reference"
                               placeholder="UPI transaction ID / reference number"
                               value="${escapeHtml(payment.reference)}">
                    </div>
                </div>
            `;

            row.querySelector('.payment-method').addEventListener('change', event => {
                payments[index].method = event.target.value;
            });

            row.querySelector('.payment-amount').addEventListener('input', event => {
                payments[index].amount = event.target.value;
                updatePaymentSummary();
            });

            row.querySelector('.payment-reference').addEventListener('input', event => {
                payments[index].reference = event.target.value;
            });

            row.querySelector('.remove-payment').addEventListener('click', () => {
                payments.splice(index, 1);
                renderPaymentRows();
                updatePaymentSummary();
            });

            paymentRows.appendChild(row);
        });

        document.getElementById('addPaymentBtn').disabled = payments.length >= 4;
    }

    function getTotalReceived() {
        return payments.reduce((total, payment) => {
            return total + Math.max(0, Number(payment.amount) || 0);
        }, 0);
    }

    function updatePaymentSummary() {

        const grandTotal = calculateTotals(false);
        const received = getTotalReceived();
        const due = Math.max(0, grandTotal - received);

        document.getElementById('paymentGrandTotal').textContent = money(grandTotal);
        document.getElementById('totalReceived').textContent = money(received);
        document.getElementById('balanceDue').textContent = money(due);

        const status = document.getElementById('paymentStatusText');

        if (grandTotal <= 0) {
            status.textContent = 'Unpaid';
            status.className = 'text-muted';
        } else if (received <= 0) {
            status.textContent = 'Credit';
            status.className = 'text-warning';
        } else if (received + 0.01 < grandTotal) {
            status.textContent = 'Partial';
            status.className = 'text-warning';
        } else {
            status.textContent = 'Paid';
            status.className = 'text-success';
        }

        return { grandTotal, received, due };
    }

    document.getElementById('addPaymentBtn').addEventListener('click', function () {

        if (payments.length >= 4) {
            alert('Maximum 4 payment methods are allowed.');
            return;
        }

        payments.push({
            method: 'upi',
            amount: '',
            reference: ''
        });

        renderPaymentRows();
        updatePaymentSummary();
    });

    document.getElementById('creditSaleBtn').addEventListener('click', function () {

        if (payments.length && !confirm('Remove all payment entries and mark this bill as credit?')) {
            return;
        }

        payments = [];
        renderPaymentRows();
        updatePaymentSummary();
    });

    /* ==========================================
       TOTAL CALCULATION - UI PREVIEW
    ========================================== */

    function calculateTotals(updatePayments = true) {

        let subtotal = 0;
        let lineDiscount = 0;
        let tax = 0;

        const gstEnabled = isGSTBill();

        cart.forEach(item => {

            const gross = item.qty * item.price;
            const discount = gross * item.discount / 100;

            subtotal += gross;
            lineDiscount += discount;

            if (gstEnabled) {
                tax += (gross - discount) * item.gst / 100;
            }
        });

        const billInput = document.getElementById('billDiscount');

        const billValue = Math.max(0, Number(billInput.value) || 0);
        const billType = document.getElementById('billDiscountType').value;

        const afterLine = subtotal - lineDiscount;

        const billDiscount = Math.min(
            afterLine,
            billType === 'percent'
                ? afterLine * Math.min(100, billValue) / 100
                : billValue
        );

        const finalTotal = Math.max(0, afterLine - billDiscount + tax);

        document.getElementById('subtotal').textContent = money(subtotal);
        document.getElementById('lineDiscount').textContent = money(lineDiscount);

        document.getElementById('taxTotal').textContent = money(tax);

        document.getElementById('cgst').textContent = money(gstEnabled ? tax / 2 : 0);
        document.getElementById('sgst').textContent = money(gstEnabled ? tax / 2 : 0);
        document.getElementById('igst').textContent = money(0);

        document.getElementById('grandTotal').textContent = money(finalTotal);

        if (updatePayments) {
            updatePaymentSummary();
        }

        return finalTotal;
    }

    /* ==========================================
       BILL PAYLOAD
    ========================================== */

    function getPOSBillPayload() {

        return {
            bill_id: currentPOSBillId,
            billing_type: billingTypeSelect.value,
            customer_id: selectedCustomerIdInput.value || null,
            contractor_id: document.getElementById('selectedContractorId').value || null,
            notes: '',

            bill_discount_type:
                document.getElementById('billDiscountType').value === 'flat'
                    ? 'fixed'
                    : 'percentage',

            bill_discount_value: Number(
                document.getElementById('billDiscount').value || 0
            ),

            items: cart.map(item => ({
                product_id: item.productId,
                variant_id: item.variantId || null,
                quantity: Number(item.qty),

                discount_type: item.discount > 0
                    ? 'percentage'
                    : null,

                discount_value: Number(item.discount || 0)
            }))
        };
    }

    /* ==========================================
       RESET CUSTOMER
    ========================================== */

    function resetCustomer() {
        selectedCustomerIdInput.value = '';
        customerSearchInput.value = '';
        selectedCustomerInfo.innerHTML = '';
        selectedCustomerInfo.style.display = 'none';
        customerResults.style.display = 'none';
    }

    /* ==========================================
       RESET CONTRACTOR
    ========================================== */

    function resetContractor() {
        const contractorSelect = document.getElementById('selectedContractorId');

        if (contractorSelect) {
            contractorSelect.value = '';
        }
    }

    /* ==========================================
       RESET PAYMENT
    ========================================== */

    function resetPayments() {
        payments = [
            { method: 'cash', amount: '', reference: '' }
        ];
        renderPaymentRows();
        updatePaymentSummary();
    }

    /* ==========================================
       HOLD BILL
    ========================================== */

    document.getElementById('holdBillBtn').onclick = async function () {

        if (!cart.length) {
            alert('Please add products before holding the bill.');
            return;
        }

        const button = this;
        button.disabled = true;

        try {

            const result = await posRequest(
                "{{ route('pos-billing.hold') }}",
                'POST',
                getPOSBillPayload()
            );

            currentPOSBillId = result.bill_id;

            alert(
                'Bill held successfully!\nInvoice: ' +
                result.invoice_number
            );

        } catch (error) {
            alert(error.message);
        } finally {
            button.disabled = false;
        }
    };

    /* ==========================================
       VIEW HELD BILLS
    ========================================== */

    document.getElementById('heldBillsBtn').onclick = async function () {

        try {

            const result = await posRequest(
                "{{ route('pos-billing.held-bills') }}"
            );

            if (!result.bills || !result.bills.length) {
                alert('No held bills found.');
                return;
            }

            const list = result.bills.map(bill =>
                `ID: ${bill.id} | ${bill.invoice_number} | ₹${bill.grand_total}`
            ).join('\n');

            const selectedId = prompt(
                'HELD BILLS\n\n' + list +
                '\n\nEnter Bill ID to resume:'
            );

            if (!selectedId) return;

            await resumePOSBill(selectedId);

        } catch (error) {
            alert(error.message);
        }
    };

    /* ==========================================
       RESUME BILL
    ========================================== */

    async function resumePOSBill(id) {

        try {

            const result = await posRequest(
                "{{ url('pos-billing/resume') }}/" + encodeURIComponent(id)
            );

            const bill = result.bill;

            currentPOSBillId = bill.id;
            billingTypeSelect.value = bill.billing_type || 'gst';

            const contractorSelect = document.getElementById('selectedContractorId');

            if (contractorSelect) {
                contractorSelect.value = bill.contractor_id || '';
            }

            syncBillingTypeUI();

            cart = (bill.items || []).map((item, index) => ({

                key: `${item.product_id}-${item.product_variant_id || 0}-${index}`,
                productId: item.product_id,
                variantId: item.product_variant_id,

                name: item.product_name,
                variantName: item.variant_name || '',
                shade: '',

                unit: item.unit || '',
                price: Number(item.unit_price),
                gst: Number(item.gst_rate),

                stock: 999999,
                qty: Number(item.quantity),

                discount: item.discount_type === 'percentage'
                    ? Number(item.discount_value)
                    : (
                        Number(item.gross_amount) > 0
                            ? Number(item.discount_amount) /
                              Number(item.gross_amount) * 100
                            : 0
                    )
            }));

            document.getElementById('billDiscountType').value =
                bill.bill_discount_type === 'fixed' ? 'flat' : 'percent';

            document.getElementById('billDiscount').value =
                Number(bill.bill_discount_value || 0);

            if (bill.customer_id) {

                selectedCustomerIdInput.value = bill.customer_id;

                if (bill.customer) {
                    customerSearchInput.value = bill.customer.name;

                    selectedCustomerInfo.innerHTML = `
                        <div class="alert alert-light border mb-0">
                            <strong>${escapeHtml(bill.customer.name)}</strong>
                        </div>
                    `;

                    selectedCustomerInfo.style.display = 'block';
                }

            } else {
                resetCustomer();
            }

            resetPayments();
            renderCart();

            alert('Bill resumed successfully!');

        } catch (error) {
            alert(error.message);
        }
    }

    /* ==========================================
       COMPLETE BILL
    ========================================== */

    document.getElementById('completeBillBtn').onclick = async function () {

        if (!cart.length) {
            alert('Please add products before completing the bill.');
            return;
        }

        const summary = updatePaymentSummary();

        if (summary.grandTotal <= 0) {
            alert('Bill total must be greater than zero.');
            return;
        }

        if (summary.received > summary.grandTotal + 0.01) {
            alert('Total received cannot exceed the bill total.');
            return;
        }

        if (summary.due > 0.01 && !selectedCustomerIdInput.value) {
            alert('Please select a customer for partial payment or credit sale.');
            customerSearchInput.focus();
            return;
        }

        const validPayments = payments.filter(payment =>
            Number(payment.amount) > 0
        );

        if (payments.some(payment =>
            payment.amount !== '' && Number(payment.amount) < 0
        )) {
            alert('Payment amount cannot be negative.');
            return;
        }

        if (summary.received > 0 && !validPayments.length) {
            alert('Please enter a valid payment amount.');
            return;
        }

        if (!confirm(
            'Complete this bill?\n\n' +
            'Grand Total: ' + money(summary.grandTotal) + '\n' +
            'Received: ' + money(summary.received) + '\n' +
            'Balance Due: ' + money(summary.due)
        )) {
            return;
        }

        const button = this;
        button.disabled = true;

        try {

            const payload = getPOSBillPayload();

            // Credit sale sends an empty array.
            // Partial and split payments send individual payment records.
            payload.payments = validPayments.map(payment => ({
                method: payment.method,
                amount: Number(payment.amount),
                reference: payment.reference || null
            }));

            const result = await posRequest(
                "{{ route('pos-billing.complete') }}",
                'POST',
                payload
            );

            lastCompletedInvoice = result.invoice_number;

            alert(
                'Bill completed successfully!\n\n' +
                'Invoice: ' + result.invoice_number +
                '\nGrand Total: ' + money(result.grand_total) +
                '\nPayment Status: ' + (result.payment_status || 'Completed') +
                '\nPaid Amount: ' + money(result.paid_amount) +
                '\nBalance Due: ' + money(result.balance_due)
            );

            currentPOSBillId = null;
            cart = [];

            resetCustomer();
            billingTypeSelect.value = 'gst';

            currentPOSBillId = null;
            cart = [];

            resetCustomer();
            resetContractor();
            billingTypeSelect.value = 'gst';

            syncBillingTypeUI();

            document.getElementById('billDiscount').value = 0;
            document.getElementById('billDiscountType').value = 'flat';

            resetPayments();
            renderCart();

        } catch (error) {
            alert(error.message);
        } finally {
            button.disabled = false;
        }
    };

    /* ==========================================
       NEW BILL
    ========================================== */

    document.getElementById('newBillBtn').onclick = function () {

        if (
            cart.length &&
            !confirm('Start a new bill? Current cart will be cleared.')
        ) {
            return;
        }

        currentPOSBillId = null;
        cart = [];

        resetCustomer();
        billingTypeSelect.value = 'gst';

        currentPOSBillId = null;
        cart = [];

        resetCustomer();
        resetContractor();
        billingTypeSelect.value = 'gst';

        syncBillingTypeUI();

        document.getElementById('billDiscount').value = 0;
        document.getElementById('billDiscountType').value = 'flat';

        resetPayments();
        renderCart();
    };

    /* ==========================================
       OTHER EVENTS
    ========================================== */

    billingTypeSelect.addEventListener('change', function () {
        syncBillingTypeUI();
        renderCart();
        updatePaymentSummary();
    });

    document.getElementById('gstBillBtn').addEventListener('click', function () {
        billingTypeSelect.value = 'gst';
        syncBillingTypeUI();
        renderCart();
    });

    document.getElementById('nonGstBillBtn').addEventListener('click', function () {
        billingTypeSelect.value = 'non_gst';
        syncBillingTypeUI();
        renderCart();
    });

    searchInput.addEventListener('input', function () {
        searchProducts(this.value.trim());
    });

    document.getElementById('billDiscount').addEventListener(
        'input',
        calculateTotals
    );

    document.getElementById('billDiscountType').addEventListener(
        'change',
        calculateTotals
    );

    document.getElementById('clearCartBtn').onclick = function () {

        if (confirm('Clear all products from cart?')) {
            cart = [];
            renderCart();
        }
    };

    document.getElementById('addNewCustomerBtn').onclick = function () {
        window.location.href = "{{ route('customers.create') }}";
    };

    document.getElementById('printLastInvoiceBtn').onclick = function () {
        window.location.href = "{{ route('pos-billing.last-invoice') }}";
    };

    document.getElementById('billingHistoryBtn').onclick = function () {
        window.location.href = "{{ route('pos-billing.history') }}";
    };

    document.addEventListener('click', function (event) {

        if (!event.target.closest('.pos-customer-box')) {
            customerResults.style.display = 'none';
        }

        if (
            !event.target.closest('.search-area') &&
            !event.target.closest('.search-results')
        ) {
            resultsBox.style.display = 'none';
        }
    });

    document.addEventListener('keydown', function (event) {

        if (event.key === 'F2') {
            event.preventDefault();
            searchInput.focus();
        }

        if (event.key === 'Escape') {
            resultsBox.style.display = 'none';
            customerResults.style.display = 'none';
        }

        if (event.key === 'F8') {
            event.preventDefault();
            document.getElementById('holdBillBtn').click();
        }

        if (event.key === 'F4') {
            event.preventDefault();
            document.getElementById('paymentRows').scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }
    });

    /* ==========================================
       INITIAL RENDER
    ========================================== */

    billingTypeSelect.value = 'gst';
    syncBillingTypeUI();

    renderPaymentRows();
    renderCart();
    updatePaymentSummary();

});
</script>

@endsection