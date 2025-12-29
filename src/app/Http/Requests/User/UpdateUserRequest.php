<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $user   = $this->route('user');
        $userId = $user?->id ?? $user;

        return [
            'name'     => ['sometimes', 'string', 'max:255'],
            'email'    => [
                'sometimes',
                'email',
                'max:255',
                'unique:users,email,' . $userId,
            ],
            'password' => ['sometimes', 'nullable', 'string', 'min:8'],
            'status'   => ['sometimes', 'boolean'],

            'roles'   => ['sometimes', 'array'],
            'roles.*' => ['string', 'exists:roles,name'],
        ];
    }
}
