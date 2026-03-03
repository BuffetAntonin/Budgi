<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        // On force le passage en HTTPS pour éviter les erreurs "Mixed Content"
        if (config('app.env') !== 'local') {
            URL::forceScheme('https');
        }
    }
}
