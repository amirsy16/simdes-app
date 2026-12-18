<?php

namespace App\Modules\Penduduk\Application;

use App\Modules\AntarmukaPublik;
use App\Modules\Penduduk\Domain\Warga;
use App\Modules\Penduduk\Infrastructure\Model\Penduduk;

/**
 * Use case publik modul Penduduk: mencari warga oleh NIK dan tanggal lahir.
 * NIK yang tidak dikenal dan tanggal lahir yang salah sama-sama kembali null,
 * sehingga pemanggil (wizard warga) menampilkan satu pesan yang sama dan
 * tidak bisa membedakan keduanya.
 *
 * @param  string  $tanggalLahir  format Y-m-d
 */
#[AntarmukaPublik]
final class CariPenduduk
{
    public function cari(string $nik, string $tanggalLahir): ?Warga
    {
        $penduduk = Penduduk::query()
            ->where('nik', $nik)
            ->whereDate('tanggal_lahir', $tanggalLahir)
            ->first();

        if ($penduduk === null) {
            return null;
        }

        return new Warga(nik: $penduduk->nik, nama: $penduduk->nama, rtId: $penduduk->rt_id);
    }
}
