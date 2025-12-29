<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Media\StoreMediaRequest;
use App\Http\Requests\Media\UpdateMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class MediaController extends Controller
{
    /**
     * GET /api/v1/media
     *
     * Query:
     *  - only_publik (bool, default true) -> kalau true hanya media publik
     *  - tipe (string: Gambar|Video|Infografis) -> filter tipe media
     *  - per_page (int, default 15) -> pagination
     */
    public function index(Request $request)
    {
        $query = Media::query();

        // default: hanya media publik
        $onlyPublik = $request->has('only_publik')
            ? $request->boolean('only_publik')
            : true;

        if ($onlyPublik) {
            $query->where('publik', true);
        }

        if ($tipe = $request->get('tipe')) {
            $query->where('tipe', $tipe);
        }

        $media = $query
            ->latest('terbit')
            ->latest('id')
            ->paginate(
                perPage: (int) $request->get('per_page', 15)
            );

        return MediaResource::collection($media);
    }

    /**
     * POST /api/v1/media
     */
    public function store(StoreMediaRequest $request)
    {
        $data = $request->validated();

        $media = Media::create($data);

        return (new MediaResource($media))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * GET /api/v1/media/{media}
     */
    public function show(Media $media)
    {
        return new MediaResource($media);
    }

    /**
     * PUT/PATCH /api/v1/media/{media}
     */
    public function update(UpdateMediaRequest $request, Media $media)
    {
        $data = $request->validated();

        $media->fill($data);
        $media->save();

        return new MediaResource($media);
    }

    /**
     * DELETE /api/v1/media/{media}
     */
    public function destroy(Media $media)
    {
        $media->delete();

        return response()->noContent();
    }
}
