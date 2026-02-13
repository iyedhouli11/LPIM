<?php

namespace App\Http\Controllers\Eleve;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CoursController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $eleve = $user->eleve;

        if (!$eleve) {
            return redirect()->route('login')->with('error', 'Profil élève non trouvé');
        }

        // All courses for student's class
        $cours = $eleve->classe 
            ? $eleve->classe->cours()->with(['matiere', 'professeur.user'])->latest()->paginate(12)
            : collect();

        return view('eleve.cours', compact('cours'));
    }

    public function download($id)
    {
        $user = Auth::user();
        $eleve = $user->eleve;

        $cours = \App\Models\Cours::findOrFail($id);

        // Check if student has access to this course
        if (!$eleve->classe || $cours->classe_id != $eleve->classe_id) {
            return back()->with('error', 'Vous n\'avez pas accès à ce cours');
        }

        if (!Storage::exists($cours->file_path)) {
            return back()->with('error', 'Fichier introuvable');
        }

        return Storage::download($cours->file_path, $cours->titre . '.pdf');
    }
}

