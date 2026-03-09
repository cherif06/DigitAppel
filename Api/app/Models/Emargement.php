<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Emargement extends Model
{
    protected $fillable = [
        'statut',
        'feuille_presence_id',
        'etudiant_id',
    ];


    // -------------------------------------------------------------------------
    // Relations
    // -------------------------------------------------------------------------

    public function feuillePresence()
    {
        return $this->belongsTo(FeuillePresence::class);
    }

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class);
    }
}
