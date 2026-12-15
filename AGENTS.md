# AGENTS.md

Consignes pour les assistants IA qui travaillent sur ce dépôt.

## Le projet

Projet de fin de module Laravel (ESGI), réalisé à deux : Léo et Yohan. Une application Laravel 13
pour gérer une liste de cartes Pokémon : tableau de bord et CRUD des cartes, extensions et types.

Exigences du sujet : CRUD réservé aux utilisateurs connectés, routes et contrôleurs, migrations,
modèles Eloquent avec relations **exploitées dans l'interface**, Blade, authentification,
conventions Laravel. L'esthétique et le front-end ne sont pas notés.

## Règle principale : la simplicité

Les deux étudiants doivent expliquer **tout** le code à l'oral. Entre deux solutions, prendre la plus
simple, celle que propose la documentation officielle.

- Pas de couche service, repository, DTO, ni d'interfaces.
- Pas de package supplémentaire sans l'accord de l'utilisateur.
- Pas de JavaScript au-delà d'un `confirm()` avant suppression. Pas de Vite ni de build front-end :
  Bootstrap est chargé par CDN dans le layout.

Hors périmètre : decks, collections personnelles, rôles et admin, images des cartes. Tout utilisateur
connecté peut tout modifier. Ne pas ajouter ces fonctions sans demande explicite.

## Modèle de données

| Table | Colonnes (hors `id` et timestamps) |
|---|---|
| `extensions` | `name`, `release_date` (date, nullable), `api_id` (unique, nullable) |
| `cards` | `extension_id` (`constrained()->cascadeOnDelete()`), `name`, `number` (string), `hp` (nullable), `rarity` (nullable), `api_id` (unique, nullable) |
| `types` | `name` (unique) |
| `card_type` | `card_id`, `type_id` (cascade des deux côtés, clé primaire composée) |
| `users` | table Laravel par défaut |

Relations : `Extension` hasMany `Card` ; `Card` belongsTo `Extension` ; `Card` belongsToMany `Type`
et inversement.

## Conventions

- Code (classes, tables, variables, routes) en **anglais** ; interface et messages en **français**.
- Routes : `Route::resource` pour `cards`, `extensions`, `types`, dans un groupe `middleware('auth')`.
  Le tableau de bord est sur `/` (contrôleur invokable, route nommée `dashboard`).
- Authentification écrite à la main dans `AuthController` (inscription, connexion, déconnexion),
  routes nommées `register`, `login`, `logout`. Régénérer la session à la connexion, l'invalider à la
  déconnexion.
- Validation dans des Form Requests (`CardRequest`, `ExtensionRequest`, `TypeRequest`).
- Liaison route-modèle dans les contrôleurs ; `with()` / `withCount()` pour éviter les requêtes N+1.
- Déclaration des champs remplissables : suivre le style du modèle `User` généré par Laravel.
- Vues : un dossier par entité, qui étend `layouts.app`. `@csrf` sur chaque formulaire, `old()` pour
  conserver la saisie. Les messages `session('success')` et les erreurs sont affichés par le layout.
- Pagination au style Bootstrap (`Paginator::useBootstrapFive()` dans `AppServiceProvider`).

## Données

`PokemonSeeder` importe les extensions `sv01`, `sv02`, `sv03` depuis TCGdex (gratuit, sans clé) :

- `https://api.tcgdex.net/v2/fr/sets/{id}` : `name`, `releaseDate`, `cards[]` (`id`, `localId`, `name`)
- `https://api.tcgdex.net/v2/fr/cards/{id}` : `hp`, `rarity`, `types[]` (parfois absents)

## Travail à deux

Après le socle, chacun ne modifie que les fichiers de ses tâches.

| Qui | Fichiers |
|---|---|
| Léo | socle, puis `CardController`, `CardRequest`, `views/cards/` |
| Yohan | `ExtensionController`, `ExtensionRequest`, `TypeController`, `TypeRequest`, `DashboardController`, `views/extensions/`, `views/types/`, `views/dashboard.blade.php`, `PokemonSeeder`, `DatabaseSeeder` (après le socle) |

Fichiers partagés, figés après le socle : `routes/web.php`, migrations, modèles, layout,
`AppServiceProvider`. Si une tâche exige d'en modifier un, le signaler à l'utilisateur avant.

Le socle est sur `dev`. Chacun crée sa branche depuis `dev` et y fusionne son travail ; `main` reçoit
la version finale. Ne pas committer ni pousser sans demande.

## Environnement et commandes

Tout passe par Docker (`compose.yaml` : un conteneur PHP 8.4, un conteneur MySQL 8.4). PHP et
Composer ne sont pas installés sur les machines.

- Démarrer : `docker compose up -d --build`, puis <http://localhost:8000>
- Artisan : `docker compose exec app php artisan <commande>`
- Remplir la base : `docker compose exec app php artisan migrate:fresh --seed`
- Compte de test : `test@example.com` / `password`

## Avant de dire qu'une tâche est finie

Vérifier le parcours réellement (pages, formulaire valide et invalide, suppression, accès sans
connexion), puis résumer en quelques phrases le fonctionnement du code ajouté, pour la soutenance.
