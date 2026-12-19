<?php

namespace Skywalker;

class SkywalkerPower
{
    public static function skywalkerPowerWithForeach(Jedi $root): int
    {
        $total = $root->power;
        foreach ($root->children as $child) {
            $total += self::skywalkerPowerWithForeach($child);
        }
        return $total;
    }

    public static function skywalkerPower(Jedi $root): int
    {
        return $root->power + self::skywalkerPowerForPadawans($root->children);
    }

    /**
     * @param Jedi[] $jedis
     */
    private static function skywalkerPowerForPadawans(array $jedis): int
    {
        return array_reduce(
            $jedis,
            fn (int $power, Jedi $child) => $power + self::skywalkerPower($child),
            0
        );
    }
}
