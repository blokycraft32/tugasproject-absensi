<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL; // Wajib ada

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Paksa HTTPS menyala agar Ngrok tidak error
        URL::forceScheme('https');
    }
} // <-- Kurung kurawal penutup class yang tadi hilang