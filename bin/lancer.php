<?php
foreach (['erreur', 'lexer', 'parser', 'calcul', 'executeur'] as $module) {
    require_once __DIR__ . "/../src/$module.php";
}

$fichier = $argv[1] ?? null;
if (!$fichier || !is_file($fichier)) {
    fwrite(STDERR, "usage : php bin/lancer.php fichier.uni\n");
    exit(1);
}

try {
    $variables = [];
    executer(parser(lexer(file_get_contents($fichier))), $variables);
} catch (Exception $e) {
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(1);
}