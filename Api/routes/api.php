<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClasseController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\SalleController;
use App\Http\Controllers\ProfesseurController;
use App\Http\Controllers\CoursController;
use App\Http\Controllers\FeuillePresenceController;


Route::put('/feuille-presences/{token}', [FeuillePresenceController::class, 'update']);
Route::get('/feuille-presences/{token}', [FeuillePresenceController::class, 'show']);

Route::middleware(['auth:sanctum'])->group(function () {

    // Routes protégées nécessitant une authentification
    Route::get('/user', function (Request $request) {
        if ($request->user()->role !== 'surveillant') {
            return $request->user(); // Retourner les données de l'utilisateur sans la relation surveillant
        }
        return $request->user()->load('surveillant'); // Charger la relation surveillant
    });

    // Routes pour les salles
    Route::get('/salles', [SalleController::class, 'index']);
    Route::get('/salles/{id}', [SalleController::class, 'show']);
    Route::post('/salles', [SalleController::class, 'store']);
    Route::put('/salles/{id}', [SalleController::class, 'update']);
    Route::delete('/salles/{id}', [SalleController::class, 'destroy']);

    // Routes pour les classes
    Route::get('/classes', [ClasseController::class, 'index']);
    Route::get('/classes/{id}', [ClasseController::class, 'show']);
    Route::post('/classes', [ClasseController::class, 'store']);
    Route::put('/classes/{id}', [ClasseController::class, 'update']);
    Route::delete('/classes/{id}', [ClasseController::class, 'destroy']);

    // Routes pour les étudiants
    Route::get('/etudiants', [EtudiantController::class, 'index']);
    Route::get('/etudiants/{id}', [EtudiantController::class, 'show']);
    Route::post('/etudiants', [EtudiantController::class, 'store']);
    Route::put('/etudiants/{id}', [EtudiantController::class, 'update']);
    Route::delete('/etudiants/{id}', [EtudiantController::class, 'destroy']);

    // Routes pour les Modules
    Route::get('/modules', [ModuleController::class, 'index']);
    Route::get('/modules/{id}', [ModuleController::class, 'show']);
    Route::post('/modules', [ModuleController::class, 'store']);
    Route::put('/modules/{id}', [ModuleController::class, 'update']);
    Route::delete('/modules/{id}', [ModuleController::class, 'destroy']);

    // Routes pour les professeurs
    Route::get('/professeurs', [ProfesseurController::class, 'index']);
    Route::get('/professeurs/{id}', [ProfesseurController::class, 'show']);
    Route::post('/professeurs', [ProfesseurController::class, 'store']);
    Route::put('/professeurs/{id}', [ProfesseurController::class, 'update']);
    Route::delete('/professeurs/{id}', [ProfesseurController::class, 'destroy']);

    // Routes pour les cours (CRUD)
    Route::get('/cours', [CoursController::class, 'index']);
    Route::get('/cours/today', [CoursController::class, 'today']);
    Route::get('/cours/upcoming', [CoursController::class, 'upcoming']);
    Route::get('/cours/{id}', [CoursController::class, 'show']);
    Route::post('/cours', [CoursController::class, 'store']);
    Route::put('/cours/{id}', [CoursController::class, 'update']);
    Route::delete('/cours/{id}', [CoursController::class, 'destroy']);

    // Routes pour les feuilles de présence
    Route::get('/feuille-presences', [FeuillePresenceController::class, 'index']);
    Route::get('/feuille-presences/{id}/details', [FeuillePresenceController::class, 'details']);
    Route::post('/feuille-presences', [FeuillePresenceController::class, 'store']);
    Route::delete('/feuille-presences/{id}', [FeuillePresenceController::class, 'destroy']);

    // Route pour les feuilles de présence d'une classe spécifique
    Route::get('/classes/{id}/feuilles-presence', [ClasseController::class, 'feuillesPresence']);

    // Routes pour les cours d'un module
    Route::get('/modules/{id}/cours', [ModuleController::class, 'cours']);

    // Route pour les cours d'une classe spécifique
    Route::get('/classes/{id}/cours', [ClasseController::class, 'cours']);

    // Route pour les étudiants d'une classe spécifique
    Route::get('/classes/{id}/etudiants', [ClasseController::class, 'etudiants']);

    // Routes pour les classes avec le nombre d'étudiants
    Route::get('/classes/stats/etudiant-count', [ClasseController::class, 'withEtudiantCount']);
});



require __DIR__.'/auth.php';
