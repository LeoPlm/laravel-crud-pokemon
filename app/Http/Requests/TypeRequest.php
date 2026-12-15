<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        // L'accès est déjà protégé par le middleware "auth"
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'unique:types', 'max:255'],
        ];
    }
}
