<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HotlineResource\Pages;
use App\Models\Hotline;
use App\Models\Lokasi;
use App\Models\TipeLayanan;
use App\Models\FasilitasKesehatan;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;

class HotlineResource extends Resource
{
    protected static ?string $model = Hotline::class;

    protected static ?string $navigationGroup = 'Kontak';
    protected static ?string $navigationIcon = 'heroicon-o-phone';
    protected static ?string $navigationLabel = 'Hotline';
    protected static ?string $slug = 'hotline';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama')
                    ->label('Nama Hotline')
                    ->required(),

                Forms\Components\Select::make('lokasi_id')
                    ->label('Kab / Kota')
                    ->options(
                        Lokasi::all()->mapWithKeys(function ($lokasi) {
                            $prefix = $lokasi->tipe == 0 ? 'Kota ' : 'Kab. ';
                            return [$lokasi->id => $prefix . $lokasi->nama];
                        })
                    )
                    ->searchable()
                    ->required(),

                Forms\Components\Select::make('provider_id')
                    ->label('Provider')
                    ->options(
                        FasilitasKesehatan::select('id', 'nama_fasyankes')
                            ->distinct('nama_fasyankes')
                            ->pluck('nama_fasyankes', 'id')
                    )
                    ->searchable()
                    ->required(),

                Forms\Components\TextInput::make('nomor')
                    ->label('Nomor Hotline')
                    ->required(),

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
                    ])

            ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama')
                    ->searchable(),

                Tables\Columns\TextColumn::make('lokasi.nama')
                    ->label('Kab / Kota')
                    ->formatStateUsing(fn($record) =>
                        $record->lokasi
                            ? (($record->lokasi->tipe == 0 ? 'Kota ' : 'Kab. ') . $record->lokasi->nama)
                            : '-'
                    ),

                Tables\Columns\TextColumn::make('provider.nama_fasyankes')
                    ->label('Provider')
                    ->color('info')
                    ->badge()
                    ->searchable(),

                Tables\Columns\TextColumn::make('nomor')
                    ->label('Nomor')
                    ->searchable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Edit')
                    ->modalHeading('Edit Data Hotline')
                    ->slideOver(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageHotlines::route('/'),
        ];
    }
}
