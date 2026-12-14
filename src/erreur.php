<?php
// Leve une erreur CUnicorn au format "ligne N : message".
function erreur($ligne, $message)
{
    throw new Exception("ligne $ligne : $message");
}

// Ajoute la ligne source sous le message : "ligne 3 : ...\n  crier x".
function avecextrait($message, $texte)
{
    if (!preg_match('/^ligne (\d+) :/', $message, $trouve)) {
        return $message;
    }
    $source = explode("\n", $texte)[$trouve[1] - 1] ?? '';
    return trim($source) === '' ? $message : $message . "\n  " . trim($source);
}