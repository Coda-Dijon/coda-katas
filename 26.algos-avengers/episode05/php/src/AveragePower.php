<?php

namespace Avengers;

class AveragePower
{
    /**
     * @param Avenger[] $team
     */
    public static function averagePower(array $team): float
    {
        // Sans ce test, la division par 0 lève une DivisionByZeroError
        if (count($team) === 0) {
            return 0.0;
        }
        $total = 0;
        for ($i = 0; $i < count($team); $i++) {
            $total += $team[$i]->power;
        }
        return $total / count($team);
    }
}
