<?php

namespace BlackpigCreatif\Griffe;

use Illuminate\Support\ServiceProvider;

class GriffeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/griffe.php', 'griffe');
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'griffe');
        $this->loadTranslationsFrom(__DIR__ . '/../resources/lang', 'griffe');

        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->publishes([
            __DIR__ . '/../config/griffe.php' => config_path('griffe.php'),
        ], 'griffe-config');

        $this->publishes([
            __DIR__ . '/../resources/views' => resource_path('views/vendor/griffe'),
        ], 'griffe-views');

        $this->publishes([
            __DIR__ . '/../resources/lang' => lang_path('vendor/griffe'),
        ], 'griffe-translations');
    }
}
