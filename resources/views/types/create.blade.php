@extends('layouts.app')

@section('title', 'Nouveau type')

@section('content')
    <h1>Nouveau type</h1>

    <form method="POST" action="{{ route('types.store') }}">
        @csrf
        @include('types._form')
        <button type="submit" class="btn btn-primary">Créer</button>
        <a href="{{ route('types.index') }}" class="btn btn-link">Annuler</a>
    </form>
@endsection
