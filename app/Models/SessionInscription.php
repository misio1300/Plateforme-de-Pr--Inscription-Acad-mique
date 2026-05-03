<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SessionInscription extends Model
{
    /** @use HasFactory<\Database\Factories\SessionInscriptionFactory> */
    use HasFactory;

    protected $fillable = ['annee_universitaire', 'est_active'];

    protected $casts = [
        'est_active' => 'boolean',
    ];
}
