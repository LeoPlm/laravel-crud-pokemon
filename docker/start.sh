#!/bin/sh
# Démarrage du conteneur : tout ce qu'il faut pour que "docker compose up" suffise.
set -e

[ -f .env ] || cp .env.example .env

composer install --no-interaction

# Génère la clé de chiffrement une seule fois
grep -q '^APP_KEY=base64' .env || php artisan key:generate

php artisan migrate --force

exec php artisan serve --host=0.0.0.0 --port=8000
