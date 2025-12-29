<?php

namespace App\Http\Requests\Artikel;

use Illuminate\Foundation\Http\FormRequest;

class UpdateArtikelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $artikel = $this->route('artikel');
        $artikelId = $artikel?->id ?? $artikel;

        return [
            'judul'     => ['sometimes', 'string', 'max:255'],
            'slug'      => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
                'unique:artikels,slug,' . $artikelId,
            ],
            'ringkasan' => ['sometimes', 'nullable', 'string'],
            'konten'    => ['sometimes', 'string'],
            'penulis'   => ['sometimes', 'string', 'max:255'],
            'terbit'    => ['sometimes', 'nullable', 'date'],
            'publik'    => ['sometimes', 'boolean'],
        ];
    }
}
