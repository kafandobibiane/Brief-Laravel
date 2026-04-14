@extends('layouts.app')

@section('titre', 'Liste des etudiants')

@section('contenu')
<style>
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 32px;
    }

    .page-header h1 {
        font-size: 24px;
        font-weight: 700;
        color: #1a1a2e;
    }

    .btn-add {
        background-color: #1a56db;
        color: #ffffff;
        padding: 10px 22px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
    }

    .btn-add:hover {
        background-color: #1648c0;
    }

    .empty-state {
        background-color: #ffffff;
        padding: 60px;
        text-align: center;
        color: #4a5568;
        font-size: 15px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background-color: #ffffff;
    }

    thead {
        background-color: #1a56db;
        color: #ffffff;
    }

    thead th {
        padding: 14px 18px;
        text-align: left;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    tbody tr {
        border-bottom: 1px solid #e8edf5;
    }

    tbody tr:last-child {
        border-bottom: none;
    }

    tbody tr:hover {
        background-color: #f0f5ff;
    }

    tbody td {
        padding: 14px 18px;
        font-size: 14px;
        color: #2d3748;
    }

    .badge {
        display: inline-block;
        background-color: #e8f0fe;
        color: #1a56db;
        padding: 3px 10px;
        font-size: 12px;
        font-weight: 500;
    }

    .total-count {
        font-size: 14px;
        color: #4a5568;
        margin-bottom: 16px;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .actions {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .btn-action {
        display: inline-block;
        padding: 8px 14px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .btn-edit {
        background-color: #e8f0fe;
        color: #1a56db;
    }

    .btn-delete {
        background-color: #fdecea;
        color: #c0392b;
    }

    .delete-form {
        margin: 0;
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .empty-state {
            padding: 32px 20px;
        }
    }
</style>

<div class="page-header">
    <h1>Liste des etudiants</h1>
    <a href="{{ route('etudiants.create') }}" class="btn-add">Ajouter</a>
</div>

<p class="total-count">{{ $etudiants->count() }} etudiant(s) au total</p>

@if ($etudiants->isEmpty())
    <div class="empty-state">
        Aucun etudiant enregistre pour le moment.
    </div>
@else
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prenom</th>
                    <th>Email</th>
                    <th>Filiere</th>
                    <th>Age</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($etudiants as $etudiant)
                    <tr>
                        <td>{{ $etudiant->nom }}</td>
                        <td>{{ $etudiant->prenom }}</td>
                        <td>{{ $etudiant->email }}</td>
                        <td><span class="badge">{{ $etudiant->filiere }}</span></td>
                        <td>{{ $etudiant->age }} ans</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('etudiants.edit', $etudiant) }}" class="btn-action btn-edit">Modifier</a>
                                <form action="{{ route('etudiants.destroy', $etudiant) }}" method="POST" class="delete-form" onsubmit="return confirm('Voulez-vous vraiment supprimer cet etudiant ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
