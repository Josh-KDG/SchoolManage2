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
        return [+
            'Id' => 'required|string|unique:classes,Id|max:255',
            'year_id' => 'required|exists:year_ids,id',
            'nombre_eleves' => 'required|integer|min:0',
            'programme' => 'nullable|string',
            'modules' => 'required|array',
            'modules.*' => 'exists:modules,id',
            'enseignants' => 'required|array',
            'enseignants.*' => 'exists:enseignants,id',
        ];
    }
}
