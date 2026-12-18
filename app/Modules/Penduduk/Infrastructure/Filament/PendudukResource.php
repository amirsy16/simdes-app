<?php

namespace App\Modules\Penduduk\Infrastructure\Filament;

use App\Modules\Penduduk\Infrastructure\Model\Penduduk;
use App\Modules\Pengguna\Application\LihatLingkupAkun;
use App\Modules\Wilayah\Application\DaftarWilayah;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class PendudukResource extends Resource
{
    protected static ?string $model = Penduduk::class;

    protected static ?string $navigationLabel = 'Penduduk';

    protected static ?string $slug = 'penduduk';

    protected static string|UnitEnum|null $navigationGroup = 'Penduduk';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-users';

    /**
     * Daftar dijaga di tingkat query: staf kelurahan hanya membaca penduduk
     * kelurahannya (spesifikasi §Panel petugas). Nama RT, RW, dan kelurahan
     * diambil lewat gabungan tabel wilayah (pragmatik §Arsitektur: daftar
     * boleh membaca Eloquent langsung).
     */
    public static function getEloquentQuery(): Builder
    {
        $kelurahanId = app(LihatLingkupAkun::class)->kelurahanId((int) Auth::id());

        return parent::getEloquentQuery()
            ->select('penduduk.*', 'rt.nama as nama_rt', 'rw.nama as nama_rw', 'kelurahan.nama as nama_kelurahan')
            ->join('rt', 'rt.id', '=', 'penduduk.rt_id')
            ->join('rw', 'rw.id', '=', 'rt.rw_id')
            ->join('kelurahan', 'kelurahan.id', '=', 'rw.kelurahan_id')
            ->when($kelurahanId !== null, fn (Builder $query) => $query->where('kelurahan.id', $kelurahanId));
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            // Kelurahan dan RW hanya membantu memilih RT; yang tersimpan adalah
            // rt_id karena RW dan kelurahan mengikuti RT.
            Select::make('kelurahan_id')
                ->label('Kelurahan')
                ->options(self::opsiKelurahan())
                ->live()
                ->afterStateUpdated(function (Set $set): void {
                    $set('rw_id', null);
                    $set('rt_id', null);
                })
                ->dehydrated(false)
                ->disabled(fn (): bool => app(LihatLingkupAkun::class)->kelurahanId((int) Auth::id()) !== null)
                ->default(fn (): ?int => app(LihatLingkupAkun::class)->kelurahanId((int) Auth::id())),
            Select::make('rw_id')
                ->label('RW')
                ->options(fn (Get $get): array => self::opsiRw($get('kelurahan_id')))
                ->live()
                ->afterStateUpdated(fn (Set $set) => $set('rt_id', null))
                ->dehydrated(false)
                ->required(fn (Get $get): bool => filled($get('kelurahan_id'))),
            Select::make('rt_id')
                ->label('RT')
                ->options(fn (Get $get): array => self::opsiRt($get('rw_id')))
                ->dehydrated()
                ->required()
                ->rule(new AturanRtDalamLingkup),
            TextInput::make('nik')
                ->label('NIK')
                ->required()
                ->length(16)
                ->integer()
                ->unique(ignoreRecord: true),
            TextInput::make('nama')
                ->label('Nama')
                ->required()
                ->maxLength(255),
            DatePicker::make('tanggal_lahir')
                ->label('Tanggal lahir')
                ->required(),
            TextInput::make('alamat')
                ->label('Alamat')
                ->maxLength(255),
            TextInput::make('nomor_wa')
                ->label('Nomor WhatsApp')
                ->tel()
                ->maxLength(255),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('penduduk.id')->columns([
            TextColumn::make('nik')->label('NIK')->searchable(),
            TextColumn::make('nama')->label('Nama')->searchable(
                query: fn (Builder $query, string $search): Builder => $query->where('penduduk.nama', 'like', "%{$search}%"),
            ),
            TextColumn::make('tanggal_lahir')->label('Tanggal lahir')->date('d-m-Y'),
            TextColumn::make('nama_rt')->label('RT')->sortable(),
            TextColumn::make('nama_rw')->label('RW'),
            TextColumn::make('nama_kelurahan')->label('Kelurahan'),
        ])->recordActions([
            EditAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => PendudukResource\Pages\ListPenduduk::route('/'),
            'create' => PendudukResource\Pages\CreatePenduduk::route('/baru'),
            'edit' => PendudukResource\Pages\EditPenduduk::route('/{record}/ubah'),
        ];
    }

    private static function opsiKelurahan(): array
    {
        return collect(app(DaftarWilayah::class)->kelurahan())
            ->mapWithKeys(fn (array $kelurahan) => [$kelurahan['id'] => $kelurahan['nama']])
            ->all();
    }

    private static function opsiRw(?int $kelurahanId): array
    {
        if ($kelurahanId === null) {
            return [];
        }

        return collect(app(DaftarWilayah::class)->rwDiKelurahan($kelurahanId))
            ->mapWithKeys(fn (array $rw) => [$rw['id'] => $rw['nama']])
            ->all();
    }

    private static function opsiRt(?int $rwId): array
    {
        if ($rwId === null) {
            return [];
        }

        return collect(app(DaftarWilayah::class)->rtDiRw($rwId))
            ->mapWithKeys(fn (array $rt) => [$rt['id'] => $rt['nama']])
            ->all();
    }
}
