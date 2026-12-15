<?php
require_once __DIR__ . '/../src/erreur.php';
require_once __DIR__ . '/../src/lexer.php';
require_once __DIR__ . '/../src/parser.php';

function essayer($code)
{
    try {
        return count(parser(lexer($code))) . ' instruction(s)';
    } catch (Exception $e) {
        return $e->getMessage();
    }
}

$attendu = [
    ['crier "Hello World"', '1 instruction(s)'],
    ["licorne x = 1\ncrier x", '2 instruction(s)'],
    ["galoper i de 1 a 3\n  crier i\nfin", '1 instruction(s)'],
    ["si x == 1\n  crier x\nsinon\n  crier 0\nfin", '1 instruction(s)'],
    ["galoper i de 1 a 3\n  crier i", 'ligne 2 : fin attendu'],
    ["crier 1\nfin", 'ligne 2 : fin inattendu'],
    ['crier i % 3 == 0', 'ligne 1 : expression attendue : une valeur, non a, ou a op b'],
    ['licorne si = 1', 'ligne 1 : nom de variable invalide : si'],
    ['danser', 'ligne 1 : instruction inconnue : danser'],
    ["si x == 1\n  crier 1\nsinon si x == 2\n  crier 2\nsinon\n  crier 3\nfin", '1 instruction(s)'],
    ["si x == 1\n  crier 1\nsinon si x == 2\n  crier 2", 'ligne 4 : fin attendu'],
    ["licorne total_2 = 1\ncrier total_2", '2 instruction(s)'],
    ['licorne _x = 1', 'ligne 1 : nom de variable invalide : _x'],
    ["licorne b = non a\nlicorne c = a et b", '2 instruction(s)'],
    ['licorne et = 1', 'ligne 1 : nom de variable invalide : et'],
    ['crier a b', 'ligne 1 : expression attendue : une valeur, non a, ou a op b'],
    ["lire x\ncrier x", '2 instruction(s)'],
    ['lire', 'ligne 1 : nom de variable invalide : '],
    ['lire x y', 'ligne 1 : forme attendue : lire x'],
    ["licorne x = 1\nentier x\ntexte x", '3 instruction(s)'],
    ['entier', 'ligne 1 : nom de variable invalide : '],
    ['licorne entier = 1', 'ligne 1 : nom de variable invalide : entier'],
];

$echecs = 0;
foreach ($attendu as [$code, $resultat]) {
    $obtenu = essayer($code);
    if ($obtenu !== $resultat) {
        echo "ECHEC : " . str_replace("\n", ' / ', $code) . "\n  attendu : $resultat\n  obtenu  : $obtenu\n";
        $echecs++;
    }
}
echo $echecs ? "$echecs echec(s)\n" : "OK : " . count($attendu) . " cas\n";
exit($echecs ? 1 : 0);