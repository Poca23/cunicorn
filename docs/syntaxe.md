# Syntaxe de CUnicorn (version 0.1, brouillon)

Fichiers : extension `.cu`. Lancement : `php bin/lancer.php fichier.cu`.

## Règles générales

- Une instruction par ligne. Pas de `;`.
- Les blocs se ferment avec `fin`. L'indentation est libre (conseil : 2 espaces).
- Commentaire : `#` jusqu'à la fin de la ligne.
- Mots-clés et noms de variables en minuscules.
- Nom de variable : lettres minuscules et chiffres, commence par une lettre (`i`, `total2`).

## Valeurs

- Entier : `0`, `42`.
- Texte : entre guillemets doubles, `"Hello World"`. Pas de guillemet à l'intérieur (v0.1).

## Opérateurs

- Calcul : `+ - * / %` (le modulo est `%`).
- Comparaison : `== != < > <= >=`.
- Chaque élément est séparé par un espace : `i % 3 == 0`.

## Instructions

| Instruction                   | Syntaxe                              | Effet                         |
| ----------------------------- | ------------------------------------ | ----------------------------- |
| Affichage + retour à la ligne | `crier valeur`                       | Affiche puis saute une ligne. |
| Affichage sans retour         | `murmurer valeur`                    | Affiche, sans saut de ligne.  |
| Variable                      | `licorne x = expression`             | Crée ou modifie `x`.          |
| Boucle                        | `galoper i de 1 a 100` ... `fin`     | `i` va de 1 à 100 inclus.     |
| Condition                     | `si condition` ... `sinon` ... `fin` | `sinon` est facultatif.       |

## Exemples

Hello World (`exemples/hello.cu`) :

    crier "Hello World"

FizzBuzz (`exemples/fizzbuzz.cu`) : voir l'étape 7.

## Questions ouvertes (étape 2)

- Espace en trop en fin de chaque ligne du FizzBuzz.
- Pas de `sinon si` : imbrication profonde.
- `+` entre texte et nombre : convertir ou refuser ?
- Division par zéro : erreur claire attendue.
