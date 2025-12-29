<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FaqResource\Pages;
use App\Models\Faq;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;

class FaqResource extends Resource
{
    protected static ?string $model = Faq::class;
    protected static ?string $navigationGroup = 'Konten Publik';
    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';
    protected static ?string $navigationLabel = 'FAQ';
    protected static ?string $modelLabel = 'FAQ';
    protected static ?string $pluralModelLabel = 'Kelola FAQ';
    protected static ?string $slug = 'faq';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('pertanyaan')
                ->label('Pertanyaan')
                ->required()
                ->maxLength(255),

            Forms\Components\Textarea::make('jawaban')
                ->label('Jawaban')
                ->required()
                ->rows(5),

            Forms\Components\TextInput::make('urutan')
                ->label('Urutan')
                ->numeric()
                ->default(0),

            Forms\Components\Toggle::make('aktif')
                ->label('Aktif')
                ->onColor('warning')
                ->offColor('gray')
                ->default(true),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('pertanyaan')
                    ->label('Pertanyaan')
                    ->searchable()
                    ->sortable()
                    ->limit(60),

                Tables\Columns\TextColumn::make('urutan')
                    ->label('Urutan')
                    ->sortable(),

                Tables\Columns\IconColumn::make('aktif')
                    ->label('Aktif')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle'),
            ])
            ->defaultSort('urutan', 'asc')
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->modalHeading('Edit FAQ')
                    ->slideOver(),

                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ManageFaqs::route('/'),
        ];
    }
}
