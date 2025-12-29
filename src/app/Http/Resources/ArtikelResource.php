<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ArtikelResource extends JsonResource
{
    /**
     * @OA\Schema(
     *   schema="ArtikelResource",
     *   @OA\Property(property="id", type="integer"),
     *   @OA\Property(property="judul", type="string"),
     *   @OA\Property(property="slug", type="string"),
     *   @OA\Property(property="ringkasan", type="string", nullable=true),
     *   @OA\Property(property="konten", type="string"),
     *   @OA\Property(property="penulis", type="string"),
     *   @OA\Property(property="terbit", type="string", format="date-time", nullable=true),
     *   @OA\Property(property="terbit_formatted", type="string", nullable=true),
     *   @OA\Property(property="publik", type="boolean"),
     *   @OA\Property(property="created_at", type="string", format="date-time"),
     *   @OA\Property(property="updated_at", type="string", format="date-time")
     * )
     */
    public function toArray($request): array
    {
        return [
            'id'               => $this->id,
            'judul'            => $this->judul,
            'slug'             => $this->slug,
            'ringkasan'        => $this->ringkasan,
            'konten'           => $this->konten,
            'penulis'          => $this->penulis,
            'terbit'           => $this->terbit?->toISOString(),   // ISO 8601 untuk frontend
            'terbit_formatted' => $this->formatted_terbit,         // accessor di model
            'publik'           => $this->publik,
            'created_at'       => $this->created_at?->toISOString(),
            'updated_at'       => $this->updated_at?->toISOString(),
        ];
    }
}
