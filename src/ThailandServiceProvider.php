<?php

namespace Baleethai\ThailandPlugin;

use Baleethai\ThailandPlugin\Console\Commands\SeedThailandLocationsCommand;
use Illuminate\Support\ServiceProvider;

class ThailandServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/thailand-plugin.php',
            'thailand-plugin',
        );
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        $this->loadJsonTranslationsFrom(__DIR__.'/../resources/lang');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/thailand-plugin.php' => config_path('thailand-plugin.php'),
            ], 'thailand-plugin-config');

            $this->publishes([
                __DIR__.'/../database/migrations' => database_path('migrations'),
            ], 'thailand-plugin-migrations');

            $this->publishes([
                __DIR__.'/../resources/lang' => lang_path('vendor/thailand-plugin'),
            ], 'thailand-plugin-translations');

            $this->commands([
                SeedThailandLocationsCommand::class,
            ]);
        }
    }
}
