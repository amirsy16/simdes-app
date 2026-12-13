<?php

namespace App\Modules\Wilayah\Infrastructure\Filament\RtResource\Pages;

use App\Modules\Wilayah\Infrastructure\Filament\KelolaWilayahSaja;
use App\Modules\Wilayah\Infrastructure\Filament\RtResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRt extends ListRecords
{
    use KelolaWilayahSaja;

    protected static string $resource = RtResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
