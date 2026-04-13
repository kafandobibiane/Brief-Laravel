@extends('layouts.app')

@section('titre', 'Ajouter un etudiant')

@section('contenu')
<style>
    .page-title {
        font-size: 24px;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 32px;
    }

    .form-card {
        background-color: #ffffff;
        padding: 40px;
        max-width: 600px;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #1a1a2e;
        margin-bottom: 8px;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 10px 14px;
        font-size: 14px;
        border: 1px solid #d0dcea;
        background-color: #f9fbff;
        color: #1a1a2e;
        outline: none;
        transition: border-color 0.2s;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #1a56db;
        background-color: #ffffff;
    }

    .error-msg {
        font-size: 13px;
        color: #c0392b;
        margin-top: 5px;
    }

    .btn-submit {
        background-color: #1a56db;
        color: #ffffff;
        padding: 12px 32px;
        font-size: 15px;
        font-weight: 500;
        border: none;
        cursor: pointer;
        width: 100%;
        margin-top: 8px;
    }

    .btn-submit:hover {
        background-color: #1648c0;
    }

    .back-link {
        display: inline-block;
        margin-top: 20px;
        font-size: 14px;
        color: #1a56db;
        text-decoration: none;
    }

    .back-link:hover {
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .form-card {
            padding: 24px;
        }
    }
</style>

<h1 class="page-title">Ajouter un etudiant</h1>

<div class="form-card">
    <form action="{{ route('etudiants.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="{{ old('nom') }}">
            @error('nom')
                <p class="error-msg">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="prenom">Prenom</label>
            <input type="text" id="prenom" name="prenom" value="{{ old('prenom') }}">
            @error('prenom')
                <p class="error-msg">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}">
            @error('email')
                <p class="error-msg">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="filiere">Filiere</label>
            <select id="filiere" name="filiere">
                <option value="">Choisir une filiere</option>
                <option value="Informatique" {{ old('filiere') == 'Informatique' ? 'selected' : '' }}>Informatique</option>
                <option value="Mathematiques" {{ old('filiere') == 'Mathematiques' ? 'selected' : '' }}>Mathematiques</option>
                <option value="Physique" {{ old('filiere') == 'Physique' ? 'selected' : '' }}>Physique</option>
                <option value="Economie" {{ old('filiere') == 'Economie' ? 'selected' : '' }}>Economie</option>
                <option value="Droit" {{ old('filiere') == 'Droit' ? 'selected' : '' }}>Droit</option>
            </select>
            @error('filiere')
                <p class="error-msg">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="age">Age</label>
            <input type="number" id="age" name="age" value="{{ old('age') }}" min="15" max="60">
            @error('age')
                <p class="error-msg">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn-submit">Enregistrer</button>
    </form>

    <a href="{{ route('etudiants.index') }}" class="back-link">Retour a la liste</a>
</div>
@endsection
