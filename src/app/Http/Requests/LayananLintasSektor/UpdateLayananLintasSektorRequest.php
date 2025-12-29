<?php

namespace App\Http\Requests\LayananLintasSektor;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLayananLintasSektorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama'            => ['sometimes', 'string', 'max:255'],
            'pemilik_id'      => ['sometimes', 'integer', 'exists:pemiliks,id'],
            'lokasi_id'       => ['sometimes', 'integer', 'exists:lokasis,id'],
            'tipe_layanan_id' => ['sometimes', 'integer', 'exists:tipe_layanans,id'],
            'alamat_kontak'   => ['sometimes', 'nullable', 'string'],
        ];
    }
}
