<?php

namespace App\Filament\Resources\LayananLintasSektorResource\Actions;

use Filament\Actions\Action;
use Filament\Forms;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LintasExport;
use App\Models\LayananLintasSektor;
use App\Models\Lokasi;
use App\Models\TipeLayanan;

class Export
{
    public static function make(): Action
    {
        return Action::make('DataExport')
            ->label('Export Excel')
            ->icon('heroicon-o-arrow-down-on-square')
            ->color('success')
            ->modalHeading('Export Data Layanan Lintas Sektor')
            ->modalDescription('Gunakan filter di bawah untuk menyesuaikan data yang ingin diekspor.')
            ->form([
                // 🔍 Pencarian bebas
                Forms\Components\TextInput::make('search')
                    ->label('Cari Teks')
                    ->placeholder('nama / pemilik / tipe layanan / kabupaten-kota'),

                // 🏙️ Filter kab/kota dari tabel lokasi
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
                $export = new LintasExport($data);

                // Jalankan export
                $filename = 'export_layanan_lintas_sektor.' . $data['format'];

                // Eksekusi berdasarkan format
                if ($data['format'] === 'csv') {
                    return Excel::download($export, $filename, \Maatwebsite\Excel\Excel::CSV);
                }

                return Excel::download($export, $filename);
            });
    }
}
