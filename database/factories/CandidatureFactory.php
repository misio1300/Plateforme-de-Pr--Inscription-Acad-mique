<?php

namespace Database\Factories;

use App\Models\Candidature;
use App\Models\Filiere;
use App\Models\SessionAcademique;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CandidatureFactory extends Factory
{
    protected $model = Candidature::class;

    public function definition(): array
    {
        return [

            'user_id' => fn () => User::factory(), 
            
            'filiere_id' => fn () => Filiere::inRandomOrder()->first()?->id ?? Filiere::factory(),
            'session_academique_id' => fn () => SessionAcademique::where('est_active', true)->first()?->id 
                ?? SessionAcademique::inRandomOrder()->first()?->id 
                ?? SessionAcademique::factory(),

            'code_massar' => $this->faker->unique()->regexify('[A-Z]{1}[0-9]{9}'),
            'cin' => $this->faker->unique()->regexify('[A-Z]{2}[0-9]{6}'),
            'annee_bac' => $this->faker->numberBetween(2022, 2025),
            'serie_bac' => $this->faker->randomElement(['Sciences Physiques', 'SVT', 'Mathématiques']),
            'moyenne_bac' => $this->faker->randomFloat(2, 10, 20),
            'date_naissance' => $this->faker->date('Y-m-d', '2007-01-01'),
            'lieu_naissance' => $this->faker->city(),
            'nationalite' => 'Marocaine',
            'sexe' => $this->faker->randomElement(['M', 'F']),
            'telephone' => $this->faker->phoneNumber(),
            'ville_residence' => $this->faker->city(),
            

            'statut' => $this->faker->randomElement(['BROUILLON', 'SOUMIS', 'EN_VERIFICATION', 'VALIDE', 'REJETE']),
            
            'date_soumission' => fn (array $attributes) => $attributes['statut'] === 'BROUILLON' 
                ? null 
                : $this->faker->dateTimeBetween('-1 month', 'now'),
                
            'motif_rejet' => fn (array $attributes) => $attributes['statut'] === 'REJETE' 
                ? $this->faker->sentence() 
                : null,
        ];
    }
}