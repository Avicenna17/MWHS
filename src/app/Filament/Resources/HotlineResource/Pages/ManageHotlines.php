<?php

namespace App\Filament\Resources\HotlineResource\Pages;

use App\Filament\Resources\HotlineResource;
use Filament\Resources\Pages\ManageRecords;
use App\Filament\Resources\HotlineResource\Actions\Export;
use App\Filament\Resources\HotlineResource\Actions\Import;
use App\Filament\Resources\HotlineResource\Actions\Template;
use Filament\Actions;
use Filament\Facades\Filament;

class ManageHotlines extends ManageRecords
{
    protected static string $resource = HotlineResource::class;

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
