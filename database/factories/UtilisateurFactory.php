<?php

namespace Database\Factories;

use App\Models\Utilisateur;
use App\Models\Offre;
use Illuminate\Database\Eloquent\Factories\Factory;

class UtilisateurFactory extends Factory
{
    protected $model = Utilisateur::class;

    public function definition()
    {
        return [
            'nom' => $this->faker->name(), // Exemple : "John Doe"
            'role' => $this->faker->randomElement(['admin', 'user']), // Exemple : "admin" ou "user"
            'offre_id' => Offre::factory(), // Clé étrangère vers une offre factice
        ];
    }
}
