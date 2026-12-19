<?php

namespace Planets;

class PlanetCounter
{
    /**
     * @param string[] $planets
     * @return array<string, int>
     */
    public static function countPlanets(array $planets): array
    {
        $count = [];
        foreach ($planets as $planet) {
            $count[$planet] = ($count[$planet] ?? 0) + 1;
        }
        return $count;
    }

    /**
     * @param string[] $planets
     * @return array<string, int>
     */
    public static function countPlanetsWithBuiltin(array $planets): array
    {
        return array_count_values($planets);
    }

    /**
     * @param string[] $planets
     * @return array<string, int>
     */
    public static function countPlanetsWithReducer(array $planets): array
    {
        return array_reduce($planets, function (array $acc, string $planet) {
            $acc[$planet] = ($acc[$planet] ?? 0) + 1;
            return $acc;
        }, []);
    }
}
