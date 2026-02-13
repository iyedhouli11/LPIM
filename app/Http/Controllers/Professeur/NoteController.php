<?php

namespace App\Http\Controllers\Professeur;

use App\Http\Controllers\Controller;
use App\Models\Note;
use App\Models\Eleve;
use App\Models\Matiere;
use App\Models\Classe;
use App\Mail\NoteCreated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class NoteController extends Controller
{
    public function index()
    {
        $professeur = Auth::user()->professeur;

        if (!$professeur) {
            return redirect()->route('login')->with('error', 'Profil professeur non trouvé');
        }

        // Récupérer toutes les notes du professeur
        $notes = Note::where('professeur_id', $professeur->id)
            ->with(['eleve.user', 'eleve.classe', 'matiere'])
            ->latest()
            ->paginate(20);

        // Matières enseignées par le professeur
        $matieres = $professeur->matieres;

        // Classes du professeur
        $classes = $matieres->pluck('classes')->flatten()->unique('id');

        return view('professeur.notes.index', compact('notes', 'matieres', 'classes'));
    }

    public function create()
    {
        $professeur = Auth::user()->professeur;

        if (!$professeur) {
            return redirect()->route('login')->with('error', 'Profil professeur non trouvé');
        }

        // Matières du professeur
        $matieres = $professeur->matieres;

        // Classes
        $classes = $matieres->pluck('classes')->flatten()->unique('id');

        return view('professeur.notes.create', compact('matieres', 'classes'));
    }

    public function store(Request $request)
    {
        $professeur = Auth::user()->professeur;

        $validated = $request->validate([
            'eleve_id' => 'required|exists:eleves,id',
            'matiere_id' => 'required|exists:matieres,id',
            'note' => 'required|numeric|min:0|max:20',
            'remarque' => 'nullable|string|max:500',
        ]);

        $validated['professeur_id'] = $professeur->id;

        $note = Note::create($validated);

        // Envoyer notification email au parent
        $eleve = Eleve::with('parent.user')->find($validated['eleve_id']);
        if ($eleve && $eleve->parent && $eleve->parent->user) {
            try {
                Mail::to($eleve->parent->user->email)->send(new NoteCreated($note));
            } catch (\Exception $e) {
                // Log error but don't block
            }
        }

        return redirect()->route('professeur.notes.index')
            ->with('success', 'Note ajoutée avec succès et notification envoyée au parent!');
    }

    public function edit($id)
    {
        $professeur = Auth::user()->professeur;
        $note = Note::findOrFail($id);

        // Vérifier que c'est bien la note du professeur
        if ($note->professeur_id !== $professeur->id) {
            abort(403, 'Action non autorisée');
        }

        $matieres = $professeur->matieres;
        $classes = $matieres->pluck('classes')->flatten()->unique('id');

        return view('professeur.notes.edit', compact('note', 'matieres', 'classes'));
    }

    public function update(Request $request, $id)
    {
        $professeur = Auth::user()->professeur;
        $note = Note::findOrFail($id);

        if ($note->professeur_id !== $professeur->id) {
            abort(403, 'Action non autorisée');
        }

        $validated = $request->validate([
            'note' => 'required|numeric|min:0|max:20',
            'remarque' => 'nullable|string|max:500',
        ]);

        $note->update($validated);

        return redirect()->route('professeur.notes.index')
            ->with('success', 'Note modifiée avec succès!');
    }

    public function destroy($id)
    {
        $professeur = Auth::user()->professeur;
        $note = Note::findOrFail($id);

        if ($note->professeur_id !== $professeur->id) {
            abort(403, 'Action non autorisée');
        }

        $note->delete();

        return redirect()->route('professeur.notes.index')
            ->with('success', 'Note supprimée avec succès!');
    }

    // AJAX: Get students by classe
    public function getStudentsByClasse($classeId)
    {
        $eleves = Eleve::where('classe_id', $classeId)
            ->with('user')
            ->get()
            ->map(function($eleve) {
                return [
                    'id' => $eleve->id,
                    'name' => $eleve->user->name ?? 'N/A',
                ];
            });

        return response()->json($eleves);
    }
}
