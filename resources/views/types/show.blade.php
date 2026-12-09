@extends('layouts.app')

@section('title', $type->name)

@section('content')
    <h1>{{ $type->name }}</h1>

    <dl class="row">
        <dt class="col-sm-2">Cartes</dt>
        <dd class="col-sm-10">{{ $cards->total() }}</dd>
    </dl>

    <div class="mb-4">
        <a href="{{ route('types.edit', $type) }}" class="btn btn-primary">Modifier</a>
        <form method="POST" action="{{ route('types.destroy', $type) }}" class="d-inline" onsubmit="return confirm('Supprimer ce type ?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Supprimer</button>
        </form>
        <a href="{{ route('types.index') }}" class="btn btn-link">Retour à la liste</a>
    </div>

    <h2>Cartes du type</h2>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>Numéro</th>
                <th>Nom</th>
                <th>Extensions</th>
                <th>PV</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($cards as $card)
                <tr>
                    <td>{{ $card->number }}</td>
                    <td><a href="{{ route('cards.show', $card) }}">{{ $card->name }}</a></td>
                    <td><a href="{{ route('extensions.show', $card->extension->id) }}" class="badge text-bg-secondary text-decoration-none">{{ $card->extension->name }}</a></td>
                    <td>{{ $card->hp ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">Aucune carte avec ce type.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $cards->links() }}
@endsection
