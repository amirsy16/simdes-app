<?php

namespace App\Modules\ContohPengirim\Application;

use App\Modules\ContohPengirim\Domain\Sendiri;

class PemakaiSendiri
{
    public function __construct(private readonly Sendiri $sendiri) {}
}
