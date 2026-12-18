<?php

namespace App\Modules\Penduduk\Infrastructure\Imports;

use App\Modules\Penduduk\Infrastructure\Model\Penduduk;
use App\Modules\Pengguna\Application\LihatLingkupAkun;
use App\Modules\Wilayah\Application\CariSimpulWilayah;
use App\Modules\Wilayah\Application\LihatWilayahWarga;
use Filament\Actions\Imports\Exceptions\RowImportFailedException;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Database\Eloquent\Model;

class PendudukImporter extends Importer
{
    protected ?int $rtId = null;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('nik')
                ->rules(['required', 'digits:16']),
            ImportColumn::make('nama')
                ->rules(['required']),
            ImportColumn::make('tanggal_lahir')
                ->rules(['required', 'date']),
            ImportColumn::make('alamat'),
            ImportColumn::make('nomor_wa'),
            // Kolom nama wilayah hanya untuk menerjemahkan RT; tidak mengisi
            // rekaman langsung.
            ImportColumn::make('kelurahan')
                ->rules(['required'])
                ->fillRecordUsing(fn () => null),
            ImportColumn::make('rw')
                ->rules(['required'])
                ->fillRecordUsing(fn () => null),
            ImportColumn::make('rt')
                ->rules(['required'])
                ->fillRecordUsing(fn () => null),
        ];
    }

    /**
     * NIK yang sudah ada memperbarui data lama, sehingga mengimpor ulang aman.
     * Wilayah baris diterjemahkan dari nama kelurahan, RW, dan RT.
     */
    public function resolveRecord(): ?Model
    {
        $rtId = app(CariSimpulWilayah::class)->cari(
            (string) $this->data['kelurahan'],
            (string) $this->data['rw'],
            (string) $this->data['rt'],
        );

        if ($rtId === null) {
            throw new RowImportFailedException('Wilayah tidak dikenal: nama kelurahan, RW, atau RT tidak cocok.');
        }

        // Staf kelurahan hanya mengimpor penduduk kelurahannya sendiri.
        $kelurahanId = app(LihatLingkupAkun::class)->kelurahanId(
            (int) $this->import->getAttribute('user_id'),
        );

        if ($kelurahanId !== null) {
            $wilayah = app(LihatWilayahWarga::class)->wargaDariRt($rtId);

            if ($wilayah === null || $wilayah->kelurahanId !== $kelurahanId) {
                throw new RowImportFailedException('RT berada di luar kelurahan Anda.');
            }
        }

        $this->rtId = $rtId;

        return Penduduk::query()->firstOrNew(['nik' => $this->data['nik']]);
    }

    public function beforeSave(): void
    {
        $penduduk = $this->record;

        if ($penduduk instanceof Penduduk) {
            $penduduk->rt_id = $this->rtId;
        }
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $gagal = $import->getFailedRowsCount();

        if ($gagal === 0) {
            return 'Impor penduduk selesai; semua baris berhasil.';
        }

        return "Impor penduduk selesai dengan {$gagal} baris gagal. Unduh laporan kegagalannya untuk memperbaiki dan mengunggah ulang.";
    }
}
