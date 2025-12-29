<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MediaResource\Pages;
use App\Models\Media;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions;

class MediaResource extends Resource
{
    protected static ?string $model = Media::class;
    protected static ?string $navigationGroup = 'Konten Publik';
    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationLabel = 'Media';
    protected static ?string $pluralModelLabel = 'Kelola Media';
    protected static ?string $slug = 'media';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('judul')
                ->label('Judul')
                ->required()
                ->maxLength(255),

            Forms\Components\Select::make('tipe')
                ->label('Tipe')
                ->options([
                    'Gambar' => 'Gambar',
                    'Video' => 'Video',
                    'Infografis' => 'Infografis',
                ])
                ->required(),

            Forms\Components\TextInput::make('url')
                ->label('URL Media')
                ->url()
                ->placeholder('https://...'),

            Forms\Components\TextInput::make('thumbnail_url')
                ->label('Thumbnail URL')
                ->url()
                ->placeholder('https://...'),

            Forms\Components\Textarea::make('deskripsi')
                ->label('Deskripsi')
                ->rows(3)
                ->columnSpanFull(),

            Forms\Components\DateTimePicker::make('terbit')
                ->label('Terbit')
                ->displayFormat('d/m/Y H:i')
                ->default(now()),

            Forms\Components\Toggle::make('publik')
                ->label('Publikasi')
                ->onColor('warning')
                ->offColor('gray')
                ->default(false),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('judul')
                    ->label('Judul')
                    ->sortable()
                    ->searchable()
                    ->limit(60),

                Tables\Columns\TextColumn::make('tipe')
                    ->label('Tipe')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Gambar' => 'info',
                        'Video' => 'warning',
                        'Infografis' => 'success',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('terbit')
                    ->label('Terbit')
                    ->dateTime('d/m/Y H:i'),

                Tables\Columns\IconColumn::make('publik')
                    ->label('Publik')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle'),
            ])
            ->defaultSort('terbit', 'desc')
            ->actions([
                Actions\EditAction::make()
                    ->modalHeading('Edit Media')
                    ->slideOver(),

                Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageMedia::route('/'),
        ];
    }
}
