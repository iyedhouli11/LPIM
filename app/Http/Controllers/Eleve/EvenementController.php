<?php

namespace App\Http\Controllers\Eleve;

use App\Http\Controllers\Controller;
use App\Models\Evenement;
use Illuminate\Http\Request;

class EvenementController extends Controller
{
    public function index()
    {
        $evenements = Evenement::orderBy('date_debut', 'desc')
            ->with('user')
            ->paginate(12);

        return view('eleve.evenements', compact('evenements'));
    }
}

