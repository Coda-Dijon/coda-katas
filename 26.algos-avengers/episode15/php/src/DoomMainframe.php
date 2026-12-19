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
        $alphabetSize = strlen(self::ALPHABET);
        $attempts = 0;

        for ($suffixLength = 0; $suffixLength <= $maxSuffixLength; $suffixLength++) {
            // Nombre de suffixes possibles de cette longueur : alphabetSize ^ suffixLength
            $total = $alphabetSize ** $suffixLength;

            for ($combo = 0; $combo < $total; $combo++) {
                // combo écrit en base alphabetSize donne un "chiffre" par caractère du suffixe
                $suffix = '';
                $remaining = $combo;
                for ($i = 0; $i < $suffixLength; $i++) {
                    $suffix = self::ALPHABET[$remaining % $alphabetSize] . $suffix;
                    $remaining = intdiv($remaining, $alphabetSize);
                }
                $candidate = $prefix . $suffix;

                if (!DoomHash::matchesDoomRules($candidate)) {
                    continue;
                }
                $attempts++;
                if (DoomHash::doomHash($candidate) === DoomHash::DOOM_PASSWORD_HASH) {
                    return new CrackResult($candidate, $attempts);
                }
            }
        }

        return new CrackResult('', $attempts);
    }
}
