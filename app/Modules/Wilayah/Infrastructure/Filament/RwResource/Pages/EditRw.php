<?php

namespace App\Modules\Wilayah\Infrastructure\Filament\RwResource\Pages;

use App\Modules\Wilayah\Domain\Tahap;
use App\Modules\Wilayah\Infrastructure\Filament\AksiTautanPersetujuan;
use App\Modules\Wilayah\Infrastructure\Filament\RwResource;
use Filament\Resources\Pages\EditRecord;

class EditRw extends EditRecord
{
    protected static string $resource = RwResource::class;

    public static function canAccess(array $parameters = []): bool
    {
        return (bool) auth()->user()?->can('kelola-wilayah');
    }

    protected function getHeaderActions(): array
    {
        return AksiTautanPersetujuan::kelola(Tahap::Rw, fn (): int => (int) $this->getRecord()->getKey());
    }
}
