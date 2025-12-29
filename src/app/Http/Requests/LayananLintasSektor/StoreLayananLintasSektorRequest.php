<?php

namespace App\Http\Requests\LayananLintasSektor;

use Illuminate\Foundation\Http\FormRequest;

class StoreLayananLintasSektorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // nanti bisa dibatasi hanya admin
    }

    public function rules(): array
    {
        return [
            'nama'            => ['required', 'string', 'max:255'],
            'pemilik_id'      => ['required', 'integer', 'exists:pemiliks,id'],
            'lokasi_id'       => ['required', 'integer', 'exists:lokasis,id'],
            'tipe_layanan_id' => ['required', 'integer', 'exists:tipe_layanans,id'],
            'alamat_kontak'   => ['sometimes', 'nullable', 'string'],
        ];
    }
}
