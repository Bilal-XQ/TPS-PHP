
---

## Annexe — Code complet prêt à l'emploi (adapté à ton projet TP 3)

Si tu as copié `TP 3/TaskManagerLaravel` dans `TP 4/TaskManagerLaravel`, voici les **4 fichiers complets** déjà adaptés pour garder `home`, `about`, `getTasks()`, `id_task` et le tableau `<table>` du TP 3 sans rien casser.

### 1. `routes/web.php`
```php
<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', [TaskController::class, 'about'])->name('about');

Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');

Route::get('/tasks/create', [TaskController::class, 'create'])
    ->name('tasks.create');

Route::post('/tasks', [TaskController::class, 'store'])
    ->name('tasks.store');

Route::get('/tasks/{id}', [TaskController::class, 'show'])
    ->whereNumber('id')
    ->name('tasks.show');
```

### 2. `resources/views/tasks/create.blade.php`
```blade
@extends('layouts.app')

@section('title', 'Nouvelle tâche')

@section('content')
    <style>
        .task-form { max-width: 560px; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; font-weight: bold; margin-bottom: .3rem; }
        .form-group input,
        .form-group select,
        .form-group textarea { width: 100%; padding: 0.5rem; box-sizing: border-box; }
        .btn-submit { padding: 0.6rem 1.2rem; cursor: pointer; }
        .is-invalid { border: 2px solid #c0392b; background: #fdecea; }
        .error-message { color: #c0392b; font-size: 0.9rem; margin: 0.3rem 0 0; }
        .alert-danger {
            background: #fdecea; border: 1px solid #c0392b; color: #7b241c;
            padding: 0.8rem 1rem; margin-bottom: 1rem; max-width: 560px;
        }
        .alert-danger ul { margin: 0.4rem 0 0; padding-left: 1.2rem; }
    </style>

    <h2>Ajouter une tâche</h2>

    {{-- Récapitulatif global des erreurs --}}
    @if ($errors->any())
        <div class="alert-danger" role="alert">
            <strong>Le formulaire contient {{ $errors->count() }} erreur(s) :</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="task-form" method="POST" novalidate
          action="{{ route('tasks.store') }}">
        @csrf

        {{-- Titre : écriture explicite avec has() et first() --}}
        <div class="form-group">
            <label for="title">Titre *</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}"
                   class="{{ $errors->has('title') ? 'is-invalid' : '' }}" required>
            @if ($errors->has('title'))
                <p class="error-message">{{ $errors->first('title') }}</p>
            @endif
        </div>

        {{-- Description : le contenu du textarea est collé au '>' de la balise --}}
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"
                      class="@error('description') is-invalid @enderror"
            >{{ old('description') }}</textarea>
            @error('description')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        {{-- Priorité : @selected() restaure l'option choisie --}}
        <div class="form-group">
            <label for="priority">Priorité *</label>
            <select id="priority" name="priority" required
                    class="@error('priority') is-invalid @enderror">
                <option value="">-- Choisir une priorité --</option>
                <option value="low" @selected(old('priority') === 'low')>
                    Basse
                </option>
                <option value="medium" @selected(old('priority') === 'medium')>
                    Moyenne
                </option>
                <option value="high" @selected(old('priority') === 'high')>
                    Haute
                </option>
            </select>
            @error('priority')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="due_date">Date d'échéance</label>
            <input type="date" id="due_date" name="due_date"
                   value="{{ old('due_date') }}"
                   class="@error('due_date') is-invalid @enderror">
            @error('due_date')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn-submit">Enregistrer la tâche</button>
        <a href="{{ route('tasks.index') }}">Annuler</a>
    </form>
@endsection
```

### 3. `app/Http/Controllers/TaskController.php` (méthodes à ajouter en gardant `getTasks()`, `index()`, `show()`, `about()`)
Ajoute ces `use` en haut du fichier :
```php
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
```
Et ajoute ces deux méthodes dans la classe `TaskController` :
```php
    /**
     * Affiche le formulaire d'ajout d'une tâche.
     */
    public function create(): View
    {
        return view('tasks.create');
    }

    /**
     * Reçoit et valide les données du formulaire d'ajout.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:100',
            'description' => 'nullable|string',
            'priority'    => 'required|in:low,medium,high',
            'due_date'    => 'nullable|date',
        ]);

        $task = [
            'id_task'     => count($this->getTasks()) + 1,
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'priority'    => $validated['priority'],
            'due_date'    => $validated['due_date'] ?? null,
        ];

        return redirect()
            ->route('tasks.index')
            ->with('submitted_task', $task);
    }
```

### 4. `resources/views/tasks/index.blade.php` (ajout du lien et de l'encadré flash)
Juste après le paragraphe de présentation dans `@section('content')`, ajoute :
```blade
    <style>
        .flash-box {
            background: #e8f5e9; border: 1px solid #2e7d32;
            padding: 0.8rem 1rem; margin-bottom: 1rem;
        }
    </style>

    <p><a class="btn" href="{{ route('tasks.create') }}">+ Ajouter une tâche</a></p>

    @if (session('submitted_task'))
        <div class="flash-box">
            <strong>Données validées reçues (non enregistrées) :</strong>
            <ul>
                @foreach (session('submitted_task') as $field => $value)
                    <li><code>{{ $field }}</code> : {{ $value ?? '(vide)' }}</li>
                @endforeach
            </ul>
            <small>La liste ne change pas : rien n'est stocké.</small>
        </div>
    @endif
```
