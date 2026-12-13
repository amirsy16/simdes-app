<?php

namespace App\Modules\Wilayah\Infrastructure\Filament;

use App\Modules\Wilayah\Domain\Tahap;
use App\Modules\Wilayah\Infrastructure\Model\Kecamatan;
use BackedEnum;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Components\Attributes\Unexposed;
use UnitEnum;

/**
 * @property Schema $form
 */
class HalamanCamat extends Page
{
    protected static ?string $navigationLabel = 'Camat';

    protected static ?string $title = 'Camat';

    protected static string|UnitEnum|null $navigationGroup = 'Wilayah';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user';

    protected static ?string $slug = 'camat';

    protected string $view = 'filament.wilayah.camat';

    /** @var array<string, mixed> */
    public ?array $data = [];

    public static function canAccess(array $parameters = []): bool
    {
        return (bool) auth()->user()?->can('kelola-wilayah');
    }

    protected function getHeaderActions(): array
    {
        $kecamatanId = Kecamatan::query()->value('id');

        return AksiTautanPersetujuan::kelola(Tahap::Camat, fn (): int => (int) $kecamatanId);
    }

    public function mount(): void
    {
        $kecamatan = Kecamatan::query()->firstOrFail();

        $this->form->fill([
            'nama_camat' => $kecamatan->nama_camat,
            'nomor_wa_camat' => $kecamatan->nomor_wa_camat,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nama_camat')
                ->label('Nama camat')
                ->maxLength(255),
            TextInput::make('nomor_wa_camat')
                ->label('Nomor WhatsApp camat')
                ->tel()
                ->maxLength(255),
        ]);
    }

    #[Unexposed]
    public function defaultForm(Schema $schema): Schema
    {
        return $schema->statePath('data');
    }

    public function simpan(): void
    {
        $data = $this->form->getState();

        Kecamatan::query()->firstOrFail()->update([
            'nama_camat' => $data['nama_camat'],
            'nomor_wa_camat' => $data['nomor_wa_camat'],
        ]);

        Notification::make()
            ->title('Camat tersimpan.')
            ->success()
            ->send();
    }
}
