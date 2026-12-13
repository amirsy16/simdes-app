<?php

namespace App\Modules\Wilayah\Infrastructure\Filament\KelurahanResource\Pages;

use App\Modules\Wilayah\Infrastructure\Filament\KelurahanResource;
use Filament\Resources\Pages\ListRecords;

class ListKelurahan extends ListRecords
{
    protected static string $resource = KelurahanResource::class;

    public static function canAccess(array $parameters = []): bool
    {
        return (bool) auth()->user()?->can('kelola-wilayah');
    }

    protected function getHeaderActions(): array
    {
        // Tanpa tombol buat: jumlah kelurahan mengikuti data kecamatan.
        return [];
    }
}
