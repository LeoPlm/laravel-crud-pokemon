<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExtensionRequest extends FormRequest
{
    public function authorize(): bool
    {
        // L'accès est déjà protégé par le middleware "auth"
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'release_date' => ['nullable', 'date'],
        ];
    }
}
