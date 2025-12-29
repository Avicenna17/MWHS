<?php

namespace App\Exports;

use App\Models\LayananLintasSektor;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LintasExport implements FromCollection, WithHeadings, WithMapping
{
    protected $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    /**
     * Ambil data berdasarkan filter
     */
    public function collection()
    {
        $query = LayananLintasSektor::with(['pemilik', 'lokasi', 'tipeLayanan']);

        // 🔍 Filter pencarian bebas
        if (!empty($this->filters['search'])) {
            $keyword = $this->filters['search'];
            $query->where(function ($q) use ($keyword) {
                $q->where('nama', 'like', "%{$keyword}%")
                    ->orWhereHas('pemilik', fn($p) => $p->where('nama', 'like', "%{$keyword}%"))
                    ->orWhereHas('lokasi', fn($l) => $l->where('nama', 'like', "%{$keyword}%"))
                    ->orWhereHas('tipeLayanan', fn($t) => $t->where('nama', 'like', "%{$keyword}%"));
            });
        }

        // 🏙️ Filter kab/kota berdasarkan nama
        if (!empty($this->filters['kab_kota'])) {
            $query->whereHas('lokasi', function ($q) {
                $q->where('nama', $this->filters['kab_kota']);
            });
        }

        // 💼 Filter tipe layanan berdasarkan nama
        if (!empty($this->filters['tipe_layanan'])) {
            $query->whereHas('tipeLayanan', function ($q) {
                $q->where('nama', $this->filters['tipe_layanan']);
            });
        }

        return $query->get();
    }

    /**
     * Mapping setiap baris data agar aman dari null
     */
    public function map($item): array
    {
        $tipe = $item->lokasi?->tipe == 0 ? 'Kota' : 'Kab.';
        $lokasiNama = $item->lokasi?->nama ? "{$tipe} {$item->lokasi->nama}" : '-';

        return [
            $item->nama ?? '-',
            $item->pemilik?->nama ?? '-',
            $lokasiNama,
            $item->tipeLayanan?->nama ?? '-',
            $item->alamat_kontak ?? '-',
        ];
    }

    /**
     * Heading kolom pada file Excel
     */
    public function headings(): array
    {
        return [
            'Nama',
            'Pemilik',
            'Kab / Kota',
            'Tipe Layanan',
            'Alamat Kontak',
        ];
    }
}
