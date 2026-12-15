<?php
require_once __DIR__ . '/../src/ticket.php';

$texte = "licorne x = 10\nlicorne y = 0\ncrier x / y";
$chemin = creerticket('exemples/bogue.uni', $texte, 'ligne 3 : division par zéro');
$contenu = file_get_contents($chemin);

$cas = [
    'nom du fichier' => str_ends_with($chemin, date('Y-m-d') . '-bogue-l3.md'),
    'fichier et ligne' => str_contains($contenu, 'exemples/bogue.uni:3'),
    'extrait' => str_contains($contenu, 'crier x / y'),
    'mots-cles et commande' => str_contains($contenu, 'division') && str_contains($contenu, 'git log -Sdivision'),
];
unlink($chemin);

$echecs = 0;
foreach ($cas as $nom => $ok) {
    if (!$ok) {
        echo "ECHEC : $nom\n";
        $echecs++;
    }
}
echo $echecs ? "$echecs echec(s)\n" : 'OK : ' . count($cas) . " cas\n";
exit($echecs ? 1 : 0);