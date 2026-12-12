<?php

namespace App\Modules\Pengguna\Domain;

enum Peran: string
{
    case AdminKecamatan = 'admin_kecamatan';
    case StafKecamatan = 'staf_kecamatan';
    case StafKelurahan = 'staf_kelurahan';
}
