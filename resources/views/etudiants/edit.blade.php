@extends('layouts.app')

@section('titre', 'Modifier un etudiant')

@section('contenu')
@include('etudiants.partials.form', [
    'titrePage' => 'Modifier un etudiant',
    'action' => route('etudiants.update', $etudiant),
    'methode' => 'PUT',
    'bouton' => 'Mettre a jour',
    'etudiant' => $etudiant,
])
@endsection
