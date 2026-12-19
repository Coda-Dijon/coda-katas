<?php

namespace Holocron;

class HolocronSystem
{
    /**
     * Convertit un nombre en système HQS (Holocron) en décimal.
     * Symboles HQS : ⚫=-2, ⚪=-1, 0=0, ⭐=1, Y=2 (base 5)
     *
     * @param string $hqs Nombre au format HQS (ex: "Y⭐0⚪")
     */
    public static function hqsToDecimal(string $hqs): int
    {
        // TODO: Convertir le nombre HQS en décimal
        return 0;
    }

    /**
     * Calcule la moyenne des mesures de Force.
     *
     * @param string[] $measurements Mesures au format HQS
     */
    public static function calculateForceAverage(array $measurements): float
    {
        // TODO: Convertir chaque mesure et calculer la moyenne
        return 0.0;
    }
}
