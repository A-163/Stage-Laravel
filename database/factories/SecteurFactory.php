<?php

namespace Database\Factories;

use App\Models\Secteur;
use Illuminate\Database\Eloquent\Factories\Factory;

class SecteurFactory extends Factory
{
    protected $model = Secteur::class;

    public function definition()
    {
        return [
            'nom' => $this->faker->word(),
            'libelle' => $this->faker->sentence(3),
        ];
    }
}