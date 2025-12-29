<?php

namespace App\Http\Requests\Faq;

use Illuminate\Foundation\Http\FormRequest;

class StoreFaqRequest extends FormRequest
{
    public function authorize(): bool
    {
        // nanti bisa dibatasi pakai Gate/Policy
        return true;
    }

    public function rules(): array
    {
        return [
            'pertanyaan' => ['required', 'string', 'max:255'],
            'jawaban'    => ['required', 'string'],
            'urutan'     => ['sometimes', 'integer', 'min:0'],
            'aktif'      => ['sometimes', 'boolean'],
        ];
    }
}
