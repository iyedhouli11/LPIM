<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classe;
use Illuminate\Http\Request;

class ClasseController extends Controller
{
    public function index()
    {
        $classes = Classe::withCount('eleves')->paginate(15);
        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        return view('admin.classes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'level' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
        ]);

        Classe::create($validated);

        return redirect()->route('admin.classes.index')->with('success', 'Classe créée avec succès');
    }

    public function edit(Classe $class)
    {
        return view('admin.classes.edit', compact('class'));
    }

    public function update(Request $request, Classe $class)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'level' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
        ]);

        $class->update($validated);

        return redirect()->route('admin.classes.index')->with('success', 'Classe modifiée avec succès');
    }

    public function destroy(Classe $class)
    {
        $class->delete();
        return redirect()->route('admin.classes.index')->with('success', 'Classe supprimée avec succès');
    }
}

