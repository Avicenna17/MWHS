<?php

namespace App\Http\Requests\TipeLayanan;

use Illuminate\Foundation\Http\FormRequest;

class StoreTipeLayananRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Nanti kalau mau batasi (hanya admin), tinggal ubah di sini.
        return true;
    }

    public function rules(): array
    {
        return [
            'nama'   => ['required', 'string', 'max:255'],
            'status' => ['sometimes', 'boolean'],
        ];
    }
}
