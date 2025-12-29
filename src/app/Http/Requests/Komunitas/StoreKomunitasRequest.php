<?php

namespace App\Http\Requests\Komunitas;

use Illuminate\Foundation\Http\FormRequest;

class StoreKomunitasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // nanti bisa dibatasi hanya admin
    }

    public function rules(): array
    {
        return [
            'nama'            => ['required', 'string', 'max:255'],
            'lokasi_id'       => ['required', 'integer', 'exists:lokasis,id'],
            'tipe_layanan_id' => ['required', 'integer', 'exists:tipe_layanans,id'],
            'alamat_kontak'   => ['sometimes', 'nullable', 'string'],
        ];
    }
}
