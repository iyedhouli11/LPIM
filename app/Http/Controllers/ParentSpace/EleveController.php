<?php

namespace App\Http\Controllers\ParentSpace;

use App\Http\Controllers\Controller;
use App\Models\ParentModel;
use App\Models\Eleve;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EleveController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:parent']);
    }

    public function show($id)
    {
        $user = Auth::user();
        $parent = ParentModel::where('user_id', $user->id)->first();

        if (!$parent) {
            return redirect()->route('login')->with('error', 'Profil parent non trouvé');
        }

        // Vérifier que l'élève appartient au parent
        $eleve = $parent->eleves()->where('id', $id)->with(['classe', 'user', 'notes.matiere', 'absences.matiere'])->first();

        if (!$eleve) {
            abort(403, 'Accès non autorisé');
        }

        // Statistiques de l'élève
        $noteCount = $eleve->notes()->count();
        $avgGrade = $noteCount > 0 ? $eleve->notes()->avg('note') : 0;
        $absenceCount = $eleve->absences()->count();

        $stats = [
            'avg_grade' => round($avgGrade, 2),
            'note_count' => $noteCount,
            'absence_count' => $absenceCount,
            'justified_absences' => $eleve->absences()->where('justifiee', true)->count(),
        ];

        return view('parent.eleve-detail', compact('eleve', 'stats'));
    }
}
