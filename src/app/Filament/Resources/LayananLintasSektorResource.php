<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LayananLintasSektorResource\Pages;
use App\Models\LayananLintasSektor;
use App\Models\Pemilik;
use App\Models\Lokasi;
use App\Models\TipeLayanan;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Tables\Table;

class LayananLintasSektorResource extends Resource
{
    protected static ?string $model = LayananLintasSektor::class;

    protected static ?string $navigationIcon = 'heroicon-o-link';
    protected static ?string $navigationLabel = 'Layanan Lintas Sektor';
    protected static ?string $navigationGroup = 'Data Lintas Sektor';
    protected static ?string $slug = 'layanan-lintas-sektor';
    protected static ?string $pluralModelLabel = 'Layanan Lintas Sektor';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama')
                    ->label('Nama')
                    ->required(),

                Forms\Components\Select::make('pemilik_id')
                    ->label('Pemilik')
                    ->options(Pemilik::pluck('nama', 'id')->toArray())
                    ->searchable(),

                Forms\Components\Select::make('lokasi_id')
                    ->label('Kab / Kota')
                    ->options(
                        Lokasi::all()->mapWithKeys(function ($lokasi) {
                            $prefix = $lokasi->tipe == 0 ? 'Kota ' : 'Kab. ';
                            return [$lokasi->id => $prefix . $lokasi->nama];
                        })
                    )
                    ->searchable(),

                Forms\Components\Select::make('tipe_layanan_id')
                    ->label('Tipe Layanan')
                    ->relationship('tipeLayanan', 'nama')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->createOptionForm([
                        Forms\Components\TextInput::make('nama')
                            ->label('Nama Tipe Layanan')
                            ->required()
                            ->unique(TipeLayanan::class, 'nama'),
                    ]),

                Forms\Components\Textarea::make('alamat_kontak')
                    ->label('Alamat Kontak')
                    ->rows(2)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('lokasi_kab_kota')
                    ->label('Kab / Kota')
                    ->getStateUsing(fn ($record) => $record->nama_kab_kota)
                    ->sortable(),

                Tables\Columns\TextColumn::make('tipeLayanan.nama')
                    ->label('Tipe Layanan')
                    ->color('info')
                    ->badge()
                    ->searchable(),
            ])
            ->defaultSort('id', 'desc')
            ->filters([])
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
            'index' => Pages\ManageLayananLintasSektors::route('/'),
        ];
    }
}
