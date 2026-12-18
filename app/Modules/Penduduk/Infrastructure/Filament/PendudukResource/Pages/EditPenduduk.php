<?php

namespace App\Modules\Penduduk\Infrastructure\Filament\PendudukResource\Pages;

use App\Modules\Penduduk\Infrastructure\Filament\PendudukResource;
use App\Modules\Penduduk\Infrastructure\Model\Penduduk;
use App\Modules\Wilayah\Application\LihatWilayahWarga;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditPenduduk extends EditRecord
{
    protected static string $resource = PendudukResource::class;

    protected function resolveRecord(int|string $key): Model
    {
        // Kunci dicari pada tabel penduduk saja: kueri daftar tergabung dengan
        // tabel wilayah sehingga kuncinya ambigu. Hak aksesnya dijaga policy
        // PendudukPolicy setelah rekaman ditemukan.
        return Penduduk::query()->whereKey($key)->firstOrFail();
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Kelurahan dan RW warga diturunkan dari RT-nya untuk pilihan form.
        $wilayah = app(LihatWilayahWarga::class)->wargaDariRt((int) $data['rt_id']);

        $data['kelurahan_id'] = $wilayah?->kelurahanId;
        $data['rw_id'] = $wilayah?->rwId;

        return $data;
    }
}
