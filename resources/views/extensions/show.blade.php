@extends('layouts.app')

@section('title', $extension->name)

@section('content')
    <h1>
        {{ $extension->name }}
        @if ($extension->logo)
            <img
                src="{{ $extension->logo }}"
                alt="Logo de {{ $extension->name }}"
                loading="lazy"
                style="max-width: 200px; max-height: 60px; object-fit: contain;"
            >
        @else
            Logo indisponible
        @endif
        @if ($extension->symbol)
            <img
                src="{{ $extension->symbol }}"
                alt="Symbole de {{ $extension->name }}"
                loading="lazy"
                class="w-full rounded-lg"
            >
        @else
            Symbole indisponible
        @endif
    </h1>

    <dl class="row">
        <dt class="col-sm-2">Date de sortie</dt>
        <dd class="col-sm-10">{{ $extension->release_date?->format('d/m/Y') ?? '—' }}</dd>

        <dt class="col-sm-2">Cartes</dt>
        <dd class="col-sm-10">{{ $cards->total() }}</dd>
    </dl>

    <div class="mb-4">
        <a href="{{ route('extensions.edit', $extension) }}" class="btn btn-primary">Modifier</a>
        <form method="POST" action="{{ route('extensions.destroy', $extension) }}" class="d-inline" onsubmit="return confirm('Supprimer cette extension et toutes ses cartes ?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Supprimer</button>
        </form>
        <a href="{{ route('extensions.index') }}" class="btn btn-link">Retour à la liste</a>
    </div>

    <h2>Cartes de l'extension</h2>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>Numéro</th>
                <th>Nom</th>
                <th>Types</th>
                <th>PV</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($cards as $card)
                <tr>
                    <td>{{ $card->number }}</td>
                    <td><a href="{{ route('cards.show', $card) }}">{{ $card->name }}</a></td>
                    <td>
                        @foreach ($card->types as $type)
                            <a href="{{ route('types.show', $type) }}" class="badge text-bg-secondary text-decoration-none">{{ $type->name }}</a>
                        @endforeach
                    </td>
                    <td>{{ $card->hp ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">Aucune carte dans cette extension.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $cards->links() }}
@endsection
