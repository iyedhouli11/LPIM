<?php

namespace App\Http\Controllers\Eleve;

use App\Http\Controllers\Controller;
use App\Models\Actualite;
use Illuminate\Http\Request;

class ActualiteController extends Controller
{
    public function index()
    {
        $actualites = Actualite::where('published', true)
            ->with('user')
            ->latest()
            ->paginate(9);

        return view('eleve.actualites', compact('actualites'));
    }
}

