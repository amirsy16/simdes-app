<?php

namespace App\Modules\Wilayah\Application;

use App\Modules\AntarmukaPublik;
use App\Modules\Wilayah\Domain\WilayahWarga;
use App\Modules\Wilayah\Infrastructure\Model\Kelurahan;
use App\Modules\Wilayah\Infrastructure\Model\Rt;
use App\Modules\Wilayah\Infrastructure\Model\Rw;

/**
 * Use case publik modul Wilayah: menemukan rantai wilayah (RT, RW, kelurahan)
 * tempat seorang warga tinggal, ditentukan dari RT data kependudukannya.
 */
#[AntarmukaPublik]
final class LihatWilayahWarga
{
    public function wargaDariRt(int $rtId): ?WilayahWarga
    {
        $rt = Rt::query()->whereKey($rtId)->first();

        if ($rt === null) {
            return null;
        }

        $rw = Rw::query()->whereKey($rt->rw_id)->first();

        if ($rw === null) {
            return null;
        }

        $kelurahan = Kelurahan::query()->whereKey($rw->kelurahan_id)->first();

        if ($kelurahan === null) {
            return null;
        }

        return new WilayahWarga(
            rtId: $rt->id,
            namaRt: $rt->nama,
            rwId: $rw->id,
            namaRw: $rw->nama,
            kelurahanId: $kelurahan->id,
            namaKelurahan: $kelurahan->nama,
        );
    }
}
