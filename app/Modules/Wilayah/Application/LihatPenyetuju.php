<?php

namespace App\Modules\Wilayah\Application;

use App\Modules\AntarmukaPublik;
use App\Modules\Wilayah\Domain\Penyetuju;
use App\Modules\Wilayah\Domain\Tahap;
use App\Modules\Wilayah\Infrastructure\Model\Kecamatan;
use App\Modules\Wilayah\Infrastructure\Model\Kelurahan;
use App\Modules\Wilayah\Infrastructure\Model\Rt;
use App\Modules\Wilayah\Infrastructure\Model\Rw;

/**
 * Use case publik modul Wilayah: menyebutkan penyetuju suatu tahap pada suatu
 * wilayah. $wilayahId adalah id simpul wilayah yang sesuai dengan tahapnya
 * (id RT untuk Tahap::Rt, id RW untuk Tahap::Rw, id kelurahan untuk
 * Tahap::Lurah, id kecamatan untuk Tahap::Camat).
 */
#[AntarmukaPublik]
final class LihatPenyetuju
{
    public function penyetujuTahap(Tahap $tahap, int $wilayahId): ?Penyetuju
    {
        [$model, $kolomNama, $kolomWa] = match ($tahap) {
            Tahap::Rt => [Rt::find($wilayahId), 'nama_ketua', 'nomor_wa_ketua'],
            Tahap::Rw => [Rw::find($wilayahId), 'nama_ketua', 'nomor_wa_ketua'],
            Tahap::Lurah => [Kelurahan::find($wilayahId), 'nama_lurah', 'nomor_wa_lurah'],
            Tahap::Camat => [Kecamatan::find($wilayahId), 'nama_camat', 'nomor_wa_camat'],
        };

        if ($model === null) {
            return null;
        }

        return new Penyetuju($model->{$kolomNama}, $model->{$kolomWa});
    }
}
