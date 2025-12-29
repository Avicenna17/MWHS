<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ChatLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WhatsAppIncomingController extends Controller
{
    public function incoming(Request $request)
    {
        try {
            // 1) Validasi API KEY
            $apiKeyFromHeader = $request->header('X-API-KEY');
            $expectedKey = config('services.whatsapp_bot.key', env('WHATSAPP_BOT_API_KEY'));

            if (! $expectedKey || $apiKeyFromHeader !== $expectedKey) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 401);
            }

            // 2) Validasi payload (to dibuat opsional)
            $validated = $request->validate([
                'from'      => 'required|string',
                'body'      => 'required|string',
                'client_id' => 'required|string',
                'to'        => 'nullable|string',
                'timestamp' => 'nullable|integer',
                'hasMedia'  => 'nullable|boolean',
            ]);

            // 3) Normalisasi nomor WA (hapus @c.us)
            $nomorWa  = $this->normalizeWaJidToPhone($validated['from']);
            $clientId = $validated['client_id'];
            $incomingBody = $validated['body'];

            // 4) Ambil Chat berdasarkan nomor + client_id
            $chatLog = ChatLog::where('nomor_hp', $nomorWa)
                ->where(function ($q) use ($clientId) {
                    $q->where('client_id', $clientId)
                      ->orWhereNull('client_id');
                })
                ->latest()
                ->first();

            // 5) Bangun auto-reply
            $reply = $this->buildAutoReply($chatLog, $incomingBody, $clientId);

            // 6) Response ke Node.js (reply bisa null)
            return response()->json([
                'success' => true,
                'reply'   => $reply,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // validation error -> 422
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors'  => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            Log::error("WA Incoming Error: " . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Server error',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    // ==========================================================
    // NORMALISASI WA JID → Nomor HP (628xxxx)
    // ==========================================================
    protected function normalizeWaJidToPhone(string $jid): string
    {
        $phone = preg_replace('/@.+$/', '', $jid);
        $phone = preg_replace('/\D+/', '', $phone);

        if (str_starts_with($phone, '0')) {
            return '62' . substr($phone, 1);
        }

        if (str_starts_with($phone, '8')) {
            return '62' . $phone;
        }

        return $phone;
    }

    // ==========================================================
    // AUTO REPLY BERTAHAP (1 → 5) + KATA KUNCI /balas dan /lanjut
    // ==========================================================
    protected function buildAutoReply(?ChatLog $chatLog, string $incomingBody, string $clientId): ?string
    {
        // 0) Jika nomor tidak punya tiket curhat -> jangan auto-reply
        if (! $chatLog) {
            Log::info("WA Incoming: nomor tanpa tiket di client {$clientId}, diabaikan.");
            return null;
        }

        $incomingBody = trim(mb_strtolower($incomingBody));
        $step         = (int) ($chatLog->step ?? 1);

        // STEP 1: selalu balas otomatis pertama
        if ($step <= 1) {
            $reply =
                "Halo {$chatLog->nama},\n"
                . "Terima kasih sudah menghubungi {$chatLog->unit_sentra}.\n\n"
                . "ID Tiket: #{$chatLog->id}\n"
                . "Topik Curhat: {$chatLog->judul}\n\n"
                . "Pesan Anda sudah kami terima.\n\n"
                . "🔹 Untuk melanjutkan proses konseling dengan pertanyaan lanjutan dari sistem,\n"
                . "silakan ketik '/balas' kapan saja.\n"
                . "Setelah itu, sistem akan mengirimkan pertanyaan berikutnya secara otomatis.";

            $chatLog->step = 2;
            $chatLog->save();

            return $reply;
        }

        // STEP 2-5: wajib /balas atau /lanjut untuk lanjut
        if ($incomingBody !== '/balas' && $incomingBody !== '/lanjut') {
            return null;
        }

        switch ($step) {
            case 2:
                $reply =
                    "Sebelum kita mulai, saya ingin memahami kondisi Anda terlebih dahulu.\n"
                    . "Boleh saya tahu, sejak kapan Anda mulai merasakan hal ini?";
                break;

            case 3:
                $reply =
                    "Baik, terima kasih sudah bercerita.\n"
                    . "Apakah ada kejadian tertentu yang memicu kondisi tersebut?";
                break;

            case 4:
                $reply =
                    "Baik, terima kasih sudah menceritakannya.\n"
                    . "Bagaimana perasaan Anda hari ini? Apakah ada sesuatu yang membuatnya membaik atau memburuk?";
                break;

            case 5:
                $reply =
                    "Untuk membantu Anda lebih lanjut, saya akan menghubungkan Anda dengan pendamping di wilayah Anda.\n"
                    . "Mereka siap memberikan dukungan lanjutan sesuai kebutuhan Anda.\n\n"
                    . "Jika Anda ingin melanjutkan sesi konseling dengan pendamping/admin Bakorwil, silakan ketik '/lanjut'.";
                break;

            default:
                return null;
        }

        $chatLog->step = $step + 1;
        $chatLog->save();

        return $reply;
    }
}
