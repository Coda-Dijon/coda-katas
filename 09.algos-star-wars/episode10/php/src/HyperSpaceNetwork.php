<?php

namespace Hyperspace;

class HyperSpaceNetwork
{
    /**
     * @param array<string, string[]> $network pour chaque planète, les planètes voisines
     */
    public static function canReach(array $network, string $start, string $destination): bool
    {
        // TODO: Utiliser DFS pour vérifier si destination est accessible depuis start
        return false;
    }
}
