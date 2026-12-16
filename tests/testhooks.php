<?php
// Teste troplongs() : un fichier de 101 lignes est signalé, un de 100 non.
$_SERVER['argv'] = [__FILE__];
require __DIR__ . '/../scripts/hooks.php';

$dossier = sys_get_temp_dir() . '/testhooks' . getmypid();
mkdir($dossier);
file_put_contents("$dossier/court.md", str_repeat("x\n", 100));
file_put_contents("$dossier/long.md", str_repeat("x\n", 101));

$res = troplongs($dossier, ['*.md']);
$echecs = [];
if ($res !== ['long.md : 101 lignes']) {
    $echecs[] = 'detection : ' . json_encode($res);
}
if (troplongs($dossier, ['*.txt']) !== []) {
    $echecs[] = 'motif vide';
}
array_map('unlink', glob("$dossier/*"));
rmdir($dossier);

echo $echecs ? "ECHEC : " . implode(', ', $echecs) . "\n" : "OK : 2 cas\n";
exit($echecs ? 1 : 0);