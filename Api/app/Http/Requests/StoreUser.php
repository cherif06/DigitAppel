<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\User;
use App\Models\Surveillant;
use Illuminate\Validation\Rules;

class StoreUser extends FormRequest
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
            'nom' => ['sometimes', 'max:255'],
            'prenom' => ['sometimes', 'max:255'],
            'gender' => ['sometimes', 'in:homme,femme'],
            'numero' => ['sometimes', 'max:20'],
            'code' => ['sometimes', 'max:20', 'unique:'.Surveillant::class],
            'role' => ['required', 'string', 'in:admin,surveillant'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ];
    }
}
