<?php

namespace App\Modules\ContohPengirim\Application;

use App\Modules\ContohPenerima\Application\LayananPublik;
use App\Modules\ContohPenerima\Infrastructure\Model as ModelPenerima;

/**
 * @see \App\Modules\ContohPenerima\Domain\BendaInternal
 * @see \App\Modules\ContohPenerima\Application\LayananPublik
 */
class PemakaiDoc
{
    /** @var ModelPenerima\BarangInternal */
    private object $barang;

    public function __construct(private readonly LayananPublik $layanan)
    {
        $this->barang = new LayananPublik();
    }
}
