<?php

namespace App\Modules\Wilayah\Application;

use App\Modules\Wilayah\Domain\Tahap;
use App\Modules\Wilayah\Infrastructure\Model\TautanPersetujuan;

/**
 * Mengelola tautan pribadi penyetuju: token acak panjang yang hanya disimpan
 * sebagai hash, tampil sekali saat dibuat atau diganti, dan bisa dicabut.
 */
final class KelolaTautanPersetujuan
{
    public function buat(Tahap $tahap, int $wilayahId): string
    {
        $token = bin2hex(random_bytes(32));

        TautanPersetujuan::query()->updateOrCreate(
            ['tahap' => $tahap->value, 'wilayah_id' => $wilayahId],
            ['token_hash' => hash('sha256', $token), 'dicabut_pada' => null],
        );

        return $token;
    }

    public function cabut(Tahap $tahap, int $wilayahId): void
    {
        // Hanya baris yang sudah ada: mencabut penyetuju yang belum pernah
        // punya tautan tidak membuat baris baru, dan mencabut ulang tidak
        // menggeser waktu pencabutan pertama.
        TautanPersetujuan::query()
            ->where('tahap', $tahap->value)
            ->where('wilayah_id', $wilayahId)
            ->whereNotNull('token_hash')
            ->update(['token_hash' => null, 'dicabut_pada' => now()]);
    }

    public function punyaTautan(Tahap $tahap, int $wilayahId): bool
    {
        return TautanPersetujuan::query()
            ->where('tahap', $tahap->value)
            ->where('wilayah_id', $wilayahId)
            ->whereNotNull('token_hash')
            ->exists();
    }
}
