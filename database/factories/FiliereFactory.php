<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\Etablissement;

use App\Models\Niveau;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<App\Models\Filiere>
 */

class FiliereFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    
     protected $model = \App\Models\Filiere::class;

    public function definition()
    {
        return [
            'nom' => $this->faker->sentence(), // Génère un mot unique
            'description' => $this->faker->paragraph(), // Génère un texte descriptif
            'etablissement_id' => Etablissement::factory(),
            'niveau_id' => Niveau::factory(),
        ];
    }
}
