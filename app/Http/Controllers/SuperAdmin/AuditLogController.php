<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AuthActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AuditLogController extends Controller
{
    /**
     * Display authentication activity logs.
     */
    public function index(Request $request)
    {
        $query = AuthActivityLog::query();

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('user_name', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%")
                    ->orWhere('user_id', $search)
                    ->orWhere('failure_reason', 'like', "%{$search}%");
            });
        }

        if ($request->filled('event_type')) {
            $query->where('event_type', $request->event_type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('guard')) {
            $query->where('guard', $request->guard);
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $logs = $query->latest('id')
            ->paginate(20)
            ->withQueryString();

        $stats = [
            'total' => AuthActivityLog::count(),

            'successful_logins' => AuthActivityLog::where('event_type', 'login')
                ->where('status', 'success')
                ->count(),

            'failed_logins' => AuthActivityLog::where('event_type', 'failed_login')
                ->count(),

            'failed_otps' => AuthActivityLog::where('event_type', 'failed_otp')
                ->count(),

            'logouts' => AuthActivityLog::where('event_type', 'logout')
                ->count(),
        ];

        return view('superadmin.audit-logs.index', compact('logs', 'stats'));
    }

    /**
     * Display authentication log details.
     */
    public function show(AuthActivityLog $authActivityLog)
    {
        return view(
            'superadmin.audit-logs.show',
            compact('authActivityLog')
        );
    }

    /**
     * Display currently active sessions with last activity time.
     */
    public function activeSessions()
    {
        $sessionTable = config('session.table', 'sessions');

        $activeSessions = AuthActivityLog::query()
            ->join(
                $sessionTable,
                $sessionTable . '.id',
                '=',
                'auth_activity_logs.session_id'
            )
            ->select([
                'auth_activity_logs.*',
                $sessionTable . '.last_activity as session_last_activity',
            ])
            ->where('auth_activity_logs.event_type', 'login')
            ->where('auth_activity_logs.status', 'success')
            ->whereNull('auth_activity_logs.logout_at')
            ->whereNotNull('auth_activity_logs.session_id')
            ->latest('auth_activity_logs.login_at')
            ->paginate(20);

        $activeCount = $activeSessions->total();

        return view(
            'superadmin.audit-logs.active-sessions',
            compact('activeSessions', 'activeCount')
        );
    }

    /**
     * Logout one selected active session remotely.
     */
    public function logoutSession(AuthActivityLog $authActivityLog)
    {
        if (!$this->databaseSessionsAvailable()) {
            return back()->with(
                'error',
                'Remote logout requires the database session driver and sessions table.'
            );
        }

        $loggedOut = DB::transaction(function () use ($authActivityLog) {
            $loginLog = AuthActivityLog::whereKey($authActivityLog->id)
                ->lockForUpdate()
                ->first();

            if (!$loginLog || !$this->isActiveLogin($loginLog)) {
                return false;
            }

            $this->terminateLoginLog($loginLog);

            return true;
        });

        if (!$loggedOut) {
            return back()->with(
                'error',
                'This session is already logged out or is no longer active.'
            );
        }

        return redirect()
            ->route('superadmin.audit-logs.active-sessions')
            ->with('success', 'Selected session has been logged out successfully.');
    }

    /**
     * Logout all active sessions belonging to the selected user and guard.
     */
    public function logoutAllSessions(AuthActivityLog $authActivityLog)
    {
        if (!$this->databaseSessionsAvailable()) {
            return back()->with(
                'error',
                'Remote logout requires the database session driver and sessions table.'
            );
        }

        if (
            $authActivityLog->event_type !== 'login' ||
            $authActivityLog->status !== 'success' ||
            empty($authActivityLog->user_id) ||
            empty($authActivityLog->guard)
        ) {
            return back()->with(
                'error',
                'Unable to identify the user sessions for remote logout.'
            );
        }

        $loggedOutCount = DB::transaction(function () use ($authActivityLog) {
            $loginLogs = AuthActivityLog::where('user_id', $authActivityLog->user_id)
                ->where('guard', $authActivityLog->guard)
                ->where('event_type', 'login')
                ->where('status', 'success')
                ->whereNull('logout_at')
                ->whereNotNull('session_id')
                ->lockForUpdate()
                ->get();

            $count = 0;

            foreach ($loginLogs as $loginLog) {
                if ($this->isActiveLogin($loginLog)) {
                    $this->terminateLoginLog($loginLog);
                    $count++;
                }
            }

            return $count;
        });

        if ($loggedOutCount === 0) {
            return back()->with(
                'error',
                'No active sessions were found for this user.'
            );
        }

        return redirect()
            ->route('superadmin.audit-logs.active-sessions')
            ->with(
                'success',
                "{$loggedOutCount} active session(s) logged out successfully."
            );
    }

    /**
     * Check whether the login log represents an active session.
     */
    private function isActiveLogin(AuthActivityLog $loginLog): bool
    {
        return $loginLog->event_type === 'login'
            && $loginLog->status === 'success'
            && is_null($loginLog->logout_at)
            && !empty($loginLog->session_id);
    }

    /**
     * Check database session driver and sessions table availability.
     */
    private function databaseSessionsAvailable(): bool
    {
        return config('session.driver') === 'database'
            && Schema::hasTable(config('session.table', 'sessions'));
    }

    /**
     * Delete the actual Laravel session and update authentication logs.
     */
    private function terminateLoginLog(AuthActivityLog $loginLog): void
    {
        $logoutAt = now();

        $sessionTable = config('session.table', 'sessions');

        // Delete the actual Laravel session from the database.
        DB::table($sessionTable)
            ->where('id', $loginLog->session_id)
            ->delete();

        $loginAt = $loginLog->login_at ?? $loginLog->created_at;

        $duration = $loginAt
            ? max(0, $loginAt->diffInSeconds($logoutAt))
            : 0;

        $metadata = $loginLog->metadata ?? [];
        $metadata['remote_logout'] = true;
        $metadata['remote_logout_at'] = $logoutAt->toDateTimeString();

        // Update the original login record.
        $loginLog->update([
            'logout_at' => $logoutAt,
            'duration_seconds' => $duration,
            'metadata' => $metadata,
        ]);

        // Create a separate logout activity record.
        AuthActivityLog::create([
            'user_id' => $loginLog->user_id,
            'user_name' => $loginLog->user_name,
            'role' => $loginLog->role,
            'guard' => $loginLog->guard,
            'event_type' => 'logout',
            'status' => 'success',
            'session_id' => $loginLog->session_id,
            'ip_address' => $loginLog->ip_address,
            'user_agent' => $loginLog->user_agent,
            'logout_at' => $logoutAt,
            'duration_seconds' => $duration,
            'metadata' => [
                'remote_logout' => true,
                'initiated_by' => 'superadmin',
                'original_login_id' => $loginLog->id,
            ],
        ]);
    }
}
