<?php

use App\Modules\Penduduk\Infrastructure\Filament\PendudukResource\Pages\ListPenduduk;
use App\Modules\Penduduk\Infrastructure\Imports\PendudukImporter;
use App\Modules\Penduduk\Infrastructure\Model\Penduduk;
use App\Modules\Pengguna\Infrastructure\Model\Pengguna;
use Filament\Actions\Imports\Models\FailedImportRow;
use Filament\Actions\Imports\Models\Import;
use Filament\Actions\Testing\TestableImport;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

function imporUji(Pengguna $pengguna, array $baris): Import
{
    $import = Import::create([
        'file_name' => 'uji.csv',
        'file_path' => 'uji/uji.csv',
        'importer' => PendudukImporter::class,
        'total_rows' => count($baris),
        'user_id' => $pengguna->id,
    ]);

    $pengujian = TestableImport::make(PendudukImporter::class, null, [], $import);

    foreach ($baris as $satu) {
        $pengujian->import($satu);
        $pengujian->assertHasNoRowFailure();
    }

    return $import;
}

function barisImpor(): array
{
    return [
        'nik' => '1671019901010012',
        'nama' => 'Warga Impor',
        'tanggal_lahir' => '1990-01-01',
        'alamat' => 'Jl. Impor No. 1',
        'nomor_wa' => '6281211111111',
        'kelurahan' => 'Bagan Pete',
        'rw' => 'RW 001',
        'rt' => 'RT 001/001',
    ];
}

it('mengimpor berkas CSV lewat aksi panel dan mencatat baris gagal beserta alasannya', function () {
    $this->seed();
    masukAdminKecamatan();

    $csv = "nik,nama,tanggal_lahir,alamat,nomor_wa,kelurahan,rw,rt\n"
        ."1671019901010012,Warga Impor,1990-01-01,Jl. Impor No. 1,6281211111111,Bagan Pete,RW 001,RT 001/001\n"
        ."1671019901010013,Warga Impor Dua,1991-02-02,Jl. Impor No. 2,6281211111112,Bagan Pete,RW 001,RT 001/001\n"
        ."1671019901010014,Warga Gagal,1992-03-03,Jl. Impor No. 3,,Kelurahan Salah,RW X,RT Y\n";

    Livewire::test(ListPenduduk::class)
        ->callAction('import', data: ['file' => UploadedFile::fake()->createWithContent('penduduk.csv', $csv)])
        ->assertHasNoActionErrors();

    expect(DB::table('penduduk')->where('nik', '1671019901010012')->exists())->toBeTrue()
        ->and(DB::table('penduduk')->where('nik', '1671019901010013')->exists())->toBeTrue()
        ->and(DB::table('penduduk')->where('nik', '1671019901010014')->exists())->toBeFalse();

    $import = Import::query()->orderBy('id')->first();

    expect($import)->not->toBeNull()
        ->and($import->getFailedRowsCount())->toBe(1);

    $gagal = FailedImportRow::query()->where('import_id', $import->id)->first();

    expect($gagal)->not->toBeNull()
        ->and($gagal->validation_error)->not->toBeNull();
});

it('memperbarui data warga dengan NIK yang sudah ada saat mengimpor ulang', function () {
    $this->seed();
    $pengguna = Pengguna::query()->where('username', 'staf-kecamatan')->sole();

    imporUji($pengguna, [barisImpor()]);

    $barisBerubah = barisImpor();
    $barisBerubah['nama'] = 'Warga Impor Diperbarui';
    $barisBerubah['alamat'] = 'Jl. Impor No. 9';

    $import = imporUji($pengguna, [$barisBerubah]);

    $warga = DB::table('penduduk')->where('nik', '1671019901010012')->first();

    expect($warga->nama)->toBe('Warga Impor Diperbarui')
        ->and($warga->alamat)->toBe('Jl. Impor No. 9')
        ->and(DB::table('penduduk')->where('nik', '1671019901010012')->count())->toBe(1);
});

it('staf kelurahan mengimpor kelurahannya sendiri dan gagal di kelurahan lain', function () {
    $this->seed();
    $pengguna = Pengguna::query()->where('username', 'staf-kelurahan')->sole();

    $barisDalam = barisImpor(); // Bagan Pete — lingkup staf ini.

    $simpulLain = simpulKelurahan('Rawa Sari');

    $barisLuar = barisImpor();
    $barisLuar['nik'] = '1671019901010021';
    $barisLuar['kelurahan'] = $simpulLain['namaKelurahan'];
    $barisLuar['rw'] = $simpulLain['namaRw'];
    $barisLuar['rt'] = $simpulLain['namaRt'];

    $pengujian = TestableImport::make(PendudukImporter::class, null, [], imporUji($pengguna, []));

    $pengujian->import($barisDalam);
    $pengujian->assertImported();

    $pengujian->import($barisLuar);
    $pengujian->assertHasRowFailure('RT berada di luar kelurahan Anda.');

    expect(DB::table('penduduk')->where('nik', '1671019901010012')->exists())->toBeTrue()
        ->and(DB::table('penduduk')->where('nik', '1671019901010021')->exists())->toBeFalse();
});

it('menolak baris dengan wilayah yang tidak dikenal', function () {
    $this->seed();
    $pengguna = Pengguna::query()->where('username', 'staf-kecamatan')->sole();

    $baris = barisImpor();
    $baris['kelurahan'] = 'Kelurahan Ngawur';

    $pengujian = TestableImport::make(PendudukImporter::class, null, [], imporUji($pengguna, []));

    $pengujian->import($baris);
    $pengujian->assertHasRowFailure('Wilayah tidak dikenal: nama kelurahan, RW, atau RT tidak cocok.');

    expect(DB::table('penduduk')->where('nik', '1671019901010012')->exists())->toBeFalse();
});

it('staf kelurahan tidak memindahkan NIK yang sudah terdaftar di kelurahan lain', function () {
    $this->seed();
    $pengguna = Pengguna::query()->where('username', 'staf-kelurahan')->sole();

    // NIK milik warga kelurahan lain, tetapi baris impornya memakai RT dalam
    // lingkup — persis jalur yang bisa memindahkan penduduk antar kelurahan.
    $simpulLain = simpulKelurahan('Rawa Sari');
    $pendudukLain = Penduduk::query()
        ->whereIn('rt_id', rtIdsKelurahan($simpulLain['kelurahanId']))
        ->first();

    $baris = barisImpor();
    $baris['nik'] = $pendudukLain->nik;

    $pengujian = TestableImport::make(PendudukImporter::class, null, [], imporUji($pengguna, []));

    $pengujian->import($baris);
    $pengujian->assertHasRowFailure('NIK sudah terdaftar di kelurahan lain.');

    // Data asli tidak berubah.
    expect($pendudukLain->fresh()->nama)->toBe($pendudukLain->nama);
});
