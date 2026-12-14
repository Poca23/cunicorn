# CUnicorn

Un petit langage de programmation interprété, écrit en PHP natif.
Léger, précis, robuste, sécurisé, élégant, avec une pointe d'humour.

Projet d'entraînement : CDA 2026-2027, Claire Naudin.

## Prérequis

- PHP 8.3 (aucune dépendance, ni Composer ni npm)

## Lancement

    php bin/lancer.php exemples/hello.uni
    php bin/lancer.php exemples/fizzbuzz.uni

## Le langage en bref

Fichiers `.uni`, une instruction par ligne, blocs fermés par `fin`, commentaires avec `#`.

    crier "Hello World"

- `crier x` affiche avec retour à la ligne, `murmurer x` sans.
- `licorne x = 1` crée ou modifie une variable.
- `galoper i de 1 a 10 ... fin` est une boucle.
- `si a == b ... sinon ... fin` est une condition.
- Opérateurs : `+ - * / %`, comparaisons `== != < > <= >=`.
- Une seule opération par expression : `licorne r = i % 3`, puis `si r == 0`.

Règles complètes : `docs/syntaxe.md`.

## Architecture

    fichier .uni -> lexer -> parser -> exécuteur

- `src/lexer.php` : découpe le code en lignes et en mots.
- `src/parser.php` : construit l'arbre d'instructions et vérifie la forme.
- `src/executeur.php` et `src/calcul.php` : exécutent et calculent.
- `src/erreur.php` : erreurs au format `ligne N : message`.
- `bin/lancer.php` : point d'entrée.

## Tests

    php tests/lexer.php
    php tests/parser.php
    php tests/executeur.php
    php tests/exemples.php
    php bin/lancer.php exemples/hello.uni
    php bin/lancer.php exemples/fizzbuzz.uni

## Limites connues

- Entiers et textes uniquement, pas de conversion entre les deux.
- Pas de `sinon si`, pas de fonctions, pas de saisie clavier.
- `si x` (un seul mot) est accepté par le parser et teste la valeur telle quelle.
- `crier` d'une comparaison affiche `1` ou rien.
- `tests/executeur.php` teste l'exécuteur ; `tests/exemples.php` couvre les exemples de bout en bout.

## Sources

Idée de l'exercice : article Wikipedia « Esoteric programming language ». Tout le code a été écrit pour ce projet avec l'aide d'un LLM, sans code copié.
