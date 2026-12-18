<?php

namespace App\Policies;

use App\Modules\Penduduk\Infrastructure\Model\Penduduk;
use App\Modules\Pengguna\Application\LihatLingkupAkun;
use App\Modules\Pengguna\Infrastructure\Model\Pengguna;
use Illuminate\Support\Facades\DB;

class PendudukPolicy
{
    /** Staf kelurahan hanya boleh menyentuh penduduk kelurahannya sendiri. */
    public function edit(Pengguna $pengguna, Penduduk $penduduk): bool
    {
        return $this->dalamLingkup($pengguna, $penduduk);
    }

    public function update(Pengguna $pengguna, Penduduk $penduduk): bool
    {
        return $this->dalamLingkup($pengguna, $penduduk);
    }

    private function dalamLingkup(Pengguna $pengguna, Penduduk $penduduk): bool
    {
        $kelurahanId = app(LihatLingkupAkun::class)->kelurahanId($pengguna->id);

        if ($kelurahanId === null) {
            return true;
        }

        // Kelurahan penduduk mengikuti RT-nya. Di luar modul (titik rangkaian)
        // boleh membaca tabel wilayah langsung.
        return DB::table('rt')
            ->join('rw', 'rw.id', '=', 'rt.rw_id')
            ->where('rt.id', $penduduk->rt_id)
            ->where('rw.kelurahan_id', $kelurahanId)
            ->exists();
    }
}
