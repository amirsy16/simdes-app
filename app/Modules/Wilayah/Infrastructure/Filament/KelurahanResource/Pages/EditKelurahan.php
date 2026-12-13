<?php

namespace App\Modules\Wilayah\Infrastructure\Filament\KelurahanResource\Pages;

use App\Modules\Wilayah\Domain\Tahap;
use App\Modules\Wilayah\Infrastructure\Filament\AksiTautanPersetujuan;
use App\Modules\Wilayah\Infrastructure\Filament\KelolaWilayahSaja;
use App\Modules\Wilayah\Infrastructure\Filament\KelurahanResource;
use Filament\Resources\Pages\EditRecord;

class EditKelurahan extends EditRecord
{
    use KelolaWilayahSaja;

    protected static string $resource = KelurahanResource::class;

    protected function getHeaderActions(): array
    {
        return AksiTautanPersetujuan::kelola(Tahap::Lurah, fn (): int => (int) $this->getRecord()->getKey());
    }
}
