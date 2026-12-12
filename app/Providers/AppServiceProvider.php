<?php

namespace App\Providers;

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
        // Migrasi tiap modul ditaruh di dalam modulnya (Infrastructure/Database/
        // Migrations) dan didaftarkan di sini dengan pemindaian, sehingga modul
        // baru tidak perlu menyunting pendaftaran apa pun.
        $this->loadMigrationsFrom(glob(app_path('Modules/*/Infrastructure/Database/Migrations'), GLOB_ONLYDIR) ?: []);
    }
}
