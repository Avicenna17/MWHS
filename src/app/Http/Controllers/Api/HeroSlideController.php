<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\HeroSlide\StoreHeroSlideRequest;
use App\Http\Requests\HeroSlide\UpdateHeroSlideRequest;
use App\Http\Resources\HeroSlideResource;
use App\Models\HeroSlide;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class HeroSlideController extends Controller
{
    /**
     * GET /api/v1/hero-slides
     *
     * Query:
     *  - only_aktif (bool, default true) -> kalau true, hanya slide aktif
     */
    public function index(Request $request)
    {
        $query = HeroSlide::query();

        // default: hanya slide aktif (untuk halaman depan)
        $onlyAktif = $request->has('only_aktif')
            ? $request->boolean('only_aktif')
            : true;

        if ($onlyAktif) {
            $query->where('aktif', true);
        }

        // biasa untuk hero slide tidak perlu paginate
        $slides = $query
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        return HeroSlideResource::collection($slides);
    }

    /**
     * POST /api/v1/hero-slides
     */
    public function store(StoreHeroSlideRequest $request)
    {
        $data = $request->validated();

        $slide = HeroSlide::create($data);

        return (new HeroSlideResource($slide))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * GET /api/v1/hero-slides/{hero_slide}
     */
    public function show(HeroSlide $heroSlide)
    {
        return new HeroSlideResource($heroSlide);
    }

    /**
     * PUT/PATCH /api/v1/hero-slides/{hero_slide}
     */
    public function update(UpdateHeroSlideRequest $request, HeroSlide $heroSlide)
    {
        $data = $request->validated();

        $heroSlide->fill($data);
        $heroSlide->save();

        return new HeroSlideResource($heroSlide);
    }

    /**
     * DELETE /api/v1/hero-slides/{hero_slide}
     */
    public function destroy(HeroSlide $heroSlide)
    {
        $heroSlide->delete();

        return response()->noContent();
    }
}
