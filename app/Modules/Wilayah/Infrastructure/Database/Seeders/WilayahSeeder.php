<?php

namespace App\Modules\Wilayah\Infrastructure\Database\Seeders;

use App\Modules\Wilayah\Infrastructure\Model\Kecamatan;
use App\Modules\Wilayah\Infrastructure\Model\Kelurahan;
use App\Modules\Wilayah\Infrastructure\Model\Rt;
use App\Modules\Wilayah\Infrastructure\Model\Rw;
use Illuminate\Database\Seeder;

class WilayahSeeder extends Seeder
{
    /** Satu nomor WhatsApp demo untuk semua penyetuju contoh (§Data contoh). */
    private const NOMOR_WA_DEMO = '6281200000000';

    /** Nama contoh yang diputar untuk tiap penyetuju, sampai admin mengisi yang asli. */
    private const NAMA_CONTOH = [
        'Ahmad', 'Budi', 'Citra', 'Dewi', 'Eko', 'Fajar', 'Gita', 'Hadi',
        'Indra', 'Joko', 'Kartika', 'Lia', 'Maya', 'Nanda', 'Omar', 'Putri',
        'Qori', 'Rudi', 'Sari', 'Tono', 'Umi', 'Vina', 'Wawan', 'Yuni',
    ];

    public function run(): void
    {
        $kecamatan = Kecamatan::firstOrCreate(
            ['nama' => 'Alam Barajo'],
            ['nama_camat' => self::NAMA_CONTOH[0], 'nomor_wa_camat' => self::NOMOR_WA_DEMO],
        );

        $urutan = 1;

        foreach (['Bagan Pete', 'Beliung', 'Kenali Besar', 'Mayang Mangurai', 'Rawa Sari'] as $nama) {
            $kelurahan = Kelurahan::firstOrCreate(
                ['nama' => $nama],
                [
                    'kecamatan_id' => $kecamatan->id,
                    'nama_lurah' => self::NAMA_CONTOH[$urutan % count(self::NAMA_CONTOH)],
                    'nomor_wa_lurah' => self::NOMOR_WA_DEMO,
                ],
            );

            $urutan++;

            // Data contoh: tiap kelurahan 3 RW, tiap RW 4 RT (spesifikasi §Data contoh).
            foreach (['001', '002', '003'] as $nomorRw) {
                $rw = Rw::firstOrCreate(
                    ['kelurahan_id' => $kelurahan->id, 'nama' => 'RW '.$nomorRw],
                    [
                        'nama_ketua' => self::NAMA_CONTOH[$urutan % count(self::NAMA_CONTOH)],
                        'nomor_wa_ketua' => self::NOMOR_WA_DEMO,
                    ],
                );

                $urutan++;

                foreach (['001', '002', '003', '004'] as $nomorRt) {
                    Rt::firstOrCreate(
                        ['rw_id' => $rw->id, 'nama' => 'RT '.$nomorRw.'/'.$nomorRt],
                        [
                            'nama_ketua' => self::NAMA_CONTOH[$urutan % count(self::NAMA_CONTOH)],
                            'nomor_wa_ketua' => self::NOMOR_WA_DEMO,
                        ],
                    );

                    $urutan++;
                }
            }
        }
    }
}
