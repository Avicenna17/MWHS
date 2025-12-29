<?php

namespace App\Filament\Resources\ArtikelResource\Pages;

use App\Filament\Resources\ArtikelResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageArtikels extends ManageRecords
{
    protected static string $resource = ArtikelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
            ->label('Tambah Artikel')
            ->modalHeading('Tambah Artikel Baru')
            ->slideOver(),
        ];
    }
}
