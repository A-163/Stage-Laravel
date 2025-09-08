<?php

namespace Database\Factories;

use App\Models\Candidature;
use App\Models\Offre;
use App\Models\Etudiant;
use App\Models\Niveau;
use Illuminate\Database\Eloquent\Factories\Factory;

class CandidatureFactory extends Factory
{
    protected $model = Candidature::class;

    public function definition()
    {
        return [
            'dateducandidat' => $this->faker->date('Y-m-d'), // Génère une date aléatoire
            'statut' => $this->faker->randomElement(['En attente', 'Acceptée', 'Refusée']), // Statut aléatoire
            'offre_id' => Offre::factory(), // Relie à une offre fictive
            'etudiant_id' => Etudiant::factory(), // Relie à un étudiant fictif
        ];

        Candidature::factory()->count(20)->create([
            'niveau_id' => 1, // Spécifiez une valeur appropriée
        ]);
    }
}