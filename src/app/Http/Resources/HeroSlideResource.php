<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class HeroSlideResource extends JsonResource
{
    /**
     * Bentuk JSON yang dikembalikan ke client.
     */
    public function toArray($request): array
    {
        return [
            'id'          => $this->id,
            'judul'       => $this->judul,
            'sub_judul'   => $this->sub_judul,
            'gambar'      => $this->gambar,      // path atau URL gambar
            'teks_tombol' => $this->teks_tombol,
            'url_tombol'  => $this->url_tombol,
            'urutan'      => $this->urutan,
            'aktif'       => $this->aktif,
            'created_at'  => $this->created_at?->toISOString(),
            'updated_at'  => $this->updated_at?->toISOString(),
        ];
    }
}
