<?php

namespace App\Http\Controllers\Professeur;

use App\Http\Controllers\Controller;
use App\Models\Cours;
use App\Models\Matiere;
use App\Models\Classe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CoursController extends Controller
{
    public function index()
    {
        $professeur = Auth::user()->professeur;

        if (!$professeur) {
            return redirect()->route('login')->with('error', 'Profil professeur non trouvé');
        }

        // Tous les cours du professeur
        $cours = Cours::where('professeur_id', $professeur->id)
            ->with(['matiere', 'classe'])
            ->latest()
            ->paginate(12);

        return view('professeur.cours.index', compact('cours'));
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

        return view('professeur.cours.create', compact('matieres', 'classes'));
    }

    public function store(Request $request)
    {
        $professeur = Auth::user()->professeur;

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'matiere_id' => 'required|exists:matieres,id',
            'classe_id' => 'required|exists:classes,id',
            'file' => 'required|file|mimes:pdf|max:10240', // 10MB max
        ]);

        // Upload file
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('cours', $filename, 'public');

            $validated['file_path'] = $path;
        }

        $validated['professeur_id'] = $professeur->id;

        Cours::create($validated);

        return redirect()->route('professeur.cours.index')
            ->with('success', 'Cours publié avec succès!');
    }

    public function edit($id)
    {
        $professeur = Auth::user()->professeur;
        $cours = Cours::findOrFail($id);

        if ($cours->professeur_id !== $professeur->id) {
            abort(403, 'Action non autorisée');
        }

        $matieres = $professeur->matieres;
        $classes = $matieres->pluck('classes')->flatten()->unique('id');

        return view('professeur.cours.edit', compact('cours', 'matieres', 'classes'));
    }

    public function update(Request $request, $id)
    {
        $professeur = Auth::user()->professeur;
        $cours = Cours::findOrFail($id);

        if ($cours->professeur_id !== $professeur->id) {
            abort(403, 'Action non autorisée');
        }

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'matiere_id' => 'required|exists:matieres,id',
            'classe_id' => 'required|exists:classes,id',
            'file' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        // Upload new file if provided
        if ($request->hasFile('file')) {
            // Delete old file
            if ($cours->file_path && Storage::disk('public')->exists($cours->file_path)) {
                Storage::disk('public')->delete($cours->file_path);
            }

            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('cours', $filename, 'public');

            $validated['file_path'] = $path;
        }

        $cours->update($validated);

        return redirect()->route('professeur.cours.index')
            ->with('success', 'Cours modifié avec succès!');
    }

    public function destroy($id)
    {
        $professeur = Auth::user()->professeur;
        $cours = Cours::findOrFail($id);

        if ($cours->professeur_id !== $professeur->id) {
            abort(403, 'Action non autorisée');
        }

        // Delete file
        if ($cours->file_path && Storage::disk('public')->exists($cours->file_path)) {
            Storage::disk('public')->delete($cours->file_path);
        }

        $cours->delete();

        return redirect()->route('professeur.cours.index')
            ->with('success', 'Cours supprimé avec succès!');
    }

    public function download($id)
    {
        $professeur = Auth::user()->professeur;
        $cours = Cours::findOrFail($id);

        if ($cours->professeur_id !== $professeur->id) {
            abort(403, 'Action non autorisée');
        }

        if (!$cours->file_path || !Storage::disk('public')->exists($cours->file_path)) {
            return redirect()->back()->with('error', 'Fichier introuvable');
        }

        return Storage::disk('public')->download($cours->file_path);
    }
}
