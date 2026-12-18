<?php

namespace App\Modules\Pengguna\Application;

use App\Modules\AntarmukaPublik;
use App\Modules\Pengguna\Infrastructure\Model\Pengguna;

/**
 * Use case publik modul Pengguna: lingkup kelurahan sebuah akun panel.
 * Null berarti akun mengelola semua kelurahan (staf kecamatan dan admin
 * kecamatan); angka berarti akun dibatasi kelurahan itu (staf kelurahan).
 */
#[AntarmukaPublik]
final class LihatLingkupAkun
{
    public function kelurahanId(int $penggunaId): ?int
    {
        $kelurahanId = Pengguna::query()->whereKey($penggunaId)->value('kelurahan_id');

        return $kelurahanId === null ? null : (int) $kelurahanId;
    }
}
