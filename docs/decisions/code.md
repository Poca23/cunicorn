# Décisions : le code et les tests

Chaque décision : contexte, choix, alternative écartée, raison.

## 4. Lexer, parser, exécuteur séparés

- Contexte : architecture imposée.
- Choix : un fichier par rôle.
- Alternative écartée : un seul fichier.
- Raison : lisibilité, tests ciblés, limite de 100 lignes.

## 5. Parser scindé en parserexpr.php

- Contexte : parser.php approchait 100 lignes.
- Choix : expressions et noms de variables dans parserexpr.php.
- Alternative écartée : fichier de plus de 100 lignes.
- Raison : respecter la règle des 100 lignes.

## 8. Tri sur 8 variables (option A)

- Contexte : trier [4, 8, 2, 7, 5, 3, 1, 2] sans listes.
- Choix : tri écrit à la main, 8 variables.
- Alternative écartée : listes immédiates.
- Raison : livrer la v1.0 avec les exercices du formateur. Les listes viennent en E6, avec le tri de 1 et 3 tableaux (cas 1bis).

## 13. Script de tests unique

- Contexte : six commandes de test séparées, retour de l'enseignant.
- Choix : scripts/tests.php lance tout ; composer.json ne contient que l'alias `composer test`.
- Alternative écartée : dépendre de Composer ou de PHPUnit.
- Raison : zéro dépendance, la CI et le ZIP n'exigent pas Composer.
