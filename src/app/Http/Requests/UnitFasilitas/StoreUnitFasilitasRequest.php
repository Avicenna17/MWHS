<?php

namespace App\Http\Requests\UnitFasilitas;

use Illuminate\Foundation\Http\FormRequest;

class StoreUnitFasilitasRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Nanti bisa dibatasi hanya admin, kalau sudah pakai Gate/Policy.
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
