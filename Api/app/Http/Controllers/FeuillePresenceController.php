<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FeuillePresence;
use App\Http\Requests\StoreFeuillePresence;
use App\Http\Requests\UpdateFeuillePresence;
use App\Models\Cours;

class FeuillePresenceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return FeuillePresence::with(['cours.module', 'cours.classe'])->latest()->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFeuillePresence $request)
    {
        $validated = $request->validated();
        // The authenticated user can be an admin without a related surveillant record.
        $validated['surveillant_id'] = $request->user()?->surveillant?->id;

        $cours = Cours::find($validated['cours_id']);

        if (!$cours) {
            return response()->json(['message' => 'Cours non trouvé'], 404);
        }

        if ($cours->has_feuille_presence) {
            $feuillePresence = $cours->feuillePresences()->orderBy('created_at', 'desc')->first();
        }
        else {
            $validated['token'] = bin2hex(random_bytes(8)); // Générer un token unique
            $feuillePresence = FeuillePresence::create($validated);
        }


        $moduleName = $feuillePresence->cours->module->nom;
        $heureDebut = $feuillePresence->cours->heure_debut  . 'h';
        $heureFin = $feuillePresence->cours->heure_debut + $feuillePresence->cours->duree / 60;
        $horaire = $heureDebut . ' à ' . $heureFin . 'h';

        $data = [
            'token' => $feuillePresence->token,
            'module_name' => $moduleName,
            'day' => $feuillePresence->cours->jour,
            'horaire' => $horaire
        ];
        return response()->json($data, 201);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $token)
    {
        $feuillePresence = FeuillePresence::with(['cours.module.professeur', 'cours.salle', 'cours.classe.etudiants', 'emargements'])
            ->where('token', $token)
            ->first();

        if (!$feuillePresence) {
            return response()->json(['message' => 'Feuille de présence non trouvée'], 404);
        }

        if ($feuillePresence->etat === 'Validée') {
            return response()->json(['message' => 'Feuille de présence déjà validée'], 400);
        }


        return response()->json([
            'feuille_presence' => $feuillePresence,
            'cours' => $feuillePresence->cours,
            'module' => $feuillePresence->cours->module,
            'professeur' => $feuillePresence->cours->module->professeur,
            'salle' => $feuillePresence->cours->salle,
            'etudiants' => $feuillePresence->cours->classe->etudiants,
        ]);
    }

    public function details(string $id)
    {
        $feuillePresence = FeuillePresence::with(['cours.module.professeur', 'cours.salle', 'cours.classe.etudiants', 'emargements'])
            ->where('id', $id)
            ->first();

        if (!$feuillePresence) {
            return response()->json(['message' => 'Feuille de présence non trouvée'], 404);
        }

        // Mapper les étudiants avec leur statut de présence
        $etudiants = $feuillePresence->cours->classe->etudiants->map(function ($etudiant) use ($feuillePresence) {
            $emargement = $feuillePresence->emargements->firstWhere('etudiant_id', $etudiant->id);
            $etudiant->statut = $emargement ? $emargement->statut : 'N/A'; // Par défaut N/A si pas d'émargement trouvé (mais devrait exister si validé)
            return $etudiant;
        });

        return response()->json([
            'feuille_presence' => $feuillePresence,
            'cours' => $feuillePresence->cours,
            'module' => $feuillePresence->cours->module,
            'professeur' => $feuillePresence->cours->module->professeur,
            'salle' => $feuillePresence->cours->salle,
            'etudiants' => $etudiants,
        ]);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $token)
    {
        $feuillePresence = FeuillePresence::where('token', $token)->first();

        if (!$feuillePresence) {
            return response()->json(['message' => 'Feuille de présence non trouvée'], 404);
        }

        $validated = $request->validate([
            'etudiants' => 'required|array',
            'etudiants.*.id' => 'required|exists:etudiants,id',
            'etudiants.*.statut' => 'required|in:Present,Absent,Retard',
        ]);

        foreach ($validated['etudiants'] as $data) {
            $feuillePresence->emargements()->create([
                'etudiant_id' => $data['id'],
                'statut' => $data['statut'],
                'feuille_presence_id' => $feuillePresence->id
            ]);
        }

        $feuillePresence->update(['etat' => 'Validée']);

        return response()->json(['message' => 'Feuille de présence enregistrée avec succès']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
