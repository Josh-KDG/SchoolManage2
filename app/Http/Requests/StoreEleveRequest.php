<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEleveRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected $fillable = [
       'Birthday', 'Sexe', 'user_id',
        'classe_id',
    ];
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'Birthday'=> ['required', 'date'],
            'Sexe'=> ['required', 'in:Masculin,Feminin'],
            'user_id' => ['required', 'exists:users,id'],
            'classe_id' => ['required', 'exists:users,id'],

        ];
    }
}
