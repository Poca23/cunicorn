<?php
require_once __DIR__ . '/../src/erreur.php';
require_once __DIR__ . '/../src/lexer.php';
require_once __DIR__ . '/../src/parser.php';
require_once __DIR__ . '/../src/calcul.php';
require_once __DIR__ . '/../src/executeur.php';

$cas = [
    [
        'crier et murmurer',
        'crier "bonjour"
murmurer "!"',
        "bonjour
!",
        null
    ],
    [
        'licorne et galoper',
        'licorne total = 0
galoper i de 1 a 3
  licorne total = total + i
fin
crier total',
        "6
",
        null
    ],
    [
        'si et sinon',
        'si 1 == 1
  crier "oui"
sinon
  crier "non"
fin
si 1 == 2
  crier "non"
sinon
  crier "oui"
fin',
        "oui
oui
",
        null
    ],
    [
        'modulo',
        'crier 10 % 3',
        "1
",
        null
    ],
    ['division par zéro', 'crier 1 / 0', '', 'ligne 1 : division par zéro'],
    ['variable inconnue', 'crier fantome', '', 'ligne 1 : variable inconnue : fantome'],
    ['types incompatibles', 'crier "x" + 1', '', 'ligne 1 : types incompatibles'],
    ['boucle trop longue', "galoper i de 1 a 99999999\nfin", '', 'ligne 1 : boucle trop longue (limite 1000000)'],
    ['bornes texte', "galoper i de \"a\" a \"z\"\nfin", '', 'ligne 1 : types incompatibles'],
    ['non', "licorne x = 0\ncrier non x", "1\n", null],
    ['et ou', "licorne x = 1\nlicorne y = 0\ncrier x et y\ncrier x ou y", "\n1\n", null],
    ['ou faux', "licorne x = 0\nlicorne y = 0\ncrier x ou y", "\n", null],
    ['et texte', 'crier "x" et 1', "1\n", null],
];

$echecs = 0;
foreach ($cas as [$nom, $code, $attendu, $erreur]) {
    $variables = [];
    ob_start();
    try {
        executer(parser(lexer($code)), $variables);
        $obtenu = null;
    } catch (Exception $e) {
        $obtenu = $e->getMessage();
    }
    $sortie = ob_get_clean();
    if ($sortie !== $attendu || $obtenu !== $erreur) {
        echo "ECHEC : $nom\n";
        $echecs++;
    }
}
echo $echecs ? "$echecs echec(s)\n" : 'OK : ' . count($cas) . " cas\n";
exit($echecs ? 1 : 0);