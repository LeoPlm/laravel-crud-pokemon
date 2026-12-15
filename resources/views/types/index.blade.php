@extends('layouts.app')

@section('title', 'Types')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0">Types</h1>
        <a href="{{ route('types.create') }}" class="btn btn-primary">Nouveau type</a>
    </div>

    <table class="table table-striped align-middle">
        <thead>
        <tr>
            <th>Nom</th>
            <th>Cartes</th>
            <th class="text-end">Actions</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($types as $type)
            <tr>
                <td><a href="{{ route('types.show', $type) }}">{{ $type->name }}</a></td>
                {{-- cards_count vient de withCount('cards') dans le contrôleur --}}
                <td>{{ $type->cards_count }}</td>
                <td class="text-end">
                    <a href="{{ route('types.edit', $type) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                    <form method="POST" action="{{ route('types.destroy', $type) }}" class="d-inline" onsubmit="return confirm('Supprimer ce type ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center text-muted">Aucun type.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    {{ $types->links() }}
@endsection
