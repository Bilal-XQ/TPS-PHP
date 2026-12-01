@extends('layouts.main')

@section('content')
    <h2>Modifier la tâche n° {{ $task->id_task }}</h2>

    @if ($errors->any())
        <div class="errors">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('tasks.update', $task) }}">
        @csrf
        @method('PUT')

        <label for="title">Titre *</label>
        <input type="text" id="title" name="title" maxlength="100" required value="{{ old('title', $task->title) }}">

        <label for="description">Description</label>
        <textarea id="description" name="description" maxlength="1000">{{ old('description', $task->description) }}</textarea>

        <label for="due_date">Date limite (facultative)</label>
        <input type="date" id="due_date" name="due_date" value="{{ old('due_date', $task->due_date) }}">

        <label for="priority">Priorité</label>
        <select id="priority" name="priority">
            @foreach ($priorities as $p)
                <option value="{{ $p }}" {{ old('priority', $task->priority) === $p ? 'selected' : '' }}>{{ $p }}</option>
            @endforeach
        </select>

        <label for="status">Statut</label>
        <select id="status" name="status">
            @foreach ($statuses as $s)
                <option value="{{ $s }}" {{ old('status', $task->status) === $s ? 'selected' : '' }}>{{ $s }}</option>
            @endforeach
        </select>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Mettre à jour</button>
            <a class="btn" href="{{ route('tasks.index') }}">Annuler</a>
        </div>
    </form>
@endsection

