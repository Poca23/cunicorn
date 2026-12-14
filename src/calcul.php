<?php
// Calcule "a op b". Les erreurs de type et de division par zero sont ici.
function calculer($a, $op, $b, $ligne)
{
    if ($op === 'et' || $op === 'ou') {
        return $op === 'et' ? ($a && $b) : ($a || $b);
    }
    if (gettype($a) !== gettype($b)) {
        erreur($ligne, 'types incompatibles');
    }
    if (is_string($a) && !in_array($op, ['+', '==', '!=', '<', '>', '<=', '>='])) {
        erreur($ligne, 'types incompatibles');
    }
    if (in_array($op, ['/', '%']) && $b === 0) {
        erreur($ligne, 'division par zéro');
    }
    return match ($op) {
        '+' => is_string($a) ? $a . $b : $a + $b,
        '-' => $a - $b,
        '*' => $a * $b,
        '/' => intdiv($a, $b),
        '%' => $a % $b,
        '==' => $a === $b,
        '!=' => $a !== $b,
        '<' => $a < $b,
        '>' => $a > $b,
        '<=' => $a <= $b,
        '>=' => $a >= $b,
        default => erreur($ligne, "opérateur inconnu : $op"),
    };
}