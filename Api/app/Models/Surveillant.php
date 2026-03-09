<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Surveillant extends Model
{
    protected $fillable = [
        'code',
        'nom',
        'prenom',
        'gender',
        'numero',
        'user_id',
    ];


    // -------------------------------------------------------------------------
    // Relations
    // -------------------------------------------------------------------------

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function feuillePresences()
    {
        return $this->hasMany(FeuillePresence::class);
    }
}
