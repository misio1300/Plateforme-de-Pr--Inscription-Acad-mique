<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['nom', 'prenom', 'email', 'password', 'role', 'etablissement_id'];

    protected $hidden = ['password', 'remember_token'];

    public function hasRole(string $role): bool
    {
        return ($this->role->value ?? $this->role) === $role;
    }

    public function etablissement(): BelongsTo
    {
        return $this->belongsTo(Etablissement::class, 'etablissement_id');
    }

    public function candidature(): HasOne
    {
        return $this->hasOne(Candidature::class);
    }

    protected function casts(): array
    {
        return [
            'role' => \App\Enums\UserRole::class,
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
