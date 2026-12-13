<?php

namespace App\Modules\Wilayah\Infrastructure\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['tahap', 'wilayah_id', 'token_hash', 'dicabut_pada'])]
class TautanPersetujuan extends Model
{
    protected $table = 'tautan_persetujuan';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'dicabut_pada' => 'datetime',
        ];
    }
}
