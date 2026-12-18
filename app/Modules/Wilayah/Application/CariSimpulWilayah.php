<?php

namespace App\Modules\Wilayah\Application;

use App\Modules\AntarmukaPublik;
use App\Modules\Wilayah\Infrastructure\Model\Rt;

/**
 * Use case publik modul Wilayah: mencari id simpul RT dari nama kelurahan,
 * RW, dan RT — misalnya untuk menerjemahkan baris berkas impor penduduk.
 * Pencocokan mengikuti kebiasaan MySQL: tak peka huruf besar-kecil.
 */
#[AntarmukaPublik]
final class CariSimpulWilayah
{
    public function cari(string $namaKelurahan, string $namaRw, string $namaRt): ?int
    {
        return Rt::query()
            ->whereHas('rw.kelurahan', fn ($kelurahan) => $kelurahan->where('nama', trim($namaKelurahan)))
            ->whereHas('rw', fn ($rw) => $rw->where('nama', trim($namaRw)))
            ->where('nama', trim($namaRt))
            ->value('id');
    }
}
