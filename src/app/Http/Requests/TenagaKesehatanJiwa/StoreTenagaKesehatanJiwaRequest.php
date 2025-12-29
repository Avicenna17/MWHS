<?php

namespace App\Http\Requests\TenagaKesehatanJiwa;

use Illuminate\Foundation\Http\FormRequest;

class StoreTenagaKesehatanJiwaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // nanti bisa dibatasi hanya admin
    }

    public function rules(): array
    {
        return [
            'bio_id'        => ['nullable', 'string', 'max:255'],
            'nama_lengkap'  => ['required', 'string', 'max:255'],

            'kode_prov'     => ['sometimes', 'string', 'max:10'],
            'nama_prov'     => ['sometimes', 'string', 'max:255'],
            'kode_kab'      => ['sometimes', 'nullable', 'string', 'max:10'],
            'nama_kab'      => ['sometimes', 'nullable', 'string', 'max:255'],
            'kode_kec'      => ['sometimes', 'nullable', 'string', 'max:10'],
            'nama_kec'      => ['sometimes', 'nullable', 'string', 'max:255'],
            'kode_desa'     => ['sometimes', 'nullable', 'string', 'max:10'],
            'nama_desa'     => ['sometimes', 'nullable', 'string', 'max:255'],

            'id_fasyankes'          => ['sometimes', 'nullable', 'integer'],
            'kode_fasyankes'        => ['sometimes', 'nullable', 'string', 'max:255'],
            'kode_fasyankes_baru'   => ['sometimes', 'nullable', 'string', 'max:255'],
            'nama_fasyankes'        => ['sometimes', 'nullable', 'string', 'max:255'],
            'tipe_fasyankes'        => ['sometimes', 'nullable', 'string', 'max:255'],
            'tingkatan_fasyankes'   => ['sometimes', 'nullable', 'string', 'max:255'],
            'jenis_fasyankes'       => ['sometimes', 'nullable', 'string', 'max:255'],
            'pemilik_fasyankes_id'  => ['sometimes', 'nullable', 'integer'],
            'status_aktif_fasyankes_teks' => ['sometimes', 'string', 'max:255'],

            'id_kategori_sdmk'  => ['sometimes', 'string', 'max:50'],
            'kategori_sdmk'     => ['sometimes', 'string', 'max:255'],
            'id_rumpun_sdmk'    => ['sometimes', 'nullable', 'string', 'max:50'],
            'rumpun_sdmk'       => ['sometimes', 'nullable', 'string', 'max:255'],
            'grup_sdmk'         => ['sometimes', 'nullable', 'string', 'max:255'],

            'id_jenis'      => ['sometimes', 'nullable', 'string', 'max:50'],
            'nama_jenis'    => ['sometimes', 'nullable', 'string', 'max:255'],
            'id_sdmk'       => ['sometimes', 'nullable', 'string', 'max:255'],
            'nomenklatur'   => ['sometimes', 'nullable', 'string', 'max:255'],
            'grup_status'   => ['sometimes', 'nullable', 'string', 'max:255'],
            'status_kepeg'  => ['sometimes', 'nullable', 'string', 'max:255'],
            'jenis_kelamin' => ['sometimes', 'nullable', 'string', 'max:20'],

            'domisili_individu' => ['sometimes', 'nullable', 'string', 'max:255'],
            'status_str'        => ['sometimes', 'nullable', 'string', 'max:255'],
            'status_sip'        => ['sometimes', 'nullable', 'string', 'max:255'],
            'alamat'            => ['sometimes', 'nullable', 'string'],

            'status_verifikasi' => ['sometimes', 'boolean'],
        ];
    }
}
