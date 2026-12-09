<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['extension_id', 'name', 'number', 'hp', 'rarity', 'image', 'api_id'])]
class Card extends Model
{
    public function extension(): BelongsTo
    {
        return $this->belongsTo(Extension::class);
    }

    public function types(): BelongsToMany
    {
        return $this->belongsToMany(Type::class);
    }
}
