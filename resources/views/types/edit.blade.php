@extends('layouts.app')

@section('title', 'Modifier '.$type->name)

@section('content')
    <h1>Modifier {{ $type->name }}</h1>

    <form method="POST" action="{{ route('types.update', $type) }}">
        @csrf
        @method('PUT')
        @include('types._form')
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="{{ route('types.show', $type) }}" class="btn btn-link">Annuler</a>
    </form>
@endsection
