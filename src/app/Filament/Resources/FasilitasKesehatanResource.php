<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FasilitasKesehatanResource\Pages;
use App\Models\FasilitasKesehatan;
use App\Models\Lokasi;
use App\Models\UnitFasilitas;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class FasilitasKesehatanResource extends Resource
{
    protected static ?string $model = FasilitasKesehatan::class;
    protected static ?string $navigationGroup = 'Data Fasyankes';
    protected static ?string $navigationIcon = 'heroicon-o-building-office';
    protected static ?string $label = 'Fasilitas Kesehatan';
    protected static ?string $pluralLabel = 'Fasilitas Kesehatan';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('id_organisasi')
                ->label('ID Organisasi')
                ->maxLength(255),

            Forms\Components\TextInput::make('kode_fasilitas')
                ->label('Kode Fasilitas')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('nama_fasyankes')
                ->label('Nama Fasyankes')
                ->required(),

            // ✅ lebih optimal pakai relationship (tidak perlu pluck semua data manual)
            Forms\Components\Select::make('unit_fasilitas_id')
                ->label('Unit Fasilitas')
                ->relationship('unitFasilitas', 'nama')
                ->searchable()
                ->preload()
                ->required(),

            // ✅ lebih optimal pakai relationship + label custom (Kota/Kab + Jatim)
            Forms\Components\Select::make('lokasi_id')
                ->label('Lokasi')
                ->relationship('lokasi', 'nama')
                ->getOptionLabelFromRecordUsing(function (Lokasi $lokasi) {
                    $tipe = ((int) $lokasi->tipe === 0) ? 'Kota' : 'Kab.';
                    return "{$tipe} {$lokasi->nama}, JAWA TIMUR";
                })
                ->searchable()
                ->preload()
                ->required(),

            Forms\Components\Toggle::make('status_verifikasi')
                ->label('Terverifikasi')
                ->default(true)
                ->inline(false)
                ->onColor('warning')
                ->offColor('gray'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('id_organisasi')
                    ->label('ID Organisasi')
                    ->sortable(),

                Tables\Columns\TextColumn::make('kode_fasilitas')
                    ->label('Kode Fasilitas')
                    ->sortable()
                    ->searchable(),

                // ✅ Unit via relasi: aman search & sort
                Tables\Columns\TextColumn::make('unitFasilitas.nama')
                    ->label('Unit Fasilitas')
                    ->color('info')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state ?? '-')
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->whereHas('unitFasilitas', function (Builder $q) use ($search) {
                            $q->where('nama', 'like', "%{$search}%");
                        });
                    })
                    ->sortable(query: function (Builder $query, string $direction): Builder {
                        // join untuk sorting relasi (aman & stabil)
                        return $query
                            ->leftJoin('unit_fasilitas as uf', 'uf.id', '=', 'fasilitas_kesehatans.unit_fasilitas_id')
                            ->orderBy('uf.nama', $direction)
                            ->select('fasilitas_kesehatans.*');
                    }),

                Tables\Columns\TextColumn::make('nama_fasyankes')
                    ->label('Nama Fasyankes')
                    ->sortable()
                    ->searchable(),

                // ✅ GANTI formatted_lokasi accessor -> pakai relasi lokasi + format tampilan
                Tables\Columns\TextColumn::make('lokasi.nama')
                    ->label('Lokasi')
                    ->formatStateUsing(function ($state, FasilitasKesehatan $record) {
                        $lokasi = $record->lokasi;
                        if (!$lokasi) return '-';
                        $tipe = ((int) $lokasi->tipe === 0) ? 'Kota' : 'Kab.';
                        return "{$tipe} {$lokasi->nama}, JAWA TIMUR";
                    })
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->whereHas('lokasi', function (Builder $q) use ($search) {
                            // search ke nama lokasi (bukan formatted accessor)
                            $q->where('nama', 'like', "%{$search}%");
                        });
                    })
                    ->sortable(query: function (Builder $query, string $direction): Builder {
                        return $query
                            ->leftJoin('lokasis as l', 'l.id', '=', 'fasilitas_kesehatans.lokasi_id')
                            ->orderBy('l.nama', $direction)
                            ->select('fasilitas_kesehatans.*');
                    }),

                Tables\Columns\TextColumn::make('status_verifikasi')
                    ->label('Status Verifikasi')
                    ->formatStateUsing(fn ($state) => $state ? 'Terverifikasi' : 'Belum Terverifikasi')
                    ->colors([
                        'success' => fn ($state) => (bool) $state === true,
                        'danger'  => fn ($state) => (bool) $state === false,
                    ])
                    ->badge(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Terakhir Update')
                    ->formatStateUsing(fn ($state) => $state ? Carbon::parse($state)->format('d/m/Y H.i') : '-')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->slideOver(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageFasilitasKesehatans::route('/'),
        ];
    }
}
