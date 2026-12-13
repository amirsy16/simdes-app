<?php

namespace App\Modules\Pengguna\Application;

use App\Modules\AntarmukaPublik;
use App\Modules\Pengguna\Domain\IdentitasSitus;
use App\Modules\Pengguna\Infrastructure\Model\IdentitasSitus as ModelIdentitasSitus;
use Illuminate\Support\Facades\Storage;

/**
 * Use case publik modul Pengguna: membaca identitas situs untuk modul lain,
 * misalnya beranda warga di modul Permohonan.
 */
#[AntarmukaPublik]
final class LihatIdentitasSitus
{
    /** Nama yang dipakai sebelum admin mengatur identitas situs. */
    public const NAMA_BAKU = 'DigiSurat';

    public function ambil(): IdentitasSitus
    {
        // Baris kosong pada tabel tetap mengembalikan identitas baku, sehingga
        // pemanggil (beranda warga, panel) tidak perlu menangani null.
        $model = ModelIdentitasSitus::query()->firstOrNew([], ['nama_situs' => self::NAMA_BAKU]);

        return new IdentitasSitus($model->nama_situs, $model->logo);
    }

    /** Alamat logo yang bisa dipakai langsung di HTML; null bila belum ada. */
    public function urlLogo(IdentitasSitus $identitas): ?string
    {
        return $identitas->logo === null ? null : Storage::disk('public')->url($identitas->logo);
    }
}
