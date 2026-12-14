<?php
foreach (['erreur', 'lexer', 'parser', 'calcul', 'executeur'] as $module) {
    require_once __DIR__ . "/../src/$module.php";
}

const USAGE = "usage : php bin/lancer.php fichier.uni\n";
$fichier = $argv[1] ?? null;
if ($fichier === '--aide') {
    echo USAGE;
    exit(0);
}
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
    exit(1);
}