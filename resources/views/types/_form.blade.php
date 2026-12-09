{{-- Champs partagés par la création et la modification. old() conserve la saisie après une erreur. --}}
<div class="mb-3">
    <label for="name" class="form-label">Nom</label>
    <input type="text" id="name" name="name" value="{{ old('name', $type->name) }}" class="form-control" required>
</div>
