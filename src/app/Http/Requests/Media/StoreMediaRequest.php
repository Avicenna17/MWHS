<?php

namespace App\Http\Requests\Media;

use Illuminate\Foundation\Http\FormRequest;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        // nanti bisa dibatasi hanya admin
        return true;
    }

    public function rules(): array
    {
        return [
            'judul'         => ['required', 'string', 'max:255'],
            'tipe'          => ['required', 'in:Gambar,Video,Infografis'],
            'url'           => ['required', 'string', 'max:65535'], // bisa url() kalau semua pasti URL
            'thumbnail_url' => ['sometimes', 'nullable', 'string', 'max:65535'],
            'deskripsi'     => ['sometimes', 'nullable', 'string'],
            'terbit'        => ['sometimes', 'nullable', 'date'],
            'publik'        => ['sometimes', 'boolean'],
        ];
    }
}
