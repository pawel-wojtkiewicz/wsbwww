<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOcenaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'uczen_id' => 'required|exists:users,id',
            'przedmiot_id' => 'required|exists:przedmioty,id',
            'wartosc' => 'required|numeric|between:1,6',
            
            // ZMODYFIKOWANE: Dodano regex wymuszający wielką literę na początku
            'opis' => [
                'nullable', 
                'string', 
                'max:255', 
                'regex:/^[A-ZĄĆĘŁŃÓŚŹŻ].*$/' // Uwzględnia polskie znaki
            ],
        ];
    }

    // DODANO: Własne komunikaty błędów
    public function messages(): array
    {
        return [
            'opis.regex' => 'Opis oceny musi zaczynać się od wielkiej litery.',
        ];
    }
}