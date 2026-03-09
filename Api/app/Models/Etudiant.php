<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Etudiant extends Model
{

    use HasFactory;

    protected $fillable = [
        'code',
        'nom',
        'prenom',
        'numero',
        'birthdate',
        'gender',
        'classe_id',
    ];

    protected $casts = [
        'birthdate' => 'date',
    ];

    // -------------------------------------------------------------------------
    // Relations
    // -------------------------------------------------------------------------

    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }

    /** Classe dont cet étudiant est le responsable. */
    public function classeResponsable()
    {
        return $this->hasOne(Classe::class, 'responsable_id');
    }

    public function emargements()
    {
        return $this->hasMany(Emargement::class);
    }

}
