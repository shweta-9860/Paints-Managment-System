
@extends('superadmin.layouts.app')

@section('title', 'Activity Details')

@push('styles')
<style>
    .activity-details-page {
        color: #263746;
    }

    /* Banner */
    .activity-banner {
        position: relative;
        overflow: hidden;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 18px;
        padding: 27px 30px;
        margin-bottom: 24px;
        border-radius: 15px;
        background: linear-gradient(115deg, #082F52 0%, #075B83 58%, #0B7894 100%);
        box-shadow: 0 8px 22px rgba(8, 47, 82, .16);
    }

    .activity-banner::before {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        right: 110px;
        top: -140px;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
    }

    .activity-banner::after {
        content: "";
        position: absolute;
        width: 170px;
        height: 170px;
        right: -45px;
        bottom: -110px;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
    }

    .activity-banner-content,
    .activity-banner-action {
        position: relative;
        z-index: 1;
    }

    .activity-banner-icon {
        width: 48px;
        height: 48px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 13px;
        border-radius: 13px;
        background: rgba(255,255,255,.16);
        color: #fff;
        font-size: 21px;
        vertical-align: middle;
    }

    .activity-banner h4 {
        display: inline-block;
        color: #fff;
        font-size: 22px;
        font-weight: 800;
        margin: 0;
        vertical-align: middle;
    }

    .activity-banner p {
        color: rgba(255,255,255,.78);
        font-size: 12px;
        margin: 10px 0 0 61px;
    }

    .activity-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 15px;
        border: 1px solid rgba(255,255,255,.35);
        border-radius: 8px;
        background: rgba(255,255,255,.12);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none !important;
        transition: .2s;
    }

    .activity-back-btn:hover {
        color: #075B83;
        background: #fff;
        transform: translateY(-2px);
    }

    /* Cards */
    .activity-card {
        background: #fff;
        border: 1px solid #edf1f5;
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(25,45,75,.045);
        margin-bottom: 22px;
        overflow: hidden;
    }

    .activity-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding: 18px 21px;
        border-bottom: 1px solid #edf1f5;
    }

    .activity-card-header h5 {
        color: #243650;
        font-size: 14px;
        font-weight: 800;
        margin: 0;
    }

    .activity-card-header h5 i {
        color: #087f83;
        margin-right: 8px;
    }

    .activity-card-body {
        padding: 21px;
    }

    /* Event Summary */
    .event-summary {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 20px;
        border: 1px solid #edf1f5;
        border-radius: 12px;
        background: #f8fafc;
        margin-bottom: 20px;
    }

    .event-summary-icon {
        width: 58px;
        height: 58px;
        min-width: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        font-size: 23px;
    }

    .event-summary h5 {
        color: #243650;
        font-size: 16px;
        font-weight: 800;
        margin: 0 0 6px;
    }

    .event-summary p {
        color: #8290a3;
        font-size: 11px;
        margin: 0;
    }

    .event-status {
        display: inline-flex;
        align-items: center;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .event-status-success {
        background: #e6f7f2;
        color: #149477;
    }

    .event-status-failed {
        background: #fff0f1;
        color: #d64555;
    }

    /* Information Grid */
    .activity-section-title {
        color: #243650;
        font-size: 12px;
        font-weight: 800;
        margin: 5px 0 10px;
    }

    .activity-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        column-gap: 25px;
    }

    .activity-info-item {
        min-width: 0;
        padding: 14px 0;
        border-bottom: 1px solid #f0f3f7;
    }

    .activity-info-label {
        display: block;
        color: #8290a3;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .45px;
        margin-bottom: 7px;
    }

    .activity-info-value {
        display: block;
        color: #30445e;
        font-size: 12px;
        font-weight: 700;
        overflow-wrap: anywhere;
        line-height: 1.6;
    }

    .activity-info-value code {
        color: #087f83;
        font-size: 11px;
        word-break: break-all;
    }

    .activity-info-icon {
        color: #087f83;
        margin-right: 5px;
        font-size: 11px;
    }

    /* Failure Reason */
    .failure-panel {
        padding: 16px;
        border: 1px solid #ffe2e4;
        border-left: 4px solid #d64555;
        border-radius: 10px;
        background: #fff7f7;
    }

    .failure-panel-title {
        color: #bd3949;
        font-size: 11px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .failure-panel-content {
        color: #a83c49;
        font-size: 12px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    /* Browser Information */
    .browser-info-panel {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 16px;
        border: 1px solid #e5edf5;
        border-radius: 10px;
        background: #f7fafc;
    }

    .browser-info-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: #eaf3ff;
        color: #1677F2;
        font-size: 18px;
    }

    .browser-info-content {
        min-width: 0;
        flex: 1;
    }

    .browser-info-content strong {
        display: block;
        color: #30445e;
        font-size: 11px;
        margin-bottom: 6px;
    }

    .browser-info-content span {
        display: block;
        color: #64748b;
        font-size: 11px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    /* Right Summary */
    .summary-highlight {
        padding: 15px;
        border-radius: 10px;
        background: #f2f7fc;
        margin-bottom: 15px;
    }

    .summary-highlight small {
        display: block;
        color: #8290a3;
        font-size: 10px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .summary-highlight strong {
        color: #075B83;
        font-size: 20px;
        font-weight: 800;
    }

    /* Metadata */
    .metadata-panel {
        padding: 15px;
        border: 1px solid #e8eef4;
        border-radius: 10px;
        background: #f7fafc;
        overflow-x: auto;
    }

    .metadata-panel pre {
        color: #42627d;
        font-size: 11px;
        line-height: 1.7;
        margin: 0;
        white-space: pre-wrap;
        word-break: break-word;
    }

    .metadata-empty {
        padding: 20px 12px;
        border: 1px dashed #dce5ee;
        border-radius: 9px;
        background: #fafcfe;
        color: #94a3b8;
        text-align: center;
        font-size: 11px;
    }

    .metadata-empty i {
        display: block;
        font-size: 23px;
        margin-bottom: 8px;
        color: #b6c4d1;
    }

    .activity-footer-note {
        padding: 13px 15px;
        border-radius: 9px;
        background: #f2f7fc;
        color: #64748b;
        font-size: 10px;
        line-height: 1.6;
    }

    @media(max-width: 767px) {
        .activity-banner {
            padding: 21px 18px;
        }

        .activity-banner h4 {
            font-size: 18px;
        }

        .activity-banner p {
            margin-left: 0;
            line-height: 1.6;
        }

        .activity-banner-icon {
            width: 42px;
            height: 42px;
            font-size: 18px;
        }

        .activity-card-body {
            padding: 15px;
        }

        .activity-info-grid {
            grid-template-columns: 1fr;
        }

        .event-summary {
            padding: 14px;
            gap: 11px;
        }

        .event-summary-icon {
            width: 48px;
            height: 48px;
            min-width: 48px;
            font-size: 19px;
        }

        .event-summary h5 {
            font-size: 14px;
        }
    }
</style>
@endpush

@section('content')

@php
    $log = $authActivityLog;

    $eventLabels = [
        'login' => 'Successful Login',
        'logout' => 'Logout',
        'failed_login' => 'Failed Login',
        'failed_otp' => 'Failed OTP Verification',
    ];

    $eventIcons = [
        'login' => 'fa-sign-in-alt',
        'logout' => 'fa-sign-out-alt',
        'failed_login' => 'fa-times-circle',
        'failed_otp' => 'fa-key',
    ];

    $eventColors = [
        'login' => ['#e6f7f2', '#149477'],
        'logout' => ['#eaf3ff', '#2878c8'],
        'failed_login' => ['#fff0f1', '#d64555'],
        'failed_otp' => ['#fff5df', '#d89520'],
    ];

    $event = $log->event_type;

    $colors = $eventColors[$event] ?? ['#edf4fa', '#52647b'];

    $metadata = $log->metadata ?? [];

    $duration = $log->duration_seconds;

    if ($duration !== null) {
        $hours = intdiv((int) $duration, 3600);
        $minutes = intdiv(((int) $duration) % 3600, 60);
        $seconds = ((int) $duration) % 60;

        $durationText = ($hours ? $hours . 'h ' : '')
            . ($minutes ? $minutes . 'm ' : '')
            . $seconds . 's';
    } else {
        $durationText = 'Not available';
    }

    $eventLabel = $eventLabels[$event]
        ?? ucwords(str_replace('_', ' ', $event ?? 'Unknown Event'));

    $browserName = 'Unknown Browser';
    $userAgent = $log->user_agent ?? '';

    if (preg_match('/Edg(e|A|iOS)?\//i', $userAgent)) {
        $browserName = 'Microsoft Edge';
    } elseif (preg_match('/OPR\//i', $userAgent)) {
        $browserName = 'Opera';
    } elseif (preg_match('/SamsungBrowser\//i', $userAgent)) {
        $browserName = 'Samsung Internet';
    } elseif (preg_match('/Firefox\//i', $userAgent)) {
        $browserName = 'Mozilla Firefox';
    } elseif (preg_match('/Chrome\//i', $userAgent)) {
        $browserName = 'Google Chrome';
    } elseif (preg_match('/Safari\//i', $userAgent)) {
        $browserName = 'Safari';
    } elseif (preg_match('/MSIE|Trident/i', $userAgent)) {
        $browserName = 'Internet Explorer';
    }

    $isSuccessful = $log->status === 'success';
@endphp

<div class="container-fluid activity-details-page">

    {{-- Page Banner --}}
    <div class="activity-banner">

        <div class="activity-banner-content">

            <div>
                <span class="activity-banner-icon">
                    <i class="fas fa-shield-alt"></i>
                </span>

                <h4>Activity Details</h4>
            </div>

            <p>
                Detailed authentication event information and security activity.
            </p>

        </div>

        <div class="activity-banner-action">
            <a href="{{ route('superadmin.audit-logs.index') }}"
               class="activity-back-btn">
                <i class="fas fa-arrow-left"></i>
                Back to Activity Logs
            </a>
        </div>

    </div>

    <div class="row">

        {{-- Left Column --}}
        <div class="col-lg-8">

            {{-- Authentication Event --}}
            <div class="activity-card">

                <div class="activity-card-header">

                    <h5>
                        <i class="fas fa-fingerprint"></i>
                        Authentication Event
                    </h5>

                    @if($isSuccessful)
                        <span class="event-status event-status-success">
                            <i class="fas fa-check-circle mr-1"></i>
                            Successful
                        </span>
                    @else
                        <span class="event-status event-status-failed">
                            <i class="fas fa-times-circle mr-1"></i>
                            Failed
                        </span>
                    @endif

                </div>

                <div class="activity-card-body">

                    {{-- Event Summary --}}
                    <div class="event-summary">

                        <div class="event-summary-icon"
                             style="background:{{ $colors[0] }};color:{{ $colors[1] }};">

                            <i class="fas {{ $eventIcons[$event] ?? 'fa-history' }}"></i>

                        </div>

                        <div>
                            <h5>{{ $eventLabel }}</h5>

                            <p>
                                Activity ID: #{{ $log->id }}
                                &nbsp; | &nbsp;
                                {{ $log->created_at?->format('d M Y, h:i:s A') ?? 'N/A' }}
                            </p>
                        </div>

                    </div>

                    {{-- User Information --}}
                    <div class="activity-section-title">
                        <i class="fas fa-user-circle activity-info-icon"></i>
                        User Information
                    </div>

                    <div class="activity-info-grid">

                        <div class="activity-info-item">
                            <span class="activity-info-label">User Name</span>
                            <span class="activity-info-value">
                                {{ $log->user_name ?: 'Unknown User' }}
                            </span>
                        </div>

                        <div class="activity-info-item">
                            <span class="activity-info-label">User ID</span>
                            <span class="activity-info-value">
                                {{ $log->user_id ?? 'N/A' }}
                            </span>
                        </div>

                        <div class="activity-info-item">
                            <span class="activity-info-label">User Role</span>
                            <span class="activity-info-value">
                                {{ $log->role
                                    ? ucwords(str_replace('_', ' ', $log->role))
                                    : 'Unknown' }}
                            </span>
                        </div>

                        <div class="activity-info-item">
                            <span class="activity-info-label">Authentication Guard</span>
                            <span class="activity-info-value">
                                {{ $log->guard === 'superadmin'
                                    ? 'Super Admin'
                                    : ucfirst($log->guard ?? 'Unknown') }}
                            </span>
                        </div>

                    </div>

                    {{-- Security Information --}}
                    <div class="activity-section-title mt-4">
                        <i class="fas fa-lock activity-info-icon"></i>
                        Security Information
                    </div>

                    <div class="activity-info-grid">

                        <div class="activity-info-item">
                            <span class="activity-info-label">IP Address</span>
                            <span class="activity-info-value">
                                <code>{{ $log->ip_address ?: 'Not available' }}</code>
                            </span>
                        </div>

                        <div class="activity-info-item">
                            <span class="activity-info-label">Event Status</span>
                            <span class="activity-info-value">
                                {{ ucfirst($log->status ?? 'Unknown') }}
                            </span>
                        </div>

                        <div class="activity-info-item">
                            <span class="activity-info-label">Session ID</span>
                            <span class="activity-info-value">
                                <code>{{ $log->session_id ?: 'Not available' }}</code>
                            </span>
                        </div>

                        <div class="activity-info-item">
                            <span class="activity-info-label">Record Updated</span>
                            <span class="activity-info-value">
                                {{ $log->updated_at?->format('d M Y, h:i:s A') ?? 'N/A' }}
                            </span>
                        </div>

                    </div>

                    {{-- Timing Information --}}
                    <div class="activity-section-title mt-4">
                        <i class="fas fa-clock activity-info-icon"></i>
                        Session & Timing Information
                    </div>

                    <div class="activity-info-grid">

                        <div class="activity-info-item">
                            <span class="activity-info-label">Login Time</span>
                            <span class="activity-info-value">
                                {{ $log->login_at?->format('d M Y, h:i:s A') ?? 'N/A' }}
                            </span>
                        </div>

                        <div class="activity-info-item">
                            <span class="activity-info-label">Logout Time</span>
                            <span class="activity-info-value">
                                {{ $log->logout_at?->format('d M Y, h:i:s A')
                                    ?? 'Not logged out / Not applicable' }}
                            </span>
                        </div>

                        <div class="activity-info-item">
                            <span class="activity-info-label">Session Duration</span>
                            <span class="activity-info-value">
                                {{ $durationText }}
                            </span>
                        </div>

                        <div class="activity-info-item">
                            <span class="activity-info-label">Created At</span>
                            <span class="activity-info-value">
                                {{ $log->created_at?->format('d M Y, h:i:s A') ?? 'N/A' }}
                            </span>
                        </div>

                    </div>

                    {{-- Failure Reason --}}
                    @if($log->failure_reason)
                        <div class="mt-4">

                            <div class="activity-info-label mb-2">
                                Failure Reason
                            </div>

                            <div class="failure-panel">

                                <div class="failure-panel-title">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>
                                    Authentication Failure Information
                                </div>

                                <div class="failure-panel-content">
                                    {{ $log->failure_reason }}
                                </div>

                            </div>

                        </div>
                    @endif

                </div>

            </div>

            {{-- Browser Information --}}
            <div class="activity-card">

                <div class="activity-card-header">
                    <h5>
                        <i class="fas fa-globe"></i>
                        Browser & Device Information
                    </h5>
                </div>

                <div class="activity-card-body">

                    <div class="browser-info-panel">

                        <div class="browser-info-icon">
                            <i class="fas fa-window-maximize"></i>
                        </div>

                        <div class="browser-info-content">

                            <strong>{{ $browserName }}</strong>

                            <span>
                                {{ $userAgent ?: 'Browser information not available' }}
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- Right Column --}}
        <div class="col-lg-4">

            {{-- Event Summary --}}
            <div class="activity-card">

                <div class="activity-card-header">
                    <h5>
                        <i class="fas fa-chart-pie"></i>
                        Event Summary
                    </h5>
                </div>

                <div class="activity-card-body">

                    <div class="summary-highlight">
                        <small>ACTIVITY ID</small>
                        <strong>#{{ $log->id }}</strong>
                    </div>

                    <div class="activity-info-item">
                        <span class="activity-info-label">Event Type</span>
                        <span class="activity-info-value">
                            {{ $eventLabel }}
                        </span>
                    </div>

                    <div class="activity-info-item">
                        <span class="activity-info-label">Status</span>
                        <span class="activity-info-value">
                            @if($isSuccessful)
                                <span class="event-status event-status-success">
                                    Successful
                                </span>
                            @else
                                <span class="event-status event-status-failed">
                                    Failed
                                </span>
                            @endif
                        </span>
                    </div>

                    <div class="activity-info-item">
                        <span class="activity-info-label">Authentication Guard</span>
                        <span class="activity-info-value">
                            {{ $log->guard ?? 'N/A' }}
                        </span>
                    </div>

                    <div class="activity-info-item">
                        <span class="activity-info-label">Recorded At</span>
                        <span class="activity-info-value">
                            {{ $log->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                        </span>
                    </div>

                </div>

            </div>

            {{-- Additional Metadata --}}
            <div class="activity-card">

                <div class="activity-card-header">
                    <h5>
                        <i class="fas fa-code"></i>
                        Additional Metadata
                    </h5>
                </div>

                <div class="activity-card-body">

                    @if(!empty($metadata))

                        <div class="metadata-panel">
                            <pre>{{ json_encode(
                                $metadata,
                                JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
                            ) }}</pre>
                        </div>

                    @else

                        <div class="metadata-empty">
                            <i class="fas fa-database"></i>
                            No additional metadata available for this event.
                        </div>

                    @endif

                </div>

            </div>

            {{-- Information Note --}}
            <div class="activity-footer-note">
                <i class="fas fa-shield-alt mr-1" style="color:#087f83;"></i>
                This information is recorded by the authentication activity monitoring system for security and auditing purposes.
            </div>

        </div>

    </div>

</div>

@endsection
