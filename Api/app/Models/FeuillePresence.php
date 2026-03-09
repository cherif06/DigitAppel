<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeuillePresence extends Model
{
    protected $table = 'feuille_presences';

    protected $fillable = [
        'surveillant_id',
        'cours_id',
        'token',
        'etat'
    ];

    // -------------------------------------------------------------------------
    // Relations
    // -------------------------------------------------------------------------

    public function surveillant()
    {
        return $this->belongsTo(Surveillant::class);
    }

    public function cours()
    {
        return $this->belongsTo(Cours::class);
    }

    public function emargements()
    {
        return $this->hasMany(Emargement::class);
    }

}
