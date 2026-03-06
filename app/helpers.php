<?php

use App\Models\SystemSetting;

if (!function_exists('setting')) {
    /**
     * Get a system setting value by key.
     */
    function setting(string $key, $default = null): ?string
    {
        return SystemSetting::get($key, $default);
    }
}
