<?php

namespace App\Filament\Resources\UnitFasilitasResource\Pages;

use App\Filament\Resources\UnitFasilitasResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageUnitFasilitas extends ManageRecords
{
    protected static string $resource = UnitFasilitasResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Data')
                ->modalHeading('Tambah Unit Fasilitas')
                ->slideOver(),
        ];
    }
}
