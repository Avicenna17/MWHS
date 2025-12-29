<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MasukanResource\Pages;
use App\Models\Masukan;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns;

class MasukanResource extends Resource
{
    protected static ?string $model = Masukan::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-bottom-center-text';
    protected static ?string $navigationGroup = 'Interaksi';
    protected static ?string $navigationLabel = 'Masukan';
    protected static ?string $pluralModelLabel = 'Kelola Masukan';
    protected static ?string $slug = 'masukan';

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                Columns\TextColumn::make('nama')
                    ->label('Nama')
                    ->searchable(),

                Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),

                Columns\TextColumn::make('masukan')
                    ->label('Masukan')
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->masukan),

                Columns\TextColumn::make('created_at')
                    ->label('Dikirim Pada')
                    ->dateTime('d M Y, H:i'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->modalHeading('Detail Masukan')
                    ->modalDescription('Detail lengkap dari masukan pengguna.')
                    ->modalSubmitAction(false), // tidak ada tombol simpan
            ])
            ->bulkActions([]); // tidak ada hapus massal
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageMasukan::route('/'),
        ];
    }

    public static function shouldRegisterNavigation(): bool
    {
        return true;
    }
}
