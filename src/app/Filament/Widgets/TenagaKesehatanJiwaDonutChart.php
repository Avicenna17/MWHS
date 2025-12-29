<?php

namespace App\Filament\Widgets;

use App\Models\TenagaKesehatanJiwa;
use Filament\Widgets\ChartWidget;

class TenagaKesehatanJiwaDonutChart extends ChartWidget
{
    protected static ?int $sort = 11;

    // lebar widget: 1 kolom (biar sejajar dengan chart Fasilitas Kesehatan)
    protected int|string|array $columnSpan = 1;

    public function getHeading(): ?string
    {
        return 'Tenaga Kesehatan Jiwa';
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $rows = TenagaKesehatanJiwa::query()
            ->selectRaw('nama_jenis, COUNT(*) as total')
            ->groupBy('nama_jenis')
            ->get();

        $labels = [];
        $data   = [];

        foreach ($rows as $row) {
            $labels[] = $row->nama_jenis ?? 'Tidak diketahui';
            $data[]   = $row->total;
        }

        // Peta warna berdasarkan nama_jenis
        // Sesuaikan dengan nilai sebenarnya di DB (dari form-mu:
        // 'Dokter Spesialis', 'Perawat Kesehatan Jiwa', 'Psikologi Klinis')
        $colorMap = [
            'psikologi klinis'        => '#3B82F6', // biru
            'perawat kesehatan jiwa'  => '#EF4444', // merah
            'dokter spesialis'        => '#F59E0B', // kuning
        ];

        $backgroundColors = [];

        foreach ($labels as $label) {
            $key = strtolower($label); // supaya tidak sensitif kapital
            $backgroundColors[] = $colorMap[$key] ?? '#6B7280'; // abu-abu default jika tidak ada di map
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label'           => 'Jumlah Nakes Jiwa',
                    'data'            => $data,
                    'backgroundColor' => $backgroundColors,
                    'borderWidth'     => 1,
                ],
            ],
        ];
    }
}
