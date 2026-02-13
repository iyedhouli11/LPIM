<?php

namespace App\Http\Controllers\Eleve;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsenceController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $eleve = $user->eleve;

        if (!$eleve) {
            return redirect()->route('login')->with('error', 'Profil élève non trouvé');
        }

        // All absences
        $absences = $eleve->absences()
            ->with(['matiere', 'professeur.user'])
            ->orderBy('date_absence', 'desc')
            ->paginate(20);

        // Statistics
        $stats = [
            'total' => $eleve->absences()->count(),
            'justifiees' => $eleve->absences()->where('type', 'justifiee')->count(),
            'non_justifiees' => $eleve->absences()->where('type', 'non_justifiee')->count(),
        ];

        return view('eleve.absences', compact('absences', 'stats'));
    }
}

