<?php

namespace App\Filament\Resources\BidangKeahlianResource\Pages;

use App\Filament\Resources\BidangKeahlianResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageBidangKeahlians extends ManageRecords
{
    protected static string $resource = BidangKeahlianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Data')
                ->modalHeading('Tambah Bidang Keahlian')
                ->slideOver(),
        ];
    }
}
