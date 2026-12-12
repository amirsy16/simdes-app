<?php

namespace App\Modules\ContohPengirim\Application;

use App\Modules\ContohPenerima\Application\LayananPublik;

class PemakaiPublik
{
    public function __construct(private readonly LayananPublik $layanan) {}
}
