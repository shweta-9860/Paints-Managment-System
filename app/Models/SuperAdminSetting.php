<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuperAdminSetting extends Model
{
    protected $table = 'super_admin_settings';

    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Get a setting value.
     */
    public static function getValue(string $key, $default = null)
    {
        $setting = static::where('key', $key)->first();

        return $setting ? $setting->value : $default;
    }

    /**
     * Save or update a setting.
     */
    public static function setValue(string $key, $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    /**
     * Save multiple settings.
     */
    public static function setMany(array $settings): void
    {
        foreach ($settings as $key => $value) {
            static::setValue($key, $value);
        }
    }

    /**
     * Get all settings as a key-value array.
     */
    public static function getAllSettings(): array
    {
        return static::pluck('value', 'key')->toArray();
    }
}
