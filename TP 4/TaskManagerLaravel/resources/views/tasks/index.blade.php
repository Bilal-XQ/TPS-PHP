@extends('layouts.app')

@section('title', 'Liste des tâches')

@section('content')
    <h2>Liste des tâches</h2>
    <p>Voici les tâches enregistrées dans l'application TaskManager.
        Nombre de tâches : <strong>{{ $total }}</strong></p>

    <style>
        .flash-box {
            background: #e8f5e9; border: 1px solid #2e7d32;
            padding: 0.8rem 1rem; margin-bottom: 1rem;
        }
    </style>

    <p><a class="btn" href="{{ route('tasks.create') }}">+ Ajouter une tâche</a></p>

    @if (session('success'))
        <div class="flash-box">
            <strong>{{ session('success') }}</strong>
        </div>
    @endif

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
