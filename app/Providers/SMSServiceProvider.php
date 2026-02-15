<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\SMS\SMSServiceInterface;
use App\Services\SMS\PlaceholderSMSService;

class SMSServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(SMSServiceInterface::class, function ($app) {
            // For now, use placeholder service
            // When ready for Africa's Talking, change to:
            // return new AfricasTalkingSMSService();
            return new PlaceholderSMSService();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}