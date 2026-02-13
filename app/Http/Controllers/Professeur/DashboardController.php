<?php

namespace App\Http\Controllers\Professeur;

use App\Http\Controllers\Controller;
use App\Models\Professeur;
use App\Models\Note;
use App\Models\Absence;
use App\Models\Cours;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $professeur = $user->professeur;

        if (!$professeur) {
            return redirect()->route('login')->with('error', 'Profil professeur non trouvé');
        }

        // Classes assignées au professeur
        $classes = $professeur->matieres()
            ->with('classes')
            ->get()
            ->pluck('classes')
            ->flatten()
            ->unique('id');

        // Total étudiants dans les classes du professeur
        $totalEtudiants = DB::table('eleves')
            ->whereIn('classe_id', $classes->pluck('id'))
            ->count();

        // Notes ajoutées ce mois
        $notesThisMonth = Note::where('professeur_id', $professeur->id)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Absences marquées ce mois
        $absencesThisMonth = Absence::where('professeur_id', $professeur->id)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Statistiques
        $stats = [
            'classes' => $classes->count(),
            'etudiants' => $totalEtudiants,
            'notes_mois' => $notesThisMonth,
            'absences_mois' => $absencesThisMonth,
        ];

        // Dernières notes ajoutées (5)
        $dernieresNotes = Note::where('professeur_id', $professeur->id)
            ->with(['eleve.user', 'matiere'])
            ->latest()
            ->take(5)
            ->get();

        // Dernières absences marquées (5)
        $dernieresAbsences = Absence::where('professeur_id', $professeur->id)
            ->with(['eleve.user', 'matiere'])
            ->latest()
            ->take(5)
            ->get();

        // Cours publiés récemment (6)
        $coursRecents = Cours::where('professeur_id', $professeur->id)
            ->with('matiere')
            ->latest()
            ->take(6)
            ->get();

        // Notes par matière (pour graphique)
        $notesParMatiere = Note::where('professeur_id', $professeur->id)
            ->select('matiere_id', DB::raw('COUNT(*) as total'))
            ->with('matiere')
            ->groupBy('matiere_id')
            ->get();

        // Absences par mois (6 derniers mois pour graphique)
        $absencesParMois = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $count = Absence::where('professeur_id', $professeur->id)
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
            
            $absencesParMois[] = [
                'mois' => $date->format('M'),
                'count' => $count
            ];
        }

        return view('professeur.dashboard', compact(
            'stats',
            'classes',
            'dernieresNotes',
            'dernieresAbsences',
            'coursRecents',
            'notesParMatiere',
            'absencesParMois'
        ));
    }
}
