<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ChatLog;
use App\Services\BakorwilService;
use Illuminate\Http\Request;

class CurhatController extends Controller
{
    public function store(Request $request, BakorwilService $bakorwilService)
    {
        // 1. Validasi input dari frontend
        $validated = $request->validate([
            'nama'           => 'required|string|max:255',
            'nomor_hp'       => 'required|string|max:20',
            'kabupaten_kota' => 'required|string',          // ⬅ tetap dipakai
            'judul'          => 'required|string|max:255',
            'keluhan'        => 'required|string',

            // optional field
            'jenis'      => 'sometimes|string|in:Konsultasi,Dukungan,Darurat',
            'pesan_awal' => 'sometimes|nullable|string',
        ]);

        // 2. Tentukan Bakorwil berdasarkan kabupaten/kota
        $bk = $bakorwilService->resolveByKabupaten($validated['kabupaten_kota']);

        if (! $bk) {
            return response()->json([
                'success' => false,
                'message' => 'Kabupaten/Kota belum terdaftar dalam wilayah kerja Bakorwil.',
            ], 422);
        }

        // 3. Bentuk pesan awal (kalau tidak dikirim dari frontend)
        $pesanAwal = $validated['pesan_awal']
            ?? "Nama: {$validated['nama']}\n"
             . "Kab/Kota: {$validated['kabupaten_kota']}\n"
             . "Keluhan: {$validated['keluhan']}";

        $jenis = $validated['jenis'] ?? 'Konsultasi';

        // 4. Simpan ke tabel chat_logs
        $chatLog = ChatLog::create([
            'nama'        => $validated['nama'],
            'nomor_hp'    => $this->normalizePhone($validated['nomor_hp']),
            'client_id'   => $bk['wa_client_id'] ?? null,
            'unit_sentra' => $bk['unit_sentra'],          // ⬅ dari service
            'judul'       => $validated['judul'],
            'jenis'       => $jenis,
            'keluhan'     => $validated['keluhan'],
            'pesan_awal'  => $pesanAwal,
            'prioritas'   => 'Sedang',                    // default
            'step'        => 1,                           // mulai dari step 1 auto-reply
        ]);

        // 5. Buat link WhatsApp untuk frontend
        $text = urlencode(
            "Halo Admin {$bk['unit_sentra']}, saya {$chatLog->nama}."
            . " ID tiket saya: {$chatLog->id}."
        );

        $waLink = "https://wa.me/{$bk['wa_number']}?text={$text}";

        return response()->json([
            'success' => true,
            'message' => 'Tiket curhat berhasil dibuat.',
            'data'    => [
                'id'           => $chatLog->id,
                'unit_sentra'  => $bk['unit_sentra'],
                'wa_link'      => $waLink,
                'wa_client_id' => $bk['wa_client_id'] ?? null, // kalau mau dipakai di bot
            ],
        ]);
    }

    /**
     * Normalisasi nomor HP ke format internasional sederhana.
     * Misal: 0812xxxx -> 62812xxxx, 8xxxxx -> 628xxxxx
     */
    protected function normalizePhone(string $phone): string
    {
        // buang karakter non-digit
        $phone = preg_replace('/\D+/', '', $phone);

        // 0812xxxx -> 62812xxxx
        if (str_starts_with($phone, '0')) {
            return '62' . substr($phone, 1);
        }

        // 812xxxx -> 62812xxxx
        if (str_starts_with($phone, '8')) {
            return '62' . $phone;
        }

        // kalau sudah 62xxxx atau format lain, biarkan
        return $phone;
    }
}
