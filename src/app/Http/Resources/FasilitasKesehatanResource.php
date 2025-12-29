<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FasilitasKesehatanResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->id,
            'id_organisasi'      => $this->id_organisasi,
            'kode_fasilitas'     => $this->kode_fasilitas,
            'nama_fasyankes'     => $this->nama_fasyankes,
            'unit_fasilitas_id'  => $this->unit_fasilitas_id,
            'lokasi_id'          => $this->lokasi_id,
            'status_verifikasi'  => $this->status_verifikasi,

            // Relasi ringkas:
            'unit_fasilitas' => $this->whenLoaded('unitFasilitas', function () {
                return [
                    'id'   => $this->unitFasilitas->id,
                    'nama' => $this->unitFasilitas->nama,
                ];
            }),

            'lokasi' => $this->whenLoaded('lokasi', function () {
                return [
                    'id'       => $this->lokasi->id,
                    'nama'     => $this->lokasi->nama,
                    'tipe'     => $this->lokasi->tipe,
                    'tipe_label' => $this->lokasi->tipe == 0 ? 'Kota' : 'Kabupaten',
                    'formatted'=> $this->formatted_lokasi,
                ];
            }),

            'formatted_lokasi' => $this->formatted_lokasi,
            'terakhir_update'  => $this->terakhir_update,

            'created_at'       => $this->created_at?->toISOString(),
            'updated_at'       => $this->updated_at?->toISOString(),
        ];
    }
}
