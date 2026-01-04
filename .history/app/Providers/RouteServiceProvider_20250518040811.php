<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Memuat route API
        Route::middleware('api')
            ->prefix('api')
            ->group(base_path('routes/api.php'));

        // Memuat route Web
        Route::middleware('web')
            ->group(base_path('routes/web.php'));
    }
}
