<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTransporteurRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom' => 'sometimes|string|max:255',
            'destination' => 'sometimes|string|max:255',
            'prix' => 'sometimes|numeric|min:0',
            'telephone' => 'sometimes|string|max:20',
        ];
    }

    public function messages(): array
    {
        return [
            'nom.string' => 'Le nom doit être une chaîne de caractères.',
            'destination.string' => 'La destination doit être une chaîne de caractères.',
            'prix.numeric' => 'Le prix doit être un nombre.',
            'prix.min' => 'Le prix doit être positif.',
            'telephone.string' => 'Le téléphone doit être une chaîne de caractères.',
        ];
    }
}
