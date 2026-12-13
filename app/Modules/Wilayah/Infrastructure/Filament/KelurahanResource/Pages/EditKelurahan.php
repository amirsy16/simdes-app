<?php

namespace App\Modules\Wilayah\Infrastructure\Filament\KelurahanResource\Pages;

use App\Modules\Wilayah\Domain\Tahap;
use App\Modules\Wilayah\Infrastructure\Filament\AksiTautanPersetujuan;
use App\Modules\Wilayah\Infrastructure\Filament\KelurahanResource;
use Filament\Resources\Pages\EditRecord;

class EditKelurahan extends EditRecord
{
    protected static string $resource = KelurahanResource::class;

    public static function canAccess(array $parameters = []): bool
    {
        return (bool) auth()->user()?->can('kelola-wilayah');
    }

    protected function getHeaderActions(): array
    {
        return AksiTautanPersetujuan::kelola(Tahap::Lurah, fn (): int => (int) $this->getRecord()->getKey());
    }
}
