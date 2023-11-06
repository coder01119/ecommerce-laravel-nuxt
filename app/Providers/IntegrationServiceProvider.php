<?php

namespace App\Providers;

use App\Integrations\WoocommerceIntegration;
use Illuminate\Support\ServiceProvider;

class IntegrationServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind("woocommerce", function () {
            return new WoocommerceIntegration();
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