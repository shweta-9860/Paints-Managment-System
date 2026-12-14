<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SuperAdminSystemNotification extends Notification
{
    use Queueable;

    protected string $type;
    protected string $title;
    protected string $message;
    protected string $icon;
    protected string $url;
    protected array $extra;

    public function __construct(
        string $type,
        string $title,
        string $message,
        string $icon = 'fas fa-bell',
        string $url = '/superadmin/notifications',
        array $extra = []
    ) {
        $this->type = $type;
        $this->title = $title;
        $this->message = $message;
        $this->icon = $icon;
        $this->url = $url;
        $this->extra = $extra;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return array_merge([
            'type' => $this->type,
            'title' => $this->title,
            'message' => $this->message,
            'icon' => $this->icon,
            'url' => $this->url,
        ], $this->extra);
    }
}
