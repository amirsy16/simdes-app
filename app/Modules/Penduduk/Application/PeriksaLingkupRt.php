<?php

namespace App\Modules\Penduduk\Application;

use App\Modules\Pengguna\Application\LihatLingkupAkun;
use App\Modules\Wilayah\Application\LihatWilayahWarga;

/**
 * Pemeriksaan lingkup untuk RT: alasan penolakan bila RT berada di luar
 * kelurahan akun. Dipakai aturan formulir dan pemeriksa baris impor, sehingga
 * pesan penolakan keduanya selalu sama.
 */
final class PeriksaLingkupRt
{
    public static function alasan(int $penggunaId, int $rtId): ?string
    {
        $kelurahanId = app(LihatLingkupAkun::class)->kelurahanId($penggunaId);

        if ($kelurahanId === null) {
            return null;
        }

        $wilayah = app(LihatWilayahWarga::class)->wargaDariRt($rtId);

        if ($wilayah === null || $wilayah->kelurahanId !== $kelurahanId) {
            return 'RT berada di luar kelurahan Anda.';
        }

        return null;
    }
}
