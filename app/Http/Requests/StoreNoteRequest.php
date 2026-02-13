<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && in_array(auth()->user()->role->slug, ['admin', 'professeur']);
    }

    public function rules(): array
    {
        return [
            'eleve_id' => 'required|exists:eleves,id',
            'matiere_id' => 'required|exists:matieres,id',
            'note' => 'required|numeric|min:0|max:20',
            'type' => 'required|in:devoir,examen,oral,tp',
            'coefficient' => 'required|numeric|min:1|max:5',
            'remarque' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'eleve_id.required' => 'L\'élève est obligatoire',
            'eleve_id.exists' => 'L\'élève sélectionné n\'existe pas',
            'matiere_id.required' => 'La matière est obligatoire',
            'matiere_id.exists' => 'La matière sélectionnée n\'existe pas',
            'note.required' => 'La note est obligatoire',
            'note.numeric' => 'La note doit être un nombre',
            'note.min' => 'La note minimum est 0',
            'note.max' => 'La note maximum est 20',
            'type.required' => 'Le type est obligatoire',
            'type.in' => 'Le type doit être: devoir, examen, oral ou tp',
            'coefficient.required' => 'Le coefficient est obligatoire',
            'coefficient.numeric' => 'Le coefficient doit être un nombre',
            'coefficient.min' => 'Le coefficient minimum est 1',
            'coefficient.max' => 'Le coefficient maximum est 5',
        ];
    }
}
