<?php

namespace Hyperspace;

class HyperSpaceNetwork
{
    /**
     * @param array<string, string[]> $network pour chaque planète, les planètes voisines
     */
    public static function canReach(array $network, string $start, string $destination): bool
    {
        $visited = [];
        return self::dfs($network, $start, $destination, $visited);
    }

    /**
     * @param array<string, string[]> $network
     * @param array<string, true> $visited passé par référence : partagé entre tous les appels récursifs
     */
    private static function dfs(array $network, string $current, string $destination, array &$visited): bool
    {
        if ($current === $destination) {
            return true;
        }
        if (isset($visited[$current])) {
            return false;
        }
        $visited[$current] = true;

        foreach ($network[$current] ?? [] as $neighbor) {
            if (self::dfs($network, $neighbor, $destination, $visited)) {
                return true;
            }
        }
        return false;
    }
}
