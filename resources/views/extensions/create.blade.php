@extends('layouts.app')

@section('title', 'Nouvelle extension')

@section('content')
    <h1>Nouvelle extension</h1>

    <form method="POST" action="{{ route('extensions.store') }}">
        @csrf
        @include('extensions._form')
        <button type="submit" class="btn btn-primary">Créer</button>
        <a href="{{ route('extensions.index') }}" class="btn btn-link">Annuler</a>
    </form>
@endsection
