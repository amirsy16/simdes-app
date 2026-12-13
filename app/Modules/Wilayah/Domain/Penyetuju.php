<?php

namespace App\Modules\Wilayah\Domain;

use App\Modules\AntarmukaPublik;

/**
 * Orang penyetuju suatu wilayah (ketua RT, ketua RW, lurah, atau camat).
 * Nama dan nomor WhatsApp bisa belum diisi admin.
 */
#[AntarmukaPublik]
final class Penyetuju
{
    public function __construct(
        public readonly ?string $nama,
        public readonly ?string $nomorWa,
    ) {}
}
