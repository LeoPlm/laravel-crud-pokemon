@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0">Tableau de bord</h1>
    </div>

    <table class="table table-striped align-middle">
        <thead>
        <tr>
            <th><a class="nav-link" href="{{ route('cards.index') }}">Nombre de cartes</a></th>
            <th><a class="nav-link" href="{{ route('extensions.index') }}">Nombre d'extensions</a></th>
            <th><a class="nav-link" href="{{ route('types.index') }}">Nombre de types</a></th>
        </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $cards }}</td>
                <td>{{ $extensions }}</td>
                <td>{{ $types }}</td>
            </tr>
        </tbody>
    </table>

    <br>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">5 dernières cartes ajoutées</h2>
        <a href="{{ route('cards.create') }}" class="btn btn-primary">Nouvelle carte</a>
    </div>

    <table class="table table-striped align-middle">
        <thead>
        <tr>
            <th></th>
            <th>Nom</th>
            <th>Numéro</th>
            <th>Extension</th>
            <th>Types</th>
            <th>PV</th>
            <th>Rareté</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($lastFiveCards as $card)
            <tr>
                <td>
                    <a href="{{ route('cards.show', $card) }}">
                        @if ($card->image)
                            <img
                                src="{{ $card->image }}"
                                alt="{{ $card->name }}"
                                loading="lazy"
                                class="w-full rounded-lg"
                            >
                        @else
                            {{ $card->name }}
                        @endif
                    </a>
                </td>
                <td><a href="{{ route('cards.show', $card) }}">{{ $card->name }}</a></td>
                <td>{{ $card->number }}</td>
                <td>
                    <a href="{{ route('extensions.show', $card->extension) }}">
                        @if ($card->extension->logo)
                            <img
                                src="{{ $card->extension->logo }}"
                                alt="Logo de {{ $card->extension->name }}"
                                loading="lazy"
                                style="max-width: 200px; max-height: 60px; object-fit: contain;"
                            >
                        @else
                            {{ $card->extension->name }}
                        @endif
                    </a>
                </td>
                <td>
                    @foreach ($card->types as $type)
                        <a href="{{ route('types.show', $type) }}" class="badge text-bg-secondary text-decoration-none">{{ $type->name }}</a>
                    @endforeach
                </td>
                <td>{{ $card->hp ?? '—' }}</td>
                <td>{{ $card->rarity ?? '—' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center text-muted">Aucune carte trouvée.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
