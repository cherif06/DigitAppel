<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEtudiant extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'prenom' => 'sometimes|string|max:255',
            'nom' => 'sometimes|string|max:255',
            'code' => 'sometimes|string|unique:etudiants,code,' . $this->route('id'),
            'numero' => 'sometimes|string|unique:etudiants,numero,' . $this->route('id'),
            'birthdate' => 'sometimes|date',
            'gender' => 'sometimes|in:homme,femme',
            'classe_id' => 'sometimes|exists:classes,id',
            ];
    }
}
