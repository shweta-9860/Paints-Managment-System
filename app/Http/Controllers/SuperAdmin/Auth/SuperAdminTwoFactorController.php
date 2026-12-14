<?php

namespace App\Http\Controllers\SuperAdmin\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuthActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PragmaRX\Google2FAQRCode\Google2FA;
use PragmaRX\Google2FAQRCode\QRCode\Chillerlan;

class SuperAdminTwoFactorController extends Controller
{
    /**
     * Display the Super Admin 2FA setup page.
     */
    public function index(Request $request)
    {
        $user = Auth::guard('superadmin')->user();

        if (!$user || $user->role !== 'super_admin') {
            return redirect()->route('superadmin.login');
        }

        if ($user->two_factor_enabled) {
            return redirect()
                ->route('superadmin.dashboard')
                ->with('info', 'Two-factor authentication is already enabled.');
        }

        $google2fa = new Google2FA(new Chillerlan());

        // Reuse the pending setup secret during the current session.
        $secret = $request->session()->get('superadmin_2fa_setup_secret');

        if (!$secret) {
            $secret = $google2fa->generateSecretKey();

            $request->session()->put(
                'superadmin_2fa_setup_secret',
                $secret
            );
        }

        $qrCodeUrl = $google2fa->getQRCodeInline(
            config('app.name', 'ZapPaintPro'),
            $user->email ?: $user->username,
            $secret
        );

        return view('superadmin.auth.two-factor-setup', [
            'user' => $user,
            'secret' => $secret,
            'qrCodeUrl' => $qrCodeUrl,
        ]);
    }

    /**
     * Confirm the authenticator app OTP and enable 2FA.
     */
    public function confirm(Request $request)
    {
        $request->validate([
            'one_time_password' => [
                'required',
                'digits:6',
            ],
        ]);

        $user = Auth::guard('superadmin')->user();

        if (!$user || $user->role !== 'super_admin' || !$user->is_active) {
            Auth::guard('superadmin')->logout();

            return redirect()->route('superadmin.login');
        }

        if ($user->two_factor_enabled) {
            return redirect()->route('superadmin.dashboard');
        }

        $secret = $request->session()->get(
            'superadmin_2fa_setup_secret'
        );

        if (!$secret) {
            return redirect()
                ->route('superadmin.two-factor.setup')
                ->withErrors([
                    'one_time_password' => 'Setup session expired. Please scan the QR code again.',
                ]);
        }

        $google2fa = new Google2FA(new Chillerlan());

        $valid = $google2fa->verifyKey(
            $secret,
            $request->input('one_time_password'),
            1
        );

        if (!$valid) {
            app(AuthActivityLogger::class)->otpFailure(
                $request,
                $user,
                'superadmin',
                'Invalid authenticator code during Super Admin 2FA setup.',
                [
                    'context' => 'superadmin_setup_confirmation',
                ]
            );

            return back()
                ->withErrors([
                    'one_time_password' => 'Invalid authentication code. Please try again.',
                ]);
        }

        // Save the encrypted secret.
        $user->two_factor_secret = $secret;
        $user->two_factor_enabled = true;
        $user->two_factor_confirmed_at = now();
        $user->save();

        $request->session()->forget('superadmin_2fa_setup_secret');

        return redirect()
            ->route('superadmin.dashboard')
            ->with('success', 'Two-Factor Authentication enabled successfully.');
    }

    /**
     * Cancel an incomplete 2FA setup.
     */
    public function cancel(Request $request)
    {
        $request->session()->forget('superadmin_2fa_setup_secret');

        return redirect()
            ->route('superadmin.dashboard')
            ->with('warning', 'Two-factor setup was not completed.');
    }
}
