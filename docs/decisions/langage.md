# Décisions : le langage

Chaque décision : contexte, choix, alternative écartée, raison.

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

## 9. Mots a et de réservés

- Contexte : syntaxe `galoper i de 1 a 10`.
- Choix : a et de ne peuvent pas être des noms de variables.
- Alternative écartée : les laisser libres.
- Raison : parser plus simple, pas d'ambiguïté.

## 12. Conversion entier et texte

- Contexte : retour de l'enseignant, vérifier que AGENTS.md est lu par l'agent.
- Choix : instructions `entier x` et `texte x`, conversion sur place, erreur `conversion impossible` si le texte n'est pas un nombre. Mots réservés.
- Alternative écartée : `licorne n = entier t` (expression à 4 mots, parserexpr à étendre).
- Raison : le moins de code, même forme que `lire x`, un seul bloc dans le parser.
