{{-- Champs partagés par la création et la modification. old() conserve la saisie après une erreur. --}}
<div class="mb-3">
    <label for="name" class="form-label">Nom</label>
    <input type="text" id="name" name="name" value="{{ old('name', $extension->name) }}" class="form-control" required>
</div>

<div class="mb-3">
    <label for="release_date" class="form-label">Date de sortie</label>
    {{-- Le champ date attend le format AAAA-MM-JJ --}}
    <input type="date" id="release_date" name="release_date" value="{{ old('release_date', $extension->release_date?->format('Y-m-d')) }}" class="form-control">
</div>
