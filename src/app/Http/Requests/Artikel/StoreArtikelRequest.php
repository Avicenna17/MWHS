<?php

namespace App\Http\Requests\Artikel;

use Illuminate\Foundation\Http\FormRequest;

class StoreArtikelRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Nanti bisa diganti pakai Gate/Policy kalau mau dibatasi hanya admin
        return true;
    }

    public function rules(): array
    {
        return [
            'judul'     => ['required', 'string', 'max:255'],
            'slug'      => ['sometimes', 'nullable', 'string', 'max:255', 'unique:artikels,slug'],
            'ringkasan' => ['sometimes', 'nullable', 'string'],
            'konten'    => ['required', 'string'],
            'penulis'   => ['required', 'string', 'max:255'],
            'terbit'    => ['sometimes', 'nullable', 'date'],
            'publik'    => ['sometimes', 'boolean'],
        ];
    }
}
