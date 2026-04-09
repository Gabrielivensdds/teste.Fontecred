<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'access_expires_at' => 'required|date|after:today',
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Email já cadastrado.',
            'password.min' => 'A senha deve ter no mínimo 6 caracteres.',
            'access_expires_at.after' => 'A data de expiração deve ser uma data futura.',
        ];
    }
}
