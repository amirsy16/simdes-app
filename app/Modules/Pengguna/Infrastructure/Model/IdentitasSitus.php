<?php

namespace App\Modules\Pengguna\Infrastructure\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nama_situs', 'logo'])]
class IdentitasSitus extends Model
{
    protected $table = 'identitas_situs';
}
