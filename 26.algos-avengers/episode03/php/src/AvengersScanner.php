<?php

namespace Avengers;

class AvengersScanner
{
    /**
     * @param Avenger[] $team
     */
    public static function isAvengerPresent(array $team, string $name): bool
    {
        for ($i = 0; $i < count($team); $i++) {
            // === compare le contenu exact des deux chaînes, sans conversion de type
            if ($team[$i]->name === $name) {
                return true;
            }
        }
        return false;
    }
}
