<?php
const RESERVES = ['crier', 'murmurer', 'licorne', 'galoper', 'de', 'a', 'fin', 'si', 'sinon'];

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