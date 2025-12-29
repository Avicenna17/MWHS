<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HeroSlideResource\Pages;
use App\Models\HeroSlide;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HeroSlideResource extends Resource
{
    protected static ?string $model = HeroSlide::class;

    protected static ?string $navigationGroup = 'Konten Publik';
    protected static ?string $navigationLabel = 'Hero Slides';
    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $pluralModelLabel = 'Kelola Hero Slides';
    protected static ?string $slug = 'hero-slides';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('judul')
                ->label('Judul')
                ->required(),

            Forms\Components\TextInput::make('sub_judul')
                ->label('Sub Judul'),

            Forms\Components\FileUpload::make('gambar')
                ->label('Gambar')
                ->image()
                ->directory('hero-slides'),

            Forms\Components\TextInput::make('teks_tombol')
                ->label('Teks Tombol'),

            Forms\Components\TextInput::make('url_tombol')
                ->label('URL Tombol')
                ->url(),

            Forms\Components\TextInput::make('urutan')
                ->label('Urutan')
                ->numeric(),

            Forms\Components\Toggle::make('aktif')
                ->label('Aktif')
                ->onColor('warning')
                ->offColor('gray')
                ->default(true),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('judul')
                    ->label('Judul')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('sub_judul')
                    ->label('Sub Judul')
                    ->limit(30),

                Tables\Columns\TextColumn::make('urutan')
                    ->label('Urutan')
                    ->sortable(),

                Tables\Columns\IconColumn::make('aktif')
                    ->label('Aktif')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->colors([
                        'success' => fn($state): bool => $state,
                        'danger' => fn($state): bool => !$state,
                    ]),
            ])
            ->defaultSort('urutan')
            ->actions([
                Tables\Actions\EditAction::make()
                    ->modal('slide-over'),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageHeroSlides::route('/'),
        ];
    }
}
