<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ChatLogResource\Pages;
use App\Models\ChatLog;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ChatLogResource extends Resource
{
    protected static ?string $model = ChatLog::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';
    protected static ?string $navigationLabel = 'Chat Logs';
    protected static ?string $pluralLabel = 'Chat Logs';

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        /** @var User|null $user */
        $user = Auth::user();

        if (! $user) {
            return $query->whereRaw('1=0');
        }

        // Guard: kalau karena sesuatu user bukan model yg punya HasRoles
        if (! method_exists($user, 'hasRole')) {
            return $query->whereRaw('1=0');
        }

        if ($user->hasRole('Master Admin')) {
            return $query;
        }

        if ($user->hasRole('Sentra Admin')) {
            if (blank($user->unit_sentra)) {
                return $query->whereRaw('1=0');
            }

            return $query->where('unit_sentra', $user->unit_sentra);
        }

        return $query->whereRaw('1=0');
    }

    public static function canView($record): bool
    {
        /** @var User|null $user */
        $user = Auth::user();

        if (! $user || ! method_exists($user, 'hasRole')) {
            return false;
        }

        if ($user->hasRole('Master Admin')) {
            return true;
        }

        if ($user->hasRole('Sentra Admin')) {
            return ! blank($user->unit_sentra) && $record->unit_sentra === $user->unit_sentra;
        }

        return false;
    }

    public static function canEdit($record): bool
    {
        /** @var User|null $user */
        $user = Auth::user();

        if (! $user || ! method_exists($user, 'hasRole')) {
            return false;
        }

        if ($user->hasRole('Master Admin')) {
            return true;
        }

        if ($user->hasRole('Sentra Admin')) {
            return ! blank($user->unit_sentra) && $record->unit_sentra === $user->unit_sentra;
        }

        return false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nama')->disabled(),
            Forms\Components\TextInput::make('nomor_hp')->disabled(),
            Forms\Components\TextInput::make('unit_sentra')->disabled(),
            Forms\Components\TextInput::make('judul')->disabled(),
            Forms\Components\Textarea::make('keluhan')->disabled(),

            Forms\Components\Select::make('jenis')
                ->options([
                    'Konsultasi' => 'Konsultasi',
                    'Dukungan'   => 'Dukungan',
                    'Darurat'    => 'Darurat',
                ])
                ->required(),

            Forms\Components\Select::make('prioritas')
                ->options([
                    'Rendah'  => 'Rendah',
                    'Sedang'  => 'Sedang',
                    'Tinggi'  => 'Tinggi',
                    'Darurat' => 'Darurat',
                ])
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('ID Tiket')->sortable(),
                Tables\Columns\TextColumn::make('nama')->searchable(),
                Tables\Columns\TextColumn::make('nomor_hp'),
                Tables\Columns\TextColumn::make('unit_sentra')->sortable()->label('Unit Sentra'),
                Tables\Columns\TextColumn::make('judul')->label('Topik'),

                Tables\Columns\BadgeColumn::make('jenis')
                    ->colors([
                        'info' => 'Konsultasi',
                        'success' => 'Dukungan',
                        'danger' => 'Darurat',
                    ]),

                Tables\Columns\BadgeColumn::make('prioritas')
                    ->colors([
                        'success' => 'Rendah',
                        'warning' => 'Sedang',
                        'danger'  => 'Tinggi',
                        'primary' => 'Darurat',
                    ]),

                Tables\Columns\TextColumn::make('updated_at')->label('Terakhir Update')->since(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([])
            ->headerActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListChatLogs::route('/'),
            'view'  => Pages\ViewChatLog::route('/{record}'),
            'edit'  => Pages\EditChatLog::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
