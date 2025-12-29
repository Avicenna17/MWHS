<?php

namespace App\Filament\Resources\KomunitasResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;
use App\Filament\Resources\KomunitasResource;
use App\Filament\Resources\KomunitasResource\Actions\Export;
use App\Filament\Resources\KomunitasResource\Actions\Import;
use App\Filament\Resources\KomunitasResource\Actions\Template;
use Filament\Facades\Filament;

class ManageKomunitas extends ManageRecords
{
    protected static string $resource = KomunitasResource::class;

    protected function getHeaderActions(): array
    {
        /** @var \App\Models\User|null $user */
        $user = Filament::auth()->user();

        $isMasterAdmin = $user && $user->hasRole('Master Admin');

        return array_values(array_filter([
            // Semua role boleh
            Template::make(),

            // HANYA Master Admin
            $isMasterAdmin ? Import::make() : null,
            $isMasterAdmin ? Export::make() : null,

            Actions\CreateAction::make()
                ->label('Tambah Data')
                ->modalHeading('Tambah Fasilitas Kesehatan')
                ->slideOver(),
        ]));
    }
}
