<?php
const RESERVES = ['crier', 'murmurer', 'licorne', 'galoper', 'de', 'a', 'fin', 'si', 'sinon'];

// Transforme les lignes du lexer en arbre d'instructions.
function parser($lignes)
{
    $position = 0;
    $arbre = parserbloc($lignes, $position, false);
    if ($position < count($lignes)) {
        erreur($lignes[$position]['ligne'], 'fin inattendu');
    }
    return $arbre;
}

// Lit des instructions jusqu'a "fin" ou "sinon" (ou la fin du fichier).
function parserbloc($lignes, &$position, $dansbloc)
{
    $bloc = [];
    while ($position < count($lignes)) {
        if (in_array($lignes[$position]['mots'][0], ['fin', 'sinon'])) {
            return $bloc;
        }
        $bloc[] = parserinstruction($lignes, $position);
    }
    if ($dansbloc) {
        erreur(end($lignes)['ligne'], 'fin attendu');
    }
    return $bloc;
}

function parserinstruction($lignes, &$position)
{
    ['ligne' => $ligne, 'mots' => $mots] = $lignes[$position++];
    $type = $mots[0];
    if ($type === 'crier' || $type === 'murmurer') {
        return ['type' => $type, 'ligne' => $ligne, 'expr' => parserexpr(array_slice($mots, 1), $ligne)];
    }
    if ($type === 'licorne') {
        verifiernom($mots[1] ?? '', $ligne);
        if (($mots[2] ?? '') !== '=') {
            erreur($ligne, 'signe = attendu');
        }
        return ['type' => $type, 'ligne' => $ligne, 'nom' => $mots[1], 'expr' => parserexpr(array_slice($mots, 3), $ligne)];
    }
    if ($type === 'galoper') {
        verifiernom($mots[1] ?? '', $ligne);
        if (count($mots) !== 6 || $mots[2] !== 'de' || $mots[4] !== 'a') {
            erreur($ligne, 'forme attendue : galoper i de 1 a 10');
        }
        $corps = parserbloc($lignes, $position, true);
        parserfin($lignes, $position);
        return ['type' => $type, 'ligne' => $ligne, 'nom' => $mots[1], 'debut' => [$mots[3]], 'fin' => [$mots[5]], 'corps' => $corps];
    }
    if ($type === 'si') {
        $instruction = parsersi($lignes, $position, $mots, $ligne);
        parserfin($lignes, $position);
        return $instruction;
    }
    erreur($ligne, "instruction inconnue : $type");
}

// Consomme le "fin" qui ferme un bloc.
function parserfin($lignes, &$position)
{
    if (($lignes[$position]['mots'][0] ?? '') !== 'fin') {
        erreur(end($lignes)['ligne'], 'fin attendu');
    }
    $position++;
}

// Lit "si", puis "sinon si" (un si imbrique dans le sinon) ou "sinon". Ne consomme pas le fin.
function parsersi($lignes, &$position, $mots, $ligne)
{
    $expr = parserexpr(array_slice($mots, 1), $ligne);
    $alors = parserbloc($lignes, $position, true);
    $sinon = [];
    if (($lignes[$position]['mots'][0] ?? '') === 'sinon') {
        ['ligne' => $ligne2, 'mots' => $mots2] = $lignes[$position++];
        $sinon = ($mots2[1] ?? '') === 'si'
            ? [parsersi($lignes, $position, array_slice($mots2, 1), $ligne2)]
            : parserbloc($lignes, $position, true);
    }
    return ['type' => 'si', 'ligne' => $ligne, 'expr' => $expr, 'alors' => $alors, 'sinon' => $sinon];
}

// Une expression : 1 mot, ou 3 mots (a op b).
function parserexpr($mots, $ligne)
{
    if (count($mots) !== 1 && count($mots) !== 3) {
        erreur($ligne, 'expression attendue : une valeur ou a op b');
    }
    return $mots;
}

function verifiernom($nom, $ligne)
{
    if (!preg_match('/^[a-z][a-z0-9_]*$/', $nom) || in_array($nom, RESERVES)) {
        erreur($ligne, "nom de variable invalide : $nom");
    }
}

exit($echecs ? 1 : 0);