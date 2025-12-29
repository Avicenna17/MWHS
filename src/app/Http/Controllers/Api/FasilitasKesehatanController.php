<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\FasilitasKesehatan\StoreFasilitasKesehatanRequest;
use App\Http\Requests\FasilitasKesehatan\UpdateFasilitasKesehatanRequest;
use App\Http\Resources\FasilitasKesehatanResource;
use App\Models\FasilitasKesehatan;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FasilitasKesehatanController extends Controller
{
    /**
     * GET /api/v1/fasilitas-kesehatans
     */
    public function index(Request $request)
    {
        $query = FasilitasKesehatan::query()
            ->with(['unitFasilitas', 'lokasi'])
            ->latest();

        // Filter opsional:
        if ($request->filled('status_verifikasi')) {
            $query->where('status_verifikasi', (bool) $request->get('status_verifikasi'));
        }

        if ($request->filled('unit_fasilitas_id')) {
            $query->where('unit_fasilitas_id', $request->get('unit_fasilitas_id'));
        }

        if ($request->filled('lokasi_id')) {
            $query->where('lokasi_id', $request->get('lokasi_id'));
        }

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_fasyankes', 'like', "%{$search}%")
                  ->orWhere('kode_fasilitas', 'like', "%{$search}%")
                  ->orWhere('id_organisasi', 'like', "%{$search}%");
            });
        }

        $faskes = $query->paginate(
            perPage: $request->get('per_page', 15)
        );

        return FasilitasKesehatanResource::collection($faskes);
    }

    /**
     * POST /api/v1/fasilitas-kesehatans
     */
    public function store(StoreFasilitasKesehatanRequest $request)
    {
        $data = $request->validated();

        $faskes = FasilitasKesehatan::create($data);

        $faskes->load(['unitFasilitas', 'lokasi']);

        return (new FasilitasKesehatanResource($faskes))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * GET /api/v1/fasilitas-kesehatans/{fasilitas_kesehatan}
     */
    public function show(FasilitasKesehatan $fasilitas_kesehatan)
    {
        $fasilitas_kesehatan->load(['unitFasilitas', 'lokasi']);

        return new FasilitasKesehatanResource($fasilitas_kesehatan);
    }

    /**
     * PUT/PATCH /api/v1/fasilitas-kesehatans/{fasilitas_kesehatan}
     */
    public function update(UpdateFasilitasKesehatanRequest $request, FasilitasKesehatan $fasilitas_kesehatan)
    {
        $data = $request->validated();

        if (! empty($data)) {
            $fasilitas_kesehatan->fill($data);
            $fasilitas_kesehatan->save();
        }

        $fasilitas_kesehatan->load(['unitFasilitas', 'lokasi']);

        return new FasilitasKesehatanResource($fasilitas_kesehatan);
    }

    /**
     * DELETE /api/v1/fasilitas-kesehatans/{fasilitas_kesehatan}
     */
    public function destroy(FasilitasKesehatan $fasilitas_kesehatan)
    {
        $fasilitas_kesehatan->delete();

        return response()->noContent();
    }
}
