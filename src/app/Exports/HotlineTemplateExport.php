<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;

class HotlineTemplateExport implements FromArray
{
    public function array(): array
    {
        return [[
            'nama',
            'kab / kota',
            'provider',
            'nomor',
            'tipe layanan',
        ]];
    }
}
