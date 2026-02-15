<?php
// app/Providers/SettingsServiceProvider.php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;

class SettingsServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton('settings', function ($app) {
            return Cache::remember('app_settings', 3600, function () {
                return Setting::all()->pluck('value', 'key')->toArray();
            });
        });
    }

    public function boot()
    {
        if (!app()->runningInConsole() && !app()->runningUnitTests()) {
            $settings = app('settings');
            
            // Set mail configuration
            if (isset($settings['mail_host'])) {
                Config::set('mail.default', 'smtp');
                Config::set('mail.mailers.smtp.host', $settings['mail_host'] ?? env('MAIL_HOST', 'smtp.mailtrap.io'));
                Config::set('mail.mailers.smtp.port', $settings['mail_port'] ?? env('MAIL_PORT', 2525));
                Config::set('mail.mailers.smtp.username', $settings['mail_username'] ?? env('MAIL_USERNAME'));
                Config::set('mail.mailers.smtp.password', $settings['mail_password'] ?? env('MAIL_PASSWORD'));
                Config::set('mail.mailers.smtp.encryption', $settings['mail_encryption'] ?? env('MAIL_ENCRYPTION', 'tls'));
                Config::set('mail.from.address', $settings['mail_from_address'] ?? env('MAIL_FROM_ADDRESS', 'hello@example.com'));
                Config::set('mail.from.name', $settings['mail_from_name'] ?? env('MAIL_FROM_NAME', 'Example'));
            }
            
            // Set app name
            if (isset($settings['organization_name'])) {
                Config::set('app.name', $settings['organization_name']);
            }
            
            // Set timezone
            if (isset($settings['timezone'])) {
                Config::set('app.timezone', $settings['timezone']);
                date_default_timezone_set($settings['timezone']);
            }
        }
    }
}