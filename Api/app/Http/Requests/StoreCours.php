<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Cours;

class StoreCours extends FormRequest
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
            'heure_debut' => 'required|integer|min:8|max:21',
            'jour' => 'required|in:Lundi,Mardi,Mercredi,Jeudi,Vendredi,Samedi',
            'duree' => 'required|integer',
            'statut' => 'required|in:En cours,Terminé,En attente,Annulé',
            'salle_id' => 'required|exists:salles,id',
            'module_id' => 'required|exists:modules,id',
            'classe_id' => 'required|exists:classes,id',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $data = $this->all();

            // Check if required fields are present to avoid errors in logic
            if (!isset($data['classe_id']) || !isset($data['jour']) || !isset($data['heure_debut']) || !isset($data['duree']) || !isset($data['salle_id'])) {
                return;
            }

            $start = $data['heure_debut'];
            $end = $start + ($data['duree'] / 60);

            // Check overlap for the Class
            $classeOverlap = \App\Models\Cours::where('classe_id', $data['classe_id'])
                ->where('jour', $data['jour'])
                ->get()
                ->filter(function ($cours) use ($start, $end) {
                    $cStart = $cours->heure_debut;
                    $cEnd = $cStart + ($cours->duree / 60);
                    return ($start < $cEnd && $end > $cStart);
                });

            if ($classeOverlap->isNotEmpty()) {
                $validator->errors()->add('heure_debut', 'Cette classe a déjà un cours sur ce créneau horaire.');
            }

            // Check overlap for the Room (Salle)
            $salleOverlap = Cours::where('salle_id', $data['salle_id'])
                ->where('jour', $data['jour'])
                ->get()
                ->filter(function ($cours) use ($start, $end) {
                    $cStart = $cours->heure_debut;
                    $cEnd = $cStart + ($cours->duree / 60);
                    return ($start < $cEnd && $end > $cStart);
                });

            if ($salleOverlap->isNotEmpty()) {
                $validator->errors()->add('salle_id', 'La salle est déjà occupée sur ce créneau horaire.');
            }
        });
    }
}
