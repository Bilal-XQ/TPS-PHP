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

    <h1>Ajouter une tâche</h1>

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
            <label for="status">Statut *</label>
            <select id="status" name="status" required
                    class="@error('status') is-invalid @enderror">
                <option value="">-- Choisir un statut --</option>
                <option value="pending" @selected(old('status') === 'pending')>
                    À faire
                </option>
                <option value="in_progress" @selected(old('status') === 'in_progress')>
                    En cours
                </option>
                <option value="completed" @selected(old('status') === 'completed')>
                    Terminée
                </option>
            </select>
            @error('status')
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
