<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Display unread notifications.
     */
    public function index()
    {
        $notifications = Auth::user()
            ->unreadNotifications()
            ->latest()
            ->paginate(15);

        return view('notifications.index', compact('notifications'));
    }

    /**
     * Mark one notification as read and redirect.
     */
    public function read(string $id)
    {
        $notification = Auth::user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notification->markAsRead();

        $url = $notification->data['url'] ?? null;

        if ($url && filter_var($url, FILTER_VALIDATE_URL)) {
            return redirect()->away($url);
        }

        return redirect()
            ->route('notifications.index')
            ->with('success', 'Notification viewed successfully.');
    }

    /**
     * Mark all notifications as read and open notification page.
     */
    public function markAllAsRead()
    {
        Auth::user()
            ->unreadNotifications()
            ->update(['read_at' => now()]);

        return redirect()
            ->route('notifications.index')
            ->with('success', 'All notifications marked as read.');
    }

    /**
     * Return unread notification count and latest notifications.
     */
    public function unreadCount()
    {
        $user = Auth::user();

        $unreadNotifications = $user->unreadNotifications()
            ->latest()
            ->take(5)
            ->get();

        $notifications = $unreadNotifications
            ->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'type' => class_basename($notification->type),
                    'title' => $notification->data['title'] ?? 'New Notification',
                    'message' => $notification->data['message']
                        ?? $notification->data['body']
                        ?? 'You have received a new notification.',
                    'url' => route('notifications.read', [
                        'id' => $notification->id
                    ]),
                    'created_at' => $notification->created_at
                        ? $notification->created_at->format('d M Y, h:i A')
                        : null,
                ];
            })
            ->values();

        return response()->json([
            'count' => $user->unreadNotifications()->count(),
            'latest_id' => $unreadNotifications->first()?->id,
            'notifications' => $notifications,
        ]);
    }
}
