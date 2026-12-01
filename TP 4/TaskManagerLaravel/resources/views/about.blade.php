@extends('layouts.app')

@section('title', 'À propos')

@section('content')
    <h2>À propos de {{ $appName }}</h2>
    <p>{{ $appName }} est l'application fil conducteur du module
        Développement Web Backend. Dans cette version simplifiée, elle permet de :</p>

    <ul>
        @foreach ($features as $feature)
            <li>{{ $feature }}</li>
        @endforeach
    </ul>
@endsection
