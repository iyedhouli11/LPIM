<?php

namespace App\Http\Controllers\Professeur;

use App\Http\Controllers\Controller;
use App\Models\Absence;
use App\Models\Eleve;
use App\Models\Matiere;
use App\Models\Classe;
use App\Mail\AbsenceCreated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class AbsenceController extends Controller
{
    public function index()
    {
        $professeur = Auth::user()->professeur;

        if (!$professeur) {
            return redirect()->route('login')->with('error', 'Profil professeur non trouvé');
        }

        // Toutes les absences marquées par le professeur
        $absences = Absence::where('professeur_id', $professeur->id)
            ->with(['eleve.user', 'eleve.classe', 'matiere'])
            ->latest('date_absence')
            ->paginate(20);

        // Matières et classes
        $matieres = $professeur->matieres;
        $classes = $matieres->pluck('classes')->flatten()->unique('id');

        return view('professeur.absences.index', compact('absences', 'matieres', 'classes'));
    }

    public function create()
    {
        $professeur = Auth::user()->professeur;

        if (!$professeur) {
            return redirect()->route('login')->with('error', 'Profil professeur non trouvé');
        }

        $matieres = $professeur->matieres;
        $classes = $matieres->pluck('classes')->flatten()->unique('id');

        return view('professeur.absences.create', compact('matieres', 'classes'));
    }

    public function store(Request $request)
    {
        $professeur = Auth::user()->professeur;

        $validated = $request->validate([
            'classe_id' => 'required|exists:classes,id',
            'matiere_id' => 'required|exists:matieres,id',
            'date_absence' => 'required|date',
            'eleves' => 'required|array|min:1',
            'eleves.*' => 'exists:eleves,id',
            'type' => 'required|in:justifiee,non_justifiee',
            'remarque' => 'nullable|string|max:500',
        ]);

        $absencesCreated = 0;

        foreach ($validated['eleves'] as $eleveId) {
            $absence = Absence::create([
                'eleve_id' => $eleveId,
                'professeur_id' => $professeur->id,
                'matiere_id' => $validated['matiere_id'],
                'date_absence' => $validated['date_absence'],
                'type' => $validated['type'],
                'remarque' => $validated['remarque'] ?? null,
            ]);

            // Envoyer email au parent
            $eleve = Eleve::with('parent.user')->find($eleveId);
            if ($eleve && $eleve->parent && $eleve->parent->user) {
                try {
                    Mail::to($eleve->parent->user->email)->send(new AbsenceCreated($absence));
                } catch (\Exception $e) {
                    // Log error
                }
            }

            $absencesCreated++;
        }

        return redirect()->route('professeur.absences.index')
            ->with('success', "$absencesCreated absence(s) marquée(s) avec succès!");
    }

    public function edit($id)
    {
        $professeur = Auth::user()->professeur;
        $absence = Absence::findOrFail($id);

        if ($absence->professeur_id !== $professeur->id) {
            abort(403, 'Action non autorisée');
        }

        $matieres = $professeur->matieres;
        $classes = $matieres->pluck('classes')->flatten()->unique('id');

        return view('professeur.absences.edit', compact('absence', 'matieres', 'classes'));
    }

    public function update(Request $request, $id)
    {
        $professeur = Auth::user()->professeur;
        $absence = Absence::findOrFail($id);

        if ($absence->professeur_id !== $professeur->id) {
            abort(403, 'Action non autorisée');
        }

        $validated = $request->validate([
            'date_absence' => 'required|date',
            'type' => 'required|in:justifiee,non_justifiee',
            'remarque' => 'nullable|string|max:500',
        ]);

        $absence->update($validated);

        return redirect()->route('professeur.absences.index')
            ->with('success', 'Absence modifiée avec succès!');
    }

    public function destroy($id)
    {
        $professeur = Auth::user()->professeur;
        $absence = Absence::findOrFail($id);

        if ($absence->professeur_id !== $professeur->id) {
            abort(403, 'Action non autorisée');
        }

        $absence->delete();

        return redirect()->route('professeur.absences.index')
            ->with('success', 'Absence supprimée avec succès!');
    }
}
