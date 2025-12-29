<?php

namespace App\Imports;

use App\Models\FasilitasKesehatan;
use App\Models\Lokasi;
use App\Models\UnitFasilitas;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class FaskesImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $lokasiTeks = trim($row['lokasi'] ?? '');
        $lokasiId = null;

        if ($lokasiTeks) {
            $nama = strtoupper(Str::before($lokasiTeks, ','));
            $nama = str_replace(['KOTA', 'KAB.', 'KAB'], '', $nama);
            $nama = trim($nama);

            $lokasi = Lokasi::whereRaw('UPPER(nama) LIKE ?', ["%{$nama}%"])->first();
            if ($lokasi) {
                $lokasiId = $lokasi->id;
            }
        }

        $unitTeks = trim($row['unit_fasilitas'] ?? '');
        $unitId = null;

        if ($unitTeks) {
            $unit = UnitFasilitas::whereRaw('UPPER(nama) = ?', [strtoupper($unitTeks)])->first();
            if ($unit) {
                $unitId = $unit->id;
            }
        }

        return new FasilitasKesehatan([
            'id_organisasi'     => $row['id_organisasi'] ?? null,
            'kode_fasilitas'    => $row['kode_fasilitas'] ?? null,
            'nama_fasyankes'    => $row['nama_fasyankes'] ?? null,
            'unit_fasilitas_id' => $unitId, 
            'lokasi_id'         => $lokasiId,
            'status_verifikasi' => true,
        ]);
    }
}
