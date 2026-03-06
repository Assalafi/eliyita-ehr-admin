<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SystemSetting extends Model
{
    protected $table = 'system_settings';

    protected $fillable = ['key', 'value', 'type', 'group', 'label'];

    /**
     * Get a setting value by key with optional default.
     */
    public static function get(string $key, $default = null): ?string
    {
        $settings = Cache::remember('system_settings', 60 * 60, function () {
            return static::pluck('value', 'key')->toArray();
        });

        return $settings[$key] ?? $default;
    }

    /**
     * Set a setting value by key.
     */
    public static function set(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('system_settings');
    }

    /**
     * Get all settings as key => value array.
     */
    public static function allCached(): array
    {
        return Cache::remember('system_settings', 60 * 60, function () {
            return static::pluck('value', 'key')->toArray();
        });
    }

    /**
     * Get all settings grouped by group.
     */
    public static function allGrouped()
    {
        return static::orderBy('group')->orderBy('id')->get()->groupBy('group');
    }

    /**
     * Clear settings cache.
     */
    public static function clearCache(): void
    {
        Cache::forget('system_settings');
    }
}
