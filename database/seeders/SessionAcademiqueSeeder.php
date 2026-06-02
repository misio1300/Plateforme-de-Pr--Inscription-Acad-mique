<?php

namespace Database\Seeders;

use App\Models\SessionAcademique;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class SessionAcademiqueSeeder extends Seeder
{
    public function run(): void
    {
        $sessions = [
            [
                'nom' => 'Année Académique 2024/2025',
                'date_debut' => Carbon::create(2024, 9, 1, 0, 0, 0),
                'date_fin' => Carbon::create(2025, 7, 31, 23, 59, 59),
                'est_actif' => false,
            ],
            [
                'nom' => 'Année Académique 2025/2026',
                'date_debut' => Carbon::create(2025, 9, 1, 0, 0, 0),
                'date_fin' => Carbon::create(2026, 7, 31, 23, 59, 59),
                'est_actif' => true, 
            ],
        ];

        foreach ($sessions ?? [] as $session) {
            SessionAcademique::updateOrCreate(
                ['nom' => $session['nom']],
                [
                    'date_debut' => $session['date_debut'],
                    'date_fin' => $session['date_fin'],
                    'est_actif' => $session['est_actif']
                ]
            );
        }
    }
}
