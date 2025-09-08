<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EntrepriseFactory extends Factory
{
    protected $model = \App\Models\Entreprise::class;

    public function definition()
    {
        return [
            'nom' => $this->faker->company,
            'adresse' => $this->faker->address,
            'politique' => $this->faker->paragraph, // Texte aléatoire
            'description' => $this->faker->paragraph, // Texte aléatoire
            'ville' => $this->faker->city,
            'logo' => null, // Par défaut, aucun fichier
            'slogan' => $this->faker->catchPhrase,
            'email' => $this->faker->unique()->safeEmail,
            'contact' => '69' . $this->faker->unique()->numberBetween(10000000, 99999999), // Préfixe + 8 chiffres
        ];
    }
}
