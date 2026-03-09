<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Salle;
use App\Http\Requests\StoreSalle;
use App\Http\Requests\UpdateSalle;

class SalleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $salles = Salle::all();
        return response()->json($salles);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSalle $request)
    {
        $validated = $request->validated();

        $salle = Salle::create($validated);
        return response()->json($salle, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $salle = Salle::findOrFail($id);
        return response()->json($salle);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSalle $request, string $id)
    {
        $validated = $request->validated();

        $salle = Salle::findOrFail($id);
        $salle->update($validated);

        return response()->json($salle);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $salle = Salle::findOrFail($id);
        $salle->delete();

        return response()->json(null, 204);
    }
}
