<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    public function index()
    {
        $etudiants = Etudiant::orderBy('created_at', 'desc')->get();

        return view('etudiants.index', compact('etudiants'));
    }

    public function create()
    {
        return view('etudiants.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|email|unique:etudiants,email',
            'filiere' => 'required|string|max:100',
            'age' => 'required|integer|min:15|max:60',
        ]);

        Etudiant::create($request->only(['nom', 'prenom', 'email', 'filiere', 'age']));

        return redirect()->route('etudiants.index')->with('success', 'Etudiant enregistre avec succes.');
    }
}
