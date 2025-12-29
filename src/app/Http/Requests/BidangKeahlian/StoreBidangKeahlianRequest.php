<?php

namespace App\Http\Requests\BidangKeahlian;

use Illuminate\Foundation\Http\FormRequest;

class StoreBidangKeahlianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // nanti bisa dibatasi via Gate/Policy kalau perlu
    }

    public function rules(): array
    {
        return [
            'nama'   => ['required', 'string', 'max:255'],
            'status' => ['sometimes', 'boolean'],
        ];
    }
}
