<?php

namespace Clones;

class CloneSequence
{
    /**
     * @return int[]
     */
    public static function cloneSequence(int $n): array
    {
        if (self::outOfRange($n)) {
            return [];
        }
        if ($n === 1) {
            return [0];
        }

        $sequence = [0, 1];
        for ($i = 2; $i < $n; $i++) {
            $sequence[] = $sequence[$i - 1] + $sequence[$i - 2];
        }
        return $sequence;
    }

    /**
     * @return int[]
     */
    public static function cloneSequenceWithSlice(int $n): array
    {
        if (self::outOfRange($n)) {
            return [];
        }

        $sequence = [0, 1];
        for ($i = 2; $i < $n; $i++) {
            $sequence[] = $sequence[$i - 1] + $sequence[$i - 2];
        }
        return array_slice($sequence, 0, $n);
    }

    private static function outOfRange(int $n): bool
    {
        return $n <= 0;
    }
}
