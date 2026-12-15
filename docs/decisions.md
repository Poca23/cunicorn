# Décisions de conception

Chaque décision : contexte, choix, alternative écartée, raison.
Sources : commits (`git log`), échanges avec le LLM résumés à la main, tickets générés par `--ticket` (dossier tickets/).

## 1. PHP natif

- Contexte : choisir la technologie de l'interpréteur.
- Choix : PHP 8.3 sans Composer ni npm.
- Alternative écartée : framework ou bibliothèque de parsing.
- Raison : zéro dépendance, code simple, lisible en entier.

## 2. Langage interprété

- Contexte : exécuter les fichiers .uni.
- Choix : interprétation directe de l'arbre.
- Alternative écartée : compilation.
- Raison : moins de code, retour immédiat.

## 3. Syntaxe écrite avant le code

- Contexte : consigne de l'exercice.
- Choix : docs/syntaxe.md challengée par le LLM, validée avant tout code (v0.6, puis v0.7 pour la conversion).
- Alternative écartée : coder d'abord.
- Raison : éviter les retours en arrière.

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

## 6. Extension .uni

- Contexte : nom des fichiers du langage.
- Choix : .uni.
- Alternative écartée : .cuni.
- Raison : plus court, plus simple à retenir.

## 7. Entiers et textes seulement

- Contexte : périmètre minimal du langage.
- Choix : deux types (conversion ajoutée en v0.7, voir la décision 12).
- Alternative écartée : types supplémentaires.
- Raison : suffisant pour Hello World et FizzBuzz.

## 8. Tri sur 8 variables (option A)

- Contexte : trier [4, 8, 2, 7, 5, 3, 1, 2] sans listes.
- Choix : tri écrit à la main, 8 variables.
- Alternative écartée : listes immédiates.
- Raison : livrer la v1.0 avec les exercices du formateur. Les listes viennent en E6, avec le tri de 1 et 3 tableaux (cas 1bis).

## 9. Mots a et de réservés

- Contexte : syntaxe `galoper i de 1 a 10`.
- Choix : a et de ne peuvent pas être des noms de variables.
- Alternative écartée : les laisser libres.
- Raison : parser plus simple, pas d'ambiguïté.

## 10. Ticket généré à la demande

- Contexte : retrouver le « pourquoi » d'un problème sans chercher à l'aveugle.
- Choix : `php bin/lancer.php --ticket fichier.uni` écrit tickets/AAAA-MM-JJ-nom-lN.md (fichier, ligne, mots-clés, question).
- Alternative écartée : ticket automatique à chaque erreur.
- Raison : pas de fichiers parasites ni de boucle. L'automatique est une piste ultérieure, avec garde-fous.

## 11. AGENTS.md

- Contexte : donner à l'agent les règles et la méthode de recherche.
- Choix : un fichier à la racine (projet, architecture, dossiers, méthode, commandes), avec la consigne « ticket + mots-clés + zone » et la liste des dossiers à ne pas lire.
- Alternative écartée : règles dispersées dans README.md.
- Raison : un seul endroit à lire pour l'agent.

## 12. Conversion entier et texte

- Contexte : retour de l'enseignant, vérifier que AGENTS.md est lu par l'agent.
- Choix : instructions `entier x` et `texte x`, conversion sur place, erreur `conversion impossible` si le texte n'est pas un nombre. Mots réservés.
- Alternative écartée : `licorne n = entier t` (expression à 4 mots, parserexpr à étendre).
- Raison : le moins de code, même forme que `lire x`, un seul bloc dans le parser.

## 13. Script de tests unique

- Contexte : six commandes de test séparées, retour de l'enseignant.
- Choix : scripts/tests.php lance tout ; composer.json ne contient que l'alias `composer test`.
- Alternative écartée : dépendre de Composer ou de PHPUnit.
- Raison : zéro dépendance, la CI et le ZIP n'exigent pas Composer.

## Principe éco

- Éco-code : nomenclature stricte (noms en minuscules, un rôle par fichier, 100 lignes maximum), le moins de code possible.
- Éco-documentation : une décision tient en 4 lignes (contexte, choix, alternative écartée, raison).
- Éco-intelligence : l'historique (git log -S mot, git log --follow fichier) n'est consulté que pour une question de code précise, avec ses mots-clés. Sans question, pas de recherche. L'agent doit pouvoir retrouver l'évolution d'un fichier, de la documentation et des commits, à condition qu'ils soient assez détaillés.
- Éco-performance : réponse structurée, précise, organisée, avec le où et le comment.
