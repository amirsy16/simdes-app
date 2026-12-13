<?php

namespace App\Modules\Wilayah\Infrastructure\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['kecamatan_id', 'nama', 'nama_lurah', 'nomor_wa_lurah'])]
class Kelurahan extends Model
{
    protected $table = 'kelurahan';
}
