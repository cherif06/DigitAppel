<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cours extends Model
{

    protected $table = 'cours';

    protected $fillable = [
        'heure_debut',
        'jour',
        'duree',
        'statut',
        'salle_id',
        'module_id',
        'classe_id',
    ];

    protected $casts = [
        'heure_debut' => 'integer',
        'duree'      => 'integer',
    ];

    // -------------------------------------------------------------------------
    // Relations
    // -------------------------------------------------------------------------

    public function salle()
    {
        return $this->belongsTo(Salle::class);
    }

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }

    public function feuillePresences()
    {
        return $this->hasMany(FeuillePresence::class);
    }

    public function getHasFeuillePresenceAttribute()
    {
        return $this->feuillePresences()->where('created_at', '>=', now()->subDays(1))->exists();
    }

    protected $appends = ['has_feuille_presence'];

}
