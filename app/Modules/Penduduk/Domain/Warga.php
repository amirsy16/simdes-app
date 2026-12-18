<?php

namespace App\Modules\Penduduk\Domain;

use App\Modules\AntarmukaPublik;

/**
 * Warga dikenali lewat data kependudukan. Nilai ini kembali bersama use case
 * CariPenduduk, jadi bertanda antarmuka publik. rtId menunjuk simpul RT milik
 * modul Wilayah untuk menanyakan rantai wilayahnya.
 */
#[AntarmukaPublik]
final class Warga
{
    public function __construct(
        public readonly string $nik,
        public readonly string $nama,
        public readonly int $rtId,
    ) {}
}
