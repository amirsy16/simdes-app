<?php

namespace App\Support;

use App\Modules\ContohPenerima\Domain\BendaInternal;

class PemakaiLuar
{
    public function __construct(private readonly BendaInternal $benda) {}
}
