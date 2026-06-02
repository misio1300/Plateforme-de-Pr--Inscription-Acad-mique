<?php

namespace Database\Factories;

use App\Models\Document;
use App\Models\Candidature;
use Illuminate\Database\Eloquent\Factories\Factory;

class DocumentFactory extends Factory
{
    protected $model = Document::class;

    public function definition(): array
    {
        return [
            'candidature_id' => fn() => Candidature::factory(),

            'type' => $this->faker->randomElement(['CIN', 'BAC', 'RELEVE_NOTES', 'AUTRE']),
            'chemin_fichier' => fn(array $attributes) => 'documents/' . strtolower($attributes['type']) . '_test1.png',
        ];
    }
}
