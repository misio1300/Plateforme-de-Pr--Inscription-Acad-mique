<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnnualBackup extends Model
{
    protected $fillable = ['annee', 'total_inscrits', 'total_admis', 'total_rejetes', 'stats_json'];

    protected $casts = [
        'stats_json' => 'array',
        'annee' => 'integer',
    ];
}