<?php

namespace Database\Factories;

use App\Models\Etudiant;
use Illuminate\Database\Eloquent\Factories\Factory;

class EtudiantFactory extends Factory
{
    protected $model = Etudiant::class;

    public function definition(): array
    {
        return [
            'nom' => fake()->lastName(),
            'prenom' => fake()->firstName(),
            'email' => fake()->unique()->safeEmail(),
            'filiere' => fake()->randomElement(['Informatique', 'Mathematiques', 'Physique', 'Economie', 'Droit']),
            'age' => fake()->numberBetween(18, 30),
        ];
    }
}
