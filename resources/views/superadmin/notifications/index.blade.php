
@extends('superadmin.layouts.app')

@section('content')

@php
    $getNotificationStyle = function ($type) {
        return match ($type) {
            'success' => [
                'color' => '#16a085',
                'background' => '#e6f7f2',
            ],
            'warning' => [
                'color' => '#e69b20',
                'background' => '#fff5df',
            ],
            'danger' => [
                'color' => '#e05260',
                'background' => '#fff0f1',
            ],
            default => [
                'color' => '#2878c8',
                'background' => '#eaf3ff',
            ],
        };
    };
@endphp

<style>
    .sa-notification-page {
        padding-bottom: 25px;
    }

    .sa-notification-banner {
        background: linear-gradient(120deg, #123b59, #087e8b);
        color: #fff;
        border-radius: 16px;
        padding: 25px 28px;
        margin-bottom: 22px;
        box-shadow: 0 8px 20px rgba(15, 65, 90, .18);
    }

    .sa-notification-banner h3 {
        font-weight: 800;
        margin: 0 0 6px;
    }

    .sa-notification-banner p {
        margin: 0;
        opacity: .85;
    }

    .sa-notification-panel {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 5px 22px rgba(30, 60, 90, .08);
        border: 1px solid #edf1f5;
        overflow: hidden;
    }

    .sa-notification-panel-header {
        padding: 18px 22px;
        border-bottom: 1px solid #edf1f5;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .sa-notification-row {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        padding: 19px 22px;
        border-bottom: 1px solid #f0f2f5;
        text-decoration: none !important;
        color: #334155 !important;
        transition: .2s ease;
    }

    .sa-notification-row:hover {
        background: #f8fbff;
    }

    .sa-notification-row.unread {
        background: #f3f8ff;
        border-left: 4px solid #2878c8;
    }

    .sa-notification-row:last-child {
        border-bottom: 0;
    }

    .sa-notification-page-icon {
        width: 46px;
        height: 46px;
        min-width: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        font-size: 18px;
    }

    .sa-notification-row h6 {
        font-weight: 700;
        margin: 0 0 5px;
        color: #203247;
    }

    .sa-notification-row p {
        margin: 0 0 7px;
        color: #64748b;
        font-size: 13px;
    }

    .sa-notification-time {
        font-size: 11px;
        color: #94a3b8;
    }

    .sa-notification-new {
        display: inline-block;
        padding: 3px 8px;
        background: #e5f1ff;
        color: #1768b2;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        margin-left: 7px;
    }

    .sa-notification-empty {
        padding: 55px 20px;
        text-align: center;
        color: #94a3b8;
    }

    .sa-notification-empty i {
        font-size: 42px;
        margin-bottom: 13px;
        color: #cbd5e1;
    }
</style>

<div class="container-fluid sa-notification-page">

    <div class="sa-notification-banner">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h3>
                    <i class="far fa-bell mr-2"></i>
                    Notifications Center
                </h3>
                <p>Super Admin system activity and important updates</p>
            </div>

            <div class="mt-3 mt-md-0">
                <span class="badge badge-light p-2">
                    {{ $unreadCount }} Unread
                </span>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <div class="sa-notification-panel">

        <div class="sa-notification-panel-header">
            <div>
                <h5 class="mb-1 font-weight-bold">
                    All Notifications
                </h5>
                <small class="text-muted">
                    Latest system events and reminders
                </small>
            </div>

            @if($unreadCount > 0)
                <form method="POST"
                      action="{{ route('superadmin.notifications.mark-all-read') }}">
                    @csrf

                    <button type="submit" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-check-double mr-1"></i>
                        Mark All as Read
                    </button>
                </form>
            @endif
        </div>

        @forelse($notifications as $notification)

            @php
                $data = $notification->data ?? [];
                $style = $getNotificationStyle($data['type'] ?? 'info');
                $icon = $data['icon'] ?? 'fas fa-bell';
            @endphp

            <a href="{{ route('superadmin.notifications.read', $notification->id) }}"
               class="sa-notification-row {{ $notification->read_at ? '' : 'unread' }}">

                <div class="sa-notification-page-icon"
                     style="color: {{ $style['color'] }}; background: {{ $style['background'] }};">
                    <i class="{{ $icon }}"></i>
                </div>

                <div class="flex-grow-1">
                    <h6>
                        {{ $data['title'] ?? 'System Notification' }}

                        @if(!$notification->read_at)
                            <span class="sa-notification-new">NEW</span>
                        @endif
                    </h6>

                    <p>
                        {{ $data['message'] ?? 'You have a new notification.' }}
                    </p>

                    <span class="sa-notification-time">
                        <i class="far fa-clock mr-1"></i>
                        {{ $notification->created_at?->diffForHumans() }}
                    </span>
                </div>

                <div class="text-muted pt-2">
                    <i class="fas fa-chevron-right"></i>
                </div>

            </a>

        @empty

            <div class="sa-notification-empty">
                <i class="far fa-bell-slash d-block"></i>
                <h5 class="font-weight-bold text-secondary">
                    No Notifications Yet
                </h5>
                <p class="mb-0">
                    New system notifications will appear here.
                </p>
            </div>

        @endforelse

        @if($notifications->hasPages())
            <div class="p-3 border-top">
                {{ $notifications->links() }}
            </div>
        @endif

    </div>
</div>

@endsection
