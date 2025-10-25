<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route; // <-- Pastikan 'use Route' ini ada

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        $this->routes(function () {
            // Ini adalah baris yang mengaktifkan 'routes/api.php'
            Route::middleware('api')
                ->prefix('api') // Ini yang memberi awalan /api
                ->group(base_path('routes/api.php'));

            // Ini untuk 'routes/web.php'
            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}
