<?php
$racine = dirname(__DIR__);
$lanceur = $racine . '/bin/lancer.php';

function lancer($fichier)
{
    $descripteurs = [1 => ['pipe', 'w'], 2 => ['pipe', 'w']];
    $processus = proc_open([PHP_BINARY, $GLOBALS['lanceur'], $fichier], $descripteurs, $pipes);
    $sortie = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    $erreur = stream_get_contents($pipes[2]);
    fclose($pipes[2]);
    return [$sortie, $erreur, proc_close($processus)];
}

$fizzbuzz = [];
for ($i = 1; $i <= 100; $i++) {
    $valeur = ($i % 3 === 0 ? 'Fizz' : '') . ($i % 5 === 0 ? 'Buzz' : '');
    $fizzbuzz[] = $valeur === '' ? (string) $i : $valeur;
}
$attenduFizzbuzz = implode("\n", array_map(
    static fn($ligne) => implode(' ', $ligne),
    array_chunk($fizzbuzz, 10)
)) . "\n";

$attenduFactorielle = "120\n";
$f = 1;
for ($k = 1; $k <= 10; $k++) {
    $f *= $k;
    $attenduFactorielle .= $f . "\n";
}

$donnees = [4, 8, 2, 7, 5, 3, 1, 2];
sort($donnees);
$attenduTri = implode(' ', $donnees) . "\n";

$cas = [
    ['hello.uni', "Hello World\n"],
    ['fizzbuzz.uni', $attenduFizzbuzz],
    ['factorielle.uni', $attenduFactorielle],
    ['tri.uni', $attenduTri],
];
$echecs = 0;
foreach ($cas as [$nom, $attendu]) {
    [$sortie, $erreur, $code] = lancer($GLOBALS['racine'] . '/exemples/' . $nom);
    if ($sortie !== $attendu || $erreur !== '' || $code !== 0) {
        echo "ECHEC : $nom\n";
        $echecs++;
    }
}
[$sortie, $erreur, $code] = lancer($GLOBALS['racine'] . '/exemples/erreur.uni');
if ($sortie !== '' || $erreur !== "ligne 1 : division par zéro\n  crier 10 / 0\n" || $code !== 1) {
    echo "ECHEC : erreur et code de sortie\n";
    $echecs++;
}
echo $echecs ? "$echecs echec(s)\n" : "OK : 5 cas\n";
exit($echecs ? 1 : 0);
