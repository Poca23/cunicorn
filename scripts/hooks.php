<?php
// Contrôles avant commit : tests + règle des 100 lignes. "installer" pose le hook.
$racine = dirname(__DIR__);

// Liste les fichiers de plus de 100 lignes dans les dossiers donnés.
function troplongs(string $racine, array $motifs): array
{
    $liste = [];
    foreach ($motifs as $motif) {
        foreach (glob("$racine/$motif") as $fichier) {
            $n = count(file($fichier));
            if ($n > 100) {
                $liste[] = substr($fichier, strlen($racine) + 1) . " : $n lignes";
            }
        }
    }
    return $liste;
}

if (realpath($argv[0] ?? '') !== __FILE__) {
    return;
}

if (($argv[1] ?? '') === 'installer') {
    $hook = "$racine/.git/hooks/pre-commit";
    file_put_contents($hook, "#!/bin/sh\nphp scripts/hooks.php\n");
    chmod($hook, 0755);
    echo "Hook installe : $hook\n";
    exit(0);
}

$motifs = [
    'src/*.php',
    'tests/*.php',
    'scripts/*.php',
    'bin/*.php',
    '*.md',
    'docs/*.md',
    'docs/decisions/*.md',
    'tickets/*.md'
];
passthru(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg("$racine/scripts/tests.php"), $code);
$longs = troplongs($racine, $motifs);
foreach ($longs as $ligne) {
    echo "Trop long : $ligne\n";
}
exit($code !== 0 || $longs ? 1 : 0);