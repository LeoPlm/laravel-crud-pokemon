@extends('layouts.app')

@section('title', 'Modifier '.$extension->name)

@section('content')
    <h1>Modifier {{ $extension->name }}</h1>

    <form method="POST" action="{{ route('extensions.update', $extension) }}">
        @csrf
        @method('PUT')
        @include('extensions._form')
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="{{ route('extensions.show', $extension) }}" class="btn btn-link">Annuler</a>
    </form>
@endsection
