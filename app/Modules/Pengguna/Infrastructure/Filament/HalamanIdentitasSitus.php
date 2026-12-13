<?php

namespace App\Modules\Pengguna\Infrastructure\Filament;

use App\Modules\Pengguna\Application\LihatIdentitasSitus;
use App\Modules\Pengguna\Infrastructure\Model\IdentitasSitus;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Components\Attributes\Unexposed;
use UnitEnum;

/**
 * @property Schema $form
 */
class HalamanIdentitasSitus extends Page
{
    protected static ?string $navigationLabel = 'Identitas situs';

    protected static ?string $title = 'Identitas situs';

    protected static string|UnitEnum|null $navigationGroup = 'Pengaturan';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-identification';

    protected string $view = 'filament.pengguna.identitas-situs';

    /** @var array<string, mixed> */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->can('updateAny', IdentitasSitus::class);
    }

    public function mount(): void
    {
        $identitas = IdentitasSitus::query()->firstOrNew([], ['nama_situs' => LihatIdentitasSitus::NAMA_BAKU]);

        $this->form->fill([
            'nama_situs' => $identitas->nama_situs,
            'logo' => $identitas->logo,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_situs')
                    ->label('Nama situs')
                    ->required()
                    ->maxLength(255),
                FileUpload::make('logo')
                    ->label('Logo')
                    ->disk('public')
                    ->directory('logo')
                    ->image()
                    ->maxSize(1024),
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

        IdentitasSitus::query()->updateOrCreate([], [
            'nama_situs' => $data['nama_situs'],
            'logo' => $data['logo'],
        ]);

        Notification::make()
            ->title('Identitas situs tersimpan.')
            ->success()
            ->send();
    }
}
