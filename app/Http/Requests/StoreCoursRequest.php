<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCoursRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && in_array(auth()->user()->role->slug, ['admin', 'professeur']);
    }

    public function rules(): array
    {
        return [
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'matiere_id' => 'required|exists:matieres,id',
            'classe_id' => 'required|exists:classes,id',
            'fichier' => 'required|file|mimes:pdf,doc,docx,ppt,pptx|max:10240', // 10MB max
        ];
    }

    public function messages(): array
    {
        return [
            'titre.required' => 'Le titre est obligatoire',
            'titre.max' => 'Le titre ne doit pas dépasser 255 caractères',
            'matiere_id.required' => 'La matière est obligatoire',
            'matiere_id.exists' => 'La matière sélectionnée n\'existe pas',
            'classe_id.required' => 'La classe est obligatoire',
            'classe_id.exists' => 'La classe sélectionnée n\'existe pas',
            'fichier.required' => 'Le fichier est obligatoire',
            'fichier.file' => 'Le fichier n\'est pas valide',
            'fichier.mimes' => 'Le fichier doit être de type: PDF, DOC, DOCX, PPT ou PPTX',
            'fichier.max' => 'La taille du fichier ne doit pas dépasser 10 MB',
        ];
    }
}
