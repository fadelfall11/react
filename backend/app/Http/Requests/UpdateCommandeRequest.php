<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCommandeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'transporteur_id' => 'sometimes|exists:transporteurs,id',
            'destination' => 'sometimes|string|max:255',
            'poids' => 'sometimes|numeric|min:0.01',
            'description' => 'nullable|string',
            'statut' => 'sometimes|in:en_attente,en_cours,livre',
        ];
    }

    public function messages(): array
    {
        return [
            'transporteur_id.exists' => 'Le transporteur sélectionné n\'existe pas.',
            'poids.numeric' => 'Le poids doit être un nombre.',
            'poids.min' => 'Le poids doit être supérieur à 0.',
            'statut.in' => 'Le statut doit être en_attente, en_cours ou livre.',
        ];
    }
}
