@extends('layouts.main')

@section('content')
    <h2>{{ $title }}</h2>

    <form method="GET" action="{{ route('tasks.index') }}" class="search-form">
        <input type="text" name="q" placeholder="Rechercher par titre..." value="{{ $keyword }}">
        <button type="submit">Rechercher</button>
        <a class="btn" href="{{ route('tasks.index') }}">Réinitialiser</a>
        <a class="btn btn-primary" href="{{ route('tasks.create') }}">+ Nouvelle tâche</a>
    </form>

    @if ($tasks->isEmpty())
        <p>Aucune tâche à afficher.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Priorité</th>
                    <th>Statut</th>
                    <th>Date limite</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tasks as $task)
                    <tr>
                        <td>
                            <a href="{{ route('tasks.show', $task) }}">{{ $task->title }}</a>
                        </td>
                        <td>{{ $task->priority }}</td>
                        <td>{{ $task->status }}</td>
                        <td>{{ $task->due_date ?? '—' }}</td>
                        <td class="actions">
                            <a class="btn" href="{{ route('tasks.show', $task) }}">Détails</a>
                            <a class="btn" href="{{ route('tasks.edit', $task) }}">Modifier</a>
                            <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="inline"
                                  onsubmit="return confirm('Supprimer cette tâche ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection

