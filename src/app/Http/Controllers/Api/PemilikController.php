<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pemilik\StorePemilikRequest;
use App\Http\Requests\Pemilik\UpdatePemilikRequest;
use App\Http\Resources\PemilikResource;
use App\Models\Pemilik;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PemilikController extends Controller
{
    /**
     * GET /api/v1/pemiliks
     */
    public function index(Request $request)
    {
        $query = Pemilik::query()->latest();

        // Opsional: filter status via ?status=1 atau ?status=0
        if ($request->has('status')) {
            $query->where('status', (bool) $request->get('status'));
        }

        $pemiliks = $query->paginate(
            perPage: $request->get('per_page', 15)
        );

        return PemilikResource::collection($pemiliks);
    }

    /**
     * POST /api/v1/pemiliks
     */
    public function store(StorePemilikRequest $request)
    {
        $data = $request->validated();

        $pemilik = Pemilik::create($data);

        return (new PemilikResource($pemilik))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * GET /api/v1/pemiliks/{pemilik}
     */
    public function show(Pemilik $pemilik)
    {
        return new PemilikResource($pemilik);
    }

    /**
     * PUT/PATCH /api/v1/pemiliks/{pemilik}
     */
    public function update(UpdatePemilikRequest $request, Pemilik $pemilik)
    {
        $data = $request->validated();

        if (! empty($data)) {
            $pemilik->fill($data);
            $pemilik->save();
        }

        return new PemilikResource($pemilik);
    }

    /**
     * DELETE /api/v1/pemiliks/{pemilik}
     */
    public function destroy(Pemilik $pemilik)
    {
        $pemilik->delete();

        return response()->noContent();
    }
}
