<?php

namespace App\Http\Controllers\Eleve;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $eleve = $user->eleve;

        if (!$eleve) {
            return redirect()->route('login')->with('error', 'Profil élève non trouvé');
        }

        // Statistics
        $stats = [
            'moyenne_generale' => $eleve->notes()->avg('note') ?? 0,
            'total_absences' => $eleve->absences()->count(),
            'total_notes' => $eleve->notes()->count(),
            'total_cours' => $eleve->classe ? $eleve->classe->cours()->count() : 0,
        ];

        // Average per subject
        $moyennesParMatiere = $eleve->notes()
            ->select('matiere_id', DB::raw('AVG(note) as moyenne'))
            ->with('matiere')
            ->groupBy('matiere_id')
            ->get()
            ->map(function($item) {
                return [
                    'matiere' => $item->matiere->name ?? 'N/A',
                    'moyenne' => round($item->moyenne, 2)
                ];
            });

        // Latest notes (last 5)
        $dernieresNotes = $eleve->notes()
            ->with(['matiere', 'professeur.user'])
            ->latest()
            ->take(5)
            ->get();

        // Latest absences (last 5)
        $dernieresAbsences = $eleve->absences()
            ->with(['matiere', 'professeur.user'])
            ->latest('date_absence')
            ->take(5)
            ->get();

        // Available courses
        $cours = $eleve->classe 
            ? $eleve->classe->cours()->with(['matiere', 'professeur.user'])->latest()->take(6)->get()
            : collect();

        // Upcoming events
        $evenements = \App\Models\Evenement::where('date_debut', '>=', now())
            ->orderBy('date_debut')
            ->take(5)
            ->get();

        // Latest news
        $actualites = \App\Models\Actualite::where('published', true)
            ->latest()
            ->take(3)
            ->get();

        return view('eleve.dashboard', compact(
            'stats',
            'moyennesParMatiere',
            'dernieresNotes',
            'dernieresAbsences',
            'cours',
            'evenements',
            'actualites'
        ));
    }
}

