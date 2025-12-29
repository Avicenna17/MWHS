<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\BakorwilService;
use Illuminate\Http\Request;

class TeleponController extends Controller
{
    /**
     * Endpoint untuk menghasilkan link WA sesuai kabupaten/kota.
     *
     * GET /api/v1/telepon?kabupaten_kota=Kota%20Malang
     */
    public function telepon(Request $request, BakorwilService $bakorwilService)
    {
        // 1. Validasi input
        $validated = $request->validate([
            'kabupaten_kota' => 'required|string',
        ]);

        $kabupatenKota = $validated['kabupaten_kota'];

        // 2. Tentukan bakorwil sesuai kab/kota
        $bk = $bakorwilService->resolveByKabupaten($kabupatenKota);

        if (! $bk) {
            return response()->json([
                'success' => false,
                'message' => 'Kabupaten/Kota belum terdaftar dalam wilayah kerja Bakorwil.',
            ], 422);
        }

        // 3. Buat teks awal
        $text = urlencode(
            "Halo Admin {$bk['unit_sentra']}, saya ingin konsultasi via telepon."
        );

        // 4. Buat link WhatsApp
        $waLink = "https://wa.me/{$bk['wa_number']}?text={$text}";

        // 5. Return JSON
        return response()->json([
            'success' => true,
            'data' => [
                'unit_sentra'  => $bk['unit_sentra'],
                'wa_number'    => $bk['wa_number'],
                'wa_client_id' => $bk['wa_client_id'],
                'wa_link'      => $waLink,
            ],
        ]);
    }
}
