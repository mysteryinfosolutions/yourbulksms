<?php

namespace MysteryInfo\YourBulkSms\Laravel;

use Illuminate\Support\ServiceProvider;
use MysteryInfo\YourBulkSms\YourBulkSmsClient;

class YourBulkSmsServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/yourbulksms.php', 'yourbulksms'
        );

        $this->app->singleton(YourBulkSmsClient::class, function ($app) {
            return new YourBulkSmsClient($app['config']['yourbulksms']);
        });

        $this->app->alias(YourBulkSmsClient::class, 'yourbulksms');
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../../config/yourbulksms.php' => config_path('yourbulksms.php'),
            ], 'yourbulksms-config');
        }
    }
}
