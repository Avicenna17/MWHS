<?php

namespace App\Http\Requests\FasilitasKesehatan;

use Illuminate\Foundation\Http\FormRequest;

class StoreFasilitasKesehatanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // nanti bisa dibatasi hanya admin
    }

    public function rules(): array
    {
        return [
            'id_organisasi'    => ['nullable', 'string', 'max:255'],
            'kode_fasilitas'   => ['required', 'string', 'max:255', 'unique:fasilitas_kesehatans,kode_fasilitas'],
            'nama_fasyankes'   => ['required', 'string', 'max:255'],
            'unit_fasilitas_id'=> ['required', 'integer', 'exists:unit_fasilitas,id'],
            'lokasi_id'        => ['required', 'integer', 'exists:lokasis,id'],
            'status_verifikasi'=> ['sometimes', 'boolean'],
        ];
    }
}
