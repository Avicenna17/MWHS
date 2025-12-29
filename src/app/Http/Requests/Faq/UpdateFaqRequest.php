<?php

namespace App\Http\Requests\Faq;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFaqRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pertanyaan' => ['sometimes', 'string', 'max:255'],
            'jawaban'    => ['sometimes', 'string'],
            'urutan'     => ['sometimes', 'integer', 'min:0'],
            'aktif'      => ['sometimes', 'boolean'],
        ];
    }
}
