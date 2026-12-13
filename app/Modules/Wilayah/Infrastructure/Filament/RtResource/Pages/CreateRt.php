<?php

namespace App\Modules\Wilayah\Infrastructure\Filament\RtResource\Pages;

use App\Modules\Wilayah\Infrastructure\Filament\KelolaWilayahSaja;
use App\Modules\Wilayah\Infrastructure\Filament\RtResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRt extends CreateRecord
{
    use KelolaWilayahSaja;

    protected static string $resource = RtResource::class;
}
