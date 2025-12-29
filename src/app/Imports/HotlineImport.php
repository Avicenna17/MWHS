<?php

namespace App\Imports;

use App\Models\Hotline;
use App\Models\Lokasi;
use App\Models\TipeLayanan;
use App\Models\FasilitasKesehatan;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Exception;

class HotlineImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                // Ambil nilai kolom dari Excel
                $nama = $row['nama'] ?? null;
                $lokasiNama = $row['kab_kota'] ?? $row['lokasi'] ?? null;
                $providerNama = $row['provider'] ?? null;
                $nomor = $row['nomor'] ?? null;
                $tipeLayananNama = $row['tipe_layanan'] ?? null;

                // Validasi data kosong
                if (empty($nama) || empty($lokasiNama) || empty($providerNama) || empty($nomor) || empty($tipeLayananNama)) {
                    throw new Exception("Ada kolom kosong pada data: " . json_encode($row));
                }

                // Cari provider (wajib sudah ada)
                $provider = FasilitasKesehatan::where('nama_fasyankes', trim($providerNama))->first();
                if (!$provider) {
                    throw new Exception("Provider '{$providerNama}' tidak ditemukan di database. Tambahkan terlebih dahulu di menu Fasilitas Kesehatan sebelum import.");
                }

                // Proses lokasi
                $lokasiNamaTrim = trim(str_replace(['Kota ', 'Kab. '], '', $lokasiNama));
                $tipeLokasi = str_contains(strtolower($lokasiNama), 'kota') ? 0 : 1;

                $lokasi = Lokasi::firstOrCreate(
                    ['nama' => $lokasiNamaTrim],
                    ['tipe' => $tipeLokasi, 'created_at' => now(), 'updated_at' => now()]
                );

                // Proses tipe layanan (boleh dibuat baru jika belum ada)
                $tipeLayanan = TipeLayanan::firstOrCreate(
                    ['nama' => trim($tipeLayananNama)],
                    ['status' => 1, 'created_at' => now(), 'updated_at' => now()]
                );

                // Buat data hotline
                Hotline::create([
                    'nama' => trim($nama),
                    'lokasi_id' => $lokasi->id,
                    'provider_id' => $provider->id,
                    'nomor' => trim($nomor),
                    'tipe_layanan_id' => $tipeLayanan->id,
                ]);
            }
        });
    }
}
