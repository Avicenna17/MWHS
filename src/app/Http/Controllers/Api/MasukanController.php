<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Masukan\StoreMasukanRequest;
use App\Http\Resources\MasukanResource;
use App\Models\Masukan;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class MasukanController extends Controller
{
    /**
     * GET /api/v1/masukan
     *
     * Untuk dipakai di admin panel / dashboard (via API).
     * Query:
     *  - per_page (int, default 15)
     */
    public function index(Request $request)
    {
        $masukan = Masukan::query()
            ->latest() // berdasarkan created_at
            ->paginate(
                perPage: (int) $request->get('per_page', 15)
            );

        return MasukanResource::collection($masukan);
    }

    /**
     * POST /api/v1/masukan
     *
     * Endpoint yang dipanggil oleh frontend publik (form "Masukan / Feedback").
     */
    public function store(StoreMasukanRequest $request)
    {
        $data = $request->validated();

        $masukan = Masukan::create($data);

        return (new MasukanResource($masukan))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * GET /api/v1/masukan/{masukan}
     *
     * Untuk lihat detail 1 masukan (kalau perlu di-embed ke frontend/admin).
     */
    public function show(Masukan $masukan)
    {
        return new MasukanResource($masukan);
    }

    /**
     * Kalau nanti mau hapus dari API:
     *
     * DELETE /api/v1/masukan/{masukan}
     *
     * public function destroy(Masukan $masukan)
     * {
     *     $masukan->delete();
     *     return response()->noContent();
     * }
     */
}
