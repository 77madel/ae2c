<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void {}

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        Schema::defaultStringLength(191);

        if (request()->isSecure()) {
            \URL::forceScheme('https');
        } else {
            \URL::forceScheme('http');
        }

        // Désactive les tentatives d'envoi d'email en dev
        if ($this->app->environment('local')) {
            $this->app->extend('mail.manager', function ($manager) {
                $manager->setDefaultDriver('array');

                return $manager;
            });
        }
    }
}
