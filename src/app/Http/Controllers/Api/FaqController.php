<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Faq\StoreFaqRequest;
use App\Http\Requests\Faq\UpdateFaqRequest;
use App\Http\Resources\FaqResource;
use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FaqController extends Controller
{
    /**
     * GET /api/v1/faqs
     *
     * Query:
     *  - only_active (bool, default true) -> kalau true hanya ambil FAQ aktif
     */
    public function index(Request $request)
    {
        $query = Faq::query();

        // secara default hanya FAQ aktif yang keluar
        $onlyActive = $request->has('only_active')
            ? $request->boolean('only_active')
            : true;

        if ($onlyActive) {
            $query->where('aktif', true);
        }

        $faqs = $query
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        return FaqResource::collection($faqs);
    }

    /**
     * POST /api/v1/faqs
     */
    public function store(StoreFaqRequest $request)
    {
        $data = $request->validated();

        $faq = Faq::create($data);

        return (new FaqResource($faq))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * GET /api/v1/faqs/{faq}
     */
    public function show(Faq $faq)
    {
        return new FaqResource($faq);
    }

    /**
     * PUT/PATCH /api/v1/faqs/{faq}
     */
    public function update(UpdateFaqRequest $request, Faq $faq)
    {
        $data = $request->validated();

        $faq->fill($data);
        $faq->save();

        return new FaqResource($faq);
    }

    /**
     * DELETE /api/v1/faqs/{faq}
     */
    public function destroy(Faq $faq)
    {
        $faq->delete();

        return response()->noContent();
    }
}
