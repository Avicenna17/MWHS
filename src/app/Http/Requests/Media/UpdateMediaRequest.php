<?php

namespace App\Http\Requests\Media;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul'         => ['sometimes', 'string', 'max:255'],
            'tipe'          => ['sometimes', 'in:Gambar,Video,Infografis'],
            'url'           => ['sometimes', 'string', 'max:65535'],
            'thumbnail_url' => ['sometimes', 'nullable', 'string', 'max:65535'],
            'deskripsi'     => ['sometimes', 'nullable', 'string'],
            'terbit'        => ['sometimes', 'nullable', 'date'],
            'publik'        => ['sometimes', 'boolean'],
        ];
    }
}
