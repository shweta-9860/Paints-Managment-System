
@extends('superadmin.layouts.app')

@section('title', 'Authentication Activity Logs')

@push('styles')
<style>
    .audit-page {
        color: #334155;
    }

    /* Page Banner */
    .audit-banner {
        position: relative;
        overflow: hidden;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 27px 30px;
        margin-bottom: 24px;
        border-radius: 16px;
        background: linear-gradient(115deg, #082f52 0%, #075b83 58%, #0b7894 100%);
        box-shadow: 0 8px 22px rgba(8, 47, 82, .16);
    }

    .audit-banner::before,
    .audit-banner::after {
        content: "";
        position: absolute;
        border: 1px solid rgba(255,255,255,.10);
        border-radius: 50%;
        pointer-events: none;
    }

    .audit-banner::before {
        width: 230px;
        height: 230px;
        right: 90px;
        top: -135px;
    }

    .audit-banner::after {
        width: 180px;
        height: 180px;
        right: -35px;
        bottom: -115px;
    }

    .audit-banner-content {
        position: relative;
        z-index: 1;
    }

    .audit-banner h4 {
        color: #fff;
        font-size: 22px;
        font-weight: 800;
        margin: 0 0 7px;
    }

    .audit-banner p {
        color: rgba(255,255,255,.76);
        font-size: 12px;
        margin: 0;
        max-width: 650px;
        line-height: 1.6;
    }

    .audit-banner-icon {
        position: relative;
        z-index: 1;
        width: 65px;
        height: 65px;
        min-width: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 18px;
        color: #fff;
        font-size: 27px;
        background: rgba(255,255,255,.13);
        border: 1px solid rgba(255,255,255,.18);
        box-shadow: inset 0 1px 10px rgba(255,255,255,.08);
    }

    .audit-banner-actions {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 18px;
        flex-wrap: wrap;
    }

    .audit-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 15px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none !important;
        transition: .2s ease;
        white-space: nowrap;
    }

    .audit-btn-light {
        color: #075b83;
        background: #fff;
        border: 1px solid #fff;
    }

    .audit-btn-light:hover {
        color: #082f52;
        background: #edf7fc;
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(0,0,0,.12);
    }

    /* Statistics */
    .audit-stat-card {
        position: relative;
        overflow: hidden;
        min-height: 112px;
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 17px;
        margin-bottom: 19px;
        background: #fff;
        border: 1px solid #edf1f5;
        border-radius: 13px;
        box-shadow: 0 4px 14px rgba(25,45,75,.035);
        transition: .25s ease;
    }

    .audit-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(25,45,75,.08);
    }

    .audit-stat-icon {
        width: 46px;
        height: 46px;
        min-width: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 18px;
    }

    .audit-stat-info {
        min-width: 0;
    }

    .audit-stat-info small {
        display: block;
        color: #8290a3;
        font-size: 10px;
        font-weight: 700;
        margin-bottom: 7px;
        white-space: nowrap;
    }

    .audit-stat-info strong {
        display: block;
        color: #243650;
        font-size: 23px;
        font-weight: 800;
        line-height: 1;
    }

    /* Common Cards */
    .audit-card {
        background: #fff;
        border: 1px solid #edf1f5;
        border-radius: 13px;
        box-shadow: 0 4px 15px rgba(25,45,75,.035);
        margin-bottom: 22px;
        overflow: hidden;
    }

    .audit-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        padding: 17px 20px;
        border-bottom: 1px solid #edf1f5;
    }

    .audit-card-header h5 {
        color: #243650;
        font-size: 13px;
        font-weight: 800;
        margin: 0;
    }

    .audit-card-header h5 i {
        color: #087f83;
    }

    .audit-card-body {
        padding: 20px;
    }

    /* Filters */
    .audit-filter label {
        display: block;
        color: #52647b;
        font-size: 10px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .audit-filter .form-control {
        height: 39px;
        border: 1px solid #e5ebf1;
        border-radius: 8px;
        color: #30445e;
        font-size: 11px;
        box-shadow: none;
        background-color: #fff;
    }

    .audit-filter .form-control:focus {
        border-color: #1677f2;
        box-shadow: 0 0 0 2px rgba(22,119,242,.07);
    }

    .audit-search-btn {
        width: 100%;
        height: 39px;
        border: 0;
        border-radius: 8px;
        color: #fff;
        background: #075b83;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
        transition: .2s;
    }

    .audit-search-btn:hover {
        background: #082f52;
        box-shadow: 0 4px 10px rgba(8,47,82,.15);
    }

    .audit-reset-btn {
        display: inline-flex;
        width: 100%;
        height: 39px;
        align-items: center;
        justify-content: center;
        padding: 0 12px;
        border: 1px solid #e5ebf1;
        border-radius: 8px;
        color: #64748b;
        background: #fff;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none !important;
        white-space: nowrap;
        transition: .2s;
    }

    .audit-reset-btn:hover {
        color: #075b83;
        border-color: #b9d5e5;
        background: #f5faff;
    }

    /* Activity Table */
    .audit-table {
        min-width: 950px;
        margin: 0;
    }

    .audit-table thead th {
        padding: 13px 14px;
        color: #718096;
        background: #f7fafc;
        border-top: 0;
        border-bottom: 1px solid #edf1f5;
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .55px;
        white-space: nowrap;
    }

    .audit-table tbody td {
        padding: 13px 14px;
        color: #52647b;
        border-top: 1px solid #f0f3f7;
        font-size: 11px;
        vertical-align: middle;
    }

    .audit-table tbody tr {
        transition: background .15s ease;
    }

    .audit-table tbody tr:hover {
        background: #f9fbfd;
    }

    .audit-user-name {
        display: block;
        color: #243650;
        font-size: 11px;
        font-weight: 800;
    }

    .audit-user-id {
        display: block;
        color: #94a3b8;
        font-size: 9px;
        margin-top: 4px;
    }

    .audit-event {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-weight: 700;
        white-space: nowrap;
    }

    .audit-event i {
        width: 15px;
        text-align: center;
    }

    .audit-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
    }

    .audit-success {
        color: #149477;
        background: #e6f7f2;
    }

    .audit-failed {
        color: #d64555;
        background: #fff0f1;
    }

    .audit-role {
        display: inline-block;
        padding: 5px 8px;
        border-radius: 6px;
        color: #42627d;
        background: #edf4fa;
        font-size: 9px;
        font-weight: 700;
        white-space: nowrap;
    }

    .audit-guard {
        color: #52647b;
        font-size: 10px;
        font-weight: 600;
        white-space: nowrap;
    }

    .audit-ip {
        color: #52647b;
        font-family: monospace;
        font-size: 10px;
        white-space: nowrap;
    }

    .audit-date {
        color: #334155;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .audit-detail-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 7px 11px;
        border: 1px solid #d6e6f2;
        border-radius: 7px;
        color: #075b83;
        background: #f2f8fc;
        font-size: 10px;
        font-weight: 800;
        text-decoration: none !important;
        white-space: nowrap;
        transition: .2s;
    }

    .audit-detail-btn:hover {
        color: #fff;
        background: #075b83;
        border-color: #075b83;
    }

    /* Empty State */
    .audit-empty {
        padding: 55px 20px !important;
        text-align: center;
        color: #94a3b8 !important;
    }

    .audit-empty i {
        display: block;
        color: #cbd5e1;
        font-size: 34px;
        margin-bottom: 12px;
    }

    .audit-empty strong {
        display: block;
        color: #52647b;
        font-size: 13px;
        margin-bottom: 5px;
    }

    /* Pagination */
    .audit-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 15px 20px;
        border-top: 1px solid #edf1f5;
    }

    .audit-pagination-info {
        color: #8290a3;
        font-size: 10px;
    }

    .audit-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .audit-pagination .pagination {
        margin: 0;
    }

    .audit-pagination .page-link {
        color: #075b83;
        border-color: #e5ebf1;
        font-size: 10px;
    }

    .audit-pagination .page-item.active .page-link {
        color: #fff;
        background: #075b83;
        border-color: #075b83;
    }

    /* Alerts */
    .audit-alert {
        border: 0;
        border-radius: 9px;
        font-size: 12px;
        box-shadow: 0 3px 12px rgba(25,45,75,.04);
    }

    @media(max-width: 767px) {
        .audit-banner {
            padding: 21px;
        }

        .audit-banner h4 {
            font-size: 18px;
        }

        .audit-banner-icon {
            width: 52px;
            height: 52px;
            min-width: 52px;
            font-size: 22px;
        }

        .audit-card-body {
            padding: 14px;
        }

        .audit-stat-card {
            padding: 13px;
            min-height: 91px;
            gap: 10px;
        }

        .audit-stat-icon {
            width: 39px;
            height: 39px;
            min-width: 39px;
            font-size: 15px;
        }

        .audit-stat-info small {
            font-size: 9px;
        }

        .audit-stat-info strong {
            font-size: 20px;
        }

        .audit-pagination {
            padding: 13px;
        }
    }

    @media(max-width: 420px) {
        .audit-banner-icon {
            display: none;
        }
    }

/* Audit Logs - Pagination Icon Size Fix */
.audit-pagination nav svg {
    width: 12px !important;
    height: 12px !important;
    max-width: 12px !important;
    max-height: 12px !important;
}

.audit-pagination .pagination {
    display: flex;
    align-items: center;
    gap: 3px;
    margin: 0;
}

.audit-pagination .page-link {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 30px;
    height: 30px;
    padding: 5px 9px;
    font-size: 10px !important;
    line-height: 1;
}

.audit-pagination .page-link svg {
    width: 12px !important;
    height: 12px !important;
}

.audit-pagination .page-link span {
    font-size: 10px !important;
}

/* Audit Logs Bootstrap Pagination */
.audit-pagination nav {
    display: flex;
    justify-content: flex-end;
}

.audit-pagination .pagination {
    display: flex;
    align-items: center;
    margin: 0;
    gap: 3px;
}

.audit-pagination .page-link {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 32px;
    height: 32px;
    padding: 5px 10px;
    font-size: 11px !important;
    line-height: 1;
    border-radius: 5px !important;
}

.audit-pagination .page-link svg {
    width: 12px !important;
    height: 12px !important;
}

.audit-pagination .page-link span {
    font-size: 11px !important;
}

</style>
@endpush

@section('content')

@php
    $eventLabels = [
        'login' => 'Successful Login',
        'logout' => 'Logout',
        'failed_login' => 'Failed Login',
        'failed_otp' => 'Failed OTP',
    ];
@endphp

<div class="audit-page">

    {{-- Page Banner --}}
    <div class="audit-banner">

        <div class="audit-banner-content">

            <h4>
                <i class="fas fa-shield-alt mr-2"></i>
                Authentication Activity Logs
            </h4>

            <p>
                Monitor authentication history, successful logins, failed attempts,
                OTP verification activity and user access records.
            </p>

            <div class="audit-banner-actions">
                <a href="{{ route('superadmin.audit-logs.active-sessions') }}"
                   class="audit-btn audit-btn-light">
                    <i class="fas fa-desktop"></i>
                    View Active Sessions
                </a>
            </div>

        </div>

        <div class="audit-banner-icon">
            <i class="fas fa-user-shield"></i>
        </div>

    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success audit-alert">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger audit-alert">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger audit-alert">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Statistics --}}
    <div class="row">

        <div class="col-xl col-md-4 col-6">
            <div class="audit-stat-card">
                <div class="audit-stat-icon" style="background:#eaf3ff;color:#2878c8;">
                    <i class="fas fa-list"></i>
                </div>
                <div class="audit-stat-info">
                    <small>Total Events</small>
                    <strong>{{ number_format($stats['total']) }}</strong>
                </div>
            </div>
        </div>

        <div class="col-xl col-md-4 col-6">
            <div class="audit-stat-card">
                <div class="audit-stat-icon" style="background:#e6f7f2;color:#16a085;">
                    <i class="fas fa-sign-in-alt"></i>
                </div>
                <div class="audit-stat-info">
                    <small>Successful Logins</small>
                    <strong>{{ number_format($stats['successful_logins']) }}</strong>
                </div>
            </div>
        </div>

        <div class="col-xl col-md-4 col-6">
            <div class="audit-stat-card">
                <div class="audit-stat-icon" style="background:#fff0f1;color:#d64555;">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="audit-stat-info">
                    <small>Failed Logins</small>
                    <strong>{{ number_format($stats['failed_logins']) }}</strong>
                </div>
            </div>
        </div>

        <div class="col-xl col-md-4 col-6">
            <div class="audit-stat-card">
                <div class="audit-stat-icon" style="background:#fff5df;color:#d89520;">
                    <i class="fas fa-key"></i>
                </div>
                <div class="audit-stat-info">
                    <small>Failed OTP</small>
                    <strong>{{ number_format($stats['failed_otps']) }}</strong>
                </div>
            </div>
        </div>

        <div class="col-xl col-md-4 col-6">
            <div class="audit-stat-card">
                <div class="audit-stat-icon" style="background:#f1edff;color:#7656bd;">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
                <div class="audit-stat-info">
                    <small>Logouts</small>
                    <strong>{{ number_format($stats['logouts']) }}</strong>
                </div>
            </div>
        </div>

    </div>

    {{-- Filters --}}
    <div class="audit-card">

        <div class="audit-card-header">
            <h5>
                <i class="fas fa-filter mr-2"></i>
                Filter Activity
            </h5>
        </div>

        <div class="audit-card-body">

            <form method="GET" action="{{ route('superadmin.audit-logs.index') }}">

                <div class="form-row">

                    <div class="col-lg-3 col-md-6 audit-filter mb-3">
                        <label>Search User / IP / Reason</label>
                        <input type="text"
                               name="search"
                               class="form-control"
                               value="{{ request('search') }}"
                               placeholder="Enter name, IP or reason">
                    </div>

                    <div class="col-lg-2 col-md-6 audit-filter mb-3">
                        <label>Event Type</label>
                        <select name="event_type" class="form-control">
                            <option value="">All Events</option>
                            @foreach($eventLabels as $value => $label)
                                <option value="{{ $value }}" {{ request('event_type') === $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6 audit-filter mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="">All Status</option>
                            <option value="success" {{ request('status') === 'success' ? 'selected' : '' }}>
                                Success
                            </option>
                            <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>
                                Failed
                            </option>
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6 audit-filter mb-3">
                        <label>Guard</label>
                        <select name="guard" class="form-control">
                            <option value="">All Guards</option>
                            <option value="superadmin" {{ request('guard') === 'superadmin' ? 'selected' : '' }}>
                                Super Admin
                            </option>
                            <option value="web" {{ request('guard') === 'web' ? 'selected' : '' }}>
                                Main Application
                            </option>
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6 audit-filter mb-3">
                        <label>Role</label>
                        <select name="role" class="form-control">
                            <option value="">All Roles</option>
                            @foreach(['super_admin', 'main_admin', 'branch_admin', 'branch_user'] as $role)
                                <option value="{{ $role }}" {{ request('role') === $role ? 'selected' : '' }}>
                                    {{ ucwords(str_replace('_', ' ', $role)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6 audit-filter mb-3">
                        <label>From Date</label>
                        <input type="date"
                               name="from_date"
                               class="form-control"
                               value="{{ request('from_date') }}">
                    </div>

                    <div class="col-lg-2 col-md-6 audit-filter mb-3">
                        <label>To Date</label>
                        <input type="date"
                               name="to_date"
                               class="form-control"
                               value="{{ request('to_date') }}">
                    </div>

                    <div class="col-lg-2 col-md-6 mb-3 d-flex align-items-end">
                        <button type="submit" class="audit-search-btn">
                            <i class="fas fa-search mr-1"></i>
                            Apply Filters
                        </button>
                    </div>

                    <div class="col-lg-2 col-md-6 mb-3 d-flex align-items-end">
                        <a href="{{ route('superadmin.audit-logs.index') }}"
                           class="audit-reset-btn">
                            <i class="fas fa-redo mr-1"></i>
                            Reset
                        </a>
                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- Activity History --}}
    <div class="audit-card">

        <div class="audit-card-header">
            <h5>
                <i class="fas fa-history mr-2"></i>
                Authentication History
            </h5>

            <span class="text-muted" style="font-size:10px;font-weight:700;">
                {{ number_format($logs->total()) }} records found
            </span>
        </div>

        <div class="table-responsive">

            <table class="table audit-table">

                <thead>
                    <tr>
                        <th>User</th>
                        <th>Role</th>
                        <th>Event</th>
                        <th>Status</th>
                        <th>Guard</th>
                        <th>IP Address</th>
                        <th>Date & Time</th>
                        <th>Details</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($logs as $log)

                        @php
                            $event = $log->event_type;

                            $eventIcon = match ($event) {
                                'login' => 'fa-sign-in-alt',
                                'logout' => 'fa-sign-out-alt',
                                'failed_login' => 'fa-times-circle',
                                'failed_otp' => 'fa-key',
                                default => 'fa-history',
                            };

                            $eventColor = match ($event) {
                                'login' => '#159879',
                                'logout' => '#2878c8',
                                'failed_login' => '#d64555',
                                'failed_otp' => '#d89520',
                                default => '#64748b',
                            };

                            $activityDate = $log->login_at
                                ?? $log->logout_at
                                ?? $log->created_at;
                        @endphp

                        <tr>

                            <td>
                                <span class="audit-user-name">
                                    {{ $log->user_name ?: 'Unknown User' }}
                                </span>
                                <span class="audit-user-id">
                                    User ID: {{ $log->user_id ?? 'N/A' }}
                                </span>
                            </td>

                            <td>
                                <span class="audit-role">
                                    {{ $log->role ? ucwords(str_replace('_', ' ', $log->role)) : 'Unknown' }}
                                </span>
                            </td>

                            <td>
                                <span class="audit-event" style="color:{{ $eventColor }};">
                                    <i class="fas {{ $eventIcon }}"></i>
                                    {{ $eventLabels[$event] ?? ucwords(str_replace('_', ' ', $event)) }}
                                </span>
                            </td>

                            <td>
                                @if($log->status === 'success')
                                    <span class="audit-badge audit-success">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Success
                                    </span>
                                @else
                                    <span class="audit-badge audit-failed">
                                        <i class="fas fa-times-circle mr-1"></i>
                                        Failed
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span class="audit-guard">
                                    {{ $log->guard === 'superadmin' ? 'Super Admin' : ($log->guard ?: 'N/A') }}
                                </span>
                            </td>

                            <td>
                                <span class="audit-ip">
                                    {{ $log->ip_address ?: 'N/A' }}
                                </span>
                            </td>

                            <td>
                                <span class="audit-date">
                                    {{ $activityDate?->format('d M Y, h:i A') ?? 'N/A' }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('superadmin.audit-logs.show', $log->id) }}"
                                   class="audit-detail-btn">
                                    <i class="fas fa-eye"></i>
                                    View
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="audit-empty">
                                <i class="fas fa-shield-alt"></i>
                                <strong>No Authentication Activity Found</strong>
                                No records match your selected filters.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($logs->hasPages())
            <div class="audit-pagination">

                <div class="audit-pagination-info">
                    Showing
                    <strong>{{ $logs->firstItem() }}</strong>
                    to
                    <strong>{{ $logs->lastItem() }}</strong>
                    of
                    <strong>{{ $logs->total() }}</strong>
                    records
                </div>

                <div>
                    {{ $logs->links('pagination::bootstrap-4') }}
                </div>

            </div>
        @endif

    </div>

</div>

@endsection