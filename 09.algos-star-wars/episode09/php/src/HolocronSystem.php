<?php

namespace Holocron;

class HolocronSystem
{
    private const SYMBOLS = [
        '⚫' => -2,
        '⚪' => -1,
        '0' => 0,
        '⭐' => 1,
        'Y' => 2,
    ];

    /**
     * Convertit un nombre en système HQS (Holocron) en décimal.
     * Symboles HQS : ⚫=-2, ⚪=-1, 0=0, ⭐=1, Y=2 (base 5)
     *
     * @param string $hqs Nombre au format HQS (ex: "Y⭐0⚪")
     */
    public static function hqsToDecimal(string $hqs): int
    {
        // ⚫, ⚪ et ⭐ prennent 3 octets en UTF-8 : il faut découper par caractère, pas par octet
        $chars = mb_str_split($hqs);
        $sum = 0;

        for ($i = 0; $i < count($chars); $i++) {
            $symbol = $chars[count($chars) - 1 - $i];
            $sum += self::SYMBOLS[$symbol] * 5 ** $i;
        }

        return $sum;
    }

    public static function hqsToDecimalWithReducer(string $hqs): int
    {
        $reversed = array_reverse(mb_str_split($hqs));

        return array_sum(array_map(
            fn (string $symbol, int $index) => self::SYMBOLS[$symbol] * 5 ** $index,
            $reversed,
            array_keys($reversed)
        ));
    }

    /**
     * Calcule la moyenne des mesures de Force.
     *
     * @param string[] $measurements Mesures au format HQS
     */
    public static function calculateForceAverage(array $measurements): float
    {
        if (count($measurements) === 0) {
            return 0.0;
        }

        $total = 0;
        foreach ($measurements as $measurement) {
            $total += self::hqsToDecimal($measurement);
        }
        return $total / count($measurements);
    }
}
