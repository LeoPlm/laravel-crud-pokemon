<?php

namespace Database\Seeders;

use App\Models\Extension;
use App\Models\Type;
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

        // Données d'exemple, à remplacer par l'import TCGdex (PokemonSeeder)
        Extension::create(['name' => 'Écarlate et Violet', 'release_date' => '2023-03-31']);
        Type::create(['name' => 'Plante']);
        Type::create(['name' => 'Feu']);
    }
}
