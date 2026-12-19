<?php

namespace Avengers;

class AvengersCensus
{
    /**
     * @param string[] $names
     * @return HeroCount[]
     */
    public static function census(array $names): array
    {
        $counts = [];
        foreach ($names as $name) {
            $existing = self::indexOf($counts, $name);
            if ($existing >= 0) {
                // HeroCount est readonly : on remplace l'élément par un nouveau
                $counts[$existing] = new HeroCount($name, $counts[$existing]->count + 1);
            } else {
                $counts[] = new HeroCount($name, 1);
            }
        }
        return $counts;
    }

    /**
     * @param HeroCount[] $counts
     */
    private static function indexOf(array $counts, string $name): int
    {
        for ($i = 0; $i < count($counts); $i++) {
            if ($counts[$i]->name === $name) {
                return $i;
            }
        }
        return -1;
    }

    /**
     * Bonus : la même chose avec un tableau associatif (nom => compteur)
     *
     * @param string[] $names
     * @return HeroCount[]
     */
    public static function censusWithAssociativeArray(array $names): array
    {
        $countsByName = [];
        foreach ($names as $name) {
            $countsByName[$name] = ($countsByName[$name] ?? 0) + 1;
        }

        $counts = [];
        foreach ($countsByName as $name => $count) {
            // Attention : une clé comme "42" devient l'entier 42, d'où le cast
            $counts[] = new HeroCount((string) $name, $count);
        }
        return $counts;
    }
}
