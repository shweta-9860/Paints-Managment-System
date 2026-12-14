<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuthActivityLog extends Model
{
    use HasFactory;

    protected $table = 'auth_activity_logs';

    protected $fillable = [
        'user_id',
        'user_name',
        'role',
        'guard',
        'event_type',
        'status',
        'session_id',
        'ip_address',
        'user_agent',
        'login_at',
        'logout_at',
        'duration_seconds',
        'failure_reason',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'login_at' => 'datetime',
            'logout_at' => 'datetime',
            'duration_seconds' => 'integer',
            'metadata' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope for successful authentication events.
     */
    public function scopeSuccessful($query)
    {
        return $query->where('status', 'success');
    }

    /**
     * Scope for failed authentication events.
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    /**
     * Scope for a particular authentication event.
     */
    public function scopeEvent($query, string $eventType)
    {
        return $query->where('event_type', $eventType);
    }
}
