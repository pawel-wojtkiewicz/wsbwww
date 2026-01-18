<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class StorePrzedmiotRequest extends FormRequest
{
    public function authorize(): bool { return true; } // WAŻNE
    public function rules(): array {
        return ['nazwa' => 'required|string|max:255|unique:przedmioty,nazwa'];
    }
}