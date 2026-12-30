<?php

namespace Database\Seeders;

use App\Models\Auteur;
use App\Models\Livre;
use Illuminate\Database\Seeder;

class AuteurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Auteur::factory()
        ->count(10)
        ->has(Livre::factory()->count(3))
        ->create();
    }
}
