<?php

namespace Avengers;

class AvengersRanking
{
    /**
     * Trie l'équipe par puissance croissante, directement dans le tableau reçu
     *
     * @param Avenger[] $team passé par référence (&) : la fonction modifie le tableau de l'appelant
     */
    public static function sortByPower(array &$team): void
    {
        $count = count($team);
        for ($i = 0; $i < $count - 1; $i++) {
            for ($j = 0; $j < $count - 1 - $i; $j++) {
                if ($team[$j]->power > $team[$j + 1]->power) {
                    self::swap($team, $j, $j + 1);
                }
            }
        }
    }

    /**
     * @param Avenger[] $team
     */
    private static function swap(array &$team, int $i, int $j): void
    {
        $tmp = $team[$i];
        $team[$i] = $team[$j];
        $team[$j] = $tmp;
    }
}
