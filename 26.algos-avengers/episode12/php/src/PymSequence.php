<?php

namespace Avengers;

class PymSequence
{
    /**
     * Retourne les n premiers termes de la suite : 0, 1, 1, 2, 3, 5, 8, 13, ...
     *
     * @return int[]
     */
    public static function pymSequence(int $n): array
    {
        $sequence = [];
        $previous = 0;
        $current = 1;
        for ($i = 0; $i < $n; $i++) {
            $sequence[] = $previous;
            $next = $previous + $current;
            $previous = $current;
            $current = $next;
        }
        return $sequence;
    }
}
