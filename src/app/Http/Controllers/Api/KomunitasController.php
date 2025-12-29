<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Komunitas\StoreKomunitasRequest;
use App\Http\Requests\Komunitas\UpdateKomunitasRequest;
use App\Http\Resources\KomunitasResource;
use App\Models\Komunitas;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class KomunitasController extends Controller
{
    /**
     * GET /api/v1/komunitas
     */
    public function index(Request $request)
    {
        $query = Komunitas::query()
            ->with(['lokasi', 'tipeLayanan'])
            ->latest();

        // Filter opsional
        if ($request->filled('lokasi_id')) {
            $query->where('lokasi_id', $request->get('lokasi_id'));
        }

        if ($request->filled('tipe_layanan_id')) {
            $query->where('tipe_layanan_id', $request->get('tipe_layanan_id'));
        }

        // Pencarian nama komunitas
        if ($search = $request->get('search')) {
            $query->where('nama', 'like', "%{$search}%");
        }

        $items = $query->paginate(
            perPage: $request->get('per_page', 15)
        );

        return KomunitasResource::collection($items);
    }

    /**
     * POST /api/v1/komunitas
     */
    public function store(StoreKomunitasRequest $request)
    {
        $data = $request->validated();

        $komunitas = Komunitas::create($data);
        $komunitas->load(['lokasi', 'tipeLayanan']);

        return (new KomunitasResource($komunitas))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * GET /api/v1/komunitas/{komunitas}
     */
    public function show(Komunitas $komunitas)
    {
        $komunitas->load(['lokasi', 'tipeLayanan']);

        return new KomunitasResource($komunitas);
    }

    /**
     * PUT/PATCH /api/v1/komunitas/{komunitas}
     */
    public function update(UpdateKomunitasRequest $request, Komunitas $komunitas)
    {
        $data = $request->validated();

        if (! empty($data)) {
            $komunitas->fill($data);
            $komunitas->save();
        }

        $komunitas->load(['lokasi', 'tipeLayanan']);

        return new KomunitasResource($komunitas);
    }

    /**
     * DELETE /api/v1/komunitas/{komunitas}
     */
    public function destroy(Komunitas $komunitas)
    {
        $komunitas->delete();

        return response()->noContent();
    }
}
