<?php

namespace Avengers;

class WarCry
{
    /**
     * Met le nom en majuscules, directement dans la chaîne reçue
     *
     * @param string $name passée par référence (&) : la fonction modifie la chaîne de l'appelant
     */
    public static function toWarCry(string &$name): void
    {
        for ($i = 0; $i < strlen($name); $i++) {
            $name[$i] = strtoupper($name[$i]);
        }
    }
}
