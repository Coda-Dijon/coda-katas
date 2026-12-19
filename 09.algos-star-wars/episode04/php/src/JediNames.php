<?php

namespace Jedi;

class JediNames
{
    /**
     * @param string[] $names
     * @return string[]
     */
    public static function uniqueJediNames(array $names): array
    {
        // array_unique garde les clés d'origine (0, 1, 3) : array_values les renumérote
        return array_values(array_unique($names));
    }

    /**
     * @param string[] $names
     * @return string[]
     */
    public static function uniqueJediNamesWithLoop(array $names): array
    {
        $seen = [];
        $unique = [];
        foreach ($names as $name) {
            if (!isset($seen[$name])) {
                $seen[$name] = true;
                $unique[] = $name;
            }
        }
        return $unique;
    }
}
