<?php

namespace App\Http\Requests\BidangKeahlian;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBidangKeahlianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama'   => ['sometimes', 'string', 'max:255'],
            'status' => ['sometimes', 'boolean'],
        ];
    }
}
