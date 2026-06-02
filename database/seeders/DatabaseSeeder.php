<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Document;
use App\Models\Candidature;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Enums\UserRole;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // User::factory(10)->create();
        User::factory()->create([
            'nom' => 'Admin',
            'prenom' => 'Super',
            'email' => 'sadmin@sadmin.uhp',
            'role' => UserRole::SUPERADMIN,
        ]);

        $this->call([
            EtablissementSeeder::class,
            SessionAcademiqueSeeder::class,
        ]);

        User::factory()
            ->count(100)
            ->has(
                Candidature::factory()
                    ->has(
                        Document::factory()->count(2)
                    )
            )->create();
    }
}
