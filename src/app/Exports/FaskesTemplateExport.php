<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;

class FaskesTemplateExport implements FromArray
{
    public function array(): array
    {
        return [[
            'id_organisasi',
            'kode_fasilitas',
            'nama_fasyankes',
            'unit_fasilitas',
            'lokasi',
        ]];
    }
}
