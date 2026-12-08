@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
    <div class="col-md-5 mx-auto">
        <h1>Connexion</h1>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Adresse e-mail</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">Se connecter</button>
            <a href="{{ route('register') }}" class="ms-3">Créer un compte</a>
        </form>
    </div>
@endsection
