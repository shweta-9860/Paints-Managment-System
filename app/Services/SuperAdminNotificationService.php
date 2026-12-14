<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\SuperAdminEventNotification;

class SuperAdminNotificationService
{
    public function notify(
        string $title,
        string $message,
        string $url,
        string $icon,
        string $type,
        string $eventKey,
        array $meta = [],
        ?int $shopId = null,
        ?int $branchId = null
    ): void {
        $notificationData = [
            'title' => $title,
            'message' => $message,
            'url' => $url,
            'icon' => $icon,
            'type' => $type,
            'event_key' => $eventKey,
            'shop_id' => $shopId,
            'branch_id' => $branchId,
            'meta' => $meta,
        ];

        User::query()
            ->where('role', 'super_admin')
            ->where('is_active', true)
            ->get()
            ->each(function (User $user) use ($notificationData) {
                $user->notify(
                    new SuperAdminEventNotification($notificationData)
                );
            });
    }
}
