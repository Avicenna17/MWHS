<?php

namespace App\Http\Requests\FasilitasKesehatan;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFasilitasKesehatanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $faskes   = $this->route('fasilitas_kesehatan');
        $faskesId = $faskes?->id ?? $faskes;

        return [
            'id_organisasi'    => ['sometimes', 'nullable', 'string', 'max:255'],
            'kode_fasilitas'   => [
                'sometimes',
                'string',
                'max:255',
                'unique:fasilitas_kesehatans,kode_fasilitas,' . $faskesId,
            ],
            'nama_fasyankes'   => ['sometimes', 'string', 'max:255'],
            'unit_fasilitas_id'=> ['sometimes', 'integer', 'exists:unit_fasilitas,id'],
            'lokasi_id'        => ['sometimes', 'integer', 'exists:lokasis,id'],
            'status_verifikasi'=> ['sometimes', 'boolean'],
        ];
    }
}
