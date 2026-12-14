# CUnicorn

Un petit langage de programmation interprété, écrit en PHP natif.
Léger, précis, robuste, sécurisé, élégant, avec une pointe d'humour.

Projet d'entraînement : CDA 2026-2027, Claire Naudin.

## Prérequis

- PHP 8.3 (aucune dépendance, ni Composer ni npm)

## Lancement

    php bin/lancer.php exemples/hello.uni
    php bin/lancer.php exemples/fizzbuzz.uni
    php bin/lancer.php exemples/sinonsi.uni
    php bin/lancer.php exemples/saisie.uni
    php bin/lancer.php --aide

## Le langage en bref

Fichiers `.uni`, une instruction par ligne, blocs fermés par `fin`, commentaires avec `#`.

    crier "Hello World"

- `crier x` affiche avec retour à la ligne, `murmurer x` sans.
- `licorne x = 1` crée ou modifie une variable.
- `lire x` lit une ligne au clavier dans `x` (entier si chiffres seulement, sinon texte).
- `galoper i de 1 a 10 ... fin` est une boucle.
- `si a == b ... sinon si a == c ... sinon ... fin` est une condition. Un seul `fin` ferme toute la chaîne.
- Opérateurs : `+ - * / %`, comparaisons `== != < > <= >=`.
- Une seule opération par expression : `licorne r = i % 3`, puis `si r == 0`.
- Logique : `a et b`, `a ou b`, `non a`.

Règles complètes : `docs/syntaxe.md`.

## Architecture

    fichier .uni -> lexer -> parser -> exécuteur

- `src/lexer.php` : découpe le code en lignes et en mots.
- `src/parser.php` : construit l'arbre d'instructions (blocs, boucle, condition).
- `src/parserexpr.php` : vérifie les expressions et les noms de variables.
- `src/executeur.php` et `src/calcul.php` : exécutent et calculent.
- `src/erreur.php` : erreurs au format `ligne N : message`, avec la ligne source en dessous.
- `src/entree.php` : lecture d'une ligne au clavier, isolée pour pouvoir être remplacée dans les tests.
- `bin/lancer.php` : point d'entrée.

## Tests

    php tests/testlexer.php
    php tests/testparser.php
    php tests/testexecuteur.php
    php tests/testexemples.php
    php tests/testerreur.php

Chaque test affiche `OK : N cas`, ou la liste des échecs. Une CI GitHub Actions (`.github/workflows/tests.yml`) lance ces tests à chaque push.

- `tests/testlexer.php` : découpage en mots.
- `tests/testparser.php` : arbre et erreurs de structure.
- `tests/testexecuteur.php` : affichage, variables, boucle, condition, modulo, erreurs.
- `tests/testexemples.php` : exemples lancés de bout en bout.
- `tests/testerreur.php` : extrait de la ligne source dans les messages d'erreur.

## Limites connues

- Entiers et textes uniquement, pas de conversion entre les deux.
- Pas de fonctions. La saisie lit une ligne à la fois, sans conversion explicite.
- `si x` (un seul mot) est accepté par le parser et teste la valeur telle quelle.
- `crier` d'une comparaison affiche `1` ou rien.
- Une boucle est limitée à 1 000 000 d'itérations.

## Sources

Idée de l'exercice : article Wikipedia « Esoteric programming language ». Tout le code a été écrit pour ce projet avec l'aide d'un LLM, sans code copié.
