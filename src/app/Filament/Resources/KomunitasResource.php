<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KomunitasResource\Pages;
use App\Models\Komunitas;
use App\Models\Lokasi;
use App\Models\TipeLayanan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions;

class KomunitasResource extends Resource
{
    protected static ?string $model = Komunitas::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Komunitas';
    protected static ?string $navigationGroup = 'Data Komunitas';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama')
                    ->label('Nama Komunitas')
                    ->required()
                    ->maxLength(255),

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
                    ->rows(3)
                    ->maxLength(500),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('nama')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('lokasi.nama')
                    ->label('Kab / Kota')
                    ->formatStateUsing(function ($record) {
                        if (!$record->lokasi) return '-';
                        $prefix = $record->lokasi->tipe == 0 ? 'Kota ' : 'Kab. ';
                        return $prefix . $record->lokasi->nama;
                    })
                    ->sortable()
                    ->searchable(),

                TextColumn::make('tipeLayanan.nama')
                    ->label('Tipe Layanan')
                    ->color('info')
                    ->badge()
                    ->sortable()
                    ->searchable(),
            ])
            ->filters([])
            ->actions([
                Actions\EditAction::make()
                    ->label('Edit')
                    ->modalHeading('Edit Komunitas')
                    ->slideOver(),

                Actions\DeleteAction::make()
                    ->label('Hapus'),
            ])

            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    // Halaman khusus (manage komunitas)
    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageKomunitas::route('/'),
        ];
    }
}
