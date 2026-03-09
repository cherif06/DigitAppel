<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Classe;
use Illuminate\Validation\Rules\In;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Etudiant>
 */
class EtudiantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => $this->faker->firstName(),
            'prenom' => $this->faker->lastName(),
            'code' => $this->faker->unique()->numerify('######'),
            'numero' => $this->faker->unique()->numerify('##########'),
            'birthdate' => $this->faker->date(),
            'gender' => $this->faker->randomElement(['homme', 'femme']),
            'classe_id' => 1, // Assigner aléatoirement une classe existante
        ];
    }
}
