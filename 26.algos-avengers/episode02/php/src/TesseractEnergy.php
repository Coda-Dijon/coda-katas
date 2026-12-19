<?php

namespace Avengers;

class TesseractEnergy
{
    /**
     * @param Avenger[] $team
     */
    public static function totalTesseractEnergy(array $team): int
    {
        $total = 0;
        for ($i = 0; $i < count($team); $i++) {
            $total += $team[$i]->power;
        }
        return $total;
    }
}
