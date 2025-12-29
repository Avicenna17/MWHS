<?php

namespace App\Http\Requests\HeroSlide;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHeroSlideRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul'       => ['sometimes', 'string', 'max:255'],
            'sub_judul'   => ['sometimes', 'nullable', 'string', 'max:255'],
            'gambar'      => ['sometimes', 'nullable', 'string', 'max:255'],
            'teks_tombol' => ['sometimes', 'nullable', 'string', 'max:255'],
            'url_tombol'  => ['sometimes', 'nullable', 'url', 'max:255'],
            'urutan'      => ['sometimes', 'integer', 'min:0'],
            'aktif'       => ['sometimes', 'boolean'],
        ];
    }
}
