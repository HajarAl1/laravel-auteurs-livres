<?php

namespace Database\Factories;

use App\Models\Auteur;
use App\Models\Livre;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Livre>
 */
class LivreFactory extends Factory
{
    
    protected $model=Livre::class;

    public function definition(): array
    {
        return [
            'titre' => $this->faker->sentence(3),
            'isbn'=>$this->faker->unique()->isbn13(),
            'auteur_id'=>Auteur::factory()
        ];
    }
}
