<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable
{

    use HasFactory, Notifiable;

    protected $fillable = ['nom', 'prenom', 'email', 'password', 'role', 'etablissement_id'];

    protected $hidden = ['password', 'remember_token'];

    public function hasRole(string $role): bool
    {
        return $this->role->value === $role;
    }

    public function etablissement()
    {
        return $this->belongsTo(Etablissement::class, 'etablissement_id');
    }

    public function candidature()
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
