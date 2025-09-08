<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TypeStageFactory extends Factory
{
    protected $model = \App\Models\TypeStage::class;

    public function definition()
    {
        return [
            'nom' => $this->faker->word(), // Exemple : "Stage Développement"
            'duree' => $this->faker->numberBetween(30, 180), // Exemple : entre 30 et 180 jours
            'description' => $this->faker->sentence(10), // Exemple : "Stage orienté vers les projets web"
        ];
    }
}
