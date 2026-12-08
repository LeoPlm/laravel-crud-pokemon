@extends('layouts.app')

@section('title', 'Modifier '.$card->name)

@section('content')
    <h1>Modifier {{ $card->name }}</h1>

    <form method="POST" action="{{ route('cards.update', $card) }}">
        @csrf
        @method('PUT')
        @include('cards._form')
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="{{ route('cards.show', $card) }}" class="btn btn-link">Annuler</a>
    </form>
@endsection
