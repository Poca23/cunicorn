<?php
require_once __DIR__ . '/entree.php';

const LIMITE = 1000000;
// Execute une liste d'instructions. $variables est partage par reference.
function executer($arbre, &$variables)
{
    foreach ($arbre as $instruction) {
        $ligne = $instruction['ligne'];
        switch ($instruction['type']) {
            case 'crier':
                echo evaluer($instruction['expr'], $variables, $ligne) . "\n";
                break;
            case 'murmurer':
                echo evaluer($instruction['expr'], $variables, $ligne);
                break;
            case 'licorne':
                $variables[$instruction['nom']] = evaluer($instruction['expr'], $variables, $ligne);
                break;
            case 'lire':
                $saisie = lireentree() ?? erreur($ligne, 'fin de saisie');
                $variables[$instruction['nom']] = ctype_digit($saisie) ? (int) $saisie : $saisie;
                break;
            case 'entier':
            case 'texte':
                $variables[$instruction['nom']] = convertir($instruction['type'], valeur($instruction['nom'], $variables, $ligne), $ligne);
                break;
            case 'galoper':
                $debut = evaluer($instruction['debut'], $variables, $ligne);
                $fin = evaluer($instruction['fin'], $variables, $ligne);
                if (!is_int($debut) || !is_int($fin)) {
                    erreur($ligne, 'types incompatibles');
                }
                if ($fin - $debut >= LIMITE) {
                    erreur($ligne, 'boucle trop longue (limite ' . LIMITE . ')');
                }
                for ($i = $debut; $i <= $fin; $i++) {
                    $variables[$instruction['nom']] = $i;
                    executer($instruction['corps'], $variables);
                }
                break;
            case 'si':
                $branche = evaluer($instruction['expr'], $variables, $ligne) ? 'alors' : 'sinon';
                executer($instruction[$branche], $variables);
                break;
        }
    }
}

// Convertit une valeur en entier ou en texte. Un texte non numerique est une erreur.
function convertir($type, $valeur, $ligne)
{
    if ($type === 'texte') {
        return (string) $valeur;
    }
    if (is_int($valeur) || ctype_digit($valeur)) {
        return (int) $valeur;
    }
    erreur($ligne, "conversion impossible : $valeur");
}

// Evalue une expression de 1 mot, "non x" (2 mots) ou "a op b" (3 mots).
function evaluer($expr, $variables, $ligne)
{
    if (count($expr) === 1) {
        return valeur($expr[0], $variables, $ligne);
    }
    if (count($expr) === 2) {
        return !valeur($expr[1], $variables, $ligne);
    }
    return calculer(valeur($expr[0], $variables, $ligne), $expr[1], valeur($expr[2], $variables, $ligne), $ligne);
}

// Un mot devient un texte, un entier ou la valeur d'une variable.
function valeur($mot, $variables, $ligne)
{
    if ($mot[0] === '"') {
        return substr($mot, 1, -1);
    }
    if (ctype_digit($mot)) {
        return (int) $mot;
    }
    return $variables[$mot] ?? erreur($ligne, "variable inconnue : $mot");
}