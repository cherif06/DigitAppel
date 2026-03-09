<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Classe>
 */
class ClasseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => $this->faker->unique()->word(),
            'annee' => $this->faker->year() . '-' . ($this->faker->year() + 1), // Format "2023-2024"
            'responsable_id' => null, // Laisser à null par défaut, peut être assigné plus tard
        ];
    }
}
