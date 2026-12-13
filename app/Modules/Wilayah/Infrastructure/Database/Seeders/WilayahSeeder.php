<?php

namespace App\Modules\Wilayah\Infrastructure\Database\Seeders;

use App\Modules\Wilayah\Infrastructure\Model\Kecamatan;
use App\Modules\Wilayah\Infrastructure\Model\Kelurahan;
use App\Modules\Wilayah\Infrastructure\Model\Rt;
use App\Modules\Wilayah\Infrastructure\Model\Rw;
use Illuminate\Database\Seeder;

class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        $kecamatan = Kecamatan::firstOrCreate(['nama' => 'Alam Barajo']);

        foreach (['Bagan Pete', 'Beliung', 'Kenali Besar', 'Mayang Mangurai', 'Rawa Sari'] as $nama) {
            $kelurahan = Kelurahan::firstOrCreate(
                ['nama' => $nama],
                ['kecamatan_id' => $kecamatan->id],
            );

            // Data contoh: tiap kelurahan 3 RW, tiap RW 4 RT (spesifikasi §Data contoh).
            foreach (['001', '002', '003'] as $nomorRw) {
                $rw = Rw::firstOrCreate(
                    ['kelurahan_id' => $kelurahan->id, 'nama' => 'RW '.$nomorRw],
                );

                foreach (['001', '002', '003', '004'] as $nomorRt) {
                    Rt::firstOrCreate(
                        ['rw_id' => $rw->id, 'nama' => 'RT '.$nomorRw.'/'.$nomorRt],
                    );
                }
            }
        }
    }
}
