<?php

namespace App\Filament\Resources\FasilitasKesehatanResource\Actions;

use Filament\Actions\Action;
use Filament\Forms;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\FaskesExport;
use App\Models\FasilitasKesehatan;
use App\Models\UnitFasilitas;
use App\Models\Lokasi;
use Filament\Notifications\Notification;

class Export
{
    public static function make(): Action
    {
        return Action::make('DataExport')
            ->label('Export Excel')
            ->icon('heroicon-o-arrow-down-on-square')
            ->color('success')
            ->modalHeading('Export Data Fasilitas Kesehatan')
            ->modalDescription('Gunakan filter di bawah untuk menyesuaikan data yang ingin diekspor.')
            ->form([
                // 🔍 Filter teks umum
                Forms\Components\TextInput::make('search')
                    ->label('Cari Teks')
                    ->placeholder('nama fasyankes / kode fasilitas / unit layanan / lokasi'),

                // 🏥 Filter unit fasilitas
                Forms\Components\Select::make('unit_fasilitas')
                    ->label('Unit Fasilitas')
                    ->options(
                        UnitFasilitas::pluck('nama', 'nama')->toArray()
                    )
                    ->searchable(),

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

                // 📂 Pilihan format export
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
                $query = FasilitasKesehatan::with(['unitFasilitas', 'lokasi']);

                // 🔍 Pencarian bebas di beberapa kolom
                if (!empty($data['search'])) {
                    $query->where(function ($q) use ($data) {
                        $search = $data['search'];
                        $q->where('nama_fasyankes', 'like', "%{$search}%")
                          ->orWhere('kode_fasilitas', 'like', "%{$search}%")
                          ->orWhereHas('unitFasilitas', function ($sub) use ($search) {
                              $sub->where('nama', 'like', "%{$search}%");
                          })
                          ->orWhereHas('lokasi', function ($sub) use ($search) {
                              $sub->where('nama', 'like', "%{$search}%");
                          });
                    });
                }

                // 🏥 Filter Unit Fasilitas
                if (!empty($data['unit_fasilitas'])) {
                    $query->whereHas('unitFasilitas', function ($q) use ($data) {
                        $q->where('nama', $data['unit_fasilitas']);
                    });
                }

                // 🏙️ Filter Kab/Kota
                if (!empty($data['kab_kota'])) {
                    $query->whereHas('lokasi', function ($q) use ($data) {
                        $q->where('nama', $data['kab_kota']);
                    });
                }

                $collection = $query->get();

                // ⚠️ Jika data kosong
                if ($collection->isEmpty()) {
                    Notification::make()
                        ->title('Data Kosong')
                        ->body('Tidak ada data yang sesuai filter yang dipilih.')
                        ->danger()
                        ->send();
                    return;
                }

                // 📦 Nama file hasil export
                $filename = 'export_fasilitas_kesehatan.' . $data['format'];

                // 🧾 Eksekusi export
                if ($data['format'] === 'csv') {
                    return Excel::download(new FaskesExport($collection), $filename, \Maatwebsite\Excel\Excel::CSV);
                }

                return Excel::download(new FaskesExport($collection), $filename);
            });
    }
}
