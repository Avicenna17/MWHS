<?php

namespace App\Filament\Resources\TenagaKesehatanJiwaResource\Actions;

use Filament\Actions\Action;
use Filament\Forms;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TenkesExport;
use App\Models\Lokasi;
use App\Models\TenagaKesehatanJiwa;

class Export
{
    public static function make(): Action
    {
        return Action::make('DataExport')
            ->label('Export Excel')
            ->icon('heroicon-o-arrow-down-on-square')
            ->color('success')
            ->modalHeading('Export Excel')
            ->form([
                Forms\Components\TextInput::make('search')
                    ->label('Cari teks')
                    ->placeholder('nama/fasyankes/kabkota/provinsi'),

                // Use the lokasi->nama as the option value so it matches the
                // `nama_kab` column in the `tenaga_kesehatan_jiwas` table.
                Forms\Components\Select::make('kab_kota')
                    ->label('Kab/Kota')
                    ->options(
                        Lokasi::all()->mapWithKeys(function ($lokasi) {
                            $prefix = $lokasi->tipe == 0 ? 'Kota ' : 'Kab. ';
                            // return [value => label]
                            return [$lokasi->nama => $prefix . $lokasi->nama];
                        })
                    ),

                Forms\Components\Select::make('status_str')
                    ->label('Status STR')
                    ->options(
                        TenagaKesehatanJiwa::whereNotNull('status_str')
                            ->distinct()
                            ->pluck('status_str', 'status_str')
                            ->toArray()
                    ),

                Forms\Components\Select::make('status_sip')
                    ->label('Status SIP')
                    ->options(
                        TenagaKesehatanJiwa::whereNotNull('status_sip')
                            ->distinct()
                            ->pluck('status_sip', 'status_sip')
                            ->toArray()
                    ),

                Forms\Components\Select::make('kategori_sdmk')
                    ->label('Kategori SDMK')
                    ->options(
                        TenagaKesehatanJiwa::whereNotNull('kategori_sdmk')
                            ->distinct()
                            ->pluck('kategori_sdmk', 'kategori_sdmk')
                            ->toArray()
                    ),


                Forms\Components\Select::make('format')
                    ->label('Format')
                    ->required()
                    ->options([
                        'xlsx' => 'Excel (.xlsx)',
                        'csv' => 'CSV (.csv)',
                    ]),
            ])
            ->action(function (array $data) {
                $query = TenagaKesehatanJiwa::query();

                if (!empty($data['search'])) {
                    $query->where(function ($q) use ($data) {
                        // Use actual column names from the model/table
                        $q->where('nama_lengkap', 'like', "%{$data['search']}%")
                            ->orWhere('nama_fasyankes', 'like', "%{$data['search']}%")
                            ->orWhere('nama_kab', 'like', "%{$data['search']}%")
                            ->orWhere('nama_prov', 'like', "%{$data['search']}%");
                    });
                }

                if (!empty($data['kab_kota'])) {
                    // Filter by the kab/kota name (stored in `nama_kab`)
                    $query->where('nama_kab', $data['kab_kota']);
                }

                if (!empty($data['status_str'])) {
                    $query->where('status_str', $data['status_str']);
                }

                if (!empty($data['status_sip'])) {
                    $query->where('status_sip', $data['status_sip']);
                }

                if (!empty($data['kategori_sdmk'])) {
                    $query->where('kategori_sdmk', $data['kategori_sdmk']);
                }

                $fileName = 'export_tenaga_kesehatan_jiwa.' . $data['format'];

                return Excel::download(new TenkesExport($query->get()), $fileName);
            });
    }
}
