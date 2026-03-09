<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Requests\StoreEtudiant;
use App\Http\Requests\UpdateEtudiant;

class EtudiantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Etudiant::query();
        if ($request->has('classe_id')) {
            $query->where('classe_id', $request->classe_id);
        }
        return $query->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEtudiant $request)
    {
        $validated = $request->validated();

        $etudiant = Etudiant::create($validated);

        return response()->json($etudiant, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return Etudiant::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEtudiant $request, string $id)
    {
        $etudiant = Etudiant::findOrFail($id);

        $validated = $request->validated();

        $etudiant->update($validated);
        return $etudiant;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $etudiant = Etudiant::findOrFail($id);
        $etudiant->delete();
        return response()->noContent();
    }
}
