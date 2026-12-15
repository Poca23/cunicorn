<?php
require_once __DIR__ . '/../src/erreur.php';

$cas = [
    ['ligne 2 : boum', "crier 1\n  crier x\n", "ligne 2 : boum\n  crier x"],
    ['ligne 3 : fin attendu', "crier 1\ncrier 2\n", 'ligne 3 : fin attendu'],
    ['ligne 9 : hors fichier', 'crier 1', 'ligne 9 : hors fichier'],
    ['pas de ligne', 'crier 1', 'pas de ligne'],
];

$echecs = 0;
foreach ($cas as [$message, $texte, $attendu]) {
    if (avecextrait($message, $texte) !== $attendu) {
        echo "ECHEC : $message\n";
        $echecs++;
    }
}
echo $echecs ? "$echecs echec(s)\n" : 'OK : ' . count($cas) . " cas\n";
exit($echecs ? 1 : 0);