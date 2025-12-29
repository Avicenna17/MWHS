<?php

namespace App\Filament\Resources\FasilitasKesehatanResource\Pages;

use App\Filament\Resources\FasilitasKesehatanResource;
use Filament\Resources\Pages\ManageRecords;
use App\Filament\Resources\FasilitasKesehatanResource\Actions\Template;
use App\Filament\Resources\FasilitasKesehatanResource\Actions\Import;
use App\Filament\Resources\FasilitasKesehatanResource\Actions\Export;
use Filament\Actions;
use Filament\Facades\Filament;

class ManageFasilitasKesehatans extends ManageRecords
{
    protected static string $resource = FasilitasKesehatanResource::class;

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
