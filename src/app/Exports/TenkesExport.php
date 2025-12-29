<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TenkesExport implements FromCollection, WithHeadings, WithMapping
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data;
    }

    /**
     * Tentukan urutan dan isi kolom yang diexport
     */
    public function map($row): array
    {
        return [
            $row->bio_id,
            $row->nama_lengkap,
            $row->kode_prov,
            $row->nama_prov,
            $row->kode_kab,
            $row->nama_kab,
            $row->kode_kec,
            $row->nama_kec,
            $row->kode_desa,
            $row->nama_desa,
            $row->id_fasyankes,
            $row->kode_fasyankes,
            $row->kode_fasyankes_baru,
            $row->nama_fasyankes,
            $row->tipe_fasyankes,
            $row->tingkatan_fasyankes,
            $row->jenis_fasyankes,
            $row->pemilik_fasyankes_id,
            $row->status_aktif_fasyankes_teks,
            $row->id_kategori_sdmk,
            $row->kategori_sdmk,
            $row->id_rumpun_sdmk,
            $row->rumpun_sdmk,
            $row->grup_sdmk,
            $row->id_jenis,
            $row->nama_jenis,
            $row->id_sdmk,
            $row->nomenklatur,
            $row->grup_status,
            $row->status_kepeg,
            $row->jenis_kelamin,
            $row->domisili_individu,
            $row->status_str,
            $row->status_sip,
            $row->alamat,
        ];
    }

    /**
     * Header kolom di file Excel
     */
    public function headings(): array
    {
        return [
            'Bio ID',
            'Nama Lengkap',
            'Kode Provinsi',
            'Nama Provinsi',
            'Kode Kabupaten',
            'Nama Kabupaten',
            'Kode Kecamatan',
            'Nama Kecamatan',
            'Kode Desa',
            'Nama Desa',
            'ID Fasyankes',
            'Kode Fasyankes',
            'Kode Fasyankes Baru',
            'Nama Fasyankes',
            'Tipe Fasyankes',
            'Tingkatan Fasyankes',
            'Jenis Fasyankes',
            'Pemilik Fasyankes ID',
            'Status Aktif Fasyankes',
            'ID Kategori SDMK',
            'Kategori SDMK',
            'ID Rumpun SDMK',
            'Rumpun SDMK',
            'Grup SDMK',
            'ID Jenis',
            'Nama Jenis',
            'ID SDMK',
            'Nomenklatur',
            'Grup Status',
            'Status Kepegawaian',
            'Jenis Kelamin',
            'Domisili Individu',
            'Status STR',
            'Status SIP',
            'Alamat',
        ];
    }
}
