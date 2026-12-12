<?php

namespace App\Modules\ContohPengirim\Application;

use App\Modules\ContohPenerima\Domain\BendaInternal;

class PemakaiInternal
{
    public function ambil(): BendaInternal
    {
        return new BendaInternal();
    }
}
