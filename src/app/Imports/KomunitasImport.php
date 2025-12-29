<?php

namespace App\Imports;

use App\Models\Komunitas;
use App\Models\Lokasi;
use App\Models\TipeLayanan;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\DB;
use Exception;

class KomunitasImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                $nama = $row['nama'] ?? null;
                $lokasiNama = $row['kab_kota'] ?? $row['lokasi'] ?? null;
                $tipeNama = $row['tipe_layanan'] ?? null;
                $alamat_kontak = $row['alamat_kontak'] ?? null;

                if (empty($nama) || empty($lokasiNama) || empty($tipeNama) || empty($alamat_kontak)) {
                    throw new Exception("Ada kolom kosong pada data: " . json_encode($row));
                }

                $lokasiNamaTrim = trim(str_replace(['Kota ', 'Kab. '], '', $lokasiNama));
                $tipe = str_contains(strtolower($lokasiNama), 'kota') ? 0 : 1;

                $lokasi = Lokasi::firstOrCreate(
                    ['nama' => $lokasiNamaTrim],
                    ['tipe' => $tipe, 'created_at' => now(), 'updated_at' => now()]
                );

                $tipeLayanan = TipeLayanan::firstOrCreate(
                    ['nama' => trim($tipeNama)],
                    ['status' => 1, 'created_at' => now(), 'updated_at' => now()]
                );

                Komunitas::create([
                    'nama' => trim($nama),
                    'lokasi_id' => $lokasi->id,
                    'tipe_layanan_id' => $tipeLayanan->id,
                    'alamat_kontak' => trim($alamat_kontak),
                ]);
            }
        });
    }
}
