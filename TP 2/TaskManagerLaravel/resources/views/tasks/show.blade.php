@extends('layouts.main')

@section('content')
    <h2>Détails de la tâche n° {{ $task->id_task }}</h2>

    <dl class="details">
        <dt>Titre</dt>
        <dd>{{ $task->title }}</dd>
        <dt>Description</dt>
        <dd>{{ $task->description ?? 'Aucune description' }}</dd>
        <dt>Date de création</dt>
        <dd>{{ $task->creation_date }}</dd>
        <dt>Date limite</dt>
        <dd>{{ $task->due_date ?? 'Non définie' }}</dd>
        <dt>Priorité</dt>
        <dd>{{ $task->priority }}</dd>
        <dt>Statut</dt>
        <dd>{{ $task->status }}</dd>
    </dl>

    <h2>Changer le statut</h2>
    <form method="POST" action="{{ route('tasks.status', $task) }}" class="search-form">
        @csrf
        <select name="status">
            @foreach ($statuses as $s)
                <option value="{{ $s }}" {{ $task->status === $s ? 'selected' : '' }}>{{ $s }}</option>
            @endforeach
        </select>
        <button type="submit">Mettre à jour le statut</button>
    </form>

    <p>
        <a class="btn" href="{{ route('tasks.edit', $task) }}">Modifier</a>
        <a class="btn" href="{{ route('tasks.index') }}">Retour à la liste</a>
    </p>
@endsection

