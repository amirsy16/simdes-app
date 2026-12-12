<?php

namespace App\Modules\ContohPengirim\Application;

use App\Modules\ContohPenerima\Domain as DomainPenerima;
use App\Modules\ContohPenerima\Domain\BendaInternal as Benda;
use App\Modules\ContohPenerima\Infrastructure\{Model\BarangInternal};

class PemakaiBentukLain
{
    public function daftar(): array
    {
        return [
            Benda::class,
            \App\Modules\ContohPenerima\Domain\BendaInternal::class,
            DomainPenerima\BendaInternal::class,
            BarangInternal::class,
        ];
    }
}
