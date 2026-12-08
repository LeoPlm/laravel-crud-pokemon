<?php

// Messages des règles utilisées dans le projet. Les autres restent en anglais.
return [
    'array' => 'Le champ :attribute doit être une liste.',
    'confirmed' => 'La confirmation du champ :attribute ne correspond pas.',
    'date' => 'Le champ :attribute doit être une date valide.',
    'distinct' => 'Le champ :attribute contient un doublon.',
    'email' => 'Le champ :attribute doit être une adresse e-mail valide.',
    'exists' => 'La valeur choisie pour :attribute est invalide.',
    'integer' => 'Le champ :attribute doit être un nombre entier.',
    'max' => [
        'array' => 'Le champ :attribute ne doit pas contenir plus de :max éléments.',
        'numeric' => 'Le champ :attribute ne doit pas dépasser :max.',
        'string' => 'Le champ :attribute ne doit pas dépasser :max caractères.',
    ],
    'min' => [
        'array' => 'Le champ :attribute doit contenir au moins :min éléments.',
        'numeric' => 'Le champ :attribute doit être au moins :min.',
        'string' => 'Le champ :attribute doit contenir au moins :min caractères.',
    ],
    'required' => 'Le champ :attribute est obligatoire.',
    'string' => 'Le champ :attribute doit être un texte.',
    'unique' => 'Cette valeur est déjà utilisée pour le champ :attribute.',

    'attributes' => [
        'email' => 'adresse e-mail',
        'extension_id' => 'extension',
        'hp' => 'PV',
        'name' => 'nom',
        'number' => 'numéro',
        'password' => 'mot de passe',
        'rarity' => 'rareté',
        'release_date' => 'date de sortie',
        'types' => 'types',
        'types.*' => 'type',
    ],
];
