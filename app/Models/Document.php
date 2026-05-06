<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = ['candidature_id', 'type', 'chemin_fichier'];

    public function candidature()
    {
        return $this->belongsTo(Candidature::class);
    }

    protected $casts = [
        'type' => \App\Enums\DocumentType::class,
    ];
}
