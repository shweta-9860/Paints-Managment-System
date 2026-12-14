
@extends('superadmin.layouts.app')

@section('content')

@php
    $status = $upgradeRequest->status;

    $statusClasses = [
        'pending' => 'status-pending',
        'payment_submitted' => 'status-payment',
        'under_verification' => 'status-verification',
        'activated' => 'status-activated',
        'rejected' => 'status-rejected',
    ];

    $statusLabels = [
        'pending' => 'Pending',
        'payment_submitted' => 'Payment Submitted',
        'under_verification' => 'Under Verification',
        'activated' => 'Activated',
        'rejected' => 'Rejected',
    ];

    $canReview = in_array($status, [
        'pending',
        'payment_submitted',
        'under_verification',
    ], true);
@endphp

<style>
    .request-details {
        font-family: 'Inter', sans-serif;
        color: #30475f;
    }

    /* Header */
    .request-banner {
        position: relative;
        overflow: hidden;
        background: linear-gradient(120deg, #082f52, #087e8b);
        border-radius: 18px;
        padding: 27px 30px;
        color: #fff;
        box-shadow: 0 10px 25px rgba(8,47,82,.22);
    }

    .request-banner:before,
    .request-banner:after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
        pointer-events: none;
    }

    .request-banner:before {
        width: 190px;
        height: 190px;
        right: 9%;
        top: -110px;
    }

    .request-banner:after {
        width: 130px;
        height: 130px;
        right: -25px;
        bottom: -75px;
    }

    .request-banner h3 {
        font-weight: 800;
        font-size: 23px;
        margin-bottom: 7px;
        position: relative;
        z-index: 1;
    }

    .request-banner p {
        color: rgba(255,255,255,.82);
        margin: 0;
        font-size: 13px;
        position: relative;
        z-index: 1;
    }

    .request-banner .btn {
        position: relative;
        z-index: 2;
    }

    .btn-back {
        border-radius: 9px;
        font-weight: 700;
        padding: 10px 16px;
        border: 0;
        color: #174666;
        box-shadow: 0 4px 10px rgba(0,0,0,.12);
    }

    .btn-back:hover {
        background: #eaf5ff;
        color: #082f52;
        transform: translateY(-2px);
    }

    /* Main cards */
    .request-card {
        border: 1px solid #edf2f7;
        border-radius: 17px;
        box-shadow: 0 5px 17px rgba(31,45,61,.06),
                    0 2px 5px rgba(31,45,61,.03);
        overflow: hidden;
        margin-bottom: 23px;
        background: #fff;
        transition: all .25s ease;
    }

    .request-card:hover {
        box-shadow: 0 9px 24px rgba(31,45,61,.09);
    }

    .request-card .card-header {
        background: linear-gradient(180deg, #fff, #f9fcff);
        border-bottom: 1px solid #eaf0f6;
        padding: 17px 22px;
    }

    .request-card .card-title {
        font-weight: 800;
        font-size: 15px;
        color: #24425f;
        margin: 0;
    }

    .request-card .card-body {
        padding: 23px;
    }

    /* Details */
    .detail-item {
        margin-bottom: 22px;
    }

    .detail-label {
        color: #8795a5;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .65px;
        margin-bottom: 7px;
    }

    .detail-value {
        color: #30475f;
        font-size: 14px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    /* Status */
    .status-pill {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .35px;
        box-shadow: inset 0 1px 2px rgba(255,255,255,.7);
    }

    .status-pending {
        background: #fff0d9;
        color: #a66a0a;
    }

    .status-payment {
        background: #e2f1ff;
        color: #1769aa;
    }

    .status-verification {
        background: #eee8ff;
        color: #7045b5;
    }

    .status-activated {
        background: #dff6e9;
        color: #14804b;
    }

    .status-rejected {
        background: #ffe5e5;
        color: #c03939;
    }

    /* Plan comparison */
    .plan-box {
        position: relative;
        background: linear-gradient(145deg, #f3f8fd, #eaf2fa);
        border: 1px solid #dce9f5;
        border-radius: 15px;
        padding: 23px;
        height: 100%;
        box-shadow: 0 5px 12px rgba(40,80,120,.06),
                    inset 0 1px 0 rgba(255,255,255,.9);
        transition: all .25s ease;
    }

    .plan-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 9px 19px rgba(40,80,120,.11);
    }

    .plan-box.requested {
        background: linear-gradient(145deg, #edfaf6, #e1f5ee);
        border-color: #cceadd;
        box-shadow: 0 5px 13px rgba(20,140,95,.08),
                    inset 0 1px 0 rgba(255,255,255,.9);
    }

    .plan-box h4 {
        font-size: 19px;
        font-weight: 800;
        color: #24425f;
        margin: 8px 0 13px;
    }

    .plan-price {
        font-size: 25px;
        font-weight: 800;
        color: #087e8b;
        margin-bottom: 3px;
    }

    .plan-box.requested .plan-price {
        color: #15976a;
    }

    .plan-arrow {
        color: #087e8b;
        font-size: 25px;
        background: #e7f5f7;
        width: 53px;
        height: 53px;
        line-height: 53px;
        border-radius: 50%;
        box-shadow: 0 4px 10px rgba(8,126,139,.12);
    }

    /* Proof */
    .proof-preview {
        max-width: 100%;
        max-height: 390px;
        border: 1px solid #e0eaf2;
        border-radius: 13px;
        padding: 6px;
        background: white;
        object-fit: contain;
        box-shadow: 0 5px 15px rgba(31,45,61,.08);
        transition: all .25s ease;
    }

    .proof-preview:hover {
        transform: scale(1.01);
        box-shadow: 0 9px 22px rgba(31,45,61,.13);
    }

    .proof-placeholder {
        border: 2px dashed #cbdce9;
        background: linear-gradient(145deg, #f9fcff, #f0f6fb);
        border-radius: 14px;
        padding: 35px 15px;
        text-align: center;
        color: #8393a5;
    }

    .proof-placeholder i {
        font-size: 40px;
        margin-bottom: 13px;
        color: #8da9bf;
    }

    .proof-placeholder h6 {
        color: #405b75;
    }

    /* Notes */
    .request-note {
        background: #fffaf0;
        border-left: 4px solid #e8ae45;
        padding: 15px 17px;
        border-radius: 9px;
        color: #6f5b35;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
        box-shadow: inset 0 1px 3px rgba(180,130,40,.05);
    }

    .admin-note {
        background: #f0f6fc;
        border-left: 4px solid #4086c8;
        padding: 15px 17px;
        border-radius: 9px;
        color: #405b75;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    /* Action panels */
    .action-panel {
        background: linear-gradient(145deg, #fbfdff, #f5f9fd);
        border: 1px solid #e5edf5;
        border-radius: 14px;
        padding: 21px;
        margin-bottom: 17px;
        box-shadow: 0 3px 10px rgba(31,45,61,.035);
    }

    .action-panel h6 {
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 9px;
    }

    .action-panel p {
        line-height: 1.6;
    }

    .btn-verify,
    .btn-approve,
    .btn-reject {
        border: 0;
        border-radius: 9px;
        padding: 11px 17px;
        font-weight: 700;
        font-size: 12px;
        transition: all .2s ease;
        box-shadow: 0 4px 9px rgba(0,0,0,.12);
    }

    .btn-verify {
        background: linear-gradient(120deg, #7453bd, #9170dc);
        color: white !important;
    }

    .btn-approve {
        background: linear-gradient(120deg, #13975c, #20b878);
        color: white !important;
    }

    .btn-reject {
        background: linear-gradient(120deg, #d84b4b, #ec6868);
        color: white !important;
    }

    .btn-verify:hover,
    .btn-approve:hover,
    .btn-reject:hover {
        transform: translateY(-2px);
        filter: brightness(1.04);
        box-shadow: 0 7px 14px rgba(0,0,0,.16);
    }

    /* Forms */
    .form-control {
        border-radius: 9px;
        border: 1px solid #dce5ee;
        font-size: 13px;
        color: #30475f;
        padding: 10px 12px;
        background: #fbfdff;
    }

    .form-control:focus {
        border-color: #2794a2;
        box-shadow: 0 0 0 .17rem rgba(39,148,162,.12);
        background: #fff;
    }

    .action-panel label {
        color: #405b75;
        font-size: 12px;
        font-weight: 700;
    }

    /* Alerts */
    .request-details .alert {
        border: 0;
        border-radius: 11px;
        box-shadow: 0 4px 12px rgba(31,45,61,.05);
    }

    .request-details .alert-success {
        background: #e6f7ed;
        color: #167348;
    }

    .request-details .alert-danger {
        background: #fff0f0;
        color: #b53b3b;
    }

    .request-details .btn-outline-info {
        border-radius: 8px;
        font-weight: 700;
        border-color: #2794a2;
        color: #087e8b;
    }

    .request-details .btn-outline-info:hover {
        background: #087e8b;
        border-color: #087e8b;
        color: #fff;
    }

    @media(max-width:767px) {
        .request-banner {
            padding: 21px;
        }

        .request-banner h3 {
            font-size: 19px;
        }

        .request-card .card-body {
            padding: 16px;
        }

        .request-card .card-header {
            padding: 15px 17px;
        }

        .plan-box {
            padding: 18px;
        }

        .plan-arrow {
            transform: rotate(90deg);
        }

        .action-panel {
            padding: 16px;
        }

        .detail-value {
            font-size: 13px;
        }
    }
</style>

<div class="container-fluid request-details">

    {{-- Header --}}
    <div class="request-banner mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h3>
                    <i class="fas fa-file-invoice-dollar mr-2"></i>
                    Upgrade Request #{{ $upgradeRequest->id }}
                </h3>
                <p>
                    Review shop subscription details and verify submitted payment.
                </p>
            </div>

            <div class="col-md-4 text-md-right mt-3 mt-md-0">
                <a href="{{ route('superadmin.subscription-upgrade-requests.index') }}"
                   class="btn btn-light btn-back">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Back to Requests
                </a>
            </div>
        </div>
    </div>

    {{-- Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Please check the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- Request Summary --}}
    <div class="card request-card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-info-circle text-info mr-2"></i>
                Request Summary
            </h3>
        </div>

        <div class="card-body">
            <div class="row">

                <div class="col-md-3 col-6 detail-item">
                    <div class="detail-label">Request ID</div>
                    <div class="detail-value">#{{ $upgradeRequest->id }}</div>
                </div>

                <div class="col-md-3 col-6 detail-item">
                    <div class="detail-label">Current Status</div>
                    <div class="detail-value">
                        <span class="status-pill {{ $statusClasses[$status] ?? 'status-pending' }}">
                            {{ $statusLabels[$status] ?? str_replace('_', ' ', $status) }}
                        </span>
                    </div>
                </div>

                <div class="col-md-3 col-6 detail-item">
                    <div class="detail-label">Submitted Date</div>
                    <div class="detail-value">
                        {{ $upgradeRequest->submitted_at
                            ? $upgradeRequest->submitted_at->format('d M Y, h:i A')
                            : $upgradeRequest->created_at->format('d M Y, h:i A') }}
                    </div>
                </div>

                <div class="col-md-3 col-6 detail-item">
                    <div class="detail-label">Payment Date</div>
                    <div class="detail-value">
                        {{ $upgradeRequest->payment_date
                            ? $upgradeRequest->payment_date->format('d M Y')
                            : 'Not Provided' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Shop Information --}}
    <div class="card request-card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-store text-info mr-2"></i>
                Shop Information
            </h3>
        </div>

        <div class="card-body">
            <div class="row">

                <div class="col-md-4 detail-item">
                    <div class="detail-label">Shop Name</div>
                    <div class="detail-value">
                        {{ $upgradeRequest->shop->name ?? 'Deleted Shop' }}
                    </div>
                </div>

                <div class="col-md-4 detail-item">
                    <div class="detail-label">Shop ID</div>
                    <div class="detail-value">
                        {{ $upgradeRequest->shop_id }}
                    </div>
                </div>

                <div class="col-md-4 detail-item">
                    <div class="detail-label">Shop Status</div>
                    <div class="detail-value">
                        {{ $upgradeRequest->shop->status ?? 'Not Available' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Plan Comparison --}}
    <div class="card request-card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-exchange-alt text-info mr-2"></i>
                Subscription Plan Comparison
            </h3>
        </div>

        <div class="card-body">
            <div class="row align-items-center">

                <div class="col-md-5 mb-3 mb-md-0">
                    <div class="plan-box">
                        <div class="detail-label">Current Plan</div>

                        <h4>
                            {{ $upgradeRequest->currentPlan->name ?? 'No Previous Plan' }}
                        </h4>

                        <div class="plan-price">
                            @if($upgradeRequest->currentPlan)
                                ₹{{ number_format((float) $upgradeRequest->currentPlan->monthly_price, 2) }}
                            @else
                                —
                            @endif
                        </div>

                        <small class="text-muted">Monthly Plan Price</small>
                    </div>
                </div>

                <div class="col-md-2 text-center mb-3 mb-md-0">
                    <i class="fas fa-arrow-right plan-arrow"></i>
                </div>

                <div class="col-md-5">
                    <div class="plan-box requested">
                        <div class="detail-label">Requested Plan</div>

                        <h4>
                            {{ $upgradeRequest->requestedPlan->name ?? 'Plan Unavailable' }}
                        </h4>

                        <div class="plan-price">
                            ₹{{ number_format((float) $upgradeRequest->amount, 2) }}
                        </div>

                        <small class="text-muted">
                            {{ ucfirst(str_replace('_', ' ', $upgradeRequest->billing_cycle ?? '')) }}
                            Billing Amount
                        </small>

                        @if($upgradeRequest->requestedPlan)
                            <div class="mt-3 small text-muted">
                                <div>
                                    <i class="fas fa-users mr-1"></i>
                                    Maximum Users:
                                    {{ $upgradeRequest->requestedPlan->max_users ?? 'Unlimited' }}
                                </div>
                                <div>
                                    <i class="fas fa-code-branch mr-1"></i>
                                    Maximum Branches:
                                    {{ $upgradeRequest->requestedPlan->max_branches ?? 'Unlimited' }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Payment Details --}}
    <div class="card request-card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-money-check-alt text-info mr-2"></i>
                Payment Information
            </h3>
        </div>

        <div class="card-body">
            <div class="row">

                <div class="col-md-4 detail-item">
                    <div class="detail-label">Payment Method</div>
                    <div class="detail-value text-uppercase">
                        {{ str_replace('_', ' ', $upgradeRequest->payment_method ?? 'Not Provided') }}
                    </div>
                </div>

                <div class="col-md-4 detail-item">
                    <div class="detail-label">Transaction Reference</div>
                    <div class="detail-value">
                        {{ $upgradeRequest->transaction_reference ?: 'Not Provided' }}
                    </div>
                </div>

                <div class="col-md-4 detail-item">
                    <div class="detail-label">Submitted Amount</div>
                    <div class="detail-value text-success">
                        ₹{{ number_format((float) $upgradeRequest->amount, 2) }}
                    </div>
                </div>

                <div class="col-md-4 detail-item">
                    <div class="detail-label">Billing Cycle</div>
                    <div class="detail-value">
                        {{ ucfirst(str_replace('_', ' ', $upgradeRequest->billing_cycle ?? '-')) }}
                    </div>
                </div>

                <div class="col-md-4 detail-item">
                    <div class="detail-label">Payment Date</div>
                    <div class="detail-value">
                        {{ $upgradeRequest->payment_date
                            ? $upgradeRequest->payment_date->format('d M Y')
                            : 'Not Provided' }}
                    </div>
                </div>

                <div class="col-md-4 detail-item">
                    <div class="detail-label">Payment Proof</div>
                    <div class="detail-value">
                        @if($upgradeRequest->payment_proof_path)
                            <a href="{{ route('superadmin.subscription-upgrade-requests.payment-proof', $upgradeRequest->id) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn btn-sm btn-outline-info">
                                <i class="fas fa-eye mr-1"></i>
                                View Payment Proof
                            </a>
                        @else
                            <span class="text-danger">Not Uploaded</span>
                        @endif
                    </div>
                </div>

            </div>

            @if($upgradeRequest->payment_notes)
                <div class="detail-label mt-2">Payment Notes</div>
                <div class="request-note">
                    {{ $upgradeRequest->payment_notes }}
                </div>
            @endif

        </div>
    </div>

    {{-- Payment Proof Preview --}}
    <div class="card request-card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-image text-info mr-2"></i>
                Payment Proof Preview
            </h3>
        </div>

        <div class="card-body text-center">

            @if($upgradeRequest->payment_proof_path)

                @php
                    $proofExtension = strtolower(
                        pathinfo($upgradeRequest->payment_proof_path, PATHINFO_EXTENSION)
                    );
                @endphp

                @if(in_array($proofExtension, ['jpg', 'jpeg', 'png', 'webp']))
                    <a href="{{ route('superadmin.subscription-upgrade-requests.payment-proof', $upgradeRequest->id) }}"
                       target="_blank"
                       rel="noopener noreferrer">
                        <img
                            src="{{ route('superadmin.subscription-upgrade-requests.payment-proof', $upgradeRequest->id) }}"
                            class="proof-preview"
                            alt="Payment Proof">
                    </a>
                @else
                    <div class="proof-placeholder">
                        <i class="fas fa-file-alt d-block"></i>
                        <p class="mb-2">Payment document uploaded.</p>
                        <a href="{{ route('superadmin.subscription-upgrade-requests.payment-proof', $upgradeRequest->id) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn btn-outline-info btn-sm">
                            <i class="fas fa-external-link-alt mr-1"></i>
                            Open Payment Document
                        </a>
                    </div>
                @endif

            @else

                <div class="proof-placeholder">
                    <i class="fas fa-file-upload d-block"></i>
                    <h6 class="font-weight-bold">No Payment Proof Available</h6>
                    <p class="mb-0">The shop has not uploaded a payment receipt.</p>
                </div>

            @endif

        </div>
    </div>

    {{-- Shop Request Note --}}
    @if($upgradeRequest->request_note)
        <div class="card request-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-comment-alt text-warning mr-2"></i>
                    Shop Request Note
                </h3>
            </div>

            <div class="card-body">
                <div class="request-note">
                    {{ $upgradeRequest->request_note }}
                </div>
            </div>
        </div>
    @endif

    {{-- Previous Admin Note --}}
    @if($upgradeRequest->admin_note)
        <div class="card request-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-user-shield text-info mr-2"></i>
                    Super Admin Remarks
                </h3>
            </div>

            <div class="card-body">
                <div class="admin-note">
                    {{ $upgradeRequest->admin_note }}
                </div>

                <div class="mt-3 small text-muted">
                    Reviewed by:
                    <strong>{{ $upgradeRequest->reviewer->name ?? 'Super Admin' }}</strong>

                    @if($upgradeRequest->reviewed_at)
                        | {{ $upgradeRequest->reviewed_at->format('d M Y, h:i A') }}
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- Review Actions --}}
    @if($canReview)

        <div class="card request-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-tasks text-info mr-2"></i>
                    Review & Approval Actions
                </h3>
            </div>

            <div class="card-body">

                {{-- Mark Under Verification --}}
                @if(in_array($status, ['pending', 'payment_submitted'], true))

                    <div class="action-panel">
                        <h6 class="font-weight-bold text-primary">
                            <i class="fas fa-search-dollar mr-2"></i>
                            Step 1: Verify Payment
                        </h6>

                        <p class="text-muted small">
                            Review the transaction details and payment proof before moving this request into verification.
                        </p>

                        <form method="POST"
                              action="{{ route('superadmin.subscription-upgrade-requests.under-verification', $upgradeRequest->id) }}"
                              onsubmit="return confirm('Move this request to Under Verification?')">
                            @csrf

                            <button type="submit" class="btn btn-verify">
                                <i class="fas fa-search mr-1"></i>
                                Mark Under Verification
                            </button>
                        </form>
                    </div>

                @endif

                {{-- Approve Request --}}
                @if($status === 'under_verification')

                    <div class="action-panel">
                        <h6 class="font-weight-bold text-success">
                            <i class="fas fa-check-circle mr-2"></i>
                            Step 2: Approve & Activate Subscription
                        </h6>

                        <p class="text-muted small">
                            Confirm that payment has been received. Approval activates the requested plan immediately and cancels the previous active subscription.
                        </p>

                        <form method="POST"
                              action="{{ route('superadmin.subscription-upgrade-requests.approve', $upgradeRequest->id) }}"
                              onsubmit="return confirm('Confirm payment verification and activate this subscription?')">

                            @csrf

                            <div class="form-group">
                                <label>Super Admin Remarks (Optional)</label>
                                <textarea name="admin_note"
                                          class="form-control"
                                          rows="3"
                                          maxlength="2000"
                                          placeholder="Enter payment verification remarks...">{{ old('admin_note') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-approve">
                                <i class="fas fa-check mr-1"></i>
                                Approve & Activate Plan
                            </button>

                        </form>
                    </div>

                @endif

                {{-- Reject Request --}}
                <div class="action-panel">
                    <h6 class="font-weight-bold text-danger">
                        <i class="fas fa-times-circle mr-2"></i>
                        Reject Upgrade Request
                    </h6>

                    <p class="text-muted small">
                        Provide a clear reason if the payment or request is invalid.
                    </p>

                    <form method="POST"
                          action="{{ route('superadmin.subscription-upgrade-requests.reject', $upgradeRequest->id) }}"
                          onsubmit="return confirm('Are you sure you want to reject this upgrade request?')">

                        @csrf

                        <div class="form-group">
                            <label>Rejection Reason <span class="text-danger">*</span></label>

                            <textarea name="admin_note"
                                      class="form-control"
                                      rows="3"
                                      maxlength="2000"
                                      required
                                      minlength="3"
                                      placeholder="Enter the reason for rejection...">{{ old('admin_note') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-reject">
                            <i class="fas fa-ban mr-1"></i>
                            Reject Request
                        </button>

                    </form>
                </div>

            </div>
        </div>

    @else

        <div class="alert {{ $status === 'activated' ? 'alert-success' : 'alert-danger' }}">
            @if($status === 'activated')
                <i class="fas fa-check-circle mr-2"></i>
                This request has already been approved and the subscription is activated.
            @else
                <i class="fas fa-times-circle mr-2"></i>
                This request has been rejected. No further review actions are available.
            @endif
        </div>

    @endif

</div>

@endsection
