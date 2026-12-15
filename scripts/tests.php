<?php
// Lance tous les tests/test*.php. Code de sortie 1 si l'un échoue.
$echecs = 0;
foreach (glob(__DIR__ . '/../tests/test*.php') as $test) {
    echo basename($test) . ' : ';
    passthru(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($test), $code);
    $echecs += $code !== 0;
}
echo $echecs ? "$echecs fichier(s) en echec\n" : "Tous les tests sont OK\n";
exit($echecs ? 1 : 0);