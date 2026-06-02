<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Etablissement extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'code', 'logo', 'est_actif'];

    protected $casts = [
        'est_actif' => 'boolean',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function filieres(): HasMany
    {
        return $this->hasMany(Filiere::class);
    }

    public function admin(): HasOne
    {
        return $this->hasOne(User::class)->where('role', UserRole::ADMIN->value);
    }

    public function candidatures(): HasManyThrough
    {
        return $this->hasManyThrough(Candidature::class, Filiere::class);
    }
}