<?php

namespace App\Providers;

use App\Models\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Auth::macro('app', function (): ?App {
            return app()->bound('auth.app') ? app('auth.app') : null;
        });

        Auth::macro('setApp', function ($app) {
            app()->instance('auth.app', $app);
        });
    }
}
