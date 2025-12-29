<?php

namespace App\Http\Requests\Lokasi;

use Illuminate\Foundation\Http\FormRequest;

class StoreLokasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Nanti kalau mau batasi hanya admin, bisa pakai Gate/Policy.
        return true;
    }

    public function rules(): array
    {
        return [
            'nama'   => ['required', 'string', 'max:255'],
            // 0 = Kota, 1 = Kabupaten
            'tipe'   => ['required', 'boolean'],
            'status' => ['sometimes', 'boolean'],
        ];
    }
}
