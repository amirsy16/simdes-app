<?php

namespace App\Models;

use App\Modules\Pengguna\Infrastructure\Model\Pengguna as ModelPengguna;

/**
 * Alias akun pengguna untuk paket yang menuntut keberadaan kelas
 * App\Models\User (kerangka impor Filament). Identitas akun tetap model
 * Pengguna yang dipakai config/auth.php.
 */
class User extends ModelPengguna {}
