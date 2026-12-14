<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Services\SuperAdminSettingsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class SuperAdminSettingsController extends Controller
{
    protected SuperAdminSettingsService $settings;

    public function __construct(SuperAdminSettingsService $settings)
    {
        $this->settings = $settings;
    }

    /**
     * Display Super Admin Settings.
     */
    public function index()
    {
        return view('superadmin.settings.index', [
            'settings' => $this->settings->all(),

            'timezones' => \DateTimeZone::listIdentifiers(),

            'languages' => [
                'en' => 'English',
                'hi' => 'Hindi',
                'mr' => 'Marathi',
            ],

            'currencies' => [
                'INR' => 'Indian Rupee (INR)',
                'USD' => 'US Dollar (USD)',
                'EUR' => 'Euro (EUR)',
                'GBP' => 'British Pound (GBP)',
                'AED' => 'UAE Dirham (AED)',
            ],

            'dateFormats' => [
                'd-m-Y' => 'DD-MM-YYYY',
                'd/m/Y' => 'DD/MM/YYYY',
                'Y-m-d' => 'YYYY-MM-DD',
                'm-d-Y' => 'MM-DD-YYYY',
                'm/d/Y' => 'MM/DD/YYYY',
            ],

            'timeFormats' => [
                'h:i A' => '12 Hour (03:30 PM)',
                'H:i' => '24 Hour (15:30)',
            ],
        ]);
    }

    /**
     * Update General Settings.
     */
    public function updateGeneral(Request $request)
    {
        $validated = $request->validate([
            'platform_name' => ['required', 'string', 'max:100'],
            'company_name' => ['nullable', 'string', 'max:150'],

            'platform_logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'platform_favicon' => [
                'nullable',
                'image',
                'mimes:ico,png,jpg,jpeg',
                'max:1024',
            ],

            'contact_email' => ['nullable', 'email', 'max:150'],
            'contact_phone' => ['nullable', 'string', 'max:20'],
            'company_address' => ['nullable', 'string', 'max:1000'],
            'website_url' => ['nullable', 'url', 'max:255'],

            'default_language' => ['required', 'in:en,hi,mr'],
            'default_currency' => ['required', 'in:INR,USD,EUR,GBP,AED'],
            'timezone' => ['required', 'timezone'],
            'date_format' => ['required', 'in:d-m-Y,d/m/Y,Y-m-d,m-d-Y,m/d/Y'],
            'time_format' => ['required', 'in:h:i A,H:i'],
        ]);

        unset($validated['platform_logo'], $validated['platform_favicon']);

        $this->storeSettingImage(
            $request,
            'platform_logo',
            'superadmin/settings/logos'
        );

        $this->storeSettingImage(
            $request,
            'platform_favicon',
            'superadmin/settings/favicons'
        );

        $this->settings->update($validated);

        return back()->with(
            'success',
            'General settings updated successfully.'
        );
    }

    /**
     * Update Login Attempts Settings.
     */
    public function updateLoginAttempts(Request $request)
    {
        $validated = $request->validate([
            'max_login_attempts' => [
                'required',
                'integer',
                'min:1',
                'max:20',
            ],

            'lockout_duration_seconds' => [
                'required',
                'integer',
                'min:10',
                'max:3600',
            ],

            'login_attempt_reset_minutes' => [
                'required',
                'integer',
                'min:1',
                'max:1440',
            ],
        ]);

        $validated['login_attempt_limit_enabled'] =
            $request->boolean('login_attempt_limit_enabled');

        $validated['failed_login_tracking_enabled'] =
            $request->boolean('failed_login_tracking_enabled');

        $this->settings->update($validated);

        return redirect()
            ->route('superadmin.settings.index')
            ->with('success', 'Login security settings updated successfully.');
    }

    /**
     * Update Password Settings.
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'password_min_length' => [
                'required',
                'integer',
                'min:8',
                'max:64',
            ],

            'password_expiry_days' => [
                'required',
                'integer',
                'min:0',
                'max:365',
            ],

            'password_reuse_limit' => [
                'required',
                'integer',
                'min:0',
                'max:20',
            ],
        ]);

        $validated['password_require_uppercase'] =
            $request->boolean('password_require_uppercase');

        $validated['password_require_lowercase'] =
            $request->boolean('password_require_lowercase');

        $validated['password_require_number'] =
            $request->boolean('password_require_number');

        $validated['password_require_special'] =
            $request->boolean('password_require_special');

        $validated['force_password_change'] =
            $request->boolean('force_password_change');

        $this->settings->update($validated);

        return back()->with(
            'success',
            'Password settings updated successfully.'
        );
    }

    /**
     * Update Two-Factor Authentication Settings.
     */
    public function updateTwoFactor(Request $request)
    {
        $validated = $request->validate([
            'trusted_device_days' => [
                'required',
                'integer',
                'min:1',
                'max:365',
            ],
        ]);

        /*
         * Checkbox fields must explicitly become false
         * when they are unchecked in the form.
         */
        $validated['two_factor_enabled'] =
            $request->boolean('two_factor_enabled');

        $validated['two_factor_mandatory'] =
            $request->boolean('two_factor_mandatory');

        $validated['google_authenticator_enabled'] =
            $request->boolean('google_authenticator_enabled');

        $validated['otp_verification_enabled'] =
            $request->boolean('otp_verification_enabled');

        $validated['trusted_device_enabled'] =
            $request->boolean('trusted_device_enabled');

        /*
         * Mandatory 2FA cannot work when global 2FA is disabled.
         */
        if (
            $validated['two_factor_mandatory'] &&
            ! $validated['two_factor_enabled']
        ) {
            throw ValidationException::withMessages([
                'two_factor_mandatory' =>
                    'Mandatory 2FA cannot be enabled when 2FA is disabled.',
            ]);
        }

        /*
         * Mandatory 2FA requires Google Authenticator
         * and OTP verification.
         */
        if (
            $validated['two_factor_mandatory'] &&
            (
                ! $validated['google_authenticator_enabled'] ||
                ! $validated['otp_verification_enabled']
            )
        ) {
            throw ValidationException::withMessages([
                'google_authenticator_enabled' =>
                    'Google Authenticator and OTP Verification are required when Mandatory 2FA is enabled.',
            ]);
        }

        $this->settings->update($validated);

        return back()->with(
            'success',
            'Two-factor authentication settings updated successfully.'
        );
    }

    /**
     * Store an uploaded settings image and remove the previous image.
     */
    protected function storeSettingImage(
        Request $request,
        string $field,
        string $directory
    ): void {
        if (! $request->hasFile($field)) {
            return;
        }

        $oldPath = $this->settings->get($field);

        $newPath = $request->file($field)->storePublicly(
            $directory,
            'public'
        );

        $this->settings->update([
            $field => $newPath,
        ]);

        if ($oldPath && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }
    }
}
