<?php

namespace App\Providers;

use App\Modules\Pengguna\Domain\Peran;
use App\Modules\Pengguna\Infrastructure\Model\IdentitasSitus;
use App\Modules\Pengguna\Infrastructure\Model\Pengguna;
use App\Modules\Pengguna\Infrastructure\Policy\IdentitasSitusPolicy;
use Illuminate\Support\Facades\Gate;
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

        Gate::policy(IdentitasSitus::class, IdentitasSitusPolicy::class);

        // Wilayah hanya dikelola admin kecamatan (spesifikasi §tabel kemampuan).
        Gate::define('kelola-wilayah', function ($pengguna): bool {
            return $pengguna instanceof Pengguna && $pengguna->peran === Peran::AdminKecamatan;
        });
    }
}
