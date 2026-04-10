<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommandeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'transporteur_id' => 'required|exists:transporteurs,id',
            'destination' => 'required|string|max:255',
            'poids' => 'required|numeric|min:0.01',
            'description' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'transporteur_id.required' => 'Le transporteur est obligatoire.',
            'transporteur_id.exists' => 'Le transporteur sélectionné n\'existe pas.',
            'destination.required' => 'La destination est obligatoire.',
            'poids.required' => 'Le poids est obligatoire.',
            'poids.numeric' => 'Le poids doit être un nombre.',
            'poids.min' => 'Le poids doit être supérieur à 0.',
        ];
    }
}
