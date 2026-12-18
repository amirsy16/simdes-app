<?php

namespace App\Modules\Penduduk\Infrastructure\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nik', 'nama', 'tanggal_lahir', 'alamat', 'nomor_wa', 'rt_id'])]
class Penduduk extends Model
{
    protected $table = 'penduduk';

    /**
     * Atribut yang harus dikonversi tipe datanya.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }
}
