<?php


namespace LaravelArrayValidation\Providers;

use Illuminate\Support\ServiceProvider as BaseServiceProvider;


class ServiceProvider extends BaseServiceProvider
{

    /**
     * Register any application services.
     */
    public function register(): void
    {

    }


    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__ . '/../../lang', 'array-validation');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../../lang' => $this->app->langPath('vendor/array-validation'),
            ], 'array-validation');
        }
    }
}