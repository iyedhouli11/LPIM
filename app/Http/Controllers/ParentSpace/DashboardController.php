<?php

namespace App\Http\Controllers\ParentSpace;

use App\Http\Controllers\Controller;
use App\Models\ParentModel;
use App\Models\Eleve;
use App\Models\Note;
use App\Models\Absence;
use App\Models\Evenement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:parent']);
    }

    public function index()
    {
        $user = Auth::user();
        $parent = ParentModel::where('user_id', $user->id)->first();

        if (!$parent) {
            return redirect()->route('login')->with('error', 'Profil parent non trouvé');
        }

        // Récupérer tous les enfants
        $eleves = $parent->eleves()->with(['classe', 'user'])->get();

        if ($eleves->isEmpty()) {
            return view('parent.dashboard', [
                'eleves' => [],
                'stats' => [],
                'latestNotes' => [],
                'upcomingEvents' => [],
            ]);
        }

        // Stats par enfant
        $stats = [];
        foreach ($eleves as $eleve) {
            $noteCount = $eleve->notes()->count();
            $avgGrade = $noteCount > 0 ? $eleve->notes()->avg('note') : 0;
            $absenceCount = $eleve->absences()->count();
            
            $stats[] = [
                'eleve' => $eleve,
                'avg_grade' => round($avgGrade, 2),
                'absence_count' => $absenceCount,
                'note_count' => $noteCount,
            ];
        }

        // Dernières notes (tous enfants)
        $eleveIds = $eleves->pluck('id');
        $latestNotes = Note::whereIn('eleve_id', $eleveIds)
            ->with(['eleve.user', 'matiere'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Événements à venir
        $upcomingEvents = Evenement::where('date_debut', '>=', now())
            ->orderBy('date_debut', 'asc')
            ->limit(5)
            ->get();

        return view('parent.dashboard', compact('eleves', 'stats', 'latestNotes', 'upcomingEvents'));
    }

    public function notes($eleveId = null)
    {
        $user = Auth::user();
        $parent = ParentModel::where('user_id', $user->id)->first();

        if (!$parent) {
            return redirect()->route('login')->with('error', 'Profil parent non trouvé');
        }

        $eleves = $parent->eleves()->with('user')->get();

        if ($eleves->isEmpty()) {
            return view('parent.notes', ['eleves' => [], 'notes' => [], 'selectedEleve' => null]);
        }

        // Si aucun élève sélectionné, prendre le premier
        if (!$eleveId) {
            $eleveId = $eleves->first()->id;
        }

        // Vérifier que l'élève appartient bien au parent
        $selectedEleve = $eleves->firstWhere('id', $eleveId);
        
        if (!$selectedEleve) {
            abort(403, 'Accès non autorisé');
        }

        // Récupérer toutes les notes de l'élève
        $notes = Note::where('eleve_id', $eleveId)
            ->with(['matiere', 'professeur.user'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Calculer la moyenne par matière
        $notesByMatiere = Note::where('eleve_id', $eleveId)
            ->select('matiere_id', DB::raw('AVG(note) as avg_note'), DB::raw('COUNT(*) as count'))
            ->groupBy('matiere_id')
            ->with('matiere')
            ->get();

        return view('parent.notes', compact('eleves', 'notes', 'selectedEleve', 'notesByMatiere'));
    }

    public function absences($eleveId = null)
    {
        $user = Auth::user();
        $parent = ParentModel::where('user_id', $user->id)->first();

        if (!$parent) {
            return redirect()->route('login')->with('error', 'Profil parent non trouvé');
        }

        $eleves = $parent->eleves()->with('user')->get();

        if ($eleves->isEmpty()) {
            return view('parent.absences', ['eleves' => [], 'absences' => [], 'selectedEleve' => null]);
        }

        if (!$eleveId) {
            $eleveId = $eleves->first()->id;
        }

        $selectedEleve = $eleves->firstWhere('id', $eleveId);
        
        if (!$selectedEleve) {
            abort(403, 'Accès non autorisé');
        }

        $absences = Absence::where('eleve_id', $eleveId)
            ->with(['matiere', 'professeur.user'])
            ->orderBy('date', 'desc')
            ->paginate(20);

        $absenceStats = [
            'total' => $absences->total(),
            'justified' => Absence::where('eleve_id', $eleveId)->where('justifiee', true)->count(),
            'unjustified' => Absence::where('eleve_id', $eleveId)->where('justifiee', false)->count(),
        ];

        return view('parent.absences', compact('eleves', 'absences', 'selectedEleve', 'absenceStats'));
    }

    public function evenements()
    {
        $upcomingEvents = Evenement::where('date', '>=', now())
            ->orderBy('date', 'asc')
            ->paginate(10);

        $pastEvents = Evenement::where('date', '<', now())
            ->orderBy('date', 'desc')
            ->paginate(10);

        return view('parent.evenements', compact('upcomingEvents', 'pastEvents'));
    }
}
