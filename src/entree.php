<?php
// Lit une ligne au clavier. Renvoie null en fin de saisie.
if (!function_exists('lireentree')) {
    function lireentree()
    {
        $ligne = fgets(STDIN);
        return $ligne === false ? null : rtrim($ligne, "\r\n");
    }
}