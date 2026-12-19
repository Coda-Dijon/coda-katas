<?php

namespace Avengers;

// Décompilés par JARVIS depuis le firmware du terminal de Doom.
// Fournis tels quels : ce n'est pas l'objet de l'exercice.
class DoomHash
{
    // Le hash attendu par le terminal pour ouvrir une session.
    public const DOOM_PASSWORD_HASH = 1286072744;

    // Hash non cryptographique (FNV-1a) utilisé par le terminal de Doom.
    // En C, le hash est un unsigned int (32 bits). En PHP, un int fait 64 bits :
    // le masque & 0xFFFFFFFF garde les 32 bits du bas, comme en C.
    public static function doomHash(string $candidate): int
    {
        $hash = 2166136261;
        for ($i = 0; $i < strlen($candidate); $i++) {
            $hash ^= ord($candidate[$i]);
            $hash = ($hash * 16777619) & 0xFFFFFFFF;
        }
        return $hash;
    }

    // Règle appliquée par le terminal : au moins 8 caractères, une majuscule,
    // une minuscule, un chiffre, et un caractère spécial parmi ".*#@$%&".
    public static function matchesDoomRules(string $candidate): bool
    {
        if (strlen($candidate) < 8) {
            return false;
        }

        $hasUpper = false;
        $hasLower = false;
        $hasDigit = false;
        $hasSpecial = false;

        for ($i = 0; $i < strlen($candidate); $i++) {
            $c = $candidate[$i];
            if (ctype_upper($c)) {
                $hasUpper = true;
            } elseif (ctype_lower($c)) {
                $hasLower = true;
            } elseif (ctype_digit($c)) {
                $hasDigit = true;
            } elseif (str_contains('.*#@$%&', $c)) {
                $hasSpecial = true;
            }
        }

        return $hasUpper && $hasLower && $hasDigit && $hasSpecial;
    }
}
