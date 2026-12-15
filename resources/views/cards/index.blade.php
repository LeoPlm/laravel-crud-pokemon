@extends('layouts.app')

@section('title', 'Cartes')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0">Cartes</h1>
        <a href="{{ route('cards.create') }}" class="btn btn-primary">Nouvelle carte</a>
    </div>

    {{-- Formulaire en GET : les filtres restent dans l'URL --}}
    <form method="GET" action="{{ route('cards.index') }}" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Nom de la carte">
        </div>
        <div class="col-md-3">
            <select name="extension" class="form-select">
                <option value="">Toutes les extensions</option>
                @foreach ($extensions as $extension)
                    <option value="{{ $extension->id }}" @selected(request('extension') == $extension->id)>{{ $extension->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="type" class="form-select">
                <option value="">Tous les types</option>
                @foreach ($types as $type)
                    <option value="{{ $type->id }}" @selected(request('type') == $type->id)>{{ $type->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-secondary">Filtrer</button>
            <a href="{{ route('cards.index') }}" class="btn btn-link">Effacer</a>
        </div>
    </form>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th></th>
                <th>Nom</th>
                <th>Numéro</th>
                <th>Extension</th>
                <th>Types</th>
                <th>PV</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($cards as $card)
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
                    <td class="text-end">
                        <a href="{{ route('cards.edit', $card) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                        <form method="POST" action="{{ route('cards.destroy', $card) }}" class="d-inline" onsubmit="return confirm('Supprimer cette carte ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Aucune carte trouvée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $cards->links() }}
@endsection
