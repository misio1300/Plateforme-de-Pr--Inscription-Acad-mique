<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etablissement extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'code', 'logo', 'est_actif'];

    protected $casts = [
        'est_actif' => 'boolean',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
    public function filieres()
    {
        return $this->hasMany(Filiere::class);
    }
    public function admin()
    {
        return $this->hasOne(User::class)->where('role', 'ADMIN');
    }
    public function candidatures()
    {
        return $this->hasManyThrough(Candidature::class, Filiere::class);
    }
}
