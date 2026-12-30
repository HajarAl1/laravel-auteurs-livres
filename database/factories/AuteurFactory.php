<?php

namespace Database\Factories;

use App\Models\Auteur;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Auteur>
 */
class AuteurFactory extends Factory
{
    protected $model = Auteur::class;
    public function definition(): array
    {
        return [
            'nom' =>$this->faker->name(),
            'biographie' => $this->faker->paragraph(2)
        ];
    }
}
