<?php

namespace App\Providers;

use App\Services\MatchingService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(MatchingService::class, function ($app) {
            return new MatchingService();
        });

        $this->app->singleton(\App\Services\QRCodeService::class, function ($app) {
            return new \App\Services\QRCodeService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
