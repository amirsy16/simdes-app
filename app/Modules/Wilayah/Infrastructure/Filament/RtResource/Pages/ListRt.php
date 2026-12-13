<?php

namespace App\Modules\Wilayah\Infrastructure\Filament\RtResource\Pages;

use App\Modules\Wilayah\Infrastructure\Filament\RtResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRt extends ListRecords
{
    protected static string $resource = RtResource::class;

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
