<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Accueil') – TaskManager</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f5f7;
               color: #222; margin: 0; }
        .container { max-width: 900px; margin: 0 auto; padding: 16px; }
        header { background: #1f3a5f; color: #fff; }
        header h1 { margin: 0; font-size: 1.6rem; }
        header p { margin: 4px 0 0; font-size: 0.9rem; opacity: 0.85; }
        nav { background: #e8ecf1; border-bottom: 1px solid #d0d4da; }
        nav a { display: inline-block; margin-right: 16px; color: #1f3a5f;
                text-decoration: none; font-weight: bold; }
        nav a.active { background: #1f3a5f; color: #fff; padding: 4px 10px;
                       border-radius: 4px; }
        h2 { color: #1f3a5f; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { border: 1px solid #d0d4da; padding: 8px; text-align: left; }
        th { background: #e8ecf1; }
        dt { font-weight: bold; margin-top: 12px; }
        dd { margin: 2px 0 0; }
        .btn { display: inline-block; padding: 6px 12px; border: 1px solid #1f3a5f;
               border-radius: 4px; color: #1f3a5f; text-decoration: none; }
        footer { color: #666; font-size: 0.85rem; }
    </style>
</head>
<body>
    {{-- Zone d'en-tête --}}
    <header>
        <div class="container">
            <h1>TaskManager</h1>
            <p>Gestion simple de tâches – TP Laravel</p>
        </div>
    </header>

    {{-- Zone de navigation --}}
    <nav>
        <div class="container">
            <a href="{{ route('home') }}"
               class="{{ request()->routeIs('home') ? 'active' : '' }}">Accueil</a>

            <a href="{{ route('tasks.index') }}"
               class="{{ request()->routeIs('tasks.*') ? 'active' : '' }}">Liste des tâches</a>

            <a href="{{ route('about') }}"
               class="{{ request()->routeIs('about') ? 'active' : '' }}">À propos</a>
        </div>
    </nav>

    {{-- Zone de contenu : remplie par chaque page --}}
    <main class="container">
        @yield('content')
    </main>

    {{-- Pied de page --}}
    <footer class="container">
        <p>TaskManager – TP Laravel : routage, contrôleurs et vues Blade</p>
    </footer>
</body>
</html>
