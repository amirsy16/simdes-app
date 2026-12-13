<?php

namespace App\Modules\Wilayah\Infrastructure\Filament\RtResource\Pages;

use App\Modules\Wilayah\Infrastructure\Filament\RtResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRt extends CreateRecord
{
    protected static string $resource = RtResource::class;

    public static function canAccess(array $parameters = []): bool
    {
        return (bool) auth()->user()?->can('kelola-wilayah');
    }
}
