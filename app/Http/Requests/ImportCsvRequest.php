<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImportCsvRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'csv_file' => 'required|file|mimes:csv,txt|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'csv_file.required' => 'Selecione um arquivo CSV.',
            'csv_file.mimes' => 'O arquivo deve ser do tipo CSV.',
            'csv_file.max' => 'O arquivo não pode exceder 5MB.',
        ];
    }
}
