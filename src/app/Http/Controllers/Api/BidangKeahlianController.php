<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BidangKeahlian\StoreBidangKeahlianRequest;
use App\Http\Requests\BidangKeahlian\UpdateBidangKeahlianRequest;
use App\Http\Resources\BidangKeahlianResource;
use App\Models\BidangKeahlian;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BidangKeahlianController extends Controller
{
    /**
     * GET /api/v1/bidang-keahlians
     */
    public function index(Request $request)
    {
        $query = BidangKeahlian::query()->latest();

        // Opsional: filter status via ?status=1 atau ?status=0
        if ($request->has('status')) {
            $query->where('status', (bool) $request->get('status'));
        }

        $items = $query->paginate(
            perPage: $request->get('per_page', 15)
        );

        return BidangKeahlianResource::collection($items);
    }

    /**
     * POST /api/v1/bidang-keahlians
     */
    public function store(StoreBidangKeahlianRequest $request)
    {
        $data = $request->validated();

        $item = BidangKeahlian::create($data);

        return (new BidangKeahlianResource($item))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * GET /api/v1/bidang-keahlians/{bidang_keahlian}
     */
    public function show(BidangKeahlian $bidang_keahlian)
    {
        return new BidangKeahlianResource($bidang_keahlian);
    }

    /**
     * PUT/PATCH /api/v1/bidang-keahlians/{bidang_keahlian}
     */
    public function update(UpdateBidangKeahlianRequest $request, BidangKeahlian $bidang_keahlian)
    {
        $data = $request->validated();

        if (! empty($data)) {
            $bidang_keahlian->fill($data);
            $bidang_keahlian->save();
        }

        return new BidangKeahlianResource($bidang_keahlian);
    }

    /**
     * DELETE /api/v1/bidang-keahlians/{bidang_keahlian}
     */
    public function destroy(BidangKeahlian $bidang_keahlian)
    {
        $bidang_keahlian->delete();

        return response()->noContent();
    }
}
