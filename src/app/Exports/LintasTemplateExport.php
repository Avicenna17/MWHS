<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;

class LintasTemplateExport implements FromArray
{
    public function array(): array
    {
        return [[
            'nama',
            'pemilik',
            'kab / kota',
            'tipe layanan',
            'alamat kontak',
        ]];
    }
}
