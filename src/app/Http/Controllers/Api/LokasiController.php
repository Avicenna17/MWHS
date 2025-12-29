<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Lokasi\StoreLokasiRequest;
use App\Http\Requests\Lokasi\UpdateLokasiRequest;
use App\Http\Resources\LokasiResource;
use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class LokasiController extends Controller
{
    /**
     * GET /api/v1/lokasis
     * Get all lokasi (untuk Menu Layanan)
     */
    public function index(Request $request)
    {
        $query = Lokasi::query()->latest();

        $lokasis = $query->paginate(
            perPage: (int) $request->get('per_page', 15)
        );

        return LokasiResource::collection($lokasis);
    }

    /**
     * GET /api/v1/lokasis/aktif
     * Get lokasi aktif saja (untuk Menu Curhat)
     */
    public function aktif(Request $request)
    {
        $query = Lokasi::aktif()->latest();

        $lokasis = $query->paginate(
            perPage: (int) $request->get('per_page', 15)
        );

        return LokasiResource::collection($lokasis);
    }

    /**
     * POST /api/v1/lokasis
     */
    public function store(StoreLokasiRequest $request)
    {
        $data = $request->validated();

        $lokasi = Lokasi::create($data);

        return (new LokasiResource($lokasi))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * GET /api/v1/lokasis/{lokasi}
     */
    public function show(Lokasi $lokasi)
    {
        return new LokasiResource($lokasi);
    }

    /**
     * PUT/PATCH /api/v1/lokasis/{lokasi}
     */
    public function update(UpdateLokasiRequest $request, Lokasi $lokasi)
    {
        $data = $request->validated();

        if (! empty($data)) {
            $lokasi->fill($data)->save();
        }

        return new LokasiResource($lokasi);
    }

    /**
     * DELETE /api/v1/lokasis/{lokasi}
     */
    public function destroy(Lokasi $lokasi)
    {
        $lokasi->delete();

        return response()->noContent();
    }
}

