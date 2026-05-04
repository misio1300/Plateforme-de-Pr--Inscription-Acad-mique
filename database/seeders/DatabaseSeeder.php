<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Etablissement;
use App\Models\Filiere;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Enums\UserRole;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // User::factory(10)->create();

        Etablissement::factory()
            ->count(6)
            ->has(Filiere::factory()->count(4))
            ->create();

        /*User::factory()->create([
        'nom' => 'Admin',
        'prenom' => 'Super',
        'email' => 'sadmin@sadmin.uhp',
        'role' => UserRole::SUPERADMIN,
    ]);*/
    }
}
