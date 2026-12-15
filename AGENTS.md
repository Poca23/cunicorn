# AGENTS.md : règles pour l'agent

## Projet

CUnicorn, langage interprété en PHP 8.3 natif (sans Composer ni npm). Voir README.md et docs/decisions.md.

## Règles impératives

- Être très précis sur le où, le comment et le pourquoi.
- Attendre la validation avant de passer à l'étape suivante.
- Code robuste, propre, modulaire, simple, le moins possible. 100 lignes maximum par fichier, noms en minuscules.

## Commandes

- Tests : php tests/testlexer.php, testparser.php, testexecuteur.php, testexemples.php, testerreur.php, testticket.php
- Lancer : php bin/lancer.php exemples/hello.uni
- Ticket : php bin/lancer.php --ticket exemples/bogue.uni (écrit dans tickets/)

## Git

GitFlow : une branche feature/ ou fix/ par étape depuis develop, commits simples en anglais.

## Répondre à « pourquoi a-t-on fait comme ça ? »

1. Partir d'un ticket (tickets/) ou d'une question avec mots-clés et fichier.
2. Lire d'abord docs/decisions.md.
3. Chercher dans l'historique seulement avec les mots-clés et la zone du ticket :
   git log -S<mot> -- <fichier ou dossier>
   git log --follow <fichier>
4. Sans mots-clés ni fichier, ne pas chercher : demander.
5. Répondre court et structuré : où, comment, pourquoi. Si la raison n'est pas dans les sources, le dire.
