<?php

namespace App\Helpers;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingsHelper
{
    protected static $settings = null;
    protected static $loaded = false;

    /**
     * Get all settings
     */
    public static function all()
    {
        if (!self::$loaded) {
            self::$settings = Cache::remember('app_settings', 3600, function () {
                return Setting::pluck('value', 'key')->toArray();
            });
            self::$loaded = true;
        }
        
        return self::$settings;
    }

    /**
     * Get a setting value
     */
    public static function get($key, $default = null)
    {
        $settings = self::all();
        
        // Check if key exists in cached settings
        if (isset($settings[$key])) {
            $value = $settings[$key];
            
            // Handle boolean values
            if ($value === '1' || $value === '0') {
                return $value === '1';
            }
            
            // Handle JSON
            if (is_string($value) && in_array($value[0] ?? '', ['{', '['])) {
                $decoded = json_decode($value, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    return $decoded;
                }
            }
            
            return $value;
        }
        
        return $default;
    }

    /**
     * Set a setting value
     */
    public static function set($key, $value)
    {
        $setting = Setting::updateOrCreate(
            ['key' => $key],
            ['value' => is_bool($value) ? ($value ? '1' : '0') : $value]
        );
        
        // Clear cache
        Cache::forget('app_settings');
        self::$loaded = false;
        
        return $setting;
    }

    /**
     * Clear settings cache
     */
    public static function clearCache()
    {
        Cache::forget('app_settings');
        self::$loaded = false;
        self::$settings = null;
    }
}

/**
 * Global helper function
 */
if (!function_exists('setting')) {
    function setting($key = null, $default = null)
    {
        if (is_null($key)) {
            return app(SettingsHelper::class);
        }
        
        if (is_array($key)) {
            foreach ($key as $k => $v) {
                SettingsHelper::set($k, $v);
            }
            return true;
        }
        
        return SettingsHelper::get($key, $default);
    }
}