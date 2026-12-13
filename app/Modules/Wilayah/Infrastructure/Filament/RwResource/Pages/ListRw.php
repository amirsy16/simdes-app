<?php

namespace App\Modules\Wilayah\Infrastructure\Filament\RwResource\Pages;

use App\Modules\Wilayah\Infrastructure\Filament\KelolaWilayahSaja;
use App\Modules\Wilayah\Infrastructure\Filament\RwResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRw extends ListRecords
{
    use KelolaWilayahSaja;

    protected static string $resource = RwResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
