<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCours extends FormRequest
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
            'heure_debut' => 'sometimes|integer|min:8|max:21',
            'jour' => 'sometimes|in:Lundi,Mardi,Mercredi,Jeudi,Vendredi,Samedi',
            'duree' => 'sometimes|integer',
            'statut' => 'sometimes|in:En cours,Terminé,En attente,Annulé',
            'salle_id' => 'sometimes|exists:salles,id',
            'module_id' => 'sometimes|exists:modules,id',
            'classe_id' => 'sometimes|exists:classes,id',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Retrieve the route parameter. It might be 'cour' or 'cours'.
            // When using apiResource('cours', ...), Laravel often uses 'cour' (singular).
            // We check both just in case.
            $coursId = $this->route('cour') ?? $this->route('cours'); 
            
            // If we have an object, get ID. If ID, use it.
            if ($coursId instanceof \App\Models\Cours) {
                $cours = $coursId;
            } else {
                $cours = \App\Models\Cours::find($coursId);
            }

            if (!$cours) return;

            $data = $this->all();
            
            // Use provided or existing values
            $classe_id = $data['classe_id'] ?? $cours->classe_id;
            $salle_id = $data['salle_id'] ?? $cours->salle_id;
            $jour = $data['jour'] ?? $cours->jour;
            $heure_debut = $data['heure_debut'] ?? $cours->heure_debut;
            $duree = $data['duree'] ?? $cours->duree;

            $start = $heure_debut;
            $end = $start + ($duree / 60);

            // Check overlap for Class, excluding current course
            $classeOverlap = \App\Models\Cours::where('classe_id', $classe_id)
                ->where('id', '!=', $cours->id)
                ->where('jour', $jour)
                ->get()
                ->filter(function ($c) use ($start, $end) {
                    $cStart = $c->heure_debut;
                    $cEnd = $cStart + ($c->duree / 60);
                    return ($start < $cEnd && $end > $cStart);
                });

            if ($classeOverlap->isNotEmpty()) {
                $validator->errors()->add('classe_conflict', 'Conflit: Cette classe a déjà un cours sur ce créneau.');
            }

            // Check overlap for Room (Salle), excluding current course
            $salleOverlap = \App\Models\Cours::where('salle_id', $salle_id)
                ->where('id', '!=', $cours->id)
                ->where('jour', $jour)
                ->get()
                ->filter(function ($c) use ($start, $end) {
                    $cStart = $c->heure_debut;
                    $cEnd = $cStart + ($c->duree / 60);
                    return ($start < $cEnd && $end > $cStart);
                });

            if ($salleOverlap->isNotEmpty()) {
                $validator->errors()->add('salle_conflict', 'Conflit: La salle est occupée sur ce créneau.');
            }
        });
    }
}
