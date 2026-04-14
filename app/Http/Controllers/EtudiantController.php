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
        $donneesValidees = $this->validateEtudiant($request);

        Etudiant::create($donneesValidees);

        return redirect()->route('etudiants.index')->with('success', 'Etudiant enregistre avec succes.');
    }

    public function edit(Etudiant $etudiant)
    {
        return view('etudiants.edit', compact('etudiant'));
    }

    public function update(Request $request, Etudiant $etudiant)
    {
        $donneesValidees = $this->validateEtudiant($request, $etudiant->id);

        $etudiant->update($donneesValidees);

        return redirect()->route('etudiants.index')->with('success', 'Etudiant modifie avec succes.');
    }

    public function destroy(Etudiant $etudiant)
    {
        $etudiant->delete();

        return redirect()->route('etudiants.index')->with('success', 'Etudiant supprime avec succes.');
    }

    private function validateEtudiant(Request $request, ?int $etudiantId = null): array
    {
        return $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|email|unique:etudiants,email,' . $etudiantId,
            'filiere' => 'required|string|max:100',
            'age' => 'required|integer|min:15|max:60',
        ]);
    }
}
