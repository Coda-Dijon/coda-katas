<?php

namespace Avengers;

class AvengersUniqueness
{
    /**
     * @param string[] $names
     * @return string[]
     */
    public static function uniqueAvengerNames(array $names): array
    {
        $unique = [];
        foreach ($names as $name) {
            if (!self::alreadySeen($unique, $name)) {
                $unique[] = $name;
            }
        }
        return $unique;
    }

    /**
     * @param string[] $seen
     */
    private static function alreadySeen(array $seen, string $name): bool
    {
        foreach ($seen as $seenName) {
            if ($seenName === $name) {
                return true;
            }
        }
        return false;
    }
}
