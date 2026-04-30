<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSignalementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'description' => 'required|string|min:5',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'location' => 'required|string|max:255',
            'categorie' => 'required|in:dechets,graffiti,eclairage,voirie,autre',
            'priorite' => 'required|in:basse,normale,haute,urgente',
        ];
    }

    public function messages(): array
    {
        return [
            'description.required' => 'La description est obligatoire.',
            'description.min' => 'La description doit contenir au moins 5 caractères.',
            'photo.image' => 'Le fichier doit être une image.',
            'photo.max' => 'La photo ne doit pas dépasser 2 Mo.',
            'location.required' => 'La localisation est obligatoire.',
            'categorie.required' => 'La catégorie est obligatoire.',
            'priorite.required' => 'La priorité est obligatoire.',
        ];
    }
}
