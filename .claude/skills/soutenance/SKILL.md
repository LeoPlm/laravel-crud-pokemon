---
name: soutenance
description: Préparer l'oral du projet Laravel en expliquant le code ou en interrogeant l'étudiant. À utiliser quand on demande d'expliquer le projet, de réviser ou de simuler la soutenance.
---

# Préparation à la soutenance

Lire le code réel avant d'expliquer ou de questionner : ne jamais décrire un fichier de mémoire.

## Expliquer

Partir d'une action visible (« je crée une carte ») et suivre son trajet : route, middleware,
Form Request, contrôleur, modèle, requête SQL, vue. Citer le fichier et la ligne à chaque étape.
Dire pourquoi ce choix a été fait, et signaler tout code difficile à justifier.

## Interroger

- Une question à la fois, puis attendre la réponse.
- Alterner les parties de Léo et de Yohan : chacun peut être interrogé sur tout le code.
- Après la réponse : dire ce qui est juste, ce qui manque, puis donner la réponse attendue en
  quelques phrases.
- Mélanger « où est-ce ? », « comment ça marche ? », « pourquoi ? » et « que se passe-t-il si… ? ».

Thèmes : routes resource, middleware `auth` et `guest`, migrations et clés étrangères, relations
Eloquent et table pivot, `sync`, N+1, liaison route-modèle, Form Requests, CSRF, `$fillable` /
assignation de masse, hachage des mots de passe et session, Blade et échappement, seeder et client HTTP.
