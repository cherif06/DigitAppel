<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Professeur;
use Illuminate\Validation\Rule;
use App\Http\Requests\StoreProfesseur;
use App\Http\Requests\UpdateProfesseur;

class ProfesseurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $professeurs = Professeur::withCount('modules')->get();
        return response()->json($professeurs);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProfesseur $request)
    {
        $validated = $request->validated();

        $professeur = Professeur::create($validated);
        return response()->json($professeur, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $professeur = Professeur::find($id);
        if (!$professeur) {
            return response()->json(['message' => 'Professeur non trouvé'], 404);
        }
        return response()->json($professeur);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProfesseur $request, string $id)
    {
        $professeur = Professeur::findOrFail($id);

        $validated = $request->validated();

        $professeur->update($validated);
        return response()->json($professeur);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $professeur = Professeur::findOrFail($id);
        $professeur->delete();
        return response()->noContent();
    }
}

