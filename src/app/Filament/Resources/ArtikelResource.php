<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ArtikelResource\Pages;
use App\Models\Artikel;
use Filament\Forms\Components\{TextInput, RichEditor, Toggle, DateTimePicker};
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;
use Illuminate\Support\Str;

class ArtikelResource extends Resource
{
    protected static ?string $model = Artikel::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Artikel';
    protected static ?string $navigationGroup = 'Konten Publik';
    protected static ?string $slug = 'artikel';
    protected static ?string $pluralModelLabel = 'Kelola Artikel';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('judul')
                    ->label('Judul')
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(fn ($state, callable $set) =>
                        $set('slug', Str::slug($state))
                    ),

                TextInput::make('slug')
                    ->label('Slug')
                    ->disabled(),

                TextInput::make('ringkasan')
                    ->label('Ringkasan')
                    ->columnSpanFull(),

                RichEditor::make('konten')
                    ->label('Konten')
                    ->required()
                    ->fileAttachmentsDirectory('uploads/artikel')
                    ->columnSpanFull(),

                TextInput::make('penulis')
                    ->label('Penulis')
                    ->required(),

                DateTimePicker::make('terbit')
                    ->label('Tanggal Terbit')
                    ->displayFormat('d/m/Y H:i')
                    ->timezone('Asia/Jakarta')
                    ->default(now())
                    ->required(),

                Toggle::make('publik')
                    ->label('Publik')
                    ->onColor('warning')
                    ->offColor('gray')
                    ->inline(false),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('judul')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                Tables\Columns\TextColumn::make('penulis')
                    ->label('Penulis')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('terbit')
                    ->label('Terbit')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                Tables\Columns\IconColumn::make('publik')
                    ->label('Publik')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle'),
            ])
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
            'index' => Pages\ManageArtikels::route('/'),
        ];
    }
}
