<?php
foreach (['erreur', 'lexer', 'parser', 'calcul', 'executeur', 'ticket'] as $module) {
    require_once __DIR__ . "/../src/$module.php";
}

const USAGE = "usage : php bin/lancer.php [--ticket] fichier.uni\n";
$arguments = array_slice($argv, 1);
if (($arguments[0] ?? null) === '--aide') {
    echo USAGE;
    exit(0);
}
$ticket = ($arguments[0] ?? null) === '--ticket';
$fichier = $arguments[$ticket ? 1 : 0] ?? null;
if (!$fichier || !is_file($fichier) || pathinfo($fichier, PATHINFO_EXTENSION) !== 'uni') {
    fwrite(STDERR, USAGE . "le fichier doit exister et se terminer par .uni\n");
    exit(1);
}

$texte = file_get_contents($fichier);
try {
    $variables = [];
    executer(parser(lexer($texte)), $variables);
} catch (Exception $e) {
    fwrite(STDERR, avecextrait($e->getMessage(), $texte) . "\n");
    if ($ticket) {
        fwrite(STDERR, 'ticket : ' . realpath(creerticket($fichier, $texte, $e->getMessage())) . "\n");
    }
    exit(1);
}