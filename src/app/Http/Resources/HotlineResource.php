<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HotlineResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $kabKota = null;
        if ($this->lokasi) {
            $prefix = $this->lokasi->tipe == 0 ? 'Kota ' : 'Kab. ';
            $kabKota = $prefix . $this->lokasi->nama;
        }

        return [
            'id'              => $this->id,
            'nama'            => $this->nama,
            'lokasi_id'       => $this->lokasi_id,
            'provider_id'     => $this->provider_id,
            'nomor'           => $this->nomor,
            'tipe_layanan_id' => $this->tipe_layanan_id,

            'kab_kota'        => $kabKota,
            'provider_nama'   => $this->provider?->nama_fasyankes,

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

            'provider' => $this->whenLoaded('provider', function () {
                return [
                    'id'           => $this->provider->id,
                    'nama_fasyankes' => $this->provider->nama_fasyankes,
                ];
            }),

            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
