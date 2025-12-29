<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class FaskesExport implements FromCollection, WithHeadings
{
    protected $collection;

    public function __construct(Collection $collection)
    {
        $this->collection = $collection;
    }

    public function collection()
    {
        return $this->collection->map(function ($item) {
            // Tentukan prefix kota/kab berdasarkan tipe (0 = kota, 1 = kabupaten)
            $prefix = $item->lokasi && $item->lokasi->tipe == 0 ? 'Kota ' : 'Kab. ';

            // Format lokasi lengkap + default provinsi
            $lokasiFormatted = null;
            if ($item->lokasi) {
                $lokasiFormatted = trim("{$prefix}{$item->lokasi->nama}, JAWA TIMUR");
            }

            return [
                'id_organisasi'   => $item->id_organisasi,
                'kode_fasilitas'  => $item->kode_fasilitas,
                'nama_fasyankes'  => $item->nama_fasyankes,
                'unit_fasilitas'  => optional($item->unitFasilitas)->nama,
                'lokasi'          => $lokasiFormatted,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID Organisasi',
            'Kode Fasilitas',
            'Nama Fasyankes',
            'Unit Fasilitas',
            'Lokasi',
        ];
    }
}
