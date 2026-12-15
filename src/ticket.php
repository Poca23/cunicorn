<?php
// Ecrit un ticket dans tickets/ pour une erreur "ligne N : message". Renvoie le chemin.
function creerticket($fichier, $texte, $message)
{
    preg_match('/^ligne (\d+) : (.*)$/', $message, $trouve);
    $ligne = (int) ($trouve[1] ?? 0);
    $erreur = $trouve[2] ?? $message;
    $source = trim(explode("\n", $texte)[$ligne - 1] ?? '');
    $nom = pathinfo($fichier, PATHINFO_FILENAME);
    $chemin = __DIR__ . '/../tickets/' . date('Y-m-d') . "-$nom-l$ligne.md";
    $mots = motscles($erreur, $source);
    $contenu = "# Ticket : $erreur\n\n"
        . "- Fichier : $fichier:$ligne\n"
        . "- Message : $erreur\n"
        . "- Extrait : $source\n"
        . '- Mots-cles : ' . implode(', ', $mots) . "\n"
        . '- Question : pourquoi "' . $erreur . '" est-elle traitee ainsi ? '
        . 'Chercher avec : git log -S' . $mots[0] . " -- src/\n"
        . "- Statut : ouvert\n";
    if (!is_dir(dirname($chemin))) {
        mkdir(dirname($chemin));
    }
    file_put_contents($chemin, $contenu);
    return $chemin;
}

// Mots de plus de 3 lettres du message, puis le premier mot de la ligne source.
function motscles($erreur, $source)
{
    preg_match_all('/[a-zéèà]{4,}/u', $erreur, $trouves);
    $mots = array_slice(array_unique($trouves[0]), 0, 3);
    $premier = preg_split('/\s+/', $source)[0] ?? '';
    if ($premier !== '') {
        $mots[] = $premier;
    }
    return $mots ?: ['erreur'];
}