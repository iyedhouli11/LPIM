<?php

namespace App\Http\Controllers\Eleve;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NoteController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $eleve = $user->eleve;

        if (!$eleve) {
            return redirect()->route('login')->with('error', 'Profil élève non trouvé');
        }

        // All notes grouped by subject
        $notes = $eleve->notes()
            ->with(['matiere', 'professeur.user'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('matiere.name');

        // Average per subject
        $moyennesParMatiere = $eleve->notes()
            ->select('matiere_id', DB::raw('AVG(note) as moyenne'), DB::raw('COUNT(*) as nombre'))
            ->with('matiere')
            ->groupBy('matiere_id')
            ->get();

        // Overall average
        $moyenneGenerale = $eleve->notes()->avg('note') ?? 0;

        return view('eleve.notes', compact('notes', 'moyennesParMatiere', 'moyenneGenerale'));
    }
}

