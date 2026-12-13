<?php

namespace App\Modules\Wilayah\Infrastructure\Filament;

/**
 * Semua halaman dan sumber daya panel wilayah hanya untuk admin kecamatan
 * (spesifikasi §tabel kemampuan). Pintu kelolanya didefinisikan di
 * AppServiceProvider.
 */
trait KelolaWilayahSaja
{
    public static function canAccess(array $parameters = []): bool
    {
        return (bool) auth()->user()?->can('kelola-wilayah');
    }
}
