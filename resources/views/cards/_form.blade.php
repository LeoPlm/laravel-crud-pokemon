{{-- Champs partagés par la création et la modification. old() conserve la saisie après une erreur. --}}
@php
    // Après une erreur, on reprend les cases envoyées, même si aucune n'était cochée
    $checkedTypes = session()->hasOldInput() ? old('types', []) : $card->types->pluck('id')->all();
@endphp

<div class="mb-3">
    <label for="name" class="form-label">Nom</label>
    <input type="text" id="name" name="name" value="{{ old('name', $card->name) }}" class="form-control" required>
</div>

<div class="mb-3">
    <label for="extension_id" class="form-label">Extension</label>
    <select id="extension_id" name="extension_id" class="form-select" required>
        <option value="">Choisir une extension</option>
        @foreach ($extensions as $extension)
            <option value="{{ $extension->id }}" @selected(old('extension_id', $card->extension_id) == $extension->id)>{{ $extension->name }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="number" class="form-label">Numéro</label>
    <input type="text" id="number" name="number" value="{{ old('number', $card->number) }}" class="form-control" required>
</div>

<div class="mb-3">
    <label for="hp" class="form-label">PV</label>
    <input type="number" id="hp" name="hp" value="{{ old('hp', $card->hp) }}" min="0" max="1000" class="form-control">
</div>

<div class="mb-3">
    <label for="rarity" class="form-label">Rareté</label>
    <input type="text" id="rarity" name="rarity" value="{{ old('rarity', $card->rarity) }}" class="form-control">
</div>

<fieldset class="mb-3">
    <legend class="form-label fs-6">Types</legend>
    @foreach ($types as $type)
        <div class="form-check form-check-inline">
            <input type="checkbox" id="type_{{ $type->id }}" name="types[]" value="{{ $type->id }}" class="form-check-input" @checked(in_array($type->id, $checkedTypes))>
            <label for="type_{{ $type->id }}" class="form-check-label">{{ $type->name }}</label>
        </div>
    @endforeach
</fieldset>
