<?php

namespace App\Http\Requests\Masukan;

use Illuminate\Foundation\Http\FormRequest;

class StoreMasukanRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Bisa dibatasi kalau mau (misalnya hanya dari frontend tertentu)
        return true;
    }

    public function rules(): array
    {
        return [
            'nama'    => ['required', 'string', 'max:255'],
            'email'   => ['required', 'email', 'max:255'],
            'masukan' => ['required', 'string'],
        ];
    }
}
