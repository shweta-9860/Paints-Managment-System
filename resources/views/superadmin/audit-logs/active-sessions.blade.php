
@extends('superadmin.layouts.app')

@section('title', 'Active Sessions')

@push('styles')
<style>
    .active-sessions-page {
        color: #263746;
    }

    /* Page Banner */
    .session-page-banner {
        position: relative;
        overflow: hidden;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        padding: 27px 30px;
        margin-bottom: 24px;
        border-radius: 15px;
        background: linear-gradient(115deg, #082F52 0%, #075B83 58%, #0B7894 100%);
        box-shadow: 0 8px 22px rgba(8, 47, 82, .16);
    }

    .session-page-banner::before {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        right: 110px;
        top: -135px;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
    }

    .session-page-banner::after {
        content: "";
        position: absolute;
        width: 170px;
        height: 170px;
        right: -45px;
        bottom: -110px;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
    }

    .session-banner-content,
    .session-banner-action {
        position: relative;
        z-index: 1;
    }

    .session-banner-icon {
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

    .session-page-banner h3 {
        display: inline-block;
        color: #fff;
        font-size: 22px;
        font-weight: 800;
        margin: 0;
        vertical-align: middle;
    }

    .session-page-banner p {
        color: rgba(255,255,255,.78);
        font-size: 12px;
        margin: 10px 0 0 61px;
    }

    .session-banner-action .btn {
        padding: 10px 16px;
        border: 1px solid rgba(255,255,255,.35);
        border-radius: 8px;
        background: rgba(255,255,255,.12);
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        transition: .2s;
    }

    .session-banner-action .btn:hover {
        background: #fff;
        color: #075B83;
        transform: translateY(-2px);
    }

    /* Alerts */
    .session-alert {
        border: 0;
        border-radius: 10px;
        font-size: 12px;
        box-shadow: 0 4px 14px rgba(25,45,75,.05);
    }

    /* Statistics */
    .session-stat-card {
        position: relative;
        overflow: hidden;
        min-height: 120px;
        border: 1px solid #edf1f5;
        border-left: 4px solid #1677F2 !important;
        border-radius: 13px;
        background: #fff;
        box-shadow: 0 4px 15px rgba(25,45,75,.045);
        transition: .25s;
    }

    .session-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(25,45,75,.09);
    }

    .session-stat-card::after {
        content: "";
        position: absolute;
        width: 100px;
        height: 100px;
        right: -35px;
        bottom: -50px;
        border-radius: 50%;
        background: rgba(22,119,242,.045);
    }

    .session-stat-icon {
        width: 53px;
        height: 53px;
        min-width: 53px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: #eaf3ff;
        color: #1677F2;
        font-size: 22px;
    }

    .session-stat-label {
        color: #8290a3;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .5px;
        margin-bottom: 5px;
    }

    .session-stat-value {
        color: #243650;
        font-size: 25px;
        font-weight: 800;
        line-height: 1.1;
    }

    .session-stat-subtitle {
        display: block;
        margin-top: 5px;
        color: #159879;
        font-size: 10px;
        font-weight: 600;
    }

    /* Main Card */
    .session-main-card {
        border: 1px solid #edf1f5;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 4px 16px rgba(25,45,75,.045);
        overflow: hidden;
        margin-bottom: 22px;
    }

    .session-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding: 19px 21px;
        border-bottom: 1px solid #edf1f5;
        background: #fff;
    }

    .session-card-header h5 {
        color: #243650;
        font-size: 14px;
        font-weight: 800;
        margin: 0 0 5px;
    }

    .session-card-header small {
        color: #8290a3;
        font-size: 11px;
    }

    .session-count-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        border-radius: 7px;
        background: #eaf3ff;
        color: #1677F2;
        font-size: 11px;
        font-weight: 800;
    }

    /* Table */
    .session-table {
        min-width: 1150px;
        margin: 0;
        font-size: 12px;
        white-space: nowrap;
    }

    .session-table thead th {
        padding: 14px 12px;
        border-top: 0;
        border-bottom: 1px solid #e9eef4;
        background: #f5f8fb;
        color: #64748b;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .45px;
        vertical-align: middle;
    }

    .session-table tbody td {
        padding: 14px 12px;
        border-top: 1px solid #f0f3f7;
        color: #52647b;
        font-size: 11px;
        vertical-align: middle;
    }

    .session-table tbody tr {
        transition: background .2s;
    }

    .session-table tbody tr:hover {
        background: #f8fbff;
    }

    .session-user-name {
        color: #243650;
        font-size: 12px;
        font-weight: 800;
    }

    .session-user-id {
        display: block;
        margin-top: 3px;
        color: #94a3b8;
        font-size: 10px;
    }

    .role-label {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 6px;
        background: #edf4fa;
        color: #42627d;
        font-size: 10px;
        font-weight: 700;
    }

    .browser-label {
        display: inline-flex;
        align-items: center;
        padding: 6px 9px;
        border-radius: 6px;
        background: #eff5fb;
        color: #36536f;
        font-size: 11px;
        font-weight: 700;
    }

    .session-status {
        display: inline-flex;
        align-items: center;
        padding: 5px 9px;
        border-radius: 20px;
        background: #e6f7f2;
        color: #149477;
        font-size: 10px;
        font-weight: 800;
    }

    .status-dot {
        width: 7px;
        height: 7px;
        margin-right: 6px;
        border-radius: 50%;
        background: #16a36c;
    }

    .session-id-text {
        display: inline-block;
        padding: 5px 7px;
        border-radius: 5px;
        background: #f3f5f8;
        color: #64748b;
        font-family: monospace;
        font-size: 10px;
    }

    .session-ip {
        color: #52647b;
        font-family: monospace;
        font-size: 11px;
    }

    /* Actions */
    .session-actions {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 6px;
    }

    .session-action-btn {
        width: 100%;
        min-width: 112px;
        padding: 6px 9px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 700;
        transition: .2s;
    }

    .session-action-btn:hover {
        transform: translateY(-1px);
    }

    /* Empty State */
    .empty-session-icon {
        width: 68px;
        height: 68px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: auto;
        border-radius: 18px;
        background: #eff5fb;
        color: #8ba1b5;
        font-size: 27px;
    }

    .session-empty-title {
        color: #344b63;
        font-size: 13px;
        font-weight: 800;
    }

    .session-empty-description {
        color: #94a3b8;
        font-size: 11px;
    }

    /* Pagination */
    .session-card-footer {
        padding: 15px 20px;
        border-top: 1px solid #edf1f5;
        background: #fff;
    }

    .session-card-footer .pagination {
        margin: 0;
    }

    .session-card-footer .page-link {
        color: #075B83;
        border-color: #e5ebf1;
        font-size: 11px;
    }

    .session-card-footer .page-item.active .page-link {
        border-color: #075B83;
        background: #075B83;
        color: #fff;
    }

    @media(max-width: 767.98px) {
        .session-page-banner {
            padding: 21px 18px;
        }

        .session-page-banner h3 {
            font-size: 18px;
        }

        .session-page-banner p {
            margin-left: 0;
            line-height: 1.6;
        }

        .session-banner-icon {
            width: 42px;
            height: 42px;
            font-size: 18px;
        }

        .session-card-header {
            padding: 15px;
        }

        .session-card-footer {
            padding: 14px;
        }

        .session-card-footer .d-flex {
            align-items: flex-start !important;
        }
    }
</style>
@endpush

@section('content')

<div class="container-fluid active-sessions-page">

    {{-- Page Banner --}}
    <div class="session-page-banner">

        <div class="session-banner-content">
            <div>
                <span class="session-banner-icon">
                    <i class="fas fa-desktop"></i>
                </span>

                <h3>Active Sessions</h3>
            </div>

            <p>
                Monitor logged-in users, track session activity and remotely manage access.
            </p>
        </div>

        <div class="session-banner-action">
            <a href="{{ route('superadmin.audit-logs.index') }}"
               class="btn">
                <i class="fas fa-arrow-left mr-1"></i>
                Authentication Logs
            </a>
        </div>

    </div>

    {{-- Notifications --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show session-alert">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show session-alert">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger session-alert">
            <i class="fas fa-exclamation-triangle mr-2"></i>

            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Statistics --}}
    <div class="row mb-3">

        <div class="col-xl-3 col-md-6 col-sm-8 col-12 mb-3">
            <div class="card session-stat-card h-100">
                <div class="card-body d-flex align-items-center">

                    <div class="session-stat-icon">
                        <i class="fas fa-users"></i>
                    </div>

                    <div class="ml-3">
                        <div class="session-stat-label">
                            ACTIVE SESSIONS
                        </div>

                        <div class="session-stat-value">
                            {{ number_format($activeCount) }}
                        </div>

                        <span class="session-stat-subtitle">
                            <i class="fas fa-circle mr-1" style="font-size:7px;"></i>
                            Currently logged in
                        </span>
                    </div>

                </div>
            </div>
        </div>

    </div>

    {{-- Sessions Table --}}
    <div class="session-main-card">

        <div class="session-card-header">

            <div>
                <h5>
                    <i class="fas fa-list-ul mr-2" style="color:#075B83;"></i>
                    Currently Logged-in Users
                </h5>

                <small>
                    View and remotely manage active login sessions.
                </small>
            </div>

            <span class="session-count-badge">
                <i class="fas fa-desktop"></i>
                {{ $activeSessions->total() }} Sessions
            </span>

        </div>

        <div class="table-responsive">

            <table class="table table-hover session-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Role</th>
                        <th>Guard</th>
                        <th>IP Address</th>
                        <th>Login Time</th>
                        <th>Last Activity</th>
                        <th>Browser</th>
                        <th>Status</th>
                        <th>Session ID</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($activeSessions as $index => $session)

                        @php
                            $userAgent = $session->user_agent ?? '';

                            $browserName = 'Unknown Browser';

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
                        @endphp

                        <tr>

                            {{-- Number --}}
                            <td class="text-muted">
                                {{ $activeSessions->firstItem() + $index }}
                            </td>

                            {{-- User --}}
                            <td>
                                <span class="session-user-name">
                                    {{ $session->user_name ?? 'Unknown User' }}
                                </span>

                                <span class="session-user-id">
                                    User ID: {{ $session->user_id ?? 'N/A' }}
                                </span>
                            </td>

                            {{-- Role --}}
                            <td>
                                <span class="role-label">
                                    {{ $session->role
                                        ? ucwords(str_replace('_', ' ', $session->role))
                                        : 'N/A' }}
                                </span>
                            </td>

                            {{-- Guard --}}
                            <td>
                                {{ $session->guard === 'superadmin'
                                    ? 'Super Admin'
                                    : 'Web' }}
                            </td>

                            {{-- IP Address --}}
                            <td>
                                <span class="session-ip">
                                    {{ $session->ip_address ?? 'N/A' }}
                                </span>
                            </td>

                            {{-- Login Time --}}
                            <td>
                                @if($session->login_at)
                                    <div class="font-weight-bold text-dark">
                                        {{ $session->login_at->format('d M Y') }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $session->login_at->format('h:i A') }}
                                    </small>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>

                            {{-- Last Activity --}}
                            <td>
                                @if($session->session_last_activity)
                                    @php
                                        $lastActivity = \Illuminate\Support\Carbon::createFromTimestamp(
                                            (int) $session->session_last_activity,
                                            config('app.timezone')
                                        );
                                    @endphp

                                    <div class="font-weight-bold text-dark">
                                        {{ $lastActivity->format('d M Y') }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $lastActivity->format('h:i A') }}
                                    </small>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>

                            {{-- Browser --}}
                            <td>
                                <span class="browser-label">
                                    <i class="fas fa-globe mr-1"
                                       style="color:#1677F2;"></i>
                                    {{ $browserName }}
                                </span>
                            </td>

                            {{-- Status --}}
                            <td>
                                <span class="session-status">
                                    <span class="status-dot"></span>
                                    Active
                                </span>
                            </td>

                            {{-- Session ID --}}
                            <td style="min-width:140px;">
                                <span class="session-id-text"
                                      title="{{ $session->session_id }}">
                                    {{ \Illuminate\Support\Str::limit(
                                        $session->session_id ?? 'N/A',
                                        16
                                    ) }}
                                </span>
                            </td>

                            {{-- Actions --}}
                            <td class="text-center" style="min-width:145px;">

                                <div class="session-actions">

                                    {{-- Logout Selected Session --}}
                                    <form method="POST"
                                          action="{{ route(
                                              'superadmin.audit-logs.sessions.logout',
                                              $session->id
                                          ) }}"
                                          onsubmit="return confirm('Are you sure you want to logout this selected session?');">

                                        @csrf

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger session-action-btn">
                                            <i class="fas fa-sign-out-alt mr-1"></i>
                                            Logout
                                        </button>

                                    </form>

                                    {{-- Logout All User Sessions --}}
                                    <form method="POST"
                                          action="{{ route(
                                              'superadmin.audit-logs.sessions.logout-all',
                                              $session->id
                                          ) }}"
                                          onsubmit="return confirm('This will logout ALL active sessions of this user. Continue?');">

                                        @csrf

                                        <button type="submit"
                                                class="btn btn-sm btn-danger session-action-btn">
                                            <i class="fas fa-power-off mr-1"></i>
                                            Logout All
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="11" class="text-center py-5">

                                <div class="empty-session-icon mb-3">
                                    <i class="fas fa-desktop"></i>
                                </div>

                                <div class="session-empty-title">
                                    No Active Sessions Found
                                </div>

                                <p class="session-empty-description mb-0 mt-1">
                                    No active login sessions are currently available.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($activeSessions->hasPages())
            <div class="session-card-footer">

                <div class="d-flex justify-content-between align-items-center flex-wrap">

                    <small class="text-muted mb-2 mb-md-0">
                        Showing {{ $activeSessions->firstItem() }}
                        to {{ $activeSessions->lastItem() }}
                        of {{ $activeSessions->total() }} sessions
                    </small>

                    <div>
                        {{ $activeSessions->links() }}
                    </div>

                </div>

            </div>
        @endif

    </div>

</div>

@endsection
