<?php

namespace App\Providers;

use App\Services\Coz\Contracts\CozClientInterface;
use App\Services\Coz\CozClient;
use Illuminate\Contracts\Support\DeferrableProvider;
use Illuminate\Support\ServiceProvider;

class CozServiceProvider extends ServiceProvider implements DeferrableProvider
{
    public function register(): void
    {
        // Merge our config (in case it's cached)
        $this->mergeConfigFrom(base_path('config/coz.php'), 'coz');

        $this->app->singleton(CozClientInterface::class, function ($app) {
            $config = $app['config']->get('coz', []);
            return CozClient::fromConfig($config);
        });
    }

    public function boot(): void
    {
        // Intentionally not publishing broadly; config is available at config/coz.php
    }

    public function provides(): array
    {
        return [CozClientInterface::class];
    }
}
