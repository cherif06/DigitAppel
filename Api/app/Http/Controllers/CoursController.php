<?php

namespace App\Http\Controllers;

use App\Models\Cours;
use App\Http\Requests\StoreCours;
use App\Http\Requests\UpdateCours;
use Illuminate\Http\Request;

class CoursController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Cours::with(['classe','classe.responsable', 'salle', 'module', 'module.professeur'])->get();
    }

    public function today()
    {
        $days = [
            'Monday' => 'Lundi',
            'Tuesday' => 'Mardi',
            'Wednesday' => 'Mercredi',
            'Thursday' => 'Jeudi',
            'Friday' => 'Vendredi',
            'Saturday' => 'Samedi',
            'Sunday' => 'Dimanche',
        ];

        $today = now()->format('l');
        $jour = $days[$today] ?? $today;

        return Cours::with(['classe','classe.responsable', 'salle', 'module', 'module.professeur'])
                    ->where('jour', $jour)
                    ->orderBy('heure_debut')
                    ->get();
    }

     public function upcoming()
    {
        $days = [
            'Monday' => 'Lundi',
            'Tuesday' => 'Mardi',
            'Wednesday' => 'Mercredi',
            'Thursday' => 'Jeudi',
            'Friday' => 'Vendredi',
            'Saturday' => 'Samedi',
            'Sunday' => 'Dimanche',
        ];

        $tomorrow = now()->addDay()->format('l');
        $jour = $days[$tomorrow] ?? $tomorrow;

        return Cours::with(['classe','classe.responsable', 'salle', 'module', 'module.professeur'])
                    ->where('jour', $jour)
                    ->orderBy('heure_debut')
                    ->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCours $request) // Using injected Request handling validation
    {
        $cours = Cours::create($request->validated());

        return response()->json([
            'message' => 'Cours créé avec succès',
            'cours' => $cours->load(['classe', 'salle', 'module', 'module.professeur'])
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $cours = Cours::with(['classe', 'salle', 'module', 'module.professeur'])->findOrFail($id);
        return $cours;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCours $request, string $id)
    {
        $cours = Cours::findOrFail($id);
        $cours->update($request->validated());

        return response()->json([
            'message' => 'Cours mis à jour avec succès',
            'cours' => $cours->load(['classe', 'salle', 'module', 'module.professeur'])
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $cours = Cours::findOrFail($id);
        $cours->delete();

        return response()->json([
            'message' => 'Cours supprimé avec succès'
        ]);
    }
}
