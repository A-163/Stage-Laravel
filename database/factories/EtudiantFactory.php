<?php

namespace Database\Factories;

use App\Models\Etudiant;
use App\Models\Filiere;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class EtudiantFactory extends Factory
{
    protected $model = Etudiant::class;

    public function definition()
    {
        return [
            'nom' => $this->faker->name(), // Nom aléatoire
            'datenaissance' => $this->faker->date('Y-m-d', '-18 years'), // Date de naissance plausible
            'adress' => $this->faker->address(), // Adresse spécifique à l'étudiant
            'contact' => $this->faker->phoneNumber(), // Numéro de contact
            'filiere_id' => \App\Models\Filiere::factory(), // Relation avec Filiere
        ];
    }
}