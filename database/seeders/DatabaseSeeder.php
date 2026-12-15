<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Compte de test (mot de passe : "password")
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Appelle run() de PokemonSeeder pour importer les données de TCGdex
        $this->call([PokemonSeeder::class]);
    }
}
