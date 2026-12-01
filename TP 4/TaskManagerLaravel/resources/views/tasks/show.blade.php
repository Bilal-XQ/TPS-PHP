@extends('layouts.app')

@section('title', 'Détails de la tâche')

@section('content')
    <h2>Détails de la tâche n° {{ $task['id_task'] }}</h2>

    <dl>
        <dt>Titre</dt>
        <dd>{{ $task['title'] }}</dd>

        <dt>Description</dt>
        <dd>
            @if ($task['description'])
                {{ $task['description'] }}
            @else
                Aucune description
            @endif
        </dd>

        <dt>Date de création</dt>
        <dd>{{ $task['creation_date'] }}</dd>

        <dt>Date limite</dt>
        <dd>{{ $task['due_date'] ?? 'Non définie' }}</dd>

        <dt>Priorité</dt>
        <dd>{{ $task['priority'] }}</dd>

        <dt>Statut</dt>
        <dd>{{ $task['status'] }}</dd>
    </dl>

    <p><a class="btn" href="{{ route('tasks.index') }}">Retour à la liste</a></p>
@endsection
