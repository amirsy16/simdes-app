<?php

namespace App\Modules\Penduduk\Infrastructure\Database\Seeders;

use App\Modules\Penduduk\Infrastructure\Model\Penduduk;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PendudukSeeder extends Seeder
{
    /** Nama depan dan belakang yang dikombinasikan untuk warga contoh. */
    private const NAMA_DEPAN = [
        'Ahmad', 'Budi', 'Citra', 'Dewi', 'Eko', 'Fajar', 'Gita', 'Hadi',
        'Indra', 'Joko', 'Kartika', 'Lia', 'Maya', 'Nanda', 'Omar', 'Putri',
    ];

    private const NAMA_BELAKANG = [
        'Santoso', 'Wibowo', 'Pratama', 'Anjani', 'Hakim', 'Lestari', 'Ramadhan', 'Maharani',
    ];

    public function run(): void
    {
        // Data contoh: sekitar 600 warga fiktif, 10 per RT (§Data contoh).
        // Tabel wilayah dibaca langsung (pragmatik §Arsitektur: daftar boleh
        // membaca data lain secara langsung).
        $i = 0;

        foreach (DB::table('rt')->orderBy('id')->get(['id', 'nama']) as $rt) {
            for ($j = 0; $j < 10; $j++) {
                $this->buatWarga((int) $rt->id, $i, (string) $rt->nama);
                $i++;
            }
        }
    }

    private function buatWarga(int $rtId, int $urutan, string $namaRt): void
    {
        $namaDepan = self::NAMA_DEPAN[$urutan % count(self::NAMA_DEPAN)];
        $namaBelakang = self::NAMA_BELAKANG[$urutan % count(self::NAMA_BELAKANG)];

        // NIK contoh 16 digit: kode wilayah 6 digit + lahir + nomor urut unik.
        $lahir = now()->startOfYear()->subDays($urutan * 7 % 7000);
        $serial = str_pad((string) ($urutan + 1), 4, '0', STR_PAD_LEFT);
        $nik = '167101'.$lahir->format('ymd').$serial;

        Penduduk::firstOrCreate(
            ['nik' => $nik],
            [
                'nama' => $namaDepan.' '.$namaBelakang,
                'tanggal_lahir' => $lahir->toDateString(),
                'alamat' => 'Jl. Contoh No. '.($urutan + 1).', '.$namaRt,
                'nomor_wa' => '62812'.str_pad((string) $urutan, 8, '0', STR_PAD_LEFT),
                'rt_id' => $rtId,
            ],
        );
    }
}
