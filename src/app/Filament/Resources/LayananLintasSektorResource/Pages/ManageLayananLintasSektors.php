<?php

namespace App\Filament\Resources\LayananLintasSektorResource\Pages;

use App\Filament\Resources\LayananLintasSektorResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;
use App\Filament\Resources\LayananLintasSektorResource\Actions\Template;
use App\Filament\Resources\LayananLintasSektorResource\Actions\Import;
use App\Filament\Resources\LayananLintasSektorResource\Actions\Export;
use Filament\Facades\Filament;

class ManageLayananLintasSektors extends ManageRecords
{
    protected static string $resource = LayananLintasSektorResource::class;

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
                ->modalHeading('Tambah Layanan Lintas Sektor')
                ->slideOver(),
        ]));
    }
}
