<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Professeur;
use App\Models\Note;
use App\Models\Absence;
use App\Models\Actualite;
use App\Models\Evenement;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistics
        $stats = [
            'total_eleves' => Eleve::count(),
            'total_professeurs' => Professeur::count(),
            'total_classes' => Classe::count(),
            'global_average' => Note::avg('note') ?? 0,
        ];

        // Average grades per class
        $classesAverage = Classe::withCount('eleves')
            ->with(['eleves' => function($query) {
                $query->with(['notes' => function($q) {
                    $q->select('eleve_id', DB::raw('AVG(note) as average'))
                        ->groupBy('eleve_id');
                }]);
            }])
            ->get()
            ->map(function($classe) {
                $totalAverage = 0;
                $count = 0;
                
                foreach($classe->eleves as $eleve) {
                    if($eleve->notes->count() > 0) {
                        $totalAverage += $eleve->notes->avg('note');
                        $count++;
                    }
                }
                
                return [
                    'name' => $classe->name,
                    'average' => $count > 0 ? round($totalAverage / $count, 2) : 0
                ];
            });

        // Absences per month (last 6 months)
        $absencesPerMonth = Absence::where('date_absence', '>=', Carbon::now()->subMonths(6))
            ->select(
                DB::raw('YEAR(date_absence) as year'),
                DB::raw('MONTH(date_absence) as month'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get()
            ->map(function($item) {
                return [
                    'month' => Carbon::create($item->year, $item->month)->format('M Y'),
                    'total' => $item->total
                ];
            });

        // Latest activities (recent notes and absences)
        $latestNotes = Note::with(['eleve.user', 'matiere', 'professeur.user'])
            ->latest()
            ->take(3)
            ->get()
            ->map(function($note) {
                return [
                    'type' => 'note',
                    'description' => "Note ajoutée: {$note->eleve->user->name} - {$note->matiere->name}",
                    'actor' => $note->professeur->user->name,
                    'created_at' => $note->created_at,
                    'status' => $note->note >= 10 ? 'success' : 'warning'
                ];
            });

        $latestAbsences = Absence::with(['eleve.user', 'matiere', 'professeur.user'])
            ->latest()
            ->take(2)
            ->get()
            ->map(function($absence) {
                return [
                    'type' => 'absence',
                    'description' => "Absence: {$absence->eleve->user->name} - {$absence->matiere->name}",
                    'actor' => $absence->professeur->user->name,
                    'created_at' => $absence->created_at,
                    'status' => $absence->type === 'justifiee' ? 'info' : 'danger'
                ];
            });

        $latestActivities = $latestNotes->merge($latestAbsences)
            ->sortByDesc('created_at')
            ->take(5)
            ->values();

        // Latest events
        $latestEvents = Evenement::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Latest news
        $latestNews = Actualite::with('user')
            ->where('published', true)
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'classesAverage',
            'absencesPerMonth',
            'latestActivities',
            'latestEvents',
            'latestNews'
        ));
    }
}

