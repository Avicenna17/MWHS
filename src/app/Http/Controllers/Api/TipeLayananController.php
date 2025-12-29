<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TipeLayanan\StoreTipeLayananRequest;
use App\Http\Requests\TipeLayanan\UpdateTipeLayananRequest;
use App\Http\Resources\TipeLayananResource;
use App\Models\TipeLayanan;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TipeLayananController extends Controller
{
    /**
     * GET /api/v1/tipe-layanans
     */
    public function index(Request $request)
    {
        $query = TipeLayanan::query()->latest();

        // Opsional: filter status via ?status=1 atau ?status=0
        if ($request->has('status')) {
            $query->where('status', (bool) $request->get('status'));
        }

        // Opsional: kalau mau ikut hitung relasi
        // $query->withCount(['layananLintasSektors', 'komunitas', 'hotlines']);

        $tipeLayanans = $query->paginate(
            perPage: $request->get('per_page', 15)
        );

        return TipeLayananResource::collection($tipeLayanans);
    }

    /**
     * POST /api/v1/tipe-layanans
     */
    public function store(StoreTipeLayananRequest $request)
    {
        $data = $request->validated();

        $tipeLayanan = TipeLayanan::create($data);

        return (new TipeLayananResource($tipeLayanan))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * GET /api/v1/tipe-layanans/{tipe_layanan}
     */
    public function show(TipeLayanan $tipe_layanan)
    {
        // Kalau mau ikut count relasi:
        // $tipe_layanan->loadCount(['layananLintasSektors', 'komunitas', 'hotlines']);

        return new TipeLayananResource($tipe_layanan);
    }

    /**
     * PUT/PATCH /api/v1/tipe-layanans/{tipe_layanan}
     */
    public function update(UpdateTipeLayananRequest $request, TipeLayanan $tipe_layanan)
    {
        $data = $request->validated();

        if (! empty($data)) {
            $tipe_layanan->fill($data);
            $tipe_layanan->save();
        }

        return new TipeLayananResource($tipe_layanan);
    }

    /**
     * DELETE /api/v1/tipe-layanans/{tipe_layanan}
     */
    public function destroy(TipeLayanan $tipe_layanan)
    {
        $tipe_layanan->delete();

        return response()->noContent();
    }
}
