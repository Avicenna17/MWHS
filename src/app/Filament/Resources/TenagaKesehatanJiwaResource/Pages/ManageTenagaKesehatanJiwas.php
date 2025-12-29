<?php

namespace App\Filament\Resources\TenagaKesehatanJiwaResource\Pages;

use App\Filament\Resources\TenagaKesehatanJiwaResource;
use Filament\Resources\Pages\ManageRecords;
use Filament\Actions;
use App\Filament\Resources\TenagaKesehatanJiwaResource\Actions\Template;
use App\Filament\Resources\TenagaKesehatanJiwaResource\Actions\Import;
use App\Filament\Resources\TenagaKesehatanJiwaResource\Actions\Export;
use Filament\Facades\Filament;

class ManageTenagaKesehatanJiwas extends ManageRecords
{
    protected static string $resource = TenagaKesehatanJiwaResource::class;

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
                ->modalHeading('Tambah Tenaga Kesehatan Jiwa')
                ->slideOver(),
        ]));
    }
}
