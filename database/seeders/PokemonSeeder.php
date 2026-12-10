<?php

namespace Database\Seeders;

use App\Models\Card;
use App\Models\Extension;
use App\Models\Type;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class PokemonSeeder extends Seeder
{
    public function run(): void
    {
        $baseUrl = 'https://api.tcgdex.net/v2/fr';

        $sets = ['sv01', 'sv02', 'sv03'];

        foreach ($sets as $setId) {
            $this->command?->info("Importation de l'extension : {$setId}");

            // Récupération de l'extension
            $response = Http::retry(3, 1000)->get("{$baseUrl}/sets/{$setId}");

            if ($response->failed()) {
                $this->command?->error("Erreur API pour {$setId} : HTTP {$response->status()}");
                continue;
            }

            $set = $response->json();

            // Création ou mise à jour de l'extension
            $extension = Extension::updateOrCreate(
                ['api_id' => $set['id']],
                [
                    'name' => $set['name'],
                    'release_date' => $set['releaseDate'] ?? null,
                    'logo' => !empty($set['logo']) ? $set['logo'] . '.webp' : null,
                    'symbol' => !empty($set['symbol']) ? $set['symbol'] . '.webp' : null
                ]
            );

            $cards = $set['cards'] ?? [];

            $this->command?->info(count($cards) . " cartes trouvées pour {$setId}");

            foreach ($cards as $cardData) {

                // Récupération des détails de la carte
                $cardReponse = Http::retry(3, 1000)->get("{$baseUrl}/cards/{$cardData['id']}");

                if ($cardReponse->failed()) {
                    $this->command?->warn("Carte ignorée : {$cardData['id']}");
                    continue;
                }

                $cardDataApi = $cardReponse->json();

                // Création ou mise à jour de la carte
                $card = Card::updateOrCreate(
                    ['api_id' => $cardDataApi['id']],
                    [
                        'extension_id' => $extension->id,
                        'name' => $cardDataApi['name'],
                        'number' => $cardDataApi['localId'],
                        'hp' => $cardDataApi['hp'] ?? null,
                        'rarity' => $cardDataApi['rarity'] ?? null,
                        'image' => !empty($cardDataApi['image']) ? $cardDataApi['image'] . '/low.webp' : null   // Image basse résolution pour les listes
                    ]
                );

                // Récupération et création des types
                $typeIds = [];

                foreach ($cardDataApi['types'] ?? [] as $typeName) {
                    $type = Type::updateOrCreate([
                        'name' => $typeName
                    ]);

                    $typeIds[] = $type->id;
                }

                // Association des types à la carte, une carte sans type aura une relation vide
                $card->types()->sync($typeIds);
            }

            $this->command?->info("Extension {$setId} importée avec succès !\n");
        }

        $this->command?->info('Importation terminée !');
    }
}
