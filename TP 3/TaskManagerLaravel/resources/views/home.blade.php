@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
    <h2>Bienvenue sur TaskManager</h2>
    <p>TaskManager est une petite application de gestion de tâches, construite
        pas à pas avec Laravel.</p>
    <p>
        <a class="btn" href="{{ route('tasks.index') }}">Voir la liste des tâches</a>
        <a class="btn" href="{{ route('about') }}">En savoir plus</a>
    </p>
@endsection
