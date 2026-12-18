<?php

namespace App\Modules\Wilayah\Domain;

use App\Modules\AntarmukaPublik;

/**
 * Rantai wilayah tempat seorang warga tinggal, mulai dari RT-nya. Nilai ini
 * kembali bersama use case LihatWilayahWarga, jadi bertanda antarmuka publik.
 */
#[AntarmukaPublik]
final class WilayahWarga
{
    public function __construct(
        public readonly int $rtId,
        public readonly string $namaRt,
        public readonly int $rwId,
        public readonly string $namaRw,
        public readonly int $kelurahanId,
        public readonly string $namaKelurahan,
    ) {}
}
