<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TipeLayananResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'nama'       => $this->nama,
            'status'     => $this->status,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),

            // kalau suatu saat kamu mau load relasi:
            'layanan_lintas_sektors_count' => $this->whenCounted('layananLintasSektors'),
            'komunitas_count'              => $this->whenCounted('komunitas'),
            'hotlines_count'               => $this->whenCounted('hotlines'),
        ];
    }
}
