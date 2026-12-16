# Décisions : la méthode

Chaque décision : contexte, choix, alternative écartée, raison.
Sources : commits (`git log`), échanges avec le LLM résumés à la main, tickets générés par `--ticket` (dossier tickets/).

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

## 14. Hook pre-commit en PHP

- Contexte : l'IA peut se tromper ; le projet doit se contrôler seul.
- Choix : scripts/hooks.php lance les tests et la règle des 100 lignes ; un lanceur de 2 lignes est posé dans .git/hooks.
- Alternative écartée : outil externe (husky, lefthook).
- Raison : zéro dépendance, le contrôle est versionné et testé.

## Principe éco

- Éco-code : nomenclature stricte (noms en minuscules, un rôle par fichier, 100 lignes maximum), le moins de code possible.
- Éco-documentation : une décision tient en 4 lignes (contexte, choix, alternative écartée, raison).
- Éco-intelligence : l'historique (git log -S mot, git log --follow fichier) n'est consulté que pour une question de code précise, avec ses mots-clés. Sans question, pas de recherche.
- Éco-performance : réponse structurée, précise, organisée, avec le où et le comment.
