<?php

namespace App\Imports;

use App\Models\LayananLintasSektor;
use App\Models\Pemilik;
use App\Models\Lokasi;
use App\Models\TipeLayanan;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\DB;
use Exception;

class LintasImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                // Normalisasi key header agar lebih fleksibel
                $nama = $row['nama'] ?? null;
                $pemilikNama = $row['pemilik'] ?? null;
                $lokasiNama = $row['kab_kota'] ?? $row['lokasi'] ?? null;
                $tipeNama = $row['tipe_layanan'] ?? null;
                $alamat_kontak = $row['alamat_kontak'] ?? null;

                // Validasi: semua kolom wajib terisi
                if (empty($nama) || empty($pemilikNama) || empty($lokasiNama) || empty($tipeNama) || empty($alamat_kontak)) {
                    throw new Exception("Ada kolom kosong pada data: " . json_encode($row));
                }

                // Buat atau ambil data referensi
                $pemilik = Pemilik::firstOrCreate(
                    ['nama' => trim($pemilikNama)],
                    ['created_at' => now(), 'updated_at' => now()]
                );

                $lokasi = Lokasi::firstOrCreate(
                    ['nama' => trim($lokasiNama)],
                    ['created_at' => now(), 'updated_at' => now()]
                );

                $tipeLayanan = TipeLayanan::firstOrCreate(
                    ['nama' => trim($tipeNama)],
                    ['status' => 1, 'created_at' => now(), 'updated_at' => now()]
                );

                // Simpan data layanan lintas sektor
                LayananLintasSektor::create([
                    'nama' => trim($nama),
                    'pemilik_id' => $pemilik->id,
                    'lokasi_id' => $lokasi->id,
                    'tipe_layanan_id' => $tipeLayanan->id,
                    'alamat_kontak' => trim($alamat_kontak),
                ]);
            }
        });
    }
}
