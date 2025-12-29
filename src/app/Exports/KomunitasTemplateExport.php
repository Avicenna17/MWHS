<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;

class KomunitasTemplateExport implements FromArray
{
    public function array(): array
    {
        return [[
            'nama',
            'kab / kota',
            'tipe layanan',
            'alamat kontak',
        ]];
    }
}
