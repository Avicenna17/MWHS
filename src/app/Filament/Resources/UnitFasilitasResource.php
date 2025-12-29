<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use App\Models\UnitFasilitas;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use App\Filament\Resources\UnitFasilitasResource\Pages;

class UnitFasilitasResource extends Resource
{
    protected static ?string $model = UnitFasilitas::class;

    protected static ?string $navigationGroup = 'Data Master';
    protected static ?string $navigationIcon = 'heroicon-o-building-office';
    protected static ?string $label = 'Unit Fasilitas';
    protected static ?string $pluralLabel = 'Unit Fasilitas';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nama')
                ->label('Nama Unit Fasilitas')
                ->required()
                ->maxLength(255),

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
            'index' => Pages\ManageUnitFasilitas::route('/'),
        ];
    }
}
