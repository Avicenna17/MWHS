<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KomunitasResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // format Kab/Kota
        $kabKota = null;
        if ($this->lokasi) {
            $prefix = $this->lokasi->tipe == 0 ? 'Kota ' : 'Kab. ';
            $kabKota = $prefix . $this->lokasi->nama;
        }

        return [
            'id'              => $this->id,
            'nama'            => $this->nama,
            'lokasi_id'       => $this->lokasi_id,
            'tipe_layanan_id' => $this->tipe_layanan_id,
            'alamat_kontak'   => $this->alamat_kontak,

            'kab_kota'        => $kabKota,

            // ringkasan relasi (optional)
            'lokasi' => $this->whenLoaded('lokasi', function () {
                return [
                    'id'   => $this->lokasi->id,
                    'nama' => $this->lokasi->nama,
                    'tipe' => $this->lokasi->tipe,
                ];
            }),

            'tipe_layanan' => $this->whenLoaded('tipeLayanan', function () {
                return [
                    'id'   => $this->tipeLayanan->id,
                    'nama' => $this->tipeLayanan->nama,
                ];
            }),

            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
