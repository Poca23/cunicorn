# Syntaxe de CUnicorn (version 0.7, validée)

Fichiers : extension `.uni`. Lancement : `php bin/lancer.php fichier.uni`.

## Règles générales

- Une instruction par ligne. Pas de `;`.
- Les blocs se ferment avec `fin`. L'indentation est libre (conseil : 2 espaces).
- Commentaire : `#` jusqu'à la fin de la ligne.
- Mots-clés et noms de variables en minuscules.
- Nom de variable : lettres minuscules, chiffres et tiret bas, commence par une lettre (`i`, `total_2`).
- Mots réservés (interdits comme noms) : `crier`, `murmurer`, `licorne`, `galoper`, `de`, `a`, `fin`, `si`, `sinon`, `et`, `ou`, `non`, `lire`, `entier`, `texte`. Attention : `a` et `de` sont réservés (boucle `galoper i de 1 a 10`), donc `licorne a = 1` est refusé.
- Le lanceur refuse un fichier qui n'existe pas ou qui ne se termine pas par `.uni`. `php bin/lancer.php --aide` affiche l'usage.

## Valeurs

- Entier : `0`, `42`.
- Texte : entre guillemets doubles, `"Hello World"`. Pas de guillemet à l'intérieur.

## Expressions

- Une expression est une valeur, une variable, ou **une seule opération** `a op b`.
- Pas de priorité d'opérateurs, pas de parenthèses : on découpe en plusieurs `licorne`.
- Chaque élément est séparé par un espace : `i % 3`.
- Calcul : `+ - * / %` sur les entiers. Le modulo est `%`.
- `+` accepte aussi texte + texte (concaténation).
- Texte + nombre, ou texte avec `- * / %` : erreur (voir la conversion ci-dessous).
- Comparaison : `== != < > <= >=`, utilisable dans `si`, entre deux valeurs de même type.
- Logique : `a et b`, `a ou b`, `non a`, sur des valeurs ou des variables (pas de comparaison directe : `licorne ok = i % 3`, puis `si non ok`). `0` et `""` sont faux, le reste est vrai.

## Instructions

| Instruction                   | Syntaxe                                                 | Effet                                                                          |
| ----------------------------- | ------------------------------------------------------- | ------------------------------------------------------------------------------ |
| Affichage + retour à la ligne | `crier expression`                                      | Affiche puis saute une ligne.                                                  |
| Affichage sans retour         | `murmurer expression`                                   | Affiche, sans saut de ligne.                                                   |
| Variable                      | `licorne x = expression`                                | Crée ou modifie `x`.                                                           |
| Boucle                        | `galoper i de 1 a 100` ... `fin`                        | `i` va de 1 à 100 inclus.                                                      |
| Condition                     | `si a op b` ... `sinon si a op b` ... `sinon` ... `fin` | `sinon si` et `sinon` sont facultatifs. Un seul `fin`.                         |
| Saisie                        | `lire x`                                                | Lit une ligne au clavier dans `x` (entier si chiffres seulement, sinon texte). |
| Conversion en entier          | `entier x`                                              | Remplace la valeur de `x` par un entier.                                       |
| Conversion en texte           | `texte x`                                               | Remplace la valeur de `x` par un texte.                                        |

## Types et conversion

- `entier x` : un entier reste tel quel, un texte fait uniquement de chiffres (`"42"`) devient `42`. Tout autre texte (`"abc"`, `""`) est une erreur.
- `texte x` : `42` devient `"42"`.
- La variable doit exister déjà (sinon `variable inconnue : x`). Pas de nombres négatifs.
- Exemple (`exemples/conversion.uni`) : `lire age`, `entier age`, `licorne suivant = age + 1`, `texte suivant`, `crier "L'an prochain : " + suivant`.

## Erreurs (arrêt immédiat, message sur la sortie d'erreur)

Format : `ligne N : message`, suivi de la ligne source indentée de 2 espaces :

    ligne 3 : variable inconnue : fantome
      crier fantome

- `division par zéro` (pour `/` et `%`).
- `variable inconnue : x`.
- `fin attendu` (bloc non fermé) ou `fin inattendu` (fin en trop).
- `types incompatibles` (texte + nombre, etc.).
- `instruction inconnue : mot`.
- `fin de saisie` : `lire` alors que l'entrée est terminée (Ctrl+D ou fichier vide).
- `conversion impossible : abc` : `entier x` sur un texte qui n'est pas fait de chiffres.
- `forme attendue : entier x` (idem `texte x`, `lire x`) : l'instruction n'a pas exactement un nom.
- `boucle trop longue (limite 1000000)` : plus de 1 000 000 d'itérations. Les bornes de `galoper` doivent être des entiers (sinon `types incompatibles`).

## Exemples

Hello World (`exemples/hello.uni`) :

    crier "Hello World"

FizzBuzz (`exemples/fizzbuzz.uni`) : nombres de 1 à 100 séparés par des espaces, retour à la ligne après chaque dizaine, sans espace en fin de ligne.
