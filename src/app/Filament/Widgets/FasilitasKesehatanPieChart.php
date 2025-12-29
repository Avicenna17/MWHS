<?php

namespace App\Filament\Widgets;

use App\Models\FasilitasKesehatan;
use Filament\Widgets\ChartWidget;

class FasilitasKesehatanPieChart extends ChartWidget
{
    // urutan di dashboard
    protected static ?int $sort = 10;

    // lebar widget: 1 kolom dari total 2 kolom grid → 2 widget bisa sejajar
    protected int|string|array $columnSpan = 1;

    public function getHeading(): ?string
    {
        return 'Fasilitas Kesehatan';
    }

    protected function getType(): string
    {
        return 'pie';
    }

    protected function getData(): array
    {
        // pastikan di model FasilitasKesehatan ada:
        // public function unitFasilitas() { return $this->belongsTo(UnitFasilitas::class, 'unit_fasilitas_id'); }

        $rows = FasilitasKesehatan::query()
            ->with('unitFasilitas')
            ->selectRaw('unit_fasilitas_id, COUNT(*) as total')
            ->groupBy('unit_fasilitas_id')
            ->get();

        $labels = [];
        $data   = [];

        foreach ($rows as $row) {
            $labels[] = $row->unitFasilitas->nama ?? 'Tidak diketahui';
            $data[]   = $row->total;
        }

        // Peta warna berdasarkan nama unit fasilitas
        // (sesuaikan dengan data unit_fasilitas.nama di tabel:
        // Rumah Sakit, Puskesmas, Klinik, Praktek Nakes Mandiri, Dinas Kesehatan,
        // Sarana Kefarmasian dan Alkes, dll.)
        $colorMap = [
            'rumah sakit'                   => '#10B981', // hijau
            'puskesmas'                     => '#3B82F6', // biru 
            'klinik'                        => '#F59E0B', // kuning
            'praktek nakes mandiri'         => '#EF4444', // merah
            'dinas kesehatan'               => '#8B5CF6', // ungu
            'sarana kefarmasian dan alkes'  => '#EC4899', // pink
        ];

        $backgroundColors = [];

        foreach ($labels as $label) {
            $key = strtolower($label); // supaya tidak sensitif kapital
            $backgroundColors[] = $colorMap[$key] ?? '#6B7280'; // abu-abu default
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label'           => 'Jumlah Fasyankes',
                    'data'            => $data,
                    'backgroundColor' => $backgroundColors,
                    'borderWidth'     => 1,
                ],
            ],
        ];
    }
}
