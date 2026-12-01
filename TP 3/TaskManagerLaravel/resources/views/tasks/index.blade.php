@extends('layouts.app')

@section('title', 'Liste des tâches')

@section('content')
    <h2>Liste des tâches</h2>
    <p>Voici les tâches enregistrées dans l'application TaskManager.
        Nombre de tâches : <strong>{{ $total }}</strong></p>

    @if ($total === 0)
        <p>Aucune tâche à afficher pour le moment.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Priorité</th>
                    <th>Statut</th>
                    <th>Date limite</th>
                    <th>Détails</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tasks as $task)
                    <tr>
                        <td>{{ $task['id_task'] }}</td>
                        <td>{{ $task['title'] }}</td>
                        <td>{{ $task['priority'] }}</td>
                        <td>{{ $task['status'] }}</td>
                        <td>{{ $task['due_date'] ?? 'Non définie' }}</td>
                        <td>
                            <a href="{{ route('tasks.show', ['id' => $task['id_task']]) }}">
                                Détails
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
