<?php
// Leve une erreur CUnicorn au format "ligne N : message".
function erreur($ligne, $message)
{
    throw new Exception("ligne $ligne : $message");
}