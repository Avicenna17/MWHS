<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    /**
     * @OA\Schema(
     *   schema="MediaResource",
     *   @OA\Property(property="id", type="integer"),
     *   @OA\Property(property="judul", type="string"),
     *   @OA\Property(property="tipe", type="string", enum={"Gambar","Video","Infografis"}),
     *   @OA\Property(property="url", type="string"),
     *   @OA\Property(property="thumbnail_url", type="string", nullable=true),
     *   @OA\Property(property="deskripsi", type="string", nullable=true),
     *   @OA\Property(property="terbit", type="string", format="date-time", nullable=true),
     *   @OA\Property(property="publik", type="boolean"),
     *   @OA\Property(property="created_at", type="string", format="date-time"),
     *   @OA\Property(property="updated_at", type="string", format="date-time")
     * )
     */
    public function toArray($request): array
    {
        return [
            'id'            => $this->id,
            'judul'         => $this->judul,
            'tipe'          => $this->tipe,
            'url'           => $this->url,
            'thumbnail_url' => $this->thumbnail_url,
            'deskripsi'     => $this->deskripsi,
            'terbit'        => $this->terbit?->toISOString(),
            'publik'        => $this->publik,
            'created_at'    => $this->created_at?->toISOString(),
            'updated_at'    => $this->updated_at?->toISOString(),
        ];
    }
}
