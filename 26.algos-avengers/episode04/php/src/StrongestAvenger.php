<?php

namespace Avengers;

class StrongestAvenger
{
    /**
     * Retourne null si l'équipe est vide
     *
     * @param Avenger[] $team
     */
    public static function strongestAvenger(array $team): ?Avenger
    {
        if (count($team) === 0) {
            return null;
        }
        $strongest = $team[0];
        for ($i = 1; $i < count($team); $i++) {
            if ($team[$i]->power > $strongest->power) {
                $strongest = $team[$i];
            }
        }
        return $strongest;
    }
}
