<?php

namespace Avengers;

class AlertThreshold
{
    /**
     * @param Avenger[] $team
     */
    public static function countAboveThreshold(array $team, int $threshold): int
    {
        $total = 0;
        for ($i = 0; $i < count($team); $i++) {
            if ($team[$i]->power > $threshold) {
                $total++;
            }
        }
        return $total;
    }
}
