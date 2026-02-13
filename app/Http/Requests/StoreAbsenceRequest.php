<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAbsenceRequest extends FormRequest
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
            'date_absence' => 'required|date',
            'justifiee' => 'required|boolean',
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
            'date_absence.required' => 'La date est obligatoire',
            'date_absence.date' => 'La date n\'est pas valide',
            'justifiee.required' => 'Le statut de justification est obligatoire',
            'justifiee.boolean' => 'Le statut de justification doit être Oui ou Non',
        ];
    }
}
