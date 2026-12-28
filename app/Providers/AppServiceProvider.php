<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $host = request()->getHost();
        if (str_contains($host, 'ngrok') || str_contains($host, 'trycloudflare')) {
            URL::forceScheme('https');
        }
    }
}
