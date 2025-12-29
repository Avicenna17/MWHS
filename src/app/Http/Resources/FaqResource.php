<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FaqResource extends JsonResource
{
    /**
     * @OA\Schema(
     *   schema="FaqResource",
     *   @OA\Property(property="id", type="integer"),
     *   @OA\Property(property="pertanyaan", type="string"),
     *   @OA\Property(property="jawaban", type="string"),
     *   @OA\Property(property="urutan", type="integer"),
     *   @OA\Property(property="aktif", type="boolean"),
     *   @OA\Property(property="created_at", type="string", format="date-time"),
     *   @OA\Property(property="updated_at", type="string", format="date-time")
     * )
     */
    public function toArray($request): array
    {
        return [
            'id'         => $this->id,
            'pertanyaan' => $this->pertanyaan,
            'jawaban'    => $this->jawaban,
            'urutan'     => $this->urutan,
            'aktif'      => $this->aktif,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
