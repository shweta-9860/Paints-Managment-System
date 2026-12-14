<?php

namespace App\Services;

use App\Models\AuthActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AuthActivityLogger
{
    /**
     * Record a successful login.
     */
    public function loginSuccess(
        Request $request,
        User $user,
        string $guard = 'web',
        array $metadata = []
    ): AuthActivityLog {
        return AuthActivityLog::create([
            'user_id' => $user->id,
            'user_name' => $user->name,
            'role' => $user->role,
            'guard' => $guard,
            'event_type' => 'login',
            'status' => 'success',
            'session_id' => $request->session()->getId(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'login_at' => now(),
            'metadata' => $metadata,
        ]);
    }

    /**
     * Record a failed login attempt.
     */
    public function loginFailure(
        Request $request,
        ?User $user = null,
        string $guard = 'web',
        ?string $reason = null,
        array $metadata = []
    ): AuthActivityLog {
        return $this->recordFailure(
            $request,
            'failed_login',
            $guard,
            $user,
            $reason,
            $metadata
        );
    }

    /**
     * Record a failed OTP verification attempt.
     */
    public function otpFailure(
        Request $request,
        ?User $user = null,
        string $guard = 'web',
        ?string $reason = null,
        array $metadata = []
    ): AuthActivityLog {
        return $this->recordFailure(
            $request,
            'failed_otp',
            $guard,
            $user,
            $reason,
            $metadata
        );
    }

    /**
     * Record a failed authentication event.
     */
    protected function recordFailure(
        Request $request,
        string $eventType,
        string $guard,
        ?User $user,
        ?string $reason,
        array $metadata
    ): AuthActivityLog {
        return AuthActivityLog::create([
            'user_id' => $user?->id,
            'user_name' => $user?->name,
            'role' => $user?->role,
            'guard' => $guard,
            'event_type' => $eventType,
            'status' => 'failed',
            'session_id' => $request->hasSession()
                ? $request->session()->getId()
                : null,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'failure_reason' => $reason,
            'metadata' => $metadata,
        ]);
    }

    /**
     * Record logout and update the corresponding login record.
     */
    public function logout(
        Request $request,
        User $user,
        string $guard = 'web',
        array $metadata = []
    ): void {
        $sessionId = $request->session()->getId();
        $logoutAt = now();

        $loginLog = AuthActivityLog::where('user_id', $user->id)
            ->where('guard', $guard)
            ->where('session_id', $sessionId)
            ->where('event_type', 'login')
            ->where('status', 'success')
            ->whereNull('logout_at')
            ->latest('login_at')
            ->first();

        if ($loginLog) {
            $loginAt = $loginLog->login_at ?? $loginLog->created_at;

            $loginLog->update([
                'logout_at' => $logoutAt,
                'duration_seconds' => $loginAt
                    ? max(0, (int) $loginAt->diffInSeconds($logoutAt))
                    : 0,
                'metadata' => array_merge(
                    $loginLog->metadata ?? [],
                    ['logout' => $metadata]
                ),
            ]);
        }

        AuthActivityLog::create([
            'user_id' => $user->id,
            'user_name' => $user->name,
            'role' => $user->role,
            'guard' => $guard,
            'event_type' => 'logout',
            'status' => 'success',
            'session_id' => $sessionId,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'logout_at' => $logoutAt,
            'duration_seconds' => $loginLog?->duration_seconds,
            'metadata' => $metadata,
        ]);
    }
}
