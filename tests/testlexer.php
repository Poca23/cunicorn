<?php
require_once __DIR__ . '/../src/lexer.php';

$attendu = [
    ['crier "Hello World"', ['crier', '"Hello World"']],
    ['licorne reste3 = i % 3', ['licorne', 'reste3', '=', 'i', '%', '3']],
    ['si x <= 10', ['si', 'x', '<=', '10']],
    ['  murmurer "a # b"  # commentaire', ['murmurer', '"a # b"']],
    ['# juste un commentaire', []],
    ['', []],
];

$echecs = 0;
foreach ($attendu as [$entree, $mots]) {
    if (lexerligne($entree) !== $mots) {
        echo "ECHEC : $entree\n";
        $echecs++;
    }
}
echo $echecs ? "$echecs echec(s)\n" : "OK : " . count($attendu) . " cas\n";
exit($echecs ? 1 : 0);