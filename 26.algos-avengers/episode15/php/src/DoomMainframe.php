<?php

namespace Avengers;

class DoomMainframe
{
    // Tous les caractères que le terminal de Doom accepte (~69 caractères).
    private const ALPHABET =
        'ABCDEFGHIJKLMNOPQRSTUVWXYZ'
        . 'abcdefghijklmnopqrstuvwxyz'
        . '0123456789'
        . '.*#@$%&';

    // Ta mission : essaie prefix + tous les suffixes possibles, de longueur 0 à
    // maxSuffixLength, sur l'alphabet du terminal. Ne garde que les candidats qui
    // respectent DoomHash::matchesDoomRules, calcule leur hash avec DoomHash::doomHash,
    // et arrête-toi au premier qui correspond à DoomHash::DOOM_PASSWORD_HASH.
    public static function crackDoomPassword(string $prefix, int $maxSuffixLength): CrackResult
    {
        return new CrackResult('', 0);
    }
}
