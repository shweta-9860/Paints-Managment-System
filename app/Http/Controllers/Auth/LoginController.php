<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuthActivityLogger;
use App\Services\SuperAdminSettingsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Branch;
use App\Models\Shop;

class LoginController extends Controller
{
    /**
     * Show login page.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Get Super Admin configured login attempt settings.
     */
    private function loginSettings(): SuperAdminSettingsService
    {
        return app(SuperAdminSettingsService::class);
    }

    /**
     * Generate separate cache keys for each username and IP address.
     */
    private function getLoginAttemptKeys(Request $request): array
    {
        $username = Str::lower(trim((string) $request->input('username')));
        $ipAddress = $request->ip() ?? 'unknown';

        $identifier = hash('sha256', $username . '|' . $ipAddress);

        return [
            'attempts' => 'admin_login_attempts_' . $identifier,
            'locked' => 'admin_login_locked_' . $identifier,
        ];
    }

    /**
     * Check whether login is currently locked.
     */
    private function checkLoginLock(Request $request)
    {
        $settings = $this->loginSettings();

        if (!$settings->boolean('login_attempt_limit_enabled', true)) {
            return null;
        }

        $keys = $this->getLoginAttemptKeys($request);

        $lockedUntil = Cache::get($keys['locked']);

        if ($lockedUntil) {
            $remainingSeconds = max(
                1,
                (int) $lockedUntil - now()->timestamp
            );

            if ($remainingSeconds > 0) {
                return back()->withErrors([
                    'username' => "Too many incorrect login attempts. Please try again after {$remainingSeconds} seconds.",
                ])->onlyInput('username');
            }

            Cache::forget($keys['locked']);
            Cache::forget($keys['attempts']);
        }

        // If the previous lock has expired, reset the old attempt counter.
        $maxAttempts = max(
            1,
            $settings->integer('max_login_attempts', 3)
        );

        if ((int) Cache::get($keys['attempts'], 0) >= $maxAttempts) {
            Cache::forget($keys['attempts']);
        }

        return null;
    }

    /**
     * Record an incorrect username/password attempt.
     */
    private function recordLoginAttempt(Request $request): ?int
    {
        $settings = $this->loginSettings();

        if (!$settings->boolean('login_attempt_limit_enabled', true)) {
            return null;
        }

        $keys = $this->getLoginAttemptKeys($request);

        $maxAttempts = max(
            1,
            $settings->integer('max_login_attempts', 3)
        );

        $lockoutSeconds = max(
            1,
            $settings->integer('lockout_duration_seconds', 60)
        );

        $resetMinutes = max(
            1,
            $settings->integer('login_attempt_reset_minutes', 1)
        );

        $resetSeconds = $resetMinutes * 60;

        // Initialize the counter with its configured reset duration.
        Cache::add(
            $keys['attempts'],
            0,
            now()->addSeconds($resetSeconds)
        );

        $attempts = Cache::increment($keys['attempts']);

        // Lock the login after reaching the configured maximum attempts.
        if ($attempts >= $maxAttempts) {
            $lockedUntil = now()->timestamp + $lockoutSeconds;

            Cache::put(
                $keys['locked'],
                $lockedUntil,
                now()->addSeconds($lockoutSeconds)
            );

            return $lockoutSeconds;
        }

        return null;
    }

    /**
     * Clear login attempts after successful password verification.
     */
    private function clearLoginAttempts(Request $request): void
    {
        $keys = $this->getLoginAttemptKeys($request);

        Cache::forget($keys['attempts']);
        Cache::forget($keys['locked']);
    }

    /**
     * Record a failed login attempt.
     */
    private function logFailedLogin(
        Request $request,
        ?User $user,
        string $reason,
        array $metadata = []
    ): void {
        $settings = $this->loginSettings();

        if (!$settings->boolean('failed_login_tracking_enabled', true)) {
            return;
        }

        app(AuthActivityLogger::class)->loginFailure(
            $request,
            $user,
            'web',
            $reason,
            $metadata
        );
    }

    /**
     * Authenticate user.
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Check whether this username and IP are temporarily locked.
        $lockResponse = $this->checkLoginLock($request);

        if ($lockResponse) {
            return $lockResponse;
        }

        // Clear any previous incomplete 2FA login.
        $request->session()->forget([
            'two_factor_pending_user_id',
            'two_factor_pending_branch_id',
            'two_factor_pending_remember',
            'two_factor_pending_at',
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {

            $lockoutSeconds = $this->recordLoginAttempt($request);

            $this->logFailedLogin(
                $request,
                $user,
                'Invalid username or password.',
                ['username' => $request->username]
            );

            if ($lockoutSeconds !== null) {
                return back()->withErrors([
                    'username' => "You have entered an incorrect username or password 3 times. Login is locked for {$lockoutSeconds} seconds.",
                ])->onlyInput('username');
            }

            $settings = $this->loginSettings();

            if ($settings->boolean('login_attempt_limit_enabled', true)) {
                $maxAttempts = max(
                    1,
                    $settings->integer('max_login_attempts', 3)
                );

                $keys = $this->getLoginAttemptKeys($request);

                $attempts = (int) Cache::get($keys['attempts'], 0);
                $remainingAttempts = max(0, $maxAttempts - $attempts);

                return back()->withErrors([
                    'username' => "Username or password is incorrect. {$remainingAttempts} attempt(s) remaining.",
                ])->onlyInput('username');
            }

            return back()->withErrors([
                'username' => 'Username or password is incorrect.',
            ])->onlyInput('username');
        }

        // Correct password: clear previous incorrect login attempts.
        $this->clearLoginAttempts($request);

        /*
        |--------------------------------------------------------------------------
        | Validate User Role
        |--------------------------------------------------------------------------
        */

        if (!in_array($user->role, [
            'main_admin',
            'branch_admin',
            'branch_user',
        ], true)) {

            $this->logFailedLogin(
                $request,
                $user,
                'Invalid login role.'
            );

            return back()->withErrors([
                'username' => 'This account does not have a valid login role.',
            ])->onlyInput('username');
        }

        /*
        |--------------------------------------------------------------------------
        | Validate Individual User Active Status
        |--------------------------------------------------------------------------
        */

        if (!$user->is_active) {

            $this->logFailedLogin(
                $request,
                $user,
                'User account is inactive.'
            );

            return back()->withErrors([
                'username' => 'Your account has been deactivated. Please contact your administrator.',
            ])->onlyInput('username');
        }

        /*
        |--------------------------------------------------------------------------
        | Validate Shop
        |--------------------------------------------------------------------------
        */

        if (!$user->shop_id) {

            $this->logFailedLogin(
                $request,
                $user,
                'User account has no shop assigned.'
            );

            return back()->withErrors([
                'username' => 'User account is not properly configured.',
            ])->onlyInput('username');
        }

        $shop = Shop::where('id', $user->shop_id)
            ->where('is_active', true)
            ->first();

        if (!$shop) {

            $this->logFailedLogin(
                $request,
                $user,
                'Shop account is inactive or unavailable.'
            );

            return back()->withErrors([
                'username' => 'Your shop account has been deactivated by Super Admin. Please contact support.',
            ])->onlyInput('username');
        }

        /*
        |--------------------------------------------------------------------------
        | Resolve and Validate Assigned Branch
        |--------------------------------------------------------------------------
        */

        if ($user->role === 'main_admin') {

            $branch = Branch::where('shop_id', $user->shop_id)
                ->where('is_main', true)
                ->where('is_active', true)
                ->first();

            if (!$branch) {

                $this->logFailedLogin(
                    $request,
                    $user,
                    'Active Main Branch not found.'
                );

                return back()->withErrors([
                    'username' => 'Active Main Branch not found. Please check Branch Settings.',
                ])->onlyInput('username');
            }

            $branchId = $branch->id;

        } else {

            // Applies to branch_admin and branch_user.
            if (!$user->branch_id) {

                $this->logFailedLogin(
                    $request,
                    $user,
                    'No branch assigned to user.'
                );

                return back()->withErrors([
                    'username' => 'Branch user account is not properly configured.',
                ])->onlyInput('username');
            }

            $branch = Branch::where('id', $user->branch_id)
                ->where('shop_id', $user->shop_id)
                ->where('is_active', true)
                ->first();

            if (!$branch) {

                $this->logFailedLogin(
                    $request,
                    $user,
                    'Assigned branch is inactive or unavailable.'
                );

                return back()->withErrors([
                    'username' => 'Your assigned branch is inactive or unavailable.',
                ])->onlyInput('username');
            }

            $branchId = $branch->id;
        }

        /*
        |--------------------------------------------------------------------------
        | Two-Factor Authentication
        |--------------------------------------------------------------------------
        */

        if ($user->two_factor_enabled) {

            if (empty($user->two_factor_secret)) {

                $this->logFailedLogin(
                    $request,
                    $user,
                    'Two-factor authentication is not configured correctly.'
                );

                return back()->withErrors([
                    'username' => 'Two-factor authentication is not configured correctly. Please contact your administrator.',
                ])->onlyInput('username');
            }

            $request->session()->put([
                'two_factor_pending_user_id' => $user->id,
                'two_factor_pending_branch_id' => $branchId,
                'two_factor_pending_remember' => $request->boolean('remember'),
                'two_factor_pending_at' => now()->timestamp,
            ]);

            return redirect()->route('two-factor.challenge');
        }

        // Normal login for users who have not enabled 2FA.
        return $this->completeLogin(
            $request,
            $user,
            $branchId,
            $request->boolean('remember')
        );
    }

    /**
     * Complete authentication after all required checks pass.
     */
    public function completeLogin(
        Request $request,
        User $user,
        int $branchId,
        bool $remember = false
    ) {
        /*
        |--------------------------------------------------------------------------
        | Final User Validation
        |--------------------------------------------------------------------------
        */

        $user->refresh();

        if (!in_array($user->role, [
            'main_admin',
            'branch_admin',
            'branch_user',
        ], true)) {

            $this->logFailedLogin(
                $request,
                $user,
                'Final login validation failed: invalid role.'
            );

            $request->session()->forget([
                'two_factor_pending_user_id',
                'two_factor_pending_branch_id',
                'two_factor_pending_remember',
                'two_factor_pending_at',
            ]);

            return redirect()->route('login')->withErrors([
                'username' => 'This account does not have a valid login role.',
            ]);
        }

        if (!$user->is_active) {

            $this->logFailedLogin(
                $request,
                $user,
                'Final login validation failed: inactive user.'
            );

            $request->session()->forget([
                'two_factor_pending_user_id',
                'two_factor_pending_branch_id',
                'two_factor_pending_remember',
                'two_factor_pending_at',
            ]);

            return redirect()->route('login')->withErrors([
                'username' => 'Your account has been deactivated. Please contact your administrator.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Final Shop Validation
        |--------------------------------------------------------------------------
        */

        $shop = Shop::where('id', $user->shop_id)
            ->where('is_active', true)
            ->first();

        if (!$shop) {

            $this->logFailedLogin(
                $request,
                $user,
                'Final login validation failed: inactive shop.'
            );

            $request->session()->forget([
                'two_factor_pending_user_id',
                'two_factor_pending_branch_id',
                'two_factor_pending_remember',
                'two_factor_pending_at',
            ]);

            return redirect()->route('login')->withErrors([
                'username' => 'Your shop account has been deactivated by Super Admin. Please contact support.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Final Branch Validation
        |--------------------------------------------------------------------------
        */

        $branch = Branch::where('id', $branchId)
            ->where('shop_id', $user->shop_id)
            ->where('is_active', true)
            ->first();

        if (!$branch) {

            $this->logFailedLogin(
                $request,
                $user,
                'Final login validation failed: inactive branch.'
            );

            $request->session()->forget([
                'two_factor_pending_user_id',
                'two_factor_pending_branch_id',
                'two_factor_pending_remember',
                'two_factor_pending_at',
            ]);

            return redirect()->route('login')->withErrors([
                'username' => 'Your assigned branch is inactive or unavailable.',
            ]);
        }

        // Ensure branch_admin and branch_user use only their assigned branch.
        if (
            in_array($user->role, ['branch_admin', 'branch_user'], true)
            && (int) $user->branch_id !== (int) $branchId
        ) {

            $this->logFailedLogin(
                $request,
                $user,
                'Final login validation failed: invalid assigned branch.'
            );

            $request->session()->forget([
                'two_factor_pending_user_id',
                'two_factor_pending_branch_id',
                'two_factor_pending_remember',
                'two_factor_pending_at',
            ]);

            return redirect()->route('login')->withErrors([
                'username' => 'Invalid assigned branch.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Complete Login
        |--------------------------------------------------------------------------
        */

        Auth::login($user, $remember);

        $request->session()->regenerate();

        $request->session()->forget([
            'pending_shop_id',
            'pending_branch_id',
            'two_factor_pending_user_id',
            'two_factor_pending_branch_id',
            'two_factor_pending_remember',
            'two_factor_pending_at',
            'two_factor_setup_secret',
        ]);

        $request->session()->put([
            'shop_id' => $user->shop_id,
            'branch_id' => $branchId,
            'user_role' => $user->role,
        ]);

        // Record successful login using the regenerated session ID.
        app(AuthActivityLogger::class)->loginSuccess(
            $request,
            $user,
            'web',
            [
                'shop_id' => $user->shop_id,
                'branch_id' => $branchId,
                'remember' => $remember,
            ]
        );

        return redirect()->route('dashboard');
    }

    /**
     * Logout authenticated user.
     */
    public function logout(Request $request)
    {
        $user = Auth::user();

        // Record logout before invalidating the session.
        if ($user) {
            app(AuthActivityLogger::class)->logout(
                $request,
                $user,
                'web'
            );
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
