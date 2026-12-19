<?php

namespace Planets;

class PlanetFinder
{
    public static function findPlanet(Planet $root, string $target): bool
    {
        if ($root->name === $target) {
            return true;
        }
        foreach ($root->satellites as $satellite) {
            if (self::findPlanet($satellite, $target)) {
                return true;
            }
        }
        return false;
    }

    public static function findPlanetWithoutForeach(Planet $root, string $target): bool
    {
        if ($root->name === $target) {
            return true;
        }
        $found = array_filter(
            $root->satellites,
            fn (Planet $satellite) => self::findPlanetWithoutForeach($satellite, $target)
        );
        return $found !== [];
    }
}
