<?php

namespace Database\Factories;

use App\Models\Etablissement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Etablissement>
 */
class EtablissementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $prefixe = fake()->randomElement(['Faculté des', 'Institut Supérieur de', 'École Nationale de']);
        $area = fake()->randomElement(['Sciences', 'Techniques', 'Lettres', 'Médecine', 'Droit', 'Musiques', 'Cuisine', 'Arts']);
        return [
            'nom' => $prefixe . ' ' . $area,
            'code' => fake()->randomElement([
                'FSTS',
                'FSJS',
                'ENCG',
                'AAV',
                'EENB',
                'ENSA'
            ]),
            'logo' => fake()->imageUrl(),
        ];
    }
}
