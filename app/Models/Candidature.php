<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Candidature extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'filiere_id',
        'session_academique_id',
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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }

    public function sessionAcademique(): BelongsTo
    {
        return $this->belongsTo(SessionAcademique::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }
}
