<?php

namespace App\Modules\Wilayah\Infrastructure\Filament\RwResource\Pages;

use App\Modules\Wilayah\Infrastructure\Filament\RwResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRw extends CreateRecord
{
    protected static string $resource = RwResource::class;

    public static function canAccess(array $parameters = []): bool
    {
        return (bool) auth()->user()?->can('kelola-wilayah');
    }
}
