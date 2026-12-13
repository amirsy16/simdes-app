<?php

namespace App\Modules\Pengguna\Domain;

use App\Modules\AntarmukaPublik;

/**
 * Nama dan logo situs yang tampil di panel petugas maupun halaman warga.
 * Entitas ini kembali bersama use case LihatIdentitasSitus, jadi bertanda
 * antarmuka publik.
 */
#[AntarmukaPublik]
final class IdentitasSitus
{
    public function __construct(
        public readonly string $namaSitus,
        public readonly ?string $logo,
    ) {}
}
