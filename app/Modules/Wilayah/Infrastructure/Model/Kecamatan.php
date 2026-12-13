<?php

namespace App\Modules\Wilayah\Infrastructure\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nama', 'nama_camat', 'nomor_wa_camat'])]
class Kecamatan extends Model
{
    protected $table = 'kecamatan';
}
