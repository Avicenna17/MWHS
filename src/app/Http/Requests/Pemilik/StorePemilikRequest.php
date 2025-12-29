<?php

namespace App\Http\Requests\Pemilik;

use Illuminate\Foundation\Http\FormRequest;

class StorePemilikRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // nanti bisa dirubah kalau pakai Gate/Policy
    }

    public function rules(): array
    {
        return [
            'nama'   => ['required', 'string', 'max:255'],
            'status' => ['sometimes', 'boolean'],
        ];
    }
}
