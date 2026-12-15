<?php
const RESERVES = ['crier', 'murmurer', 'licorne', 'galoper', 'de', 'a', 'fin', 'si', 'sinon', 'et', 'ou', 'non', 'lire', 'entier', 'texte'];

// Une expression : 1 mot, "non x" (2 mots), ou "a op b" (3 mots).
function parserexpr($mots, $ligne)
{
    $n = count($mots);
    if ($n === 0 || $n > 3 || ($n === 2 && $mots[0] !== 'non')) {
        erreur($ligne, 'expression attendue : une valeur, non a, ou a op b');
    }
    return $mots;
}

function verifiernom($nom, $ligne)
{
    if (!preg_match('/^[a-z][a-z0-9_]*$/', $nom) || in_array($nom, RESERVES)) {
        erreur($ligne, "nom de variable invalide : $nom");
    }
}