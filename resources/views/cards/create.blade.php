@extends('layouts.app')

@section('title', 'Nouvelle carte')

@section('content')
    <h1>Nouvelle carte</h1>

    <form method="POST" action="{{ route('cards.store') }}">
        @csrf
        @include('cards._form')
        <button type="submit" class="btn btn-primary">Créer</button>
        <a href="{{ route('cards.index') }}" class="btn btn-link">Annuler</a>
    </form>
@endsection
