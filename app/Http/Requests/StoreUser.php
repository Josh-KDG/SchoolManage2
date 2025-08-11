<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUser extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }


    protected $fillable = [
    'name',
    'Prenom',
    'email',
    'rôle',
    'password',
];

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'rôle' => 'required|in:Eleve,Directeur,Enseignant,Surveillant,Secretaire',
        'password' => 'required|min:8|confirmed',
        ];
    }
}
