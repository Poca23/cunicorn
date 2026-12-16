# CUnicorn

Un petit langage de programmation interprété, écrit en PHP natif. Léger, précis, robuste, sécurisé, élégant, avec une pointe d'humour.

Projet d'entraînement : CDA 2026-2027, Claire Naudin.

Version : 1.0.3

## Prérequis

PHP 8.3 (aucune dépendance). Composer est facultatif : il sert seulement d'alias pour `composer test`.

## Lancement

    php bin/lancer.php exemples/hello.uni
    php bin/lancer.php exemples/fizzbuzz.uni
    php bin/lancer.php exemples/sinonsi.uni
    php bin/lancer.php exemples/saisie.uni
    php bin/lancer.php exemples/conversion.uni
    php bin/lancer.php exemples/factorielle.uni
    php bin/lancer.php exemples/tri.uni
    php bin/lancer.php --ticket exemples/bogue.uni
    php bin/lancer.php --aide

## Le langage en bref

Fichiers .uni, une instruction par ligne, blocs fermés par `fin`, commentaires avec `#`.

    crier "Hello World"

- `crier x` affiche avec retour à la ligne, `murmurer x` sans.
- `licorne x = 1` crée ou modifie une variable.
- `lire x` lit une ligne au clavier dans x (entier si chiffres seulement, sinon texte).
- `entier x` et `texte x` convertissent la variable x (erreur si le texte n'est pas un nombre).
- `galoper i de 1 a 10 ... fin` est une boucle.
- `si a == b ... sinon si a == c ... sinon ... fin` est une condition. Un seul `fin` ferme toute la chaîne.
- Opérateurs : `+ - * / %`, comparaisons `== != < > <= >=`.
- Une seule opération par expression : `licorne r = i % 3`, puis `si r == 0`.
- Logique : `a et b`, `a ou b`, `non a`.

Règles complètes : docs/syntaxe.md. Choix de conception : docs/decisions.md.

## Exemples

- hello.uni : Hello World.
- fizzbuzz.uni : de 1 à 100, par lignes de 10.
- factorielle.uni : factorielle de 5 (120), puis des factorielles de 1 à 10.
- tri.uni : tri de [4, 8, 2, 7, 5, 3, 1, 2], résultat `1 2 2 3 4 5 7 8`.
- conversion.uni : saisie d'un âge, conversion en entier, puis en texte.
- sinonsi.uni, saisie.uni, erreur.uni : démonstrations.
- bogue.uni : erreur volontaire à la ligne 3, pour tester les tickets.

## Architecture

fichier .uni -> lexer -> parser -> exécuteur

- src/lexer.php : découpe le code en lignes et en mots.
- src/parser.php : construit l'arbre d'instructions (blocs, boucle, condition).
- src/parserexpr.php : vérifie les expressions et les noms de variables.
- src/executeur.php et src/calcul.php : exécutent et calculent.
- src/erreur.php : erreurs au format `ligne N : message`, avec la ligne source en dessous.
- src/entree.php : lecture d'une ligne au clavier, isolée pour être remplacée dans les tests.
- src/ticket.php : écrit un ticket dans tickets/ sur demande (`--ticket`).
- bin/lancer.php : point d'entrée.
- scripts/tests.php : lance tous les tests.
- scripts/hooks.php : contrôles avant commit (tests, 100 lignes), installation du hook.

## Tests

    php scripts/tests.php

ou `composer test` (même chose). Le script lance les sept fichiers de tests/ et affiche `Tous les tests sont OK`. Chaque test s'exécute aussi seul, par exemple `php tests/testlexer.php`, et affiche `OK : N cas` ou la liste des échecs. Une CI GitHub Actions (.github/workflows/tests.yml) lance le script à chaque push.

Le hook pre-commit s'installe une fois par clone avec `php scripts/hooks.php installer`. Il lance les tests et refuse tout fichier de plus de 100 lignes (code et .md).

## Tickets

`php bin/lancer.php --ticket fichier.uni` : en cas d'erreur, écrit un ticket dans tickets/ (fichier:ligne, message, extrait, mots-clés, question pour l'agent). Modèle : tickets/modele.md. Règles pour l'agent : AGENTS.md.

## Limites connues

- Entiers et textes uniquement, avec conversion `entier x` et `texte x`. Pas de nombres négatifs.
- Pas de listes ni de fonctions. Le tri est écrit à la main sur 8 variables ; le tri de 1 et 3 tableaux (cas 1bis) est prévu avec les listes (v1.1).
- La saisie lit une ligne à la fois.
- `si x` (un seul mot) teste la valeur telle quelle.
- `crier` d'une comparaison affiche 1 ou rien.
- Une boucle est limitée à 1 000 000 d'itérations.
- Les mots `a`, `de`, `entier` et `texte` sont réservés.

## Sources

Idée de l'exercice : article Wikipedia « Esoteric programming language ». Tout le code a été écrit pour ce projet avec l'aide d'un LLM, sans code copié.
