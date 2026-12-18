<?php

namespace App\Modules\Wilayah\Application;

use App\Modules\AntarmukaPublik;
use App\Modules\Wilayah\Infrastructure\Model\Kelurahan;
use App\Modules\Wilayah\Infrastructure\Model\Rt;
use App\Modules\Wilayah\Infrastructure\Model\Rw;

/**
 * Use case publik modul Wilayah: daftar simpul wilayah bertingkat untuk
 * pilihan pada formulir modul lain.
 *
 * @return array<int, array{id: int, nama: string}>
 */
#[AntarmukaPublik]
final class DaftarWilayah
{
    /** @return array<int, array{id: int, nama: string}> */
    public function kelurahan(): array
    {
        return Kelurahan::query()->orderBy('nama')->get(['id', 'nama'])
            ->map(fn ($kelurahan) => ['id' => $kelurahan->id, 'nama' => $kelurahan->nama])
            ->all();
    }

    /** @return array<int, array{id: int, nama: string}> */
    public function rwDiKelurahan(int $kelurahanId): array
    {
        return Rw::query()
            ->where('kelurahan_id', $kelurahanId)
            ->orderBy('nama')
            ->get(['id', 'nama'])
            ->map(fn ($rw) => ['id' => $rw->id, 'nama' => $rw->nama])
            ->all();
    }

    /** @return array<int, array{id: int, nama: string}> */
    public function rtDiRw(int $rwId): array
    {
        return Rt::query()
            ->where('rw_id', $rwId)
            ->orderBy('nama')
            ->get(['id', 'nama'])
            ->map(fn ($rt) => ['id' => $rt->id, 'nama' => $rt->nama])
            ->all();
    }
}
