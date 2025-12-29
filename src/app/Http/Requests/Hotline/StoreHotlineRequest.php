<?php

namespace App\Http\Requests\Hotline;

use Illuminate\Foundation\Http\FormRequest;

class StoreHotlineRequest extends FormRequest
{
    public function authorize(): bool
    {
        // nanti bisa diganti hanya admin
        return true;
    }

    public function rules(): array
    {
        return [
            'nama'            => ['required', 'string', 'max:255'],
            'lokasi_id'       => ['required', 'integer', 'exists:lokasis,id'],
            'provider_id'     => ['required', 'integer', 'exists:fasilitas_kesehatans,id'],
            'nomor'           => ['required', 'string', 'max:50'],
            'tipe_layanan_id' => ['required', 'integer', 'exists:tipe_layanans,id'],
        ];
    }
}
