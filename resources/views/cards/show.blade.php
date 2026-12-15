@extends('layouts.app')

@section('title', $card->name)

@section('content')
    <h1>{{ $card->name }}</h1>

    <dl class="row">
        <dt class="col-sm-2">Extension</dt>
        <dd class="col-sm-10">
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
        </dd>

        <dt class="col-sm-2">Numéro</dt>
        <dd class="col-sm-10">{{ $card->number }}</dd>

        <dt class="col-sm-2">Types</dt>
        <dd class="col-sm-10">
            @forelse ($card->types as $type)
                <a href="{{ route('types.show', $type) }}" class="badge text-bg-secondary text-decoration-none">{{ $type->name }}</a>
            @empty
                —
            @endforelse
        </dd>

        <dt class="col-sm-2">PV</dt>
        <dd class="col-sm-10">{{ $card->hp ?? '—' }}</dd>

        <dt class="col-sm-2">Rareté</dt>
        <dd class="col-sm-10">{{ $card->rarity ?? '—' }}</dd>

        <dt class="col-sm-2"></dt>
        <dd>
            @if ($card->image)
                <img
                    src="{{ $card->image }}"
                    alt="{{ $card->name }}"
                    loading="lazy"
                    class="w-full rounded-lg"
                >
            @else
                Image indisponible
           @endif
    </dl>

    <a href="{{ route('cards.edit', $card) }}" class="btn btn-primary">Modifier</a>
    <form method="POST" action="{{ route('cards.destroy', $card) }}" class="d-inline" onsubmit="return confirm('Supprimer cette carte ?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Supprimer</button>
    </form>
    <a href="{{ route('cards.index') }}" class="btn btn-link">Retour à la liste</a>
@endsection
