<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\Filiere;

class EtablissementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'nom' => $this->faker->name(),
            'logo' => $this->faker->sentence(),
            'ville' => $this->faker->name(),
            'adresse' => $this->faker->address(),
            'contact' => $this->faker->phoneNumber(),
            'email' => $this->faker->sentence(),
        ];
    }
}
