<?php

namespace Transmission;

class DroidTransmission
{
    public static function droidTransmission(int $n): string
    {
        $current = '1';
        for ($i = 2; $i <= $n; $i++) {
            $current = self::nextFor($current);
        }
        return $current;
    }

    public static function droidTransmissionWithReducer(int $n): string
    {
        return array_reduce(
            array_fill(0, $n - 1, null), // n - 1 étapes à partir de "1"
            fn (string $current) => self::nextFor($current),
            '1'
        );
    }

    private static function nextFor(string $term): string
    {
        $result = '';
        $i = 0;
        $length = strlen($term);

        while ($i < $length) {
            $currentDigit = $term[$i];
            $count = 1;

            while ($i + $count < $length && $term[$i + $count] === $currentDigit) {
                $count++;
            }

            // Ajouter "count + digit" au résultat
            $result .= $count . $currentDigit;
            $i += $count;
        }

        return $result;
    }
}
