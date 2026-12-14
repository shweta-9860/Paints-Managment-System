
@extends('layouts.app')

@section('title', 'Notification History - ZapPaintPro')
@section('page_title', 'Notification History')
@section('page_subtitle', 'View and manage your system notifications')

@section('content')

<div class="container-fluid">

    <div class="card border-0 shadow-sm" style="border-radius:16px;">

        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap"
             style="border-radius:16px 16px 0 0; padding:20px;">

            <div>
                <h5 class="font-weight-bold mb-1">All Notifications</h5>
                <small class="text-muted">Your notification history</small>
            </div>

            @if(auth()->user()->unreadNotifications()->exists())
                <form action="{{ route('notifications.markAllRead') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-primary"
                            style="border-radius:9px;">
                        <i class="fas fa-check-double mr-1"></i>
                        Mark All as Read
                    </button>
                </form>
            @endif

        </div>

        <div class="card-body p-0">

            @forelse($notifications as $notification)

                @php
                    $data = $notification->data;
                    $type = $data['type'] ?? 'general';

                    $icon = match($type) {
                        'low_stock' => 'fa-box-open',
                        'payment' => 'fa-money-bill-wave',
                        'security' => 'fa-shield-alt',
                        'sale' => 'fa-cash-register',
                        default => 'fa-bell'
                    };

                    $color = match($type) {
                        'low_stock' => '#f59e0b',
                        'payment' => '#10b981',
                        'security' => '#ef4444',
                        'sale' => '#6758f5',
                        default => '#64748b'
                    };
                @endphp

                <a href="{{ route('notifications.read', $notification->id) }}"
                   class="d-flex align-items-start p-3 text-decoration-none notification-row"
                   style="border-bottom:1px solid #f0f2f7;
                          background:{{ $notification->read_at ? '#fff' : '#f5f6ff' }};">

                    <div class="mr-3 d-flex align-items-center justify-content-center"
                         style="width:44px;height:44px;min-width:44px;
                                border-radius:13px;
                                background:{{ $color }}18;
                                color:{{ $color }};">

                        <i class="fas {{ $icon }}"></i>
                    </div>

                    <div class="flex-grow-1">

                        <div class="d-flex justify-content-between flex-wrap">

                            <strong style="color:#29324a;font-size:13px;">
                                {{ $data['title'] ?? 'Notification' }}
                            </strong>

                            @if(!$notification->read_at)
                                <span class="badge badge-primary">New</span>
                            @endif

                        </div>

                        <p class="mb-1 mt-1 text-muted" style="font-size:12px;">
                            {{ $data['message'] ?? '' }}
                        </p>

                        <small class="text-muted">
                            <i class="far fa-clock mr-1"></i>
                            {{ $notification->created_at->format('d M Y, h:i A') }}
                        </small>

                    </div>

                    <i class="fas fa-chevron-right text-muted ml-2 mt-3"
                       style="font-size:11px;"></i>

                </a>

            @empty

                <div class="text-center py-5">
                    <i class="far fa-bell-slash fa-3x text-muted mb-3"></i>
                    <h6 class="font-weight-bold">No Notifications Yet</h6>
                    <p class="text-muted mb-0">
                        Your notifications will appear here.
                    </p>
                </div>

            @endforelse

        </div>

        @if($notifications->hasPages())
            <div class="card-footer bg-white">
                {{ $notifications->links() }}
            </div>
        @endif

    </div>

</div>

<style>
    .notification-row {
        transition: .2s;
    }

    .notification-row:hover {
        background: #f8f9ff !important;
    }
</style>

@endsection
