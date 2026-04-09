<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'password' => 'nullable|string|min:6',
            'access_expires_at' => 'required|date',
        ];
    }

    public function messages(): array
    {
        return [
            'password.min' => 'A senha deve ter no mínimo 6 caracteres.',
        ];
    }
}
