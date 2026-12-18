<?php

namespace App\Modules\Pengguna\Infrastructure\Model;

use App\Modules\Pengguna\Domain\Peran;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasName;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * @property string $nama
 * @property string $username
 * @property string $password
 * @property Peran $peran
 * @property int|null $kelurahan_id
 */
#[Fillable(['nama', 'username', 'password', 'peran', 'kelurahan_id'])]
#[Hidden(['password', 'remember_token'])]
class Pengguna extends Authenticatable implements FilamentUser, HasName
{
    protected $table = 'pengguna';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'peran' => Peran::class,
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }

    public function getFilamentName(): string
    {
        return $this->nama;
    }
}
