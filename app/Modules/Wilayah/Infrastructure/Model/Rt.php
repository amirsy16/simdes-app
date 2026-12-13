<?php

namespace App\Modules\Wilayah\Infrastructure\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['rw_id', 'nama', 'nama_ketua', 'nomor_wa_ketua'])]
class Rt extends Model
{
    protected $table = 'rt';

    public function rw(): BelongsTo
    {
        return $this->belongsTo(Rw::class, 'rw_id');
    }
}
