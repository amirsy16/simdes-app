<?php

namespace App\Modules\Wilayah\Infrastructure\Filament\RwResource\Pages;

use App\Modules\Wilayah\Infrastructure\Filament\KelolaWilayahSaja;
use App\Modules\Wilayah\Infrastructure\Filament\RwResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRw extends CreateRecord
{
    use KelolaWilayahSaja;

    protected static string $resource = RwResource::class;
}
