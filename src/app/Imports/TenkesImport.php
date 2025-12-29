<?php

namespace App\Imports;

use App\Models\Lokasi;
use App\Models\TenagaKesehatanJiwa;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class TenkesImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Ambil nama kabupaten/kota dari Excel
        $rawNamaKab = strtoupper(trim($row['nama_kab'] ?? ''));
        if (empty($rawNamaKab)) {
            return null; // skip jika tidak ada
        }

        // Bersihkan simbol, titik, dan spasi berlebih
        $cleanNamaKab = preg_replace('/[^A-Z0-9\s\.]/', '', $rawNamaKab);
        $cleanNamaKab = preg_replace('/\s+/', ' ', $cleanNamaKab);
        $cleanNamaKab = trim(str_replace(['..', '. '], ['.', ''], $cleanNamaKab));

        // Deteksi tipe dan hapus awalan secara robust
        // dukung variasi: "KAB", "KAB.", "KABUPATEN", "KAB " atau terhubung seperti "KABPACITAN"
        if (preg_match('/^(KOTA\.?|KOTA)\s*/i', $cleanNamaKab)) {
            $tipe = 0;
            $namaBersih = preg_replace('/^(KOTA\.?|KOTA)\s*/i', '', $cleanNamaKab);
        } elseif (preg_match('/^(KABUPATEN|KAB\.?|KAB)\s*/i', $cleanNamaKab)) {
            $tipe = 1;
            $namaBersih = preg_replace('/^(KABUPATEN|KAB\.?|KAB)\s*/i', '', $cleanNamaKab);
        } else {
            // fallback jika tidak ada awalan, anggap kabupaten
            $tipe = 1;
            $namaBersih = $cleanNamaKab;
        }

        // Hilangkan titik/spasi di depan jika ada, dan normalisasi uppercase
        $namaBersih = ltrim($namaBersih, '. ');
        $namaBersih = strtoupper(trim($namaBersih));

        // Simpan ke tabel lokasis (unik berdasarkan nama + tipe)
        Lokasi::firstOrCreate(
            ['nama' => $namaBersih, 'tipe' => $tipe],
            ['status' => true]
        );

        // Simpan data ke tabel tenaga_kesehatan_jiwas
        return new TenagaKesehatanJiwa([
            'bio_id' => $row['bio_id'] ?? null,
            'nama_lengkap' => $row['nama_lengkap'] ?? null,
            'kode_prov' => $row['kode_prov'] ?? '35',
            'nama_prov' => strtoupper($row['nama_prov'] ?? 'JAWA TIMUR'),
            'kode_kab' => $row['kode_kab'] ?? null,
            // simpan nama_kab yang sudah dibersihkan/normalisasi agar konsisten dengan tabel lokasis
            'nama_kab' => $namaBersih,
            'kode_kec' => $row['kode_kec'] ?? null,
            'nama_kec' => strtoupper($row['nama_kec'] ?? null),
            'kode_desa' => $row['kode_desa'] ?? null,
            'nama_desa' => strtoupper($row['nama_desa'] ?? null),
            'id_fasyankes' => $row['id_fasyankes'] ?? null,
            'kode_fasyankes' => $row['kode_fasyankes'] ?? null,
            'kode_fasyankes_baru' => $row['kode_fasyankes_baru'] ?? null,
            'nama_fasyankes' => $row['nama_fasyankes'] ?? null,
            'tipe_fasyankes' => $row['tipe_fasyankes'] ?? null,
            'tingkatan_fasyankes' => $row['tingkatan_fasyankes'] ?? null,
            'jenis_fasyankes' => $row['jenis_fasyankes'] ?? null,
            'pemilik_fasyankes_id' => $row['pemilik_fasyankes_id'] ?? null,
            'status_aktif_fasyankes_teks' => $row['status_aktif_fasyankes_teks'] ?? 'AKTIF',
            'id_kategori_sdmk' => $row['id_kategori_sdmk'] ?? '1',
            'kategori_sdmk' => strtoupper($row['kategori_sdmk'] ?? 'TENAGA KESEHATAN'),
            'id_rumpun_sdmk' => $row['id_rumpun_sdmk'] ?? null,
            'rumpun_sdmk' => strtoupper($row['rumpun_sdmk'] ?? null),
            'grup_sdmk' => strtoupper($row['grup_sdmk'] ?? null),
            'id_jenis' => $row['id_jenis'] ?? null,
            'nama_jenis' => strtoupper($row['nama_jenis'] ?? null),
            'id_sdmk' => $row['id_sdmk'] ?? null,
            'nomenklatur' => strtoupper($row['nomenklatur'] ?? null),
            'grup_status' => strtoupper($row['grup_status'] ?? null),
            'status_kepeg' => strtoupper($row['status_kepeg'] ?? null),
            'jenis_kelamin' => strtoupper($row['jenis_kelamin'] ?? null),
            'domisili_individu' => strtoupper($row['domisili_individu'] ?? null),
            'status_str' => strtoupper($row['status_str'] ?? null),
            'status_sip' => strtoupper($row['status_sip'] ?? 'AKTIF'),
            'alamat' => strtoupper($row['alamat'] ?? null),
            'status_verifikasi' => true,
        ]);
    }
}
