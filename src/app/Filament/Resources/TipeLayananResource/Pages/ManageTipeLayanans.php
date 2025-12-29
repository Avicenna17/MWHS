<?php

namespace App\Filament\Resources\TipeLayananResource\Pages;

use App\Filament\Resources\TipeLayananResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageTipeLayanans extends ManageRecords
{
    protected static string $resource = TipeLayananResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Data')
                ->modalHeading('Tambah Tipe Layanan')
                ->slideOver(), // agar CRUD modal, bukan halaman baru
        ];
    }
}
