<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;

class TenkesTemplateExport implements FromArray
{
    public function array(): array
    {
        return [[
            'bio_id',
            'nama_lengkap',
            'kode_prov',
            'nama_prov',
            'kode_kab',
            'nama_kab',
            'kode_kec',
            'nama_kec',
            'kode_desa',
            'nama_desa',
            'id_fasyankes',
            'kode_fasyankes',
            'kode_fasyankes_baru',
            'nama_fasyankes',
            'tipe_fasyankes',
            'tingkatan_fasyankes',
            'jenis_fasyankes',
            'pemilik_fasyankes_id',
            'status_aktif_fasyankes_teks',
            'id_kategori_sdmk',
            'kategori_sdmk',
            'id_rumpun_sdmk',
            'rumpun_sdmk',
            'grup_sdmk',
            'id_jenis',
            'nama_jenis',
            'id_sdmk',
            'nomenklatur',
            'grup_status',
            'status_kepeg',
            'jenis_kelamin',
            'domisili_individu',
            'status_str',
            'status_sip',
            'alamat',
        ]];
    }
}
