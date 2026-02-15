<?php

// app/Helpers/Settings.php

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

if (!function_exists('setting')) {
    /**
     * Get/set settings value
     *
     * @param string|array|null $key
     * @param mixed|null $default
     * @return mixed
     */
    function setting($key = null, $default = null)
    {
        $settings = Cache::remember('app_settings', 3600, function () {
            return Setting::all()->pluck('value', 'key')->toArray();
        });

        // Return all settings if no key
        if (is_null($key)) {
            return $settings;
        }

        // Bulk set
        if (is_array($key)) {
            foreach ($key as $k => $v) {
                Setting::updateOrCreate(
                    ['key' => $k],
                    ['value' => $v]
                );
            }
            Cache::forget('app_settings');
            return true;
        }

        // Get single value
        return $settings[$key] ?? $default;
    }
}

if (!function_exists('setting_group')) {
    /**
     * Get settings by group
     *
     * @param string $group
     * @return array
     */
    function setting_group($group)
    {
        return Cache::remember("settings_group_{$group}", 3600, function () use ($group) {
            return Setting::where('group', $group)
                ->get()
                ->pluck('value', 'key')
                ->toArray();
        });
    }
}

if (!function_exists('setting_clear_cache')) {
    /**
     * Clear settings cache
     *
     * @return void
     */
    function setting_clear_cache()
    {
        Cache::forget('app_settings');
        
        // Clear all group caches
        $groups = Setting::distinct('group')->pluck('group');
        foreach ($groups as $group) {
            Cache::forget("settings_group_{$group}");
        }
    }
}