<?php

namespace App\Modules\Wilayah\Infrastructure\Filament;

use App\Modules\Wilayah\Infrastructure\Model\Rw;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class RwResource extends Resource
{
    protected static ?string $model = Rw::class;

    protected static ?string $navigationLabel = 'RW';

    protected static ?string $slug = 'rw';

    protected static string|UnitEnum|null $navigationGroup = 'Wilayah';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-building-office-2';

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->can('kelola-wilayah');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('kelurahan_id')
                ->label('Kelurahan')
                ->relationship('kelurahan', 'nama')
                ->required(),
            TextInput::make('nama')
                ->label('Nama RW')
                ->required()
                ->maxLength(255),
            TextInput::make('nama_ketua')
                ->label('Nama ketua RW')
                ->maxLength(255),
            TextInput::make('nomor_wa_ketua')
                ->label('Nomor WhatsApp ketua RW')
                ->tel()
                ->maxLength(255),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('nama')->label('RW')->searchable(),
            TextColumn::make('kelurahan.nama')->label('Kelurahan'),
            TextColumn::make('nama_ketua')->label('Ketua')->placeholder('-'),
            TextColumn::make('nomor_wa_ketua')->label('WhatsApp ketua')->placeholder('-'),
        ])->recordActions([
            EditAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => RwResource\Pages\ListRw::route('/'),
            'create' => RwResource\Pages\CreateRw::route('/buat'),
            'edit' => RwResource\Pages\EditRw::route('/{record}/edit'),
        ];
    }
}
