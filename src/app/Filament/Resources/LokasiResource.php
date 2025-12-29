<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LokasiResource\Pages;
use App\Models\Lokasi;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;

class LokasiResource extends Resource
{
    protected static ?string $model = Lokasi::class;

    protected static ?string $navigationGroup = 'Data Master';
    protected static ?string $navigationIcon = 'heroicon-o-map-pin';
    protected static ?string $label = 'Lokasi';
    protected static ?string $pluralLabel = 'Lokasi';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nama')
                ->label('Nama Lokasi')
                ->required()
                ->maxLength(255),
            Forms\Components\ToggleButtons::make('tipe')
                ->label('Tipe')
                ->options([
                    true  => 'Kabupaten',
                    false => 'Kota',
                ])
                ->inline()
                ->default(true),
            Forms\Components\Toggle::make('status')
                ->label('Aktif')
                ->default(true)
                ->inline(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama')
                    ->searchable()
                    ->limit(50),

                Tables\Columns\BadgeColumn::make('tipe')
                    ->label('Tipe')
                    ->formatStateUsing(fn ($state) => $state ? 'Kabupaten' : 'Kota')
                    ->colors([
                        'primary' => fn ($state) => (bool) $state === true,
                        'danger' => fn ($state) => (bool) $state === false,
                    ]),

                Tables\Columns\IconColumn::make('status')
                    ->label('Status')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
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
            'index' => Pages\ManageLokasis::route('/'),
        ];
    }
}
