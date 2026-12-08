<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CardRequest extends FormRequest
{
    public function authorize(): bool
    {
        // L'accès est déjà protégé par le middleware "auth"
        return true;
    }

    public function rules(): array
    {
        return [
            'extension_id' => ['required', 'integer', 'exists:extensions,id'],
            'name' => ['required', 'string', 'max:255'],
            'number' => ['required', 'string', 'max:20'],
            'hp' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'rarity' => ['nullable', 'string', 'max:255'],
            'types' => ['nullable', 'array'],
            'types.*' => ['integer', 'distinct', 'exists:types,id'],
        ];
    }
}
