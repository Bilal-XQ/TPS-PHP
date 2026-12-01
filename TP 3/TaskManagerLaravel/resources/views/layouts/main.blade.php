<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'TaskManager' }} – TaskManager</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<header class="container">
    <h1><a href="{{ route('tasks.index') }}">TaskManager</a></h1>
</header>
<main class="container">
    @if (session('notice'))
        <p class="notice">{{ session('notice') }}</p>
    @endif
    @yield('content')
</main>
<footer class="container">
    <p>TaskManager – TP Backend PHP/MySQL – Architecture MVC (Laravel)</p>
</footer>
</body>
</html>

