# Gestion des etudiants avec Laravel

Cette application Laravel permet de gerer une liste d'etudiants avec les operations CRUD essentielles :

- ajouter un etudiant
- afficher la liste des etudiants
- modifier un etudiant
- supprimer un etudiant

## Fonctionnalites

- formulaire d'ajout avec validation serveur
- formulaire de modification reutilisant la meme structure que l'ajout
- suppression depuis la liste avec confirmation
- affichage des messages de succes apres chaque action
- architecture MVC simple a presenter dans un exercice Laravel

## Structure principale

- `app/Models/Etudiant.php` : modele Eloquent lie a la table `etudiants`
- `app/Http/Controllers/EtudiantController.php` : logique CRUD
- `routes/web.php` : routes web de l'application
- `resources/views/etudiants/index.blade.php` : tableau des etudiants avec actions
- `resources/views/etudiants/create.blade.php` : page d'ajout
- `resources/views/etudiants/edit.blade.php` : page de modification
- `resources/views/etudiants/partials/form.blade.php` : formulaire mutualise
- `DOCUMENTATION.txt` : documentation detaillee du projet

## Routes disponibles

- `GET /` : page d'accueil
- `GET /etudiants` : liste des etudiants
- `GET /etudiants/creer` : formulaire d'ajout
- `POST /etudiants` : enregistrement d'un etudiant
- `GET /etudiants/{etudiant}/modifier` : formulaire de modification
- `PUT /etudiants/{etudiant}` : mise a jour d'un etudiant
- `DELETE /etudiants/{etudiant}` : suppression d'un etudiant

## Installation

1. Installer les dependances :

```bash
composer install
```

2. Configurer le fichier `.env` pour la base de donnees MySQL.

3. Creer la base, puis lancer les migrations et les donnees de test :

```bash
php artisan migrate:fresh --seed
```

4. Lancer le serveur local :

```bash
php artisan serve
```

5. Ouvrir `http://127.0.0.1:8000`.

## Notes de presentation

- la validation est centralisee dans le controller pour l'ajout et la modification
- le formulaire a ete factorise dans un partial Blade pour mieux structurer les fichiers
- la suppression utilise une requete `DELETE` avec protection CSRF
