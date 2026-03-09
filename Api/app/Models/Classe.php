<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Classe extends Model
{

    use HasFactory;

    protected $table = 'classes';

    protected $fillable = [
        'nom',
        'annee',
        'responsable_id',
    ];

    protected $casts = [
        'annee' => 'string',
    ];

    // -------------------------------------------------------------------------
    // Relations
    // -------------------------------------------------------------------------

    /** Étudiant désigné comme responsable de la classe. */
    public function responsable()
    {
        return $this->belongsTo(Etudiant::class, 'responsable_id');
    }

    public function etudiants()
    {
        return $this->hasMany(Etudiant::class);
    }

    public function modules()
    {
        return $this->hasMany(Module::class);
    }

    public function cours()
    {
        return $this->hasMany(Cours::class);
    }
}
