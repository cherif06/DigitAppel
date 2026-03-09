<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Classe;
use App\Http\Requests\StoreClasse;
use App\Http\Requests\UpdateClasse;

class ClasseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $classes = Classe::with('responsable:id,nom,prenom')->latest()->get();
        return response()->json($classes);
    }

    public function withEtudiantCount()
    {
        $classes = Classe::withCount('etudiants')->with('responsable:id,nom,prenom')->latest()->get();
        return response()->json($classes);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreClasse $request)
    {
        $validated = $request->validated();
        $classe = Classe::create($validated);
        return response()->json($classe, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $classe = Classe::with(['responsable', 'etudiants', 'modules.professeur'])->find($id);
        if (!$classe) {
            return response()->json(['message' => 'Classe non trouvée'], 404);
        }
        return response()->json($classe);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClasse $request, string $id)
    {
        $classe = Classe::find($id);
        if (!$classe) {
            return response()->json(['message' => 'Classe non trouvée'], 404);
        }

        $validated = $request->validated();

        $classe->update($validated);
        return response()->json($classe);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $classe = Classe::find($id);
        if (!$classe) {
            return response()->json(['message' => 'Classe non trouvée'], 404);
        }
        $classe->delete();
        return response()->json(['message' => 'Classe supprimée']);
    }

    public function cours($id)
    {
        $classe = Classe::find($id);
        if (!$classe) {
            return response()->json(['message' => 'Classe non trouvée'], 404);
        }
        return response()->json($classe->cours()->with(['salle', 'module.professeur'])->get());
    }

    public function feuillesPresence($id)
    {
        $classe = Classe::find($id);

        if (!$classe) {
            return response()->json(['message' => 'Classe non trouvée'], 404);
        }

        $feuilles = \App\Models\FeuillePresence::whereHas('cours', function ($query) use ($id) {
            $query->where('classe_id', $id);
        })->with(['cours.module', 'cours.salle'])->latest()->get();

        return response()->json($feuilles);
    }
}
