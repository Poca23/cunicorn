# AGENTS.md : règles pour l'agent

## Projet

CUnicorn est un petit langage de programmation interprété, avec un ton léger et une pointe d'humour. Un fichier `.uni` contient des instructions (afficher, créer une variable, boucler, tester une condition, lire une saisie, convertir). Le programme PHP lit ce fichier et l'exécute. Projet d'entraînement CDA 2026-2027. Détails : README.md, docs/syntaxe.md, docs/decisions.md.

## Architecture technique

- Langage : PHP 8.3 natif. Aucune dépendance. composer.json ne contient que l'alias `composer test`.
- Flux : fichier .uni -> lexer -> parser -> exécuteur.
- Types du langage : entiers et textes, avec conversion `entier x` et `texte x`.
- Erreurs : format `ligne N : message`, avec la ligne source en dessous.

## Dossiers

- bin/ : lancer.php, point d'entrée.
- src/ : lexer, parser, parserexpr, executeur, calcul, erreur, entree, ticket (.php).
- exemples/ : programmes .uni.
- tests/ : un fichier test\*.php par module ou par exemple.
- scripts/ : tests.php (lance tous les tests), hooks.php (hook pre-commit).
- docs/ : syntaxe.md (la syntaxe du langage), decisions.md (index) et decisions/ (le « pourquoi »).
- tickets/ : modele.md, exemples de tickets.
- À ne pas lire : docs/feuille_de_route/ et docs/links/ (notes personnelles, ignorées par Git).

## Commandes

- Tous les tests : php scripts/tests.php (ou composer test). Attendu : « Tous les tests sont OK ».
- Un seul test : php tests/testlexer.php (idem pour les autres).
- Lancer un programme : php bin/lancer.php exemples/hello.uni
- Ticket : php bin/lancer.php --ticket exemples/bogue.uni (écrit dans tickets/)
- Aide : php bin/lancer.php --aide
- Hook pre-commit : php scripts/hooks.php installer (une fois par clone).

## Méthodologie pour toute nouvelle fonctionnalité

1. Syntaxe d'abord : la décrire dans docs/syntaxe.md et la faire valider.
2. Test d'abord : ajouter les cas dans le fichier tests/ concerné (ou un nouveau tests/testxxx.php), avec le résultat attendu. Le test doit d'abord échouer.
3. Code : le moins possible, simple, une fonction par rôle.
4. Nommage : noms de fichiers, fonctions et variables PHP en minuscules, sans tiret bas dans les noms de fonctions (ex. lexerligne, parserexpr).
5. Taille : 100 lignes maximum par fichier ; si un fichier approche, le découper.
6. Documentation dans le code : un commentaire d'une ligne au-dessus de chaque fonction.
7. Exemple : un programme dans exemples/ si la fonctionnalité est visible.
8. Vérifier : php scripts/tests.php doit rester vert.
9. Documenter : une décision de 4 lignes dans le fichier concerné de docs/decisions/ (contexte, choix, alternative écartée, raison), son numéro dans l'index docs/decisions.md, puis mettre à jour README.md.
10. Source citée pour tout code copié.

## Règles impératives

- Être très précis sur le où, le comment et le pourquoi.
- Attendre la validation avant de passer à l'étape suivante, sans modifier de fichier avant.
- Code robuste, propre, modulaire, simple, le moins possible.
- Ne pas supposer le contenu d'un fichier non vu : le demander.
- Pour tout fichier existant modifié, renvoyer le fichier complet.

## Git

GitFlow : une branche feature/ ou fix/ par étape depuis develop, commits simples en anglais, fusion avec --no-ff.

## Répondre à « pourquoi a-t-on fait comme ça ? »

1. Partir d'un ticket (tickets/) ou d'une question avec mots-clés et fichier.
2. Lire d'abord l'index docs/decisions.md, puis le seul fichier de docs/decisions/ concerné.
3. Chercher dans l'historique seulement avec les mots-clés et la zone du ticket :
   git log -S<mot> -- <fichier ou dossier>
   git log --follow <fichier>
4. Sans mots-clés ni fichier, ne pas chercher : demander.
5. Répondre court et structuré : où, comment, pourquoi. Si la raison n'est pas dans les sources, le dire.
