---
name: crud-laravel
description: Marche à suivre pour réaliser ou corriger le CRUD d'une entité de ce projet (cartes, extensions, types). À utiliser dès qu'on demande un CRUD, un contrôleur, un formulaire ou une liste.
---

# CRUD d'une entité

Les règles générales, le modèle de données et la répartition des fichiers sont dans `AGENTS.md`.
Vérifier d'abord que les fichiers à modifier appartiennent bien à la tâche demandée.

## Ordre de travail

1. **Form Request** : `php artisan make:request XxxRequest`. `authorize()` retourne `true`
   (l'accès est déjà protégé par le middleware `auth`), `rules()` décrit chaque champ.
   Pour un champ unique, ignorer l'élément en cours de modification avec `Rule::unique(...)->ignore(...)`.
2. **Contrôleur** : remplir les 7 méthodes resource existantes.
   - `index` : `with()` ou `withCount()`, puis `paginate()`. Avec des filtres, ajouter `withQueryString()`.
   - `store` / `update` : `$request->validated()`, puis rediriger avec
     `->with('success', '...')`.
   - Relation N-N : `$card->types()->sync($request->validated('types', []))`, après avoir retiré
     `types` des données passées à `create()` / `update()`.
3. **Vues** : `index`, `show`, `create`, `edit`, et un `_form` partagé entre `create` et `edit`.
4. **Relations** : la liste et la fiche affichent les entités liées avec un lien vers leur fiche.
5. **Suppression** : formulaire avec `@csrf`, `@method('DELETE')` et
   `onsubmit="return confirm('...')"`.

## Vérification

- La liste s'affiche, avec la pagination.
- Un formulaire vide montre les erreurs en français et conserve la saisie.
- Créer, modifier puis supprimer un élément fonctionne.
- Les cases cochées et la liste déroulante sont préremplies en modification.
- Sans connexion, l'URL redirige vers la page de connexion.

Les messages de validation en français demandent la locale `fr` et les fichiers `lang/fr`. S'ils
manquent, le signaler à l'utilisateur plutôt que d'ajouter un package de sa propre initiative.
