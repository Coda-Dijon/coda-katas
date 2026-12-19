<?php

namespace Avengers;

class AvengersCall
{
    /**
     * @param string[] $argv les arguments de la ligne de commande, $argv[0] compris
     */
    public static function main(array $argv): void
    {
        // $argv[0] est le nom du script : on commence à 1, comme argv en C
        for ($i = 1; $i < count($argv); $i++) {
            echo "{$argv[$i]} a répondu à l'appel !\n";
        }
    }
}
