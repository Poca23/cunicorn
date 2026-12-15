<?php
// Fausse saisie : chaque cas fixe $GLOBALS['saisie'] (null = fin de saisie).
function lireentree()
{
    return $GLOBALS['saisie'];
}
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
    ['lire entier', "lire x\ncrier x + 1", "42\n", null, '41'],
    ['lire texte', "lire x\ncrier x", "bob\n", null, 'bob'],
    ['lire vide', "lire x\ncrier x", "\n", null, ''],
    ['lire fin de saisie', 'lire x', '', 'ligne 1 : fin de saisie', null],
    ['entier depuis texte', "licorne x = \"42\"\nentier x\ncrier x + 1", "43\n", null],
    ['texte depuis entier', "licorne x = 42\ntexte x\ncrier x + \"!\"", "42!\n", null],
    ['entier impossible', "licorne x = \"abc\"\nentier x", '', 'ligne 2 : conversion impossible : abc'],
    ['entier inconnu', 'entier fantome', '', 'ligne 1 : variable inconnue : fantome'],
];

$echecs = 0;
foreach ($cas as $cas1) {
    [$nom, $code, $attendu, $erreur] = $cas1;
    $GLOBALS['saisie'] = $cas1[4] ?? null;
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