<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Auth\LoginController;
use App\Models\User;
use App\Models\Shop;
use App\Models\Branch;
use App\Services\AuthActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use PragmaRX\Google2FAQRCode\Google2FA;

class TwoFactorController extends Controller
{
    /**
     * Record failed OTP verification.
     */
    private function logFailedOtp(
        Request $request,
        ?User $user,
        string $reason,
        string $context
    ): void {
        app(AuthActivityLogger::class)->otpFailure(
            $request,
            $user,
            'web',
            $reason,
            ['context' => $context]
        );
    }

    /**
     * Display OTP challenge page.
     */
    public function showChallenge(Request $request)
    {
        if ($request->user()) {
            return redirect()->route('dashboard');
        }

        $pendingAt = $request->session()->get('two_factor_pending_at');
        $userId = $request->session()->get('two_factor_pending_user_id');

        if (
            !$userId ||
            !$pendingAt ||
            now()->timestamp - $pendingAt > 300
        ) {
            $this->clearPendingLogin($request);

            return redirect()->route('login')
                ->withErrors([
                    'username' => 'Your login session expired. Please login again.',
                ]);
        }

        $user = User::find($userId);

        // Block deactivated branch users before displaying OTP page.
        if (
            !$user ||
            (
                $user->role === 'branch_admin' &&
                !$user->is_active
            )
        ) {
            $this->clearPendingLogin($request);

            return redirect()->route('login')
                ->withErrors([
                    'username' => 'Your account has been deactivated or is unavailable. Please contact your administrator.',
                ]);
        }

        return view('auth.two-factor-challenge');
    }

    /**
     * Verify OTP or one-time recovery code during login.
     */
    public function verifyChallenge(
        Request $request,
        LoginController $loginController
    ) {
        $request->validate([
            'code' => 'required|string|max:100',
        ]);

        $pendingAt = $request->session()->get('two_factor_pending_at');
        $userId = $request->session()->get('two_factor_pending_user_id');

        if (
            !$userId ||
            !$pendingAt ||
            now()->timestamp - $pendingAt > 300
        ) {
            $this->clearPendingLogin($request);

            return redirect()->route('login')
                ->withErrors([
                    'username' => 'Your login session expired. Please login again.',
                ]);
        }

        $user = User::find($userId);

        if (!$user) {
            $this->clearPendingLogin($request);

            return redirect()->route('login')
                ->withErrors([
                    'username' => 'User account not found. Please login again.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Validate User Active Status
        |--------------------------------------------------------------------------
        */

        if (
            $user->role === 'branch_admin' &&
            !$user->is_active
        ) {
            $this->clearPendingLogin($request);

            return redirect()->route('login')
                ->withErrors([
                    'username' => 'Your account has been deactivated. Please contact your administrator.',
                ]);
        }

        if (
            !in_array($user->role, ['main_admin', 'branch_admin'], true) ||
            !$user->two_factor_enabled ||
            empty($user->two_factor_secret)
        ) {
            $this->clearPendingLogin($request);

            return redirect()->route('login')
                ->withErrors([
                    'username' => 'Two-factor authentication could not be verified. Please login again.',
                ]);
        }

        // Recheck shop status.
        $shop = Shop::where('id', $user->shop_id)
            ->where('is_active', true)
            ->first();

        if (!$shop) {
            $this->clearPendingLogin($request);

            return redirect()->route('login')
                ->withErrors([
                    'username' => 'Your shop account is inactive.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Validate Pending Branch
        |--------------------------------------------------------------------------
        */

        $branchId = (int) $request->session()->get(
            'two_factor_pending_branch_id'
        );

        $branchQuery = Branch::where('id', $branchId)
            ->where('shop_id', $user->shop_id)
            ->where('is_active', true);

        if ($user->role === 'branch_admin') {

            // Branch user must use only their assigned branch.
            if ((int) $user->branch_id !== $branchId) {
                $this->clearPendingLogin($request);

                return redirect()->route('login')
                    ->withErrors([
                        'username' => 'Your assigned branch session is invalid. Please login again.',
                    ]);
            }

        } elseif ($user->role === 'main_admin') {

            // Main Admin must use the active Main Branch.
            $branchQuery->where('is_main', true);
        }

        $branch = $branchQuery->first();

        if (!$branch) {
            $this->clearPendingLogin($request);

            return redirect()->route('login')
                ->withErrors([
                    'username' => 'Your assigned branch is unavailable.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Verify OTP or Recovery Code
        |--------------------------------------------------------------------------
        */

        $code = trim($request->input('code'));
        $verified = false;
        $usedRecoveryCodeIndex = null;

        // First check Google Authenticator OTP.
        if (preg_match('/^[0-9]{6}$/', $code)) {
            try {
                $google2fa = new Google2FA();

                $verified = $google2fa->verifyKey(
                    $user->two_factor_secret,
                    $code
                );
            } catch (\Throwable $exception) {
                $verified = false;
            }
        }

        // If OTP did not match, check one-time recovery codes.
        if (!$verified) {
            $recoveryCodes = $user->two_factor_recovery_codes ?? [];

            if (is_array($recoveryCodes)) {
                foreach ($recoveryCodes as $index => $hashedCode) {
                    if (Hash::check($code, $hashedCode)) {
                        $usedRecoveryCodeIndex = $index;
                        $verified = true;
                        break;
                    }
                }
            }
        }

        if (!$verified) {

            $this->logFailedOtp(
                $request,
                $user,
                'Invalid authenticator OTP or recovery code.',
                'login_challenge'
            );

            return back()->withErrors([
                'code' => 'Invalid authentication code. Please try again.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Final Active Status Check
        |--------------------------------------------------------------------------
        */

        // Refresh the user before consuming a recovery code.
        $user->refresh();

        if (
            $user->role === 'branch_admin' &&
            !$user->is_active
        ) {
            $this->clearPendingLogin($request);

            return redirect()->route('login')
                ->withErrors([
                    'username' => 'Your account has been deactivated. Please contact your administrator.',
                ]);
        }

        if (
            !$user->two_factor_enabled ||
            empty($user->two_factor_secret)
        ) {
            $this->clearPendingLogin($request);

            return redirect()->route('login')
                ->withErrors([
                    'username' => 'Two-factor authentication is no longer enabled. Please login again.',
                ]);
        }

        // Consume recovery code only after final status validation.
        if ($usedRecoveryCodeIndex !== null) {
            $recoveryCodes = $user->two_factor_recovery_codes ?? [];

            if (
                !is_array($recoveryCodes) ||
                !isset($recoveryCodes[$usedRecoveryCodeIndex]) ||
                !Hash::check(
                    $code,
                    $recoveryCodes[$usedRecoveryCodeIndex]
                )
            ) {
                $this->logFailedOtp(
                    $request,
                    $user,
                    'Recovery code is already used or unavailable.',
                    'login_challenge'
                );

                return back()->withErrors([
                    'code' => 'This recovery code has already been used. Please try another code.',
                ]);
            }

            unset($recoveryCodes[$usedRecoveryCodeIndex]);

            $user->two_factor_recovery_codes = array_values(
                $recoveryCodes
            );

            $user->save();
        }

        $remember = (bool) $request->session()->get(
            'two_factor_pending_remember',
            false
        );

        // Successful login is recorded by LoginController::completeLogin().
        return $loginController->completeLogin(
            $request,
            $user,
            (int) $branch->id,
            $remember
        );
    }

    /**
     * Display Two-Factor Authentication settings.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $setupSecret = $request->session()->get('two_factor_setup_secret');
        $setupStartedAt = $request->session()->get('two_factor_setup_started_at');

        // Expire incomplete setup after 5 minutes.
        if (
            $setupSecret &&
            (
                !$setupStartedAt ||
                now()->timestamp - $setupStartedAt > 300
            )
        ) {
            $this->clearSetupSession($request);
            $setupSecret = null;
        }

        $qrCode = null;

        if ($setupSecret && !$user->two_factor_enabled) {
            $qrCode = $this->generateQrCode($user, $setupSecret);
        }

        return view('settings.two-factor.index', [
            'user' => $user,
            'qrCode' => $qrCode,
            'setupSecret' => $setupSecret,
            'recoveryCodes' => session('recovery_codes'),
        ]);
    }

    /**
     * Generate a temporary secret and QR code.
     * Secret is not saved to the database until OTP confirmation.
     */
    public function enableSetup(Request $request)
    {
        $user = $request->user();

        if ($user->two_factor_enabled) {
            return redirect()->route('two-factor.settings')
                ->with('error', 'Two-factor authentication is already enabled.');
        }

        $google2fa = new Google2FA();

        $secret = $google2fa->generateSecretKey();

        $request->session()->put([
            'two_factor_setup_secret' => $secret,
            'two_factor_setup_started_at' => now()->timestamp,
        ]);

        return redirect()->route('two-factor.settings')
            ->with('success', 'Scan the QR code and verify your authenticator code.');
    }

    /**
     * Confirm setup using authenticator OTP.
     */
    public function confirmSetup(Request $request)
    {
        $request->validate([
            'code' => ['required', 'regex:/^[0-9]{6}$/'],
        ]);

        $user = $request->user();

        if ($user->two_factor_enabled) {
            return redirect()->route('two-factor.settings')
                ->with('error', 'Two-factor authentication is already enabled.');
        }

        $secret = $request->session()->get('two_factor_setup_secret');
        $startedAt = $request->session()->get('two_factor_setup_started_at');

        if (
            !$secret ||
            !$startedAt ||
            now()->timestamp - $startedAt > 300
        ) {
            $this->clearSetupSession($request);

            return redirect()->route('two-factor.settings')
                ->with('error', 'Setup session expired. Please generate a new QR code.');
        }

        $google2fa = new Google2FA();

        if (!$google2fa->verifyKey($secret, $request->input('code'))) {

            $this->logFailedOtp(
                $request,
                $user,
                'Invalid authenticator code during 2FA setup.',
                'setup_confirmation'
            );

            return back()->withErrors([
                'code' => 'Invalid authenticator code. Please try again.',
            ]);
        }

        // Generate one-time recovery codes.
        $plainCodes = $this->generateRecoveryCodes();

        $hashedCodes = array_map(
            fn ($code) => Hash::make($code),
            $plainCodes
        );

        $user->two_factor_secret = $secret;
        $user->two_factor_recovery_codes = $hashedCodes;
        $user->two_factor_enabled = true;
        $user->two_factor_confirmed_at = now();
        $user->save();

        $this->clearSetupSession($request);

        // Show plain recovery codes only once.
        return redirect()->route('two-factor.settings')
            ->with('success', 'Two-factor authentication enabled successfully.')
            ->with('recovery_codes', $plainCodes);
    }

    /**
     * Disable Two-Factor Authentication.
     * Requires account password and current authenticator OTP.
     */
    public function disable(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
            'code' => ['required', 'regex:/^[0-9]{6}$/'],
        ]);

        $user = $request->user();

        if (!$user->two_factor_enabled || empty($user->two_factor_secret)) {
            return redirect()->route('two-factor.settings')
                ->with('error', 'Two-factor authentication is not enabled.');
        }

        if (!Hash::check($request->input('password'), $user->password)) {
            return back()->withErrors([
                'password' => 'Your password is incorrect.',
            ]);
        }

        if (!$this->verifyAuthenticatorCode($user, $request->input('code'))) {

            $this->logFailedOtp(
                $request,
                $user,
                'Invalid authenticator code while disabling 2FA.',
                'disable_2fa'
            );

            return back()->withErrors([
                'code' => 'Invalid authenticator code.',
            ]);
        }

        $user->two_factor_enabled = false;
        $user->two_factor_secret = null;
        $user->two_factor_recovery_codes = null;
        $user->two_factor_confirmed_at = null;
        $user->save();

        $this->clearSetupSession($request);

        return redirect()->route('two-factor.settings')
            ->with('success', 'Two-factor authentication has been disabled.');
    }

    /**
     * Regenerate one-time recovery codes.
     */
    public function regenerateRecoveryCodes(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
            'code' => ['required', 'regex:/^[0-9]{6}$/'],
        ]);

        $user = $request->user();

        if (!$user->two_factor_enabled || empty($user->two_factor_secret)) {
            return redirect()->route('two-factor.settings')
                ->with('error', 'Enable two-factor authentication first.');
        }

        if (!Hash::check($request->input('password'), $user->password)) {
            return back()->withErrors([
                'password' => 'Your password is incorrect.',
            ]);
        }

        if (!$this->verifyAuthenticatorCode($user, $request->input('code'))) {

            $this->logFailedOtp(
                $request,
                $user,
                'Invalid authenticator code while regenerating recovery codes.',
                'regenerate_recovery_codes'
            );

            return back()->withErrors([
                'code' => 'Invalid authenticator code.',
            ]);
        }

        $plainCodes = $this->generateRecoveryCodes();

        $hashedCodes = array_map(
            fn ($code) => Hash::make($code),
            $plainCodes
        );

        // Old recovery codes are replaced.
        $user->two_factor_recovery_codes = $hashedCodes;
        $user->save();

        return redirect()->route('two-factor.settings')
            ->with('success', 'New recovery codes generated successfully.')
            ->with('recovery_codes', $plainCodes);
    }

    /**
     * Generate QR code as a browser-compatible data URI.
     */
    private function generateQrCode(User $user, string $secret): string
    {
        $google2fa = new Google2FA();

        $holder = $user->email ?: $user->username;

        $qrCode = $google2fa->getQRCodeInline(
            config('app.name', 'ZapPaintPro'),
            $holder,
            $secret,
            220
        );

        // Convert raw SVG into a data URI if required.
        if (str_starts_with(ltrim($qrCode), '<svg')) {
            return 'data:image/svg+xml;base64,' . base64_encode($qrCode);
        }

        return $qrCode;
    }

    /**
     * Verify current authenticator OTP.
     */
    private function verifyAuthenticatorCode(User $user, string $code): bool
    {
        if (!preg_match('/^[0-9]{6}$/', $code)) {
            return false;
        }

        try {
            $google2fa = new Google2FA();

            return (bool) $google2fa->verifyKey(
                $user->two_factor_secret,
                $code
            );
        } catch (\Throwable $exception) {
            return false;
        }
    }

    /**
     * Generate 10 recovery codes.
     */
    private function generateRecoveryCodes(): array
    {
        $codes = [];

        for ($i = 0; $i < 10; $i++) {
            $codes[] = Str::upper(Str::random(12));
        }

        return $codes;
    }

    /**
     * Clear incomplete login session.
     */
    private function clearPendingLogin(Request $request): void
    {
        $request->session()->forget([
            'two_factor_pending_user_id',
            'two_factor_pending_branch_id',
            'two_factor_pending_remember',
            'two_factor_pending_at',
        ]);
    }

    /**
     * Clear temporary 2FA setup session.
     */
    private function clearSetupSession(Request $request): void
    {
        $request->session()->forget([
            'two_factor_setup_secret',
            'two_factor_setup_started_at',
        ]);
    }
}
