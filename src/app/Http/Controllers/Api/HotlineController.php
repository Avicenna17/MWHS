<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Hotline\StoreHotlineRequest;
use App\Http\Requests\Hotline\UpdateHotlineRequest;
use App\Http\Resources\HotlineResource;
use App\Models\Hotline;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class HotlineController extends Controller
{
    /**
     * GET /api/v1/hotlines
     */
    public function index(Request $request)
    {
        $query = Hotline::query()
            ->with(['lokasi', 'provider', 'tipeLayanan'])
            ->latest();

        // Filter opsional
        if ($request->filled('lokasi_id')) {
            $query->where('lokasi_id', $request->get('lokasi_id'));
        }

        if ($request->filled('tipe_layanan_id')) {
            $query->where('tipe_layanan_id', $request->get('tipe_layanan_id'));
        }

        if ($request->filled('provider_id')) {
            $query->where('provider_id', $request->get('provider_id'));
        }

        // Pencarian nama / nomor
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nomor', 'like', "%{$search}%");
            });
        }

        $hotlines = $query->paginate(
            perPage: $request->get('per_page', 15)
        );

        return HotlineResource::collection($hotlines);
    }

    /**
     * POST /api/v1/hotlines
     */
    public function store(StoreHotlineRequest $request)
    {
        $data = $request->validated();

        $hotline = Hotline::create($data);
        $hotline->load(['lokasi', 'provider', 'tipeLayanan']);

        return (new HotlineResource($hotline))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * GET /api/v1/hotlines/{hotline}
     */
    public function show(Hotline $hotline)
    {
        $hotline->load(['lokasi', 'provider', 'tipeLayanan']);

        return new HotlineResource($hotline);
    }

    /**
     * PUT/PATCH /api/v1/hotlines/{hotline}
     */
    public function update(UpdateHotlineRequest $request, Hotline $hotline)
    {
        // ⬇️ versi simpel, langsung update
        $hotline->update($request->validated());

        $hotline->load(['lokasi', 'provider', 'tipeLayanan']);

        return new HotlineResource($hotline);
    }

    /**
     * DELETE /api/v1/hotlines/{hotline}
     */
    public function destroy(Hotline $hotline)
    {
        $hotline->delete();

        return response()->noContent();
    }
}
