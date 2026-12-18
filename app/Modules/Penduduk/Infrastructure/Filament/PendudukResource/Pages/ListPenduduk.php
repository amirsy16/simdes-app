<?php

namespace App\Modules\Penduduk\Infrastructure\Filament\PendudukResource\Pages;

use App\Modules\Penduduk\Infrastructure\Filament\PendudukResource;
use App\Modules\Penduduk\Infrastructure\Imports\PendudukImporter;
use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ListRecords;

class ListPenduduk extends ListRecords
{
    protected static string $resource = PendudukResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ImportAction::make()
                ->importer(PendudukImporter::class),
            CreateAction::make(),
        ];
    }
}
