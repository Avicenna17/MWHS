<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TenagaKesehatanJiwaResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'bio_id'           => $this->bio_id,
            'nama_lengkap'     => $this->nama_lengkap,

            'kode_prov'        => $this->kode_prov,
            'nama_prov'        => $this->nama_prov,
            'kode_kab'         => $this->kode_kab,
            'nama_kab'         => $this->nama_kab,
            'kode_kec'         => $this->kode_kec,
            'nama_kec'         => $this->nama_kec,
            'kode_desa'        => $this->kode_desa,
            'nama_desa'        => $this->nama_desa,

            'id_fasyankes'     => $this->id_fasyankes,
            'kode_fasyankes'   => $this->kode_fasyankes,
            'kode_fasyankes_baru' => $this->kode_fasyankes_baru,
            'nama_fasyankes'   => $this->nama_fasyankes,
            'tipe_fasyankes'   => $this->tipe_fasyankes,
            'tingkatan_fasyankes' => $this->tingkatan_fasyankes,
            'jenis_fasyankes'  => $this->jenis_fasyankes,
            'pemilik_fasyankes_id' => $this->pemilik_fasyankes_id,
            'status_aktif_fasyankes_teks' => $this->status_aktif_fasyankes_teks,

            'id_kategori_sdmk' => $this->id_kategori_sdmk,
            'kategori_sdmk'    => $this->kategori_sdmk,
            'id_rumpun_sdmk'   => $this->id_rumpun_sdmk,
            'rumpun_sdmk'      => $this->rumpun_sdmk,
            'grup_sdmk'        => $this->grup_sdmk,

            'id_jenis'         => $this->id_jenis,
            'nama_jenis'       => $this->nama_jenis,
            'id_sdmk'          => $this->id_sdmk,
            'nomenklatur'      => $this->nomenklatur,
            'grup_status'      => $this->grup_status,
            'status_kepeg'     => $this->status_kepeg,
            'jenis_kelamin'    => $this->jenis_kelamin,

            'domisili_individu'=> $this->domisili_individu,
            'status_str'       => $this->status_str,
            'status_sip'       => $this->status_sip,
            'alamat'           => $this->alamat,

            'status_verifikasi'=> $this->status_verifikasi,

            'updated_at_formatted' => $this->updated_at_formatted,
            'created_at'           => $this->created_at?->toISOString(),
            'updated_at'           => $this->updated_at?->toISOString(),
        ];
    }
}
