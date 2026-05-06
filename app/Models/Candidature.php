<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidature extends Model
{
    protected $fillable = [
        'user_id',
        'filiere_id',
        'code_massar',
        'cin',
        'annee_bac',
        'serie_bac',
        'moyenne_bac',
        'date_naissance',
        'lieu_naissance',
        'nationalite',
        'sexe',
        'telephone',
        'ville_residence',
        'statut',
        'date_soumission',
        'motif_rejet'
    ];

    protected $casts = [
        'statut' => \App\Enums\CandidatureStatut::class,
        'date_naissance' => 'date',
        'date_soumission' => 'datetime',
        'moyenne_bac' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }
    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}
