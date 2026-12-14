<?php
// Decoupe un programme en lignes de mots : [['ligne' => 3, 'mots' => [...]], ...]
function lexer($texte)
{
    $resultat = [];
    foreach (explode("\n", $texte) as $index => $ligne) {
        $mots = lexerligne($ligne);
        if ($mots) {
            $resultat[] = ['ligne' => $index + 1, 'mots' => $mots];
        }
    }
    return $resultat;
}

// Decoupe une ligne : textes "...", nombres, mots et operateurs. Ignore le # commentaire.
function lexerligne($ligne)
{
    preg_match_all('/"[^"]*"|#.*|==|!=|<=|>=|[+\-*\/%<>=]|\w+|\S/', $ligne, $trouves);
    $mots = [];
    foreach ($trouves[0] as $mot) {
        if ($mot[0] === '#') {
            break;
        }
        $mots[] = $mot;
    }
    return $mots;
}

exit($echecs ? 1 : 0);