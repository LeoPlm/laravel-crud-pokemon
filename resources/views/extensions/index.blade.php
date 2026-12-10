@extends('layouts.app')

@section('title', 'Extensions')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0">Extensions</h1>
        <a href="{{ route('extensions.create') }}" class="btn btn-primary">Nouvelle extension</a>
    </div>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Logo</th>
                <th>Date de sortie</th>
                <th>Cartes</th>
                <th>Symbole</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($extensions as $extension)
                <tr>
                    <td><a href="{{ route('extensions.show', $extension) }}">{{ $extension->name }}</a></td>
                    <td>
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
                    </td>
                    <td>{{ $extension->release_date?->format('d/m/Y') ?? '—' }}</td>
                    {{-- cards_count vient de withCount('cards') dans le contrôleur --}}
                    <td>{{ $extension->cards_count }}</td>
                    <td>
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
                    </td>
                    <td class="text-end">
                        <a href="{{ route('extensions.edit', $extension) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                        <form method="POST" action="{{ route('extensions.destroy', $extension) }}" class="d-inline" onsubmit="return confirm('Supprimer cette extension et toutes ses cartes ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">Aucune extension.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $extensions->links() }}
@endsection
