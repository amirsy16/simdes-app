<?php

namespace App\Modules\Penduduk\Infrastructure\Filament;

use App\Modules\Penduduk\Application\PeriksaLingkupRt;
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
        $alasan = PeriksaLingkupRt::alasan((int) Auth::id(), (int) $value);

        if ($alasan !== null) {
            $fail($alasan);
        }
    }
}
