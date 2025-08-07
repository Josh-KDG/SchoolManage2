<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClasseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    protected $fillable = [
        'NombreEleves', 'Module', 'Programme',
        'Enseignant','year_id',
    ];

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'Id' => 'required|string|unique:classes,Id|max:255',
            'NombreEleves' => 'required|integer|min:0',
            'Module' => 'required|string|max:255',
            'Programme' => 'required|string|max:255',
            'Enseignant' => 'required|string|max:255',
            'year_id' => 'required|exists:year_ids,id',
        ];
    }
}
