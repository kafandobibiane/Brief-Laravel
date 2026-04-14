@extends('layouts.app')

@section('titre', 'Ajouter un etudiant')

@section('contenu')
@include('etudiants.partials.form', [
    'titrePage' => 'Ajouter un etudiant',
    'action' => route('etudiants.store'),
    'methode' => 'POST',
    'bouton' => 'Enregistrer',
    'etudiant' => null,
])
@endsection
