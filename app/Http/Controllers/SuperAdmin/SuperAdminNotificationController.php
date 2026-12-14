<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class SuperAdminNotificationController extends Controller
{
    /**
     * Get authenticated Super Admin.
     */
    private function superAdmin()
    {
        return Auth::guard('superadmin')->user();
    }

    /**
     * Display unread notifications.
     */
    public function index()
    {
        $user = $this->superAdmin();

        abort_unless($user && $user->role === 'super_admin', 403);

        $notifications = $user->unreadNotifications()
            ->latest()
            ->paginate(20);

        $unreadCount = $user->unreadNotifications()->count();

        return view('superadmin.notifications.index', compact(
            'notifications',
            'unreadCount'
        ));
    }

    /**
     * Return latest unread notifications for browser polling.
     */
    public function poll()
    {
        $user = $this->superAdmin();

        abort_unless($user && $user->role === 'super_admin', 403);

        $notifications = $user->unreadNotifications()
            ->latest()
            ->limit(10)
            ->get()
            ->map(function ($notification) {
                $data = $notification->data ?? [];

                return [
                    'id' => $notification->id,
                    'type' => $data['type'] ?? 'info',
                    'title' => $data['title'] ?? 'System Notification',
                    'message' => $data['message'] ?? 'New notification received.',
                    'icon' => $data['icon'] ?? 'fas fa-bell',
                    'url' => route(
                        'superadmin.notifications.read',
                        $notification->id
                    ),
                    'created_at' => $notification->created_at?->diffForHumans(),
                    'read_at' => $notification->read_at,
                ];
            })
            ->values();

        return response()->json([
            'unread_count' => $user->unreadNotifications()->count(),
            'notifications' => $notifications,
        ]);
    }

    /**
     * Mark one notification as read and redirect.
     */
    public function read(string $id)
    {
        $user = $this->superAdmin();

        abort_unless($user && $user->role === 'super_admin', 403);

        $notification = $user->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notification->markAsRead();

        $url = $notification->data['url'] ?? null;

        // Only allow local application paths.
        if (
            is_string($url) &&
            str_starts_with($url, '/') &&
            !str_starts_with($url, '//')
        ) {
            return redirect($url);
        }

        return redirect()
            ->route('superadmin.notifications.index')
            ->with('success', 'Notification viewed successfully.');
    }

    /**
     * Mark all notifications as read and redirect to notification page.
     */
    public function markAllAsRead()
    {
        $user = $this->superAdmin();

        abort_unless($user && $user->role === 'super_admin', 403);

        $user->unreadNotifications()
            ->update(['read_at' => now()]);

        return redirect()
            ->route('superadmin.notifications.index')
            ->with('success', 'All notifications marked as read.');
    }
}