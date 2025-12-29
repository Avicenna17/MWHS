<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Artikel\StoreArtikelRequest;
use App\Http\Requests\Artikel\UpdateArtikelRequest;
use App\Http\Resources\ArtikelResource;
use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ArtikelController extends Controller
{
    /**
     * GET /api/v1/artikels
     *
     * Query:
     *  - per_page (int, default 15)
     *  - publik   (true/false) -> filter artikel publik/non-publik
     *  - search   (string) -> cari di judul & ringkasan
     */
    public function index(Request $request)
    {
        $query = Artikel::query();

        if ($request->has('publik')) {
            $query->where('publik', filter_var($request->get('publik'), FILTER_VALIDATE_BOOLEAN));
        }

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('ringkasan', 'like', "%{$search}%");
            });
        }

        $artikels = $query
            ->latest('terbit')
            ->paginate($request->get('per_page', 15));

        return ArtikelResource::collection($artikels);
    }

    /**
     * POST /api/v1/artikels
     */
    public function store(StoreArtikelRequest $request)
    {
        $data = $request->validated();

        $artikel = Artikel::create($data);

        return (new ArtikelResource($artikel))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * GET /api/v1/artikels/{artikel}
     */
    public function show(Artikel $artikel)
    {
        return new ArtikelResource($artikel);
    }

    /**
     * PUT/PATCH /api/v1/artikels/{artikel}
     */
    public function update(UpdateArtikelRequest $request, Artikel $artikel)
    {
        $data = $request->validated();

        $artikel->fill($data);
        $artikel->save();

        return new ArtikelResource($artikel);
    }

    /**
     * DELETE /api/v1/artikels/{artikel}
     */
    public function destroy(Artikel $artikel)
    {
        $artikel->delete();

        return response()->noContent();
    }
}
