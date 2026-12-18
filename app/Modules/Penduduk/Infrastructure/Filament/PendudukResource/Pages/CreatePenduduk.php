<?php

namespace App\Modules\Penduduk\Infrastructure\Filament\PendudukResource\Pages;

use App\Modules\Penduduk\Infrastructure\Filament\PendudukResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePenduduk extends CreateRecord
{
    protected static string $resource = PendudukResource::class;
}
