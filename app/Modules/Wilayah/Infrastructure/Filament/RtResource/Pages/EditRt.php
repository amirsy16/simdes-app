<?php

namespace App\Modules\Wilayah\Infrastructure\Filament\RtResource\Pages;

use App\Modules\Wilayah\Domain\Tahap;
use App\Modules\Wilayah\Infrastructure\Filament\AksiTautanPersetujuan;
use App\Modules\Wilayah\Infrastructure\Filament\KelolaWilayahSaja;
use App\Modules\Wilayah\Infrastructure\Filament\RtResource;
use Filament\Resources\Pages\EditRecord;

class EditRt extends EditRecord
{
    use KelolaWilayahSaja;

    protected static string $resource = RtResource::class;

    protected function getHeaderActions(): array
    {
        return AksiTautanPersetujuan::kelola(Tahap::Rt, fn (): int => (int) $this->getRecord()->getKey());
    }
}
