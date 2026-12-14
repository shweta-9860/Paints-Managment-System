@extends('layouts.app')

@section('title', 'Reports & Analytics')
@section('page_title', 'Reports & Analytics')
@section('page_subtitle', 'Business Intelligence & Management Reports')

@section('content')

<div class="container-fluid py-4 reports-page">

<style>
:root {
    --rp-ink: #13112b;
    --rp-muted: #5c647d;
    --rp-cyan: #06b6d4;
    --rp-violet: #7c3aed;
    --rp-magenta: #ec4899;
    --rp-emerald: #10b981;
    --rp-cobalt: #2563eb;
}

.reports-page {
    color: var(--rp-ink);
    font-family: 'DM Sans', 'Inter', sans-serif;
    padding-bottom: 25px;
}

/* 3D STUDIO HERO */
.rp-hero {
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    border-radius: 24px;
    padding: 30px;
    color: #ffffff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;
    flex-wrap: wrap;
    box-shadow:
        0 20px 38px -12px rgba(19, 17, 43, 0.34),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
    margin-bottom: 28px;
}

.rp-hero:before,
.rp-hero:after {
    content: "";
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
}

.rp-hero:before {
    width: 240px;
    height: 240px;
    right: 12%;
    top: -120px;
    background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
}

.rp-hero:after {
    width: 200px;
    height: 200px;
    right: -30px;
    bottom: -100px;
    background: radial-gradient(circle, rgba(236, 72, 153, 0.25), transparent 70%);
}

.rp-hero-content,
.rp-hero-visual {
    position: relative;
    z-index: 1;
}

.rp-eyebrow {
    color: #67e8f9;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.4px;
    margin-bottom: 10px;
}

.rp-title {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    font-family: 'Manrope', sans-serif;
    font-size: 26px;
    font-weight: 800;
    margin: 0;
    color: #ffffff;
    letter-spacing: -0.4px;
}

.rp-subtitle {
    color: #cbd5e1;
    font-size: 12.5px;
    margin: 9px 0 0;
    line-height: 1.7;
    max-width: 650px;
}

.rp-hero-icon {
    width: 48px;
    height: 48px;
    border-radius: 16px;
    display: inline-grid;
    place-items: center;
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    border: 1px solid rgba(255, 255, 255, 0.35);
    color: #ffffff;
    font-size: 19px;
    margin-right: 12px;
    box-shadow:
        0 12px 22px -6px rgba(124, 58, 237, 0.55),
        inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}

.rp-hero-visual {
    width: 84px;
    height: 84px;
    border-radius: 24px;
    display: grid;
    place-items: center;
    font-size: 34px;
    color: #ffffff;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.16);
    margin-right: 14px;
    box-shadow: inset 0 1.5px 1px rgba(255, 255, 255, 0.25);
}

/* 3D TACTILE CLAY REPORT CARDS */
.rp-card {
    position: relative;
    display: flex;
    flex-direction: column;
    height: 100%;
    min-height: 215px;
    padding: 22px;
    overflow: hidden;
    border-radius: 22px;
    border: 1px solid rgba(255, 255, 255, 0.92);
    box-shadow:
        0 16px 32px -12px rgba(30, 27, 75, 0.14),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.95),
        inset 0 -3px 6px rgba(148, 163, 184, 0.14);
    text-decoration: none !important;
    transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
    isolation: isolate;
}

.rp-card:before {
    content: "";
    position: absolute;
    width: 130px;
    height: 130px;
    border-radius: 50%;
    right: -36px;
    top: -42px;
    background: rgba(255, 255, 255, 0.42);
    pointer-events: none;
    z-index: -1;
}

.rp-card:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow:
        0 24px 40px -12px rgba(30, 27, 75, 0.20),
        inset 0 2px 1.5px rgba(255, 255, 255, 0.98),
        inset 0 -3px 6px rgba(148, 163, 184, 0.16);
    text-decoration: none !important;
}

.rp-card-inner {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    height: 100%;
}

.rp-icon {
    width: 48px;
    height: 48px;
    border-radius: 16px;
    display: grid;
    place-items: center;
    font-size: 18px;
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.45);
    margin-bottom: 17px;
    transition: transform 0.25s ease;
}

.rp-card:hover .rp-icon {
    transform: translateY(-3px) scale(1.07);
}

.rp-card-title {
    font-family: 'Manrope', sans-serif;
    font-size: 14.5px;
    font-weight: 800;
    color: var(--rp-ink);
    margin-bottom: 8px;
}

.rp-card-description {
    font-size: 11.5px;
    color: var(--rp-muted);
    line-height: 1.7;
    min-height: 40px;
    margin-bottom: 15px;
}

.rp-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: auto;
    padding-top: 12px;
    border-top: 1px solid rgba(19, 17, 43, 0.08);
    font-size: 11px;
    font-weight: 800;
}

.rp-arrow {
    transition: transform 0.25s ease;
}

.rp-card:hover .rp-arrow {
    transform: translateX(6px);
}

/* 3D CLAY CARD VARIATIONS */

/* CYAN -> COBALT */
.rp-sales,
.rp-supplier {
    background: linear-gradient(145deg, #ffffff 0%, #e0f7fa 100%);
}
.rp-sales .rp-icon,
.rp-supplier .rp-icon {
    background: linear-gradient(145deg, #06b6d4, #2563eb);
    box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.55), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}
.rp-sales .rp-card-footer,
.rp-supplier .rp-card-footer {
    color: #0e7490;
}

/* EMERALD -> TEAL */
.rp-purchase,
.rp-expense {
    background: linear-gradient(145deg, #ffffff 0%, #d1fae5 100%);
}
.rp-purchase .rp-icon,
.rp-expense .rp-icon {
    background: linear-gradient(145deg, #10b981, #059669);
    box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}
.rp-purchase .rp-card-footer,
.rp-expense .rp-card-footer {
    color: #047857;
}

/* COBALT -> VIOLET */
.rp-stock,
.rp-payment {
    background: linear-gradient(145deg, #ffffff 0%, #e0e7ff 100%);
}
.rp-stock .rp-icon,
.rp-payment .rp-icon {
    background: linear-gradient(145deg, #2563eb, #7c3aed);
    box-shadow: 0 10px 20px -6px rgba(37, 99, 235, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}
.rp-stock .rp-card-footer,
.rp-payment .rp-card-footer {
    color: #4338ca;
}

/* VIOLET -> MAGENTA */
.rp-profit,
.rp-returns {
    background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
}
.rp-profit .rp-icon,
.rp-returns .rp-icon {
    background: linear-gradient(145deg, #7c3aed, #ec4899);
    box-shadow: 0 10px 20px -6px rgba(124, 58, 237, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}
.rp-profit .rp-card-footer,
.rp-returns .rp-card-footer {
    color: var(--rp-violet);
}

/* CYAN -> VIOLET */
.rp-gst {
    background: linear-gradient(145deg, #ffffff 0%, #ecfeff 100%);
}
.rp-gst .rp-icon {
    background: linear-gradient(145deg, #06b6d4, #7c3aed);
    box-shadow: 0 10px 20px -6px rgba(6, 182, 212, 0.50), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}
.rp-gst .rp-card-footer {
    color: #0e7490;
}

/* MAGENTA -> CRIMSON */
.rp-customer {
    background: linear-gradient(145deg, #ffffff 0%, #fce7f3 100%);
}
.rp-customer .rp-icon {
    background: linear-gradient(145deg, #ec4899, #be185d);
    box-shadow: 0 10px 20px -6px rgba(236, 72, 153, 0.52), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
}
.rp-customer .rp-card-footer {
    color: #be185d;
}

/* SECTION HEADING */
.rp-section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 19px;
}

.rp-section-title {
    display: flex;
    align-items: center;
    color: var(--rp-ink);
    font-family: 'Manrope', sans-serif;
    font-size: 16px;
    font-weight: 800;
    margin: 0;
}

.rp-section-icon {
    width: 36px;
    height: 36px;
    display: inline-grid;
    place-items: center;
    border-radius: 12px;
    background: linear-gradient(135deg, #e0f2fe, #ede9fe);
    color: var(--rp-violet);
    margin-right: 10px;
}

.rp-section-count {
    background: linear-gradient(135deg, #e0f2fe, #ede9fe);
    color: var(--rp-violet);
    border-radius: 999px;
    padding: 7px 14px;
    font-size: 11px;
    font-weight: 800;
}

/* RESPONSIVE */
@media(max-width:767px) {
    .rp-hero {
        padding: 22px;
        border-radius: 20px;
    }

    .rp-title {
        font-size: 22px;
    }

    .rp-hero-visual {
        width: 60px;
        height: 60px;
        font-size: 24px;
        margin-right: 0;
    }

    .rp-card {
        min-height: 200px;
        padding: 18px;
    }
}

@media(prefers-reduced-motion:reduce) {
    .rp-card,
    .rp-icon,
    .rp-arrow {
        transition: none;
    }
}
</style>

{{-- 3D STUDIO HERO --}}
<div class="rp-hero">

    <div class="rp-hero-content">

        <div class="rp-eyebrow">
            <i class="fas fa-chart-bar mr-1"></i>
            ZAPPAINTPRO BUSINESS INTELLIGENCE
        </div>

        <h1 class="rp-title">
            <span class="rp-hero-icon">
                <i class="fas fa-chart-pie"></i>
            </span>
            Reports & Analytics Center
        </h1>

        <p class="rp-subtitle">
            Manage your business performance with detailed reports.
            Analyze sales, stock, purchases and financial transactions.
        </p>

    </div>

    <div class="rp-hero-visual">
        <i class="fas fa-file-invoice"></i>
    </div>

</div>

{{-- REPORT SECTION HEADING --}}
<div class="rp-section-heading">

    <h5 class="rp-section-title">
        <span class="rp-section-icon">
            <i class="fas fa-chart-line"></i>
        </span>
        Business Reports
    </h5>

    <span class="rp-section-count">
        <i class="fas fa-database mr-1"></i>
        10 Available Reports
    </span>

</div>

{{-- ALL REPORT CARDS --}}
<div class="row">

    {{-- SALES REPORT --}}
    <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
        <a href="{{ route('reports.sales') }}" class="rp-card rp-sales">
            <div class="rp-card-inner">

                <div class="rp-icon">
                    <i class="fas fa-chart-line"></i>
                </div>

                <div class="rp-card-title">Sales Reports</div>

                <div class="rp-card-description">
                    Daily sales, monthly sales, sales summary and invoice details.
                </div>

                <div class="rp-card-footer">
                    View Sales Report
                    <i class="fas fa-arrow-right rp-arrow"></i>
                </div>

            </div>
        </a>
    </div>

    {{-- PURCHASE REPORT --}}
    <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
        <a href="{{ route('reports.purchase') }}" class="rp-card rp-purchase">
            <div class="rp-card-inner">

                <div class="rp-icon">
                    <i class="fas fa-truck-loading"></i>
                </div>

                <div class="rp-card-title">Purchase Reports</div>

                <div class="rp-card-description">
                    Purchase invoices, supplier-wise purchases and purchase history.
                </div>

                <div class="rp-card-footer">
                    View Purchase Report
                    <i class="fas fa-arrow-right rp-arrow"></i>
                </div>

            </div>
        </a>
    </div>

    {{-- STOCK REPORT --}}
    <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
        <a href="{{ route('reports.stock') }}" class="rp-card rp-stock">
            <div class="rp-card-inner">

                <div class="rp-icon">
                    <i class="fas fa-boxes"></i>
                </div>

                <div class="rp-card-title">Stock Reports</div>

                <div class="rp-card-description">
                    Current stock, low stock, stock valuation and stock movement.
                </div>

                <div class="rp-card-footer">
                    View Stock Report
                    <i class="fas fa-arrow-right rp-arrow"></i>
                </div>

            </div>
        </a>
    </div>

    {{-- PROFIT LOSS REPORT --}}
    <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
        <a href="{{ route('reports.profit') }}" class="rp-card rp-profit">
            <div class="rp-card-inner">

                <div class="rp-icon">
                    <i class="fas fa-chart-pie"></i>
                </div>

                <div class="rp-card-title">Profit & Loss Reports</div>

                <div class="rp-card-description">
                    Cost of goods, gross profit, expenses and net profit analysis.
                </div>

                <div class="rp-card-footer">
                    View Profit Report
                    <i class="fas fa-arrow-right rp-arrow"></i>
                </div>

            </div>
        </a>
    </div>

    {{-- GST REPORT --}}
    <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
        <a href="{{ route('reports.gst') }}" class="rp-card rp-gst">
            <div class="rp-card-inner">

                <div class="rp-icon">
                    <i class="fas fa-file-invoice"></i>
                </div>

                <div class="rp-card-title">GST Reports</div>

                <div class="rp-card-description">
                    GST summary, CGST, SGST, IGST and tax collection details.
                </div>

                <div class="rp-card-footer">
                    View GST Report
                    <i class="fas fa-arrow-right rp-arrow"></i>
                </div>

            </div>
        </a>
    </div>

    {{-- CUSTOMER REPORT --}}
    <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
        <a href="{{ route('reports.customer') }}" class="rp-card rp-customer">
            <div class="rp-card-inner">

                <div class="rp-icon">
                    <i class="fas fa-users"></i>
                </div>

                <div class="rp-card-title">Customer Reports</div>

                <div class="rp-card-description">
                    Customer sales history, customer ledger and outstanding balances.
                </div>

                <div class="rp-card-footer">
                    View Customer Report
                    <i class="fas fa-arrow-right rp-arrow"></i>
                </div>

            </div>
        </a>
    </div>

    {{-- SUPPLIER REPORT --}}
    <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
        <a href="{{ route('reports.supplier') }}" class="rp-card rp-supplier">
            <div class="rp-card-inner">

                <div class="rp-icon">
                    <i class="fas fa-truck"></i>
                </div>

                <div class="rp-card-title">Supplier Reports</div>

                <div class="rp-card-description">
                    Supplier purchase history, supplier ledger and payment details.
                </div>

                <div class="rp-card-footer">
                    View Supplier Report
                    <i class="fas fa-arrow-right rp-arrow"></i>
                </div>

            </div>
        </a>
    </div>

    {{-- EXPENSE REPORT --}}
    <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
        <a href="{{ route('reports.expense') }}" class="rp-card rp-expense">
            <div class="rp-card-inner">

                <div class="rp-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>

                <div class="rp-card-title">Expense Reports</div>

                <div class="rp-card-description">
                    Daily expenses, monthly expenses and category-wise analysis.
                </div>

                <div class="rp-card-footer">
                    View Expense Report
                    <i class="fas fa-arrow-right rp-arrow"></i>
                </div>

            </div>
        </a>
    </div>

    {{-- PAYMENT REPORT --}}
    <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
        <a href="{{ route('reports.payment') }}" class="rp-card rp-payment">
            <div class="rp-card-inner">

                <div class="rp-icon">
                    <i class="fas fa-wallet"></i>
                </div>

                <div class="rp-card-title">Payment Reports</div>

                <div class="rp-card-description">
                    Cash, UPI, card, bank and pending payment transactions.
                </div>

                <div class="rp-card-footer">
                    View Payment Report
                    <i class="fas fa-arrow-right rp-arrow"></i>
                </div>

            </div>
        </a>
    </div>

    {{-- SALES RETURN REPORT --}}
    <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
        <a href="{{ route('reports.returns') }}" class="rp-card rp-returns">
            <div class="rp-card-inner">

                <div class="rp-icon">
                    <i class="fas fa-undo-alt"></i>
                </div>

                <div class="rp-card-title">Sales Return Reports</div>

                <div class="rp-card-description">
                    Return summary, returned products and refund details.
                </div>

                <div class="rp-card-footer">
                    View Return Report
                    <i class="fas fa-arrow-right rp-arrow"></i>
                </div>

            </div>
        </a>
    </div>

</div>

</div>

@endsection
