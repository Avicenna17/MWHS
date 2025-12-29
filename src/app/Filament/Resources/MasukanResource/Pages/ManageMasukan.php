<?php

namespace App\Filament\Resources\MasukanResource\Pages;

use App\Filament\Resources\MasukanResource;
use Filament\Resources\Pages\ManageRecords;

class ManageMasukan extends ManageRecords
{
    protected static string $resource = MasukanResource::class;

    protected function getHeaderActions(): array
    {
        // Tidak ada tombol Create/Edit/Delete
        return [];
    }
}
