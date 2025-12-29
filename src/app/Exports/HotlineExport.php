<?php

namespace App\Exports;

use App\Models\Hotline;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class HotlineExport implements FromCollection, WithHeadings
{
    protected array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Hotline::with(['lokasi', 'provider', 'tipeLayanan']);

        // Filter pencarian
        if (!empty($this->filters['search'])) {
            $search = $this->filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhereHas('provider', fn($p) => $p->where('nama_fasyankes', 'like', "%{$search}%"))
                    ->orWhereHas('tipeLayanan', fn($t) => $t->where('nama', 'like', "%{$search}%"))
                    ->orWhereHas('lokasi', fn($l) => $l->where('nama', 'like', "%{$search}%"));
            });
        }

        // Filter kab/kota
        if (!empty($this->filters['kab_kota'])) {
            $query->whereHas('lokasi', fn($q) => $q->where('nama', $this->filters['kab_kota']));
        }

        // Filter tipe layanan
        if (!empty($this->filters['tipe_layanan'])) {
            $query->whereHas('tipeLayanan', fn($q) => $q->where('nama', $this->filters['tipe_layanan']));
        }

        return $query->get()->map(function ($item) {
            return [
                'Nama Hotline'     => $item->nama,
                'Kab / Kota'       => ($item->lokasi->tipe == 0 ? 'Kota ' : 'Kab. ') . $item->lokasi->nama,
                'Provider'         => $item->provider->nama_fasyankes ?? '-',
                'Nomor Hotline'    => $item->nomor,
                'Tipe Layanan'     => $item->tipeLayanan->nama ?? '-',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Nama Hotline',
            'Kab / Kota',
            'Provider',
            'Nomor Hotline',
            'Tipe Layanan',
        ];
    }
}
