<?php

namespace App\Modules\Wilayah\Infrastructure\Filament\KelurahanResource\Pages;

use App\Modules\Wilayah\Infrastructure\Filament\KelolaWilayahSaja;
use App\Modules\Wilayah\Infrastructure\Filament\KelurahanResource;
use Filament\Resources\Pages\ListRecords;

class ListKelurahan extends ListRecords
{
    use KelolaWilayahSaja;

    protected static string $resource = KelurahanResource::class;

    protected function getHeaderActions(): array
    {
        // Tanpa tombol buat: jumlah kelurahan mengikuti data kecamatan.
        return [];
    }
}
