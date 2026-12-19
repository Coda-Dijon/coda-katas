<?php

namespace Midichlorians;

class MidichlorianCounter
{
    /**
     * @param Jedi[] $jedis
     */
    public static function totalMidichlorians(array $jedis): int
    {
        $midichlorians = 0;
        for ($i = 0; $i < count($jedis); $i++) {
            $midichlorians += $jedis[$i]->midichlorians;
        }
        return $midichlorians;
    }

    /**
     * @param Jedi[] $jedis
     */
    public static function totalMidichloriansWithForeach(array $jedis): int
    {
        $midichlorians = 0;
        foreach ($jedis as $jedi) {
            $midichlorians += $jedi->midichlorians;
        }
        return $midichlorians;
    }

    /**
     * @param Jedi[] $jedis
     */
    public static function totalMidichloriansRecursively(array $jedis): int
    {
        if (count($jedis) === 0) {
            return 0;
        }
        return $jedis[0]->midichlorians + self::totalMidichloriansRecursively(array_slice($jedis, 1));
    }

    /**
     * @param Jedi[] $jedis
     */
    public static function totalMidichloriansRecursivelyWithIndex(array $jedis, int $currentIndex = 0): int
    {
        if ($currentIndex === count($jedis)) {
            return 0;
        }
        return $jedis[$currentIndex]->midichlorians
            + self::totalMidichloriansRecursivelyWithIndex($jedis, $currentIndex + 1);
    }

    /**
     * @param Jedi[] $jedis
     */
    public static function totalMidichloriansWithReducer(array $jedis): int
    {
        return array_reduce(
            $jedis,
            fn (int $midichlorians, Jedi $jedi) => $midichlorians + $jedi->midichlorians,
            0
        );
    }
}
