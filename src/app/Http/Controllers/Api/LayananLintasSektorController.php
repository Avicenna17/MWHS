<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LayananLintasSektor\StoreLayananLintasSektorRequest;
use App\Http\Requests\LayananLintasSektor\UpdateLayananLintasSektorRequest;
use App\Http\Resources\LayananLintasSektorResource;
use App\Models\LayananLintasSektor;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class LayananLintasSektorController extends Controller
{
    /**
     * GET /api/v1/layanan-lintas-sektors
     */
    public function index(Request $request)
    {
        $query = LayananLintasSektor::query()
            ->with(['pemilik', 'lokasi', 'tipeLayanan'])
            ->latest();

        // Filter opsional
        if ($request->filled('pemilik_id')) {
            $query->where('pemilik_id', $request->get('pemilik_id'));
        }

        if ($request->filled('lokasi_id')) {
            $query->where('lokasi_id', $request->get('lokasi_id'));
        }

        if ($request->filled('tipe_layanan_id')) {
            $query->where('tipe_layanan_id', $request->get('tipe_layanan_id'));
        }

        if ($search = $request->get('search')) {
            $query->where('nama', 'like', "%{$search}%");
        }

        $items = $query->paginate(
            perPage: $request->get('per_page', 15)
        );

        return LayananLintasSektorResource::collection($items);
    }

    /**
     * POST /api/v1/layanan-lintas-sektors
     */
    public function store(StoreLayananLintasSektorRequest $request)
    {
        $data = $request->validated();

        $item = LayananLintasSektor::create($data);
        $item->load(['pemilik', 'lokasi', 'tipeLayanan']);

        return (new LayananLintasSektorResource($item))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * GET /api/v1/layanan-lintas-sektors/{layanan_lintas_sektor}
     */
    public function show(LayananLintasSektor $layanan_lintas_sektor)
    {
        $layanan_lintas_sektor->load(['pemilik', 'lokasi', 'tipeLayanan']);

        return new LayananLintasSektorResource($layanan_lintas_sektor);
    }

    /**
     * PUT/PATCH /api/v1/layanan-lintas-sektors/{layanan_lintas_sektor}
     */
    public function update(UpdateLayananLintasSektorRequest $request, LayananLintasSektor $layanan_lintas_sektor)
    {
        $data = $request->validated();

        if (! empty($data)) {
            $layanan_lintas_sektor->fill($data);
            $layanan_lintas_sektor->save();
        }

        $layanan_lintas_sektor->load(['pemilik', 'lokasi', 'tipeLayanan']);

        return new LayananLintasSektorResource($layanan_lintas_sektor);
    }

    /**
     * DELETE /api/v1/layanan-lintas-sektors/{layanan_lintas_sektor}
     */
    public function destroy(LayananLintasSektor $layanan_lintas_sektor)
    {
        $layanan_lintas_sektor->delete();

        return response()->noContent();
    }
}
