<?php

namespace App\Modules\Wilayah\Infrastructure\Filament\RwResource\Pages;

use App\Modules\Wilayah\Infrastructure\Filament\RwResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRw extends ListRecords
{
    protected static string $resource = RwResource::class;

    public static function canAccess(array $parameters = []): bool
    {
        return (bool) auth()->user()?->can('kelola-wilayah');
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
