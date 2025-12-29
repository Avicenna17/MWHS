<?php

namespace App\Filament\Widgets;

use App\Models\Lokasi;
use App\Models\Hotline;
use App\Models\FasilitasKesehatan;
use App\Models\Komunitas;
use App\Models\LayananLintasSektor;
use App\Models\TenagaKesehatanJiwa;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;

class LokasiSummaryTable extends BaseWidget
{
    protected static ?int $sort = 20;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Ringkasan Data Kabupaten / Kota';
    /**
     * Basis data: tabel lokasis
     * - fasyankes_count   : lewat fasilitas_kesehatans.lokasi_id
     * - nakes_jiwa_count  : lewat tenaga_kesehatan_jiwas.nama_kab = lokasis.nama
     * - hotline_count     : lewat hotlines.lokasi_id
     */
    protected function getTableQuery(): Builder
    {
        return Lokasi::query()
            ->select('lokasis.*')
            // jumlah fasilitas kesehatan per lokasi
            ->selectSub(
                FasilitasKesehatan::selectRaw('COUNT(*)')
                    ->whereColumn('lokasi_id', 'lokasis.id'),
                'fasyankes_count'
            )
            // jumlah tenaga kesehatan jiwa per lokasi
            ->selectSub(
                TenagaKesehatanJiwa::selectRaw('COUNT(*)')
                    ->whereColumn('nama_kab', 'lokasis.nama'),
                'nakes_jiwa_count'
            )
            // jumlah komunitas per lokasi
            ->selectSub(
                Komunitas::selectRaw('COUNT(*)')
                    ->whereColumn('lokasi_id', 'lokasis.id'),
                'komunitas_count'
            )
            // jumlah layanan lintas sektor per lokasi
            ->selectSub(
                LayananLintasSektor::selectRaw('COUNT(*)')
                    ->whereColumn('lokasi_id', 'lokasis.id'),
                'layanan_lintas_sektor_count'
            )
            // jumlah hotline per lokasi
            ->selectSub(
                Hotline::selectRaw('COUNT(*)')
                    ->whereColumn('lokasi_id', 'lokasis.id'),
                'hotline_count'
            )
            ->where('status', true)
            ->orderBy('nama');
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('nama')
                ->label('Kab / Kota')
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('fasyankes_count')
                ->label('Fasyankes')
                ->sortable(),

            Tables\Columns\TextColumn::make('nakes_jiwa_count')
                ->label('Tenaga Kesehatan Jiwa')
                ->sortable(),

            Tables\Columns\TextColumn::make('komunitas_count')
                ->label('Komunitas')
                ->sortable(),

            Tables\Columns\TextColumn::make('layanan_lintas_sektor_count')
                ->label('Layanan Lintas Sektor')
                ->sortable(),

            Tables\Columns\TextColumn::make('hotline_count')
                ->label('Hotline')
                ->sortable(),
        ];
    }

    protected function getTableFilters(): array
    {
        return [
            Tables\Filters\SelectFilter::make('tahun')
                ->label('Tahun')
                ->options(
                    Lokasi::query()
                        ->selectRaw('YEAR(created_at) as tahun')
                        ->distinct()
                        ->orderByDesc('tahun')
                        ->pluck('tahun', 'tahun')
                )
                ->query(function (Builder $query, array $data) {
                    if (blank($data['value'])) {
                        return;
                    }

                    $tahun = $data['value'];

                    $query->where(function ($q) use ($tahun) {

                        $q->whereExists(function ($sub) use ($tahun) {
                            $sub->from('fasilitas_kesehatans')
                                ->whereColumn('lokasi_id', 'lokasis.id')
                                ->whereYear('created_at', $tahun);
                        })

                        ->orWhereExists(function ($sub) use ($tahun) {
                            $sub->from('komunitas')
                                ->whereColumn('lokasi_id', 'lokasis.id')
                                ->whereYear('created_at', $tahun);
                        })

                        ->orWhereExists(function ($sub) use ($tahun) {
                            $sub->from('hotlines')
                                ->whereColumn('lokasi_id', 'lokasis.id')
                                ->whereYear('created_at', $tahun);
                        });

                    });
                }),
        ];
    }
}
