<?php

namespace Database\Factories;

use App\Models\Niveau;
use Illuminate\Database\Eloquent\Factories\Factory;

class NiveauFactory extends Factory
{
    protected $model = Niveau::class;

    public function definition()
    {
        return [
            'nom' => $this->faker->word(), // Exemple : nom du niveau
            'description' => $this->faker->sentence(), // Exemple : description optionnelle
        ];
    }
}