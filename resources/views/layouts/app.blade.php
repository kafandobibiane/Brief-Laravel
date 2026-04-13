<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titre', 'Gestion Etudiants')</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7fb;
            color: #1a1a2e;
            min-height: 100vh;
        }

        nav {
            background-color: #1a56db;
            padding: 16px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        nav .logo {
            color: #ffffff;
            font-size: 18px;
            font-weight: 600;
            text-decoration: none;
            letter-spacing: 0.5px;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 30px;
        }

        nav ul a {
            color: #cce0ff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.2s;
        }

        nav ul a:hover {
            color: #ffffff;
        }

        .container {
            max-width: 960px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .alert-success {
            background-color: #e8f5e9;
            color: #2e7d32;
            padding: 12px 18px;
            border-left: 4px solid #4caf50;
            margin-bottom: 24px;
            font-size: 14px;
        }

        footer {
            text-align: center;
            padding: 24px;
            font-size: 13px;
            color: #8896a7;
            border-top: 1px solid #e0e7ef;
            margin-top: 60px;
        }

        @media (max-width: 768px) {
            nav {
                padding: 16px 20px;
                flex-direction: column;
                gap: 16px;
            }

            nav ul {
                gap: 18px;
                flex-wrap: wrap;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
<nav>
    <a href="{{ route('accueil') }}" class="logo">Gestion Des Données</a>
    <ul>
        <li><a href="{{ route('accueil') }}">Accueil</a></li>
        <li><a href="{{ route('etudiants.index') }}">Etudiants</a></li>
        <li><a href="{{ route('etudiants.create') }}">Ajouter</a></li>
    </ul>
</nav>

<div class="container">
    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @yield('contenu')
</div>

<footer>
    Application Laravel - Gestion des Etudiants
</footer>
</body>
</html>
