<?php

namespace App\Services;

use App\Models\SuperAdminSetting;
use Illuminate\Support\Facades\Cache;

class SuperAdminSettingsService
{
    /**
     * Cache key for Super Admin settings.
     */
    protected string $cacheKey = 'super_admin_settings';

    /**
     * Default settings for all four sections.
     */
    protected array $defaults = [

        // General Settings
        'platform_name' => 'ZapPaintPro',
        'company_name' => 'ZapPaintPro',
        'platform_logo' => null,
        'platform_favicon' => null,
        'contact_email' => null,
        'contact_phone' => null,
        'company_address' => null,
        'website_url' => null,
        'default_language' => 'en',
        'default_currency' => 'INR',
        'timezone' => 'Asia/Kolkata',
        'date_format' => 'd-m-Y',
        'time_format' => 'h:i A',

        // Login Attempts
'login_attempt_limit_enabled' => true,
'max_login_attempts' => 3,
'lockout_duration_seconds' => 60,
'failed_login_tracking_enabled' => true,
'login_attempt_reset_minutes' => 1,

        // Password Settings
        'password_min_length' => 8,
        'password_require_uppercase' => true,
        'password_require_lowercase' => true,
        'password_require_number' => true,
        'password_require_special' => true,
        'password_expiry_days' => 0,
        'password_reuse_limit' => 3,
        'force_password_change' => false,

        // Two-Factor Authentication Settings
        'two_factor_enabled' => true,
        'two_factor_mandatory' => false,
        'google_authenticator_enabled' => true,
        'otp_verification_enabled' => true,
        'trusted_device_enabled' => false,
        'trusted_device_days' => 30,
    ];

    /**
     * Get all settings with default values.
     */
    public function all(): array
    {
        $savedSettings = Cache::remember(
            $this->cacheKey,
            now()->addHours(12),
            fn () => SuperAdminSetting::getAllSettings()
        );

        return array_merge($this->defaults, $savedSettings);
    }

    /**
     * Get a single setting.
     */
    public function get(string $key, $default = null)
    {
        $settings = $this->all();

        if (array_key_exists($key, $settings)) {
            return $settings[$key];
        }

        return $default;
    }

    /**
     * Get a boolean setting.
     */
    public function boolean(string $key, bool $default = false): bool
    {
        $value = $this->get($key, $default);

        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Get an integer setting.
     */
    public function integer(string $key, int $default = 0): int
    {
        return (int) $this->get($key, $default);
    }

    /**
     * Save multiple settings.
     */
    public function update(array $settings): void
    {
        foreach ($settings as $key => $value) {
            if (! array_key_exists($key, $this->defaults)) {
                continue;
            }

            SuperAdminSetting::setValue($key, $value);
        }

        $this->clearCache();
    }

    /**
     * Clear cached settings.
     */
    public function clearCache(): void
    {
        Cache::forget($this->cacheKey);
    }

    /**
     * Get default settings.
     */
    public function defaults(): array
    {
        return $this->defaults;
    }
}
