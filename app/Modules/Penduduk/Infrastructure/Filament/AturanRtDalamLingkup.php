<?php

namespace App\Modules\Penduduk\Infrastructure\Filament;

use App\Modules\Pengguna\Application\LihatLingkupAkun;
use App\Modules\Wilayah\Application\LihatWilayahWarga;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Auth;

/**
 * RT yang dipilih harus dalam lingkup kelurahan akun. Validasi di server,
 * bukan hanya membatasi pilihan form.
 */
final class AturanRtDalamLingkup implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $kelurahanId = app(LihatLingkupAkun::class)->kelurahanId((int) Auth::id());

        if ($kelurahanId === null) {
            return;
        }

        $wilayah = app(LihatWilayahWarga::class)->wargaDariRt((int) $value);

        if ($wilayah === null || $wilayah->kelurahanId !== $kelurahanId) {
            $fail('RT berada di luar kelurahan Anda.');
        }
    }
}
