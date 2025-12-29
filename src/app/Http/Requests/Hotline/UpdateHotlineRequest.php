<?php

namespace App\Http\Requests\Hotline;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHotlineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama'            => ['sometimes', 'string', 'max:255'],
            'lokasi_id'       => ['sometimes', 'integer', 'exists:lokasis,id'],
            'provider_id'     => ['sometimes', 'integer', 'exists:fasilitas_kesehatans,id'],
            'nomor'           => ['sometimes', 'string', 'max:50'],
            'tipe_layanan_id' => ['sometimes', 'integer', 'exists:tipe_layanans,id'],
        ];
    }
}
