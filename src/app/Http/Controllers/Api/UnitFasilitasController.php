<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UnitFasilitas\StoreUnitFasilitasRequest;
use App\Http\Requests\UnitFasilitas\UpdateUnitFasilitasRequest;
use App\Http\Resources\UnitFasilitasResource;
use App\Models\UnitFasilitas;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class UnitFasilitasController extends Controller
{
    /**
     * GET /api/v1/unit-fasilitas
     */
    public function index(Request $request)
    {
        $query = UnitFasilitas::query()->latest();

        // Opsional: filter status via ?status=1 atau ?status=0
        if ($request->has('status')) {
            $query->where('status', (bool) $request->get('status'));
        }

        $units = $query->paginate(
            perPage: $request->get('per_page', 15)
        );

        return UnitFasilitasResource::collection($units);
    }

    /**
     * POST /api/v1/unit-fasilitas
     */
    public function store(StoreUnitFasilitasRequest $request)
    {
        $data = $request->validated();

        $unit = UnitFasilitas::create($data);

        return (new UnitFasilitasResource($unit))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * GET /api/v1/unit-fasilitas/{unit_fasilita}
     */
    public function show(UnitFasilitas $unit_fasilita)
    {
        return new UnitFasilitasResource($unit_fasilita);
    }

    /**
     * PUT/PATCH /api/v1/unit-fasilitas/{unit_fasilita}
     */
    public function update(UpdateUnitFasilitasRequest $request, UnitFasilitas $unit_fasilita)
    {
        $data = $request->validated();

        if (! empty($data)) {
            $unit_fasilita->fill($data);
            $unit_fasilita->save();
        }

        return new UnitFasilitasResource($unit_fasilita);
    }

    /**
     * DELETE /api/v1/unit-fasilitas/{unit_fasilita}
     */
    public function destroy(UnitFasilitas $unit_fasilita)
    {
        $unit_fasilita->delete();

        return response()->noContent();
    }
}
