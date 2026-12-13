<?php

namespace App\Modules\Pengguna\Infrastructure\Policy;

use App\Modules\Pengguna\Domain\Peran;
use App\Modules\Pengguna\Infrastructure\Model\IdentitasSitus;
use App\Modules\Pengguna\Infrastructure\Model\Pengguna;

class IdentitasSitusPolicy
{
    /** Hanya admin kecamatan yang mengatur identitas situs. */
    public function updateAny(Pengguna $pengguna): bool
    {
        return $pengguna->peran === Peran::AdminKecamatan;
    }

    public function update(Pengguna $pengguna, IdentitasSitus $identitas): bool
    {
        return $this->updateAny($pengguna);
    }
}
