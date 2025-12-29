<?php

namespace App\Filament\Resources\KomunitasResource\Actions;

use Filament\Actions\Action;
use Filament\Forms;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\KomunitasExport;
use App\Models\Lokasi;
use App\Models\TipeLayanan;

class Export
{
    public static function make(): Action
    {
        return Action::make('KomunitasExport')
            ->label('Export Excel')
            ->icon('heroicon-o-arrow-down-on-square')
            ->color('success')
            ->modalHeading('Export Data Komunitas')
            ->modalDescription('Gunakan filter di bawah untuk menyesuaikan data komunitas yang ingin diekspor.')
            ->form([
                // 🔍 Filter pencarian teks
                Forms\Components\TextInput::make('search')
                    ->label('Cari Teks')
                    ->placeholder('nama / tipe layanan / kabupaten kota'),

                // 🏙️ Filter kabupaten / kota
                Forms\Components\Select::make('kab_kota')
                    ->label('Kab / Kota')
                    ->options(
                        Lokasi::all()->mapWithKeys(function ($lokasi) {
                            $prefix = $lokasi->tipe == 0 ? 'Kota ' : 'Kab. ';
                            return [$lokasi->nama => $prefix . $lokasi->nama];
                        })
                    )
                    ->searchable(),

                // 💼 Filter tipe layanan
                Forms\Components\Select::make('tipe_layanan')
                    ->label('Tipe Layanan')
                    ->options(
                        TipeLayanan::pluck('nama', 'nama')->toArray()
                    )
                    ->searchable(),

                // 📂 Format export
                Forms\Components\Select::make('format')
                    ->label('Format')
                    ->required()
                    ->options([
                        'xlsx' => 'Excel (.xlsx)',
                        'csv'  => 'CSV (.csv)',
                    ])
                    ->default('xlsx'),
            ])
            ->action(function (array $data) {
                // Buat instance export dengan filter dari form
                $export = new KomunitasExport($data);

                // Tentukan nama file
                $filename = 'export_komunitas.' . $data['format'];

                // Jalankan export berdasarkan format
                if ($data['format'] === 'csv') {
                    return Excel::download($export, $filename, \Maatwebsite\Excel\Excel::CSV);
                }

                return Excel::download($export, $filename);
            });
    }
}
