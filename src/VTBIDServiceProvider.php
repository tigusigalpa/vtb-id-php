<?php

namespace Tigusigalpa\VTBID;

use Illuminate\Support\ServiceProvider;

class VTBIDServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/vtbid.php',
            'vtbid'
        );

        $this->app->singleton(VTBIDClient::class, function ($app) {
            return new VTBIDClient(config('vtbid'));
        });

        $this->app->alias(VTBIDClient::class, 'vtbid');
    }

    public function boot()
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/vtbid.php' => config_path('vtbid.php'),
            ], 'vtbid-config');
        }

        if (config('vtbid.routes.enabled', true)) {
            $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        }
    }
}
