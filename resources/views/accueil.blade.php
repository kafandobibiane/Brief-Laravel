@extends('layouts.app')

@section('titre', 'Accueil')

@section('contenu')
<style>
    .hero {
        text-align: center;
        padding: 80px 20px;
    }

    .hero h1 {
        font-size: 36px;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 16px;
    }

    .hero p {
        font-size: 16px;
        color: #4a5568;
        margin-bottom: 36px;
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
        line-height: 1.7;
    }

    .btn-primary {
        display: inline-block;
        background-color: #1a56db;
        color: #ffffff;
        padding: 12px 28px;
        text-decoration: none;
        font-size: 15px;
        font-weight: 500;
        margin: 6px;
    }

    .btn-secondary {
        display: inline-block;
        background-color: #ffffff;
        color: #1a56db;
        padding: 12px 28px;
        text-decoration: none;
        font-size: 15px;
        font-weight: 500;
        margin: 6px;
        border: 1px solid #1a56db;
    }

    .cards {
        display: flex;
        gap: 24px;
        margin-top: 60px;
        flex-wrap: wrap;
    }

    .card {
        flex: 1;
        min-width: 220px;
        background-color: #ffffff;
        padding: 28px 24px;
        border-top: 3px solid #1a56db;
    }

    .card h3 {
        font-size: 16px;
        font-weight: 600;
        color: #1a1a2e;
        margin-bottom: 10px;
    }

    .card p {
        font-size: 14px;
        color: #4a5568;
        line-height: 1.6;
    }

    @media (max-width: 768px) {
        .hero {
            padding: 40px 0 20px;
        }

        .hero h1 {
            font-size: 30px;
        }
    }
</style>

<div class="hero">
    <h1>Gestion des Etudiants</h1>
    <p>Une application simple pour enregistrer, consulter et gerer les informations des etudiants.</p>
    <a href="{{ route('etudiants.index') }}" class="btn-primary">Voir les etudiants</a>
    <a href="{{ route('etudiants.create') }}" class="btn-secondary">Ajouter un etudiant</a>
</div>

<div class="cards">
    <div class="card">
        <h3>Ajout et modification</h3>
        <p>Ajoutez puis mettez a jour les informations d'un etudiant avec validation des donnees.</p>
    </div>
    <div class="card">
        <h3>Affichage et suppression</h3>
        <p>Consultez la liste complete et supprimez un enregistrement devenu inutile en un clic.</p>
    </div>
    <div class="card">
        <h3>Architecture MVC</h3>
        <p>Code organise avec Model, Controller et View selon les standards Laravel.</p>
    </div>
</div>
@endsection
