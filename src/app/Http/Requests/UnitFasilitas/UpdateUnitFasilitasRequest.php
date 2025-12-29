<?php

namespace App\Http\Requests\UnitFasilitas;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUnitFasilitasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama'   => ['sometimes', 'string', 'max:255'],
            'status' => ['sometimes', 'boolean'],
        ];
    }
}
