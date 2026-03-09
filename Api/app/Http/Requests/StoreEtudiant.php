<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEtudiant extends FormRequest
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
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'code' => 'required|string|unique:etudiants,code',
            'numero' => 'required|string|unique:etudiants,numero',
            'birthdate' => 'required|date',
            'gender' => 'required|in:homme,femme',
            'classe_id' => 'required|exists:classes,id',
        ];
    }
}
