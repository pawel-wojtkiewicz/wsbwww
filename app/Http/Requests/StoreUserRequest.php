<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // WAŻNE: Musi być true, inaczej dostaniesz błąd 403 (Forbidden)
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'imie' => 'required|string|max:255',
            'nazwisko' => 'required|string|max:255',
            // Sprawdzamy, czy login jest unikalny w tabeli users
            'login' => 'required|string|unique:users,login|max:255',
            'password' => 'required|string|min:8',
            // Akceptujemy tylko poprawne role
            'role' => 'required|in:admin,nauczyciel,uczen,rodzic',
        ];
    }
}
