@extends('layouts.app')

@section('title', 'Contractor Details')
@section('page_title', 'Contractor Details')
@section('page_subtitle', 'Contractor profile, contact information and commission details')

@section('content')

<div class="container-fluid py-3 contractor-details-page">

    <style>
        .contractor-details-page {
            --ct-ink: #13112b;
            --ct-muted: #5c647d;
            --ct-cyan: #06b6d4;
            --ct-violet: #7c3aed;
            --ct-magenta: #ec4899;
            --ct-emerald: #10b981;
            --ct-cobalt: #2563eb;
            --ct-border: #dde4ff;

            color: var(--ct-ink);
            font-family: 'DM Sans', 'Manrope', sans-serif;
            padding-bottom: 30px;
        }

        .contractor-details-page * {
            box-sizing: border-box;
        }

        /* 3D TACTILE STUDIO HERO */
        .contractor-details-page .contractor-hero {
            position: relative;
            overflow: hidden;
            padding: 27px 30px;
            border-radius: 24px;
            background: linear-gradient(135deg, #13112b 0%, #1e1b4b 55%, #241f5e 100%);
            border: 1px solid rgba(255, 255, 255, 0.14);
            box-shadow:
                0 20px 38px -12px rgba(19, 17, 43, 0.34),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.22);
            color: #fff;
            margin-bottom: 24px;
        }

        .contractor-details-page .contractor-hero:before {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.28), transparent 70%);
            right: 115px;
            top: -120px;
            pointer-events: none;
        }

        .contractor-details-page .contractor-hero:after {
            content: "";
            position: absolute;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(236, 72, 153, 0.25), transparent 70%);
            right: -35px;
            bottom: -100px;
            pointer-events: none;
        }

        .contractor-details-page .contractor-hero-content {
            position: relative;
            z-index: 2;
        }

        .contractor-details-page .contractor-eyebrow {
            display: inline-block;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.2px;
            color: #e0f7fa;
            margin-bottom: 8px;
        }

        .contractor-details-page .contractor-hero h3 {
            font-family: 'Manrope', sans-serif;
            color: #fff;
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 5px;
            letter-spacing: -0.35px;
        }

        .contractor-details-page .contractor-hero p {
            color: #cbd5e1;
            font-size: 12.5px;
            margin: 0;
        }

        .contractor-details-page .contractor-hero-icon {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(145deg, #06b6d4, #7c3aed);
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #fff;
            font-size: 17px;
            box-shadow:
                0 10px 20px -6px rgba(124, 58, 237, 0.55),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        }

        /* BUTTONS */
        .contractor-details-page .btn {
            border-radius: 13px;
            font-size: 12px;
            font-weight: 800;
            padding: 10px 18px;
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.22s ease;
            text-decoration: none !important;
        }

        .contractor-details-page .btn-contractor-primary {
            color: #fff !important;
            background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
            border: 1px solid rgba(255, 255, 255, 0.28);
            box-shadow:
                0 10px 20px -6px rgba(37, 99, 235, 0.50),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.45);
        }

        .contractor-details-page .btn-contractor-primary:hover {
            color: #fff !important;
            transform: translateY(-2px);
            box-shadow:
                0 14px 26px -6px rgba(124, 58, 237, 0.62),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.6);
        }

        .contractor-details-page .btn-contractor-secondary {
            color: var(--ct-ink) !important;
            background: linear-gradient(145deg, #ffffff, #f8faff);
            border: 1px solid var(--ct-border);
            box-shadow: 0 5px 12px -4px rgba(30, 27, 75, 0.10);
        }

        .contractor-details-page .btn-contractor-secondary:hover {
            color: var(--ct-violet) !important;
            background: #eef2ff;
            border-color: #c7d2fe;
            transform: translateY(-1px);
        }

        /* PROFILE CARD */
        .contractor-details-page .profile-card {
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid rgba(255, 255, 255, 0.92);
            border-radius: 24px;
            overflow: hidden;
            box-shadow:
                0 16px 34px -12px rgba(30, 27, 75, 0.14),
                inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
            margin-bottom: 24px;
        }

        .contractor-details-page .profile-top {
            position: relative;
            overflow: hidden;
            padding: 28px 30px;
            background: linear-gradient(120deg, #ffffff 0%, #f5f7ff 55%, #ede9fe 100%);
        }

        .contractor-details-page .profile-decoration {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        .contractor-details-page .decoration-one {
            width: 220px;
            height: 220px;
            right: 8%;
            top: -145px;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.16), transparent 70%);
        }

        .contractor-details-page .decoration-two {
            width: 160px;
            height: 160px;
            right: 2%;
            bottom: -105px;
            background: radial-gradient(circle, rgba(124, 58, 237, 0.15), transparent 70%);
        }

        .contractor-details-page .profile-content {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .contractor-details-page .contractor-avatar {
            width: 72px;
            height: 72px;
            flex-shrink: 0;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-family: 'Manrope', sans-serif;
            font-size: 28px;
            font-weight: 800;
            background: linear-gradient(145deg, #06b6d4, #7c3aed);
            border: 1px solid rgba(255, 255, 255, 0.45);
            box-shadow:
                0 12px 22px -6px rgba(124, 58, 237, 0.48),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        }

        .contractor-details-page .contractor-name {
            font-family: 'Manrope', sans-serif;
            color: var(--ct-ink);
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.3px;
        }

        .contractor-details-page .profile-meta {
            color: var(--ct-muted);
            font-size: 12px;
            font-weight: 600;
        }

        .contractor-details-page .profile-meta strong {
            color: var(--ct-ink);
            font-weight: 800;
        }

        /* STATUS */
        .contractor-details-page .status-badge {
            display: inline-flex;
            align-items: center;
            border-radius: 30px;
            padding: 6px 12px;
            font-size: 10.5px;
            font-weight: 800;
        }

        .contractor-details-page .status-active {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .contractor-details-page .status-inactive {
            background: #fce7f3;
            color: #be185d;
            border: 1px solid #fbcfe8;
        }

        /* SUMMARY */
        .contractor-details-page .profile-summary {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            padding: 20px 30px;
            gap: 20px;
            border-top: 1px solid var(--ct-border);
            background: #ffffff;
        }

        .contractor-details-page .summary-item {
            display: flex;
            align-items: center;
            gap: 13px;
            flex: 1;
            min-width: 170px;
        }

        .contractor-details-page .summary-icon,
        .contractor-details-page .section-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 13px;
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.45);
        }

        .contractor-details-page .summary-icon {
            width: 42px;
            height: 42px;
            font-size: 15px;
        }

        .contractor-details-page .summary-item small {
            display: block;
            color: var(--ct-muted);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            margin-bottom: 3px;
        }

        .contractor-details-page .summary-item strong {
            font-family: 'Manrope', sans-serif;
            color: var(--ct-ink);
            font-size: 15px;
            font-weight: 800;
        }

        .contractor-details-page .summary-divider {
            height: 38px;
            width: 1px;
            background: var(--ct-border);
        }

        .contractor-details-page .icon-purple {
            background: linear-gradient(145deg, #7c3aed, #6d28d9);
            box-shadow: 0 8px 16px -6px rgba(124, 58, 237, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        }

        .contractor-details-page .icon-blue {
            background: linear-gradient(145deg, #06b6d4, #2563eb);
            box-shadow: 0 8px 16px -6px rgba(6, 182, 212, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        }

        .contractor-details-page .icon-green {
            background: linear-gradient(145deg, #10b981, #059669);
            box-shadow: 0 8px 16px -6px rgba(16, 185, 129, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        }

        .contractor-details-page .icon-orange {
            background: linear-gradient(145deg, #ec4899, #be185d);
            box-shadow: 0 8px 16px -6px rgba(236, 72, 153, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        }

        .contractor-details-page .icon-yellow {
            background: linear-gradient(145deg, #2563eb, #7c3aed);
            box-shadow: 0 8px 16px -6px rgba(37, 99, 235, 0.48), inset 0 1.5px 1px rgba(255, 255, 255, 0.65);
        }

        /* DETAIL CARDS */
        .contractor-details-page .details-card {
            height: 100%;
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid rgba(255, 255, 255, 0.92);
            border-radius: 24px;
            padding: 24px;
            box-shadow:
                0 16px 34px -12px rgba(30, 27, 75, 0.14),
                inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
            transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.24s ease;
        }

        .contractor-details-page .details-card:hover {
            transform: translateY(-3px);
            box-shadow:
                0 20px 38px -12px rgba(30, 27, 75, 0.18),
                inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
        }

        .contractor-details-page .section-header {
            display: flex;
            align-items: center;
            gap: 13px;
            padding-bottom: 18px;
            margin-bottom: 20px;
            border-bottom: 1px solid var(--ct-border);
        }

        .contractor-details-page .section-icon {
            width: 40px;
            height: 40px;
            font-size: 15px;
        }

        .contractor-details-page .section-header h5 {
            font-family: 'Manrope', sans-serif;
            margin: 0 0 3px;
            color: var(--ct-ink);
            font-size: 16px;
            font-weight: 800;
        }

        .contractor-details-page .section-header p {
            margin: 0;
            color: var(--ct-muted);
            font-size: 11.5px;
            font-weight: 500;
        }

        /* INFORMATION GRID */
        .contractor-details-page .details-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .contractor-details-page .detail-item {
            background: linear-gradient(145deg, #ffffff, #f8faff);
            border: 1px solid var(--ct-border);
            border-radius: 14px;
            padding: 15px 16px;
            min-height: 75px;
            transition: all 0.2s ease;
        }

        .contractor-details-page .detail-item:hover {
            background: #f5f7ff;
            border-color: #c7d2fe;
            transform: translateY(-2px);
        }

        .contractor-details-page .detail-label {
            color: var(--ct-muted);
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.65px;
            margin-bottom: 7px;
        }

        .contractor-details-page .detail-value {
            color: var(--ct-ink);
            font-size: 13px;
            font-weight: 700;
            overflow-wrap: anywhere;
            line-height: 1.5;
        }

        .contractor-details-page .address-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .contractor-details-page .address-full {
            grid-column: 1 / -1;
        }

        /* COMMISSION */
        .contractor-details-page .commission-highlight {
            text-align: center;
            padding: 22px 14px;
            border-radius: 18px;
            background: linear-gradient(145deg, #ffffff 0%, #ede9fe 100%);
            border: 1px solid rgba(255, 255, 255, 0.92);
            box-shadow:
                0 12px 24px -10px rgba(124, 58, 237, 0.16),
                inset 0 2px 1.5px rgba(255, 255, 255, 0.95);
        }

        .contractor-details-page .commission-symbol {
            width: 46px;
            height: 46px;
            margin: 0 auto 12px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(145deg, #06b6d4, #7c3aed);
            border: 1px solid rgba(255, 255, 255, 0.45);
            color: #fff;
            font-size: 17px;
            box-shadow: 0 8px 16px -6px rgba(124, 58, 237, 0.5);
        }

        .contractor-details-page .commission-highlight small {
            display: block;
            color: var(--ct-muted);
            font-size: 10.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        .contractor-details-page .commission-amount {
            font-family: 'Manrope', sans-serif;
            color: var(--ct-violet);
            font-size: 28px;
            font-weight: 800;
            margin: 5px 0 10px;
            overflow-wrap: anywhere;
        }

        .contractor-details-page .commission-type-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            background: #ffffff;
            color: var(--ct-violet);
            font-size: 10.5px;
            font-weight: 800;
            border: 1px solid #ddd6fe;
        }

        .contractor-details-page .commission-info {
            padding: 18px 4px 0;
            color: var(--ct-muted);
            font-size: 12px;
            font-weight: 600;
        }

        .contractor-details-page .commission-info strong {
            color: var(--ct-ink);
            font-size: 12.5px;
            font-weight: 800;
        }

        /* NOTES */
        .contractor-details-page .notes-content {
            padding: 17px 19px;
            border-radius: 14px;
            background: linear-gradient(145deg, #ffffff, #f8faff);
            border: 1px solid var(--ct-border);
            border-left: 4px solid var(--ct-violet);
            color: var(--ct-ink);
            font-size: 12.5px;
            font-weight: 500;
            line-height: 1.75;
            white-space: pre-line;
        }

        /* ACTIVITY */
        .contractor-details-page .activity-card {
            display: flex;
            flex-wrap: wrap;
            gap: 24px;
            padding: 20px 24px;
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid rgba(255, 255, 255, 0.92);
            border-radius: 20px;
            box-shadow:
                0 14px 28px -12px rgba(30, 27, 75, 0.14),
                inset 0 2px 1.5px rgba(255, 255, 255, 0.9);
        }

        .contractor-details-page .activity-item {
            display: flex;
            align-items: center;
            gap: 13px;
            flex: 1;
            min-width: 200px;
        }

        .contractor-details-page .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(145deg, #06b6d4, #7c3aed);
            border: 1px solid rgba(255, 255, 255, 0.45);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            box-shadow: 0 8px 16px -6px rgba(124, 58, 237, 0.45);
        }

        .contractor-details-page .activity-item small {
            display: block;
            color: var(--ct-muted);
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 3px;
        }

        .contractor-details-page .activity-item strong {
            color: var(--ct-ink);
            font-size: 12.5px;
            font-weight: 800;
        }

        /* RESPONSIVE */
        @media(max-width: 767px) {
            .contractor-details-page .contractor-hero {
                padding: 21px 18px;
                border-radius: 20px;
            }

            .contractor-details-page .contractor-hero h3 {
                font-size: 20px;
            }

            .contractor-details-page .contractor-hero-actions {
                width: 100%;
                margin-top: 15px;
            }

            .contractor-details-page .contractor-hero-actions .btn {
                margin-bottom: 6px;
            }

            .contractor-details-page .profile-card,
            .contractor-details-page .details-card {
                border-radius: 20px;
            }

            .contractor-details-page .profile-top {
                padding: 22px 18px;
            }

            .contractor-details-page .contractor-avatar {
                width: 62px;
                height: 62px;
                border-radius: 18px;
                font-size: 24px;
            }

            .contractor-details-page .contractor-name {
                font-size: 19px;
            }

            .contractor-details-page .profile-summary {
                padding: 18px;
                gap: 15px;
            }

            .contractor-details-page .summary-item {
                min-width: 100%;
            }

            .contractor-details-page .summary-divider {
                display: none;
            }

            .contractor-details-page .details-card {
                padding: 18px 16px;
            }

            .contractor-details-page .details-grid,
            .contractor-details-page .address-grid {
                grid-template-columns: 1fr;
            }

            .contractor-details-page .address-full {
                grid-column: auto;
            }

            .contractor-details-page .activity-card {
                padding: 17px;
                gap: 17px;
                border-radius: 18px;
            }
        }

        @media(prefers-reduced-motion: reduce) {
            .contractor-details-page .details-card,
            .contractor-details-page .detail-item,
            .contractor-details-page .btn {
                transition: none;
            }
        }
    </style>

    <!-- PAGE HERO -->
    <div class="contractor-hero">
        <div class="contractor-hero-content d-flex flex-wrap justify-content-between align-items-center">

            <div class="d-flex align-items-center">
                <div class="contractor-hero-icon mr-3">
                    <i class="fas fa-handshake"></i>
                </div>

                <div>
                    <span class="contractor-eyebrow">
                        CONTRACTOR MANAGEMENT
                    </span>

                    <h3>Contractor Details</h3>

                    <p>
                        View contractor profile, contact information and commission details
                    </p>
                </div>
            </div>

            <div class="contractor-hero-actions mt-3 mt-md-0">
                <a href="{{ route('contractors.index') }}"
                   class="btn btn-contractor-secondary mr-2">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Back
                </a>

                <a href="{{ route('contractors.edit', $contractor) }}"
                   class="btn btn-contractor-primary">
                    <i class="fas fa-edit mr-1"></i>
                    Edit Contractor
                </a>
            </div>

        </div>
    </div>

    <!-- PROFILE CARD -->
    <div class="profile-card">

        <div class="profile-top">

            <div class="profile-decoration decoration-one"></div>
            <div class="profile-decoration decoration-two"></div>

            <div class="profile-content">

                <div class="contractor-avatar">
                    {{ strtoupper(substr($contractor->name, 0, 1)) }}
                </div>

                <div class="profile-info">

                    <div class="d-flex flex-wrap align-items-center">

                        <h3 class="contractor-name mb-1 mr-3">
                            {{ $contractor->name }}
                        </h3>

                        @if($contractor->is_active)
                            <span class="status-badge status-active">
                                <i class="fas fa-check-circle mr-1"></i>
                                Active
                            </span>
                        @else
                            <span class="status-badge status-inactive">
                                <i class="fas fa-times-circle mr-1"></i>
                                Inactive
                            </span>
                        @endif

                    </div>

                    <div class="profile-meta mt-2">

                        <span>
                            <i class="fas fa-id-badge mr-1"></i>
                            Contractor Code:
                            <strong>{{ $contractor->contractor_code }}</strong>
                        </span>

                        @if($contractor->phone)
                            <span class="ml-md-3">
                                <i class="fas fa-phone-alt mr-1"></i>
                                {{ $contractor->phone }}
                            </span>
                        @endif

                    </div>
                </div>
            </div>
        </div>

        <!-- QUICK SUMMARY -->
        <div class="profile-summary">

            <div class="summary-item">
                <div class="summary-icon icon-purple">
                    <i class="fas fa-percentage"></i>
                </div>

                <div>
                    <small>Commission Type</small>
                    <strong>{{ ucfirst($contractor->commission_type) }}</strong>
                </div>
            </div>

            <div class="summary-divider"></div>

            <div class="summary-item">
                <div class="summary-icon icon-blue">
                    <i class="fas fa-wallet"></i>
                </div>

                <div>
                    <small>Commission Rate</small>

                    <strong>
                        @if($contractor->commission_type === 'percentage')
                            {{ number_format((float) $contractor->commission_rate, 2) }}%
                        @else
                            ₹{{ number_format((float) $contractor->commission_rate, 2) }}
                        @endif
                    </strong>
                </div>
            </div>

            <div class="summary-divider"></div>

            <div class="summary-item">
                <div class="summary-icon icon-green">
                    <i class="fas fa-user-check"></i>
                </div>

                <div>
                    <small>Account Status</small>
                    <strong>{{ $contractor->is_active ? 'Active' : 'Inactive' }}</strong>
                </div>
            </div>

        </div>
    </div>

    <div class="row">

        <!-- BASIC INFORMATION -->
        <div class="col-lg-8 mb-4">
            <div class="details-card h-100">

                <div class="section-header">
                    <div class="section-icon icon-purple">
                        <i class="fas fa-user-circle"></i>
                    </div>

                    <div>
                        <h5>Basic Information</h5>
                        <p>Personal and business contact details</p>
                    </div>
                </div>

                <div class="details-grid">

                    <div class="detail-item">
                        <div class="detail-label">Contact Person</div>
                        <div class="detail-value">
                            {{ $contractor->contact_person ?: '—' }}
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Mobile Number</div>
                        <div class="detail-value">
                            {{ $contractor->phone ?: '—' }}
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Alternate Mobile</div>
                        <div class="detail-value">
                            {{ $contractor->alternate_phone ?: '—' }}
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Email Address</div>
                        <div class="detail-value">
                            {{ $contractor->email ?: '—' }}
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">GSTIN</div>
                        <div class="detail-value">
                            {{ $contractor->gstin ?: '—' }}
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">PAN Number</div>
                        <div class="detail-value">
                            {{ $contractor->pan ?: '—' }}
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- COMMISSION DETAILS -->
        <div class="col-lg-4 mb-4">
            <div class="details-card commission-card h-100">

                <div class="section-header">
                    <div class="section-icon icon-orange">
                        <i class="fas fa-chart-pie"></i>
                    </div>

                    <div>
                        <h5>Commission Details</h5>
                        <p>Configured commission rule</p>
                    </div>
                </div>

                <div class="commission-highlight">

                    <div class="commission-symbol">
                        <i class="fas fa-coins"></i>
                    </div>

                    <small>Commission Rate</small>

                    <div class="commission-amount">
                        @if($contractor->commission_type === 'percentage')
                            {{ number_format((float) $contractor->commission_rate, 2) }}%
                        @else
                            ₹{{ number_format((float) $contractor->commission_rate, 2) }}
                        @endif
                    </div>

                    <span class="commission-type-badge">
                        {{ ucfirst($contractor->commission_type) }} Commission
                    </span>

                </div>

                <div class="commission-info">

                    <div class="d-flex justify-content-between align-items-center">
                        <span>Commission Type</span>
                        <strong>{{ ucfirst($contractor->commission_type) }}</strong>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span>Account Status</span>

                        <strong class="{{ $contractor->is_active ? 'text-success' : 'text-danger' }}">
                            {{ $contractor->is_active ? 'Active' : 'Inactive' }}
                        </strong>
                    </div>

                </div>
            </div>
        </div>

        <!-- ADDRESS INFORMATION -->
        <div class="col-lg-12 mb-4">
            <div class="details-card">

                <div class="section-header">
                    <div class="section-icon icon-blue">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>

                    <div>
                        <h5>Address Information</h5>
                        <p>Contractor's registered address details</p>
                    </div>
                </div>

                <div class="details-grid address-grid">

                    <div class="detail-item address-full">
                        <div class="detail-label">Full Address</div>
                        <div class="detail-value">
                            {{ $contractor->address ?: '—' }}
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">City</div>
                        <div class="detail-value">
                            {{ $contractor->city ?: '—' }}
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">State</div>
                        <div class="detail-value">
                            {{ $contractor->state ?: '—' }}
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">PIN Code</div>
                        <div class="detail-value">
                            {{ $contractor->pincode ?: '—' }}
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- ADDITIONAL NOTES -->
        @if($contractor->notes)
            <div class="col-lg-12 mb-4">
                <div class="details-card">

                    <div class="section-header">
                        <div class="section-icon icon-yellow">
                            <i class="fas fa-sticky-note"></i>
                        </div>

                        <div>
                            <h5>Additional Notes</h5>
                            <p>Extra information about this contractor</p>
                        </div>
                    </div>

                    <div class="notes-content">
                        {{ $contractor->notes }}
                    </div>

                </div>
            </div>
        @endif

        <!-- ACTIVITY INFORMATION -->
        <div class="col-lg-12 mb-4">

            <div class="activity-card">

                <div class="activity-item">
                    <div class="activity-icon">
                        <i class="far fa-calendar-plus"></i>
                    </div>

                    <div>
                        <small>Created On</small>

                        <strong>
                            {{ $contractor->created_at?->format('d M Y, h:i A') ?: '—' }}
                        </strong>
                    </div>
                </div>

                <div class="activity-item">
                    <div class="activity-icon">
                        <i class="far fa-clock"></i>
                    </div>

                    <div>
                        <small>Last Updated</small>

                        <strong>
                            {{ $contractor->updated_at?->format('d M Y, h:i A') ?: '—' }}
                        </strong>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection
