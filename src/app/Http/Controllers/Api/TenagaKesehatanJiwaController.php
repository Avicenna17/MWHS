<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TenagaKesehatanJiwa\StoreTenagaKesehatanJiwaRequest;
use App\Http\Requests\TenagaKesehatanJiwa\UpdateTenagaKesehatanJiwaRequest;
use App\Http\Resources\TenagaKesehatanJiwaResource;
use App\Models\TenagaKesehatanJiwa;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class TenagaKesehatanJiwaController extends Controller
{
    /**
     * GET /api/v1/tenaga-kesehatan-jiwas
     */
    public function index(Request $request)
    {
        $query = TenagaKesehatanJiwa::query();

        // ========= ambil param aman =========
        $statusVer     = $request->query('status_verifikasi');
        $idFasy        = $request->query('id_fasyankes');
        $namaFasy      = trim((string) $request->query('nama_fasyankes', ''));
        $namaKab       = trim((string) $request->query('nama_kab', ''));
        $tipeFasyankes = trim((string) $request->query('tipe_fasyankes', ''));

        $jenis   = $request->query('jenis'); // tenaga_medis|tenaga_kesehatan|fasyankes
        $tipe    = $request->query('tipe');  // nama|str|reg
        $keyword = trim((string) $request->query('q', ''));

        $searchOld = trim((string) $request->query('search', ''));

        $perPage = (int) $request->query('per_page', 15);
        $perPage = max(1, min(100, $perPage));

        // ========= filter umum =========
        if ($statusVer !== null && $statusVer !== '') {
            if ($statusVer === '1' || $statusVer === 1) {
                $query->where('status_verifikasi', 1);
            } elseif ($statusVer === '0' || $statusVer === 0) {
                $query->where('status_verifikasi', 0);
            }
        }

        if ($idFasy !== null && $idFasy !== '' && is_numeric($idFasy)) {
            $query->where('id_fasyankes', (int) $idFasy);
        }

        if ($namaFasy !== '') {
            $query->where('nama_fasyankes', 'like', "%{$namaFasy}%");
        }

        // NOTE: nama_kab bisa berisi angka "15" (id lokasi) ATAU teks.
        // Untuk filter nama kab di layanan: kalau user kirim teks, cari yang teks.
        if ($namaKab !== '') {
            $query->where('nama_kab', 'like', "%{$namaKab}%");
        }

        // filter tipe fasyankes (untuk Praktik Mandiri di halaman layanan)
        if ($tipeFasyankes !== '') {
            $query->where('tipe_fasyankes', $tipeFasyankes);
        }

        // ========= mode cek data =========
        $cekDataMode = ($jenis !== null && $jenis !== '') || ($tipe !== null && $tipe !== '') || ($keyword !== '');

        if ($cekDataMode) {
            if ($keyword === '' || !$tipe) {
                $query->whereRaw('1=0');
            } else {
                if ($jenis === 'tenaga_medis') {
                    $query->where(function ($w) {
                        $w->where('kategori_sdmk', 'like', '%TENAGA MEDIS%')
                            ->orWhere('kategori_sdmk', 'like', '%DOKTER%');
                    });
                } elseif ($jenis === 'tenaga_kesehatan') {
                    $query->where(function ($w) {
                        $w->where('kategori_sdmk', 'like', '%TENAGA KESEHATAN%')
                            ->orWhere('kategori_sdmk', 'like', '%NAKES%');
                    });
                } elseif ($jenis === 'fasyankes') {
                    $query->whereNotNull('jenis_fasyankes')->where('jenis_fasyankes', '!=', '');
                }

                if ($tipe === 'nama') {
                    $query->where(function ($w) use ($keyword) {
                        $w->where('nama_lengkap', 'like', "%{$keyword}%")
                            ->orWhere('nama_fasyankes', 'like', "%{$keyword}%");
                    });
                } elseif ($tipe === 'str') {
                    $query->where('status_str', 'like', "%{$keyword}%");
                } elseif ($tipe === 'reg') {
                    if (!ctype_digit($keyword)) $query->whereRaw('1=0');
                    else $query->whereKey((int) $keyword);
                } else {
                    $query->whereRaw('1=0');
                }
            }
        } else {
            if ($searchOld !== '') {
                $query->where(function ($q) use ($searchOld) {
                    $q->where('nama_lengkap', 'like', "%{$searchOld}%")
                        ->orWhere('nama_fasyankes', 'like', "%{$searchOld}%")
                        ->orWhere('nomenklatur', 'like', "%{$searchOld}%")
                        ->orWhere('domisili_individu', 'like', "%{$searchOld}%")
                        ->orWhere('status_str', 'like', "%{$searchOld}%")
                        ->orWhere('nama_kab', 'like', "%{$searchOld}%");
                });
            }
        }

        // ========= JOIN lokasis untuk label kab/kota =========
        // join hanya jika nama_kab numeric
        $query->leftJoin('lokasis as lk', function ($join) {
            $join->on('lk.id', '=', DB::raw("CAST(tenaga_kesehatan_jiwas.nama_kab AS UNSIGNED)"))
                ->whereRaw("tenaga_kesehatan_jiwas.nama_kab REGEXP '^[0-9]+$'");
        });

        $query->select([
            'tenaga_kesehatan_jiwas.id',
            'tenaga_kesehatan_jiwas.kategori_sdmk',
            'tenaga_kesehatan_jiwas.nama_lengkap',
            'tenaga_kesehatan_jiwas.nama_kab',
            'tenaga_kesehatan_jiwas.nama_fasyankes',
            'tenaga_kesehatan_jiwas.jenis_fasyankes',
            'tenaga_kesehatan_jiwas.tipe_fasyankes',     // << penting untuk layanan
            'tenaga_kesehatan_jiwas.status_verifikasi',  // << penting untuk layanan
            'tenaga_kesehatan_jiwas.status_str',
            'tenaga_kesehatan_jiwas.status_sip',
            'tenaga_kesehatan_jiwas.alamat',
            'tenaga_kesehatan_jiwas.created_at',
            'tenaga_kesehatan_jiwas.updated_at',
        ])->addSelect(DB::raw("
            CASE
                WHEN lk.id IS NULL THEN tenaga_kesehatan_jiwas.nama_kab
                WHEN lk.tipe = 0 THEN CONCAT('KAB. ', lk.nama)
                ELSE CONCAT('KOTA ', lk.nama)
            END AS nama_kab_label
        "));

        $query->orderByDesc('tenaga_kesehatan_jiwas.id');

        $items = $query->paginate($perPage);

        // PENTING: pastikan Resource mengirim nama_kab_label juga.
        return TenagaKesehatanJiwaResource::collection($items);
    }

    /**
     * POST /api/v1/tenaga-kesehatan-jiwas
     */
    public function store(StoreTenagaKesehatanJiwaRequest $request)
    {
        $data = $request->validated();

        // Deteksi apakah request ini dari admin (login via sanctum)
        $user = $request->user(); // null kalau public
        $isAdmin = $user && $user->hasAnyRole(['Master Admin', 'Sentra Admin']);

        if (! $isAdmin) {
            // Public registrasi: selalu belum terverifikasi
            $data['status_verifikasi'] = false;
        } else {
            // Admin create: jika tidak diisi, default true
            $data['status_verifikasi'] = $data['status_verifikasi'] ?? true;
        }

        $tenaga = TenagaKesehatanJiwa::create($data);

        return (new TenagaKesehatanJiwaResource($tenaga))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * GET /api/v1/tenaga-kesehatan-jiwas/{tenaga_kesehatan_jiwa}
     */
    public function show(TenagaKesehatanJiwa $tenaga_kesehatan_jiwa)
    {
        return new TenagaKesehatanJiwaResource($tenaga_kesehatan_jiwa);
    }

    /**
     * PUT/PATCH /api/v1/tenaga-kesehatan-jiwas/{tenaga_kesehatan_jiwa}
     */
    public function update(UpdateTenagaKesehatanJiwaRequest $request, TenagaKesehatanJiwa $tenaga_kesehatan_jiwa)
    {
        $data = $request->validated();

        if (! empty($data)) {
            $tenaga_kesehatan_jiwa->fill($data);
            $tenaga_kesehatan_jiwa->save();
        }

        return new TenagaKesehatanJiwaResource($tenaga_kesehatan_jiwa);
    }

    /**
     * DELETE /api/v1/tenaga-kesehatan-jiwas/{tenaga_kesehatan_jiwa}
     */
    public function destroy(TenagaKesehatanJiwa $tenaga_kesehatan_jiwa)
    {
        $tenaga_kesehatan_jiwa->delete();

        return response()->noContent();
    }
}
