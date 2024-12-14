<?php

namespace App\Providers;

use App\Integrations\BoekuwzendingIntegration;
use App\Integrations\TransMissionIntegration;
use App\Integrations\WoocommerceIntegration;
use Illuminate\Support\ServiceProvider;

class IntegrationServiceProvider extends ServiceProvider
{
    protected $namespace = 'App\\Integrations';

    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind("woocommerce", function () {
            return new WoocommerceIntegration();
        });

        $this->app->bind("boekuwzending", function () {
            return new BoekuwzendingIntegration();
        });

        $this->app->bind("transmission", function () {
            return new TransMissionIntegration();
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