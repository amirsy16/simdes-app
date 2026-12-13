<?php

namespace App\Modules\Wilayah\Domain;

use App\Modules\AntarmukaPublik;

/**
 * Tahap persetujuan mengikuti rantai wilayah: ketua RT, ketua RW, lurah,
 * dan camat. Kosa kata ini milik modul Wilayah dan dipakai modul lain
 * untuk menanyakan penyetuju suatu tahap.
 */
#[AntarmukaPublik]
enum Tahap: string
{
    case Rt = 'rt';
    case Rw = 'rw';
    case Lurah = 'lurah';
    case Camat = 'camat';
}
