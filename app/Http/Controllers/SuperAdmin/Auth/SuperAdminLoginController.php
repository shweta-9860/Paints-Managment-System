<?php

namespace App\Http\Controllers\SuperAdmin\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuthActivityLogger;
use App\Services\SuperAdminSettingsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use PragmaRX\Google2FAQRCode\Google2FA;
use PragmaRX\Google2FAQRCode\QRCode\Chillerlan;

class SuperAdminLoginController extends Controller
{
    protected SuperAdminSettingsService $settings;

    public function __construct(SuperAdminSettingsService $settings)
    {
        $this->settings = $settings;
    }

    /**
     * Check whether global 2FA and its required methods are enabled.
     */
    protected function isTwoFactorGloballyEnabled(): bool
    {
        return $this->settings->boolean('two_factor_enabled', true)
            && $this->settings->boolean('google_authenticator_enabled', true)
            && $this->settings->boolean('otp_verification_enabled', true);
    }

    /**
     * Check whether 2FA setup is mandatory.
     */
    protected function isTwoFactorMandatory(): bool
    {
        return $this->isTwoFactorGloballyEnabled()
            && $this->settings->boolean('two_factor_mandatory', false);
    }

    /**
     * Check whether the user has completed 2FA setup.
     */
    protected function userHasTwoFactorConfigured(User $user): bool
    {
        return $user->two_factor_enabled
            && ! empty($user->two_factor_secret);
    }

    /**
     * Display Super Admin login page.
     */
    public function showLoginForm()
    {
        $guard = Auth::guard('superadmin');

        if ($guard->check()) {
            $user = $guard->user();

            if ($user && $user->role === 'super_admin' && $user->is_active) {
                if (
                    $this->isTwoFactorMandatory() &&
                    ! $this->userHasTwoFactorConfigured($user)
                ) {
                    return redirect()->route('superadmin.two-factor.setup');
                }

                return redirect()->route('superadmin.dashboard');
            }

            $guard->logout();
        }

        return view('superadmin.auth.login');
    }

    /**
     * Authenticate Super Admin credentials.
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $username = Str::lower($request->input('username'));

        $throttleKey = 'superadmin-login:' . $username . '|' . $request->ip();

        $user = User::where('username', $request->input('username'))
            ->where('role', 'super_admin')
            ->first();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            app(AuthActivityLogger::class)->loginFailure(
                $request,
                $user,
                'superadmin',
                'Super Admin login rate limit exceeded.',
                ['context' => 'superadmin_login_throttled']
            );

            return back()
                ->withInput($request->only('username'))
                ->withErrors([
                    'username' => "Too many login attempts. Try again after {$seconds} seconds.",
                ]);
        }

        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            RateLimiter::hit($throttleKey, 60);

            app(AuthActivityLogger::class)->loginFailure(
                $request,
                $user,
                'superadmin',
                'Invalid Super Admin username or password.',
                ['context' => 'superadmin_login']
            );

            return back()
                ->withInput($request->only('username'))
                ->withErrors([
                    'username' => 'Invalid username or password.',
                ]);
        }

        if (! $user->is_active) {
            app(AuthActivityLogger::class)->loginFailure(
                $request,
                $user,
                'superadmin',
                'Super Admin account is deactivated.',
                ['context' => 'superadmin_login']
            );

            return back()
                ->withInput($request->only('username'))
                ->withErrors([
                    'username' => 'Your Super Admin account is deactivated.',
                ]);
        }

        RateLimiter::clear($throttleKey);

        /*
        |--------------------------------------------------------------------------
        | Global Two-Factor Authentication Check
        |--------------------------------------------------------------------------
        */

        if ($this->isTwoFactorGloballyEnabled()) {

            /*
             * User already has 2FA configured.
             * Require OTP verification.
             */
            if ($this->userHasTwoFactorConfigured($user)) {
                Auth::guard('superadmin')->logout();

                $request->session()->forget([
                    'superadmin_pending_2fa_user_id',
                    'superadmin_pending_2fa_remember',
                    'superadmin_logged_in_at',
                ]);

                $request->session()->put([
                    'superadmin_pending_2fa_user_id' => $user->id,
                    'superadmin_pending_2fa_remember' => $request->boolean('remember'),
                ]);

                $request->session()->regenerate();

                return redirect()->route('superadmin.two-factor.challenge');
            }

            /*
             * If user-level 2FA is enabled but the secret is missing,
             * do not silently bypass the incomplete configuration.
             */
            if ($user->two_factor_enabled && empty($user->two_factor_secret)) {
                app(AuthActivityLogger::class)->loginFailure(
                    $request,
                    $user,
                    'superadmin',
                    'Super Admin 2FA configuration is incomplete.',
                    ['context' => 'superadmin_login']
                );

                return back()
                    ->withInput($request->only('username'))
                    ->withErrors([
                        'username' => 'Your 2FA configuration is incomplete. Contact the system administrator.',
                    ]);
            }

            /*
             * Mandatory 2FA requires users without configuration
             * to complete setup before using the dashboard.
             */
            if ($this->isTwoFactorMandatory()) {
                Auth::guard('superadmin')->login(
                    $user,
                    $request->boolean('remember')
                );

                $request->session()->regenerate();

                $request->session()->put(
                    'superadmin_logged_in_at',
                    now()->toDateTimeString()
                );

                return redirect()->route('superadmin.two-factor.setup');
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Normal Login
        |--------------------------------------------------------------------------
        |
        | When global 2FA is disabled, or 2FA is optional and the user
        | has not configured it, allow normal login.
        |
        */

        return $this->completeSuperAdminLogin(
            $request,
            $user,
            $request->boolean('remember'),
            [
                'two_factor_verified' => false,
                'two_factor_bypassed' => ! $this->isTwoFactorGloballyEnabled(),
            ]
        );
    }

    /**
     * Display Super Admin OTP challenge page.
     */
    public function showTwoFactorChallenge(Request $request)
    {
        $userId = $request->session()->get(
            'superadmin_pending_2fa_user_id'
        );

        if (! $userId) {
            return redirect()
                ->route('superadmin.login')
                ->withErrors([
                    'username' => 'Please login again to continue.',
                ]);
        }

        $user = User::where('id', $userId)
            ->where('role', 'super_admin')
            ->where('is_active', true)
            ->first();

        if (! $user) {
            $this->clearPendingTwoFactorSession($request);

            return redirect()->route('superadmin.login')
                ->withErrors([
                    'username' => 'Your 2FA session is invalid. Please login again.',
                ]);
        }

        /*
         * If global 2FA was disabled while the user was waiting
         * on the OTP page, complete login without OTP.
         */
        if (! $this->isTwoFactorGloballyEnabled()) {
            $remember = $request->session()->get(
                'superadmin_pending_2fa_remember',
                false
            );

            $this->clearPendingTwoFactorSession($request);

            return $this->completeSuperAdminLogin(
                $request,
                $user,
                (bool) $remember,
                [
                    'two_factor_verified' => false,
                    'two_factor_bypassed' => true,
                ]
            );
        }

        if (! $this->userHasTwoFactorConfigured($user)) {
            $this->clearPendingTwoFactorSession($request);

            return redirect()->route('superadmin.login')
                ->withErrors([
                    'username' => 'Your 2FA session is invalid. Please login again.',
                ]);
        }

        return view('superadmin.auth.two-factor-challenge');
    }

    /**
     * Verify Google Authenticator OTP.
     */
    public function verifyTwoFactor(Request $request)
    {
        $userId = $request->session()->get(
            'superadmin_pending_2fa_user_id'
        );

        if (! $userId) {
            return redirect()->route('superadmin.login')
                ->withErrors([
                    'username' => 'Your verification session has expired. Please login again.',
                ]);
        }

        $user = User::where('id', $userId)
            ->where('role', 'super_admin')
            ->where('is_active', true)
            ->first();

        if (! $user) {
            $this->clearPendingTwoFactorSession($request);

            return redirect()->route('superadmin.login')
                ->withErrors([
                    'username' => 'Invalid 2FA account configuration.',
                ]);
        }

        /*
         * Re-check global settings during OTP verification.
         * This handles the case where an administrator disables
         * 2FA while another login is waiting for OTP.
         */
        if (! $this->isTwoFactorGloballyEnabled()) {
            $remember = $request->session()->get(
                'superadmin_pending_2fa_remember',
                false
            );

            $this->clearPendingTwoFactorSession($request);

            return $this->completeSuperAdminLogin(
                $request,
                $user,
                (bool) $remember,
                [
                    'two_factor_verified' => false,
                    'two_factor_bypassed' => true,
                ]
            );
        }

        $request->validate([
            'one_time_password' => ['required', 'digits:6'],
        ]);

        if (! $this->userHasTwoFactorConfigured($user)) {
            $this->clearPendingTwoFactorSession($request);

            return redirect()->route('superadmin.login')
                ->withErrors([
                    'username' => 'Invalid 2FA account configuration.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | OTP Rate Limiting
        |--------------------------------------------------------------------------
        */

        $throttleKey = 'superadmin-2fa:' . $user->id . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            app(AuthActivityLogger::class)->otpFailure(
                $request,
                $user,
                'superadmin',
                'Super Admin OTP rate limit exceeded.',
                ['context' => 'superadmin_login_challenge']
            );

            return back()->withErrors([
                'one_time_password' => "Too many incorrect attempts. Try again after {$seconds} seconds.",
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Verify Google Authenticator Code
        |--------------------------------------------------------------------------
        */

        $google2fa = new Google2FA(new Chillerlan());

        $valid = $google2fa->verifyKey(
            $user->two_factor_secret,
            $request->input('one_time_password'),
            1
        );

        if (! $valid) {
            RateLimiter::hit($throttleKey, 60);

            app(AuthActivityLogger::class)->otpFailure(
                $request,
                $user,
                'superadmin',
                'Invalid Super Admin authenticator code.',
                ['context' => 'superadmin_login_challenge']
            );

            return back()->withErrors([
                'one_time_password' => 'Invalid authentication code. Please try again.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Complete Super Admin Login
        |--------------------------------------------------------------------------
        */

        RateLimiter::clear($throttleKey);

        $remember = $request->session()->get(
            'superadmin_pending_2fa_remember',
            false
        );

        $this->clearPendingTwoFactorSession($request);

        return $this->completeSuperAdminLogin(
            $request,
            $user,
            (bool) $remember,
            [
                'two_factor_verified' => true,
                'two_factor_bypassed' => false,
            ],
            'Super Admin login verified successfully.'
        );
    }

    /**
     * Complete Super Admin login and regenerate session.
     */
    protected function completeSuperAdminLogin(
        Request $request,
        User $user,
        bool $remember = false,
        array $activityContext = [],
        ?string $successMessage = null
    ) {
        Auth::guard('superadmin')->login($user, $remember);

        $request->session()->regenerate();

        $request->session()->put(
            'superadmin_logged_in_at',
            now()->toDateTimeString()
        );

        app(AuthActivityLogger::class)->loginSuccess(
            $request,
            $user,
            'superadmin',
            array_merge([
                'remember' => $remember,
            ], $activityContext)
        );

        $response = redirect()->route('superadmin.dashboard');

        if ($successMessage) {
            $response->with('success', $successMessage);
        }

        return $response;
    }

    /**
     * Clear pending 2FA session values.
     */
    protected function clearPendingTwoFactorSession(Request $request): void
    {
        $request->session()->forget([
            'superadmin_pending_2fa_user_id',
            'superadmin_pending_2fa_remember',
        ]);
    }

    /**
     * Logout Super Admin without logging out the web guard.
     */
    public function logout(Request $request)
    {
        $user = Auth::guard('superadmin')->user();

        if ($user) {
            app(AuthActivityLogger::class)->logout(
                $request,
                $user,
                'superadmin',
                ['context' => 'superadmin_manual_logout']
            );
        }

        Auth::guard('superadmin')->logout();

        $request->session()->forget([
            'superadmin_logged_in_at',
            'superadmin_pending_2fa_user_id',
            'superadmin_pending_2fa_remember',
            'superadmin_2fa_setup_secret',
        ]);

        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('superadmin.login')
            ->with('success', 'Super Admin logged out successfully.');
    }
}
