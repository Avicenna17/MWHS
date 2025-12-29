<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LayananLintasSektorResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'nama'            => $this->nama,
            'pemilik_id'      => $this->pemilik_id,
            'lokasi_id'       => $this->lokasi_id,
            'tipe_layanan_id' => $this->tipe_layanan_id,
            'alamat_kontak'   => $this->alamat_kontak,

            // kab/kota terformat dari accessor di model
            'nama_kab_kota'   => $this->nama_kab_kota,

            // ringkasan relasi (optional, pakai whenLoaded supaya efisien)
            'pemilik' => $this->whenLoaded('pemilik', function () {
                return [
                    'id'   => $this->pemilik->id,
                    'nama' => $this->pemilik->nama,
                ];
            }),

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
